<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        info("Valor de user");
        info(auth()->user());
        $role = $request->user()?->getRoleNames()->first();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'role' => $role,
            ],
            'statementBaseUrl' => config('exercises.public_url'),
            'executionBaseUrl' => config('exercises.execution_url'),
            'configCourseId' => $role === 'admin'
                ? $request->session()->get('config_course_id')
                : null,
            'enrolledCourseName' => $role === 'student'
                ? $request->user()?->course()->value('name')
                : null,
        ];
    }
}
