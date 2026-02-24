<?php
// helpers/OrcamentoHelper.php

function formatMoney($value, $currency = 'BRL') {
    $symbol = 'R$';
    if ($currency === 'USD') $symbol = '$';
    if ($currency === 'EUR') $symbol = '€';
    
    return $symbol . ' ' . number_format((float)$value, 2, ',', '.');
}

function dateToMysql($date) {
    $parts = explode('/', $date);
    if (count($parts) === 3) {
        return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
    }
    return $date;
}

function dateToBr($date) {
    if (empty($date)) return '';
    $parts = explode('-', $date);
    if (count($parts) === 3) {
        return $parts[2] . '/' . $parts[1] . '/' . $parts[0];
    }
    return $date;
}
?>
