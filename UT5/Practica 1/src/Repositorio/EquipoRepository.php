<?php

declare(strict_types=1);

namespace Inventario\Repositorio;

use Inventario\Modelo\Equipo;
use LogicException;
use PDO;

final class EquipoRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return array<string, string> Categorías indexadas por código. */
    public function listarCategorias(): array
    {
        $consulta = $this->pdo->query('SELECT codigo, nombre FROM categorias ORDER BY nombre');

        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** @return list<array{id: int, nombre: string}> */
    public function listarPorCategoria(string $categoria): array
    {
        // TODO 04. Consultar el listado para una categoría y devolver las filas.
        $id = $this->pdo->query("SELECT id, nombre FROM equipos WHERE categoria_codigo == $categoria");

        return $id->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function buscarPorId(int $id): ?Equipo
    {
        // TODO 05. Buscar por ID y, si hay una fila, convertirla en un Equipo.
        $sql = 
        "SELECT equipos.id, equipos.nombre, 
        equipos.categoria_codigo, categorias.nombre, 
        ubicaciones.nombre, equipos.observaciones
        FROM equipos 
        INNER JOIN categorias ON categorias.codigo = equipos.categoria_codigo 
        INNER JOIN ubicaciones ON ubicaciones.id = equipos.ubicaciones_id
        WHERE equipos.id = $id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["id" => $id]);
        $equipo = $stmt->fetch();
        if($equipo === null){
            return null;
        }

        return new Equipo(
            (int) $equipo["id"],
            $equipo["equipo_nombre"],
            $equipo["categoria_codigo"],
            $equipo["categoria_nombre"],
            $equipo["ubicaciones_nombre"],
            $equipo["observaciones"]
        );
    }
}
