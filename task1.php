<?php
// Task 1: Basic Output & Conditional Logic

// Set timezone (Nepal time for you)
date_default_timezone_set('Asia/Kathmandu');

// Your name
$name = "Sandhya";

// Today's date
$today = date("Y-m-d"); // format: YYYY-MM-DD

// Current hour (0–23)
$hour = (int) date("G");

// Decide morning/afternoon/evening
if ($hour < 12) {
    $partOfDay = "Morning";
} elseif ($hour < 17) {
    $partOfDay = "Afternoon";
} else {
    $partOfDay = "Evening";
}

// Output
echo "Name: $name<br>";
echo "Today's date: $today<br>";
echo "Time of day: $partOfDay";
?>
