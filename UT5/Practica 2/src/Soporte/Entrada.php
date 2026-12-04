<?php
    declare(strict_types=1);

    namespace App\Soporte;

    final class Entrada{
        public static function id(mixed $valor): ?int{
            if(filter_var($valor,FILTER_VALIDATE_INT)){
                return $valor;
            }
            return null;
        }

        public static function texto(mixed $valor): ?string{
            if(filter_var(is_string($valor))){
                return $valor;
            }
            return null;
        } 

        public static function fecha(mixed $valor): ?string{
            if(filter_var(is_string($valor))){
                return $valor;
            }
            return null;
        }
    }
?>