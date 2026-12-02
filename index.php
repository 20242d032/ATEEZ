<?php
// --- CONFIGURACIÓN DE CONEXIÓN A MYSQL ---
$host = "localhost";
$db   = "sistema_ventas";
$user = "root";
$pass = ""; // En XAMPP por defecto viene vacía

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// --- ELIMINAR (DELETE) ---
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?msg=eliminado");
    exit;
}

// --- CREAR O ACTUALIZAR (CREATE / UPDATE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = $_POST['id'] ?? '';
    $categoria_id = (int)$_POST['categoria_id'];
    $nombre       = trim($_POST['nombre']);
    $precio       = (float)$_POST['precio'];
    $stock        = (int)$_POST['stock'];

    if ($id !== '') {
        // Actualizar registro existente
        $stmt = $pdo->prepare("UPDATE productos SET categoria_id = ?, nombre = ?, precio = ?, stock = ? WHERE id = ?");
        $stmt->execute([$categoria_id, $nombre, $precio, $stock, $id]);
        header("Location: index.php?msg=actualizado");
    } else {
        // Insertar nuevo registro
        $stmt = $pdo->prepare("INSERT INTO productos (categoria_id, nombre, precio, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([$categoria_id, $nombre, $precio, $stock]);
        header("Location: index.php?msg=creado");
    }
    exit;
}

// --- OBTENER DATOS PARA EDITAR ---
$producto_editar = null;
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- LEER LISTADO DE PRODUCTOS Y CATEGORÍAS (READ) ---
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$productos = $pdo->query("
    SELECT p.*, c.nombre AS categoria_nombre 
    FROM productos p 
    INNER JOIN categorias c ON p.categoria_id = c.id 
    ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Productos - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Gestión de Productos (CRUD)</h2>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Operación realizada con éxito (<strong><?= htmlspecialchars($_GET['msg']) ?></strong>).
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- FORMULARIO CREAR / EDITAR -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <?= $producto_editar ? 'Editar Producto #' . $producto_editar['id'] : 'Nuevo Producto' ?>
                </div>
                <div class="card-body">
                    <form method="POST" action="index.php">
                        <input type="hidden" name="id" value="<?= $producto_editar['id'] ?? '' ?>">

                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <select name="categoria_id" class="form-select" required>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= (isset($producto_editar) && $producto_editar['categoria_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nombre del Producto</label>
                            <input type="text" name="nombre" class="form-control" required
                                   value="<?= htmlspecialchars($producto_editar['nombre'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Precio</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required
                                   value="<?= htmlspecialchars($producto_editar['precio'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" name="stock" class="form-control" required
                                   value="<?= htmlspecialchars($producto_editar['stock'] ?? '0') ?>">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">
                                <?= $producto_editar ? 'Actualizar Cambios' : 'Guardar Producto' ?>
                            </button>
                            <?php if ($producto_editar): ?>
                                <a href="index.php" class="btn btn-secondary">Cancelar Edición</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABLA DE REGISTROS -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Listado de Productos</div>
                <div class="card-body table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $prod): ?>
                                <tr>
                                    <td><?= $prod['id'] ?></td>
                                    <td><?= htmlspecialchars($prod['nombre']) ?></td>
                                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($prod['categoria_nombre']) ?></span></td>
                                    <td>S/ <?= number_format($prod['precio'], 2) ?></td>
                                    <td><?= $prod['stock'] ?></td>
                                    <td>
                                        <a href="index.php?editar=<?= $prod['id'] ?>" class="btn btn-sm btn-warning">Editar</a>
                                        <a href="index.php?eliminar=<?= $prod['id'] ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($productos)): ?>
                                <tr><td colspan="6" class="text-center text-muted">No hay productos registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
