<?php
session_start();
if(!isset($_SESSION['logado'])){
    header("Location: index.php");
    exit;
}

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';
$user_id = $_SESSION['user_id'];

if($id && $status){
    $pedidos = file_exists('pedidos.json') ? json_decode(file_get_contents('pedidos.json'), true) : [];

    foreach($pedidos as &$pedido){
        if($pedido['id'] === $id && $pedido['user_id'] === $user_id){
            $pedido['status'] = $status;
            break;
        }
    }
    file_put_contents('pedidos.json', json_encode($pedidos));
}

header("Location: dashboard.php");
exit;
