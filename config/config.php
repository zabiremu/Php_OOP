<?php

return [
    'app_name' => 'My App',
    'app_version' => '1.0.0',
    'app_description' => 'A simple PHP application',
    'app_author' => 'Zabir Raihan',
    'app_email' => 'zabirraihan570@gmail.com',
    'set_default_timezone' => date_default_timezone_set('Asia/Dhaka'),
    
    'database' => [
        "mysql" => [
            'host' => 'localhost',
            'username' => 'root',
            'password' => '',
            'database' => 'my_database',
        ],
    ],
];
