<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
<?php
$equation = "5-X=72";

$equation = str_replace(" ", "", $equation);
$res = "null";

list($left, $right) = explode('=', $equation);
$op_pos = -1;
foreach (['+', '-', '*', '/'] as $op) {
    $pos = strpos($left, $op);
    if ($pos !== false) {
        $op_pos = $pos;
        break;
    }
}
$operands = [substr($equation, 0, $op_pos), substr($left, $op_pos + 1), $right];

if ($operands[0] == 'X') {
    switch ($equation[$op_pos]) {
        case '/':
            $res = $operands[1] * $operands[2];
            break;
        case '-':
            $res = $operands[1] + $operands[2];
            break;
        case '+':
            $res = $operands[2] - $operands[1];
            break;
        case '*':
            $res = $operands[2] / $operands[1];
            break;
    }
} else {
    switch ($equation[$op_pos]) {
        case '/':
            $res = $operands[0] / $operands[2];
            break;
        case '-':
            $res = $operands[0] - $operands[2];
            break;
        case '+':
            $res = $operands[2] - $operands[0];
            break;
        case '*':
            $res = $operands[2] / $operands[0];
            break;
    }
}

echo '<h3>Уравнение: '.$equation.'</h3><h2>Ответ: '.$res.'</h2>';
?>
</body>
</html>