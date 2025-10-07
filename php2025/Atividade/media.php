<?php
session_start();

$novos_alunos = [
    ['nome' => 'Alice', 'nota' => 8.5],
    ['nome' => 'Bruno', 'nota' => 6.0],
    ['nome' => 'Carla', 'nota' => 9.2],
    ['nome' => 'Daniel', 'nota' => 7.5],
    ['nome' => 'Erica', 'nota' => 5.8],
    ['nome' => 'Felipe', 'nota' => 10.0],
    ['nome' => 'Giovana', 'nota' => 6.7],
    ['nome' => 'Hugo', 'nota' => 8.0],
    ['nome' => 'Ingrid', 'nota' => 7.1],
    ['nome' => 'Jonas', 'nota' => 9.5],
];
if (!isset($_SESSION['alunos'])) {
    $_SESSION['alunos'] = [];
}

if (count($_SESSION['alunos']) < 10) {
    $_SESSION['alunos'] = array_slice($novos_alunos, 0, 10);
}

$alunos = $_SESSION['alunos'];

$total_notas = 0;
$maior_nota = -1;
$nome_melhor_aluno = '';
$contagem_alunos = count($alunos);

if ($contagem_alunos > 0) {
    foreach ($alunos as $aluno) {
        $total_notas += $aluno['nota'];
        if ($aluno['nota'] > $maior_nota) {
            $maior_nota = $aluno['nota'];
            $nome_melhor_aluno = $aluno['nome'];
        }
    }

    $media_classe = $total_notas / $contagem_alunos;

    echo "<h1>Média e Melhor Aluno</h1>";
    echo "<p>Total de alunos cadastrados: <strong>{$contagem_alunos}</strong></p>";
    echo "<p>Média de nota da classe: <strong>" . number_format($media_classe, 2) . "</strong></p>";
    echo "<p>Aluno(a) com a maior nota ({$maior_nota}): <strong>{$nome_melhor_aluno}</strong></p>";

    echo "<h2>Listagem de Alunos:</h2>";
    echo "<ul>";
    foreach ($alunos as $aluno) {
        echo "<li>Nome: {$aluno['nome']} - Nota: {$aluno['nota']}</li>";
    }
    echo "</ul>";
} else {
    echo "<h1>Exercício 1: Média e Melhor Aluno</h1>";
    echo "<p>Nenhum aluno cadastrado na sessão.</p>";
}
?>