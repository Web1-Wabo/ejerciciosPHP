<?php
declare(strict_types=1);
namespace Archivo\Controlador;

final class PersonajesControlador extends CatalogoControlador
{
    public function __construct(\Archivo\Infraestructura\FactoriaPDO $factoria)
    {
        parent::__construct($factoria);
        $this->ruta = 'personajes';
        $this->nombre = 'personaje';
        $this->nombrePlural = 'Personajes';
        $this->seccion = 'personajes';
        $this->repositorio = \Archivo\Repositorio\PersonajeRepositorio::class;
        $this->mensajeVinculo = 'No se puede borrar: el personaje participa en expediciones.';
    }
}
