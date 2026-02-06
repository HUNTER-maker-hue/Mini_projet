<?php

$file = "tasks.json";
$tasks = json_decode(file_get_contents($file), true);

if (isset($_POST['add'])) {
    $newTask = [
        "id" => time(),
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "priorite" => $_POST['priorite'],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $_POST['date_limite']
    ];
    $tasks[] = $newTask;
    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
}

if (isset($_GET['statut'])) {
    foreach ($tasks as &$t) {
        if ($t['id'] == $_GET['id']) {
            if ($t['statut'] == "à faire") $t['statut'] = "en cours";
            else if ($t['statut'] == "en cours") $t['statut'] = "terminée";
        }
    }
    file_put_contents($file, json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
}

if (isset($_GET['delete'])) {
    $tasks = array_filter($tasks, fn($t) => $t['id'] != $_GET['id']);
    file_put_contents($file, json_encode(array_values($tasks), JSON_PRETTY_PRINT));
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gestion des tâches</title>
</head>
<body>

<h2>Ajouter une tâche</h2>
<form method="post">
    <input type="text" name="titre" placeholder="Titre" required><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <select name="priorite">
        <option>basse</option>
        <option>moyenne</option>
        <option>haute</option>
    </select><br>
    <input type="date" name="date_limite" required><br>
    <button name="add">Ajouter</button>
</form>

<hr>

<h2>Liste des tâches</h2>

<?php
$total = count($tasks);
$terminees = 0;
$retard = 0;
$today = date("Y-m-d");

foreach ($tasks as $t):
    if ($t['statut'] == "terminée") $terminees++;
    if ($t['statut'] != "terminée" && $t['date_limite'] < $today) $retard++;
?>
<div style="border:1px solid black; margin:5px; padding:5px;">
    <strong><?= $t['titre'] ?></strong><br>
    <?= $t['description'] ?><br>
    Priorité : <?= $t['priorite'] ?><br>
    Statut : <?= $t['statut'] ?><br>
    Date limite : <?= $t['date_limite'] ?><br>

    <?php if ($t['statut'] != "terminée"): ?>
        <a href="?statut=1&id=<?= $t['id'] ?>">Changer statut</a>
    <?php endif; ?>

    | <a href="?delete=1&id=<?= $t['id'] ?>">Supprimer</a>

    <?php if ($t['statut'] != "terminée" && $t['date_limite'] < $today): ?>
        <p style="color:red;">⚠ En retard</p>
    <?php endif; ?>
</div>
<?php endforeach; ?>

<hr>

<h2>Statistiques</h2>
<p>Total : <?= $total ?></p>
<p>Terminées : <?= $terminees ?></p>
<p>Pourcentage : <?= $total ? round(($terminees/$total)*100) : 0 ?>%</p>
<p>En retard : <?= $retard ?></p>

</body>
</html>