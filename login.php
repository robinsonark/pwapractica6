<?php
// 1. Iniciar la sesión para poder guardar variables globales
session_start();

// 2. Llamar a nuestra conexión
require_once 'includes/conexion.php';

// 3. Verificar que los datos vengan por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Limpiar los datos ingresados
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validar que no estén vacíos
    if (empty($email) || empty($password)) {
        header("Location: index.php?error=vacio");
        exit();
    }

    try {
        // 4. Preparar la consulta SQL para evitar inyecciones
        $stmt = $pdo->prepare("SELECT id, username, password, role_id FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        // Obtener los datos del usuario
        $user = $stmt->fetch();

        // 5. Verificar si el usuario existe y la contraseña coincide 
        // (Nota: aquí comprobamos en texto plano porque así los insertamos para esta prueba)
        if ($user && $user['password'] === $password) {
            
            // Guardar credenciales en la sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role_id'] = $user['role_id'];

            // 6. Redirigir al panel correspondiente según el ID del rol
            switch ($user['role_id']) {
                case 1: // Administrador
                    header("Location: vistas/admin_dashboard.php");
                    break;
                case 2: // Chef
                    header("Location: vistas/chef_dashboard.php");
                    break;
                case 3: // Camarero
                    header("Location: vistas/camarero_dashboard.php");
                    break;
                case 4: // Cliente
                    header("Location: vistas/cliente_dashboard.php");
                    break;
            }
            exit(); // Detener el script después de redirigir
        } else {
            // Credenciales inválidas
            header("Location: index.php?error=incorrecto");
            exit();
        }

    } catch (PDOException $e) {
        die("Error en el login: " . $e->getMessage());
    }
} else {
    // Si intentan entrar a login.php por la URL directamente
    header("Location: index.php");
    exit();
}
?>