<?php

/**
 * Форматирует цену лота - разделяет пробелом разряды числа, добавляет знак рубля
 * @param integer $priceNumber Цена лота
 * @return string Как цена будет показываться в карточке
 */

function formatPrice($priceNumber) {
    $priceNumber = ceil($priceNumber);

    if($priceNumber > 1000) {
        $priceNumber = number_format($priceNumber, 0, '.', ' ');
    }

    return $priceNumber . ' ₽';
}

/**
 * Возвращеет количество целых часов и остатка минут от настоящего времени до даты
 * @param string $date Дата истечения времени
 * @return array
*/

function getTimeEndCounter($date) {
    date_default_timezone_set('Europe/Moscow');
    $finalDate = date_create($date);
    $curDate = date_create("now");
    $diff = date_diff($finalDate, $curDate);
    $format_diff = date_interval_format($diff, "%d %H %I");
    $arr = explode(" ", $format_diff);

    $hours = $arr[0] * 24 + $arr[1];
    $minutes = intval($arr[2]);
    $hours = str_pad($hours, 2, "0", STR_PAD_LEFT);
    $minutes = str_pad($minutes, 2, "0", STR_PAD_LEFT);
    $res[] = $hours;
    $res[] = $minutes;

    return $res;    
}