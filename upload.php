<?php
include "config/db.php"; // Make sure db.php defines $pdo

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get and sanitize form data
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $category = isset($_POST['category']) ? htmlspecialchars($_POST['category']) : '';
    $price = isset($_POST['price']) ? (float) $_POST['price'] : 0;
    $stock = isset($_POST['stock']) ? htmlspecialchars($_POST['stock']) : '';
    $description = isset($_POST['description']) ? htmlspecialchars($_POST['description']) : '';

    // Check if image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $imageName = $image['name'];
        $imageTmpPath = $image['tmp_name'];
        $imageSize = $image['size'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        // Validate extension
        if (!in_array($imageExt, $allowedExts)) {
            die("Only JPG, JPEG, PNG, and GIF files are allowed.");
        }

        // Validate size (max 2MB)
        if ($imageSize > 2 * 1024 * 1024) {
            die("Image size must be less than 2MB.");
        }

        // Create unique image name
        $newImageName = uniqid() . "." . $imageExt;

        // Upload directory
        $uploadDir = "uploads/";
        $uploadPath = $uploadDir . $newImageName;

        // Make sure uploads folder exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Move the uploaded file
        if (move_uploaded_file($imageTmpPath, $uploadPath)) {
            try {
                // Insert into database
                $stmt = $pdo->prepare("INSERT INTO users (name, category, price, image, stock, description) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $category, $price, $stock, $description, $uploadPath]);

                // Redirect to index.php after successful insert
                header("Location: index.php");
                exit();

            } catch (PDOException $e) {
                die("Database Error: " . $e->getMessage());
            }
        } else {
            die("Failed to upload image.");
        }

    } else {
        die("Image is required.");
    }

} else {
    die("Invalid request.");
}
?>
