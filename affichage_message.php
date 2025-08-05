<?php
include 'db.php';
$sql= "CREATE TABLE message(
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur VARCHAR(100) NOT NULL,
    destinataire VARCHAR(100) NOT NULL,
    contenu TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expediteur = $_POST["expediteur"];
    $destinataire = $_POST["destinataire"];
    $contenu = $_POST["contenu"];

    $stmt = $conn->prepare("INSERT INTO sera (expediteur, destinataire, contenu) VALUES (?, ?, ?)");
    if ($stmt === false) {
        die("Erreur de préparation : " . $conn->error);
    }

    $stmt->bind_param("sss", $expediteur, $destinataire, $contenu);
    $stmt->execute();
    $stmt->close();

    echo "Message envoyé. <a href='messages.php'>Voir les messages</a>";
}
?>

<h2>Envoyer un message</h2>
<form method="post">
    Expéditeur : <input type="text" name="expediteur" required><br>
    Destinataire : <input type="text" name="destinataire" required><br>
    Message : <br>
    <textarea name="contenu" rows="4" cols="40" required></textarea><br>
    <input type="submit" value="Envoyer">
</form>
