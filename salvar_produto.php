<?php
session_start();

if (!isset($_SESSION['logado']) || !isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Pega dados do formulário
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$preco = $_POST['preco'] ?? '';
$categoria = $_POST['categoria'] ?? '';

// Upload de imagem
$imagem = '';
if (!empty($_FILES['imagem']['name'])) {
    $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
    $nomeArquivo = uniqid() . '.' . $ext;
    move_uploaded_file($_FILES['imagem']['tmp_name'], 'uploads/' . $nomeArquivo);
    $imagem = 'uploads/' . $nomeArquivo;
}

// Carregar produtos existentes
$produtos = file_exists('produtos.json') ? json_decode(file_get_contents('produtos.json'), true) : [];
if (!is_array($produtos)) $produtos = [];

// Criar produto
$produto = [
    "user_id" => $user_id,
    "nome" => $nome,
    "descricao" => $descricao,
    "preco" => (float)$preco,
    "categoria" => $categoria,
    "imagem" => $imagem
];

// Salvar
$produtos[] = $produto;
file_put_contents('produtos.json', json_encode($produtos, JSON_PRETTY_PRINT));

header("Location: dashboard.php");
exit;
