<?php require 'parciales/head.view.php'; ?>
    <h1>Inicio de Sesión</h1>
    <form action="/login" method="post">

        <div>
            <label for="correo">Correo:</label>
            <input type="email" name="correo" id="correo" required placeholder="Usuario">
        </div>

        <div style="margin-top: 10px;">
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required placeholder="*********">
        </div>

        <div style="margin-top: 10px;">
            <button type="submit">Iniciar Sesión</button>
        </div>

    </form>
<?php require 'parciales/footer.view.php'; ?>