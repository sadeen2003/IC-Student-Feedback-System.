<?php
// Run once from the browser after placing the project in Laragon's www folder.
// Example: http://localhost/YIC_Student_Feedback_System_PHP/setup.php

$server = new PDO(
    'mysql:host=127.0.0.1;charset=utf8mb4',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$server->exec("CREATE DATABASE IF NOT EXISTS yic_feedback CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
require __DIR__ . '/config.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS student_registry (
    student_id VARCHAR(20) PRIMARY KEY,
    full_name VARCHAR(100) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS feedback (
    seq INT AUTO_INCREMENT PRIMARY KEY,
    id VARCHAR(40) NOT NULL UNIQUE,
    student_id VARCHAR(20) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    type VARCHAR(30) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    rating TINYINT NOT NULL,
    comments TEXT NOT NULL,
    feedback_date VARCHAR(30) NOT NULL,
    status ENUM('Pending','Reviewed','Responded') NOT NULL DEFAULT 'Pending',
    response TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_feedback_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT chk_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$students = [
    ['20231234', 'Sara Ahmed'], ['20231235', 'Noura Ali'],
    ['20231236', 'Maha Khalid'], ['20231237', 'Reem Hassan'],
    ['20231238', 'Lama Omar'], ['20241001', 'Huda Saleh'],
    ['20241002', 'Dana Faisal'], ['20241003', 'Rana Saad'],
    ['20241004', 'Abeer Majed'], ['20241005', 'Noor Ibrahim'],
    ['20251001', 'Amal Yasser'], ['20251002', 'Joud Fahad'],
    ['20251003', 'Raghad Sami'], ['20251004', 'Mariam Adel'],
    ['20251005', 'Layan Tareq']
];

$registryInsert = $pdo->prepare('INSERT IGNORE INTO student_registry (student_id, full_name) VALUES (?, ?)');
foreach ($students as [$studentId, $studentName]) {
    $registryInsert->execute([$studentId, $studentName]);
}

// Demo administrator credentials: ADMIN / admin@yic.edu.sa / YICAdmin@2026
$adminHash = password_hash('YICAdmin@2026', PASSWORD_DEFAULT);
$admin = $pdo->prepare("INSERT INTO users (id, name, email, password_hash, role)
    VALUES ('ADMIN', 'YIC Administrator', 'admin@yic.edu.sa', ?, 'admin')
    ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), password_hash=VALUES(password_hash), role='admin'");
$admin->execute([$adminHash]);

// Ten demo student accounts; all use the same test password.
$studentHash = password_hash('Student@2026', PASSWORD_DEFAULT);
$userInsert = $pdo->prepare("INSERT IGNORE INTO users (id, name, email, password_hash, role) VALUES (?, ?, ?, ?, 'student')");
foreach (array_slice($students, 0, 10) as [$studentId, $studentName]) {
    $userInsert->execute([$studentId, $studentName, $studentId . '@student.yic.edu.sa', $studentHash]);
}

// Ten sample feedback records, inserted only when their demo IDs do not already exist.
$sampleFeedback = [
    ['FB-DEMO-0001','20231234','Sara Ahmed','Course','Web Application Development',5,'The course content is clear and useful.','01 Dec 2026','Responded','Thank you for your positive feedback.'],
    ['FB-DEMO-0002','20231235','Noura Ali','Campus Service','Library Services',4,'The library is helpful, but more study spaces are needed.','02 Dec 2026','Reviewed',''],
    ['FB-DEMO-0003','20231236','Maha Khalid','Course','Database Systems',4,'The practical examples helped me understand the topics.','02 Dec 2026','Responded','We appreciate your comments.'],
    ['FB-DEMO-0004','20231237','Reem Hassan','Campus Service','Student Cafeteria',3,'Please add more healthy meal options.','03 Dec 2026','Pending',''],
    ['FB-DEMO-0005','20231238','Lama Omar','Course','Computer Networks',5,'The instructor explains the lessons clearly.','03 Dec 2026','Responded','Thank you for sharing your experience.'],
    ['FB-DEMO-0006','20241001','Huda Saleh','Campus Service','Parking Facilities',2,'Parking availability is limited during peak hours.','04 Dec 2026','Pending',''],
    ['FB-DEMO-0007','20241002','Dana Faisal','Course','Software Engineering',4,'The project activities are useful.','04 Dec 2026','Reviewed',''],
    ['FB-DEMO-0008','20241003','Rana Saad','Campus Service','Wi-Fi Service',3,'The connection is sometimes slow in classrooms.','05 Dec 2026','Pending',''],
    ['FB-DEMO-0009','20241004','Abeer Majed','Course','Web Programming',5,'I enjoyed the hands-on coding exercises.','05 Dec 2026','Responded','Thank you. Your feedback has been recorded.'],
    ['FB-DEMO-0010','20241005','Noor Ibrahim','Campus Service','Student Support Office',4,'The staff are helpful and friendly.','06 Dec 2026','Reviewed','']
];
$feedbackInsert = $pdo->prepare('INSERT IGNORE INTO feedback (id, student_id, student_name, type, subject, rating, comments, feedback_date, status, response) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
foreach ($sampleFeedback as $record) {
    $feedbackInsert->execute($record);
}

$counts = [];
foreach (['student_registry', 'users', 'feedback'] as $table) {
    $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
}

echo '<h2>Setup completed successfully</h2>';
echo '<p>Database: yic_feedback</p>';
echo '<p>Record counts: student_registry = ' . $counts['student_registry'] . ', users = ' . $counts['users'] . ', feedback = ' . $counts['feedback'] . '.</p>';
echo '<p>Admin login: ADMIN / admin@yic.edu.sa / YICAdmin@2026</p>';
echo '<p>Demo student password: Student@2026 (use one of the seeded student IDs).</p>';
echo '<p><a href="login.php">Open YIC Student Feedback System</a></p>';
echo '<p><b>Security:</b> Delete setup.php after setup is complete.</p>';
?>
