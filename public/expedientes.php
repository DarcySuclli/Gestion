<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

// Eliminar expediente
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $pdo->prepare("DELETE FROM expedientes WHERE id = ?")->execute([$id]);
    header('Location: expedientes.php');
    exit;
}
?>

<h2>Expedientes</h2>

<p><a href="expedientes_form.php">Nuevo expediente</a></p>

<table>
    <tr>
        <th>Código</th>
        <th>Cliente</th>
        <th>Materia</th>
        <th>Estado</th>
        <th>Fecha inicio</th>
        <th>Acciones</th>
    </tr>
    <?php
    $sql = "SELECT e.*, 
                   c.nombres, c.apellidos, c.razon_social, c.tipo_persona,
                   est.nombre AS estado
            FROM expedientes e
            JOIN clientes c ON e.id_cliente = c.id
            JOIN estados_expediente est ON e.id_estado = est.id
            ORDER BY e.creado_en DESC";
    foreach ($pdo->query($sql) as $e): ?>
        <tr>
            <td><?php echo htmlspecialchars($e['codigo']); ?></td>
            <td>
                <?php
                if ($e['tipo_persona'] == 'Jurídica') {
                    echo htmlspecialchars($e['razon_social']);
                } else {
                    echo htmlspecialchars($e['nombres'] . ' ' . $e['apellidos']);
                }
                ?>
            </td>
            <td><?php echo htmlspecialchars($e['materia']); ?></td>
            <td><?php echo htmlspecialchars($e['estado']); ?></td>
            <td><?php echo htmlspecialchars($e['fecha_inicio']); ?></td>
            <td>
                <a href="expedientes_form.php?editar=<?php echo $e['id']; ?>">Editar</a> |
                <a href="documentos.php?id_expediente=<?php echo $e['id']; ?>">Documentos</a> |
                <a href="expedientes.php?eliminar=<?php echo $e['id']; ?>" onclick="return confirm('¿Eliminar expediente?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
