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
        <input type="url" name="source_link" placeholder="Lien_source" required><br>
        <button type="submit" name="submit">Publier</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $lien_source = $_POST['lien_source'];

    // Upload image
    $image = $_FILES['image']['name'];
    $target = "images/" . basename($image);
    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    $sql = "INSERT INTO posts (titre, image, description, lien_source) 
            VALUES ('$titre', '$image', '$description', '$lien_source')";
    if ($conn->query($sql) === TRUE) {
        echo "Événement ajouté avec succès ! <a href='index.php'>Voir la liste</a>";
    } else {
        echo "Erreur : " . $conn->error;
    }
}
?>
