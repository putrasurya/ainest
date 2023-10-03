<?php

use App\Models\Traits\HasDateFormat;

beforeEach(function () {
    $this->model = new class {
        use HasDateFormat;
    };
});

it('formats the date correctly in long format', function () {
    $date = '2021-10-10 10:10:10';
    $expectedResult = '10 Oct 2021 10:10';

    $result = $this->model->convertToLongDate($date);

    expect($expectedResult)->toBe($result);
});

it('formats the date correctly in short format', function () {
    $date = '2021-10-10 10:10:10';
    $expectedResult = '10 Oct 2021';

    $result = $this->model->convertToShortDate($date);

    expect($expectedResult)->toBe($result);
});
