<?php 
require_once 'funcoes.php'; 
$resumo = getResumo($pdo);

// Filtros e Buscas
$busca = $_GET['busca'] ?? '';
$status_filtro = $_GET['status_filtro'] ?? '';

$sql = "SELECT e.*, eq.nome as eq_nome, eq.status as eq_status, u.nome_completo as u_nome 
        FROM emprestimos e 
        JOIN equipamentos eq ON e.id_equipamento = eq.id 
        JOIN usuarios u ON e.id_usuario = u.id WHERE 1=1";

if ($busca) {
    $busca_like = '%' . $busca . '%';
    $stmt = $pdo->prepare($sql . " AND (u.nome_completo LIKE :busca OR eq.nome LIKE :busca)");
    $stmt->execute(['busca' => $busca_like]);
    $emprestimos = $stmt->fetchAll();
} else if ($status_filtro) {
    $stmt = $pdo->prepare($sql . " AND e.status = :status");
    $stmt->execute(['status' => $status_filtro]);
    $emprestimos = $stmt->fetchAll();
} else {
    $emprestimos = $pdo->query($sql)->fetchAll();
}

// Processar devolucao via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['devolver'])) {
    $id_emprestimo = $_POST['id_emprestimo'];
    $id_equipamento = $_POST['id_equipamento'];
    $resultado_devolucao = registrarDevolucao($pdo, $id_emprestimo, $id_equipamento);
    
    if($resultado_devolucao['success']) {
        echo "<script>alert('{$resultado_devolucao['message']}'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('{$resultado_devolucao['message']}');</script>";
    }
}

atualizarStatusAtrasados($pdo);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css"> 
    <title>Sistema de Gestao de Emprestimos</title>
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
        <h1>Resumo do Sistema</h1>
        <div class="dashboard">
            <div class="card">
                <h3>Total de Equipamentos</h3>
                <p class="numero"><?= $resumo['total_eq'] ?></p>
            </div>
            <div class="card">
                <h3>Equipamentos Emprestados</h3>
                <p class="numero"><?= $resumo['emprestados'] ?></p>
            </div>
            <div class="card danger">
                <h3>Emprestimos em Atraso</h3>
                <p class="numero"><?= $resumo['atrasados'] ?></p>
            </div>
        </div>

        <hr>

        <h2>Filtros de Pesquisa</h2>
        <form method="GET" class="form-filtros">
            <div class="filtros-group">
                <input type="text" name="busca" id="busca" placeholder="Buscar por nome do usuario ou equipamento" value="<?= htmlspecialchars($busca) ?>">
                <select name="status_filtro">
                    <option value="">Todos os Status</option>
                    <option value="emprestado" <?= $status_filtro == 'emprestado' ? 'selected' : '' ?>>Emprestado</option>
                    <option value="devolvido" <?= $status_filtro == 'devolvido' ? 'selected' : '' ?>>Devolvido</option>
                    <option value="atrasado" <?= $status_filtro == 'atrasado' ? 'selected' : '' ?>>Atrasado</option>
                </select>
                <button type="submit">Buscar</button>
                <?php if($busca || $status_filtro): ?>
                    <a href="index.php" class="btn-limpar">Limpar Filtros</a>
                <?php endif; ?>
            </div>
        </form>

        <h2>Listagem de Emprestimos</h2>
        
        <?php if(empty($emprestimos)): ?>
            <div class="alert alert-info">
                Nenhum emprestimo encontrado.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="tabela" id="tabelaEmprestimos">
                    <thead>
                        <tr>
                            <th>Equipamento</th>
                            <th>Usuario</th>
                            <th>Data Emprestimo</th>
                            <th>Data Previsao</th>
                            <th>Data Devolucao</th>
                            <th>Status</th>
                            <th>Avaliacao</th>
                            <th>Acoes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($emprestimos as $emp): 
                            $hoje = date('Y-m-d');
                            $isAtrasado = ($emp['status'] == 'emprestado' && $emp['data_previsao'] < $hoje);
                            $devolveuNoPrazo = false;
                            $devolveuAtrasado = false;
                            
                            if($emp['status'] == 'devolvido' && $emp['data_devolucao']) {
                                if($emp['data_devolucao'] <= $emp['data_previsao']) {
                                    $devolveuNoPrazo = true;
                                } else {
                                    $devolveuAtrasado = true;
                                }
                            }
                            
                            if($isAtrasado && $emp['status'] != 'atrasado') {
                                $emp['status'] = 'atrasado';
                            }
                        ?>
                        <tr class="<?= $isAtrasado ? 'linha-atraso' : ($devolveuNoPrazo ? 'linha-sucesso' : '') ?>">
                            <td>
                                <strong><?= htmlspecialchars($emp['eq_nome']) ?></strong><br>
                                <small>Codigo: <?= htmlspecialchars($emp['id_equipamento']) ?></small>
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($emp['u_nome']) ?></strong><br>
                                <small>ID: <?= $emp['id_usuario'] ?></small>
                            </td>
                            <td><?= date('d/m/Y', strtotime($emp['data_emprestimo'])) ?></td>
                            <td>
                                <?= date('d/m/Y', strtotime($emp['data_previsao'])) ?>
                                <?php if($isAtrasado): ?>
                                    <br><small class="text-danger">Atrasado!</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($emp['data_devolucao']): ?>
                                    <?= date('d/m/Y', strtotime($emp['data_devolucao'])) ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $emp['status'] ?>">
                                    <?php 
                                    if($isAtrasado) {
                                        echo 'EM ATRASO';
                                    } else {
                                        switch($emp['status']) {
                                            case 'emprestado':
                                                echo 'EMPRESTADO';
                                                break;
                                            case 'devolvido':
                                                echo 'DEVOLVIDO';
                                                break;
                                            case 'atrasado':
                                                echo 'ATRASADO';
                                                break;
                                            default:
                                                echo strtoupper($emp['status']);
                                        }
                                    }
                                    ?>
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
                            <td>
                                <?php if($emp['status'] == 'emprestado' || $isAtrasado): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Confirmar devolucao do equipamento?')">
                                        <input type="hidden" name="id_emprestimo" value="<?= $emp['id'] ?>">
                                        <input type="hidden" name="id_equipamento" value="<?= $emp['id_equipamento'] ?>">
                                        <button type="submit" name="devolver" class="btn-success btn-small">
                                            Dar Baixa
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <a href="historico.php?tipo=equipamento&id=<?= $emp['id_equipamento'] ?>" 
                                   class="btn-info btn-small">
                                    Historico
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="script.js"></script>
</body>
</html>