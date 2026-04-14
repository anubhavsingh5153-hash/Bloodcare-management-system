<?php
try {
    $conn = new PDO('sqlite:' . __DIR__ . '/config/bloodcare.sqlite');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $cols = $conn->query('PRAGMA table_info(donors)')->fetchAll(PDO::FETCH_ASSOC);
    $has_city = false;
    foreach($cols as $c) {
        if($c['name'] === 'city') $has_city = true;
    }

    if(!$has_city) {
        $conn->exec("ALTER TABLE donors ADD COLUMN city TEXT DEFAULT ''");
        echo "Added 'city' column to donors table successfully!" . PHP_EOL;
    } else {
        echo "'city' column already exists in donors table." . PHP_EOL;
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
