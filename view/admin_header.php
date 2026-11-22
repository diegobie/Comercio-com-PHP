<?php
// Cabeçalho do painel admin. Define $e() para escapar saídas nas views.
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Diluso</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Syne:wght@800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <header class="admin-topo">
        <a class="admin-logo" href="index.php?acao=admin_produtos">DILUSO</a>
        <nav class="admin-links">
            <a href="index.php?acao=listar">Ver loja</a>
            <a href="index.php?acao=sair">Sair</a>
        </nav>
    </header>
