<?php

$categories = [
    'boards' => 'Доски и лыжи',
    'attachment' => 'Крепления',
    'boots' => 'Ботинки',
    'clothing' => 'Одежда',
    'tools' => 'Инструменты',
    'other' => 'Разное'
];

$lots = [
    [
        'title' => '2014 Rossignol District Snowboard',
        'category' => $categories['boards'],
        'price' => 10999,
        'image-src' => 'img/lot-1.jpg',
        'end-date' => '2026-08-20'
    ],
    [
        'title' => 'DC Ply Mens 2016/2017 Snowboard',
        'category' => $categories['boards'],
        'price' => 159999,
        'image-src' => 'img/lot-2.jpg',
        'end-date' => '2026-07-24'
    ],
    [
        'title' => 'Крепления Union Contact Pro 2015 года размер L/XL',
        'category' => $categories['attachment'],
        'price' => 8000,
        'image-src' => 'img/lot-3.jpg',
        'end-date' => '2026-07-25'
    ],
    [
        'title' => 'Ботинки для сноуборда DC Mutiny Charocal',
        'category' => $categories['boots'],
        'price' => 10999,
        'image-src' => 'img/lot-4.jpg',
        'end-date' => '2026-07-26'
    ],
    [
        'title' => 'Куртка для сноуборда DC Mutiny Charocal',
        'category' => $categories['clothing'],
        'price' => 7500,
        'image-src' => 'img/lot-5.jpg',
        'end-date' => '2026-07-28'
    ],
    [
        'title' => 'Маска Oakley Canopy',
        'category' => $categories['other'],
        'price' => 5400,
        'image-src' => 'img/lot-6.jpg',
        'end-date' => '2026-07-29'
    ]
];

$is_auth = rand(0, 1);

$user_name = 'Милена';