<?php
require_once 'funcoes.php';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['acao'])) {
        switch ($_POST['acao']) {
            case 'cadastrar':
                $dados = [
                    'codigo' => $_POST['codigo'],
                    'nome' => $_POST['nome'],
                    'categoria' => $_POST['categoria'],
                    'numero_patrimonio' => $_POST['numero_patrimonio'],
                    'estado_conservacao' => $_POST['estado_conservacao']
                ];
                $resultado = cadastrarEquipamento($pdo, $dados);
                break;
            case 'atualizar':
                $dados = [
                    'codigo' => $_POST['codigo'],
                    'nome' => $_POST['nome'],
                    'categoria' => $_POST['categoria'],
                    'numero_patrimonio' => $_POST['numero_patrimonio'],
                    'estado_conservacao' => $_POST['estado_conservacao']
                ];
                $resultado = atualizarEquipamento($pdo, $_POST['id'], $dados);
                break;
            case 'remover':
                $resultado = removerEquipamento($pdo, $_POST['id']);
                break;
        }
    }
}

$equipamentos = listarEquipamentos($pdo);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Gerenciar Equipamentos</title>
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
        
        <h1>Cadastro de Equipamentos</h1>
        
        <?php if(isset($resultado)): ?>
            <div class="alert <?= $resultado['success'] ? 'alert-success' : 'alert-error' ?>">
                <?= $resultado['message'] ?>
            </div>
        <?php endif; ?>
        
        <!-- Formulário de Cadastro -->
        <form method="POST" class="formulario">
            <input type="hidden" name="acao" value="cadastrar">
            <div class="form-group">
                <input type="text" name="codigo" placeholder="Codigo" required>
                <input type="text" name="nome" placeholder="Nome do Equipamento" required>
                <input type="text" name="categoria" placeholder="Categoria" required>
                <input type="text" name="numero_patrimonio" placeholder="Numero de Patrimonio" required>
                <select name="estado_conservacao" required>
                    <option value="">Estado de Conservacao</option>
                    <option value="novo">Novo</option>
                    <option value="bom">Bom</option>
                    <option value="regular">Regular</option>
                    <option value="ruim">Ruim</option>
                </select>
                <button type="submit">Cadastrar Equipamento</button>
            </div>
        </form>
        
        <h2>Lista de Equipamentos</h2>
        <div class="table-responsive">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Patrimonio</th>
                        <th>Estado</th>
                        <th>Status</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($equipamentos as $eq): ?>
                    <tr>
                        <form method="POST" style="display: inline;">
                            <td><input type="text" name="codigo" value="<?= $eq['codigo'] ?>" required></td>
                            <td><input type="text" name="nome" value="<?= $eq['nome'] ?>" required></td>
                            <td><input type="text" name="categoria" value="<?= $eq['categoria'] ?>" required></td>
                            <td><input type="text" name="numero_patrimonio" value="<?= $eq['numero_patrimonio'] ?>" required></td>
                            <td>
                                <select name="estado_conservacao" required>
                                    <option value="novo" <?= $eq['estado_conservacao'] == 'novo' ? 'selected' : '' ?>>Novo</option>
                                    <option value="bom" <?= $eq['estado_conservacao'] == 'bom' ? 'selected' : '' ?>>Bom</option>
                                    <option value="regular" <?= $eq['estado_conservacao'] == 'regular' ? 'selected' : '' ?>>Regular</option>
                                    <option value="ruim" <?= $eq['estado_conservacao'] == 'ruim' ? 'selected' : '' ?>>Ruim</option>
                                </select>
                            </td>
                            <td>
                                <span class="badge <?= $eq['status'] ?>">
                                    <?= strtoupper($eq['status']) ?>
                                </span>
                            </td>
                            <td>
                                <input type="hidden" name="id" value="<?= $eq['id'] ?>">
                                <button type="submit" name="acao" value="atualizar" class="btn-primary">Atualizar</button>
                                <button type="submit" name="acao" value="remover" class="btn-danger" onclick="return confirm('Tem certeza?')">Remover</button>
                                <a href="historico.php?tipo=equipamento&id=<?= $eq['id'] ?>" class="btn-info">Historico</a>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>