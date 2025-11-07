<?php
declare(strict_types=1);
header('Content-Type: application/json');

// ----------------------------
// Data Source
// ----------------------------
$products = ["Apple", "Banana", "Orange", "Mango"];

// ----------------------------
// Input Handling
// ----------------------------
$searchQuery = trim($_GET['q'] ?? '');

// ----------------------------
// Filtering
// ----------------------------
$results = array_filter($products, fn($item) => stripos($item, $searchQuery) !== false);

// ----------------------------
// Escape output for JSON
// ----------------------------
$results = array_map(fn($item) => htmlspecialchars($item, ENT_QUOTES, 'UTF-8'), $results);

// ----------------------------
// Return JSON
// ----------------------------
echo json_encode(array_values($results));
