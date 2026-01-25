<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de tareas</title>
</head>

<body>
    <h1>Listado de tareas</h1>

    <h3>Tareas completadas</h3>
    <ul>
        <?php
        // foreach ($tareas as $indice => $td)
        foreach ($tareasCompletadas as $tarea): ?>
            <li style="color:<?= $tarea->color; ?>"><?php echo $tarea->titulo ?></li>
        <?php endforeach; ?>
    </ul>

    <h3>Tareas pendientes</h3>
    <ul>
        <?php
        foreach ($tareasPendientes as $tarea): ?>
            <li style="color:<?= $tarea->color; ?>"><?php echo $tarea->titulo ?></li>
        <?php endforeach; ?>
    </ul>


    <hr>
    <h3>Agregar tarea</h3>
    <form action="crear-tarea.php" method="POST">
        <input type="text" name="titulo" placeholder="Ingrese el título de la tarea" required />
        <input type="color" name="color" required />
        <input type="submit" value="Guardar" />
    </form>
</body>

</html>