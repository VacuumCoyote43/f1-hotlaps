<?php

namespace App\Support;

class Tiempo
{
    /**
     * Formatea milisegundos como m:ss.mmm (p.ej. 83456 → "1:23.456").
     */
    public static function formatear(?int $ms): string
    {
        if ($ms === null) {
            return '—';
        }

        $minutos = intdiv($ms, 60000);
        $segundos = intdiv($ms % 60000, 1000);
        $milesimas = $ms % 1000;

        return sprintf('%d:%02d.%03d', $minutos, $segundos, $milesimas);
    }
}
