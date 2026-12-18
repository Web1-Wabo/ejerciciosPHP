<?php

declare(strict_types=1);

namespace Archivo\Soporte;

use DateTimeImmutable;

final class Entrada
{
    private const MAX_INTEGER = 2147483647;

    public static function id(mixed $valor): ?int
    {
        if (is_int($valor)) {
            $valor = (string) $valor;
        }
        if (!is_string($valor) || preg_match('/^[1-9][0-9]{0,9}$/', $valor) !== 1) {
            return null;
        }

        $numero = (int) $valor;
        return $numero <= self::MAX_INTEGER ? $numero : null;
    }

    public static function texto(mixed $valor): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $texto = trim($valor);
        $longitud = mb_strlen($texto, 'UTF-8');
        return $longitud >= 1 && $longitud <= 80 ? $texto : null;
    }

    public static function fecha(mixed $valor): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            return null;
        }

        return $valor;
    }
}
