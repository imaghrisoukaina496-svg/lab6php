<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


return array(
    'dsn' => sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        getenv('DB_HOST') ? getenv('DB_HOST') : '127.0.0.1',
        getenv('DB_PORT') ? getenv('DB_PORT') : '3306',
        getenv('DB_NAME') ? getenv('DB_NAME') : 'gestion_etudiants_pdo'
    ),
    'user' => getenv('DB_USER') ? getenv('DB_USER') : 'root',
    'pass' => getenv('DB_PASS') ? getenv('DB_PASS') : '',
    'options' => array(
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES => false,
    ),
);