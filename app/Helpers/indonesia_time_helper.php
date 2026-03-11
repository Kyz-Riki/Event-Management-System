<?php

if (!function_exists('indonesia_time')) {
    /**
     * Convert any date to Indonesia timezone (WIB)
     */
    function indonesia_time($datetime = null, $format = 'Y-m-d H:i:s') {
        date_default_timezone_set('Asia/Jakarta');
        
        if ($datetime === null) {
            return date($format);
        }
        
        $timestamp = is_numeric($datetime) ? $datetime : strtotime($datetime);
        return date($format, $timestamp);
    }
}

if (!function_exists('format_indonesia_date')) {
    /**
     * Format date to Indonesia format
     */
    function format_indonesia_date($datetime, $include_time = true) {
        date_default_timezone_set('Asia/Jakarta');
        
        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        $timestamp = is_numeric($datetime) ? $datetime : strtotime($datetime);
        $day = date('d', $timestamp);
        $month = $months[date('n', $timestamp)];
        $year = date('Y', $timestamp);
        
        if ($include_time) {
            $time = date('H:i', $timestamp);
            return "$day $month $year pukul $time WIB";
        }
        
        return "$day $month $year";
    }
}

if (!function_exists('current_indonesia_time')) {
    /**
     * Get current Indonesia time
     */
    function current_indonesia_time($format = 'Y-m-d H:i:s') {
        date_default_timezone_set('Asia/Jakarta');
        return date($format);
    }
}
