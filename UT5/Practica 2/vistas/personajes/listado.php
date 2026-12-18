<?php
use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;
$seccion='personajes'; require dirname(__DIR__).'/cabecera.php';
?>
<?php if (Sesion::rol()===Sesion::GESTOR): ?><p><a class="boton" href="/personajes.php?accion=nueva">Alta de personaje</a></p><?php endif; ?>
<section class="panel"><?php if ($datos['personajes']===[]): ?><p class="vacio">No hay personajes registrados.</p><?php else: ?><ul class="lista-registros"><?php foreach($datos['personajes'] as $fila): ?><li><a href="/personajes.php?id=<?=h($fila['id'])?>"><?=h($fila['nombre'])?></a></li><?php endforeach; ?></ul><?php endif; ?></section>
<?php require dirname(__DIR__).'/pie.php'; ?>
