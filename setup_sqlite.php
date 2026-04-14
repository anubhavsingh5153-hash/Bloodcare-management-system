<?php
$dbPath = __DIR__ . '/config/bloodcare.sqlite';

try {
    $conn = new PDO('sqlite:' . $dbPath);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "
    CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS donors (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        age INTEGER NOT NULL,
        gender TEXT NOT NULL,
        blood_group TEXT NOT NULL,
        contact_number TEXT NOT NULL,
        address TEXT,
        last_donation_date DATE,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS blood_stock (
        blood_group TEXT PRIMARY KEY,
        quantity INTEGER DEFAULT 0,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    INSERT OR IGNORE INTO blood_stock (blood_group, quantity) VALUES
    ('A+', 0), ('A-', 0), ('B+', 0), ('B-', 0),
    ('AB+', 0), ('AB-', 0), ('O+', 0), ('O-', 0);

    CREATE TABLE IF NOT EXISTS blood_requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        patient_name TEXT NOT NULL,
        blood_group TEXT NOT NULL,
        units_needed INTEGER NOT NULL,
        status TEXT DEFAULT 'Pending',
        is_emergency INTEGER DEFAULT 0,
        hospital_name TEXT,
        contact_phone TEXT,
        request_date DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );

    CREATE TABLE IF NOT EXISTS notifications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        title TEXT NOT NULL,
        message TEXT NOT NULL,
        type TEXT DEFAULT 'info',
        is_read INTEGER DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    );


    CREATE TABLE IF NOT EXISTS hospitals (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        address TEXT NOT NULL,
        city TEXT NOT NULL,
        phone TEXT,
        email TEXT,
        website TEXT,
        image_url TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    INSERT OR IGNORE INTO hospitals (name, address, city, phone, email, website, image_url) VALUES 
    ('City General Hospital', '123 Medical Way', 'Mumbai', '+91 22 1234 5678', 'contact@citygeneral.com', 'http://citygeneral.com', 'https://images.unsplash.com/photo-1587350859728-117622bb7aef?auto=format&fit=crop&w=800&q=80'),
    ('St. Lukes Medical Center', '45 Caring Lane', 'Delhi', '+91 11 8765 4321', 'info@stlukes.org', 'http://stlukes.org', 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=800&q=80'),
    ('Apollo Healthcare', '99 Wellness St', 'Bangalore', '+91 80 5555 1212', 'admin@apollo.in', 'http://apollo.in', 'https://images.unsplash.com/photo-1586773860418-d3b979781a39?auto=format&fit=crop&w=800&q=80');

    CREATE TABLE IF NOT EXISTS hospital_inventory (
        hospital_id INTEGER,
        blood_group TEXT,
        quantity INTEGER DEFAULT 0,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (hospital_id, blood_group),
        FOREIGN KEY (hospital_id) REFERENCES hospitals(id) ON DELETE CASCADE
    );

    -- Seed inventory for all blood groups for each hospital
    INSERT OR IGNORE INTO hospital_inventory (hospital_id, blood_group)
    SELECT h.id, b.blood_group 
    FROM hospitals h CROSS JOIN (SELECT 'A+' as blood_group UNION SELECT 'A-' UNION SELECT 'B+' UNION SELECT 'B-' UNION SELECT 'AB+' UNION SELECT 'AB-' UNION SELECT 'O+' UNION SELECT 'O-') b;

    -- Trigger to keep aggregate blood_stock table in sync with hospital_inventory sums
    CREATE TRIGGER IF NOT EXISTS sync_global_stock_after_update
    AFTER UPDATE ON hospital_inventory
    BEGIN
        UPDATE blood_stock 
        SET quantity = (SELECT SUM(quantity) FROM hospital_inventory WHERE blood_group = NEW.blood_group),
            updated_at = CURRENT_TIMESTAMP
        WHERE blood_group = NEW.blood_group;
    END;

    CREATE TRIGGER IF NOT EXISTS sync_global_stock_after_insert
    AFTER INSERT ON hospital_inventory
    BEGIN
        UPDATE blood_stock 
        SET quantity = (SELECT SUM(quantity) FROM hospital_inventory WHERE blood_group = NEW.blood_group),
            updated_at = CURRENT_TIMESTAMP
        WHERE blood_group = NEW.blood_group;
    END;

    INSERT OR IGNORE INTO users (id, name, email, password, role) VALUES 
    (1, 'Admin', 'admin@bloodcare.com', '" . password_hash('admin123', PASSWORD_BCRYPT) . "', 'admin');

    -- Seeding Launch Kit Donors
    INSERT OR IGNORE INTO donors (name, age, gender, blood_group, contact_number, city, address, last_donation_date) VALUES 
    ('Rahul Sharma', 28, 'Male', 'O+', '+91 98765 43210', 'Mumbai', 'Andheri West', '2023-11-15'),
    ('Priya Patel', 24, 'Female', 'A-', '+91 91234 56789', 'Mumbai', 'Bandra East', NULL),
    ('Amit Verma', 35, 'Male', 'B+', '+91 88888 77777', 'Delhi', 'Connaught Place', '2024-01-20'),
    ('Sneha Reddy', 30, 'Female', 'O-', '+91 77777 66666', 'Bangalore', 'Indiranagar', '2023-12-05'),
    ('Vikram Singh', 42, 'Male', 'AB+', '+91 99999 88888', 'Delhi', 'Saket', NULL);

    -- Seeding Initial Hospital Stock (Strategic Distribution)
    UPDATE hospital_inventory SET quantity = 15 WHERE blood_group = 'O+' AND hospital_id = 1;
    UPDATE hospital_inventory SET quantity = 8 WHERE blood_group = 'A-' AND hospital_id = 1;
    UPDATE hospital_inventory SET quantity = 12 WHERE blood_group = 'B+' AND hospital_id = 2;
    UPDATE hospital_inventory SET quantity = 5 WHERE blood_group = 'O-' AND hospital_id = 2;
    UPDATE hospital_inventory SET quantity = 20 WHERE blood_group = 'AB+' AND hospital_id = 3;
    UPDATE hospital_inventory SET quantity = 10 WHERE blood_group = 'O+' AND hospital_id = 3;
    ";

    $conn->exec($sql);
    echo "SQLite Database initialized successfully!";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>
