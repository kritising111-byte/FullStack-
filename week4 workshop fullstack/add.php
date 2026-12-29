
<?php
require 'connect.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['Title']);
    $description = trim($_POST['Description']);
    $type = trim($_POST['ResourceType']);
    $url = trim($_POST['ResourceURL']);
    $category = $_POST['CategoryID'];

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if (empty($title)) {
        $error = "Title is required.";
    } elseif (!filter_var($category, FILTER_VALIDATE_INT) || $category <= 0) {
        $error = "Please enter a valid Category ID.";
    }

    if (empty($error) && $file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = "The upload failed. Please try again.";

        } elseif ($file['size'] > $maxSize) {
            $error = "File is too large (maximum 2 MB).";

        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $error = "Only JPG, PNG or WEBP images are allowed.";
                $mime = null;
            }
        }
    }

    if (empty($error) && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $error = "The image could not be saved.";
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (empty($error)) {
        try {
            $sql = "INSERT INTO Resources
                    (CategoryID, Title, Description, ResourceType, ResourceURL, MainImage)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $category,
                $title,
                $description,
                $type,
                $url,
                $imageFile
            ]);

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $error = "The record could not be saved. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Resource</title>
</head>
<body>

    <h1>Add Learning Resource</h1>

    <p style="color:red;"><?= htmlspecialchars($error) ?></p>

    <form method="POST" enctype="multipart/form-data">

        <label>Title:</label><br>
        <input type="text" name="Title" required><br><br>

        <label>Description:</label><br>
        <textarea name="Description"></textarea><br><br>

        <label>Resource Type:</label><br>
        <input type="text" name="ResourceType"><br><br>

        <label>Resource URL:</label><br>
        <input type="text" name="ResourceURL"><br><br>

        <label>Category ID:</label><br>
        <input type="number" name="CategoryID" required min="1"><br><br>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
        <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp"><br><br>

        <button type="submit">Add Resource</button>

    </form>

</body>
</html>
