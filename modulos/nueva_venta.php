<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$clientes  = $conn->query("SELECT * FROM clientes ORDER BY id_cliente ASC");
$productos = $conn->query("SELECT * FROM productos WHERE stock > 0 ORDER BY nombre ASC");
$ventas    = $conn->query("SELECT v.*, c.nombre AS cliente, u.nombre AS vendedor 
                           FROM ventas v 
                           INNER JOIN clientes c ON v.id_cliente = c.id_cliente 
                           INNER JOIN usuarios u ON v.id_usuario = u.id_usuario 
                           ORDER BY v.id_venta DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta - TechStore</title>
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
            <a class="nav-link" href="usuarios.php">Usuarios</a>
            <a class="nav-link active text-warning fw-bold" href="nueva_venta.php">Nueva Venta</a>
        </div>
        <a href="../logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
</nav>

<div class="container mt-4">
    <h4 class="mb-3"><i class="bi bi-cart-check-fill text-success me-2"></i>Registrar Nueva Venta</h4>

    <form action="guardar_venta.php" method="POST" class="card shadow-sm border-0 p-4 mb-4">
        <div class="row g-3 mb-3">
            <div class="col-md-5">
                <label class="form-label fw-bold">Cliente</label>
                <select name="id_cliente" class="form-select" required>
                    <?php while ($c = $clientes->fetch_assoc()): ?>
                        <option value="<?= $c['id_cliente'] ?>">
                            <?= htmlspecialchars($c['dni_ruc'] . " - " . $c['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold">Seleccionar Producto</label>
                <select id="selectProducto" class="form-select">
                    <option value="">-- Elige un producto con stock --</option>
                    <?php while ($p = $productos->fetch_assoc()): ?>
                        <option value="<?= $p['id_producto'] ?>"
                                data-nombre="<?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                data-precio="<?= $p['precio'] ?>"
                                data-stock="<?= $p['stock'] ?>">
                            <?= htmlspecialchars($p['nombre'], ENT_QUOTES, 'UTF-8') ?> (Stock: <?= $p['stock'] ?>) - S/ <?= number_format($p['precio'], 2) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-primary w-100 fw-semibold" onclick="agregarProducto()">
                    <i class="bi bi-plus-circle me-1"></i> Agregar
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="tablaDetalle">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th width="140">Precio Unit.</th>
                        <th width="130">Cantidad</th>
                        <th width="140">Importe</th>
                        <th width="70" class="text-center">Quitar</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-3">
            <div class="col-md-4">
                <table class="table table-sm">
                    <tr>
                        <th>Subtotal (sin IGV):</th>
                        <td class="text-end">S/ <span id="lblSubtotal">0.00</span></td>
                    </tr>
                    <tr>
                        <th>IGV (18%):</th>
                        <td class="text-end">S/ <span id="lblIgv">0.00</span></td>
                    </tr>
                    <tr class="table-success fs-5">
                        <th>TOTAL A PAGAR:</th>
                        <td class="text-end fw-bold">S/ <span id="lblTotal">0.00</span></td>
                    </tr>
                </table>
                <input type="hidden" name="subtotal" id="inSubtotal">
                <input type="hidden" name="igv" id="inIgv">
                <input type="hidden" name="total" id="inTotal">
                <button type="submit" class="btn btn-success w-100 fw-bold py-2" id="btnGuardar" disabled>
                    <i class="bi bi-file-earmark-pdf-fill me-1"></i> Guardar Venta y Generar PDF
                </button>
            </div>
        </div>
    </form>

    <!-- Historial de Últimas Ventas -->
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white fw-bold">
            <i class="bi bi-clock-history text-primary me-2"></i>Últimas Ventas Realizadas
        </div>
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Venta</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Total</th>
                        <th>Comprobante</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($v = $ventas->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold">#00<?= $v['id_venta'] ?></td>
                        <td><?= $v['fecha'] ?></td>
                        <td><?= htmlspecialchars($v['cliente'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($v['vendedor'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="fw-bold text-success">S/ <?= number_format($v['total'], 2) ?></td>
                        <td>
                            <a href="generar_pdf.php?id=<?= $v['id_venta'] ?>" class="btn btn-danger btn-sm">
                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Ver PDF
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function agregarProducto() {
    const select = document.getElementById('selectProducto');
    const opcion = select.options[select.selectedIndex];
    if (!opcion.value) return;

    const id     = opcion.value;
    const nombre = opcion.dataset.nombre;
    const precio = parseFloat(opcion.dataset.precio);
    const stock  = parseInt(opcion.dataset.stock);

    if (document.getElementById('fila_' + id)) {
        alert('Este producto ya fue agregado. Puedes aumentar su cantidad en la tabla.');
        return;
    }

    const tbody = document.querySelector('#tablaDetalle tbody');
    const tr = document.createElement('tr');
    tr.id = 'fila_' + id;
    tr.innerHTML = `
        <td class="fw-semibold">${nombre}<input type="hidden" name="id_producto[]" value="${id}"></td>
        <td>S/ ${precio.toFixed(2)}<input type="hidden" name="precio[]" value="${precio}"></td>
        <td>
            <input type="number" name="cantidad[]" class="form-control form-control-sm"
                   value="1" min="1" max="${stock}" onchange="validarYCalcular(this, ${stock})" required>
        </td>
        <td class="importe fw-bold">S/ ${precio.toFixed(2)}</td>
        <td class="text-center">
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('tr').remove(); calcularTotales();">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    calcularTotales();
}

function validarYCalcular(input, maxStock) {
    let val = parseInt(input.value);
    if (isNaN(val) || val < 1) input.value = 1;
    if (val > maxStock) {
        alert('Stock máximo disponible: ' + maxStock + ' unidades.');
        input.value = maxStock;
    }
    calcularTotales();
}

function calcularTotales() {
    let total = 0;
    const filas = document.querySelectorAll('#tablaDetalle tbody tr');

    filas.forEach(tr => {
        const precio = parseFloat(tr.querySelector('input[name="precio[]"]').value);
        const cant   = parseInt(tr.querySelector('input[name="cantidad[]"]').value) || 1;
        const imp    = precio * cant;
        tr.querySelector('.importe').innerText = 'S/ ' + imp.toFixed(2);
        total += imp;
    });

    const subtotal = total / 1.18;
    const igv      = total - subtotal;

    document.getElementById('lblSubtotal').innerText = subtotal.toFixed(2);
    document.getElementById('lblIgv').innerText      = igv.toFixed(2);
    document.getElementById('lblTotal').innerText    = total.toFixed(2);

    document.getElementById('inSubtotal').value = subtotal.toFixed(2);
    document.getElementById('inIgv').value      = igv.toFixed(2);
    document.getElementById('inTotal').value    = total.toFixed(2);

    document.getElementById('btnGuardar').disabled = (filas.length === 0);
}
document.getElementById('btnGuardar').disabled = (filas.length === 0);
}

window.onload = function() {
    const params = new URLSearchParams(window.location.search);
    const prodId = params.get('prod');
    if (prodId) {
        document.getElementById('selectProducto').value = prodId;
        agregarProducto();
    }
};
</script>
</body>
</html>
</script>
</body>
</html>