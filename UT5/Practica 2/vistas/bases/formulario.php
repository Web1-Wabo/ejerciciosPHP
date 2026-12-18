<?php
use function Archivo\Soporte\h;
$seccion='bases'; $base=$datos['base']??null; $planetas=$datos['planetas']; require dirname(__DIR__).'/cabecera.php';
?>
<?php if(($datos['error']??null)!==null):?><p class="error" role="alert"><?=h($datos['error'])?></p><?php endif;?>
<form class="panel campos" action="/bases.php" method="post">
<input type="hidden" name="accion" value="<?=$base!==null?'editar':'crear'?>"><?php if($base!==null):?><input type="hidden" name="id" value="<?=h($base['id'])?>"><?php endif;?>
<label>Nombre<input type="text" name="nombre" maxlength="80" required value="<?=$base!==null?h($base['nombre']):''?>"></label>
<label>Planeta<select name="planeta_id" required><option value="">Selecciona un planeta</option><?php foreach($planetas as $planeta):?><option value="<?=h($planeta['id'])?>" <?=$base!==null && (int)$base['planeta_id']===(int)$planeta['id']?'selected':''?>><?=h($planeta['nombre'])?></option><?php endforeach;?></select></label>
<button type="submit">Guardar</button></form>
<?php require dirname(__DIR__).'/pie.php'; ?>
