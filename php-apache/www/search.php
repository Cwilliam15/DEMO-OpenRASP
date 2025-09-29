<?php
// search.php - vulnerable demo (NO USAR EN PRODUCCION)
$dbFile = __DIR__ . '/demo.db';

// crear DB sqlite simple si no existe
if (!file_exists($dbFile)) {
    $db = new PDO('sqlite:' . $dbFile);
    $db->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, username TEXT, password TEXT);");
    $db->exec("INSERT INTO users (username, password) VALUES ('admin','adminpass'),('user','userpass');");
} else {
    $db = new PDO('sqlite:' . $dbFile);
}

$q = isset($_GET['q']) ? $_GET['q'] : '';

echo "<h1>Resultados para: " . htmlspecialchars($q) . "</h1>";

// Vulnerable: concatenación directa -> SQLi
$sql = "SELECT id, username FROM users WHERE username LIKE '%" . $q . "%' LIMIT 20;";
try {
    $stmt = $db->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    echo "<pre>DB error: " . htmlspecialchars($e->getMessage()) . "</pre>";
    $rows = [];
}

if (count($rows) > 0) {
    echo "<ul>";
    foreach ($rows as $r) {
        // intentionally vulnerable to XSS in output (we used htmlspecialchars above for the query only)
        echo "<li>User: " . $r['username'] . "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No results</p>";
}

?>