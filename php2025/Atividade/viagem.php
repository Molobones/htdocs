<?php

function calcularViagem($distancia, $precoCombustivel, $consumoMedio, $numPedagios, $custoPedagio) {
    $litros = $distancia / $consumoMedio;
    $custoCombustivel = $litros * $precoCombustivel;
    $custoPedagios = $numPedagios * $custoPedagio;
    $custoTotal = $custoCombustivel + $custoPedagios;
    return [
        'litros' => $litros,
        'custoCombustivel' => $custoCombustivel,
        'custoPedagios' => $custoPedagios,
        'custoTotal' => $custoTotal
    ];
}

$resultado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $distancia = floatval($_POST['distancia']);
    $precoCombustivel = floatval($_POST['preco_combustivel']);
    $consumoMedio = floatval($_POST['consumo_medio']);
    $numPedagios = intval($_POST['num_pedagios']);
    $custoPedagio = floatval($_POST['custo_pedagio']);

    $resultado = calcularViagem($distancia, $precoCombustivel, $consumoMedio, $numPedagios, $custoPedagio);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Custo de Viagem</title>
</head>
<body>
    <h1>Calculadora de Custo de Viagem</h1>
    <form method="post">
        Distância da viagem (km): <input type="number" step="0.01" name="distancia" required><br>
        Preço do combustível por litro: <input type="number" step="0.01" name="preco_combustivel" required><br>
        Consumo médio do veículo (km/l): <input type="number" step="0.01" name="consumo_medio" required><br>
        Número de pedágios: <input type="number" name="num_pedagios" required><br>
        Custo médio por pedágio: <input type="number" step="0.01" name="custo_pedagio" required><br>
        <input type="submit" value="Calcular">
    </form>

    <?php if ($resultado): ?>
        <h2>Resultados</h2>
        <p>Litros de combustível necessários: <strong><?php echo number_format($resultado['litros'], 2); ?></strong></p>
        <p>Custo total do combustível: <strong>R$ <?php echo number_format($resultado['custoCombustivel'], 2); ?></strong></p>
        <p>Custo total dos pedágios: <strong>R$ <?php echo number_format($resultado['custoPedagios'], 2); ?></strong></p>
        <p>Custo total da viagem: <strong>R$ <?php echo number_format($resultado['custoTotal'], 2); ?></strong></p>
    <?php endif; ?>
</body>
</html>