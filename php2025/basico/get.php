<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recebendo Valores em GET</title>
</head>
<body>
     <form action="get.php" method="get">
        Nome: <input type="text" name="nome" required>
        <br>
        Idade: <input type="number" name="idade" required>
        <br>
        <input type="submit" value="Enviar">
    </form>
    <?php
      if ($_SERVER["REQUEST_METHOD"] == "GET") {
          $nome = $_GET["nome"];
          $idade = $_GET["idade"];
          echo "<h2>Dados Recebidos</h2>";
          echo "Nome: " . $nome;
          echo "<br>";
          echo "Idade: " . $idade;
      }
    ?>
</body>
</html>