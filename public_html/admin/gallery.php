<?php
require_once '../includes/db.php';
session_start();

/* ─────────────────────────────────────────────
   AUTH & ADMIN FETCH
───────────────────────────────────────────── */
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch user data for the sidebar/header profile images
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$alertMsg = '';
$alertType = '';

/* ---------------- DELETE ACTION ---------------- */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("SELECT image_name FROM gallery WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetch();
    
    if ($img) {
        $file = "../assets/uploads/gallery/" . $img['image_name'];
        if (file_exists($file)) {
            unlink($file);
        }
    }
    
    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
    $alertMsg = "Image removed successfully.";
    $alertType = "success";
}

/* ---------------- SAVE / UPDATE ---------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $id = $_POST['id'] ?? null;
    $caption = trim($_POST['caption']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $uploaded_by = $_SESSION['user_id'];

    try {
        if ($id) {
            // Update existing record
            $stmt = $pdo->prepare("UPDATE gallery SET caption=?, category=?, description=? WHERE id=?");
            $stmt->execute([$caption, $category, $description, $id]);
            $alertMsg = "Gallery details updated.";
            $alertType = "success";
        } else {
            // Insert new record
            if (!empty($_FILES['image']['name'])) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $fileName = time() . "_gallery." . $ext;
                $path = "../assets/uploads/gallery/";
                
                if (!is_dir($path)) {
                    mkdir($path, 0777, true);
                }
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $path . $fileName)) {
                    // MATCHES YOUR TABLE: image_name, caption, category, description, uploaded_by
                    $stmt = $pdo->prepare("INSERT INTO gallery (image_name, caption, category, description, uploaded_by) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$fileName, $caption, $category, $description, $uploaded_by]);
                    
                    $alertMsg = "New photo added to gallery.";
                    $alertType = "success";
                }
            }
        }
    } catch (PDOException $e) {
        $alertMsg = "Error: " . $e->getMessage();
        $alertType = "error";
    }
}

$photos = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();

include 'partials/header.php';
include 'partials/sidebar.php';
include 'partials/navbar.php';
?>

<div class="content-wrapper" style="padding: 30px; min-height: 100vh; background: #f8fafc;">
    
    <?php if ($alertMsg): ?>
        <div style="padding: 15px; background: <?= $alertType === 'success' ? '#ecfdf5' : '#fef2f2' ?>; color: <?= $alertType === 'success' ? '#065f46' : '#991b1b' ?>; border: 1px solid <?= $alertType === 'success' ? '#a7f3d0' : '#fecaca' ?>; border-radius: 10px; margin-bottom: 25px;">
            <?= $alertType === 'success' ? '✅' : '❌' ?> <?= htmlspecialchars($alertMsg) ?>
        </div>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
        <div>
            <h1 style="margin:0; font-size: 26px; font-weight: 800; color: #1e293b;">Photo Gallery</h1>
            <p style="color: #64748b; margin-top: 5px;">Manage and organize your retreat images</p>
        </div>
        <button onclick="openModal()" style="background: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 10px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);">
            + Upload New
        </button>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 25px;">
        <?php foreach ($photos as $p): ?>
            <div class="card" style="background: white; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                
                <div style="width: 100%; height: 240px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <img src="../assets/uploads/gallery/<?= htmlspecialchars($p['image_name']) ?>" 
                         style="width: 100%; height: 100%; object-fit: cover; cursor: pointer;" 
                         onclick="viewFull('../assets/uploads/gallery/<?= htmlspecialchars($p['image_name']) ?>')"
                         alt="Gallery Image"
                         onerror="this.src='../assets/img/placeholder.png'">
                </div>

                <div style="padding: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <h4 style="margin: 0; font-size: 18px; color: #1e293b;"><?= htmlspecialchars($p['caption']) ?></h4>
                        <span style="font-size: 11px; background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 6px; font-weight: 700; text-transform: uppercase;">
                            <?= htmlspecialchars($p['category']) ?>
                        </span>
                    </div>
                    
                    <p style="color: #64748b; font-size: 14px; margin: 12px 0; line-height: 1.6;">
                        <?= htmlspecialchars($p['description']) ?>
                    </p>

                    <div style="display: flex; gap: 10px; margin-top: 15px; padding-top: 15px; border-top: 1px solid #f1f5f9;">
                        <button onclick='editPhoto(<?= json_encode($p) ?>)' style="flex: 1; border: 1px solid #e2e8f0; background: white; color: #475569; padding: 10px; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 13px;">Edit</button>
                        
                        <a href="?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Permanently delete this image?')" style="background: #fef2f2; color: #ef4444; padding: 10px 15px; border-radius: 8px; text-decoration: none; border: 1px solid #fee2e2; display: flex; align-items: center; justify-content: center;">
                            🗑
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="modalOverlay" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.8); z-index: 9999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: white; width: 100%; max-width: 450px; border-radius: 20px; padding: 30px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
        <h2 id="mHeader" style="margin-top: 0; font-size: 20px; color: #1e293b;">Upload Photo</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" id="mId">
            <input type="hidden" name="save" value="1">

            <div style="margin-bottom: 15px;" id="fileInputContainer">
                <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #64748b;">Image File</label>
                <input type="file" name="image" style="width: 100%; font-size: 13px;">
            </div>

            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #64748b;">Title / Caption</label>
            <input type="text" name="caption" id="mCaption" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; outline: none;">

            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #64748b;">Category</label>
            <input type="text" name="category" id="mCategory" placeholder="e.g., Events" required style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; outline: none;">

            <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #64748b;">Description</label>
            <textarea name="description" id="mDescription" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; height: 100px; margin-bottom: 20px; outline: none; resize: none;"></textarea>

            <div style="display: flex; gap: 12px;">
                <button type="submit" style="flex: 2; background: #10b981; color: white; border: none; padding: 12px; border-radius: 10px; font-weight: 600; cursor: pointer;">Save Photo</button>
                <button type="button" onclick="closeModal()" style="flex: 1; background: #f1f5f9; color: #475569; border: none; padding: 12px; border-radius: 10px; font-weight: 600; cursor: pointer;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<div id="lightbox" onclick="this.style.display='none'" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 10000; align-items: center; justify-content: center; cursor: zoom-out;">
    <img id="lightboxImg" style="max-width: 95%; max-height: 90vh; border-radius: 4px; box-shadow: 0 0 20px rgba(0,0,0,0.5);">
</div>

<script>
function openModal() {
    document.getElementById('modalOverlay').style.display = 'flex';
    document.getElementById('mId').value = '';
    document.getElementById('mHeader').innerText = "Upload Photo";
    document.getElementById('fileInputContainer').style.display = 'block';
}

function closeModal() {
    document.getElementById('modalOverlay').style.display = 'none';
}

function viewFull(src) {
    const lb = document.getElementById('lightbox');
    document.getElementById('lightboxImg').src = src;
    lb.style.display = 'flex';
}

function editPhoto(data) {
    openModal();
    document.getElementById('mId').value = data.id;
    document.getElementById('mCaption').value = data.caption;
    document.getElementById('mCategory').value = data.category;
    document.getElementById('mDescription').value = data.description;
    document.getElementById('mHeader').innerText = "Edit Details";
    // Hide file input when editing so they don't have to re-upload image just to change text
    document.getElementById('fileInputContainer').style.display = 'none';
}
</script>

<?php include 'partials/footer.php'; ?>