<?php
session_start();
if (isset($_SESSION['user'])) {
    header('Location: profile.php');
    exit;
}

include("includes/db.php");
include("includes/header.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Find user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify password
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user'] = $user;
        $_SESSION['user_id'] = $user['id'];
        header('Location: profile.php');
        exit;

    } else {

        $error = "❌ Invalid login credentials";
    }
}
?>

<style>

.login-container{
    width:400px;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.login-container h2{
    text-align:center;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
}

.login-btn{
    width:100%;
    padding:12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.login-btn:hover{
    background:#1d4ed8;
}

.error-msg{
    background:#fee2e2;
    color:#b91c1c;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    text-align:center;
}

</style>

<div class="login-container">

    <h2>🔑 Login</h2>

    <?php if($error): ?>

        <div class="error-msg">
            <?php echo $error; ?>
        </div>

    <?php endif; ?>

    <form method="post">

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="login-btn">
            Login
        </button>

    </form>

</div>

<?php include("includes/footer.php"); ?>