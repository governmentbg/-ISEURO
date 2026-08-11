#!/usr/bin/env php
<?php

/**
 * This script downloads all needed dev tools as phar archives.
 */

declare(strict_types=1);

$tools = [
    'phpunit.phar' => [
        'https://phar.phpunit.de/phpunit-11.0.4.phar',
        'd74b216d6ed1168d2719e4277e06c04f'
    ],
    'phpstan.phar' => [
        'https://github.com/phpstan/phpstan/releases/download/1.10.59/phpstan.phar',
        '9b3bb62cd9e2ebc3f6d338ad7a11d607'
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
        'https://github.com/vimeo/psalm/releases/download/5.22.2/psalm.phar',
        'c8003de5d84175523d09de63d8613f07'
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
