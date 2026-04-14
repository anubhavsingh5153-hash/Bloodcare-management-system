<?php
try {
    $conn = new PDO('sqlite:' . __DIR__ . '/config/bloodcare.sqlite');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $cols = $conn->query('PRAGMA table_info(blood_requests)')->fetchAll(PDO::FETCH_ASSOC);
    $colNames = array_column($cols, 'name');

    if (!in_array('is_emergency', $colNames)) {
        $conn->exec("ALTER TABLE blood_requests ADD COLUMN is_emergency INTEGER DEFAULT 0");
        echo "Added 'is_emergency' column OK." . PHP_EOL;
    } else {
        echo "'is_emergency' already exists." . PHP_EOL;
    }

    if (!in_array('hospital_name', $colNames)) {
        $conn->exec("ALTER TABLE blood_requests ADD COLUMN hospital_name TEXT DEFAULT ''");
        echo "Added 'hospital_name' column OK." . PHP_EOL;
    } else {
        echo "'hospital_name' already exists." . PHP_EOL;
    }

    if (!in_array('contact_phone', $colNames)) {
        $conn->exec("ALTER TABLE blood_requests ADD COLUMN contact_phone TEXT DEFAULT ''");
        echo "Added 'contact_phone' column OK." . PHP_EOL;
    } else {
        echo "'contact_phone' already exists." . PHP_EOL;
    }

    echo "Migration complete!";
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
