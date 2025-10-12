<?php

if (!function_exists('format_currency')) {
    /**
     * Format currency in Indonesian Rupiah format
     */
    function format_currency($amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_date_id')) {
    /**
     * Format date in Indonesian format
     */
    function format_date_id($date): string
    {
        return \Carbon\Carbon::parse($date)->format('d/m/Y');
    }
}

if (!function_exists('get_initials')) {
    /**
     * Get initials from a name
     */
    function get_initials(?string $name): string
    {
        if (!$name) return 'N';
        
        $words = explode(' ', $name);
        $initials = '';
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }
        
        return substr($initials, 0, 2);
    }
}