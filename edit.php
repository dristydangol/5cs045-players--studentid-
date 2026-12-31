EDIT.PHP
<?php
require _DIR_ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_players SET player_name = ?, age = ?, city_id = ?   WHERE player_id = ?');
    $stmt->execute([$_POST['player_name'], $_POST['age'],
     $_POST['city_id'] , $_POST['player_id']]);
    header('Location: index.php');
    exit;
}
                                                                    
$stmt = $pdo->prepare('SELECT * FROM exam_players WHERE player = ?');
$stmt->execute([$_GET['id'] ?? 0]);
$player = $stmt->fetch();

if (!$player) {
    exit('Player not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Edit Player</h1>

    <form method="post">
        <input type="hidden" name="player_id" value="<?= htmlspecialchars($player['player_id']) ?>">
        <label>Player Name: <input type="text" name="player_name" value="<?= htmlspecialchars($animal['player_name']) ?>" required></label>
        <label>Age: <input type="number" name="age" value="<?= htmlspecialchars($player['age']) ?>" required></label>
        <label>City ID: <input type="text" name="city_id" value="<?= htmlspecialchars($player['city_id']) ?>" required></label>
        <button type="submit">Save</button>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>