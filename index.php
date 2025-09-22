<?php
session_start();
if(isset($_SESSION['logado'])){
    header("Location: dashboard.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $whatsapp = $_POST['whatsapp'] ?? '';

    if($nome && $email && $senha && $whatsapp){
        $usuarios = file_exists('usuarios.json') ? json_decode(file_get_contents('usuarios.json'), true) : [];

        foreach($usuarios as $u){
            if($u['email'] === $email){
                $erro = "E-mail já cadastrado!";
                break;
            }
        }

        if(!isset($erro)){
            $id = uniqid();
            $usuarios[] = [
                'id'=>$id,
                'nome'=>$nome,
                'email'=>$email,
                'senha'=>password_hash($senha,PASSWORD_DEFAULT),
                'whatsapp'=>$whatsapp
            ];
            file_put_contents('usuarios.json', json_encode($usuarios));
            $_SESSION['logado'] = true;
            $_SESSION['user_id'] = $id;
            $_SESSION['nome'] = $nome;
            $_SESSION['whatsapp'] = $whatsapp;
            header("Location: dashboard.php");
            exit;
        }
    } else {
        $erro = "Preencha todos os campos!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro - Cardápio Online</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Cadastro</h2>
<?php if(isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
<form method="post">
    <input type="text" name="nome" placeholder="Nome do estabelecimento" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <input type="text" name="whatsapp" placeholder="WhatsApp (Ex: 5511999999999)" required>
    <button type="submit">Cadastrar</button>
</form>
<p>Já tem conta? <a href="index.php">Login</a></p>

<form action="login.php" method="POST">
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="senha" placeholder="Senha" required>
  <button type="submit">Entrar</button>
</form>

</body>
</html>
