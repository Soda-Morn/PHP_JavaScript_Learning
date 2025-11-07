<?php
declare(strict_types=1);

// ----------------------------
// Data Source
// ----------------------------
$products = ["Apple", "Banana", "Orange", "Mango"];

/**
 * Escape output for HTML
 */
function e(string $string): string {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Live Product Search</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; }
        input { padding: 0.5rem; width: 200px; }
        p { margin: 0.5rem 0; }
    </style>
</head>
<body>
    <h1>Live Product Search</h1>

    <label for="search">Search:</label>
    <input id="search" placeholder="Type a product name">

    <h3>Results:</h3>
    <div id="results"></div>

    <script>
        const searchInput = document.getElementById('search');
        const resultsDiv = document.getElementById('results');

        searchInput.addEventListener('input', async () => {
            const query = searchInput.value.trim();

            // Fetch results from PHP
            const response = await fetch(`search.php?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            // Display results
            if (data.length > 0) {
                resultsDiv.innerHTML = data.map(item => `<p>${item}</p>`).join('');
            } else {
                resultsDiv.innerHTML = '<p>No products found.</p>';
            }
        });
    </script>
</body>
</html>
