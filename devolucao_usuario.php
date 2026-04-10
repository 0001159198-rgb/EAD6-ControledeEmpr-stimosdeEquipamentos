<?php
require_once 'funcoes.php';

session_start();

// Simular login do usuario
if (!isset($_GET['usuario_id']) && !isset($_SESSION['usuario_id'])) {
    $usuarios = listarUsuarios($pdo);
    $mostrar_lista = true;
} else {
    $usuario_id = $_GET['usuario_id'] ?? $_SESSION['usuario_id'];
    $_SESSION['usuario_id'] = $usuario_id;
    $mostrar_lista = false;
    
    $sql = "SELECT e.*, eq.nome as eq_nome, eq.codigo as eq_codigo, eq.numero_patrimonio
            FROM emprestimos e 
            JOIN equipamentos eq ON e.id_equipamento = eq.id 
            WHERE e.id_usuario = :id_usuario AND (e.status = 'emprestado' OR e.status = 'atrasado')
            ORDER BY e.data_previsao ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id_usuario' => $usuario_id]);
    $emprestimos_ativos = $stmt->fetchAll();
    
    $sql = "SELECT * FROM usuarios WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $usuario_id]);
    $usuario = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['devolver'])) {
    $id_emprestimo = $_POST['id_emprestimo'];
    $id_equipamento = $_POST['id_equipamento'];
    $resultado = registrarDevolucao($pdo, $id_emprestimo, $id_equipamento);
    
    if($resultado['success']) {
        echo "<script>alert('{$resultado['message']}'); window.location.href = 'devolucao_usuario.php?usuario_id={$usuario_id}';</script>";
    } else {
        echo "<script>alert('{$resultado['message']}');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Devolucao de Equipamentos</title>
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
        <h1>Devolucao de Equipamentos</h1>
        
        <?php if(isset($mostrar_lista) && $mostrar_lista): ?>
            <div class="alert alert-info">
                <h3>Selecione seu usuario:</h3>
                <div class="usuarios-lista">
                    <?php foreach($usuarios as $user): ?>
                        <a href="devolucao_usuario.php?usuario_id=<?= $user['id'] ?>" class="usuario-card">
                            <strong><?= htmlspecialchars($user['nome_completo']) ?></strong><br>
                            <small><?= $user['tipo_usuario'] ?> - <?= $user['email'] ?></small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php elseif(empty($emprestimos_ativos)): ?>
            <div class="alert alert-success">
                <h3>Parabens!</h3>
                <p>Voce nao possui nenhum equipamento emprestado no momento.</p>
                <p>Todos os seus equipamentos foram devolvidos dentro do prazo.</p>
                <a href="index.php" class="btn-primary">Voltar ao Inicio</a>
            </div>
        <?php else: ?>
            <div class="usuario-info">
                <h2>Bem vindo, <?= htmlspecialchars($usuario['nome_completo']) ?>!</h2>
                <p>Email: <?= $usuario['email'] ?> | Telefone: <?= $usuario['telefone'] ?></p>
                <p>Voce possui <?= count($emprestimos_ativos) ?> equipamento(s) para devolver.</p>
            </div>
            
            <div class="table-responsive">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Equipamento</th>
                            <th>Codigo</th>
                            <th>Patrimonio</th>
                            <th>Data Emprestimo</th>
                            <th>Data Previsao</th>
                            <th>Status</th>
                            <th>Acao</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($emprestimos_ativos as $emp):
                            $hoje = date('Y-m-d');
                            $esta_atrasado = $emp['data_previsao'] < $hoje;
                            $dias_restantes = (strtotime($emp['data_previsao']) - strtotime($hoje)) / 86400;
                        ?>
                        <tr class="<?= $esta_atrasado ? 'linha-atraso' : '' ?>">
                            <td><strong><?= htmlspecialchars($emp['eq_nome']) ?></strong></td>
                            <td><?= $emp['eq_codigo'] ?></td>
                            <td><?= $emp['numero_patrimonio'] ?></td>
                            <td><?= date('d/m/Y', strtotime($emp['data_emprestimo'])) ?></td>
                            <td>
                                <?= date('d/m/Y', strtotime($emp['data_previsao'])) ?>
                                <?php if(!$esta_atrasado): ?>
                                    <br><small class="text-success">Faltam <?= ceil($dias_restantes) ?> dias</small>
                                <?php else: ?>
                                    <br><small class="text-danger">Atrasado ha <?= abs(floor($dias_restantes)) ?> dias</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= $esta_atrasado ? 'atrasado' : 'emprestado' ?>">
                                    <?= $esta_atrasado ? 'ATRASADO' : 'EMPRESTADO' ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Confirmar devolucao do equipamento <?= htmlspecialchars($emp['eq_nome']) ?>?')">
                                    <input type="hidden" name="id_emprestimo" value="<?= $emp['id'] ?>">
                                    <input type="hidden" name="id_equipamento" value="<?= $emp['id_equipamento'] ?>">
                                    <button type="submit" name="devolver" class="btn-success">
                                        Ja Devolvi
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="historico-link">
                <a href="historico_usuario.php?id=<?= $usuario_id ?>" class="btn-info">
                    Ver Meu Historico de Emprestimos
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>