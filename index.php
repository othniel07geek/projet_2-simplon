<!DOCTYPE html>
<html>
<head>
    <title>Buzz Events</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Événements qui font le buzz</h1>
        <a href="add.php">➕ Ajouter un événement</a> | <a href="about.php">À propos</a>
        <hr>

        <?php
        include("config.php");
        $result = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
        while ($row = $result->fetch_assoc()) {
            echo "<div class='event'>";
            echo "<h2>" . $row['title'] . "</h2>";
            echo "<img src='uploads/" . $row['image'] . "'>";
            echo "<p>" . $row['description'] . "</p>";
            echo "<a href='" . $row['source_link'] . "' target='_blank'>Voir la source</a>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>
