<?php
// $variable = 3.14;
// $variable = 3;
$variable = 'one';
// $variable = true;
// $variable = null;
// $variable = [];

$type = match (true) {
    is_bool($variable) => 'bool',
    is_float($variable) => 'float',
    is_int($variable) => 'int',
    is_string($variable) => 'string',
    is_null($variable) => 'null',
    default => 'other',
};

echo "type is $type";
