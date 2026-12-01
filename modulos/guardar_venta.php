<?php
session_start();
if (!isset($_SESSION['id_usuario'])) { header("Location: ../index.php"); exit(); }
require '../config/conexion.php';

if (!isset($_POST['id_producto']) || count($_POST['id_producto']) === 0) {
    header("Location: nueva_venta.php");
    exit();
}

$id_cliente = intval($_POST['id_cliente']);
$id_usuario = intval($_SESSION['id_usuario']);
$subtotal   = floatval($_POST['subtotal']);
$igv        = floatval($_POST['igv']);
$total      = floatval($_POST['total']);

$productos  = $_POST['id_producto'];
$precios    = $_POST['precio'];
$cantidades = $_POST['cantidad'];

$conn->begin_transaction();

try {
    // 1. Insertar cabecera de venta
    $stmtVenta = $conn->prepare("INSERT INTO ventas (id_cliente, id_usuario, subtotal, igv, total) VALUES (?, ?, ?, ?, ?)");
    $stmtVenta->bind_param("iiddd", $id_cliente, $id_usuario, $subtotal, $igv, $total);
    $stmtVenta->execute();
    $id_venta = $conn->insert_id;

    // 2. Insertar detalle y actualizar (descontar) stock
    $stmtDet   = $conn->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario, importe) VALUES (?, ?, ?, ?, ?)");
    $stmtStock = $conn->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ?");

    for ($i = 0; $i < count($productos); $i++) {
        $id_prod = intval($productos[$i]);
        $precio  = floatval($precios[$i]);
        $cant    = intval($cantidades[$i]);
        $importe = $precio * $cant;

        $stmtDet->bind_param("iiidd", $id_venta, $id_prod, $cant, $precio, $importe);
        $stmtDet->execute();

        $stmtStock->bind_param("ii", $cant, $id_prod);
        $stmtStock->execute();
    }

    $conn->commit();
    header("Location: generar_pdf.php?id=" . $id_venta);
    exit();
} catch (Exception $e) {
    $conn->rollback();
    die("Error al procesar la venta: " . $e->getMessage());
}
?>