<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión Documentaria - Estudio Jurídico</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header>
    <h1>Estudio Jurídico - Gestión Documentaria</h1>
    <?php if (!empty($_SESSION['usuario_id'])): ?>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="clientes.php">Clientes</a>
            <a href="expedientes.php">Expedientes</a>
            <a href="documentos.php">Documentos</a>
            <a href="logout.php">Cerrar sesión</a>
        </nav>
        <p class="user-info">Sesión: <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></p>
    <?php endif; ?>
</header>
<main>
