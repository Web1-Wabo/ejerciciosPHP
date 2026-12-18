<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

abstract class CatalogoControlador
{
    protected string $ruta;
    protected string $nombre;
    protected string $nombrePlural;
    protected string $seccion;
    protected string $repositorio;
    protected string $mensajeVinculo;

    public function __construct(private readonly FactoriaPDO $factoria) {}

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
            Vista::mostrar($this->seccion . '/formulario', [
                'titulo' => 'Alta de ' . $this->nombre,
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

        $claseRepositorio = $this->repositorio;
        $repositorio = new $claseRepositorio($this->factoria->crear());
        if (!array_key_exists('id', $consulta)) {
            Vista::mostrar($this->seccion . '/listado', [
                'titulo' => $this->nombrePlural,
                $this->seccion => $repositorio->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }
        $fila = $repositorio->buscar($id);
        if ($fila === null) {
            Vista::error(404, 'No existe ningún registro con ese identificador.');
            return;
        }
        Vista::mostrar($this->seccion . '/ficha', [
            'titulo' => $fila['nombre'],
            $this->nombre => $fila,
        ]);
    }

    private function crear(array $post): void
    {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar($this->seccion . '/formulario', [
                'titulo' => 'Alta de ' . $this->nombre,
                'error' => 'El nombre debe tener entre 1 y 80 caracteres.',
            ], 422);
            return;
        }
        $claseRepositorio = $this->repositorio;
        $repositorio = new $claseRepositorio($this->factoria->crear());
        $id = $repositorio->crear(['nombre' => $nombre]);
        Sesion::avisar(ucfirst($this->nombre) . ' creado.');
        Vista::redirigir('/' . $this->ruta . '.php?id=' . $id);
    }

    private function mostrarEdicion(mixed $valor): void
    {
        $id = Entrada::id($valor);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }
        $claseRepositorio = $this->repositorio;
        $repositorio = new $claseRepositorio($this->factoria->crear());
        $fila = $repositorio->buscar($id);
        if ($fila === null) {
            Vista::error(404, 'No existe ningún registro con ese identificador.');
            return;
        }
        Vista::mostrar($this->seccion . '/formulario', [
            'titulo' => 'Editar ' . $this->nombre,
            $this->nombre => $fila,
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
        $claseRepositorio = $this->repositorio;
        $repositorio = new $claseRepositorio($this->factoria->crear());
        $fila = $repositorio->buscar($id);
        if ($fila === null) {
            Vista::error(404, 'No existe ningún registro con ese identificador.');
            return;
        }
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar($this->seccion . '/formulario', [
                'titulo' => 'Editar ' . $this->nombre,
                $this->nombre => $fila,
                'error' => 'El nombre debe tener entre 1 y 80 caracteres.',
            ], 422);
            return;
        }
        if (!$repositorio->actualizar($id, ['nombre' => $nombre])) {
            Vista::error(404, 'No existe ningún registro con ese identificador.');
            return;
        }
        Sesion::avisar(ucfirst($this->nombre) . ' actualizado.');
        Vista::redirigir('/' . $this->ruta . '.php?id=' . $id);
    }

    private function borrar(mixed $valor): void
    {
        $id = Entrada::id($valor);
        if ($id === null) {
            Vista::error(400, 'El identificador no es válido.');
            return;
        }
        $claseRepositorio = $this->repositorio;
        $repositorio = new $claseRepositorio($this->factoria->crear());
        try {
            $borrado = $repositorio->borrar($id);
        } catch (PDOException $e) {
            if ($e->getCode() === '23503') {
                Vista::error(409, $this->mensajeVinculo);
                return;
            }
            throw $e;
        }
        if (!$borrado) {
            Vista::error(404, 'No existe ningún registro con ese identificador.');
            return;
        }
        Sesion::avisar(ucfirst($this->nombre) . ' borrado.');
        Vista::redirigir('/' . $this->ruta . '.php');
    }
}
