<?php
use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;
$seccion='naves'; require dirname(__DIR__).'/cabecera.php';
?>
<?php if (Sesion::rol()===Sesion::GESTOR): ?><p><a class="boton" href="/naves.php?accion=nueva">Alta de nave</a></p><?php endif; ?>
<section class="panel"><?php if ($datos['naves']===[]): ?><p class="vacio">No hay naves registradas.</p><?php else: ?><ul class="lista-registros"><?php foreach($datos['naves'] as $fila): ?><li><a href="/naves.php?id=<?=h($fila['id'])?>"><?=h($fila['nombre'])?></a></li><?php endforeach; ?></ul><?php endif; ?></section>
<?php require dirname(__DIR__).'/pie.php'; ?>
