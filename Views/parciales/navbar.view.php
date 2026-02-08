<nav>
    <a href="/">Inicio</a>
    <a href="contacto">Contacto</a>
    <a href="nosotros">Nosotros</a>
    <a href="servicios">Servicios</a>
    <?php if (Core\Auth::verificarAutenticacion()): ?>
        <span><?php echo $_SESSION['nombre']; ?></span>
        <form action="/cerrar-sesion" method="post">
            <button style="border: 0; background-color: transparent; cursor: pointer; display: inline;" type="submit">Cerrar Sesión</button>
        </form>
    <?php else: ?>
        <a href="/formulario-login">Iniciar Sesión</a>
    <?php endif; ?>
</nav>