<?php
// Task 12: Largest Number in Array
?>
<!DOCTYPE html>
<html>
<body>
    <form method="get">
        <label>Enter numbers separated by commas:</label>
        <input type="text" name="nums" required>
        <button type="submit">Find Largest</button>
    </form>

    <?php
    if (isset($_GET['nums'])) {
        // Convert input string to array
        $input = $_GET['nums'];
        $arr = array_map('intval', explode(',', $input));

        // Find largest number
        $largest = max($arr);

        // Output
        echo "<h3>Largest number in the array is: $largest</h3>";
    }
    ?>
</body>
</html>
