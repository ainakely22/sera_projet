<?php
include 'include/db.php';


$sql = "CREATE TABLE IF NOT EXISTS message (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur VARCHAR(100) NOT NULL,
    destinataire VARCHAR(100) NOT NULL,
    contenu TEXT NOT NULL,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->exec($sql);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expediteur = $_POST["expediteur"];
    $destinataire = $_POST["destinataire"];
    $contenu = $_POST["contenu"];

  
    $stmt = $conn->prepare("INSERT INTO message (expediteur, destinataire, contenu) VALUES (?, ?, ?)");
    $stmt->execute([$expediteur, $destinataire, $contenu]);

    echo "Message envoyé avec succès.";
}
?>

<form method="post">
    Expéditeur : <input type="text" name="expediteur" required><br>
    Destinataire : <input type="text" name="destinataire" required><br>
    Message :<br>
    <textarea name="contenu" rows="4" cols="40" required></textarea><br>
     <a href="affichage_message.php"><button type="submit" value=  "envoyer"></button> </a>
</form>
