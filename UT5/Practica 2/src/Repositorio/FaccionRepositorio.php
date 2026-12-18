<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Override;
use PDO;

final class FaccionRepositorio extends ComunRepositorio
{
    #[Override]
    public function tabla(): string
    {
        return "facicones";
    }

    #[Override]
    public function listar(): array
    {
        return parent::listar();
    }

    #[Override]
    public function buscar(int $id): ?array
    {
        return parent::buscar($id);
    }

    #[Override]
    public function crear(array $datos): int
    {
        return parent::crear($datos);
    }

    #[Override]
    public function actualizar(int $id, array $datos): bool
    {
        return parent::actualizar($id, $datos);
    }

    #[Override]
    public function borrar(int $id): bool
    {
        return parent::borrar($id);
    }
    
}
