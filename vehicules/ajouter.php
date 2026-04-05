<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = $_POST['matricule'];
    $modele = $_POST['modele'];
    $puissance = $_POST['puissance_fiscale'];
    $km = $_POST['kilometrage'];
    $date = $_POST['date_achat'];

    $sql = "INSERT INTO vehicule (matricule, modele, puissance_fiscale, kilometrage, date_achat)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$matricule, $modele, $puissance, $km, $date]);

    header('Location: index.php');
    exit;
}
?>
<form method="post">
    <input type="text" name="matricule" placeholder="Matricule" required>
    <input type="text" name="modele" placeholder="Modèle" required>
    <input type="number" name="puissance_fiscale" placeholder="CV" required>
    <input type="number" name="kilometrage" placeholder="Km" required>
    <input type="date" name="date_achat" required>
    <button type="submit">Ajouter</button>
</form>