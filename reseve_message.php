<?php
include 'db.php';
include 'message.sql';

$destinataire = "moi@example.com";

$stmt = $conn->prepare("SELECT FROM sera WHERE destinataire = ? ORDER BY date_envoi DESC");
$stmt->bind_param("s", $destinataire);
$stmt->execute();
$result = $stmt->get_result();

echo "<h3>Messages reçus pour : $destinataire</h3>";

while ($row = $result->fetch_assoc()) {
    echo "<p><strong>De:</strong> " . htmlspecialchars($row["expediteur"]) . "<br>";
    echo "<strong>Message:</strong> " . nl2br(htmlspecialchars($row["contenu"])) . "<br>";
    echo "<em>Envoyé le " . $row["date_envoi"] . "</em></p><hr>";
}

$stmt->close();
?>
