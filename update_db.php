<?php
require_once 'config.php';

try {
    // 1. Alter Students Table to add missing fields
    $pdo->exec("ALTER TABLE students ADD COLUMN IF NOT EXISTS roll_no VARCHAR(50);");
    $pdo->exec("ALTER TABLE students ADD COLUMN IF NOT EXISTS year VARCHAR(20);");
    $pdo->exec("ALTER TABLE students ADD COLUMN IF NOT EXISTS section VARCHAR(10);");
    $pdo->exec("ALTER TABLE students ADD COLUMN IF NOT EXISTS year_of_passing INT;");

    // 2. Alter Faculty (Staff) Table to add missing fields
    $pdo->exec("ALTER TABLE faculty ADD COLUMN IF NOT EXISTS roll_no VARCHAR(50);");
    $pdo->exec("ALTER TABLE faculty ADD COLUMN IF NOT EXISTS department VARCHAR(50);");
    $pdo->exec("ALTER TABLE faculty ADD COLUMN IF NOT EXISTS advisor_class VARCHAR(100);");
    $pdo->exec("ALTER TABLE faculty ADD COLUMN IF NOT EXISTS mobile_number VARCHAR(15);");
    $pdo->exec("ALTER TABLE faculty ADD COLUMN IF NOT EXISTS handling_subject VARCHAR(100);");

    // 3. Create Timetable table
    $pdo->exec("CREATE TABLE IF NOT EXISTS timetable (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_type ENUM('student', 'staff'),
        user_id VARCHAR(50), -- relates to login_id/roll_no
        day_of_week VARCHAR(10),
        period_1 VARCHAR(100), -- 9.00-10.00
        period_2 VARCHAR(100), -- 10.00-11.00
        period_3 VARCHAR(100)  -- 11.00-12.00
    );");

    // 4. Create Support Contacts table
    $pdo->exec("CREATE TABLE IF NOT EXISTS support_contacts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100),
        email VARCHAR(100),
        contact_number VARCHAR(20)
    );");
    
    // Clear out old data from the specific tables we will be seeding (to avoid duplicates on multiple runs)
    $pdo->exec("DELETE FROM students;");
    $pdo->exec("DELETE FROM faculty;");
    $pdo->exec("TRUNCATE TABLE timetable;");
    $pdo->exec("TRUNCATE TABLE support_contacts;");

    echo "Tables altered/created successfully.\n";

    // 5. Seed Support Contact
    $stmt = $pdo->prepare("INSERT INTO support_contacts (name, email) VALUES (?, ?)");
    $stmt->execute(['tharuniya', 'tharuniya.cs23@krct.ac.in']);

    // 6. Seed Faculty Data (Only Keerthana)
    $facultyQuery = "INSERT INTO faculty (name, roll_no, login_id, password, department, advisor_class, mobile_number, handling_subject) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($facultyQuery);
    
    $stmt->execute(['keerthana', '30123', 'keerthana - 30123', password_hash('30123', PASSWORD_BCRYPT), 'CSE', '3nd year,CSE,C', '6384277576', 'CN']);

    // Get Faculty IDs for student mappings
    $stmtGetFac = $pdo->prepare("SELECT faculty_id FROM faculty WHERE name = ?");
    $stmtGetFac->execute(['keerthana']);
    $fac3_id = $stmtGetFac->fetchColumn();

    // 7. Seed Student Data (Only Tharuniya)
    $studentQuery = "INSERT INTO students (name, roll_no, login_id, password, year, course, section, year_of_passing, mobile_number, faculty_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($studentQuery);

    $stmt->execute(['tharuniya', 'csc23171', 'tharuniya-csc23171', password_hash('csc23171', PASSWORD_BCRYPT), '3nd year', 'CSE', 'B', 2027, '8838575298', $fac3_id]);

    // 8. Seed Timetable Data
    $ttQuery = "INSERT INTO timetable (user_type, user_id, day_of_week, period_1, period_2, period_3) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($ttQuery);
    $days = ['MON', 'TUE', 'WED', 'THU', 'FRI'];

    // Timetable: Student (tharuniya-csc23171)
    foreach ($days as $day) {
        $stmt->execute(['student', 'tharuniya-csc23171', $day, 'OOAD', 'CN', 'TOC']);
    }

    // Timetable: Staff (keerthana - 30123)
    foreach ($days as $day) {
        $stmt->execute(['staff', 'keerthana - 30123', $day, 'A SEC', 'C SEC', 'B SEC']);
    }

    echo "Data seeded successfully.\n";

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage() . "\n";
}
?>
