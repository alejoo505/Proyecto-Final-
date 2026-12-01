<?php
session_start();
require 'config/conexion.php';

$usuario  = $_POST['usuario'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id_usuario, nombre, rol FROM usuarios WHERE usuario = ? AND password = ?");
$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();
$resultado = $stmt->get_result();

if ($row = $resultado->fetch_assoc()) {
    $_SESSION['id_usuario'] = $row['id_usuario'];
    $_SESSION['nombre']     = $row['nombre'];
    $_SESSION['rol']        = $row['rol'];
    header("Location: dashboard.php");
    exit();
} else {
    header("Location: index.php?error=1");
    exit();
}
?>