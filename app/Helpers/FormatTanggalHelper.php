<?php

namespace App\Helpers;

use Carbon\Carbon;

class FormatTanggalHelper
{
    public static function formatIndonesia($date, $format = 'd F Y'): string
    {
        if (!$date) {
            return '-';
        }
        
        Carbon::setLocale('id');
        return Carbon::parse($date)->translatedFormat($format);
    }
    
    public static function formatDateTimeIndonesia($date): string
    {
        if (!$date) {
            return '-';
        }
        
        Carbon::setLocale('id');
        return Carbon::parse($date)->translatedFormat('d F Y H:i');
    }
    
    public static function diffForHumans($date): string
    {
        if (!$date) {
            return '-';
        }
        
        Carbon::setLocale('id');
        return Carbon::parse($date)->diffForHumans();
    }
}