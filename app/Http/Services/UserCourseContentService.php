<?php

namespace App\Http\Services;

use App\Models\Course;
use App\Models\Exercise;
use App\Models\Unit;
use Illuminate\Support\Facades\Storage;

class UserCourseContentService
{
    public static function getContent(?\App\Models\User $user)
    {
        if ($user === null) {
            return [
                'units' => collect(),
                'practiced' => [],
                'dir' => null,
            ];
        }

        // Directorio según curso matriculado o guest
        $dir = $user->course?->directory ?? 'guest';
        $isAdmin = $user->hasRole('admin');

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
        $practiced = $user->practicedExercises()
            ->wherePivot('practiced', true)
            ->pluck('exercise_id')
            ->toArray();

        self::useExistingSolutionFile($units);

        return compact("units","practiced","dir");

    }

    /**
     * El frontmatter de algunos ejercicios dice index.php y el fichero
     * que hay en disco, y en el servidor de ejecución, es solucion.php.
     */
    private static function useExistingSolutionFile(iterable $units): void
    {
        $disk = Storage::disk('exercises');

        $visit = function (Unit $unit) use ($disk, &$visit): void {
            foreach ($unit->exercises as $exercise) {
                $stored = $exercise->index_name ?: 'index.php';
                if ($unit->folder_name === null || $exercise->folder_name === null) {
                    continue;
                }

                $directory = 'docs/temas/'.$unit->folder_name.'/'.$exercise->folder_name;
                if ($disk->exists($directory.'/'.$stored)) {
                    continue;
                }
                if ($disk->exists($directory.'/solucion.php')) {
                    $exercise->index_name = 'solucion.php';
                }
            }

            foreach ($unit->children as $child) {
                $visit($child);
            }
        };

        foreach ($units as $unit) {
            $visit($unit);
        }
    }
}
