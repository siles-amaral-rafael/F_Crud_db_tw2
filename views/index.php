<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios</title>
</head>
<body>

<h1>Lista de Usuarios</h1>

<?php if(isset($_SESSION['success'])): ?>
    <p><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
<?php endif; ?>

<a href="<?= BASE_URL ?>?action=create">Crear Usuario</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Correo</th>
    <th>Acciones</th>
</tr>

<?php foreach($usuarios as $usuario): ?>
<tr>
    <td><?= $usuario['id'] ?></td>
    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
    <td><?= htmlspecialchars($usuario['correo']) ?></td>
    <td>
        <a href="<?= BASE_URL ?>?action=view&id=<?= $usuario['id'] ?>">Ver</a>
        <a href="<?= BASE_URL ?>?action=edit&id=<?= $usuario['id'] ?>">Editar</a>
        <a href="<?= BASE_URL ?>?action=delete&id=<?= $usuario['id'] ?>">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>