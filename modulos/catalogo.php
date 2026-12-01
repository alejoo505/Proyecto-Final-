<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$productos  = $conn->query("SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.id_producto DESC");
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nombre ASC");

function fotoProducto($p) {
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
    <title>Catálogo Tech - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .tech-card {
            border-radius: 16px;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .tech-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.15) !important;
        }
        .tech-img {
            height: 190px;
            object-fit: cover;
            background: #0f172a;
        }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="../dashboard.php"><i class="bi bi-cpu-fill text-primary me-2"></i>TechStore</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="../dashboard.php">Dashboard</a>
            <a class="nav-link active text-info fw-semibold" href="catalogo.php"><i class="bi bi-shop me-1"></i>Catálogo Tech</a>
            <a class="nav-link" href="categorias.php">Categorías</a>
            <a class="nav-link" href="productos.php">Productos</a>
            <a class="nav-link" href="clientes.php">Clientes</a>
            <a class="nav-link" href="usuarios.php">Usuarios</a>
            <a class="nav-link text-warning fw-bold" href="nueva_venta.php">Nueva Venta</a>
        </div>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <!-- Banner Superior -->
    <div class="p-4 mb-4 text-white rounded-4 shadow-sm" style="background: linear-gradient(120deg, #0f172a 0%, #1d4ed8 100%);">
        <div class="row align-items-center">
            <div class="col-md-7">
                <span class="badge bg-warning text-dark mb-2"><i class="bi bi-lightning-charge-fill"></i> Vitrina Tecnológica</span>
                <h2 class="fw-bold mb-1">Catálogo de Equipos y Accesorios</h2>
                <p class="mb-0 text-light opacity-75">Explora los productos disponibles en tienda, filtra por categoría y genera ventas en un clic.</p>
            </div>
            <div class="col-md-5 mt-3 mt-md-0">
                <div class="input-group input-group-lg">
                    <span class="input-group-text bg-white border-0"><i class="bi bi-search text-primary"></i></span>
                    <input type="text" id="buscador" class="form-control border-0" placeholder="Buscar laptop, mouse, monitor..." onkeyup="filtrarCatalogo()">
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Categoría -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <button class="btn btn-dark btn-sm rounded-pill px-3 filtro-btn active" onclick="seleccionarCategoria('todas', this)">Todos</button>
        <?php while ($c = $categorias->fetch_assoc()): ?>
            <button class="btn btn-outline-dark btn-sm rounded-pill px-3 filtro-btn" onclick="seleccionarCategoria('<?= strtolower($c['nombre']) ?>', this)">
                <?= htmlspecialchars($c['nombre'], ENT_QUOTES, 'UTF-8') ?>
            </button>
        <?php endwhile; ?>
    </div>

    <!-- Grilla de Tarjetas Tecnológicas -->
    <div class="row g-4" id="gridProductos">
        <?php while ($p = $productos->fetch_assoc()): ?>
        <div class="col-sm-6 col-md-4 col-lg-3 item-producto"
             data-nombre="<?= strtolower($p['nombre'] . ' ' . $p['codigo']) ?>"
             data-categoria="<?= strtolower($p['categoria']) ?>">
            <div class="card tech-card h-100 border-0 shadow-sm">
                <div class="position-relative">
                    <img src="<?= fotoProducto($p) ?>" class="card-img-top tech-img" alt="<?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                         onerror="this.src='https://images.unsplash.com/photo-1518770660439-4636190af475?w=500&q=80'">
                    <span class="badge bg-primary position-absolute top-0 start-0 m-2 shadow-sm"><?= htmlspecialchars($p['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="badge <?= $p['stock'] > 0 ? 'bg-success' : 'bg-danger' ?> position-absolute top-0 end-0 m-2 shadow-sm">
                        <?= $p['stock'] > 0 ? 'Stock: ' . $p['stock'] : 'Agotado' ?>
                    </span>
                </div>
                <div class="card-body d-flex flex-column">
                    <small class="text-muted fw-semibold"><?= $p['codigo'] ?></small>
                    <h6 class="card-title fw-bold mt-1 mb-2"><?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?></h6>
                    <div class="mt-auto">
                        <div class="fs-4 fw-bold text-primary mb-3">S/ <?= number_format($p['precio'], 2) ?></div>
                        <?php if ($p['stock'] > 0): ?>
                            <a href="nueva_venta.php?prod=<?= $p['id_producto'] ?>" class="btn btn-success w-100 fw-semibold">
                                <i class="bi bi-cart-plus-fill me-1"></i> Vender Equipo
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>Sin Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
let categoriaActual = 'todas';

function seleccionarCategoria(cat, boton) {
    categoriaActual = cat;
    document.querySelectorAll('.filtro-btn').forEach(b => {
        b.classList.remove('btn-dark', 'active');
        b.classList.add('btn-outline-dark');
    });
    boton.classList.remove('btn-outline-dark');
    boton.classList.add('btn-dark', 'active');
    filtrarCatalogo();
}

function filtrarCatalogo() {
    const texto = document.getElementById('buscador').value.toLowerCase();
    document.querySelectorAll('.item-producto').forEach(card => {
        const nombre = card.dataset.nombre;
        const cat = card.dataset.categoria;
        const coincideTexto = nombre.includes(texto);
        const coincideCat = (categoriaActual === 'todas' || cat === categoriaActual);
        card.style.display = (coincideTexto && coincideCat) ? 'block' : 'none';
    });
}
</script>
</body>
</html>