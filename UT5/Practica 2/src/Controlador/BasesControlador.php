<?php
declare(strict_types=1);
namespace Archivo\Controlador;
use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Entrada;
use Archivo\Soporte\Vista;
use PDOException;

final class BasesControlador
{
    public function __construct(private readonly FactoriaPDO $factoria) {}

    public function mostrar(string $metodo,array $consulta,array $post): void
    {
        if(!Acceso::consultar()) return;
        if($metodo==='POST'){
            if(!Acceso::gestionar()) return;
            $accion=$post['accion']??null;
            if($accion==='crear') $this->crear($post);
            elseif($accion==='editar') $this->actualizar($post);
            elseif($accion==='borrar') $this->borrar($post['id']??null);
            else Vista::error(400,'La acción no es válida.');
            return;
        }
        if($metodo!== 'GET'){ header('Allow: GET, POST'); Vista::error(405,'La petición debe ser GET o POST.'); return; }
        $accion=$consulta['accion']??null;
        if($accion==='nueva'){
            if(!Acceso::gestionar()) return;
            $pdo=$this->factoria->crear();
            Vista::mostrar('bases/formulario',['titulo'=>'Alta de base','error'=>null,'planetas'=> (new PlanetaRepositorio($pdo))->listar()]);
            return;
        }
        if($accion==='editar'){
            if(!Acceso::gestionar()) return;
            $this->mostrarEdicion($consulta['id']??null);
            return;
        }
        $repositorio=new BaseRepositorio($this->factoria->crear());
        if(!array_key_exists('id',$consulta)){
            Vista::mostrar('bases/listado',['titulo'=>'Bases','bases'=>$repositorio->listar()]);
            return;
        }
        $id=Entrada::id($consulta['id']);
        if($id===null){ Vista::error(400,'El identificador no es válido.'); return; }
        $base=$repositorio->buscar($id);
        if($base===null){ Vista::error(404,'No existe ninguna base con ese identificador.'); return; }
        Vista::mostrar('bases/ficha',['titulo'=>$base['nombre'],'base'=>$base]);
    }

    private function crear(array $post): void
    {
        $pdo=$this->factoria->crear();
        $nombre=Entrada::texto($post['nombre']??null);
        $planetaId=Entrada::id($post['planeta_id']??null);
        $planeta=$planetaId!==null ? (new PlanetaRepositorio($pdo))->buscar($planetaId) : null;
        if($nombre===null || $planetaId===null || $planeta===null){
            Vista::mostrar('bases/formulario',['titulo'=>'Alta de base','error'=>'Selecciona un planeta válido y escribe un nombre de 1 a 80 caracteres.','planetas'=>(new PlanetaRepositorio($pdo))->listar()],422);
            return;
        }
        $id=(new BaseRepositorio($pdo))->crear(['nombre'=>$nombre,'planeta_id'=>$planetaId]);
        Sesion::avisar('Base creada.');
        Vista::redirigir('/bases.php?id='.$id);
    }

    private function mostrarEdicion(mixed $valor): void
    {
        $id=Entrada::id($valor);
        if($id===null){ Vista::error(400,'El identificador no es válido.'); return; }
        $pdo=$this->factoria->crear();
        $base=(new BaseRepositorio($pdo))->buscar($id);
        if($base===null){ Vista::error(404,'No existe ninguna base con ese identificador.'); return; }
        Vista::mostrar('bases/formulario',['titulo'=>'Editar base','base'=>$base,'error'=>null,'planetas'=>(new PlanetaRepositorio($pdo))->listar()]);
    }

    private function actualizar(array $post): void
    {
        $id=Entrada::id($post['id']??null);
        if($id===null){ Vista::error(400,'El identificador no es válido.'); return; }
        $pdo=$this->factoria->crear();
        $repositorio=new BaseRepositorio($pdo);
        $base=$repositorio->buscar($id);
        if($base===null){ Vista::error(404,'No existe ninguna base con ese identificador.'); return; }
        $nombre=Entrada::texto($post['nombre']??null);
        $planetaId=Entrada::id($post['planeta_id']??null);
        $planeta=$planetaId!==null ? (new PlanetaRepositorio($pdo))->buscar($planetaId) : null;
        if($nombre===null || $planetaId===null || $planeta===null){
            Vista::mostrar('bases/formulario',['titulo'=>'Editar base','base'=>$base,'error'=>'Selecciona un planeta válido y escribe un nombre de 1 a 80 caracteres.','planetas'=>(new PlanetaRepositorio($pdo))->listar()],422);
            return;
        }
        if(!$repositorio->actualizar($id,['nombre'=>$nombre,'planeta_id'=>$planetaId])){ Vista::error(404,'No existe ninguna base con ese identificador.'); return; }
        Sesion::avisar('Base actualizada.');
        Vista::redirigir('/bases.php?id='.$id);
    }

    private function borrar(mixed $valor): void
    {
        $id=Entrada::id($valor);
        if($id===null){ Vista::error(400,'El identificador no es válido.'); return; }
        $repositorio=new BaseRepositorio($this->factoria->crear());
        try{$borrado=$repositorio->borrar($id);}catch(PDOException $e){
            if($e->getCode()==='23503'){ Vista::error(409,'No se puede borrar: la base figura en una expedición.'); return; }
            throw $e;
        }
        if(!$borrado){ Vista::error(404,'No existe ninguna base con ese identificador.'); return; }
        Sesion::avisar('Base borrada.');
        Vista::redirigir('/bases.php');
    }
}
