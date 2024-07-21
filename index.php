<?php

function eval_expr($expr) {
    $tokens = tokenize($expr);

    $postfix = infixToPostfix($tokens);

    return evaluatePostfix($postfix);
}

function tokenize($expr) {
    $tokens = [];
    $number = '';
    $length = strlen($expr);
    
    for ($i = 0; $i < $length; $i++) {
        $char = $expr[$i];
        
        if (ctype_digit($char) || $char === '.') {
            $number .= $char;
        } else {
            if ($number !== '') {
                $tokens[] = $number;
                $number = '';
            }
            if ($char !== ' ') {
                if ($char === '(' && !empty($tokens) && (is_numeric(end($tokens)) || end($tokens) === ')')) {
                    $tokens[] = '*';
                }
                $tokens[] = $char;
            }
        }
    }

    if ($number !== '') {
        $tokens[] = $number;
    }

    return $tokens;
}

function infixToPostfix($tokens) {
    $precedence = [
        '+' => 1,
        '-' => 1,
        '*' => 2,
        '/' => 2,
        '%' => 2
    ];
    $output = [];
    $operators = [];

    foreach ($tokens as $token) {
        if (is_numeric($token)) {
            $output[] = $token;
        } elseif (isset($precedence[$token])) {
            while (!empty($operators) && end($operators) !== '(' && $precedence[end($operators)] >= $precedence[$token]) {
                $output[] = array_pop($operators);
            }
            $operators[] = $token;
        } elseif ($token === '(') {
            $operators[] = $token;
        } elseif ($token === ')') {
            while (!empty($operators) && end($operators) !== '(') {
                $output[] = array_pop($operators);
            }
            array_pop($operators); 
        }
    }

    while (!empty($operators)) {
        $output[] = array_pop($operators);
    }

    return $output;
}

function evaluatePostfix($tokens) {
    $stack = [];

    foreach ($tokens as $token) {
        if (is_numeric($token)) {
            $stack[] = $token;
        } else {
            $b = array_pop($stack);
            $a = array_pop($stack);

            switch ($token) {
                case '+':
                    $stack[] = $a + $b;
                    break;
                case '-':
                    $stack[] = $a - $b;
                    break;
                case '*':
                    $stack[] = $a * $b;
                    break;
                case '/':
                    $stack[] = $a / $b;
                    break;
                case '%':
                    $stack[] = $a % $b;
                    break;
            }
        }
    }

    return array_pop($stack);
}

