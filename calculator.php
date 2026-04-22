<?php
$num1 = $_POST['num1'];
$num2 = $_POST['num2'];
$operacao = $_POST['operation'];

switch($operacao){
    case '+':
    $resultado = $num1 + $num2;
    
    break;
    case '-':
    $resultado = $num1 - $num2;
    
    break;
    case '*':
    $resultado = $num1 * $num2;
   
    break;
    if ($num1 == 0 || $snum2 == 0){
  
    }

    case '/':
      if ($num2 != 0){
        $resultado = $num1 / $num2;
        break;
      }
    else{
        $resultado = "Número inválido, divisão por 0";
        break;
    }
    $resultado = $num1 / $num2;
    break;
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Resultado:</br><?php echo($resultado);?></br>
<a href="index.html"><button type="button" class="button">Volte para a Calculadora</button></a></br>
</body>
</html>

