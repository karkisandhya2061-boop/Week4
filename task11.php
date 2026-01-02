<?php
// Task 11: Array Sorting
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter numbers separated by commas:</label>
        <input type="text" name="nums" required>
        <button type="submit">Sort</button>
    </form>

    <?php
    if (isset($_GET['nums'])) {
        // Get input and convert to array
        $input = $_GET['nums'];
        $arr = array_map('intval', explode(',', $input));

        // Sort array
        sort($arr);

        // Output
        echo "<h3>Sorted Array:</h3>";
        echo implode(", ", $arr);
    }
    ?>
</body>
</html>
