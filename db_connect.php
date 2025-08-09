<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "projectconnect";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare SQL statement
$stmt = $conn->prepare("INSERT INTO users (fName, lName, phone_number, gender, 
email_address, residence, next_of_kin, highest_study_level, course_studied, 
occupation, additional_skills) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Statement preparation failed: " . $conn->error);
}

// Sample user input (replace with actual user input)
$fName = "John";
$lName = "Doe";
$phone_number = "1234567890";
$gender = "Male";
$email_address = "johndoe@example.com";
$residence = "New York";
$next_of_kin = "Jane Doe";
$highest_study_level = "Bachelor's";
$course_studied = "Computer Science";
$occupation = "Software Engineer";
$additional_skills = "Web Development";

// Bind parameters
$stmt->bind_param("sssssssssss", $fName, $lName, $phone_number, $gender, 
$email_address, $residence, $next_of_kin, $highest_study_level, 
$course_studied, $occupation, $additional_skills);

// Execute statement
if ($stmt->execute()) {
    echo "Registration successful!";
} else {
    echo "Error: " . $stmt->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
