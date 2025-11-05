<?php
require_once 'conexao.php';

// Verificar se há parâmetro de exclusão
if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir'];
    try {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: usuarios.php?message=Usuário excluído com sucesso&type=success");
        exit;
    } catch (PDOException $e) {
        header("Location: usuarios.php?message=Erro ao excluir usuário&type=error");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários Cadastrados</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f0f0f 0%, #1a1a1a 50%, #2d2d2d 100%);
            min-height: 100vh;
            padding: 20px;
            color: #e0e0e0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: linear-gradient(135deg, rgba(45, 45, 45, 0.95), rgba(30, 30, 30, 0.98));
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        h1 {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.7);
            letter-spacing: 1px;
        }
        .btn-back {
            display: inline-block;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-back:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .btn-excluir {
            padding: 6px 12px;
            background: linear-gradient(135deg, #c62828, #f44336);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 600;
            font-size: 12px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            border: none;
            cursor: pointer;
        }
        .btn-excluir:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(198, 40, 40, 0.4);
        }
        .message {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
            animation: slideIn 0.3s ease-out;
        }
        .success {
            background: linear-gradient(135deg, #2e7d32, #4caf50);
            color: white;
            border: 2px solid #2e7d32;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.4);
        }
        .error {
            background: linear-gradient(135deg, #c62828, #f44336);
            color: white;
            border: 2px solid #c62828;
            box-shadow: 0 4px 15px rgba(198, 40, 40, 0.4);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(30, 30, 30, 0.5);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #444;
            color: #e0e0e0;
        }
        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }
        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .no-users {
            text-align: center;
            padding: 40px;
            color: #888;
            font-size: 18px;
        }
        .total-users {
            margin-top: 20px;
            text-align: right;
            color: #e0e0e0;
            font-weight: 600;
        }
        @media (max-width: 1024px) {
            .container {
                padding: 40px 30px;
                max-width: 900px;
            }
        }
        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
                margin: 20px 10px;
                max-width: 700px;
            }
            .header {
                flex-direction: column;
                text-align: center;
            }
            h1 {
                font-size: 28px;
            }
            table {
                font-size: 14px;
            }
            th, td {
                padding: 10px;
            }
            .btn-back {
                width: 100%;
                text-align: center;
            }
        }
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            .container {
                padding: 25px 15px;
                margin: 15px 10px;
                max-width: 100%;
            }
            h1 {
                font-size: 22px;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px;
            }
            .btn-excluir {
                padding: 4px 8px;
                font-size: 10px;
            }
        }
        @media (max-width: 320px) {
            .container {
                padding: 20px 10px;
            }
            h1 {
                font-size: 18px;
            }
            table {
                font-size: 11px;
            }
            th, td {
                padding: 6px;
            }
            .btn-back {
                padding: 8px 16px;
                font-size: 11px;
            }
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Usuários Cadastrados</h1>
            <a href="index.php" class="btn-back">Voltar ao Cadastro</a>
        </div>

        <?php
        if (isset($_GET['message'])) {
            $message = $_GET['message'];
            $type = isset($_GET['type']) ? $_GET['type'] : 'success';
            echo "<div class='message $type'>$message</div>";
        }
        ?>

        <?php
        try {
            $stmt = $pdo->query("SELECT * FROM usuarios ORDER BY nome ASC");
            $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (count($usuarios) > 0) {
                echo "<table>";
                echo "<thead><tr><th>Nome</th><th>E-mail</th><th>Data de Cadastro</th><th>Ações</th></tr></thead>";
                echo "<tbody>";
                foreach ($usuarios as $usuario) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($usuario['nome']) . "</td>";
                    echo "<td>" . htmlspecialchars($usuario['email']) . "</td>";
                    echo "<td>" . date('d/m/Y H:i', strtotime($usuario['data_cadastro'])) . "</td>";
                    echo "<td>";
                    echo "<a href='usuarios.php?excluir=" . $usuario['id'] . "' class='btn-excluir' onclick=\"return confirm('Tem certeza que deseja excluir este usuário?')\">Excluir</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</tbody>";
                echo "</table>";
                echo "<div class='total-users'>Total de usuários: " . count($usuarios) . "</div>";
            } else {
                echo "<div class='no-users'>Nenhum usuário cadastrado ainda.</div>";
            }
        } catch (PDOException $e) {
            echo "<div class='message error'>Erro ao buscar usuários: " . $e->getMessage() . "</div>";
        }
        ?>
    </div>
</body>
</html>