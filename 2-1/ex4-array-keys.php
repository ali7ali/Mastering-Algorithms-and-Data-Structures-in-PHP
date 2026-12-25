<?php
// A PHP array is an ordered hash table: every value lives under a key
$fruits = ['apple', 'banana', 'cherry'];

unset($fruits[1]);     // remove banana
$fruits[] = 'mango';   // add at the end

foreach ($fruits as $key => $value) {
    echo "$key => $value\n";
}
// Output:
// 0 => apple
// 2 => cherry
// 3 => mango

var_dump(array_is_list($fruits));  // Output: bool(false)  (array_is_list needs PHP 8.1+)
