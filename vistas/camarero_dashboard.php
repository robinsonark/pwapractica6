<?php
session_start();
require_once '../includes/conexion.php';
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) { header("Location: ../index.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'entregar') {
    $pdo->prepare("UPDATE orders SET status = 'Served' WHERE id = ?")->execute([$_POST['order_id']]);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'nuevo_pedido') {
    $pdo->prepare("INSERT INTO orders (user_id, dish_id, quantity, status) VALUES (?, ?, 1, 'Pending')")->execute([$_POST['client_id'], $_POST['dish_id']]);
}

$pedidos_listos = $pdo->query("SELECT o.id, u.username as cliente, d.name as plato FROM orders o JOIN users u ON o.user_id = u.id JOIN dishes d ON o.dish_id = d.id WHERE o.status = 'Ready to serve'")->fetchAll();
$clientes = $pdo->query("SELECT id, username FROM users WHERE role_id = 4")->fetchAll();
$platos = $pdo->query("SELECT id, name, price FROM dishes")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sala - L'Étoile Gourmet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-gourmet mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-star-fill text-warning me-2"></i>L'Étoile Gourmet</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text-custom me-4"><i class="bi bi-cup-hot-fill me-1"></i> Sala: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-7 mb-4">
            <h4 class="mb-4 fw-bold"><i class="bi bi-bell-fill text-warning me-2"></i>Para Entregar</h4>
            <div class="card">
                <ul class="list-group list-group-flush">
                    <?php foreach($pedidos_listos as $listo): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 border-bottom">
                            <div><strong class="d-block text-dark fs-5"><?php echo $listo['plato']; ?></strong>
                            <small class="text-muted">Mesa de: <span class="fw-bold text-primary"><?php echo $listo['cliente']; ?></span></small></div>
                            <form method="POST" class="m-0">
                                <input type="hidden" name="action" value="entregar"><input type="hidden" name="order_id" value="<?php echo $listo['id']; ?>">
                                <button type="submit" class="btn btn-success btn-sm px-3"><i class="bi bi-check2-all me-1"></i>Entregar</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="col-md-5">
            <h4 class="mb-4 fw-bold"><i class="bi bi-pencil-square me-2"></i>Tomar Orden</h4>
            <div class="card p-3">
                <form method="POST">
                    <input type="hidden" name="action" value="nuevo_pedido">
                    <select name="client_id" class="form-select mb-3" required>
                        <option value="" disabled selected>-- Cliente --</option>
                        <?php foreach($clientes as $c): ?><option value="<?php echo $c['id']; ?>"><?php echo $c['username']; ?></option><?php endforeach; ?>
                    </select>
                    <select name="dish_id" class="form-select mb-4" required>
                        <option value="" disabled selected>-- Plato --</option>
                        <?php foreach($platos as $p): ?><option value="<?php echo $p['id']; ?>"><?php echo $p['name']; ?></option><?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-dark w-100"><i class="bi bi-send-fill me-2"></i>A Cocina</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>