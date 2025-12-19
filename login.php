<?php
session_start();
require_once "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$username = trim($_POST['username']);
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
$stmt->bind_result($hashed_password);
$stmt->fetch();
if (password_verify($password, $hashed_password)) {
$_SESSION['username'] = $username;
echo "<script>
alert('Login successful!');
window.location.href = 'index.html';
</script>";
exit();
} else {
$error = "Incorrect password.";
}
} else {
$error = "User not found.";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {
background-image: url('images/image4.jpg');
font-family: Arial, sans-serif;
display: flex;
height: 100vh;
align-items: center;
justify-content: center;
margin: 0;
}
.container {
background-color: rgba(255,255,255,0.95);
padding: 40px;
border-radius: 15px;
box-shadow: 0 8px 30px rgba(0,0,0,0.2);
animation: slideIn 1.2s ease;
}
h2 { text-align: center; color: #444; }
input, button {
width: 100%;
padding: 12px;
margin: 10px 0;
border-radius: 8px;
border: 1px solid #ccc;
}
button {
background-color: #28a745;
color: white;
border: none;
font-weight: bold;
}
button:hover {
background-color: #1e7e34;
}
.message {
color: red;
text-align: center;
}
@keyframes slideIn {
from { transform: translateY(-50px); opacity: 0; }
to { transform: translateY(0); opacity: 1; }
}
</style>
</head>
<body>
<div class="container">
<h2>Login</h2>
<?php if ($error) echo "<p class='message'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required autofocus>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
<p style="text-align:center;">Don't have an account? <a href="signup.php">Sign up</a></p>
</div>
</body>
</html>

