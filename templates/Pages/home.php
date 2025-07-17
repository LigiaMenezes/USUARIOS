<?php
/**
 * Página inicial personalizada
 * @var \App\View\AppView $this
 */
$this->disableAutoLayout();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Minha Página Inicial</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 60px;
            background-color: #f7f7f7;
        }
        h1 {
            color: #d33c43;
        }
        a {
            display: inline-block;
            margin: 15px;
            padding: 10px 20px;
            background-color: #d33c43;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }
        a:hover {
            background-color: #a72d32;
        }
    </style>
</head>
<body>
    <h1>Bem-vindo ao meu projeto CakePHP 🍰</h1>
    <p>Esse é o início do seu sistema.</p>

    <a href="usuarios">Gerenciar Usuários</a>
    <a href="posts">Ver Posts</a>
</body>
</html>
