<?php

use function Archivo\Soporte\h;

$seccion = 'planetas';
$planeta = $datos['planeta'] ?? null;
require dirname(__DIR__) . '/cabecera.php';
?>
<?php if (($datos['error'] ?? null) !== null): ?>
    <p class="error" role="alert"><?= h($datos['error']) ?></p>
<?php endif; ?>
<form class="panel campos" action="/planetas.php" method="post">
    <?php if ($planeta !== null): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($planeta['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>
    <label>Nombre
        <input type="text" name="nombre" maxlength="80" required value="<?= $planeta !== null ? h($planeta['nombre']) : '' ?>">
    </label>
    <button type="submit">Guardar</button>
</form>
<?php require dirname(__DIR__) . '/pie.php'; ?>
