<?php
include "config.php";
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <h2>Mirë se erdhe, <?= htmlspecialchars($_SESSION["user"]) ?>!</h2>
  <p>Kjo është faqja jote personale.</p>
  <a href="logout.php">Dil</a>
</body>
</html>
