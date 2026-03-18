<?php
// Get parameters from URL
$name = htmlspecialchars($_GET['name'] ?? 'Student');
$course = htmlspecialchars($_GET['course'] ?? 'your course');
$rating = htmlspecialchars($_GET['rating'] ?? 'your rating');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Submitted Successfully</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }
        .success-container {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 90%;
            animation: fadeIn 0.5s ease-out;
        }
        .checkmark {
            color: #4CAF50;
            font-size: 5rem;
            margin-bottom: 1rem;
            animation: bounce 0.5s;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
        }
        .highlight {
            color: #3498db;
            font-weight: bold;
        }
        .details {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 1.5rem 0;
            text-align: left;
        }
        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 1rem;
        }
        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="checkmark">✓</div>
        <h1>Thank You, <span class="highlight"><?= $name ?></span>!</h1>
        <p>Your feedback has been successfully submitted. We truly appreciate you taking the time to help us improve.</p>
        
        <div class="details">
            <p><strong>Course:</strong> <?= $course ?></p>
            <p><strong>Your Rating:</strong> <?= $rating ?></p>
            <p><strong>Submission Time:</strong> <?= date('F j, Y \a\t g:i a') ?></p>
        </div>
        
        <p>We'll review your feedback and use it to enhance our teaching quality.</p>
        <a href="index.html" class="btn">Return to Home</a>
    </div>
</body>
</html>