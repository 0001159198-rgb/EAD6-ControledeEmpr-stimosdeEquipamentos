<?php
require_once 'funcoes.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['acao'])) {
        switch ($_POST['acao']) {
            case 'cadastrar':
                $dados = [
                    'codigo' => $_POST['codigo'],
                    'nome_completo' => $_POST['nome_completo'],
                    'email' => $_POST['email'],
                    'telefone' => $_POST['telefone'],
                    'tipo_usuario' => $_POST['tipo_usuario']
                ];
                $resultado = cadastrarUsuario($pdo, $dados);
                break;
            case 'atualizar':
                $dados = [
                    'codigo' => $_POST['codigo'],
                    'nome_completo' => $_POST['nome_completo'],
                    'email' => $_POST['email'],
                    'telefone' => $_POST['telefone'],
                    'tipo_usuario' => $_POST['tipo_usuario']
                ];
                $resultado = atualizarUsuario($pdo, $_POST['id'], $dados);
                break;
            case 'remover':
                $resultado = removerUsuario($pdo, $_POST['id']);
                break;
        }
    }
}

$usuarios = listarUsuarios($pdo);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Gerenciar Usuarios</title>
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
        
        <h1>Cadastro de Usuarios</h1>
        
        <?php if(isset($resultado)): ?>
            <div class="alert <?= $resultado['success'] ? 'alert-success' : 'alert-error' ?>">
                <?= $resultado['message'] ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="formulario">
            <input type="hidden" name="acao" value="cadastrar">
            <div class="form-group">
                <input type="text" name="codigo" placeholder="Codigo" required>
                <input type="text" name="nome_completo" placeholder="Nome Completo" required>
                <input type="email" name="email" placeholder="E-mail" required>
                <input type="tel" name="telefone" placeholder="Telefone" required>
                <select name="tipo_usuario" required>
                    <option value="">Tipo de Usuario</option>
                    <option value="aluno">Aluno</option>
                    <option value="professor">Professor</option>
                </select>
                <button type="submit">Cadastrar Usuario</button>
            </div>
        </form>
        
        <h2>Lista de Usuarios</h2>
        <div class="table-responsive">
            <table class="tabela">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Tipo</th>
                        <th>Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($usuarios as $user): ?>
                    <tr>
                        <form method="POST" style="display: inline;">
                            <td><input type="text" name="codigo" value="<?= $user['codigo'] ?>" required></td>
                            <td><input type="text" name="nome_completo" value="<?= $user['nome_completo'] ?>" required></td>
                            <td><input type="email" name="email" value="<?= $user['email'] ?>" required></td>
                            <td><input type="tel" name="telefone" value="<?= $user['telefone'] ?>" required></td>
                            <td>
                                <select name="tipo_usuario" required>
                                    <option value="aluno" <?= $user['tipo_usuario'] == 'aluno' ? 'selected' : '' ?>>Aluno</option>
                                    <option value="professor" <?= $user['tipo_usuario'] == 'professor' ? 'selected' : '' ?>>Professor</option>
                                </select>
                            </td>
                            <td>
                                <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                <button type="submit" name="acao" value="atualizar" class="btn-primary">Atualizar</button>
                                <button type="submit" name="acao" value="remover" class="btn-danger" onclick="return confirm('Tem certeza?')">Remover</button>
                                <a href="historico_usuario.php?id=<?= $user['id'] ?>" class="btn-info">Historico</a>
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