<?php
session_start();


if (!isset($_SESSION['pessoas'])) {
    $_SESSION['pessoas'] = [];
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && count($_SESSION['pessoas']) < 10) {
    $pessoa = [
        'nome' => $_POST['nome'],
        'cidade' => $_POST['cidade'],
        'idade' => intval($_POST['idade']),
        'sexo' => $_POST['sexo']
    ];
    $_SESSION['pessoas'][] = $pessoa;
}

$pessoas = $_SESSION['pessoas'];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Pessoas</title>
</head>
<body>
    <h1>Cadastro de Pessoas</h1>
    <?php if (count($pessoas) < 10): ?>
        <form method="post">
            Nome: <input type="text" name="nome" required><br>
            Cidade: <input type="text" name="cidade" required><br>
            Idade: <input type="number" name="idade" required><br>
            Sexo: 
            <select name="sexo" required>
                <option value="M">Masculino</option>
                <option value="F">Feminino</option>
            </select><br>
            <input type="submit" value="Cadastrar">
        </form>
        <p>Pessoas cadastradas: <?php echo count($pessoas); ?> / 10</p>
    <?php else: ?>
        <h2>Listagem de Nomes e Idades</h2>
        <ul>
            <?php foreach ($pessoas as $p): ?>
                <li><?php echo $p['nome']; ?> - <?php echo $p['idade']; ?> anos</li>
            <?php endforeach; ?>
        </ul>
        <h2>Nomes de quem tem mais de 18 anos</h2>
        <ul>
            <?php foreach ($pessoas as $p): ?>
                <?php if ($p['idade'] > 18): ?>
                    <li><?php echo $p['nome']; ?></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>
        <h2>Quantidade de pessoas do sexo masculino</h2>
        <p>
            <?php
            $masculinos = 0;
            foreach ($pessoas as $p) {
                if ($p['sexo'] == 'M') $masculinos++;
            }
            echo $masculinos;
            ?>
        </p>
        <form method="post">
            <button type="submit" name="reset" value="1">Limpar Cadastro</button>
        </form>
        <?php
        if (isset($_POST['reset'])) {
            $_SESSION['pessoas'] = [];
            header("Location: cadastro_pessoas.php");
            exit;
        }
        ?>
    <?php endif; ?>
</body>
</html>