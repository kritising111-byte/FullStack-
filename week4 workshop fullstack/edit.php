
<?php
require 'connect.php';

$id = $_GET['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    exit("Invalid Resource ID.");
}

$stmt = $pdo->prepare("SELECT * FROM Resources WHERE ResourceID = ?");
$stmt->execute([$id]);
$resource = $stmt->fetch();

if (!$resource) {
    exit("Resource not found.");
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['Title']);
    $description = trim($_POST['Description']);
    $type = trim($_POST['ResourceType']);
    $url = trim($_POST['ResourceURL']);
    $category = $_POST['CategoryID'];

    if (empty($title)) {
        $error = "Title is required.";
    } elseif (!filter_var($category, FILTER_VALIDATE_INT) || $category <= 0) {
        $error = "Please enter a valid Category ID.";
    } else {

        $sql = "UPDATE Resources
                SET CategoryID = ?, Title = ?, Description = ?, ResourceType = ?, ResourceURL = ?
                WHERE ResourceID = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category, $title, $description, $type, $url, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Resource</title>
</head>
<body>

    <h1>Edit Learning Resource</h1>

    <p style="color:red;"><?= htmlspecialchars($error) ?></p>

    <form method="POST">

        <label>Title:</label><br>
        <input type="text" name="Title" value="<?= htmlspecialchars($resource['Title']) ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="Description"><?= htmlspecialchars($resource['Description'] ?? '') ?></textarea><br><br>

        <label>Resource Type:</label><br>
        <input type="text" name="ResourceType" value="<?= htmlspecialchars($resource['ResourceType'] ?? '') ?>"><br><br>

        <label>Resource URL:</label><br>
        <input type="text" name="ResourceURL" value="<?= htmlspecialchars($resource['ResourceURL'] ?? '') ?>"><br><br>

        <label>Category ID:</label><br>
        <input type="number" name="CategoryID" value="<?= htmlspecialchars($resource['CategoryID'] ?? '') ?>" required min="1"><br><br>

        <button type="submit">Update Resource</button>

    </form>

</body>
</html>
