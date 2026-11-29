<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Unit;
use Illuminate\Http\Request;

class AdminConfigCourseController extends Controller
{
    public function __invoke(Request $request)
    {
        abort_unless($request->user()?->hasRole('admin'), 403);

        $data = $request->validate([
            'course_id' => ['required', 'integer', 'exists:courses,id'],
        ]);

        $request->session()->put('config_course_id', $data['course_id']);

        return back();
    }

    public function updateUnit(Request $request)
    {
        abort_unless($request->user()?->hasRole('admin'), 403);

        $courseId = $request->session()->get('config_course_id');
        abort_unless($courseId, 422, 'Elige un curso para configurarlo.');

        $data = $request->validate([
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            'active' => ['required', 'boolean'],
        ]);

        $course = Course::query()->findOrFail($courseId);
        $unit = Unit::query()->findOrFail($data['unit_id']);

        if ($data['active']) {
            $course->units()->syncWithoutDetaching([$unit->id]);
        } else {
            $course->units()->detach($unit->id);
        }

        return back();
    }
}
