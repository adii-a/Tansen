<?php
$conn = new mysqli("localhost", "root", "", "tansen_library");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM songs WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$song = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($song['song_name']) ?> - Details</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1><?= htmlspecialchars($song['song_name']) ?></h1>
    <p><strong>Artist:</strong> <?= htmlspecialchars($song['artist']) ?></p>
    <p><strong>Genre:</strong> <?= htmlspecialchars($song['genre']) ?></p>
    <p><strong>Year:</strong> <?= htmlspecialchars($song['year']) ?></p>
    <p><strong>YouTube:</strong> <a href="<?= htmlspecialchars($song['youtube_link']) ?>" target="_blank">Watch</a></p>

    <footer>
    TANSEN — A music library project<br>
    Developed by Aditya Sahu, Abhishek Anand, Rishikesh Jadhav
</footer>

</body>
</html>
