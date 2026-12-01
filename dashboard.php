<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: index.php"); exit(); }
require 'config/conexion.php';

$total_prod     = $conn->query("SELECT COUNT(*) AS c FROM productos")->fetch_assoc()['c'];
$total_cli      = $conn->query("SELECT COUNT(*) AS c FROM clientes")->fetch_assoc()['c'];
$total_ven      = $conn->query("SELECT COUNT(*) AS c FROM ventas")->fetch_assoc()['c'];
$total_ingresos = $conn->query("SELECT COALESCE(SUM(total), 0) AS s FROM ventas")->fetch_assoc()['s'];

$destacados = $conn->query("SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.id_producto DESC LIMIT 4");
$ultimas_ventas = $conn->query("SELECT v.*, c.nombre AS cliente FROM ventas v INNER JOIN clientes c ON v.id_cliente = c.id_cliente ORDER BY v.id_venta DESC LIMIT 5");

function fotoDash($p) {
    if (!empty($p['imagen'])) return htmlspecialchars($p['imagen'], ENT_QUOTES, 'UTF-8');
    $cat = strtolower($p['categoria']);
    if (strpos($cat, 'laptop') !== false) return 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&q=80';
    if (strpos($cat, 'monitor') !== false) return 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=500&q=80';
    if (strpos($cat, 'audio') !== false) return 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80';
    return 'https://images.unsplash.com/photo-1527814050087-3793815479db?w=500&q=80';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .card-stat { transition: transform 0.25s ease; border-radius: 14px; }
        .card-stat:hover { transform: translateY(-4px); }
        .prod-mini { border-radius: 14px; overflow: hidden; transition: transform 0.25s ease; }
        .prod-mini:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
                <span class="bg-primary text-white rounded px-2 py-1 me-2"><i class="bi bi-cpu-fill"></i></span>
                <span>TechStore</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2 me-1"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-info fw-semibold" href="modulos/catalogo.php"><i class="bi bi-shop me-1"></i> Catálogo Tech</a></li>
                    <li class="nav-item"><a class="nav-link" href="modulos/categorias.php"><i class="bi bi-tags-fill me-1"></i> Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="modulos/productos.php"><i class="bi bi-pc-display me-1"></i> Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="modulos/clientes.php"><i class="bi bi-people-fill me-1"></i> Clientes</a></li>
                    <li class="nav-item"><a class="nav-link" href="modulos/usuarios.php"><i class="bi bi-person-badge-fill me-1"></i> Usuarios</a></li>
                    <li class="nav-item"><a class="nav-link text-warning fw-bold" href="modulos/nueva_venta.php"><i class="bi bi-cart-plus-fill me-1"></i> Nueva Venta</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-light small me-3"><i class="bi bi-person-circle text-info me-1"></i> <?= htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8') ?></span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <!-- Banner Tecnológico de Bienvenida -->
        <div class="p-4 mb-4 text-white rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center"
             style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
            <div>
                <h3 class="fw-bold mb-1">¡Hola, <?= htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8') ?>! 👋</h3>
                <p class="mb-0 text-light opacity-75">Administra el catálogo tecnológico, controla el inventario y emite comprobantes PDF al instante.</p>
            </div>
            <div class="mt-3 mt-md-0 d-flex gap-2">
                <a href="modulos/catalogo.php" class="btn btn-outline-light fw-semibold">
                    <i class="bi bi-shop me-1"></i> Ver Catálogo
                </a>
                <a href="modulos/nueva_venta.php" class="btn btn-warning fw-bold text-dark">
                    <i class="bi bi-cart-check-fill me-1"></i> Nueva Venta
                </a>
            </div>
        </div>

        <!-- 4 Tarjetas KPI -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-stat border-0 shadow-sm bg-success text-white p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small mb-1">Ingresos Totales</h6>
                            <h3 class="fw-bold mb-0">S/ <?= number_format($total_ingresos, 2) ?></h3>
                        </div>
                        <i class="bi bi-cash-coin fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat border-0 shadow-sm bg-primary text-white p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small mb-1">Equipos en Catálogo</h6>
                            <h3 class="fw-bold mb-0"><?= $total_prod ?></h3>
                        </div>
                        <i class="bi bi-pc-display fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat border-0 shadow-sm bg-info text-dark p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small mb-1">Clientes</h6>
                            <h3 class="fw-bold mb-0"><?= $total_cli ?></h3>
                        </div>
                        <i class="bi bi-people-fill fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-stat border-0 shadow-sm bg-warning text-dark p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small mb-1">Ventas Emitidas</h6>
                            <h3 class="fw-bold mb-0"><?= $total_ven ?></h3>
                        </div>
                        <i class="bi bi-receipt-cutoff fs-1 opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vitrina de Equipos Tecnológicos Destacados -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-stars text-warning me-2"></i>Aparatos Tecnológicos Destacados</h5>
            <a href="modulos/catalogo.php" class="btn btn-sm btn-outline-primary">Ver todo el catálogo <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3 mb-4">
            <?php while ($p = $destacados->fetch_assoc()): ?>
            <div class="col-sm-6 col-md-3">
                <div class="card prod-mini h-100 border-0 shadow-sm">
                    <img src="<?= fotoDash($p) ?>" class="card-img-top" style="height: 150px; object-fit: cover;" alt="Producto"
                         onerror="this.src='https://images.unsplash.com/photo-1518770660439-4636190af475?w=500&q=80'">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-primary bg-opacity-10 text-primary align-self-start mb-1"><?= htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                        <h6 class="fw-bold mb-2"><?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">S/ <?= number_format($p['precio'], 2) ?></span>
                            <a href="modulos/nueva_venta.php?prod=<?= $p['id_producto'] ?>" class="btn btn-sm btn-success">
                                <i class="bi bi-cart-plus"></i> Vender
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Tabla Rápida de Últimas Ventas -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history text-primary me-2"></i>Actividad Reciente de Ventas</span>
                <a href="modulos/nueva_venta.php" class="btn btn-sm btn-primary">Ir a Ventas</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Comprobante</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>PDF</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($v = $ultimas_ventas->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold">#00<?= $v['id_venta'] ?></td>
                                <td><?= htmlspecialchars($v['cliente'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $v['fecha'] ?></td>
                                <td class="fw-bold text-success">S/ <?= number_format($v['total'], 2) ?></td>
                                <td><a href="modulos/generar_pdf.php?id=<?= $v['id_venta'] ?>" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf-fill"></i></a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>