<?php
// Configuração do Banco de Dados
$host = 'localhost';
$dbname = 'sistema_emprestimos';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

// Funções de Equipamentos
function cadastrarEquipamento($pdo, $dados) {
    try {
        $sql = "INSERT INTO equipamentos (codigo, nome, categoria, numero_patrimonio, estado_conservacao, status) 
                VALUES (:codigo, :nome, :categoria, :numero_patrimonio, :estado_conservacao, 'disponivel')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        return ['success' => true, 'message' => 'Equipamento cadastrado com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao cadastrar: ' . $e->getMessage()];
    }
}

function listarEquipamentos($pdo) {
    $sql = "SELECT * FROM equipamentos ORDER BY nome";
    return $pdo->query($sql)->fetchAll();
}

function atualizarEquipamento($pdo, $id, $dados) {
    try {
        $sql = "UPDATE equipamentos SET codigo=:codigo, nome=:nome, categoria=:categoria, 
                numero_patrimonio=:numero_patrimonio, estado_conservacao=:estado_conservacao 
                WHERE id=:id";
        $dados['id'] = $id;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        return ['success' => true, 'message' => 'Equipamento atualizado com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao atualizar: ' . $e->getMessage()];
    }
}

function removerEquipamento($pdo, $id) {
    try {
        // Verificar se existe empréstimos ativos (não devolvidos)
        $sql = "SELECT COUNT(*) FROM emprestimos WHERE id_equipamento = :id AND status != 'devolvido'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $emprestimos_ativos = $stmt->fetchColumn();
        
        if($emprestimos_ativos > 0) {
            return ['success' => false, 'message' => 'Nao e possivel remover equipamento com emprestimos ativos!'];
        }
        
        // Verificar se existe empréstimos finalizados (devolvidos)
        $sql = "SELECT COUNT(*) FROM emprestimos WHERE id_equipamento = :id AND status = 'devolvido'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $emprestimos_finalizados = $stmt->fetchColumn();
        
        if($emprestimos_finalizados > 0) {
            // Remove os empréstimos finalizados
            $sql = "DELETE FROM emprestimos WHERE id_equipamento = :id AND status = 'devolvido'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
        }
        
        // Agora remove o equipamento
        $sql = "DELETE FROM equipamentos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return ['success' => true, 'message' => 'Equipamento removido com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao remover: ' . $e->getMessage()];
    }
}

// Funções de Usuários
function cadastrarUsuario($pdo, $dados) {
    try {
        $sql = "INSERT INTO usuarios (codigo, nome_completo, email, telefone, tipo_usuario) 
                VALUES (:codigo, :nome_completo, :email, :telefone, :tipo_usuario)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        return ['success' => true, 'message' => 'Usuario cadastrado com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao cadastrar: ' . $e->getMessage()];
    }
}

function listarUsuarios($pdo) {
    $sql = "SELECT * FROM usuarios ORDER BY nome_completo";
    return $pdo->query($sql)->fetchAll();
}

function atualizarUsuario($pdo, $id, $dados) {
    try {
        $sql = "UPDATE usuarios SET codigo=:codigo, nome_completo=:nome_completo, email=:email, 
                telefone=:telefone, tipo_usuario=:tipo_usuario WHERE id=:id";
        $dados['id'] = $id;
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        return ['success' => true, 'message' => 'Usuario atualizado com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao atualizar: ' . $e->getMessage()];
    }
}

function removerUsuario($pdo, $id) {
    try {
        // Verificar se existe empréstimos ativos (não devolvidos)
        $sql = "SELECT COUNT(*) FROM emprestimos WHERE id_usuario = :id AND status != 'devolvido'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $emprestimos_ativos = $stmt->fetchColumn();
        
        if($emprestimos_ativos > 0) {
            return ['success' => false, 'message' => 'Nao e possivel remover usuario com emprestimos ativos!'];
        }
        
        // Verificar se existe empréstimos finalizados (devolvidos)
        $sql = "SELECT COUNT(*) FROM emprestimos WHERE id_usuario = :id AND status = 'devolvido'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $emprestimos_finalizados = $stmt->fetchColumn();
        
        if($emprestimos_finalizados > 0) {
            // Remove os empréstimos finalizados
            $sql = "DELETE FROM emprestimos WHERE id_usuario = :id AND status = 'devolvido'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
        }
        
        // Agora remove o usuario
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        
        return ['success' => true, 'message' => 'Usuario removido com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao remover: ' . $e->getMessage()];
    }
}

// Funções de Empréstimos
function registrarEmprestimo($pdo, $dados) {
    try {
        // Verificar se equipamento está disponível
        $sql = "SELECT status FROM equipamentos WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $dados['id_equipamento']]);
        $equipamento = $stmt->fetch();
        
        if($equipamento['status'] != 'disponivel') {
            return ['success' => false, 'message' => 'Equipamento nao esta disponivel para emprestimo!'];
        }
        
        // Registrar empréstimo
        $sql = "INSERT INTO emprestimos (id_usuario, id_equipamento, data_emprestimo, data_previsao, status) 
                VALUES (:id_usuario, :id_equipamento, :data_emprestimo, :data_previsao, 'emprestado')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        
        // Atualizar status do equipamento
        $sql = "UPDATE equipamentos SET status = 'emprestado' WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $dados['id_equipamento']]);
        
        return ['success' => true, 'message' => 'Emprestimo registrado com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao registrar: ' . $e->getMessage()];
    }
}

function registrarDevolucao($pdo, $id_emprestimo, $id_equipamento) {
    try {
        $data_atual = date('Y-m-d');
        
        $sql = "UPDATE emprestimos SET data_devolucao = :data_devolucao, status = 'devolvido' 
                WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['data_devolucao' => $data_atual, 'id' => $id_emprestimo]);
        
        // Atualizar status do equipamento
        $sql = "UPDATE equipamentos SET status = 'disponivel' WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id_equipamento]);
        
        return ['success' => true, 'message' => 'Devolucao registrada com sucesso!'];
    } catch(PDOException $e) {
        return ['success' => false, 'message' => 'Erro ao registrar devolucao: ' . $e->getMessage()];
    }
}

function atualizarStatusAtrasados($pdo) {
    $data_atual = date('Y-m-d');
    $sql = "UPDATE emprestimos SET status = 'atrasado' 
            WHERE status = 'emprestado' AND data_previsao < :data_atual";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['data_atual' => $data_atual]);
}

function getResumo($pdo) {
    atualizarStatusAtrasados($pdo);
    
    $sql_eq = "SELECT COUNT(*) as total FROM equipamentos";
    $total_eq = $pdo->query($sql_eq)->fetch()['total'];
    
    $sql_emp = "SELECT COUNT(*) as total FROM equipamentos WHERE status = 'emprestado'";
    $emprestados = $pdo->query($sql_emp)->fetch()['total'];
    
    $sql_atraso = "SELECT COUNT(*) as total FROM emprestimos WHERE status = 'atrasado'";
    $atrasados = $pdo->query($sql_atraso)->fetch()['total'];
    
    return [
        'total_eq' => $total_eq,
        'emprestados' => $emprestados,
        'atrasados' => $atrasados
    ];
}

function getHistoricoEquipamento($pdo, $id_equipamento) {
    $sql = "SELECT e.*, u.nome_completo as usuario_nome 
            FROM emprestimos e 
            JOIN usuarios u ON e.id_usuario = u.id 
            WHERE e.id_equipamento = :id 
            ORDER BY e.data_emprestimo DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_equipamento]);
    return $stmt->fetchAll();
}

function getHistoricoUsuario($pdo, $id_usuario) {
    $sql = "SELECT e.*, eq.nome as equipamento_nome 
            FROM emprestimos e 
            JOIN equipamentos eq ON e.id_equipamento = eq.id 
            WHERE e.id_usuario = :id 
            ORDER BY e.data_emprestimo DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_usuario]);
    return $stmt->fetchAll();
}

function listarEmprestimosComFiltros($pdo, $busca = '', $status_filtro = '') {
    $sql = "SELECT e.*, eq.nome as eq_nome, eq.status as eq_status, u.nome_completo as u_nome 
            FROM emprestimos e 
            JOIN equipamentos eq ON e.id_equipamento = eq.id 
            JOIN usuarios u ON e.id_usuario = u.id 
            WHERE 1=1";
    
    $params = [];
    
    if ($busca) {
        $sql .= " AND (u.nome_completo LIKE :busca OR eq.nome LIKE :busca)";
        $params['busca'] = '%' . $busca . '%';
    }
    
    if ($status_filtro) {
        $sql .= " AND e.status = :status";
        $params['status'] = $status_filtro;
    }
    
    $sql .= " ORDER BY e.data_emprestimo DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}
?>