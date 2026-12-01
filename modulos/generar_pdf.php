<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

$id = intval($_GET['id']);

$venta = $conn->query("SELECT v.*, c.nombre AS cliente, c.dni_ruc, u.nombre AS vendedor 
                       FROM ventas v 
                       INNER JOIN clientes c ON v.id_cliente = c.id_cliente 
                       INNER JOIN usuarios u ON v.id_usuario = u.id_usuario 
                       WHERE v.id_venta = $id")->fetch_assoc();

if (!$venta) {
    header("Location: nueva_venta.php");
    exit();
}

$detalles = $conn->query("SELECT d.*, p.nombre AS producto 
                          FROM detalle_ventas d 
                          INNER JOIN productos p ON d.id_producto = p.id_producto 
                          WHERE d.id_venta = $id");

$filas_pdf = [];
while ($d = $detalles->fetch_assoc()) {
    $filas_pdf[] = [
        $d['producto'],
        (string)$d['cantidad'],
        "S/ " . number_format($d['precio_unitario'], 2),
        "S/ " . number_format($d['importe'], 2)
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante PDF #00<?= $id ?> - TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow-sm border-0 p-4 text-center" style="max-width: 480px; width: 100%;">
        <div class="text-success mb-2">
            <i class="bi bi-check-circle-fill" style="font-size: 3.5rem;"></i>
        </div>
        <h4 class="fw-bold">¡Venta #00<?= $id ?> Registrada!</h4>
        <p class="text-muted">El stock de los productos se actualizó y tu comprobante PDF se ha descargado automáticamente.</p>
        <div class="d-grid gap-2 mt-3">
            <button class="btn btn-danger fw-bold" onclick="descargarPDF()">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Descargar PDF nuevamente
            </button>
            <a href="nueva_venta.php" class="btn btn-primary">
                <i class="bi bi-cart-plus me-1"></i> Registrar otra venta
            </a>
            <a href="../dashboard.php" class="btn btn-outline-secondary">
                <i class="bi bi-speedometer2 me-1"></i> Volver al Dashboard
            </a>
        </div>
    </div>

<script>
function descargarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Encabezado TechStore
    doc.setFillColor(15, 23, 42);
    doc.rect(0, 0, 210, 32, 'F');
    doc.setTextColor(255, 255, 255);
    doc.setFontSize(20);
    doc.text("TECHSTORE", 14, 16);
    doc.setFontSize(10);
    doc.text("Comprobante Electrónico de Venta", 14, 24);
    doc.setFontSize(12);
    doc.text("N° 000<?= $venta['id_venta'] ?>", 170, 20);

    // Datos del cliente y venta
    doc.setTextColor(30, 30, 30);
    doc.setFontSize(11);
    doc.text("Fecha de emisión: " + <?= json_encode($venta['fecha']) ?>, 14, 44);
    doc.text("Cliente: " + <?= json_encode($venta['cliente']) ?>, 14, 51);
    doc.text("DNI / RUC: " + <?= json_encode($venta['dni_ruc']) ?>, 14, 58);
    doc.text("Atendido por: " + <?= json_encode($venta['vendedor']) ?>, 14, 65);

    // Tabla de productos
    doc.autoTable({
        startY: 73,
        head: [['Producto', 'Cant.', 'Precio Unit.', 'Importe']],
        body: <?= json_encode($filas_pdf) ?>,
        headStyles: { fillColor: [30, 58, 138] }
    });

    // Totales
    const finalY = doc.lastAutoTable.finalY + 12;
    doc.setFontSize(11);
    doc.text("Subtotal: S/ <?= number_format($venta['subtotal'], 2) ?>", 142, finalY);
    doc.text("IGV (18%): S/ <?= number_format($venta['igv'], 2) ?>", 142, finalY + 7);
    doc.setFontSize(13);
    doc.setFont(undefined, 'bold');
    doc.text("TOTAL: S/ <?= number_format($venta['total'], 2) ?>", 142, finalY + 16);

    doc.save("Comprobante_TechStore_00<?= $id ?>.pdf");
}

window.onload = descargarPDF;
</script>
</body>
</html>