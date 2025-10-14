<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Password Reset Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may specify which of the password reset configurations below you
    | wish to use as your default configuration for your application.
    | The default option is usually sufficient for most applications.
    |
    */

    'defaults' => [
        'passwords' => 'users',
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure the settings for resetting passwords including the
    | view that is your password reset email. You may also set the name of the
    | table that maintains all of the reset tokens for your application.
    |
    | The expire time is the number of minutes that each reset token will be
    | considered valid. This security feature keeps tokens short-lived so
    | they have less time to be guessed. You may change this as needed.
    |
    */

    'users' => [
        'provider' => 'users',
        'table' => 'password_resets',
        'expire' => 60,
        'throttle' => 60,
    ],

];
