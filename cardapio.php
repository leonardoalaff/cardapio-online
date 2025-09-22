<?php
session_start();

$user_id = $_GET['u'] ?? null;

if (!$user_id) {
    die("Usuário não encontrado.");
}

// Carregar usuários
$usuarios = file_exists('usuarios.json') ? json_decode(file_get_contents('usuarios.json'), true) : [];
$usuario = null;
foreach ($usuarios as $u) {
    if ($u['id'] === $user_id) {
        $usuario = $u;
        break;
    }
}
if (!$usuario) {
    die("Usuário inválido.");
}

// Carregar produtos
$produtos = file_exists('produtos.json') ? json_decode(file_get_contents('produtos.json'), true) : [];
$meus_produtos = array_filter($produtos, fn($p) => isset($p['user_id']) && $p['user_id'] === $user_id);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cardápio - <?= htmlspecialchars($usuario['nome']) ?></title>
<style>
body { font-family: Arial, sans-serif; background: #fafafa; }
header { background: <?= $usuario['cor'] ?? '#25D366' ?>; color: #fff; padding: 20px; text-align: center; }
.produto { border: 1px solid #ccc; padding: 10px; margin: 10px; background: #fff; }
.produto img { max-width: 150px; display: block; }
</style>
</head>
<body>

<header>
  <h1><?= htmlspecialchars($usuario['nome']) ?></h1>
</header>

<h2>Cardápio</h2>

<div id="produtos">
<?php foreach ($meus_produtos as $p): ?>
<div class="produto">
  <h3><?= htmlspecialchars($p['nome']) ?> - R$ <?= number_format($p['preco'], 2, ',', '.') ?></h3>
  <p><?= htmlspecialchars($p['descricao']) ?></p>
  <?php if (!empty($p['imagem'])): ?>
      <img src="<?= $p['imagem'] ?>">
  <?php endif; ?>
  <button onclick="adicionarCarrinho('<?= addslashes($p['nome']) ?>', <?= $p['preco'] ?>)">Adicionar ao Carrinho</button>
</div>
<?php endforeach; ?>
</div>

<hr>

<h2>🛒 Meu Carrinho</h2>
<ul id="carrinho"></ul>
<p><strong>Total:</strong> R$ <span id="total">0,00</span></p>
<button onclick="finalizarPedido()">Enviar Pedido pelo WhatsApp</button>

<?php foreach ($meus_produtos as $p): ?>
<div class="produto">
  <h3><?= htmlspecialchars($p['nome']) ?> - R$ <?= number_format($p['preco'], 2, ',', '.') ?></h3>
  <p><?= htmlspecialchars($p['descricao']) ?></p>
  <?php if (!empty($p['imagem'])): ?>
      <img src="<?= $p['imagem'] ?>">
  <?php endif; ?>
  <a href="https://wa.me/<?= $usuario['whatsapp'] ?>?text=Quero%20pedir%20<?= urlencode($p['nome']) ?>%20por%20R$<?= $p['preco'] ?>">Fazer Pedido</a>
</div>
<?php endforeach; ?>



<script>
let carrinho = [];
let total = 0;

function adicionarCarrinho(nome, preco) {
    carrinho.push({nome, preco});
    total += preco;
    atualizarCarrinho();
}

function atualizarCarrinho() {
    const lista = document.getElementById("carrinho");
    lista.innerHTML = "";
    carrinho.forEach((item, i) => {
        let li = document.createElement("li");
        li.textContent = item.nome + " - R$ " + item.preco.toFixed(2).replace(".", ",");
        lista.appendChild(li);
    });
    document.getElementById("total").textContent = total.toFixed(2).replace(".", ",");
}

function finalizarPedido() {
    if (carrinho.length === 0) {
        alert("Seu carrinho está vazio!");
        return;
    }

    let texto = "Olá, quero fazer um pedido:%0A";
    carrinho.forEach(item => {
        texto += "- " + item.nome + " (R$ " + item.preco.toFixed(2).replace(".", ",") + ")%0A";
    });
    texto += "%0ATotal: R$ " + total.toFixed(2).replace(".", ",");

    // número do dono da lanchonete (vem do PHP)
    let whatsapp = "<?= $usuario['whatsapp'] ?>";
    window.open("https://wa.me/" + whatsapp + "?text=" + texto, "_blank");
}
</script>


</body>
</html>
