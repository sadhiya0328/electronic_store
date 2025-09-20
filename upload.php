

<?php 
include "config/database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name        = isset($_POST["name"]) ? htmlspecialchars($_POST["name"]) : "";
    $category    = isset($_POST["category"]) ? htmlspecialchars($_POST["category"]) : "";
    $price       = isset($_POST["price"]) ? htmlspecialchars($_POST["price"]) : "";
    $stock       = isset($_POST["stock"]) ? htmlspecialchars($_POST["stock"]) : "";
    $description = isset($_POST["description"]) ? htmlspecialchars($_POST["description"]) : "";

    $uploadPath = null; 
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $imageName = $image['name'];
        $imageTmpPath = $image['tmp_name'];
        $imageSize = $image['size'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($imageExt, $allowedExts)) {
            die("Only JPG, JPEG, PNG, and GIF files are allowed.");
        }

        
        if ($imageSize > 2 * 1024 * 1024) { 
            die("Image size must be less than 2MB.");
        }

        
        $newImageName = uniqid() . "." . $imageExt;

        
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $uploadPath = $uploadDir . $newImageName;

        
        if (!move_uploaded_file($imageTmpPath, $uploadPath)) {
            die("Error uploading image.");
        }
    } else {
        die("Image is required.");
    }

    
    try {
        $sql = "INSERT INTO users (name, category, price, stock, description, image) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $category, $price, $stock, $description, $uploadPath]);

        header("Location: index.php");
        exit(); 
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
} else {
    die("Invalid request.");
}
?>