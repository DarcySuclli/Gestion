<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

// Resúmenes simples
$total_clientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
$total_expedientes = $pdo->query("SELECT COUNT(*) FROM expedientes")->fetchColumn();
$total_documentos = $pdo->query("SELECT COUNT(*) FROM documentos")->fetchColumn();
?>

<h2>Panel general</h2>

<section class="dashboard-cards">
    <div class="card">
        <div class="card-title">Clientes registrados</div>
        <div class="card-value"><?php echo $total_clientes; ?></div>
    </div>
    <div class="card">
        <div class="card-title">Expedientes activos</div>
        <div class="card-value"><?php echo $total_expedientes; ?></div>
    </div>
    <div class="card">
        <div class="card-title">Documentos gestionados</div>
        <div class="card-value"><?php echo $total_documentos; ?></div>
    </div>
</section>

<section>
    <h3>Accesos rápidos</h3>
    <p>
        <a href="clientes.php" class="btn">Gestionar clientes</a>
        <a href="expedientes.php" class="btn">Gestionar expedientes</a>
        <a href="documentos.php" class="btn">Gestión de documentos</a>
    </p>
</section>

<section>
    <h3>Últimos movimientos</h3>

    <?php
    $sql = "SELECT m.*, e.codigo AS cod_exp, u.nombre_completo
            FROM movimientos m
            LEFT JOIN expedientes e ON m.id_expediente = e.id
            LEFT JOIN usuarios u ON m.id_usuario = u.id
            ORDER BY m.creado_en DESC
            LIMIT 10";
    $movimientos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php if (count($movimientos) === 0): ?>
        <p style="color: #6b7280; font-size: 14px;">
            Aún no se registran movimientos en el sistema.
        </p>
    <?php else: ?>
        <table>
            <tr>
                <th>Fecha</th>
                <th>Acción</th>
                <th>Expediente</th>
                <th>Usuario</th>
            </tr>
            <?php foreach ($movimientos as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['creado_en']); ?></td>
                    <td><?php echo htmlspecialchars($row['accion']); ?></td>
                    <td><?php echo htmlspecialchars($row['cod_exp'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['nombre_completo'] ?? ''); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
