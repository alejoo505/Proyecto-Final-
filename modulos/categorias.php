<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$mensaje = "";

// CREAR
if (isset($_POST['crear'])) {
    $stmt = $conn->prepare("INSERT INTO categorias (nombre) VALUES (?)");
    $stmt->bind_param("s", $_POST['nombre']);
    $stmt->execute();
    header("Location: categorias.php?msg=creado"); exit();
}

// EDITAR
if (isset($_POST['editar'])) {
    $stmt = $conn->prepare("UPDATE categorias SET nombre=? WHERE id_categoria=?");
    $stmt->bind_param("si", $_POST['nombre'], $_POST['id_categoria']);
    $stmt->execute();
    header("Location: categorias.php?msg=editado"); exit();
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM categorias WHERE id_categoria=?");
        $stmt->bind_param("i", $_GET['eliminar']);
        $stmt->execute();
        header("Location: categorias.php?msg=eliminado"); exit();
    } catch (Exception $e) {
        $mensaje = '<div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>No se puede eliminar esta categoría porque tiene productos asociados.</div>';
    }
}

$categorias = $conn->query("SELECT * FROM categorias ORDER BY id_categoria DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-cpu-fill text-primary me-2"></i>TechStore</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="../dashboard.php">Dashboard</a>
            <a class="nav-link active" href="categorias.php">Categorías</a>
            <a class="nav-link" href="productos.php">Productos</a>
            <a class="nav-link" href="clientes.php">Clientes</a>
            <a class="nav-link" href="usuarios.php">Usuarios</a>
            <a class="nav-link text-warning fw-bold" href="nueva_venta.php">Nueva Venta</a>
        </div>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-tags-fill text-info me-2"></i>Gestión de Categorías</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            <i class="bi bi-plus-circle me-1"></i> Nueva Categoría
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
                        <th width="100">ID</th>
                        <th>Nombre de Categoría</th>
                        <th width="150">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($c = $categorias->fetch_assoc()): ?>
                    <tr>
                        <td><?= $c['id_categoria'] ?></td>
                        <td class="fw-semibold"><?= $c['nombre'] ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $c['id_categoria'] ?>"><i class="bi bi-pencil"></i></button>
                            <a href="categorias.php?eliminar=<?= $c['id_categoria'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta categoría?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditar<?= $c['id_categoria'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Editar Categoría</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_categoria" value="<?= $c['id_categoria'] ?>">
                                    <label class="form-label">Nombre</label>
                                    <input type="text" name="nombre" class="form-control" value="<?= $c['nombre'] ?>" required>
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
            <div class="modal-header"><h5 class="modal-title">Nueva Categoría</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label class="form-label">Nombre de la categoría</label>
                <input type="text" name="nombre" class="form-control" placeholder="Ej. Almacenamiento SSD" required>
            </div>
            <div class="modal-footer"><button type="submit" name="crear" class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>