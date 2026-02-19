<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$conn->query("CREATE DATABASE IF NOT EXISTS lab_db");
$conn->select_db("lab_db");

// DROP table to prevent duplicates
$conn->query("DROP TABLE IF EXISTS students");

// Create Table (9 fields)
$conn->query("CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(20),
    gender VARCHAR(10),
    course VARCHAR(50),
    city VARCHAR(50),
    age INT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Insert 5 Different Students
$conn->query("INSERT INTO students 
(full_name, email, phone, gender, course, city, age) VALUES
('Ali Khan', 'ali@email.com', '03001234567', 'Male', 'BSCS', 'Lahore', 21),
('Sara Ahmed', 'sara@email.com', '03111234567', 'Female', 'BBA', 'Karachi', 22),
('Ahmed Raza', 'ahmed@email.com', '03221234567', 'Male', 'BSIT', 'Islamabad', 23),
('Fatima Noor', 'fatima@email.com', '03331234567', 'Female', 'BSSE', 'Multan', 20),
('Usman Ali', 'usman@email.com', '03441234567', 'Male', 'BCom', 'Faisalabad', 24)
");

// Fetch Data
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Records</title>
<style>
body { font-family: Arial; background:#f4f6f9; padding:20px; }
h2 { text-align:center; }
table { width:100%; border-collapse:collapse; background:white; }
th, td { padding:10px; border:1px solid #ddd; text-align:center; }
th { background:#0d6efd; color:white; }
tr:nth-child(even){ background:#f2f2f2; }
</style>
</head>
<body>

<h2>Student Records</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
<th>Course</th>
<th>City</th>
<th>Age</th>
<th>Registration Date</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['full_name']; ?></td>
<td><?= $row['email']; ?></td>
<td><?= $row['phone']; ?></td>
<td><?= $row['gender']; ?></td>
<td><?= $row['course']; ?></td>
<td><?= $row['city']; ?></td>
<td><?= $row['age']; ?></td>
<td><?= $row['registration_date']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
