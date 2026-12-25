<?php
class HashTable
{
    private array $buckets = [[], [], [], [], []];

    public function index(string $key): int
    {
        return array_sum(array_map('ord', str_split($key))) % 5;
    }

    public function set(string $key, int $value): void
    {
        $this->buckets[$this->index($key)][$key] = $value;
    }

    public function get(string $key): ?int
    {
        foreach ($this->buckets[$this->index($key)] as $k => $value) {
            if ($k === $key) {
                return $value;
            }
        }
        return null;
    }
}

$prices = new HashTable();
foreach (['egg' => 1, 'salt' => 2, 'tea' => 3, 'milk' => 4] as $key => $value) {
    $prices->set($key, $value);
    echo "$key goes to bucket ", $prices->index($key), "\n";
}
echo 'milk costs ', $prices->get('milk'), "\n";
