<?php
$length = 10;
$width = 5;

$area = $length * $width;
$perimeter = 2 * ($length + $width);

echo "Area of Rectangle = " . $area . "<br>";
echo "Perimeter of Rectangle = " . $perimeter;
?>


<?php
$amount = 1000;

$vat = $amount * 0.15;

echo "Amount = " . $amount . "<br>";
echo "VAT (15%) = " . $vat;
?>

<?php
$number = 12;

if ($number % 2 == 0) {
    echo $number . " is Even";
} else {
    echo $number . " is Odd";
}
?>

<?php
$a = 10;
$b = 20;
$c = 30;

if ($a >= $b && $a >= $c) {
    echo "Largest = $a";
} elseif ($b >= $a && $b >= $c) {
    echo "Largest = $b";
} else {
    echo "Largest = $c";
}
?>

<?php
for ($i = 10; $i <= 100; $i++) {
    if ($i % 2 != 0) {
        echo $i . " ";
    }
}
?>

<?php
$arr = [10, 20, 30, 40, 50];
$search = 30;
$found = false;

foreach ($arr as $value) {
    if ($value == $search) {
        $found = true;
        break;
    }
}

if ($found) {
    echo "Element found";
} else {
    echo "Element not found";
}
?>


<?php
for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
    echo "<br>";
}
?>

<?php
for ($i = 3; $i >= 1; $i--) {
    for ($j = 1; $j <= $i; $j++) {
        echo $j . " ";
    }
    echo "<br>";
}
?>


<?php
$ch = 'A';

for ($i = 1; $i <= 3; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $ch . " ";
        $ch++;
    }
    echo "<br>";
}
?>








