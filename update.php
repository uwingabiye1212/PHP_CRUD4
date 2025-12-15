<?php
$expenses = [1000, 500, 900, 150, 3000];

// (b) Add new values
array_unshift($expenses, 1100); // add at beginning
array_push($expenses, 800);     // add at end

// (c) Calculate total
$total = array_sum($expenses);
echo "Total expenses: $total<br>";

// (d) Sort in descending order
rsort($expenses);

// (e) Print top 2 highest expenses
echo "Top 2 highest expenses: " . $expenses[0] . ", " . $expenses[1];