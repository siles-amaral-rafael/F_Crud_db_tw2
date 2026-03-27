<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle Usuario</title>
</head>
<body>

<h1>Detalle Usuario</h1>

<p>ID: <?= $usuario->id ?></p>
<p>Nombre: <?= htmlspecialchars($usuario->nombre) ?></p>
<p>Apellido: <?= htmlspecialchars($usuario->apellido) ?></p>
<p>Correo: <?= htmlspecialchars($usuario->correo) ?></p>

<a href="<?= BASE_URL ?>?action=edit&id=<?= $usuario->id ?>">Editar</a>
<a href="<?= BASE_URL ?>">Volver</a>

</body>
</html>