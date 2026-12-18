<?php
declare(strict_types=1);
namespace Archivo\Controlador;

final class FaccionesControlador extends CatalogoControlador
{
    public function __construct(\Archivo\Infraestructura\FactoriaPDO $factoria)
    {
        parent::__construct($factoria);
        $this->ruta = 'facciones';
        $this->nombre = 'facción';
        $this->nombrePlural = 'Facciones';
        $this->seccion = 'facciones';
        $this->repositorio = \Archivo\Repositorio\FaccionRepositorio::class;
        $this->mensajeVinculo = 'No se puede borrar: la facción está vinculada a expediciones.';
    }
}
