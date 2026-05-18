<?php
session_start();

include("includes/db.php");
include("includes/header.php");

$success = "";
$error = "";

// Handle profile picture upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {

    if (isset($_SESSION['user']) && $_FILES['profile_pic']['error'] == 0) {

        $file = $_FILES['profile_pic'];

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        $filename = $file['name'];

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed) && $file['size'] <= 5242880) {

            $new_filename = "profile_" . $_SESSION['user']['id'] . "_" . time() . "." . $ext;

            $upload_path = "images/" . $new_filename;

            if (move_uploaded_file($file['tmp_name'], $upload_path)) {

                // Update database
                $stmt = $conn->prepare("
                    UPDATE users 
                    SET profile_pic = ? 
                    WHERE id = ?
                ");

                $stmt->execute([
                    $new_filename,
                    $_SESSION['user']['id']
                ]);

                // Update session
                $_SESSION['user']['profile_pic'] = $new_filename;

                $success = "✅ Profile picture updated successfully!";
            }

        } else {

            $error = "❌ Invalid file. Upload JPG, PNG, or GIF (Max 5MB)";
        }
    }
}
?>

<style>

body{
    background:#f3f4f6;
}

.page-title{
    text-align:center;
    margin-top:30px;
    color:#1f2937;
}

.profile-container{
    width:90%;
    max-width:900px;
    margin:30px auto;
}

.profile-card{
    background:#ffffff;
    border-radius:20px;
    padding:35px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    text-align:center;
}

.profile-pic{
    width:140px;
    height:140px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #16a34a;
    margin-bottom:20px;
}

.profile-card h3{
    margin-bottom:20px;
    color:#111827;
    font-size:28px;
}

.profile-info{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    margin-top:25px;
}

.info-box{
    background:#f9fafb;
    padding:18px;
    border-radius:12px;
    text-align:left;
    border:1px solid #e5e7eb;
}

.info-box strong{
    color:#16a34a;
}

.upload-section{
    margin-top:35px;
    background:#f9fafb;
    padding:25px;
    border-radius:15px;
    border:1px solid #e5e7eb;
}

.upload-section h3{
    margin-bottom:20px;
    color:#111827;
}

.file-input{
    padding:10px;
    background:white;
    border:1px solid #d1d5db;
    border-radius:8px;
    width:100%;
    margin-bottom:15px;
}

.upload-btn{
    background:#16a34a;
    color:white;
    padding:12px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    transition:0.3s;
}

.upload-btn:hover{
    background:#15803d;
}

.success-msg{
    background:#dcfce7;
    color:#166534;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
}

.error-msg{
    background:#fee2e2;
    color:#991b1b;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
}

.login-warning{
    background:#fee2e2;
    color:#991b1b;
    padding:20px;
    border-radius:12px;
    text-align:center;
    font-size:18px;
}

@media(max-width:768px){

    .profile-info{
        grid-template-columns:1fr;
    }

    .profile-card{
        padding:20px;
    }

}

</style>

<h2 class="page-title">👤 My Profile</h2>

<div class="profile-container">

<?php if($success): ?>

    <div class="success-msg">
        <?php echo $success; ?>
    </div>

<?php endif; ?>

<?php if($error): ?>

    <div class="error-msg">
        <?php echo $error; ?>
    </div>

<?php endif; ?>

<?php

if (!isset($_SESSION['user'])) {

    echo "<div class='login-warning'>";
    echo "✖ Please login to view your profile.";
    echo "</div>";

} else {

    $user = $_SESSION['user'];

    $pic = isset($user['profile_pic']) && $user['profile_pic']
        ? $user['profile_pic']
        : 'default_avatar.png';

?>

    <div class="profile-card">

        <img 
            src="images/<?php echo $pic; ?>" 
            alt="Profile"
            class="profile-pic"
        >

        <h3>
            Welcome, <?php echo htmlspecialchars($user['name']); ?>
        </h3>

        <div class="profile-info">

            <div class="info-box">
                <strong>Email:</strong><br>
                <?php echo htmlspecialchars($user['email']); ?>
            </div>

            <div class="info-box">
                <strong>Phone:</strong><br>
                <?php echo htmlspecialchars($user['phone']); ?>
            </div>

            <div class="info-box">
                <strong>Address:</strong><br>
                <?php echo htmlspecialchars($user['address']); ?>
            </div>

            <div class="info-box">
                <strong>Height:</strong><br>
                <?php echo htmlspecialchars($user['height']); ?> cm
            </div>

            <div class="info-box">
                <strong>Weight:</strong><br>
                <?php echo htmlspecialchars($user['weight']); ?> kg
            </div>

        </div>

        <div class="upload-section">

            <h3>📸 Upload Profile Picture</h3>

            <form method="POST" enctype="multipart/form-data">

                <input 
                    type="file"
                    name="profile_pic"
                    accept="image/*"
                    required
                    class="file-input"
                >

                <button type="submit" class="upload-btn">
                    Upload Picture
                </button>

            </form>

        </div>

    </div>

<?php } ?>

</div>

<?php include("includes/footer.php"); ?>