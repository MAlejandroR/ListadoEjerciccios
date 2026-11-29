<?php

namespace App\Http\Services;

use App\Models\Course;
use App\Models\Exercise;
use App\Models\Unit;

class UserCourseContentService
{
    public static function getContent(?\App\Models\User $user)
    {
        // Directorio según curso matriculado o guest
        $dir = $user?->course?->directory ?? 'guest';
        $isAdmin = $user?->hasRole('admin') ?? false;

        if ($isAdmin) {
            // El admin ve el banco completo, sin filtrar por el curso que está configurando.
            $units = Unit::query()
                ->whereNull('parent_id')
                ->orderBy('number')
                ->with([
                    'exercises',
                    'children' => fn ($query) => $query->orderBy('number')->with('exercises'),
                ])
                ->get();
        } else {
            $course = Course::where('directory', $dir)->firstOrFail();
            $activeIds = $course->units()->pluck('units.id');

            // Tema activo: sus ejercicios y los nombres de los subtemas.
            // Los ejercicios de un subtema solo si ese subtema también está activo.
            $units = $course->units()
                ->whereNull('units.parent_id')
                ->orderBy('units.number')
                ->with([
                    'exercises',
                    'children' => function ($query) use ($activeIds) {
                        $query->orderBy('number')->with([
                            'exercises' => fn ($exercises) => $exercises->whereIn('unit_id', $activeIds),
                        ]);
                    },
                ])
                ->get();
        }

        $visibleUnitIds = $units->pluck('id')->merge(
            $units->flatMap(fn (Unit $unit) => $unit->children
                ->filter(fn (Unit $child) => $child->exercises->isNotEmpty())
                ->pluck('id'))
        );

        // Ejercicios con su unidad
        $exercises = Exercise::with('unit')
            ->whereIn('unit_id', $visibleUnitIds)
            ->orderBy('unit_id')
            ->get();

        // Ejercicios practicados del usuario (si existe)
        $practiced = $user
            ? $user->practicedExercises()
                ->wherePivot('practiced', true)
                ->pluck('exercise_id')
                ->toArray()
            : [];

        return compact("units","practiced","dir");

    }
}
