<?php

use App\Helpers\Helper;

test('#1 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => 'b',
    ];
    $objectB = [
        'a' => 'a',
        'b' => 'b2',
    ];
    $expected = [
        'a' => 'a',
        'b' => 'b',
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#2 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
    ];
    $objectB = [
        'b' => 'b',
    ];
    $expected = [
        'a' => 'a',
        'b' => 'b',
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#3 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
        ],
    ];
    $objectB = [
        'b' => [
            'b1' => 'b1',
            'b2' => 'b2',
        ],
    ];
    $expected = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => 'b2',
        ],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#4 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => []
    ];
    $objectB = [
        'b' => [1, 2, 3],
    ];
    $expected = [
        'a' => 'a',
        'b' => [],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#5 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => []
    ];
    $objectB = [
        'b' => [
            'b1' => 'b1',
            'b2' => 'b2',
        ],
        'c' => 'c',
    ];
    $expected = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => 'b2',
        ],
        'c' => 'c',
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#6 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => [],
    ];
    $objectB = [
        'b' => [
            ['b1' => 'b1'],
            ['b2' => 'b2'],
        ],
    ];
    $expected = [
        'a' => 'a',
        'b' => [],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#7 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => [
            [1, 2, 3]
        ],
    ];
    $objectB = [
        'b' => [
            ['b1' => 'b1'],
            ['b2' => 'b2'],
        ],
    ];
    $expected = [
        'a' => 'a',
        'b' => [
            [1, 2, 3]
        ],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#8 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
        ],
    ];
    $objectB = [
        'b' => [
            'b2' => 'b2',
        ],
    ];
    $expected = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => 'b2',
        ],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#9 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => [
                'b21' => 'b21',
            ]
        ],
    ];
    $objectB = [
        'b' => [
            'b1' => 'b1',
            'b2' => [
                'b21' => 'b21',
                'b22' => 'b22',
            ]
        ],
    ];
    $expected = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => [
                'b21' => 'b21',
                'b22' => 'b22',
            ]
        ],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});


test('#10 Test of AppendObjectBToObjectARecursivelyOnlyIfNotExists', function () {
    $objectA = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => [
                'b21' => 'b21',
                'b23' => [],
            ]
        ],
    ];
    $objectB = [
        'b' => [
            'b1' => 'b1',
            'b2' => [
                'b21' => 'b21',
                'b22' => 'b22',
                'b23' => [1,2,3]
            ]
        ],
    ];
    $expected = [
        'a' => 'a',
        'b' => [
            'b1' => 'b1',
            'b2' => [
                'b21' => 'b21',
                'b23' => [],
                'b22' => 'b22',
            ]
        ],
    ];
    $actual = Helper::AppendObjectBToObjectARecursivelyOnlyIfNotExists($objectA, $objectB);
    expect($actual)->toBe($expected);
});