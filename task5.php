<?php
// Task 5: Prime Number Checker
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
        $isPrime = true;

        if ($n <= 1) {
            $isPrime = false;
        } else {
            for ($i = 2; $i <= sqrt($n); $i++) {
                if ($n % $i == 0) {
                    $isPrime = false;
                    break;
                }
            }
        }

        if ($isPrime) {
            echo "<h3>$n is a Prime number</h3>";
        } else {
            echo "<h3>$n is NOT a Prime number</h3>";
        }
    }
    ?>
</body>
</html>
