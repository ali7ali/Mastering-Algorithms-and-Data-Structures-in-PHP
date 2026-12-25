<?php
$users = ['Alice', 'Bob', 'Charlie', 'David', 'Eve'];

function findUser(array $users, string $target): string
{
    foreach ($users as $user) {
        if ($user === $target) {
            return "$target found!";
        }
    }
    return "$target not found.";
}

echo findUser($users, 'David'), "\n";
echo findUser($users, 'Frank'), "\n";
