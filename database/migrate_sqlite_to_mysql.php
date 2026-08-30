<?php
/**
 * SQLite to MySQL Data Migration Script for WBMTSMS
 */

require __DIR__ . '/../vendor/autoload.php';

$sqlitePath = __DIR__ . '/database.sqlite';

if (!file_exists($sqlitePath)) {
    echo "SQLite database file not found at: $sqlitePath\n";
    exit(1);
}

try {
    echo "Connecting to SQLite...\n";
    $sqlite = new PDO("sqlite:$sqlitePath");
    $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connecting to MySQL...\n";
    $mysql = new PDO("mysql:host=127.0.0.1;port=3306;dbname=wbmtsms", "root", "");
    $mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Disable foreign key checks for the session
    $mysql->exec("SET FOREIGN_KEY_CHECKS = 0;");

    $tables = ['users', 'services'];

    foreach ($tables as $table) {
        echo "Migrating table: $table...\n";
        
        // Clear target table in MySQL to avoid duplicate key errors
        try {
            $mysql->exec("DELETE FROM `$table`" );
        } catch (Exception $e) {
            $mysql->exec("TRUNCATE TABLE `$table`" );
        }
        
        // Fetch all rows from SQLite
        $stmt = $sqlite->query("SELECT * FROM `$table`" );
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($rows) === 0) {
            echo "No rows found in SQLite for table: $table. Skipping...\n";
            continue;
        }

        // Get columns
        $columns = array_keys($rows[0]);
        $colList = implode(', ', array_map(fn($c) => "`$c`" , $columns));
        $valPlaceholders = implode(', ', array_fill(0, count($columns), '?'));
        
        $insertQuery = "INSERT INTO `$table` ($colList) VALUES ($valPlaceholders)";
        $insertStmt = $mysql->prepare($insertQuery);

        $insertedCount = 0;
        foreach ($rows as $row) {
            $values = [];
            foreach ($columns as $col) {
                $values[] = $row[$col];
            }
            $insertStmt->execute($values);
            $insertedCount++;
        }
        echo "Successfully migrated $insertedCount rows for table: $table\n";
    }

    // Re-enable foreign key checks
    $mysql->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "Data migration completed successfully!\n";

} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    exit(1);
}
