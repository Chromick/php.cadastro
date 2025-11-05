<?php
require_once 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuários</title>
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
            display: flex;
            overflow: hidden;
        }
        
        .form-section {
            width: 50%;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            position: relative;
        }
        .container {
            background: linear-gradient(135deg, rgba(45, 45, 45, 0.95), rgba(30, 30, 30, 0.98));
            backdrop-filter: blur(15px);
            padding: 50px;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 450px;
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .image-section {
            width: 50%;
            min-height: 100vh;
            background-image: url('bribri.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, rgba(0, 0, 0, 0.9) 0%, rgba(0, 0, 0, 0.6) 50%, rgba(0, 0, 0, 0.3) 100%);
        }
        h1 {
            color: #ffffff;
            text-align: center;
            margin-bottom: 35px;
            font-size: 36px;
            font-weight: 700;
            text-shadow: 4px 4px 8px rgba(0, 0, 0, 0.7);
            letter-spacing: 1px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            display: block;
            margin-bottom: 10px;
            color: #e0e0e0;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }
        input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #3a3a3a;
            border-radius: 15px;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(30, 30, 30, 0.8);
            color: #ffffff;
            box-sizing: border-box;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        input:focus {
            outline: none;
            border-color: #667eea;
            background: rgba(40, 40, 40, 0.9);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.3), inset 0 2px 4px rgba(0, 0, 0, 0.5);
            transform: translateY(-2px);
        }
        input::placeholder {
            color: #888;
        }
        button {
            margin-top: 30px;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 2px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
        }
        @media (max-width: 1024px) {
            .form-section {
                width: 60%;
            }
            .image-section {
                width: 40%;
            }
        }
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .form-section {
                width: 100%;
                min-height: 100vh;
                padding: 20px;
            }
            .image-section {
                display: none;
            }
            .container {
                padding: 40px 30px;
                margin: 20px;
                max-width: 500px;
            }
            h1 {
                font-size: 32px;
            }
        }
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            .form-section {
                padding: 10px;
            }
            .container {
                padding: 25px 20px;
                margin: 10px;
            }
            h1 {
                font-size: 24px;
                margin-bottom: 25px;
            }
            input[type="text"],
            input[type="email"] {
                padding: 12px 15px;
                font-size: 14px;
            }
            button {
                padding: 12px;
                font-size: 14px;
            }
            .btn-view-users {
                padding: 10px 20px;
                font-size: 12px;
            }
        }
        @media (max-width: 320px) {
            .container {
                padding: 20px 15px;
            }
            h1 {
                font-size: 20px;
            }
            input[type="text"],
            input[type="email"] {
                padding: 10px 12px;
            }
            button {
                padding: 10px;
                font-size: 13px;
            }
        }
        button:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
        }
        button:active {
            transform: translateY(-1px) scale(0.98);
        }
        .btn-view-users {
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
        .btn-view-users:hover {
            transform: translateY(-2px) scale(1.05);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        .message {
            margin-top: 20px;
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
        .users-list {
            margin-top: 30px;
            color: #e0e0e0;
        }
        .users-list h2 {
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: rgba(30, 30, 30, 0.5);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #444;
            color: #e0e0e0;
        }
        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body>
    <div class="form-section">
        <div class="container">
            <h1>Faça seu Cadastro</h1>
        
        <?php
        if (isset($_GET['message'])) {
            $message = $_GET['message'];
            $type = isset($_GET['type']) ? $_GET['type'] : 'success';
            echo "<div class='message $type'>$message</div>";
        }
        ?>
        
        <form action="processa_formulario.php" method="POST">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required placeholder="Digite seu nome completo">
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="Digite seu e-mail">
            
            <button type="submit">Cadastrar Usuário</button>
        </form>
        
        <div style="text-align: center; margin-top: 30px;">
            <a href="usuarios.php" class="btn-view-users">Visualizar Usuários Cadastrados</a>
        </div>
    </div>
    </div>
    <div class="image-section"></div>
</body>
</html>
