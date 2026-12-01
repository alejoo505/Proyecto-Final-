<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$mensaje = "";

// CREAR
if (isset($_POST['crear'])) {
    try {
        $imagen = trim($_POST['imagen']);
        $stmt = $conn->prepare("INSERT INTO productos (codigo, nombre, precio, stock, imagen, id_categoria) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdisi", $_POST['codigo'], $_POST['nombre'], $_POST['precio'], $_POST['stock'], $imagen, $_POST['id_categoria']);
        $stmt->execute();
        header("Location: productos.php?msg=ok"); exit();
    } catch (Exception $e) {
        $mensaje = '<div class="alert alert-danger">Error: El código del producto ya existe.</div>';
    }
}

// EDITAR
if (isset($_POST['editar'])) {
    $imagen = trim($_POST['imagen']);
    $stmt = $conn->prepare("UPDATE productos SET codigo=?, nombre=?, precio=?, stock=?, imagen=?, id_categoria=? WHERE id_producto=?");
    $stmt->bind_param("ssdisii", $_POST['codigo'], $_POST['nombre'], $_POST['precio'], $_POST['stock'], $imagen, $_POST['id_categoria'], $_POST['id_producto']);
    $stmt->execute();
    header("Location: productos.php?msg=ok"); exit();
}

// ELIMINAR
if (isset($_GET['eliminar'])) {
    try {
        $stmt = $conn->prepare("DELETE FROM productos WHERE id_producto=?");
        $stmt->bind_param("i", $_GET['eliminar']);
        $stmt->execute();
        header("Location: productos.php?msg=ok"); exit();
    } catch (Exception $e) {
        $mensaje = '<div class="alert alert-danger">No se puede eliminar este producto porque ya tiene ventas registradas.</div>';
    }
}

$productos = $conn->query("SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.id_producto DESC");
$lista_categorias = $conn->query("SELECT * FROM categorias")->fetch_all(MYSQLI_ASSOC);

function miniaturaProducto($p) {
    if (!empty($p['imagen'])) return htmlspecialchars($p['imagen'], ENT_QUOTES, 'UTF-8');
    $cat = strtolower($p['categoria']);
    if (strpos($cat, 'laptop') !== false) return 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=200&q=80';
    if (strpos($cat, 'monitor') !== false) return 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=200&q=80';
    if (strpos($cat, 'audio') !== false) return 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&q=80';
    return 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=200&q=80';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-cpu-fill text-primary me-2"></i>TechStore</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="../dashboard.php">Dashboard</a>
            <a class="nav-link text-info fw-semibold" href="catalogo.php"><i class="bi bi-shop me-1"></i>Catálogo Tech</a>
            <a class="nav-link" href="categorias.php">Categorías</a>
            <a class="nav-link active" href="productos.php">Productos</a>
            <a class="nav-link" href="clientes.php">Clientes</a>
            <a class="nav-link" href="usuarios.php">Usuarios</a>
            <a class="nav-link text-warning fw-bold" href="nueva_venta.php">Nueva Venta</a>
        </div>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-pc-display text-primary me-2"></i>Gestión de Productos</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">
            <i class="bi bi-plus-circle me-1"></i> Nuevo Producto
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
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="70">Foto</th>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th width="130">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = $productos->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <img src="<?= miniaturaProducto($p) ?>" class="rounded border" style="width: 50px; height: 50px; object-fit: cover;"
                                     onerror="this.src='https://images.unsplash.com/photo-1518770660439-4636190af475?w=200&q=80'">
                            </td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($p['codigo'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>S/ <?= number_format($p['precio'], 2) ?></td>
                            <td><span class="badge <?= $p['stock'] <= 5 ? 'bg-danger' : 'bg-success' ?>"><?= $p['stock'] ?> unid.</span></td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditar<?= $p['id_producto'] ?>"><i class="bi bi-pencil"></i></button>
                                <a href="productos.php?eliminar=<?= $p['id_producto'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar producto?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>

                        <!-- Modal Editar -->
                        <div class="modal fade" id="modalEditar<?= $p['id_producto'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" class="modal-content">
                                    <div class="modal-header"><h5 class="modal-title">Editar Producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
                                        <div class="mb-2"><label class="form-label">Código</label><input type="text" name="codigo" class="form-control" value="<?= htmlspecialchars($p['codigo'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                                        <div class="mb-2"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?>" required></div>
                                        <div class="mb-2"><label class="form-label">Categoría</label>
                                            <select name="id_categoria" class="form-select" required>
                                                <?php foreach ($lista_categorias as $cat): ?>
                                                    <option value="<?= $cat['id_categoria'] ?>" <?= $cat['id_categoria'] == $p['id_categoria'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="mb-2"><label class="form-label">Precio (S/)</label><input type="number" step="0.01" name="precio" class="form-control" value="<?= $p['precio'] ?>" required></div>
                                        <div class="mb-2"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" value="<?= $p['stock'] ?>" required></div>
                                        <div class="mb-2">
                                            <label class="form-label">URL de Imagen (opcional)</label>
                                            <input type="text" name="imagen" class="form-control" value="<?= htmlspecialchars($p['imagen'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="https://...">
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
</div>

<!-- Modal Crear -->
<div class="modal fade" id="modalCrear" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Nuevo Producto</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label">Código</label><input type="text" name="codigo" class="form-control" placeholder="Ej. TEC006" required></div>
                <div class="mb-2"><label class="form-label">Nombre</label><input type="text" name="nombre" class="form-control" placeholder="Ej. Silla Gamer Corsair T3" required></div>
                <div class="mb-2"><label class="form-label">Categoría</label>
                    <select name="id_categoria" class="form-select" required>
                        <?php foreach ($lista_categorias as $cat): ?>
                            <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label">Precio (S/)</label><input type="number" step="0.01" name="precio" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">Stock</label><input type="number" name="stock" class="form-control" required></div>
                <div class="mb-2">
                    <label class="form-label">URL de Imagen (opcional)</label>
                    <input type="text" name="imagen" class="form-control" placeholder="https://...">
                    <small class="text-muted">Si lo dejas vacío, se asignará una imagen automática según su categoría.</small>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" name="crear" class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>