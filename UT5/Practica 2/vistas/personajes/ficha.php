<?php
use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;
$seccion='personajes'; $fila=$datos['personaje']; require dirname(__DIR__).'/cabecera.php';
?>
<section class="panel"><dl class="ficha-datos"><dt>ID</dt><dd><?=h($fila['id'])?></dd><dt>Nombre</dt><dd><?=h($fila['nombre'])?></dd></dl>
<?php if(Sesion::rol()===Sesion::GESTOR): ?><div class="acciones"><a class="boton" href="/personajes.php?accion=editar&amp;id=<?=h($fila['id'])?>">Editar</a><form action="/personajes.php" method="post"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?=h($fila['id'])?>"><button class="boton-peligro" type="submit">Borrar</button></form></div><?php endif; ?></section>
<p><a href="/personajes.php">Volver al listado</a></p><?php require dirname(__DIR__).'/pie.php'; ?>
