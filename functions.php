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