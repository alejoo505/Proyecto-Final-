<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$mensaje = "";

// CREAR
if (isset($_POST['crear'])) {
    $stmt = $conn->prepare("INSERT INTO clientes (dni_ruc, nombre, telefono) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['dni_ruc'], $_POST['nombre'], $_POST['telefono']);
    $stmt->execute();
    header("Location: clientes.php?msg=ok"); exit();
}

// EDITAR
if (isset($_POST['editar'])) {
    $stmt = $conn->prepare("UPDATE clientes SET dni_ruc=?, nombre=?, telefono=? WHERE id_cliente=?");
    $stmt->bind_param("sssi", $_POST['dni_ruc'], $_POST['nombre'], $_POST['telefono'], $_POST['id_cliente']);
    $stmt->execute();
    header("Location: clientes.php?msg=ok"); exit();
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM clientes WHERE id_cliente=?");
        $stmt->bind_param("i", $_GET['eliminar']);
        $stmt->execute();
        header("Location: clientes.php?msg=ok"); exit();
    } catch (Exception $e) {
        $mensaje = '<div class="alert alert-danger">No se puede eliminar este cliente porque tiene ventas registradas.</div>';
    }
}

$clientes = $conn->query("SELECT * FROM clientes ORDER BY id_cliente DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clientes - TechStore</title>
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
            <a class="nav-link active" href="clientes.php">Clientes</a>
            <a class="nav-link" href="usuarios.php">Usuarios</a>
            <a class="nav-link text-warning fw-bold" href="nueva_venta.php">Nueva Venta</a>
        </div>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-people-fill text-success me-2"></i>Gestión de Clientes</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Cliente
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
                        <th>DNI / RUC</th>
                        <th>Nombre o Razón Social</th>
                        <th>Teléfono</th>
                        <th width="130">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($cl = $clientes->fetch_assoc()): ?>
                    <tr>
                        <td><?= $cl['dni_ruc'] ?></td>
                        <td class="fw-semibold"><?= $cl['nombre'] ?></td>
                        <td><?= $cl['telefono'] ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $cl['id_cliente'] ?>"><i class="bi bi-pencil"></i></button>
                            <a href="clientes.php?eliminar=<?= $cl['id_cliente'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar cliente?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditar<?= $cl['id_cliente'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header"><h5 class="modal-title">Editar Cliente</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <input type="hidden" name="id_cliente" value="<?= $cl['id_cliente'] ?>">
                                    <div class="mb-2"><label>DNI / RUC</label><input type="text" name="dni_ruc" class="form-control" value="<?= $cl['dni_ruc'] ?>" required></div>
                                    <div class="mb-2"><label>Nombre / Razón Social</label><input type="text" name="nombre" class="form-control" value="<?= $cl['nombre'] ?>" required></div>
                                    <div class="mb-2"><label>Teléfono</label><input type="text" name="telefono" class="form-control" value="<?= $cl['telefono'] ?>"></div>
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
            <div class="modal-header"><h5 class="modal-title">Nuevo Cliente</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label>DNI / RUC</label><input type="text" name="dni_ruc" class="form-control" required></div>
                <div class="mb-2"><label>Nombre / Razón Social</label><input type="text" name="nombre" class="form-control" required></div>
                <div class="mb-2"><label>Teléfono</label><input type="text" name="telefono" class="form-control"></div>
            </div>
            <div class="modal-footer"><button type="submit" name="crear" class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>