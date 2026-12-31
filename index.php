<?php

require 'connect.php';

$vets = $pdo->query('SELECT * FROM exam_players')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO exam_players (player_name, age, city_id)
         VALUES (?, ?, ?)'
    );

    $stmt->execute([
        $_POST['player_name'],
        $_POST['age'],
        $_POST['city_id'],
        $_POST['city_id'] !== '' ? $_POST['city_id'] : null
    ]);

    header('Location: index.php');
    exit;
}

$sql = "SELECT exam_players.player_id,
               exam_players.player_Name,
               exam_players.age,
               exam_players.city_id,
               exam_cities.city_name
        FROM exam_players
        LEFT JOIN exam_cities
        ON exam_players.city_id = exam_cities.city_id";

$exam_players = $pdo->query($sql)->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Player Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<style>
table, td, th {
  border: 1px solid;
  padding: 10px;
}

table {
  border-collapse: collapse;
}
</style>

<body>

    <h1>Players</h1>

    <form method="post">

        <label>Player Name:
            <input type="text" name="player_name" required>
        </label>
        <br><br>

        <label>Age:
            <input type="number" name="age" required>
        </label>
        <br><br>

        <label>City ID:
            <input type="number" name="city_id" required>
        </label>
        <br><br>

        <label>City Name:</label>

        <select name="city_name">
            <option value="">Select City</option>

            <?php foreach ($exam_city as $exam_city): ?>
                <option value="<?= htmlspecialchars($vet['city_id']) ?>">
                    <?= htmlspecialchars($vet['city_name']) ?>
                </option>
            <?php endforeach; ?>

        </select>
        <br><br>

        <button type="submit">Add</button>

    </form>

    <br>

    <table border="1">

        <tr>
            <th>Player ID</th>
            <th>Player Name</th>
            <th>Age</th>
            <th>City ID</th>
            <th>City Name</th>
        </tr>

        <?php foreach ($exam_players as $exam_players): ?>

            <tr>

                <td><?= htmlspecialchars($exam_players['player_id']) ?></td>

                <td><?= htmlspecialchars($exam_players['player_Name']) ?></td>

                <td><?= htmlspecialchars($exam_players['age']) ?></td>

                <td><?= htmlspecialchars($exam_players['city_id']) ?></td>

                <td>
                    <?= htmlspecialchars($exam_players['city_name'] ?? 'Not assigned') ?>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>
