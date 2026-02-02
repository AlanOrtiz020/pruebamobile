<?php

namespace App\Support;

use Native\Mobile\Facades\Dialog;
use Native\Mobile\Events\Alert\ButtonPressed;

class MobileDialog
{
    /**
     * Alerta simple
     */
    public static function alert(string $title, string $message): void
    {
        if (! self::isMobile()) {
            return;
        }

        Dialog::alert($title, $message);
    }

    /**
     * Confirmación con botones
     */
    public static function confirm( string $title, string $message, array $buttons = ['Cancelar', 'Aceptar'], string $id = null): void {
        if (! self::isMobile()) {
            return;
        }

        Dialog::alert($title, $message, $buttons)
            ->id($id)
            ->show();
    }

    /**
     * Toast nativo
     */
    public static function toast(string $message, string $duration = 'long'): void
    {
        if (! self::isMobile()) {
            return;
        }

        Dialog::toast($message, $duration);
    }

    /**
     * Detecta si estamos en NativePHP Mobile
     */
    protected static function isMobile(): bool
    {
        return function_exists('native')
            && app()->bound('native.mobile');
    }
}
