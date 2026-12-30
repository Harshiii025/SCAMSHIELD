
<?php

$config = require __DIR__ . '/../config/database.php';

require __DIR__ . '/../app/Core/Database.php';

try {
    $pdo = Database::getConnection($config);

    echo "SUCCESS: Connected to SCAMSHIELD database!" . PHP_EOL;

    $statement = $pdo->query("SELECT DATABASE() AS database_name");
    $result = $statement->fetch();

    echo "Database: " . $result['database_name'] . PHP_EOL;

    $statement = $pdo->query("SHOW TABLES");

    echo PHP_EOL . "Available tables:" . PHP_EOL;

    while ($row = $statement->fetch(PDO::FETCH_NUM)) {
        echo "- " . $row[0] . PHP_EOL;
    }

} catch (PDOException $e) {
    echo "DATABASE CONNECTION FAILED!" . PHP_EOL;
    echo $e->getMessage() . PHP_EOL;
    exit(1);
}
