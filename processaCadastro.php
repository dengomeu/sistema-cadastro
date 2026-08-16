<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="cabecalho cabecalho-sucesso">
        <h2>Cadastro recebido com sucesso!</h2>
    </div>

    <div class="container">
        <h3 style="color: #4CAF50;">Dados do candidato:</h3>
        
        <?php
        $nome =$_POST['nome'];
        $idade =$_POST['idade'];
        $profissao =$_POST['profissao'];
        $salario =$_POST['salario'];
        $experiencia =$_POST['experiencia'];

        echo "<p><strong>Nome completo:</strong> " . $nome . "</p>";
        echo "<p><strong>Idade:</strong> " . $idade . " anos</p>";
        echo "<p><strong>Profissão:</strong> " . $profissao . "</p>";
        echo "<p><strong>Salário pretendido:</strong> R$ " . $salario . "</p>";
        echo "<p><strong>Experiência anterior:</strong> <br>" . $experiencia . "</p>";
        
        echo "<hr style='border: 1px solid #eee; margin: 20px 0;'>";

        echo "<div class='painel-destaque'>";
        echo "<p>Olá, <strong>" . $nome . "</strong>! As Lojas Brincos e Companhia fica feliz com o seu interesse em atuar como <strong>" . $profissao . "</strong>. Analisaremos seu perfil e o seu relato de experiência (" . $experiencia . ") com atenção. Boa sorte!</p>";
        echo "</div>";
        ?>

        <a href="cadastro.html" class="btn">Voltar ao Formulário</a>
    </div>

</body>
</html>