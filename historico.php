<?php
require_once 'funcoes.php';

$tipo = $_GET['tipo'] ?? '';
$id = $_GET['id'] ?? null;

if ($tipo == 'equipamento' && $id) {
    $historico = getHistoricoEquipamento($pdo, $id);
    $titulo = "Historico do Equipamento";
} elseif ($tipo == 'usuario' && $id) {
    $historico = getHistoricoUsuario($pdo, $id);
    $titulo = "Historico do Usuario";
} else {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title><?= $titulo ?></title>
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
        <a href="javascript:history.back()" class="voltar">Voltar</a>
        
        <h1><?= $titulo ?></h1>
        
        <div class="table-responsive">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Data Emprestimo</th>
                        <th>Data Previsao</th>
                        <th>Data Devolucao</th>
                        <th>Status</th>
                        <th>Avaliacao</th>
                        <?php if($tipo == 'equipamento'): ?>
                            <th>Usuario</th>
                        <?php else: ?>
                            <th>Equipamento</th>
                        <?php endif; ?>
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
                                <span class="badge-neutral">-</span>
                            <?php endif; ?>
                        </td>
                        <?php if($tipo == 'equipamento'): ?>
                            <td><?= $item['usuario_nome'] ?></td>
                        <?php else: ?>
                            <td><?= $item['equipamento_nome'] ?></td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>