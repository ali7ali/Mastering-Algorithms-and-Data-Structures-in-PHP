<?php
function countdown(int $n): void
{
    if ($n === 0) {
        echo "Go!\n";
        return;
    }
    echo "start $n\n";
    countdown($n - 1);
    echo "end $n\n";
}

countdown(3);
