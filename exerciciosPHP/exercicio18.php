<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 18</title>
</head>
<body>
    <h1>Exercício 18</h1>
    <?php include("funcoes.php"); ?>
    <h2>18. Leia três valores e verifique se formam um triângulo. Classifique como equilátero, isóceles ou escaleno.</h2>
    <form method="POST">
        <label>Digite o 1° número: </label>
        <input type="number" name="valor1" id="valor1"><br>
        <label>Digite o 2° número: </label>
        <input type="nunber" name="valor2" id="valor2"><br>
        <label>Digite o 3° número: </label>
        <input type="nunber" name="valor3" id="valor3"><br>
        <button type="submit">Enviar
            <?php
            $valor1 = $_POST["valor1"];
            $valor2 = $_POST["valor2"];
            $valor3 = $_POST["valor3"];
            $resultado = tipoTriangulo($valor1, $valor2, $valor3);
            ?>
        </button>
        <h3><?php echo $resultado ?></h3>
        <button><a href="index.php">Voltar</a></button>
</form>
</body>
</html>