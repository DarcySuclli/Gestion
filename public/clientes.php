<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

// Crear/editar cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $tipo_persona = $_POST['tipo_persona'] ?? 'Natural';
    $nombres = $_POST['nombres'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $razon_social = $_POST['razon_social'] ?? '';
    $tipo_documento = $_POST['tipo_documento'] ?? 'DNI';
    $nro_documento = $_POST['nro_documento'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';
    $direccion = $_POST['direccion'] ?? '';

    if ($id) {
        $stmt = $pdo->prepare("UPDATE clientes SET tipo_persona=?, nombres=?, apellidos=?, razon_social=?, tipo_documento=?, nro_documento=?, telefono=?, email=?, direccion=? WHERE id=?");
        $stmt->execute([$tipo_persona, $nombres, $apellidos, $razon_social, $tipo_documento, $nro_documento, $telefono, $email, $direccion, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO clientes (tipo_persona, nombres, apellidos, razon_social, tipo_documento, nro_documento, telefono, email, direccion) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$tipo_persona, $nombres, $apellidos, $razon_social, $tipo_documento, $nro_documento, $telefono, $email, $direccion]);
    }

    header('Location: clientes.php');
    exit;
}

// Eliminar cliente
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $pdo->prepare("DELETE FROM clientes WHERE id = ?")->execute([$id]);
    header('Location: clientes.php');
    exit;
}

// Editar cliente (cargar datos)
$cliente_editar = null;
if (isset($_GET['editar'])) {
    $id = (int) $_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $cliente_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h2>Clientes</h2>

<h3><?php echo $cliente_editar ? 'Editar cliente' : 'Nuevo cliente'; ?></h3>
<form method="post">
    <input type="hidden" name="id" value="<?php echo $cliente_editar['id'] ?? ''; ?>">

    <label>Tipo de persona</label>
    <select name="tipo_persona">
        <option value="Natural" <?php echo (isset($cliente_editar['tipo_persona']) && $cliente_editar['tipo_persona']=='Natural')?'selected':''; ?>>Natural</option>
        <option value="Jurídica" <?php echo (isset($cliente_editar['tipo_persona']) && $cliente_editar['tipo_persona']=='Jurídica')?'selected':''; ?>>Jurídica</option>
    </select>

    <label>Nombres</label>
    <input type="text" name="nombres" value="<?php echo $cliente_editar['nombres'] ?? ''; ?>" required>

    <label>Apellidos</label>
    <input type="text" name="apellidos" value="<?php echo $cliente_editar['apellidos'] ?? ''; ?>">

    <label>Razón social (si aplica)</label>
    <input type="text" name="razon_social" value="<?php echo $cliente_editar['razon_social'] ?? ''; ?>">

    <label>Tipo documento</label>
    <select name="tipo_documento">
        <option value="DNI">DNI</option>
        <option value="RUC">RUC</option>
        <option value="Pasaporte">Pasaporte</option>
    </select>

    <label>N° documento</label>
    <input type="text" name="nro_documento" value="<?php echo $cliente_editar['nro_documento'] ?? ''; ?>">

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?php echo $cliente_editar['telefono'] ?? ''; ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $cliente_editar['email'] ?? ''; ?>">

    <label>Dirección</label>
    <textarea name="direccion"><?php echo $cliente_editar['direccion'] ?? ''; ?></textarea>

    <input type="submit" value="Guardar">
</form>

<h3>Listado de clientes</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Tipo</th>
        <th>Nombre/Razón social</th>
        <th>Documento</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Acciones</th>
    </tr>
    <?php
    $sql = "SELECT * FROM clientes ORDER BY creado_en DESC";
    foreach ($pdo->query($sql) as $c): ?>
        <tr>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo $c['tipo_persona']; ?></td>
            <td>
                <?php
                if ($c['tipo_persona'] == 'Jurídica') {
                    echo htmlspecialchars($c['razon_social']);
                } else {
                    echo htmlspecialchars($c['nombres'] . ' ' . $c['apellidos']);
                }
                ?>
            </td>
            <td><?php echo $c['tipo_documento'] . ' ' . $c['nro_documento']; ?></td>
            <td><?php echo htmlspecialchars($c['telefono']); ?></td>
            <td><?php echo htmlspecialchars($c['email']); ?></td>
            <td>
                <a href="clientes.php?editar=<?php echo $c['id']; ?>">Editar</a> |
                <a href="clientes.php?eliminar=<?php echo $c['id']; ?>" onclick="return confirm('¿Eliminar cliente?');">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
