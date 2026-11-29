<?php

return [

    /*
    | URL pública de los enunciados ya generados.
    | Lo que sigue no cambia: {tema}/{ejercicio}/
    | Ejemplo: https://manuel.web.infenlaces.com/php/ejercicios/01_secuenciales/ejercicio01/
    */
    'public_url' => rtrim((string) env('EXERCISES_PUBLIC_URL', ''), '/'),

    /*
    | URL pública donde se ejecutan los index.php.
    | A partir de aquí va la carpeta del tema, sin "temas/":
    | {EXERCISES_EXECUTION_URL}/01_secuenciales/ejercicio01/index.php
    */
    'execution_url' => rtrim((string) env('EXERCISES_EXECUTION_URL', ''), '/'),

];
