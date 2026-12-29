
<?php
require 'connect.php';

if (!isset($_GET['id']) && !isset($_POST['id'])) {
    exit("Invalid resource ID.");
}

$id = $_SERVER['REQUEST_METHOD'] == 'POST' ? $_POST['id'] : $_GET['id'];

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    exit("Invalid resource ID.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("DELETE FROM Resources WHERE ResourceID = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM Resources WHERE ResourceID = ?");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit("Resource not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Resource</title>
</head>
<body>
    <h1>Delete Resource</h1>

    <p>Are you sure you want to delete this resource?</p>

    <h3><?= htmlspecialchars($resource['Title']) ?></h3>

    <form method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
        <button type="submit">Yes, Delete</button>
    </form>

    <a href="index.php">Cancel</a>
</body>
</html>
