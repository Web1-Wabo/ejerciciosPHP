<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'planetas';
$planeta = $datos['planeta'];
require dirname(__DIR__) . '/cabecera.php';
?>
<section class="panel">
    <dl class="ficha-datos">
        <dt>ID</dt>
        <dd><?= h($planeta['id']) ?></dd>
        <dt>Nombre</dt>
        <dd><?= h($planeta['nombre']) ?></dd>
    </dl>
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <div class="acciones">
            <a class="boton" href="/planetas.php?accion=editar&amp;id=<?= h($planeta['id']) ?>">Editar</a>
            <form action="/planetas.php" method="post">
                <input type="hidden" name="accion" value="borrar">
                <input type="hidden" name="id" value="<?= h($planeta['id']) ?>">
                <button class="boton-peligro" type="submit">Borrar</button>
            </form>
        </div>
    <?php endif; ?>
</section>
<section class="panel">
    <h2>Bases del planeta</h2>
    <?php if (($datos['bases'] ?? []) === []): ?>
        <p class="vacio">Este planeta no tiene bases registradas.</p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($datos['bases'] as $base): ?>
                <li><a href="/bases.php?id=<?= h($base['id']) ?>"><?= h($base['nombre']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<p><a href="/planetas.php">Volver al listado</a></p>
<?php require dirname(__DIR__) . '/pie.php'; ?>
