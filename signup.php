<?php
require_once "db.php";
$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$username = trim($_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);

if ($stmt->execute()) {
echo "<script>
alert('Account created successfully! Please log in.');
window.location.href = 'login.php';
</script>";
exit();
} else {
$error = "Username already exists.";
}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Sign Up</title>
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
background-color: rgba(255,255,255,0.9);
padding: 40px;
border-radius: 15px;
box-shadow: 0 8px 30px rgba(0,0,0,0.2);
animation: fadeIn 1.5s ease;
}
h2 { text-align: center; color: #333; }
input, button {
width: 100%;
padding: 12px;
margin: 8px 0;
border-radius: 8px;
border: 1px solid #ccc;
}
button {
background-color: #007bff;
color: white;
border: none;
font-weight: bold;
}
button:hover {
background-color: #0056b3;
}
@keyframes fadeIn {
from { opacity: 0; transform: scale(0.9); }
to { opacity: 1; transform: scale(1); }
}
.message {
color: red;
text-align: center;
}
</style>
</head>
<body>
<div class="container">
<h2>Sign Up</h2>
<?php if ($error) echo "<p class='message'>$error</p>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Register</button>
</form>
<p style="text-align:center;">Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
