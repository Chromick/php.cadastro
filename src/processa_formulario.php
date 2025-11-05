<?php
require_once 'conexao.php';

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Valida e sanitiza os dados
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');

// Validações
$erros = [];

if (empty($nome)) {
    $erros[] = 'Nome é obrigatório';
} elseif (strlen($nome) < 3) {
    $erros[] = 'Nome deve ter pelo menos 3 caracteres';
}

if (empty($email)) {
    $erros[] = 'E-mail é obrigatório';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'E-mail inválido';
}

// Se houver erros, redireciona com mensagem de erro
if (!empty($erros)) {
    $message = implode(', ', $erros);
    header("Location: index.php?message=" . urlencode($message) . "&type=error");
    exit;
}

try {
    // Verifica se o e-mail já existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        header("Location: index.php?message=" . urlencode("Este e-mail já está cadastrado!") . "&type=error");
        exit;
    }
    
    // Insere o novo usuário
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, data_cadastro) VALUES (?, ?, NOW())");
    $stmt->execute([$nome, $email]);
    
    // Redireciona com mensagem de sucesso
    header("Location: index.php?message=" . urlencode("Usuário cadastrado com sucesso!") . "&type=success");
    
} catch (PDOException $e) {
    // Em caso de erro no banco de dados
    header("Location: index.php?message=" . urlencode("Erro ao cadastrar usuário: " . $e->getMessage()) . "&type=error");
}

exit;