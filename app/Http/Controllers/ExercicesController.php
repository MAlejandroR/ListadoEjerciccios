<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use FilesystemIterator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class ExercicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Exercise $exercise)
    {
        $exercise->load('unit');
        $relative = 'temas/'.$exercise->unit->folder_name.'/'.$exercise->folder_name.'/index.md';
        abort_if(str_contains($relative, '..'), 404);
        $disk = Storage::disk('exercises');
        abort_unless($disk->exists($relative), 404);
        $markdown = preg_replace('/\A---\R.*?\R---\R?/s', '', $disk->get($relative), 1);
        return response(Str::markdown($markdown));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function hide_show(Exercise $exercice){
        $r= $exercice->update(['show_in_list'=>!$exercice->show_in_list]);
        return back()->with('success','Exercise Hide Successfully');
    }

    public function toggleSource(Request $request, Exercise $exercise)
    {
        abort_unless($request->user()?->hasRole('admin'), 403);

        $exercise->update([
            'show_source' => ! $exercise->show_source,
        ]);

        return back();
    }

    public function code(Exercise $exercise)
    {
        abort_unless($exercise->show_source, 403);

        $exercise->load('unit');
        $relative = 'docs/temas/'.$exercise->unit->folder_name.'/'.$exercise->folder_name;
        abort_if(str_contains($relative, '..'), 404);

        $disk = Storage::disk('exercises');
        $base = realpath($disk->path(''));
        $directory = realpath($disk->path($relative));
        abort_unless(
            $base && $directory && is_dir($directory) && str_starts_with($directory, $base.DIRECTORY_SEPARATOR),
            404
        );

        $files = $this->sourceFiles($directory);

        return view('exercises.source', [
            'exercise' => $exercise,
            'files' => $files,
            'count' => count($files),
        ]);
    }

    private function sourceFiles(string $directory): array
    {
        $files = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $extension = strtolower($file->getExtension());
            if (! in_array($extension, ['php', 'html', 'htm'], true)) {
                continue;
            }

            $path = $file->getRealPath();
            if ($path === false || ! str_starts_with($path, $directory.DIRECTORY_SEPARATOR)) {
                continue;
            }

            $contents = file_get_contents($path);
            $files[] = [
                'name' => ltrim(substr($path, strlen($directory)), DIRECTORY_SEPARATOR),
                'language' => $extension === 'php' ? 'php' : 'html',
                'text' => $contents === false ? '' : $contents,
            ];
        }

        usort($files, function (array $a, array $b) {
            $rank = fn (string $name) => preg_match('/^index\.(php|html|htm)$/i', $name) ? 0 : 1;

            return [$rank($a['name']), $a['name']] <=> [$rank($b['name']), $b['name']];
        });

        return $files;
    }
}
