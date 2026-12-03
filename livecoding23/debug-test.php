<?php

function formatDebugMessage(string $name, int $count): string
{
    $message = "Hello, {$name}. Count: {$count}";
    return $message;
}

$name = 'Xdebug';
$count = 3;
$result = formatDebugMessage($name, $count);

echo $result . PHP_EOL;