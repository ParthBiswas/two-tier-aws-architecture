<?php
// =============================================
// Feedback Website - Main Application File
// Deploy this to: /var/www/html/index.php
// =============================================

// Database credentials
// ⚠️ IMPORTANT: Replace with your DB Server's actual Private IP
// In production, use environment variables instead of hardcoded credentials
$host   = getenv('DB_HOST') ?: "10.0.1.103";   // Private IP of DB-Server
$user   = getenv('DB_USER') ?: "web_user";
$pass   = getenv('DB_PASS') ?: "StrongPassword123!";
$dbname = getenv('DB_NAME') ?: "feedback_db";

$status_message = "";

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Attempt database connection
    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Connection failed. Please check your Security Groups and DB status.");
    }

    // Prepare and bind the statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO user_feedback (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $_POST['name'], $_POST['email'], $_POST['message']);

    if ($stmt->execute()) {
        $status_message = "<div class='success'>Thank you! Your feedback has been submitted successfully.</div>";
    } else {
        $status_message = "<div class='error'>There was an error submitting your feedback. Please try again.</div>";
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .form-container {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 { margin-top: 0; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #0056b3;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover { background-color: #004494; }
        .success {
            padding: 10px;
            background-color: #d4edda;
            color: #155724;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
        }
        .error {
            padding: 10px;
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>We Value Your Feedback</h2>

        <?php echo $status_message; ?>

        <form method="POST" action="">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required placeholder="John Doe">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required placeholder="john@example.com">

            <label for="message">Feedback</label>
            <textarea id="message" name="message" rows="5" required placeholder="Tell us what you think..."></textarea>

            <button type="submit">Submit Feedback</button>
        </form>
    </div>
</body>
</html>
