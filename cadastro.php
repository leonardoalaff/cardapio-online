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

    if($nome && $email && $senha){
        $usuarios = file_exists('usuarios.json') ? json_decode(file_get_contents('usuarios.json'), true) : [];

        // Verifica se email já existe
        foreach($usuarios as $u){
            if($u['email'] === $email){
                $erro = "E-mail já cadastrado!";
                break;
            }
        }

        if(!isset($erro)){
            $id = uniqid();
            $usuarios[] = ['id'=>$id,'nome'=>$nome,'email'=>$email,'senha'=>password_hash($senha,PASSWORD_DEFAULT)];
            file_put_contents('usuarios.json', json_encode($usuarios));
            $_SESSION['logado'] = true;
            $_SESSION['user_id'] = $id;
            $_SESSION['nome'] = $nome;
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
    <button type="submit">Cadastrar</button>
</form>
<p>Já tem conta? <a href="index.php">Login</a></p>
</body>
</html>
