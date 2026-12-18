<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class PlanetasControlador
{
    public function __construct(private readonly FactoriaPDO $factoria)
    {
    }

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
            if (!Acceso::gestionar()) {
                return;
            }

            $accion = $post['accion'] ?? null;
            if ($accion === 'crear') {
                $this->crear($post);
            } elseif ($accion === 'editar') {
                $this->actualizar($post);
            } elseif ($accion === 'borrar') {
                $this->borrar($post['id'] ?? null);
            } else {
                Vista::error(400, 'La acción no es válida.');
            }
            return;
        }

        if ($metodo !== 'GET') {
            header('Allow: GET, POST');
            Vista::error(405, 'La petición debe ser GET o POST.');
            return;
        }

        $accion = $consulta['accion'] ?? null;

        if ($accion === 'nueva') {
            if (!Acceso::gestionar()) {
                return;
            }
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => null,
            ]);
            return;
        }

        if ($accion === 'editar') {
            if (!Acceso::gestionar()) {
                return;
            }
            $this->mostrarEdicion($consulta['id'] ?? null);
            return;
        }

        $repositorio = new PlanetaRepositorio($this->factoria->crear());

        if (!array_key_exists('id', $consulta)) {
            Vista::mostrar('planetas/listado', [
                'titulo' => 'Planetas',
                'planetas' => $repositorio->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }

        $planeta = $repositorio->buscar($id);
        if ($planeta === null) {
            Vista::error(404, 'No existe ningún planeta con ese identificador.');
            return;
        }

        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta,
            'bases' => (new BaseRepositorio($this->factoria->crear()))->listarPorPlaneta($id),
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => 'El nombre debe tener entre 1 y 80 caracteres.',
            ], 422);
            return;
        }

        $repositorio = new PlanetaRepositorio($this->factoria->crear());
        $id = $repositorio->crear(['nombre' => $nombre]);

        Sesion::avisar('Planeta creado.');
        Vista::redirigir('/planetas.php?id=' . $id);
    }

    private function mostrarEdicion(mixed $valor): void
    {
        $id = Entrada::id($valor);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }

        $planeta = (new PlanetaRepositorio($this->factoria->crear()))->buscar($id);
        if ($planeta === null) {
            Vista::error(404, 'No existe ningún planeta con ese identificador.');
            return;
        }

        Vista::mostrar('planetas/formulario', [
            'titulo' => 'Editar planeta',
            'planeta' => $planeta,
            'error' => null,
        ]);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }

        $repositorio = new PlanetaRepositorio($this->factoria->crear());
        $nombre = Entrada::texto($post['nombre'] ?? null);

        if ($nombre === null) {
            $planeta = $repositorio->buscar($id);
            if ($planeta === null) {
                Vista::error(404, 'No existe ningún planeta con ese identificador.');
                return;
            }
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Editar planeta',
                'planeta' => $planeta,
                'error' => 'El nombre debe tener entre 1 y 80 caracteres.',
            ], 422);
            return;
        }

        if (!$repositorio->actualizar($id, ['nombre' => $nombre])) {
            Vista::error(404, 'No existe ningún planeta con ese identificador.');
            return;
        }

        Sesion::avisar('Planeta actualizado.');
        Vista::redirigir('/planetas.php?id=' . $id);
    }

    private function borrar(mixed $valor): void
    {
        $id = Entrada::id($valor);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }

        $repositorio = new PlanetaRepositorio($this->factoria->crear());

        try {
            $borrado = $repositorio->borrar($id);
        } catch (PDOException $e) {
            if ($e->getCode() === '23503') {
                Vista::error(409, 'No se puede borrar: el planeta tiene bases asociadas.');
                return;
            }
            throw $e;
        }

        if (!$borrado) {
            Vista::error(404, 'No existe ningún planeta con ese identificador.');
            return;
        }

        Sesion::avisar('Planeta borrado.');
        Vista::redirigir('/planetas.php');
    }
}
