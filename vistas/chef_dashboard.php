<?php
session_start();
require_once '../includes/conexion.php';
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) { header("Location: ../index.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
    $stmt->execute([':status' => $_POST['new_status'], ':id' => $_POST['order_id']]);
}

$pedidos = $pdo->query("SELECT o.id, u.username as cliente, d.name as plato, o.quantity, o.status FROM orders o JOIN users u ON o.user_id = u.id JOIN dishes d ON o.dish_id = d.id WHERE o.status IN ('Pending', 'Preparing') ORDER BY o.id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cocina - L'Étoile Gourmet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-gourmet mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-star-fill text-warning me-2"></i>L'Étoile Gourmet</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text-custom me-4"><i class="bi bi-fire me-1"></i> Chef: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <h4 class="mb-4 text-dark fw-bold"><i class="bi bi-display me-2"></i>Monitor de Cocina</h4>
    <table class="table">
        <thead><tr><th>#</th><th>Cliente</th><th>Plato a Preparar</th><th>Cant.</th><th>Estado</th><th>Acción</th></tr></thead>
        <tbody>
            <?php foreach($pedidos as $p): ?>
            <tr>
                <td class="text-muted fw-bold">#<?php echo $p['id']; ?></td>
                <td><?php echo $p['cliente']; ?></td>
                <td class="fw-bold fs-6"><?php echo $p['plato']; ?></td>
                <td><?php echo $p['quantity']; ?></td>
                <td><span class="badge bg-<?php echo ($p['status']=='Pending')?'warning text-dark':'info text-dark'; ?> px-3 py-2"><?php echo $p['status']; ?></span></td>
                <td>
                    <form method="POST" class="m-0">
                        <input type="hidden" name="order_id" value="<?php echo $p['id']; ?>">
                        <?php if($p['status'] == 'Pending'): ?>
                            <input type="hidden" name="new_status" value="Preparing">
                            <button type="submit" class="btn btn-warning btn-sm fw-bold"><i class="bi bi-fire me-1"></i>Cocinar</button>
                        <?php else: ?>
                            <input type="hidden" name="new_status" value="Ready to serve">
                            <button type="submit" class="btn btn-info text-white btn-sm fw-bold"><i class="bi bi-check-circle me-1"></i>Listo</button>
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>