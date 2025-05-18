<?php

use Laravel\Fortify\Features;

return [

    'guard' => 'web',

    'passwords' => 'users',

    'username' => 'email',

    'email' => 'email',

    'home' => '/dashboard', // Redirect here after login

    'middleware' => ['web'],

    'prefix' => '',

    'domain' => null,

    'limiters' => [
        'login' => null,
        'two-factor' => null,
    ],

    'views' => true, // Jetstream provides the views

    'features' => [
        Features::registration(),
        Features::resetPasswords(),
        Features::emailVerification(),
        Features::updateProfileInformation(),
        Features::updatePasswords(),
        Features::twoFactorAuthentication([
            'confirmPassword' => true,
        ]),
    ],
];

