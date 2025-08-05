<?php

include 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expediteur = $_POST["expediteur"];
    $destinataire = $_POST["destinataire"];
    $contenu = $_POST["contenu"];

    $stmt = $conn->prepare("INSERT INTO sera (expediteur, destinataire, contenu) VALUES (?, ?, ?)");
    $stmt->bind_param($expediteur, $destinataire, $contenu);
    $stmt->execute();
    $stmt->close();

    echo "Message envoyé.";
}
?>


<form method="post">
    Expéditeur : <input type="text" name="expediteur" required><br>
    Destinataire : <input type="text" name="destinataire" required><br>
    Message : <br>
    <textarea name="contenu" rows="4" cols="40" required></textarea><br>
    <input type="submit" value="Envoyer">
</form>
