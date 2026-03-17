<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$nome = $_SESSION['usuario_nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <h2>Bem-vindo, <?php echo htmlspecialchars($nome); ?>!</h2>
            <p>Você está logado no sistema.</p>
            <a href="logout.php" class="btn-sair">Sair</a>
        </div>
    </div>
</body>
</html>