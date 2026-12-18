<?php
use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;
$seccion='bases'; $base=$datos['base']; require dirname(__DIR__).'/cabecera.php';
?>
<section class="panel"><dl class="ficha-datos"><dt>ID</dt><dd><?=h($base['id'])?></dd><dt>Nombre</dt><dd><?=h($base['nombre'])?></dd><dt>Planeta</dt><dd><?=h($base['planeta'])?></dd></dl>
<?php if(Sesion::rol()===Sesion::GESTOR):?><div class="acciones"><a class="boton" href="/bases.php?accion=editar&amp;id=<?=h($base['id'])?>">Editar</a><form action="/bases.php" method="post"><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?=h($base['id'])?>"><button class="boton-peligro" type="submit">Borrar</button></form></div><?php endif;?></section>
<p><a href="/bases.php">Volver al listado</a></p><?php require dirname(__DIR__).'/pie.php'; ?>
