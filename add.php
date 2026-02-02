<?php include("config.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un événement</title>
</head>
<body>
    <h2>Nouvel événement</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Titre" required><br>
        <textarea name="description" maxlength="250" placeholder="Description (max 250 caractères)" required></textarea><br>
        <input type="file" name="image" required><br>
        <input type="url" name="source_link" placeholder="Lien source" required><br>
        <button type="submit" name="submit">Publier</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $source_link = $_POST['source_link'];

    // Upload image
    $image = $_FILES['image']['name'];
    $target = "uploads/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $sql = "INSERT INTO posts (title, image, description, source_link) 
            VALUES ('$title', '$image', '$description', '$source_link')";
    if ($conn->query($sql) === TRUE) {
        echo "Événement ajouté avec succès ! <a href='index.php'>Voir la liste</a>";
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>
