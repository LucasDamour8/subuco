<?php
// Enable error reporting to diagnose blank pages
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/dbd.php';

// 1. CATCH THE ID FROM THE URL
if(!isset($_GET['id'])) { 
    header("Location: blog.php"); 
    exit(); 
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$msg_success = "";

// 2. FETCH ARTICLE DATA USING ID
$blog_query = mysqli_query($conn, "
    SELECT c.*, u.full_name AS author_name 
    FROM content c 
    LEFT JOIN users u ON c.author_id = u.id 
    WHERE c.id='$id' AND c.status='published'
");
$data = mysqli_fetch_assoc($blog_query);

if(!$data) { 
    echo "<div style='padding:150px; text-align:center;'><h3>Article not found.</h3><a href='blog.php'>Return to Blog</a></div>"; 
    exit(); 
}

// Update View Count
mysqli_query($conn, "UPDATE content SET views = views + 1 WHERE id = '$id'");

// 3. HANDLE VISITOR FEEDBACK
if(isset($_POST['submit_interaction'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $type = mysqli_real_escape_string($conn, $_POST['interaction_type']); 
    $msg = mysqli_real_escape_string($conn, $_POST['message']);

    $insert = mysqli_query($conn, "INSERT INTO interactions (content_id, visitor_name, visitor_email, type, message, status) 
                         VALUES ('$id', '$name', '$email', '$type', '$msg', 'pending')");
    
    if($insert) { $msg_success = "Your feedback received, Thank you!"; }
}

// 4. FETCH SIDEBAR DATA
$recent_posts = mysqli_query($conn, "SELECT id, title, image_path, created_at FROM content WHERE status='published' AND id != '$id' ORDER BY created_at DESC LIMIT 3");
$comments = mysqli_query($conn, "SELECT * FROM interactions WHERE content_id='$id' AND status='approved' AND type='comment' ORDER BY created_at ASC");

include 'includes/header.php';
?>

<style>
    :root { --subuco-green: #2d5a27; --chat-bg: #f9fdf9; }
    .page-layout { display: flex; flex-wrap: wrap; gap: 30px; padding: 160px 5% 40px; max-width: 1300px; margin: auto; }
    .left-column { flex: 2; min-width: 320px; }
    .right-column { flex: 1; min-width: 300px; }

    .blog-article-card { background: #fff; border: 1px solid #eee; border-radius: 12px; overflow: hidden; margin-bottom: 40px; }
    .article-header { padding: 35px 40px 15px; }
    .main-title { font-size: 2.5rem; line-height: 1.2; margin: 10px 0; color: #1a1a1a; }
    .main-image { width: 100%; height: auto; max-height: 500px; object-fit: cover; display: block; border-bottom: 1px solid #eee; }
    .article-body { padding: 40px; font-size: 1.15rem; line-height: 1.9; color: #333; text-align: justify; }

    .chat-container { background: var(--chat-bg); border: 1px solid #eef4ee; border-radius: 12px; padding: 20px; margin-bottom: 30px; }
    .interaction-form-card { background: #fff; border: 1px solid #eee; padding: 30px; border-radius: 12px; }
    .form-input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 15px; display: block; box-sizing: border-box;}
    .submit-btn { background: var(--subuco-green); color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; }

    .sidebar-widget { background: #fff; border: 1px solid #eee; padding: 20px; border-radius: 12px; margin-bottom: 25px; }
    @media (max-width: 992px) { .page-layout { flex-direction: column; } }
</style>

<div class="page-layout">
    <div class="left-column">
        <article class="blog-article-card">
            <div class="article-header">
                <h1 class="main-title"><?php echo htmlspecialchars($data['title']); ?></h1>
                <p style="color:#777;">Published on <?php echo date('F d, Y', strtotime($data['created_at'])); ?> | <?php echo $data['views']; ?> Views</p>
            </div>

            <!-- ISSUE FIXED: Updated path to assets/uploads/blogs/ -->
            <img src="assets/uploads/blogs/<?php echo htmlspecialchars($data['image_path']); ?>" class="main-image">

            <div class="article-body">
                <?php echo nl2br($data['body']); ?>
            </div>
        </article>

        <h3>Feedbacks</h3>
        <div class="chat-container">
            <?php if(mysqli_num_rows($comments) > 0): ?>
                <?php while($c = mysqli_fetch_assoc($comments)): ?>
                    <div style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                        <strong style="color:var(--subuco-green)"><?php echo htmlspecialchars($c['visitor_name']); ?></strong>
                        <p style="margin-top:5px;"><?php echo nl2br(htmlspecialchars($c['message'])); ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color:#999;">No comments yet.</p>
            <?php endif; ?>
        </div>

        <div class="interaction-form-card">
            <h4>Leave a Comment</h4>
            <?php if($msg_success != "") echo "<p style='color:green'>$msg_success</p>"; ?>
            <form method="POST">
                <input type="text" name="name" class="form-input" placeholder="Your Name" required>
                <input type="email" name="email" class="form-input" placeholder="Email (Optional)">
                <input type="hidden" name="interaction_type" value="comment">
                <textarea name="message" rows="4" class="form-input" placeholder="Message" required></textarea>
                <button type="submit" name="submit_interaction" class="submit-btn">Post Feedback</button>
            </form>
        </div>
    </div>

    <div class="right-column">
        <div class="sidebar-widget">
            <h4 style="color:var(--subuco-green)">Other Stories</h4>
            <?php while($rp = mysqli_fetch_assoc($recent_posts)): ?>
                <a href="blogview.php?id=<?php echo $rp['id']; ?>" style="display:flex; gap:10px; text-decoration:none; margin-bottom:15px; align-items:center;">
                    <!-- ISSUE FIXED: Updated sidebar image path -->
                    <img src="assets/uploads/blogs/<?php echo $rp['image_path']; ?>" style="width:60px; height:50px; object-fit:cover; border-radius:5px;">
                    <span style="color:#333; font-size:0.9rem; font-weight:600;"><?php echo htmlspecialchars($rp['title']); ?></span>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>