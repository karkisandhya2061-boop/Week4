<?php
// Task 4: Factorial Calculator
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
        $fact = 1;
        for ($i = 1; $i <= $n; $i++) {
            $fact *= $i;
        }
        echo "<h3>Factorial of $n is $fact</h3>";
    }
    ?>
</body>
</html>
