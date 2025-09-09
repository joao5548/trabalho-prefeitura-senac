<?php
session_start();
include_once('config.php');

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // consulta para verificar login
    $result = mysqli_query($conexao, "SELECT * FROM cadastro WHERE email='$email' AND senha='$senha'");

    if(mysqli_num_rows($result) > 0){
        // login válido
        $_SESSION['email'] = $email;
        header('Location: principal.php');
        exit;
    } else {
        // se não tem cadastro, redireciona
        header('Location: cadastro.php');
        exit;
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <div class="login">
        <img src="img/prefeitura-caxias-do-sul.webp" alt="Logo">
        <h1>Login</h1>
        <form method="POST" action="login.php">
            <div class="email">
                <label for="email">Digite seu Email:*</label>
                <input name="email" id="email" type="email" placeholder="Digite aqui" required>
            </div>
            <div class="senha">
                <label for="senha">Digite sua Senha:*</label>
                <input name="senha" id="senha" type="password" placeholder="Digite aqui" required>
            </div>
            <div class="entrar">
                <button type="submit" name="submit" class="entrar">Entrar</button>
            </div>
        </form>
        <div class="link">
            Não tem uma conta? <a href="cadastro.php">Clique aqui</a>
        </div>
    </div>

</body>
</html>
