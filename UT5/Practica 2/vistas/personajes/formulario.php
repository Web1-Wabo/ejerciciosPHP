<?php
use function Archivo\Soporte\h;
$seccion='personajes'; $fila=$datos['personaje']??null; require dirname(__DIR__).'/cabecera.php';
?>
<?php if(($datos['error']??null)!==null): ?><p class="error" role="alert"><?=h($datos['error'])?></p><?php endif; ?>
<form class="panel campos" action="/personajes.php" method="post"><input type="hidden" name="accion" value="<?=$fila!==null?'editar':'crear'?>"><?php if($fila!==null):?><input type="hidden" name="id" value="<?=h($fila['id'])?>"><?php endif;?><label>Nombre<input type="text" name="nombre" maxlength="80" required value="<?=$fila!==null?h($fila['nombre']):''?>"></label><button type="submit">Guardar</button></form>
<?php require dirname(__DIR__).'/pie.php'; ?>
