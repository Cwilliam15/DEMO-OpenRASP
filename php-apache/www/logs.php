<?php
$log_file = '/var/log/openrasp/openrasp.log';
if (file_exists($log_file)) {
    $logs = file($log_file);
} else {
    $logs = ["No hay logs disponibles aún."];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Logs OpenRASP</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        table { border-collapse: collapse; width: 100%; }
        th, td { padding: 8px; border: 1px solid #ccc; }
        th { background: #333; color: white; }
    </style>
</head>
<body>
<h2>Logs de OpenRASP</h2>
<table>
    <tr><th>Hora</th><th>Evento</th></tr>
    <?php foreach($logs as $line): ?>
        <tr><td><?= date("H:i:s") ?></td><td><?= htmlspecialchars($line) ?></td></tr>
    <?php endforeach; ?>
</table>
</body>
</html>