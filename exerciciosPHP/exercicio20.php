<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 20</title>
</head>
<body>
    <h1>Exercício 20</h1>
    <?php include('funcoes.php'); ?>
    <h2>20. Leia idades com enquanto até uma idade negativa ser digitada. Mostre a média. </h2>
    <form method="POST">
        <label>Digite uma idade: </label>
        <input type="number" name="idade1" id="idade1"><br>
        <label>Digite uma idade: </label>
        <input type="number" name="idade2" id="idade2"><br>
        <label>Digite uma idade: </label>
        <input type="number" name="idade3" id="idade3"><br>
        <label>Digite uma idade: </label>
        <input type="number" name="idade4" id="idade4"><br>
        <label>Digite uma idade: </label>
        <input type="number" name="idade5" id="idade5"><br>
        <button type="submit">Enviar
            <?php
            $idade = $_POST['idade'];
            $resultado = idadesNegativas($idade1,$idade2,$idade3,$idade4,$idade5, $media);
            ?>
        </button>
    </form>
    <h3> <?php echo $resultado; ?></h3>
    <button><a href="index.php">Voltar</button>
</body>
</html>