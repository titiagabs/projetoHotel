<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: loginPessoa.php");
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Início</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
    <h1>Gerenciador de Tarefas</h1>
<br>
<a href="cadastrarTarefas.php">Cadastrar Tarefa</a>
<br><br>
<a href="listarTarefas.php">Consultar Tarefas</a>