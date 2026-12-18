<?php
declare(strict_types=1);
namespace Archivo\Controlador;

final class NavesControlador extends CatalogoControlador
{
    public function __construct(\Archivo\Infraestructura\FactoriaPDO $factoria)
    {
        parent::__construct($factoria);
        $this->ruta = 'naves';
        $this->nombre = 'nave';
        $this->nombrePlural = 'Naves';
        $this->seccion = 'naves';
        $this->repositorio = \Archivo\Repositorio\NaveRepositorio::class;
        $this->mensajeVinculo = 'No se puede borrar: la nave está vinculada a expediciones.';
    }
}
