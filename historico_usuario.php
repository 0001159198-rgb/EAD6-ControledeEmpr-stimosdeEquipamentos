<?php
require_once 'funcoes.php';

$usuario_id = $_GET['id'] ?? null;

if(!$usuario_id) {
    header('Location: devolucao_usuario.php');
    exit;
}

$sql = "SELECT e.*, eq.nome as equipamento_nome, eq.codigo as eq_codigo
        FROM emprestimos e 
        JOIN equipamentos eq ON e.id_equipamento = eq.id 
        WHERE e.id_usuario = :id 
        ORDER BY e.data_emprestimo DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $usuario_id]);
$historico = $stmt->fetchAll();

$sql = "SELECT * FROM usuarios WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $usuario_id]);
$usuario = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Meu Historico</title>
</head>
<body>
    <nav>
        <a href="index.php">Dashboard</a>
        <a href="equipamentos.php">Equipamentos</a>
        <a href="usuarios.php">Usuarios</a>
        <a href="novo_emprestimo.php">Novo Emprestimo</a>
        <a href="devolucao_usuario.php">Minhas Devolucoes</a>
    </nav>

    <div class="container">
        <a href="devolucao_usuario.php?usuario_id=<?= $usuario_id ?>" class="voltar">Voltar</a>
        
        <h1>Meu Historico de Emprestimos</h1>
        
        <div class="usuario-info">
            <h2><?= htmlspecialchars($usuario['nome_completo']) ?></h2>
            <p><?= $usuario['email'] ?> | <?= $usuario['telefone'] ?> | <?= $usuario['tipo_usuario'] ?></p>
        </div>
        
        <div class="table-responsive">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Data Emprestimo</th>
                        <th>Data Previsao</th>
                        <th>Data Devolucao</th>
                        <th>Status</th>
                        <th>Avaliacao</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($historico as $item):
                        $devolveuNoPrazo = false;
                        $devolveuAtrasado = false;
                        
                        if($item['status'] == 'devolvido' && $item['data_devolucao']) {
                            if($item['data_devolucao'] <= $item['data_previsao']) {
                                $devolveuNoPrazo = true;
                            } else {
                                $devolveuAtrasado = true;
                            }
                        }
                    ?>
                    <tr class="<?= $devolveuNoPrazo ? 'linha-sucesso' : '' ?>">
                        <td>
                            <strong><?= htmlspecialchars($item['equipamento_nome']) ?></strong><br>
                            <small>Cod: <?= $item['eq_codigo'] ?></small>
                        </td>
                        <td><?= date('d/m/Y', strtotime($item['data_emprestimo'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($item['data_previsao'])) ?></td>
                        <td><?= $item['data_devolucao'] ? date('d/m/Y', strtotime($item['data_devolucao'])) : '-' ?></td>
                        <td>
                            <span class="badge <?= $item['status'] ?>">
                                <?= strtoupper($item['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if($devolveuNoPrazo): ?>
                                <span class="badge-success">Devolveu no Prazo</span>
                            <?php elseif($devolveuAtrasado): ?>
                                <span class="badge-warning">Devolveu com Atraso</span>
                            <?php else: ?>
                                <span class="badge-neutral">Em andamento</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>