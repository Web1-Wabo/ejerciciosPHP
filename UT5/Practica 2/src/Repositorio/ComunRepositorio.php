<?php
    declare(strict_types= 1);

    namespace Archivo\Repositorio;

use PDO;

    abstract class ComunRepositorio{
        public function __construct(protected readonly PDO $pdo){}
    
        public abstract function tabla():string;

        public function listar(): array{
            return $this->pdo->query("SELECT id, nombre FROM " . $this->tabla() . ' ORDER BY id')->fetchAll();
        }
        
        public function buscar(int $id): ?array{
            $consulta = $this->pdo->prepare('SELECT id, nombre FROM ' . $this->tabla()  . ' WHERE id = :id');
            $consulta->execute(['id' => $id]);
            $planeta = $consulta->fetch();

            return $planeta === false ? null : $planeta;
        }

        public function crear(array $datos): int{
            $consulta = $this->pdo->prepare('INSERT INTO ' . $this->tabla() . ' (nombre) VALUES (:nombre) RETURNING id');
            $consulta->execute(['nombre' => $datos['nombre']]);
            return (int) $consulta->fetchColumn();
        }

        public function actualizar(int $id, array $datos): bool{
            $consulta = $this->pdo->prepare('UPDATE ' . $this->tabla() . ' SET nombre = :nombre WHERE id = :id');
            $consulta->execute(['id' => $id, 'nombre' => $datos['nombre']]);

            return $consulta->rowCount() === 1;
        }

        public function borrar(int $id): bool{
            $consulta = $this->pdo->prepare('DELETE FROM ' . $this->tabla() . ' WHERE id = :id');
            $consulta->execute(['id' => $id]);

            return $consulta->rowCount() === 1;
        }
    }
?>