<?php
require_once 'config/database.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM vehicule WHERE id = ?");
$stmt->execute([$id]);
$v = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE vehicule SET matricule=?, modele=?, puissance_fiscale=?, kilometrage=?, date_achat=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['matricule'], $_POST['modele'], $_POST['puissance_fiscale'], $_POST['kilometrage'], $_POST['date_achat'], $id]);
    header('Location: index.php');
    exit;
}
?>
<form method="post">
    <input type="text" name="matricule" value="<?= $v['matricule'] ?>" required>
    <input type="text" name="modele" value="<?= $v['modele'] ?>" required>
    <input type="number" name="puissance_fiscale" value="<?= $v['puissance_fiscale'] ?>" required>
    <input type="number" name="kilometrage" value="<?= $v['kilometrage'] ?>" required>
    <input type="date" name="date_achat" value="<?= $v['date_achat'] ?>" required>
    <button type="submit">Modifier</button>
</form>