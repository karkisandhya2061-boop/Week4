<?php
// Task 10: Armstrong Number Checker
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a number:</label>
        <input type="number" name="n" required>
        <button type="submit">Check</button>
    </form>

    <?php
    if (isset($_GET['n'])) {
        $n = (int) $_GET['n'];
        $sum = 0;
        $temp = $n;
        $digits = strlen((string)$n);

        while ($temp > 0) {
            $digit = $temp % 10;
            $sum += pow($digit, $digits);
            $temp = (int)($temp / 10);
        }

        if ($sum == $n) {
            echo "<h3>$n is an Armstrong number</h3>";
        } else {
            echo "<h3>$n is NOT an Armstrong number</h3>";
        }
    }
    ?>
</body>
</html>
