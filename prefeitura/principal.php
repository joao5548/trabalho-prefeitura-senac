<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Principal</title>
    <link rel="stylesheet" href="principal.css">
</head>
<body>
    
    <div class="principal">
        <div class="cabecalho">
            <img src="img/156901EE-21FD-44B9-B59F-544F21AC1416_4_5005_c.jpeg">
            <ul>
                <li><a href="https://caxias.rs.gov.br/" class="inicio"><I></I>Prefeitura</a></li>

                <li><a href="login.php" class="login">Login</a></li>
                
                <li><a href="https://api.whatsapp.com/send/?phone=5554991009426&text&type=phone_number&app_absent=0" class="contato">Entre em contato</a></li>
            </ul>
        </div>
        <img class="caxias" src="img/7cd80e5.jpg">

        <div class="meio">
            <p class="paragrafo">A empresa fundada por João e Germano nasceu com um propósito que vai além de oferecer produtos e serviços de qualidade: ela também acredita no poder de transformar vidas por meio do impacto social positivo. Desde o início, os sócios sempre tiveram a preocupação de contribuir com o desenvolvimento do bairro em que estão inseridos, buscando não apenas o crescimento do negócio, mas também o bem-estar da comunidade. Pensando nisso, a empresa tem como meta implementar projetos e parcerias sociais que ajudem a melhorar a vida dos moradores do bairro. Algumas sugestões e iniciativas que fazem parte desse compromisso incluem: Oferecer cursos gratuitos de capacitação profissional para jovens e adultos da região, ajudando na geração de emprego e renda; Criar um espaço cultural ou recreativo próximo à empresa, com oficinas de arte, informática e atividades esportivas; Promover feiras comunitárias, com exposição de produtos locais, artesanato e serviços gratuitos como aferição de pressão e orientação jurídica; Apoiar escolas do bairro com doações de materiais e palestras educativas sobre empreendedorismo, meio ambiente e cidadania; Colaborar com mutirões de limpeza, jardinagem e revitalização de espaços públicos, ajudando a deixar o bairro mais bonito, seguro e agradável para todos. João e Germano acreditam que uma empresa de sucesso é aquela que cresce junto com as pessoas à sua volta. Por isso, estão sempre abertos ao diálogo com a comunidade e dispostos a ouvir ideias, necessidades e parcerias que façam a diferença. Investir na comunidade é investir no futuro de todos.</p>

            <div class="sugestao">
            <a href="sugestao.php" class="link">Sugestão</a>
            <button type="button" class="botao" id="excluirBtn">Sair do usuario</button>
            </div>
            <script>
            const btn = document.getElementById('excluirBtn');

            btn.addEventListener('click', () => {
            alert('Você saiu da sua conta!');  // mostra o aviso
            window.location.href = 'login.php';  // redireciona para página de cadastro
            });
        </script>
        </div>

        <div class="rodape">
            <div class="dados">
            <p>Rua Alfredo Chaves, 1333</p>
            <p>Caxias do Sul, RS — CEP 95020-460</p>
            <p>(54) 99100-9426 — jppenteado8@gmail.com</p>
            </div>
            <div class="dados2">
                <p>© 2025 Prefeitura de Caxias do Sul</p>
            </div>
        </div>

    </div>

</body>
</html>