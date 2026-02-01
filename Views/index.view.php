
<?php require 'parciales/head.view.php'; ?>
    <h1>Listado de tareas</h1>

    <h3>Tareas completadas</h3>
    <ul>
        <?php
        foreach ($tareasCompletadas as $tarea): ?>
            <li style="color:<?= $tarea->color; ?>"><?php echo $tarea->titulo ?>
                <form action="tarea/actualizar" method="post" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $tarea->id ?>">
                    <input type="hidden" name="completado" value="0">
                    <input type="submit" value="Pendientes">
                </form>
                <form onsubmit="return confirm('¿Estas seguro de eliminar la tarea?');" action="tarea/eliminar" method="post" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $tarea->id ?>">
                    <input type="submit" value="Eliminar">
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <h3>Tareas pendientes</h3>
    <ul>
        <?php
        foreach ($tareasPendientes as $tarea): ?>
            <li style="color:<?= $tarea->color; ?>"><?php echo $tarea->titulo ?>
                <form action="tarea/actualizar" method="post" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $tarea->id ?>">
                    <input type="hidden" name="completado" value="1">
                    <input type="submit" value="Completar">
                </form>
                <form onsubmit="return confirm('¿Estas seguro de eliminar la tarea?');" action="tarea/eliminar" method="post" style="display: inline;">
                    <input type="hidden" name="id" value="<?= $tarea->id ?>">
                    <input type="submit" value="Eliminar">
                </form>
            </li>
        <?php endforeach; ?>
    </ul>


    <hr>
    <h3>Agregar tarea</h3>

    <?php if (!empty($_SESSION['errores'])): ?>
        <ul>
            <?php foreach ($_SESSION['errores'] as $mensaje): ?>
                <li style="color: red;"><?= $mensaje ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif;
    unset($_SESSION['errores']); ?>

    <form action="tarea/crear" method="POST">
        <input type="text" name="titulo" placeholder="Ingrese el título de la tarea" required />
        <input type="color" name="color" required />
        <input type="submit" value="Guardar" />
    </form>

<?php require 'parciales/footer.view.php'; ?>