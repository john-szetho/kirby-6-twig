<?php

return [
  'home' => 'home',
  'thumbs' => [
    'driver' => 'im',
    'threads' => 2,
    // 'bin' => '/usr/bin/convert',
    'bin' => '/opt/homebrew/bin/convert',
    'interlace' => false,
    'srcsets' => [
      'srcset-webp' => [ // preset for webp
        '400w'  => ['width' =>  400, 'quality' => 90, 'format' => 'webp', 'sharpen' => 10],
        '800w'  => ['width' =>  800, 'quality' => 80, 'format' => 'webp', 'sharpen' => 25],
        '1200w'  => ['width' =>  1200, 'quality' => 70, 'format' => 'webp', 'sharpen' => 30],
        '1800w'  => ['width' =>  1800, 'quality' => 60, 'format' => 'webp', 'sharpen' => 30],
      ],
      'srcset-avif' => [ // preset for avif
        '400w'  => ['width' =>  400, 'quality' => 90, 'format' => 'avif', 'sharpen' => 10],
        '800w'  => ['width' =>  800, 'quality' => 80, 'format' => 'avif', 'sharpen' => 25],
        '1200w'  => ['width' =>  1200, 'quality' => 70, 'format' => 'avif', 'sharpen' => 30],
        '1800w'  => ['width' =>  1800, 'quality' => 60, 'format' => 'avif', 'sharpen' => 30],
      ],
    ],
  ],
  'debug' => true
];
