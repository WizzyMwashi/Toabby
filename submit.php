<?php
// Connect to the database securely
$conn = new mysqli("localhost", "root", "", "projectconnect");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get and validate form data
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$phone_number = $_POST['phone'];
$gender = $_POST['gender'];
$email_address = $_POST['email'];
$residence = $_POST['Residence'];
$next_of_kin = $_POST['kin'];
$highest_study_level = $_POST['study-level'];
$course_studied = $_POST['course'];
$occupation = $_POST['occupation'];
$additional_skills = $_POST['skills'];

// Validate required fields (prevent empty values)
if (empty($fname) || empty($lname) || empty($phone_number) || empty($email_address) || empty($residence)) {
    die("Error: Required fields are missing.");
}

// Validate email format
if (!filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
    die("Error: Invalid email format.");
}

// Validate phone number (only digits, min 7 to max 15 characters)
if (!preg_match("/^[0-9]{7,15}$/", $phone_number)) {
    die("Error: Invalid phone number.");
}

// Use Prepared Statements to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO users (fname, lname, phone_number, gender, email_address, residence, next_of_kin, highest_study_level, course_studied, occupation, additional_skills) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssssssss", $fname, $lname, $phone_number, $gender, $email_address, $residence, $next_of_kin, $highest_study_level, $course_studied, $occupation, $additional_skills);

// Execute statement safely
if ($stmt->execute()) {
    echo "Registration successful!";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
