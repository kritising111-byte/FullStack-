
<?php
require 'connect.php';

$sql = "SELECT * FROM Resources";
$stmt = $pdo->query($sql);
$resources = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Learning Resources</title>
</head>
<body>

    <h1>PadhaiLekhai - Learning Resources</h1>

    <h2>Available Resources</h2>

    <a href="add.php">Add New Resource</a>

    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Category ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Resource Type</th>
            <th>Resource URL</th>
            <th>Action</th>
        </tr>

        <?php foreach ($resources as $resource): ?>
        <tr>
            <td><?= htmlspecialchars($resource['ResourceID']) ?></td>
            <td><?= htmlspecialchars($resource['CategoryID'] ?? '') ?></td>
            <td><?= htmlspecialchars($resource['Title']) ?></td>
            <td><?= htmlspecialchars($resource['Description'] ?? '') ?></td>
            <td><?= htmlspecialchars($resource['ResourceType'] ?? '') ?></td>
            <td><?= htmlspecialchars($resource['ResourceURL'] ?? '') ?></td>
            <td>
                <a href="edit.php?id=<?= $resource['ResourceID'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $resource['ResourceID'] ?>">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
