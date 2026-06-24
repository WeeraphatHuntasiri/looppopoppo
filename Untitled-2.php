

$celsius = 0;

while ($celsius <= 100) {
    $fahrenheit = ($celsius * 1.8) + 32;
    echo "$celsius°C = $fahrenheit°F<br>";
    $celsius += 10;
}

echo "<br>";


$number = 2;

do {
    echo $number . " ";
    $number += 2;
} while ($number <= 20);

?>