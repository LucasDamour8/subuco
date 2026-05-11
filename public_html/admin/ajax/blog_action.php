<?php
require_once '../../includes/db.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // --- DELETE ACTION ---
    if ($action === 'delete') {
        $id = $_POST['blog_id'];
        // Optional: Delete physical image file here if needed
        $stmt = $pdo->prepare("DELETE FROM content WHERE id = ? AND category = 'blog'");
        if ($stmt->execute([$id])) {
            $response = ['success' => true];
        }
    } 
    
    // --- CREATE OR UPDATE ACTION ---
    else if ($action === 'create' || $action === 'update') {
        $title = $_POST['title'];
        $subcategory = $_POST['subcategory'];
        $status = $_POST['status'];
        $body = $_POST['body'];
        $id = $_POST['blog_id'] ?? null;

        $image_name = $_POST['current_image'] ?? ''; // Keep old image if no new one uploaded

        // Handle Image Upload
        if (!empty($_FILES['image']['name'])) {
            $target_dir = "../../assets/uploads/blogs/";
            if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = "blog_" . time() . "." . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name);
        }

        if ($action === 'create') {
            $stmt = $pdo->prepare("INSERT INTO content (title, subcategory, status, body, image, category) VALUES (?, ?, ?, ?, ?, 'blog')");
            $result = $stmt->execute([$title, $subcategory, $status, $body, $image_name]);
        } else {
            $stmt = $pdo->prepare("UPDATE content SET title=?, subcategory=?, status=?, body=?, image=? WHERE id=? AND category='blog'");
            $result = $stmt->execute([$title, $subcategory, $status, $body, $image_name, $id]);
        }

        if ($result) {
            $response = ['success' => true];
        } else {
            $response = ['success' => false, 'message' => 'Database error'];
        }
    }
}

echo json_encode($response);