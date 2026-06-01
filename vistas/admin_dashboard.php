<?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php?error=acceso");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'crear_usuario') {
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role_id) VALUES (:username, :email, :password, :role_id)");
        $stmt->execute([':username' => $_POST['username'], ':email' => $_POST['email'], ':password' => $_POST['password'], ':role_id' => $_POST['role_id']]);
        $msg_user = "Usuario creado exitosamente.";
    } catch(PDOException $e) { $err_user = "Error: Correos duplicados."; }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'crear_plato') {
    try {
        $stmt = $pdo->prepare("INSERT INTO dishes (name, description, price) VALUES (:name, :description, :price)");
        $stmt->execute([':name' => $_POST['name'], ':description' => $_POST['description'], ':price' => $_POST['price']]);
        $msg_dish = "Plato agregado al menú.";
    } catch(PDOException $e) { $err_dish = "Error al crear plato."; }
}

$usuarios = $pdo->query("SELECT u.id, u.username, u.email, u.password, r.name as rol FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.id DESC")->fetchAll();
$platos = $pdo->query("SELECT * FROM dishes ORDER BY id DESC")->fetchAll();
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - L'Étoile Gourmet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-gourmet mb-5">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="bi bi-star-fill text-warning me-2"></i>L'Étoile Gourmet</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text-custom me-4"><i class="bi bi-person-badge me-1"></i> Admin: <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Salir</a>
        </div>
    </div>
</nav>

<div class="container">
    <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active fw-bold text-dark" data-bs-toggle="tab" data-bs-target="#usuarios"><i class="bi bi-people-fill me-2"></i>Usuarios</button></li>
        <li class="nav-item"><button class="nav-link fw-bold text-dark" data-bs-toggle="tab" data-bs-target="#menu"><i class="bi bi-journal-album me-2"></i>Menú</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="usuarios">
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header bg-dark text-white"><i class="bi bi-person-plus-fill me-2"></i>Nuevo Usuario</div>
                        <div class="card-body">
                            <?php if(isset($msg_user)) echo "<div class='alert alert-success py-2 small'>$msg_user</div>"; ?>
                            <?php if(isset($err_user)) echo "<div class='alert alert-danger py-2 small'>$err_user</div>"; ?>
                            <form method="POST">
                                <input type="hidden" name="action" value="crear_usuario">
                                <input type="text" name="username" class="form-control form-control-sm mb-2" placeholder="Nombre" required>
                                <input type="email" name="email" class="form-control form-control-sm mb-2" placeholder="Correo" required>
                                <input type="text" name="password" class="form-control form-control-sm mb-2" placeholder="Clave" required>
                                <select name="role_id" class="form-select form-select-sm mb-3" required>
                                    <?php foreach($roles as $rol): ?><option value="<?php echo $rol['id']; ?>"><?php echo $rol['name']; ?></option><?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-dark btn-sm w-100">Registrar</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <table class="table">
                        <thead><tr><th>Usuario</th><th>Correo</th><th>Clave</th><th>Rol</th></tr></thead>
                        <tbody>
                            <?php foreach($usuarios as $u): ?>
                            <tr>
                                <td class="fw-bold"><?php echo $u['username']; ?></td>
                                <td><?php echo $u['email']; ?></td>
                                <td class="text-muted small"><?php echo $u['password']; ?></td>
                                <td><span class="badge bg-secondary"><?php echo $u['rol']; ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="menu">
            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header bg-dark text-white"><i class="bi bi-plus-circle-fill me-2"></i>Añadir Plato</div>
                        <div class="card-body">
                            <?php if(isset($msg_dish)) echo "<div class='alert alert-success py-2 small'>$msg_dish</div>"; ?>
                            <form method="POST">
                                <input type="hidden" name="action" value="crear_plato">
                                <input type="text" name="name" class="form-control form-control-sm mb-2" placeholder="Nombre del plato" required>
                                <input type="number" step="0.01" name="price" class="form-control form-control-sm mb-2" placeholder="Precio ($)" required>
                                <textarea name="description" rows="3" class="form-control form-control-sm mb-3" placeholder="Descripción" required></textarea>
                                <button type="submit" class="btn btn-dark btn-sm w-100">Guardar Plato</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <table class="table">
                        <thead><tr><th>Plato</th><th>Precio</th><th>Descripción</th></tr></thead>
                        <tbody>
                            <?php foreach($platos as $p): ?>
                            <tr>
                                <td class="fw-bold text-dark"><?php echo $p['name']; ?></td>
                                <td class="text-warning fw-bold fs-6">$<?php echo number_format($p['price'], 2); ?></td>
                                <td class="small text-muted"><?php echo $p['description']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>