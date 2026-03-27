<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Usuario</title>
</head>
<body>

<h1>Crear Usuario</h1>

<?php if(isset($_SESSION['error'])): ?>
    <p><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
<?php endif; ?>

<form action="<?= BASE_URL ?>?action=store" method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="apellido" placeholder="Apellido" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="text" name="celular" placeholder="Celular">

    <button type="submit">Guardar</button>
</form>

<a href="<?= BASE_URL ?>">Volver</a>

</body>
</html>