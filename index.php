<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gourmet Online - Acceso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-container d-flex align-items-center justify-content-center vh-100">

    <div class="card login-card" style="width: 100%; max-width: 420px;">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="bi bi-star-fill text-warning fs-3"></i>
                <i class="bi bi-star-fill text-warning fs-2"></i>
                <i class="bi bi-star-fill text-warning fs-3"></i>
            </div>
            <h3 class="text-center fw-bold text-dark mb-1">L'Étoile Gourmet</h3>
            <p class="text-center text-muted mb-4 small">SISTEMA DE GESTIÓN INTERNO</p>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger text-center py-2 small fw-bold" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?php 
                        if ($_GET['error'] == 'vacio') echo "Por favor, llena todos los campos.";
                        if ($_GET['error'] == 'incorrecto') echo "Credenciales inválidas.";
                        if ($_GET['error'] == 'acceso') echo "Acceso denegado.";
                    ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com" required>
                    <label for="floatingInput"><i class="bi bi-envelope me-2"></i>Correo Electrónico</label>
                </div>
                
                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                    <label for="floatingPassword"><i class="bi bi-lock me-2"></i>Contraseña</label>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-3 shadow-sm">INICIAR SESIÓN</button>
            </form>
        </div>
    </div>

</body>
</html>