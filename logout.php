<?php
session_start();
session_unset(); // Libera todas las variables de sesión
session_destroy(); // Destruye la sesión

// Redirigir al login
header("Location: index.php");
exit();
?>