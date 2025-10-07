<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
        echo "<p>Regjistrimi u krye me sukses! <a href='login.php'>Hyr tani</a></p>";
    } else {
        echo "<p style='color:red;'>Ky përdorues ekziston!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Regjistrohu</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h2>Regjistrohu</h2>
  <form method="post">
    <input type="text" name="username" placeholder="Përdoruesi" required><br>
    <input type="password" name="password" placeholder="Fjalëkalimi" required><br>
    <button type="submit">Regjistrohu</button>
  </form>
  <p>Ke llogari? <a href="login.php">Hyr këtu</a></p>
</body>
</html>
