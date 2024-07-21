<?php

require 'index.php';

if ($argc > 1) {
    $expr = $argv[1];
    echo eval_expr($expr) ;
} else {
    echo "Usage: php tester.php \"expression\"\n";
}