<?php
session_start();

// Carregar usuários
$usuarios = file_exists('usuarios.json') 
    ? json_decode(file_get_contents('usuarios.json'), true) 
    : [];

// Pegar dados do formulário
$email = $_POST['email'] ?? '';
$senha = $_POST['senha'] ?? '';

$usuarioEncontrado = null;

foreach ($usuarios as $u) {
    if ($u['email'] === $email && password_verify($senha, $u['senha'])) {
        $usuarioEncontrado = $u;
        break;
    }
}

if ($usuarioEncontrado) {
    $_SESSION['logado'] = true;
    $_SESSION['user_id'] = $usuarioEncontrado['id'];
    $_SESSION['nome'] = $usuarioEncontrado['nome'];
    header("Location: dashboard.php");
    exit;
} else {
    echo "Email ou senha inválidos!";
}
