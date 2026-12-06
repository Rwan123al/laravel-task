<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/users', function () {
    $users = [
        ['id' => 1, 'name' => 'Rawan alsaeedi'],
        ['id' => 2, 'name' => 'Mohammad ahmad'],
        ['id' => 3, 'name' => 'Natali ali'],
        ['id' => 4, 'name' => 'Sara Khaled'],
    ];

    return view('users', ['users' => $users]);
});

Route::get('/user/{id}', function ($id) {
    $users = [
        1 => [
            'id'           => 1,
            'name'         => 'Rawan alsaeedi',
            'email'        => 'Rawan@example.com',
            'phone_number' => '0999999999',
        ],
        2 => [
            'id'           => 2,
            'name'         => 'Mohammad ahmad',
            'email'        => 'mohammad@example.com',
            'phone_number' => '0988888888',
        ],
        3 => [
            'id'           => 3,
            'name'         => 'Natali ali',
            'email'        => 'Natali@example.com',
            'phone_number' => '0977777777',
        ],
        4 => [
            'id'           => 4,
            'name'         => 'Sara Khaled',
            'email'        => 'sara@example.com',
            'phone_number' => '0966666666',
        ],
    ];

    if (!isset($users[$id])) {
        abort(404, 'User not found');
    }

    return view('user', ['user' => $users[$id]]);
});
