<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Unit;
use App\Models\Exercise;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ExercisesSeeder extends Seeder
{
    public function run(): void
    {
        //OBtener los directorios de exercises
        $disk = Storage::disk('exercises');
        $units = $disk->directories('docs/temas');
        foreach ($units as $directory) {
            $unitId = $this->add_unit_database($directory);
            if ($unitId !== null) {
                $this->add_exercices_database(Unit::find($unitId), $directory);
            }
            foreach ($disk->directories($directory) as $subdirectory) {
                $subthemeId = $this->add_unit_database($subdirectory);
                if ($subthemeId === null) {
                    continue;
                }
                $this->add_exercices_database(Unit::find($subthemeId), $subdirectory);
            }
        }
    }

    private function add_unit_database(string $unit): ?int
    {
        //obtengo el disco de public/exercises
        $disk = Storage::disk('exercises');

        //obtener todos los ficheros que hay en ejercicios-php
        $exercises= $disk->allFiles($unit);

        $this->command->warn("Unidad = $unit");

        //Verifico si hay un ini
        $ini_file = "$unit/config.ini";
        $directory = basename($unit);

        // Comprobar que existe el fichero de configuración
        if (!$disk->exists($ini_file)) {
            return null;
        }


        // Leer e interpretar el fichero INI
        $data = @parse_ini_string(
            $disk->get($ini_file),
            false,
            INI_SCANNER_TYPED
        );

        // Validar el contenido del INI
        if (!is_array($data) || empty($data['tema'])) {
            $this->command->warn("INI incorrecto: $ini_file");
            return null;
        }

        // Obtener los datos del directorio
        $isSubtheme = !empty($data['subtema']);
        $folderName = basename($directory);
        $number = (int) $folderName;

        $parentId = null;

        //Si es un subtema, actualizo los datos de la carpeta y genero el parent
        if ($isSubtheme) {
            $parentFolder = basename(dirname($unit));
            $parentId = Unit::where('folder_name', $parentFolder)->value('id');

            if ($parentId === null) {
                $this->command->warn("Sin tema padre para $unit");
                return null;
            }

            $folderName = $parentFolder.'/'.$folderName;
        }

        $unit = Unit::firstOrCreate(
            [
                'folder_name' => $folderName,
                'title' => $isSubtheme ? $data['subtema'] : $data['tema'],
                'number' => $number,
                'description' => $data['description'] ?? null,
                'show_in_list' => $data['show_in_list'] ?? true,
                'icon' => $data['icon'] ?? null,
                'parent_id' => $parentId,
            ]
        );

        if (!$isSubtheme) {
            $unit->courses()->syncWithoutDetaching(Course::pluck('id'));
        }
        return $unit->id;
    }


    private function add_exercices_database(Unit $unit, string $directory): void
    {
        $disk = Storage::disk('exercises');

        $markdownFiles = collect($disk->directories($directory))
            ->filter(fn (string $path) => str_starts_with(basename($path), 'ejercicio'))
            ->sort()
            ->map(fn (string $path) => $path.'/index.md')
            ->filter(fn (string $path) => $disk->exists($path));

        foreach ($markdownFiles as $path) {
            $data = $this->readFrontmatter($disk->get($path));

            if ($data === null || empty($data['titulo'])) {
                $this->command->warn("Markdown sin título: $path");
                continue;
            }

            Exercise::updateOrCreate(
                [
                    'unit_id' => $unit->id,
                    'folder_name' => basename(dirname($path)),
                ],
                [
                    'list_title' => $data['titulo'],
                    'exercise_title' => $data['titulo'],
                    'index_name' => $data['solucion'] ?? 'index.php',
                    'show_source' => filter_var($data['mostrar_codigo'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'show_in_list' => true,
                ]
            );
        }
    }
    private function readFrontmatter(string $markdown): ?array
    {
        if (!preg_match('/\A---\R(.*?)\R---/s', $markdown, $matches)) {
            return null;
        }

        $data = [];

        foreach (preg_split('/\R/', $matches[1]) as $line) {
            if (!str_contains($line, ':')) {
                continue;
            }

            [$key, $value] = explode(':', $line, 2);
            $data[trim($key)] = trim($value, " \t\"'");
        }

        return $data;
    }

}
