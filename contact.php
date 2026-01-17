<?php
// contact_action.php
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    }
    
    if (empty($errors)) {
        // Save to database
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        
        // Send email notification (would be implemented in a real application)
        // $to = "your@email.com";
        // $subject = "New Contact Message from RRR Hotel";
        // $body = "Name: $name\nEmail: $email\nMessage:\n$message";
        // mail($to, $subject, $body);
        
        // Redirect with success message
        $_SESSION['contact_success'] = "Thank you for your message! We'll get back to you soon.";
        header("Location: contact.php");
        exit();
    } else {
        $_SESSION['contact_errors'] = $errors;
        $_SESSION['contact_form_data'] = [
            'name' => $name,
            'email' => $email,
            'message' => $message
        ];
        header("Location: contact.php");
        exit();
    }
} else {
    header("Location: contact.php");
    exit();
}
?>