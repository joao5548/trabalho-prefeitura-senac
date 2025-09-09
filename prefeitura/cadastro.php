<?php
    if(isset($_POST['submit'])){
        include_once('config.php');
        
        // $id_usuario = $_POST['id_usuario'];
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $senha = $_POST['password'];

        #fazer verificação mysql se o CPF que o usuário digitou já existe

        // INSERT INTO `cadastro`(`id_usuario`, `Nome`, `cpf`, `email`, `senha`) VALUES ('8','joao','03216851052','jppenteado8@gmail.com','teste');
        // $result = mysqli_query($conexao, "INSERT INTO cadastro(id_usuario,Nome, cpf, email, senha) VALUES('$id_usuario', '$nome', '$cpf', '$email', '$senha')");
        $result = mysqli_query($conexao, "INSERT INTO cadastro (nome, cpf, email, senha) VALUES ('$nome', '$cpf', '$email', '$senha')");

        header('Location: principal.php');
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    
   <div class="login">
    <img src="img/prefeitura-caxias-do-sul.webp" alt="Logo">
    <h1>Cadastro</h1>

    <form action="cadastro.php" method="post" id="cadastroForm">
        <!--div class="id">
            <label for="id">Digite seu id:*</label>
            <input id="id" type="number" placeholder="Digite aqui">
        </div-->

        <div class="nome">
            <label for="nome">Digite seu Nome:*</label>
            <input id="nome" type="text" name="nome" placeholder="Digite aqui" required>
        </div>

        <div class="cpf">
            <label for="cpf">Digite seu CPF:*</label>
            <input id="cpf" type="text" name="cpf" placeholder="Digite aqui" required>
        </div>

        <div class="email">
            <label for="email">Digite seu Email:*</label>
            <input id="email" type="email" name="email" placeholder="Digite aqui" required>
        </div>

        <div class="senha">
            <label for="senha">Digite sua Senha:*</label>
            <input id="senha" type="password" name="password" placeholder="Digite aqui" required>
        </div>

        <button type="submit" name="submit">Cadastrar</button>
    </form> 

    <div class="link">
        Já tem uma conta? <a href="login.php">Clique aqui</a>
    </div>
</div>


<!--
<script>
    const form = document.getElementById("cadastroForm");

    form.addEventListener("submit", function(event) {
        event.preventDefault(); // evita envio automático

        // const id_usuario = document.getElementById("id_usuario").value.trim();
        const nome = document.getElementById("nome").value.trim();
        const cpf = document.getElementById("cpf").value.trim();
        const email = document.getElementById("email").value.trim();
        const senha = document.getElementById("senha").value.trim();

        if (nome === "" || cpf === "" || email === "" || senha === "") {
            alert("Por favor, preencha todos os campos obrigatórios!");
        } else {
            // redireciona para a página principal
            window.location.href = "principal.php";
        }
    });
</script>-->

</body>
</html>