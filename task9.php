<?php
// Task 9: Fibonacci Series Generator
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter number of terms:</label>
        <input type="number" name="n" required>
        <button type="submit">Generate</button>
    </form>

    <?php
    if (isset($_GET['n'])) {
        $n = (int) $_GET['n'];
        $a = 0;
        $b = 1;

        echo "<h3>Fibonacci series for $n terms:</h3>";
        echo "$a, $b";

        for ($i = 3; $i <= $n; $i++) {
            $c = $a + $b;
            echo ", $c";
            $a = $b;
            $b = $c;
        }
    }
    ?>
</body>
</html>
