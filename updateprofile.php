<?php 
include 'header.php';
include 'db_connection.php';

// Check if user is logged in
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process form submission
    $name = trim($_POST['name']);
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $country = trim($_POST['country']);
    $pin_code = trim($_POST['pin_code']);
    $gender = trim($_POST['gender']);
    
    // Handle file upload
    $profile_pic = $user['profile_pic'];
    if (isset($_FILES['profilePic']) && $_FILES['profilePic']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/profile_pics/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate unique filename
        $file_extension = pathinfo($_FILES['profilePic']['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_extension;
        $target_path = $upload_dir . $filename;
        
        // Check if file is an image
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_info = finfo_open(FILEINFO_MIME_TYPE);
        $file_mime = finfo_file($file_info, $_FILES['profilePic']['tmp_name']);
        
        if (in_array($file_mime, $allowed_types)) {
            if (move_uploaded_file($_FILES['profilePic']['tmp_name'], $target_path)) {
                // Delete old profile picture if it exists
                if ($profile_pic && file_exists($profile_pic)) {
                    unlink($profile_pic);
                }
                $profile_pic = $target_path;
            }
        }
    }
    
    // Update user in database
    $stmt = $pdo->prepare("UPDATE users SET 
        name = ?, 
        mobile = ?, 
        email = ?, 
        address = ?, 
        city = ?, 
        country = ?, 
        pin_code = ?, 
        gender = ?, 
        profile_pic = ? 
        WHERE user_id = ?");
    
    $stmt->execute([
        $name, 
        $mobile, 
        $email, 
        $address, 
        $city, 
        $country, 
        $pin_code, 
        $gender, 
        $profile_pic, 
        $_SESSION['user_id']
    ]);
    
    // Update session variables
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    
    // Redirect to profile page with success message
    $_SESSION['profile_update_success'] = "Profile updated successfully!";
    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<!-- Your update profile form HTML goes here, pre-populated with user data -->
<!-- The form should be similar to your profile.php but with inputs enabled and a proper form submission handler -->