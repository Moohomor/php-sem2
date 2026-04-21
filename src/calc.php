<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['expr'])) {
    $raw = trim($_POST['expr']);
    
    if (!preg_match('/^[\d\+\-\*\/\(\)\s]+$/', $raw)) {
        echo json_encode(['error' => 'Недопустимые символы']);
        exit;
    }

    preg_match_all('~\d+(?:\.\d+)?|[-+*/()]~', $raw, $matches);
    $tokens = $matches[0];
    $pos = 0;

    function parseExpression(&$tokens, &$pos) {
        $left = parseTerm($tokens, $pos);
        while ($pos < count($tokens) && ($tokens[$pos] === '+' || $tokens[$pos] === '-')) {
            $op = $tokens[$pos++];
            $right = parseTerm($tokens, $pos);
            $left = ($op === '+') ? $left + $right : $left - $right;
        }
        return $left;
    }

    function parseTerm(&$tokens, &$pos) {
        $left = parseFactor($tokens, $pos);
        while ($pos < count($tokens) && ($tokens[$pos] === '*' || $tokens[$pos] === '/')) {
            $op = $tokens[$pos++];
            $right = parseFactor($tokens, $pos);
            if ($op === '/') {
                if ($right == 0) throw new Exception('Деление на ноль');
                $left /= $right;
            } else {
                $left *= $right;
            }
        }
        return $left;
    }

    function parseFactor(&$tokens, &$pos) {
        if ($pos >= count($tokens)) throw new Exception('Неожиданный конец выражения');
        $token = $tokens[$pos];
        
        if ($token === '(') {
            $pos++;
            $val = parseExpression($tokens, $pos);
            if ($pos < count($tokens) && $tokens[$pos] === ')') {
                $pos++;
            } else {
                throw new Exception('Отсутствует закрывающая скобка');
            }
            return $val;
        }
        
        if (is_numeric($token)) {
            $pos++;
            return (float)$token;
        }
        
        throw new Exception('Неожиданный токен: ' . $token);
    }

    try {
        $result = parseExpression($tokens, $pos);
        echo json_encode(['result' => $result]);
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}
?>