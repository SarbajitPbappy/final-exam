<?php
include "db.php";

/* DELETE LOGIC */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // only delete if violated
    $conn->query("
        DELETE FROM survivors 
        WHERE id=$id AND violation_status='Violated'
    ");
}

/* FETCH DATA */
$result = $conn->query("SELECT * FROM survivors");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Survivors</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Survivors List</h2>

<table>
<tr>
    <th>Name</th>
    <th>Word</th>
    <th>Status</th>
    <th>Violation</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr class="<?= $row['round_status'] == 'Passed' ? 'pass' : 'fail' ?>">

    <td><?= $row['name'] ?></td>
    <td><?= $row['word'] ?></td>
    <td><?= $row['round_status'] ?></td>
    <td><?= $row['violation_status'] ?></td>

    <td>
        <?php if ($row['violation_status'] == "Violated") { ?>
            <a href="?delete=<?= $row['id'] ?>">Delete</a>
        <?php } ?>
    </td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>