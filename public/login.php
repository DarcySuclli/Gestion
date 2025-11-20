<?php
// public/login.php
require_once __DIR__ . '/../includes/auth.php';

if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (login($email, $password)) {
        header('Location: index.php');
        exit;
    } else {
        $error = 'Credenciales incorrectas.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso | Estudio Jurídico</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body class="login-page">
<main>
    <div class="login-card">
        <h2>Acceso al Sistema</h2>
        <p>ESTUDIO JURÍDICO VILLAVICENCIO – Gestión Documentaria</p>

        <?php if ($error): ?>
            <div class="login-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <label>Email institucional</label>
            <input type="email" name="email" required>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <input type="submit" value="Ingresar al sistema">
        </form>
    </div>
</main>
</body>
</html>

