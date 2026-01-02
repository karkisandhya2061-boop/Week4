<?php
// Task 3: Multiplication Table Generator
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter a number:</label>
        <input type="number" name="n" required>
        <button type="submit">Generate</button>
    </form>

    <?php
    if (isset($_GET['n'])) {
        $n = (int) $_GET['n'];
        echo "<h3>Multiplication table for $n</h3>";
        echo "<ul>";
        for ($i = 1; $i <= 10; $i++) {
            $res = $n * $i;
            echo "<li>$n × $i = $res</li>";
        }
        echo "</ul>";
    }
    ?>
</body>
</html>
