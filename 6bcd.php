
<?php

$a = array(
    array(1, 2, 3),
    array(4, 5, 6),
    array(7, 8, 9)
);

$b = array(
    array(7, 8, 9),
    array(4, 5, 6),
    array(1, 2, 3)
);

$m = count($a);
$n = count($a[0]);

$p = count($b);
$q = count($b[0]);

echo "m = $m, n = $n, p = $p, q = $q";

// Display first matrix
echo "<br><br>First Matrix:<br>";

for ($i = 0; $i < $m; $i++) {
    for ($j = 0; $j < $n; $j++) {
        echo $a[$i][$j] . " ";
    }
    echo "<br>";
}

// Display second matrix
echo "<br>Second Matrix:<br>";

for ($i = 0; $i < $p; $i++) {
    for ($j = 0; $j < $q; $j++) {
        echo $b[$i][$j] . " ";
    }
    echo "<br>";
}

// Transpose of first matrix
echo "<br>Transpose of First Matrix:<br>";

for ($i = 0; $i < $n; $i++) {
    for ($j = 0; $j < $m; $j++) {
        echo $a[$j][$i] . " ";
    }
    echo "<br>";
}

// Matrix Addition
if ($m == $p && $n == $q) {

    echo "<br>Addition of Matrices:<br>";

    for ($i = 0; $i < $m; $i++) {
        for ($j = 0; $j < $n; $j++) {
            echo ($a[$i][$j] + $b[$i][$j]) . " ";
        }
        echo "<br>";
    }
}

// Matrix Multiplication
if ($n == $p) {

    echo "<br>Multiplication of Matrices:<br>";

    for ($i = 0; $i < $m; $i++) {
        for ($j = 0; $j < $q; $j++) {

            $sum = 0;

            for ($k = 0; $k < $n; $k++) {
                $sum = $sum + $a[$i][$k] * $b[$k][$j];
            }

            echo $sum . " ";
        }

        echo "<br>";
    }
}

?>
