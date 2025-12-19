<?php
include 'db_connect.php';

$qualification = trim($_GET['qualification'] ?? '');

if ($qualification === '') {
echo "<p class='message'>⚠️ Please select a qualification.</p>";
exit;
}

$qualification = $conn->real_escape_string($qualification);
$sql = "SELECT * FROM courses WHERE qualification_required = '$qualification'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Courses for <?= htmlspecialchars($qualification) ?></title>
<style>
body {
background-image: url('images/image1.avif');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
margin: 0;
padding: 0;
font-family: Arial, sans-serif;
color: #fff;
display: flex;
justify-content: center;
align-items: center;
flex-direction: column;
min-height: 100vh;
}

.container {
background: rgba(0, 0, 0, 0.6);
padding: 30px;
border-radius: 10px;
max-width: 700px;
width: 90%;
animation: fadeIn 1s ease-out;
}

h2 {
text-align: center;
color: #ffeb3b;
}

a {
text-decoration: none;
color: #03a9f4;
display: block;
margin: 10px 0;
transition: transform 0.3s;
}

a:hover {
transform: scale(1.05);
color: #4caf50;
}

.message {
background: rgba(255, 255, 255, 0.8);
padding: 15px;
border-radius: 5px;
color: #000;
margin-top: 20px;
text-align: center;
}

@keyframes fadeIn {
from { opacity: 0; transform: translateY(20px); }
to { opacity: 1; transform: translateY(0); }
}
</style>
</head>
<body>
<div class="container">
<h2>Courses for <?= htmlspecialchars($qualification) ?></h2>

<?php
if ($result && $result->num_rows > 0) {
while ($row = $result->fetch_assoc()) {
echo "<a href='course_detail.php?id=" . $row['id'] . "'><h3>" . htmlspecialchars($row['title']) . "</h3></a>";
}
} else {
echo "<p class='message'>❌ No courses found for this qualification.</p>";
}

$conn->close();
?>
</div>
</body>
</html>

