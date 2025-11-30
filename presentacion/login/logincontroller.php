<?php
session_start();
$usuarios = [
    ['usuario' => 'admin', 'contrasena' => '12345', 'rol' => 'Administrador'],
    ['usuario' => 'invitado', 'contrasena' => '123', 'rol' => 'Usuario']
];
$nombre_usuario = $_POST['nombre_usuario'] ?? '';
$contrasena = $_POST['contrasena'] ?? '';
$usuario_valido = null;
foreach ($usuarios as $u) {
    if ($u['usuario'] === $nombre_usuario && $u['contrasena'] === $contrasena) {
        $usuario_valido = $u;
        break;
    }
}

if ($usuario_valido) {
    $_SESSION['Nombre_Usuario'] = $usuario_valido['usuario'];
    $_SESSION['Rol'] = $usuario_valido['rol'];
    header("Location: vista.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
