<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row["password"])) {
            $_SESSION["user"] = $row["username"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Fjalëkalimi është gabim!";
        }
    } else {
        $error = "Përdoruesi nuk ekziston!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Hyr</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h2>Hyr</h2>
  <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <form method="post">
    <input type="text" name="username" placeholder="Përdoruesi" required><br>
    <input type="password" name="password" placeholder="Fjalëkalimi" required><br>
    <button type="submit">Hyr</button>
  </form>
  <p>Nuk ke llogari? <a href="register.php">Regjistrohu</a></p>
</body>
</html>
