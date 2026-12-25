<?php
$list = [];
for ($i = 1; $i <= 1000000; $i++) {
    $list[] = "user$i";
}
$keys = array_flip($list);

$start = hrtime(true);
$found = in_array('user1000000', $list, true);
echo 'search the list: ', round((hrtime(true) - $start) / 1e6, 4), " ms\n";

$start = hrtime(true);
$found = isset($keys['user1000000']);
echo 'look up the key: ', round((hrtime(true) - $start) / 1e6, 4), " ms\n";
