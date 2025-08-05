CREATE DATABASE sera;
USE sera;

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur VARCHAR(100),
    destinataire VARCHAR(100),
    contenu TEXT,
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
);
