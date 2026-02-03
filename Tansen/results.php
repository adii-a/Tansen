<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "tansen_library";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$searchBy = $_GET['searchBy'];
$searchTerm = trim($_GET['searchTerm']);
$year = $_GET['year'];

$query = "SELECT * FROM songs WHERE LOWER($searchBy) LIKE LOWER(?)";
$params = ["%$searchTerm%"];
$types = "s";

if (!empty($year)) {
    $query .= " AND year = ?";
    $params[] = $year;
    $types .= "i";
}

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results - TANSEN</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <h1>Search Results</h1>

    <?php if ($result->num_rows > 0): ?>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li>
                    <a href="song_details.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['song_name']) ?></a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No songs found. <a href="add_song.html">Add a song?</a></p>
    <?php endif; ?>

    <footer>
    TANSEN — A music library project<br>
    Developed by Aditya Sahu, Abhishek Anand, Rishikesh Jadhav
</footer>

</body>
</html>
