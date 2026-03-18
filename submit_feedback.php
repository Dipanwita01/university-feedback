<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_connection.php';

$response = ['success' => false, 'message' => '', 'redirect' => ''];

try {
    // Validate required fields
    $required = ['name', 'email', 'course', 'quality_label'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Sanitize inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $student_id = !empty($_POST['student_id']) ? htmlspecialchars(trim($_POST['student_id'])) : null;
    $course = htmlspecialchars(trim($_POST['course']));
    $quality_label = $_POST['quality_label'];
    $comments = !empty($_POST['comments']) ? htmlspecialchars(trim($_POST['comments'])) : null;

    // Validate quality label
    $valid_labels = ['Worst', 'Poor', 'Average', 'Good', 'Excellent'];
    if (!in_array($quality_label, $valid_labels)) {
        throw new Exception("Invalid quality rating");
    }

    // Insert into database
    $sql = "INSERT INTO feedback (name, email, student_id, course, quality_label, comments, ip_address, user_agent) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("DB Prep Error: " . $conn->error);
    }

    $ip = $_SERVER['REMOTE_ADDR'];
    $agent = $_SERVER['HTTP_USER_AGENT'];
    
    $stmt->bind_param("ssssssss", $name, $email, $student_id, $course, $quality_label, $comments, $ip, $agent);

    if ($stmt->execute()) {
        $response['success'] = true;
        $response['redirect'] = 'success.php?' . http_build_query([
            'name' => $name,
            'course' => $course,
            'rating' => $quality_label
        ]);
    } else {
        throw new Exception("DB Exec Error: " . $stmt->error);
    }

    $stmt->close();
} catch (Exception $e) {
    error_log("Error: " . $e->getMessage());
    $response['message'] = $e->getMessage();
    http_response_code(400);
}

$conn->close();
echo json_encode($response);
?>