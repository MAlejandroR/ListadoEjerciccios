<?php

//Usa esta clase de base de datos temporal para test para todas las clases

it('does not list exercises for a visitor without a session', function () {
    $result = \App\Http\Services\UserCourseContentService::getContent(null);

    expect($result['units'])->toHaveCount(0);
    expect($result['practiced'])->toBe([]);
    expect($result['dir'])->toBeNull();
});



