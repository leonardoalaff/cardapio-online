<?php
// Recebe pedido via JSON
$data = json_decode(file_get_contents('php://input'), true);

if(!$data || !isset($data['user_id'],$data['produtos'],$data['total'],$data['endereco'])){
    echo json_encode(['success'=>false,'msg'=>'Dados inválidos']);
    exit;
}

$pedidos = file_exists('pedidos.json') ? json_decode(file_get_contents('pedidos.json'), true) : [];

$pedidos[] = [
    'id' => uniqid('pedido_'),
    'user_id' => $data['user_id'],
    'produtos' => $data['produtos'],
    'total' => $data['total'],
    'endereco' => $data['endereco'],
    'status' => 'pendente',
    'data' => date('Y-m-d H:i:s')
];

file_put_contents('pedidos.json', json_encode($pedidos));
echo json_encode(['success'=>true]);
