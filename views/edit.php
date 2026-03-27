<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Usuario</title>
</head>
<body>

<h1>Editar Usuario</h1>

<?php if(isset($_SESSION['error'])): ?>
    <p><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
<?php endif; ?>

<form action="<?= BASE_URL ?>?action=update&id=<?= $usuario->id ?>" method="POST">
    <input type="text" name="nombre" value="<?= htmlspecialchars($usuario->nombre) ?>" required>
    <input type="text" name="apellido" value="<?= htmlspecialchars($usuario->apellido) ?>" required>
    <input type="email" name="correo" value="<?= htmlspecialchars($usuario->correo) ?>" required>
    <input type="text" name="celular" value="<?= htmlspecialchars($usuario->celular) ?>">

    <button type="submit">Actualizar</button>
</form>

<a href="<?= BASE_URL ?>">Volver</a>

</body>
</html>