<?php
// index.php - demo vulnerable
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>OpenRASP PHP Demo</title>
</head>
<body>
  <h1>OpenRASP PHP Demo</h1>
  <p>Formulario de login vulnerable (solo demo).</p>

  <form action="search.php" method="GET">
    <label>Buscar usuario (prueba SQLi): </label>
    <input type="text" name="q" placeholder="ej: ' OR '1'='1">
    <button type="submit">Buscar</button>
  </form>

  <h2>Pruebas</h2>
  <ul>
    <li>SQL Injection test: en el campo buscar usa <code>' OR '1'='1</code></li>
    <li>XSS test: usa <code>&lt;script&gt;alert('xss')&lt;/script&gt;</code></li>
  </ul>
</body>
</html>