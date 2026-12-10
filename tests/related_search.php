<?php

// Run with: php tests/related_search.php <scenario>
require_once __DIR__ . '/../db.php';

$schema = file_get_contents(__DIR__ . '/../Database/smartbase.sql');
preg_match_all('/CREATE TABLE `(?:item|location|store|storeitem|users)`\s*\(.*?\) ENGINE=.*?;/s', $schema, $tables);
if (count($tables[0]) !== 5) {
    throw new RuntimeException('Could not find the test schema tables.');
}
foreach ($tables[0] as $create) {
    $conn->query(preg_replace('/^CREATE TABLE/', 'CREATE TEMPORARY TABLE', $create));
}
foreach (['item' => 'ItemID', 'location' => 'LocationID', 'store' => 'StoreID', 'storeitem' => 'StoreID, ItemID', 'users' => 'UID'] as $table => $keys) {
    $conn->query("ALTER TABLE `$table` ADD PRIMARY KEY ($keys)");
}
$conn->multi_query(file_get_contents(__DIR__ . '/../Database/mockData.sql'));
do {
    $result = $conn->store_result();
    if ($result) {
        $result->free();
    }
} while ($conn->more_results() && $conn->next_result());
$conn->query("UPDATE storeitem SET StockStatus = 'Out of Stock' WHERE StoreID = 2 AND ItemID = 1012");

$scenarios = [
    'milk' => [['keyword' => 'milk'], ['Whole Milk'], ['Cheddar Cheese'], ['Whole Milk']],
    'fruit' => [['keyword' => 'bananas', 'stores' => [2]], ['No products found.'], ['Apples', 'Out of Stock'], ['Potatoes']],
    'missing' => [['keyword' => 'yogurt'], ['No products found.'], ['Whole Milk', 'Cheddar Cheese'], []],
    'hierarchy' => [['keyword' => 'vacuum cleaner'], ['Vacuum Cleaner'], ['Steam Mop'], []],
    'known-before-dictionary' => [['keyword' => 'coffee table'], ['Coffee Table'], ['Dining Table'], ['Ground Coffee']],
    'unknown' => [['keyword' => 'unrecognized'], ['No products found.'], [], []],
    'stock-filter' => [['keyword' => 'milk', 'stores' => [5], 'stockStatus' => 'Limited'], ['No products found.'], ['Cheddar Cheese', 'Limited'], ['In Stock']],
];
$scenario = $argv[1] ?? '';
if (!isset($scenarios[$scenario])) {
    throw new InvalidArgumentException('Choose a scenario: ' . implode(', ', array_keys($scenarios)));
}
[$_GET, $expectedMain, $expectedRelated, $unexpectedRelated] = $scenarios[$scenario];
ob_start();
require __DIR__ . '/../search.php';
$html = ob_get_clean();
$sections = explode('<h2 class="mb-4">Related Products</h2>', $html, 2);
foreach ($expectedMain as $text) {
    if (strpos($sections[0], $text) === false) {
        throw new RuntimeException("$scenario: missing main result $text");
    }
}
if ($expectedRelated && !isset($sections[1])) {
    throw new RuntimeException("$scenario: missing related products");
}
if (!$expectedRelated && isset($sections[1])) {
    throw new RuntimeException("$scenario: unexpected related products");
}
foreach ($expectedRelated as $text) {
    if (strpos($sections[1], $text) === false) {
        throw new RuntimeException("$scenario: missing related result $text");
    }
}
foreach ($unexpectedRelated as $text) {
    if (strpos($sections[1], $text) !== false) {
        throw new RuntimeException("$scenario: unexpected related result $text");
    }
}
if ($scenario === 'fruit' && strpos($html, 'name="stores[]" value="2"') === false) {
    throw new RuntimeException('The search form did not preserve the store filter.');
}
echo "$scenario: passed\n";
