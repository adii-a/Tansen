<?php
$conn = new mysqli("localhost", "root", "", "tansen_library");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$stmt = $conn->prepare("INSERT INTO songs (song_name, artist, genre, year, youtube_link) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssis", $_POST['song_name'], $_POST['artist'], $_POST['genre'], $_POST['year'], $_POST['youtube_link']);
$stmt->execute();

echo "<p>Song added successfully. <a href='index.html'>Go back</a></p>";
?>
