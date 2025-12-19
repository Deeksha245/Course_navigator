<?php
include 'db_connect.php';
$id = intval($_GET['id'] ?? 0);

$sql = "SELECT * FROM courses WHERE id = $id";
$result = $conn->query($sql);

$course = null;

if ($result && $result->num_rows > 0) {
$course = $result->fetch_assoc();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Course Details</title>
<style>
body {
background-image: url('images/image4.jpg');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
font-family: Arial, sans-serif;
margin: 0;
padding: 0;
color: #fff;
display: flex;
justify-content: center;
align-items: center;
min-height: 100vh;
}

.container {
background-color: rgba(0, 0, 0, 0.7);
padding: 30px;
border-radius: 10px;
max-width: 700px;
animation: fadeIn 1s ease-in-out;
}

h1 {
font-size: 2em;
margin-bottom: 10px;
color: #ffeb3b;
}

h3 {
font-weight: normal;
margin-bottom: 15px;
line-height: 1.5;
}

p {
font-size: 1.1em;
}

@keyframes fadeIn {
from { opacity: 0; transform: translateY(30px); }
to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
<div class="container">
<?php if ($course): ?>
<h1><?= htmlspecialchars($course['title']) ?></h1>
<h3><?= nl2br(htmlspecialchars($course['description'])) ?></h3>
<p><strong>Required Qualification:</strong> <?= htmlspecialchars($course['qualification']) ?></p>
<?php else: ?>
<p>❌ Course not found.</p>
<?php endif; ?>
</div>
</body>
</html>

