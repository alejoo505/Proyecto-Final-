<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$mensaje = "";

// CREAR
if (isset($_POST['crear'])) {
    try {
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, usuario, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $_POST['nombre'], $_POST['usuario'], $_POST['password'], $_POST['rol']);
        $stmt->execute();
        header("Location: usuarios.php?msg=ok"); exit();
    } catch (Exception $e) {
        $mensaje = '<div class="alert alert-danger">Error: Ese nombre de usuario ya está registrado.</div>';
    }
}

// EDITAR
if (isset($_POST['editar'])) {
    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, usuario=?, password=?, rol=? WHERE id_usuario=?");
    $stmt->bind_param("ssssi", $_POST['nombre'], $_POST['usuario'], $_POST['password'], $_POST['rol'], $_POST['id_usuario']);
    $stmt->execute();
    header("Location: usuarios.php?msg=ok"); exit();
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    if ($_GET['eliminar'] == $_SESSION['id_usuario']) {
        $mensaje = '<div class="alert alert-warning">No puedes eliminar tu propio usuario mientras tienes la sesión abierta.</div>';
    } else {
        try {
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario=?");
            $stmt->bind_param("i", $_GET['eliminar']);
            $stmt->execute();
            header("Location: usuarios.php?msg=ok"); exit();
        } catch (Exception $e) {
            $mensaje = '<div class="alert alert-danger">No se puede eliminar este usuario porque tiene ventas registradas.</div>';
        }
    }
}

$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY id_usuario DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-cpu-fill text-primary me-2"></i>TechStore</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="../dashboard.php">Dashboard</a>
            <a class="nav-link" href="categorias.php">Categorías</a>
            <a class="nav-link" href="productos.php">Productos</a>
            <a class="nav-link" href="clientes.php">Clientes</a>
            <a class="nav-link active" href="usuarios.php">Usuarios</a>
            <a class="nav-link text-warning fw-bold" href="nueva_venta.php">Nueva Venta</a>
        </div>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-person-badge-fill text-primary me-2"></i>Gestión de Usuarios</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Usuario
        </button>
    </div>

    <?= $mensaje ?>
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Operación realizada correctamente.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th width="130">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-semibold"><?= $u['nombre'] ?></td>
                        <td><?= $u['usuario'] ?></td>
                        <td><span class="badge <?= $u['rol'] == 'Administrador' ? 'bg-primary' : 'bg-secondary' ?>"><?= $u['rol'] ?></span></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $u['id_usuario'] ?>"><i class="bi bi-pencil"></i></button>
                            <a href="usuarios.php?eliminar=<?= $u['id_usuario'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar usuario?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditar<?= $u['id_usuario'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Editar Usuario</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                                    <div class="mb-2"><label>Nombre Completo</label><input type="text" name="nombre" class="form-control" value="<?= $u['nombre'] ?>" required></div>
                                    <div class="mb-2"><label>Usuario</label><input type="text" name="usuario" class="form-control" value="<?= $u['usuario'] ?>" required></div>
                                    <div class="mb-2"><label>Contraseña</label><input type="text" name="password" class="form-control" value="<?= $u['password'] ?>" required></div>
                                    <div class="mb-2"><label>Rol</label>
                                        <select name="rol" class="form-select">
                                            <option value="Administrador" <?= $u['rol'] == 'Administrador' ? 'selected' : '' ?>>Administrador</option>
                                            <option value="Vendedor" <?= $u['rol'] == 'Vendedor' ? 'selected' : '' ?>>Vendedor</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer"><button type="submit" name="editar" class="btn btn-warning">Actualizar</button></div>
                            </form>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Nuevo Usuario</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label>Nombre Completo</label><input type="text" name="nombre" class="form-control" required></div>
                <div class="mb-2"><label>Usuario</label><input type="text" name="usuario" class="form-control" required></div>
                <div class="mb-2"><label>Contraseña</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-2"><label>Rol</label>
                    <select name="rol" class="form-select">
                        <option value="Administrador">Administrador</option>
                        <option value="Vendedor">Vendedor</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" name="crear" class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>