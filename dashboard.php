<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: index.php");
    exit;
}


$user_id = $_SESSION['user_id'];

// --- Carregar produtos com verificação ---
$produtos = [];
if(file_exists('produtos.json')){
    $produtos_json = file_get_contents('produtos.json');
    $produtos = $produtos_json ? json_decode($produtos_json, true) : [];
    if(!is_array($produtos)) $produtos = [];
}

// --- Carregar pedidos com verificação ---
$pedidos = [];
if(file_exists('pedidos.json')){
    $pedidos_json = file_get_contents('pedidos.json');
    $pedidos = $pedidos_json ? json_decode($pedidos_json, true) : [];
    if(!is_array($pedidos)) $pedidos = [];
}

// --- Filtrar apenas produtos e pedidos do usuário ---
$meus_produtos = array_filter($produtos, fn($p)=> isset($p['user_id']) && $p['user_id'] === $user_id);
$meus_pedidos = array_filter($pedidos, fn($p)=> isset($p['user_id']) && $p['user_id'] === $user_id);


// Estatísticas
$total_vendas = array_sum(array_map(fn($p)=> $p['total'], $meus_pedidos));
$total_pedidos = count($meus_pedidos);

// Produtos mais pedidos
$produtos_count = [];
foreach($meus_pedidos as $pedido){
    foreach($pedido['produtos'] as $item){
        if(isset($produtos_count[$item['nome']])) $produtos_count[$item['nome']] += $item['quantidade'];
        else $produtos_count[$item['nome']] = $item['quantidade'];
    }
}
arsort($produtos_count);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Dashboard - <?= htmlspecialchars($_SESSION['nome']) ?></title>
<link rel="stylesheet" href="style.css">
<style>
body { font-family: Arial; padding:20px; background:#f5f5f5;}
h1,h2 { text-align:center; }
.stats { display:flex; gap:20px; justify-content:center; margin-bottom:20px; }
.stat { background:white; padding:15px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); width:200px; text-align:center; }
table { width:100%; border-collapse: collapse; margin-top:20px; background:white; border-radius:8px; overflow:hidden;}
th, td { padding:10px; border-bottom:1px solid #ddd; text-align:left;}
th { background:#25D366; color:white;}
button { padding:5px 10px; border:none; border-radius:5px; cursor:pointer; }
.pendente { background:#f0ad4e; color:white; }
.concluido { background:#5cb85c; color:white; }
</style>
</head>
<body>

<h2>Adicionar Produto ao Cardápio</h2>
<form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
    <input type="text" name="nome" placeholder="Nome do Produto" required><br>
    <textarea name="descricao" placeholder="Descrição"></textarea><br>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required><br>
    <input type="text" name="categoria" placeholder="Categoria (ex: Lanches, Bebidas)" required><br>
    <input type="file" name="imagem"><br><br>
    <button type="submit">Salvar Produto</button>
</form>
<hr>

<h2>Meus Produtos</h2>
<ul>
<?php foreach ($meus_produtos as $p): ?>
    <li>
        <strong><?= htmlspecialchars($p['nome']) ?></strong> - R$ <?= number_format($p['preco'], 2, ',', '.') ?>
        <br><?= htmlspecialchars($p['descricao']) ?>
        <?php if (!empty($p['imagem'])): ?>
            <br><img src="<?= $p['imagem'] ?>" width="120">
        <?php endif; ?>
        <hr>
    </li>
<?php endforeach; ?>
</ul>

<p>
  <a href="cardapio.php?u=<?= $_SESSION['user_id'] ?>" target="_blank">
    🔗 Visualizar meu cardápio
  </a>
</p>




<h1>Dashboard - <?= htmlspecialchars($_SESSION['nome']) ?></h1>
<a href="logout.php">Sair</a>

<div class="stats">
    <div class="stat">
        <h3>Total de Pedidos</h3>
        <p><?= $total_pedidos ?></p>
    </div>
    <div class="stat">
        <h3>Total de Vendas</h3>
        <p>R$ <?= number_format($total_vendas,2,",",".") ?></p>
    </div>
</div>

<h2>Produtos Mais Pedidos</h2>
<table>
    <tr><th>Produto</th><th>Quantidade</th></tr>
    <?php foreach($produtos_count as $nome=>$qtd): ?>
        <tr><td><?= htmlspecialchars($nome) ?></td><td><?= $qtd ?></td></tr>
    <?php endforeach; ?>
</table>

<h2>Pedidos Recentes</h2>
<table>
<tr>
    <th>ID</th><th>Produtos</th><th>Total</th><th>Endereço</th><th>Status</th><th>Ações</th>
</tr>
<?php foreach($meus_pedidos as $pedido): ?>
<tr>
    <td><?= htmlspecialchars($pedido['id']) ?></td>
    <td>
        <?php foreach($pedido['produtos'] as $item): ?>
            <?= htmlspecialchars($item['nome']) ?> x<?= $item['quantidade'] ?><br>
        <?php endforeach; ?>
    </td>
    <td>R$ <?= number_format($pedido['total'],2,",",".") ?></td>
    <td><?= htmlspecialchars($pedido['endereco']) ?></td>
    <td><?= htmlspecialchars($pedido['status']) ?></td>
    <td>
        <?php if($pedido['status'] === 'pendente'): ?>
            <form method="post" action="atualizar_status.php" style="display:inline;">
                <input type="hidden" name="id" value="<?= $pedido['id'] ?>">
                <input type="hidden" name="status" value="concluido">
                <button class="concluido">Concluir</button>
            </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
