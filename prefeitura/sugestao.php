<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once('config.php');

if($_SERVER['REQUEST_METHOD'] === 'POST'){  // garante que é POST
    $sugestao = $_POST['sugestao'] ?? '';
    $bairro = $_POST['bairro'] ?? '';

    if(!empty($sugestao) && !empty($bairro)){
        $sql = "INSERT INTO sugestao (sugestao, bairro) VALUES ('$sugestao', '$bairro')";
        $result = mysqli_query($conexao, $sql);

        if($result){
            echo "<script>alert('Sugestão enviada com sucesso!'); window.location.href='sugestao.php';</script>";
        } else {
            die("Erro ao salvar: " . mysqli_error($conexao));
        }
    } else {
        echo "<script>alert('Preencha todos os campos!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sugestão</title>
    <link rel="stylesheet" href="sugestao.css">
</head>
<body>
    
    <div class="corpo">
        <div class="cabecalho">
            <img src="img/156901EE-21FD-44B9-B59F-544F21AC1416_4_5005_c.jpeg">
            <ul>
                <li><a href="principal.php" class="inicio">Inicio</a></li>
                <li><a href="login.php" class="login">Login</a></li>
                <li><a href="https://web.whatsapp.com/" class="contato">Entre em contato</a></li>
            </ul>
        </div>

        <div class="area">
            <h2>Sugestão</h2>
            
            <!-- Formulário -->
            <form method="POST" action="sugestao.php">
                <textarea class="sug" name="sugestao" maxlength="500" placeholder="Digite aqui sua sugestão" required></textarea><br><br>
                
                <label for="bairro">Selecione seu bairro:</label>
                <select id="bairro" name="bairro" required>
                    <option value="">-- Escolha um bairro --</option>
                    <option value="Centro">Centro</option>
                    <option value="Sagrada Família">Sagrada Família</option>
                    <option value="Exposição">Exposição</option>
                    <option value="Moinhos de Vento">Moinhos de Vento</option>
                    <option value="Maria Goretti">Maria Goretti</option>
                    <option value="Pioneiro">Pioneiro</option>
                    <option value="Cruzeiro">Cruzeiro</option>
                    <option value="Panazzolo">Panazzolo</option>
                    <option value="Serrano">Serrano</option>
                    <option value="São Leopoldo">São Leopoldo</option>
                    <option value="São Caetano">São Caetano</option>
                    <option value="Jardim América">Jardim América</option>
                    <option value="São Victor Cohab">São Victor Cohab</option>
                    <option value="Charqueadas">Charqueadas</option>
                    <option value="Cidade Nova">Cidade Nova</option>
                    <option value="Desvio Rizzo">Desvio Rizzo</option>
                    <option value="Forqueta">Forqueta</option>
                    <option value="Interlagos">Interlagos</option>
                    <option value="Pedancino">Pedancino</option>
                    <option value="Rio Branco">Rio Branco</option>
                    <option value="Santa Catarina">Santa Catarina</option>
                    <option value="Santa Felicidade">Santa Felicidade</option>
                    <option value="São José">São José</option>
                    <option value="Vila Ipiranga">Vila Ipiranga</option>
                    <option value="Vila Verde">Vila Verde</option>
                    <option value="Universitário">Universitário</option>
                    <option value="Margarida">Margarida</option>
                    <option value="Salgado Filho">Salgado Filho</option>
                    <option value="Madureira">Madureira</option>
                    <option value="Montanha">Montanha</option>
                </select>

                <br><br><br><br><br><br><br><br>
                <div class="botao">
                    <button type="submit" name="submit">Enviar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
