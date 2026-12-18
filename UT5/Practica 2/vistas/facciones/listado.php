<?php
use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;
$seccion='facciones'; require dirname(__DIR__).'/cabecera.php';
?>
<?php if (Sesion::rol()===Sesion::GESTOR): ?><p><a class="boton" href="/facciones.php?accion=nueva">Alta de facción</a></p><?php endif; ?>
<section class="panel"><?php if ($datos['facciones']===[]): ?><p class="vacio">No hay facciones registradas.</p><?php else: ?><ul class="lista-registros"><?php foreach($datos['facciones'] as $fila): ?><li><a href="/facciones.php?id=<?=h($fila['id'])?>"><?=h($fila['nombre'])?></a></li><?php endforeach; ?></ul><?php endif; ?></section>
<?php require dirname(__DIR__).'/pie.php'; ?>
