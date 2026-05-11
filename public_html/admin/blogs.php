<?php
require_once '../includes/db.php';
session_start();

// Enable error reporting for debugging on host
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (empty($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user_data = $stmt->fetch();

$alert = '';
$alert_type = '';

function createSlug($str) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $str)));
}

/* QUICK STATUS UPDATE */
if (isset($_GET['quick_status'])) {
    $new_status = $_GET['quick_status'];
    $id = (int)$_GET['id'];
    $pdo->prepare("UPDATE content SET status=? WHERE id=?")->execute([$new_status, $id]);
    header("Location: blogs.php"); exit;
}

/* CREATE */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    try {
        $title    = trim($_POST['title'] ?? '');
        $category = 'blog';
        $status   = trim($_POST['status'] ?? 'draft');
        $body     = trim($_POST['body'] ?? '');
        $summary  = substr(strip_tags($body), 0, 150);
        $slug     = createSlug($title);
        $image_name = NULL;

        if (!empty($_FILES['image']['name'])) {
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $image_name = 'blog_' . time() . '.' . $ext;
            $upload_path = '../assets/uploads/blogs/';
            if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path . $image_name);
        }

        // FIXED: Column name 'image_path' matches your screenshot
        $ins = $pdo->prepare("INSERT INTO content (title, slug, summary, body, category, image_path, status, author_id)
                              VALUES (?,?,?,?,?,?,?,?)");
        $ins->execute([$title, $slug, $summary, $body, $category, $image_name, $status, $_SESSION['user_id']]);
        $alert = "Post created successfully!";
    } catch (PDOException $e) {
        $alert = "Database Error: " . $e->getMessage();
    }
}

/* UPDATE */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update') {
    try {
        $id = (int)($_POST['blog_id'] ?? 0);
        $title = $_POST['title'];
        $status = $_POST['status'];
        $body = $_POST['body'];
        $img = $_POST['current_image'];

        if (!empty($_FILES['image']['name'])) {
            $img = 'blog_' . time() . '.' . strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            move_uploaded_file($_FILES['image']['tmp_name'], '../assets/uploads/blogs/' . $img);
        }

        // FIXED: Column name 'image_path' matches your screenshot
        $pdo->prepare("UPDATE content SET title=?, body=?, status=?, image_path=?, slug=? WHERE id=?")
            ->execute([$title, $body, $status, $img, createSlug($title), $id]);
        $alert = "Post updated!";
    } catch (PDOException $e) {
        $alert = "Update Error: " . $e->getMessage();
    }
}

/* DELETE */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $pdo->prepare("DELETE FROM content WHERE id=?")->execute([$_GET['id']]);
    header("Location: blogs.php"); exit;
}

$blogs = $pdo->query("SELECT * FROM content WHERE category='blog' ORDER BY id DESC")->fetchAll();

include 'partials/header.php';
include 'partials/sidebar.php';
include 'partials/navbar.php';
?>

<div class="content-body">

    <?php if ($alert): ?>
        <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px; border:1px solid #b9f6ca;">
            <?= htmlspecialchars($alert) ?>
        </div>
    <?php endif; ?>

    <div class="page-header">
        <div>
            <h1>Blog Management</h1>
            <p>Manage your retreat stories and news updates.</p>
        </div>
        <button class="btn-primary" onclick="openModal()">+ Write New Post</button>
    </div>

    <div class="card-table">
        <table class="data-table">
            <thead>
                <tr>
                    <th>IMAGE</th>
                    <th>TITLE & SLUG</th>
                    <th>STATUS</th>
                    <th style="text-align:right;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($blogs as $blog): ?>
                <tr>
                    <td>
                        <?php 
                        // Using image_path from DB
                        $imgFile = !empty($blog['image_path']) ? $blog['image_path'] : '';
                        $imgSrc = $imgFile ? '../assets/uploads/blogs/'.$imgFile : 'https://via.placeholder.com/55'; 
                        ?>
                        <img src="<?= $imgSrc ?>" class="blog-img">
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($blog['title']) ?></strong><br>
                        <small style="color:#64748b;">/<?= htmlspecialchars($blog['slug']) ?></small>
                    </td>
                    <td>
                        <span class="status <?= $blog['status'] ?>">
                            <?= ucfirst($blog['status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <?php if($blog['status']=='draft'): ?>
                                <a href="?quick_status=published&id=<?= $blog['id'] ?>" class="btn-green">Publish</a>
                            <?php else: ?>
                                <a href="?quick_status=draft&id=<?= $blog['id'] ?>" class="btn-gray">To Draft</a>
                            <?php endif; ?>

                            <button onclick='editBlog(<?= json_encode($blog) ?>)' class="btn-edit">Edit</button>
                            <a href="?action=delete&id=<?= $blog['id'] ?>" class="btn-delete" onclick="return confirm('Delete this post?')">Del</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($blogs)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:30px; color:#64748b;">No blog posts found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="blogModal" class="modal">
    <div class="modal-box">
        <h3 id="modalTitle">Blog Post</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="create">
            <input type="hidden" name="blog_id" id="blog_id">
            <input type="hidden" name="current_image" id="current_image">

            <label style="font-size:12px; font-weight:bold; color:#64748b;">Post Title</label>
            <input type="text" name="title" id="title" placeholder="Enter title" required>

            <label style="font-size:12px; font-weight:bold; color:#64748b;">Featured Image</label>
            <input type="file" name="image">

            <label style="font-size:12px; font-weight:bold; color:#64748b;">Status</label>
            <select name="status" id="status">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>

            <label style="font-size:12px; font-weight:bold; color:#64748b;">Content Body</label>
            <textarea name="body" id="body" rows="6" placeholder="Write your story..."></textarea>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()" style="background:#f1f5f9; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;">Cancel</button>
                <button type="submit" style="background:#10b981; color:white; border:none; padding:10px 20px; border-radius:8px; cursor:pointer;">Save Post</button>
            </div>
        </form>
    </div>
</div>

<style>
/* Keeping your structure but improving readability */
* { box-sizing: border-box; font-family: 'Inter', sans-serif; }
.content-body { padding: 30px; background: #f8fafc; min-height: 100vh; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.card-table { background: white; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); overflow-x: auto; }
.data-table { width: 100%; border-collapse: collapse; }
.data-table th { background: #f8fafc; text-align: left; padding: 15px; color: #64748b; font-size: 12px; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
.data-table td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
.blog-img { width: 60px; height: 45px; object-fit: cover; border-radius: 6px; background: #eee; }
.status { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.status.published { background: #ecfdf5; color: #065f46; }
.status.draft { background: #fffbeb; color: #92400e; }
.actions { display: flex; gap: 8px; justify-content: flex-end; }
.btn-primary { background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }
.btn-green, .btn-gray, .btn-edit, .btn-delete { text-decoration: none; font-size: 12px; padding: 6px 12px; border-radius: 6px; font-weight: 600; cursor: pointer; border: none; }
.btn-green { background: #dcfce7; color: #166534; }
.btn-gray { background: #f1f5f9; color: #475569; }
.btn-edit { background: #eff6ff; color: #1d4ed8; }
.btn-delete { background: #fef2f2; color: #991b1b; }
.modal { display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.5); align-items: center; justify-content: center; z-index: 1000; }
.modal-box { background: white; width: 100%; max-width: 600px; border-radius: 16px; padding: 30px; }
.modal-box input, .modal-box select, .modal-box textarea { width: 100%; margin-top: 5px; margin-bottom: 15px; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; }
</style>

<script>
function openModal(){
    document.getElementById('blogModal').style.display='flex';
    document.getElementById('formAction').value='create';
    document.getElementById('modalTitle').innerText = 'New Blog Post';
}
function closeModal(){
    document.getElementById('blogModal').style.display='none';
}
function editBlog(data){
    openModal();
    document.getElementById('modalTitle').innerText = 'Edit Blog Post';
    document.getElementById('formAction').value='update';
    document.getElementById('blog_id').value=data.id;
    document.getElementById('title').value=data.title;
    document.getElementById('status').value=data.status;
    document.getElementById('body').value=data.body;
    document.getElementById('current_image').value=data.image_path; // Updated to match DB column
}
</script>

<?php include 'partials/footer.php'; ?>