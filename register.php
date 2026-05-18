<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (isset($_SESSION['user'])) {
    header('Location: profile.php');
    exit;
}
include("includes/db.php");
include("includes/header.php");

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $emailExists = $stmt->fetchColumn() > 0;

    if ($emailExists) {
        $error = "❌ This email address is already registered. Please login or use a different email.";
    } else {
        // Secure password hashing
        $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO users
            (name,email,password,phone,address,height,weight)
            VALUES(?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $_POST['name'],
            $email,
            $hashedPassword,
            $_POST['phone'],
            $_POST['address'],
            $_POST['height'],
            $_POST['weight']
        ]);

        $success = "✅ Registration successful!";
    }
}
?>

<style>

.register-container{
    width:450px;
    margin:40px auto;
    background:#ffffff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.register-title{
    text-align:center;
    margin-bottom:25px;
    color:#1f2937;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:bold;
    color:#374151;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:8px;
    font-size:15px;
}

.form-group input:focus{
    outline:none;
    border-color:#16a34a;
    box-shadow:0 0 5px rgba(22,163,74,0.3);
}

.register-btn{
    width:100%;
    padding:12px;
    background:#16a34a;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

.register-btn:hover{
    background:#15803d;
}

.success-msg{
    background:#dcfce7;
    color:#166534;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    text-align:center;
}

.login-link{
    text-align:center;
    margin-top:15px;
}

.login-link a{
    color:#16a34a;
    text-decoration:none;
    font-weight:bold;
}

.login-link a:hover{
    text-decoration:underline;
}

body{
    background:#f3f4f6;
}

</style>

<div class="register-container">

    <h2 class="register-title">📝 Create Account</h2>

    <?php if($success): ?>

        <div class="success-msg">
            <?php echo $success; ?>
            <br><br>
            <a href="login.php">Login Here</a>
        </div>

    <?php endif; ?>

    <?php if($error): ?>
        <div class="error-msg">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone">
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address">
        </div>

        <div class="form-group">
            <label>Height (cm)</label>
            <input type="number" step="0.1" name="height">
        </div>

        <div class="form-group">
            <label>Weight (kg)</label>
            <input type="number" step="0.1" name="weight">
        </div>

        <button type="submit" class="register-btn">
            Register
        </button>

    </form>

    <div class="login-link">
        Already have an account?
        <a href="login.php">Login</a>
    </div>

</div>

<?php include("includes/footer.php"); ?>