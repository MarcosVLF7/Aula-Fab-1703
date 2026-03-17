<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

$erro = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email'];
    $senha = $_POST['senha'];

       if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos!";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();
        
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            redirect('dashboard.php');
        } else {
            $erro = "Email ou senha inválidos!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <form method="POST" class="form-login">
            <h2>Login</h2>
            
            <?php if ($erro): ?>
                <div class="erro"><?php echo $erro; ?></div>
            <?php endif; ?>
            
            <div class="input-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            
            <div class="input-group">
                <label for="senha">Senha:</label>
                <input type="password" name="senha" id="senha" required>
            </div>
            
            <button type="submit">Entrar</button>
            
            <p class="link">
                Não tem uma conta? <a href="cadastro.php">Cadastre-se</a>
            </p>
        </form>
    </div>
</body>
</html>