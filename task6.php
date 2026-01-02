<?php
// Task 6: Sum of Digits
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a number:</label>
        <input type="number" name="n" required>
        <button type="submit">Calculate</button>
    </form>

    <?php
    if (isset($_GET['n'])) {
        $n = (int) $_GET['n'];
        $sum = 0;
        $temp = $n;

        while ($temp > 0) {
            $digit = $temp % 10;   // get last digit
            $sum += $digit;        // add to sum
            $temp = (int)($temp / 10); // remove last digit
        }

        echo "<h3>Sum of digits of $n is $sum</h3>";
    }
    ?>
</body>
</html>
