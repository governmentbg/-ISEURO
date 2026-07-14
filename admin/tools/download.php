#!/usr/bin/env php
<?php

/**
 * This script downloads all needed dev tools as phar archives.
 */

declare(strict_types=1);

$tools = [
    'phpunit.phar' => [
        'https://phar.phpunit.de/phpunit-11.0.3.phar',
        '51ed14c445f528aaad47ab10f2161bd3'
    ],
    'phpstan.phar' => [
        'https://github.com/phpstan/phpstan/releases/download/1.10.58/phpstan.phar',
        'dd4672a877b2541807f4392170fef0d0'
    ],
    'phpcs.phar'   => [
        'https://github.com/squizlabs/PHP_CodeSniffer/releases/download/3.7.2/phpcs.phar',
        '263a28fd2c9f3d055829ed88e0fa2d37'
    ],
    'phpcbf.phar'  => [
        'https://github.com/squizlabs/PHP_CodeSniffer/releases/download/3.7.2/phpcbf.phar',
        '1a59cf5acd2b0be67d24c965b58a30cb'
    ],
    'composer.phar' => [
        'https://getcomposer.org/download/2.7.1/composer.phar',
        '6c8d5c1266bacb4bde06a817363fa7b9'
    ],
    'psalm.phar' => [
        'https://github.com/vimeo/psalm/releases/download/5.22.1/psalm.phar',
        'e2177c09f414b6d088603f5156db84b5'
    ],
    'phan.phar' => [
        'https://github.com/phan/phan/releases/download/5.4.3/phan.phar',
        '83da74ab66b188949cb2a1b3a44f881e'
    ],
    'phpmd.phar' => [
        'https://github.com/phpmd/phpmd/releases/download/2.15.0/phpmd.phar',
        '68870da3495769661a4db6c2420563f4'
    ]
];
foreach ($tools as $name => $data) {
    $file = __DIR__ . '/' . basename($name);
    if (file_exists($file) && md5_file($file) === $data[1]) {
        continue;
    }
    $temp = file_get_contents($data[0]);
    if ($temp !== false) {
        if (md5($temp) === $data[1]) {
            @file_put_contents($file, $temp);
        } else {
            echo "MD5 mismatch: " . basename($name) . " > " . md5($temp) . "\n";
        }
    }
}
