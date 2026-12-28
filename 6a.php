
<!DOCTYPE html>
<html>
<head>
    <title>Simple Calculator</title>

    <style>
        table, td, th {
            border: 1px solid black;
            width: 33%;
            text-align: center;
            background-color: darkgray;
        }

        table {
            margin: auto;
        }

        input, p {
            text-align: right;
        }
    </style>
</head>

<body>

<form method="post">
    <table>
        <caption><h2>SIMPLE CALCULATOR</h2></caption>

        <tr>
            <td>Value 1:</td>
            <td><input type="text" name="num1"></td>
            <td rowspan="2">
                <input type="submit" name="submit" value="calculate">
            </td>
        </tr>

        <tr>
            <td>Value 2:</td>
            <td><input type="text" name="num2"></td>
        </tr>
    </table>
</form>

<?php
if (isset($_POST['submit'])) {

    $a = $_POST['num1'];
    $b = $_POST['num2'];

    if (is_numeric($a) && is_numeric($b)) {

        echo "<table>";

        echo "<tr><td colspan='2'>Addition</td><td>" . ($a + $b) . "</td></tr>";

        echo "<tr><td colspan='2'>Subtraction</td><td>" . ($a - $b) . "</td></tr>";

        echo "<tr><td colspan='2'>Multiplication</td><td>" . ($a * $b) . "</td></tr>";

        if ($b != 0) {
            echo "<tr><td colspan='2'>Division</td><td>" . ($a / $b) . "</td></tr>";
        }

        echo "</table>";

    } else {
        echo "<script>alert('ENTER VALID NUMBERS');</script>";
    }
}
?>

</body>
</html>

