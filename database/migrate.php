<?php
require __DIR__ . '/../app/bootstrap.php';

use App\Core\Config;
use App\Core\DB;

$driver = Config::get('db.driver', 'sqlite');
$file = __DIR__ . '/schema.' . $driver . '.sql';
if (!is_file($file)) {
    fwrite(STDERR, "Schema file not found: {$file}\n");
    exit(1);
}

$sql = file_get_contents($file);
$pdo = DB::pdo();

$statements = array_filter(array_map('trim', preg_split('/;\s*\n/', $sql)));
foreach ($statements as $stmt) {
    if ($stmt === '' || str_starts_with($stmt, '--')) {
        continue;
    }
    try {
        $pdo->exec($stmt);
    } catch (PDOException $e) {
        fwrite(STDERR, "Error executing: " . substr($stmt, 0, 80) . "...\n" . $e->getMessage() . "\n");
        exit(1);
    }
}

echo "Migrated [{$driver}].\n";
