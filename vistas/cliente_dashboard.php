<?php
session_start();
require_once '../includes/conexion.php';
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) { header("Location: ../index.php"); exit(); }

$user_id = $_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo->prepare("INSERT INTO orders (user_id, dish_id, quantity, status) VALUES (?, ?, 1, 'Pending')")->execute([$user_id, $_POST['dish_id']]);
}

$dishes = $pdo->query("SELECT * FROM dishes")->fetchAll();
$stmt = $pdo->prepare("SELECT o.id, d.name, o.status FROM orders o JOIN dishes d ON o.dish_id = d.id WHERE o.user_id = ? ORDER BY o.id DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú - L'Étoile Gourmet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-gourmet mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-star-fill text-warning me-2"></i>L'Étoile Gourmet</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text-custom me-4"><i class="bi bi-person me-1"></i> Cliente: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h4 class="mb-4 fw-bold text-dark"><i class="bi bi-book-half me-2"></i>Nuestra Carta</h4>
            <div class="row">
                <?php foreach($dishes as $dish): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 p-2">
                        <div class="card-body text-center">
                            <h5 class="fw-bold mb-2 text-dark"><?php echo $dish['name']; ?></h5>
                            <p class="small text-muted mb-3"><?php echo $dish['description']; ?></p>
                            <h5 class="text-warning fw-bold mb-3">$<?php echo number_format($dish['price'], 2); ?></h5>
                            <form method="POST">
                                <input type="hidden" name="dish_id" value="<?php echo $dish['id']; ?>">
                                <button type="submit" class="btn btn-dark btn-sm w-100 rounded-pill">Ordenar</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-4">
            <h4 class="mb-4 fw-bold text-dark"><i class="bi bi-bag-check-fill me-2"></i>Mis Pedidos</h4>
            <div class="card">
                <ul class="list-group list-group-flush">
                    <?php foreach($orders as $order): ?>
                        <li class="list-group-item py-3">
                            <strong class="d-block mb-1"><?php echo $order['name']; ?></strong>
                            <span class="badge bg-<?php echo ($order['status']=='Pending')?'warning text-dark':(($order['status']=='Preparing')?'info text-dark':'success'); ?> w-100 py-2">
                                <?php echo ($order['status']=='Served') ? 'Entregado' : $order['status']; ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>
</body>
</html>