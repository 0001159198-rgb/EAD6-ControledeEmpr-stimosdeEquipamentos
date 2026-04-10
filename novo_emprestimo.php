<?php
require_once 'funcoes.php';

$usuarios = listarUsuarios($pdo);
$equipamentos = $pdo->query("SELECT * FROM equipamentos WHERE status = 'disponivel'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dados = [
        'id_usuario' => $_POST['id_usuario'],
        'id_equipamento' => $_POST['id_equipamento'],
        'data_emprestimo' => $_POST['data_emprestimo'],
        'data_previsao' => $_POST['data_previsao']
    ];
    $resultado = registrarEmprestimo($pdo, $dados);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Novo Emprestimo</title>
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
        <a href="index.php" class="voltar">Voltar ao Dashboard</a>
        
        <h1>Registrar Novo Emprestimo</h1>
        
        <?php if(isset($resultado)): ?>
            <div class="alert <?= $resultado['success'] ? 'alert-success' : 'alert-error' ?>">
                <?= $resultado['message'] ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="formulario-emp">
            <div class="form-group">
                <label>Usuario:</label>
                <select name="id_usuario" required>
                    <option value="">Selecione um usuario</option>
                    <?php foreach($usuarios as $user): ?>
                        <option value="<?= $user['id'] ?>"><?= $user['nome_completo'] ?> (<?= $user['tipo_usuario'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Equipamento:</label>
                <select name="id_equipamento" required>
                    <option value="">Selecione um equipamento</option>
                    <?php foreach($equipamentos as $eq): ?>
                        <option value="<?= $eq['id'] ?>"><?= $eq['nome'] ?> - <?= $eq['codigo'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Data do Emprestimo:</label>
                <input type="date" name="data_emprestimo" value="<?= date('Y-m-d') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Data Prevista para Devolucao:</label>
                <input type="date" name="data_previsao" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
            </div>
            
            <button type="submit" class="btn-success">Registrar Emprestimo</button>
        </form>
    </div>
</body>
</html>