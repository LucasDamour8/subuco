<?php
// Enable error reporting to diagnose blank pages
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/dbd.php';

// SQL query matching the structure: image_path, status, category
$query = "SELECT * FROM content WHERE status='published' AND category='blog' ORDER BY created_at DESC";
$blogs = mysqli_query($conn, $query);

if (!$blogs) {
    die("Database Query Error: " . mysqli_error($conn));
}

include 'includes/header.php';
?>

<style>
    :root { --subuco-green: #2d5a27; }

    .blog-main-section {
        padding: 150px 5% 80px; 
        background-color: #fcfcfc;
        min-height: 100vh;
    }

    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .blog-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eee;
        transition: 0.3s ease-in-out;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .blog-img { width: 100%; height: 220px; background: #eee; }
    .blog-img img { width: 100%; height: 100%; object-fit: cover; }

    .blog-content { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
    .blog-content h3 { font-size: 1.4rem; color: #333; margin: 10px 0; }
    .blog-content p { color: #666; font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px; }

    .read-more {
        margin-top: auto;
        color: var(--subuco-green);
        text-decoration: none;
        font-weight: bold;
        display: inline-block;
    }
</style>

<section class="blog-main-section">
    <div class="container">
        <h2 style="text-align: center; color: var(--subuco-green); margin-bottom: 40px;">SUBUCO Blog</h2>

        <div class="blog-grid">
            <?php if(mysqli_num_rows($blogs) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($blogs)): ?>
                    <div class="blog-card">
                        <div class="blog-img">
                            <!-- ISSUE FIXED: Corrected path to assets/uploads/blogs/ -->
                            <?php 
                                $imageName = !empty($row['image_path']) ? $row['image_path'] : 'default.jpg';
                                $imagePath = "assets/uploads/blogs/" . $imageName;
                            ?>
                            <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                        </div>
                        
                        <div class="blog-content">
                            <small style="color: #888;">
                                <i class="fa fa-calendar"></i> <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                            </small>

                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            
                            <p>
                                <?php 
                                    // Using 'body' or 'content' column to show the summary
                                    $text = !empty($row['body']) ? $row['body'] : $row['summary'];
                                    echo substr(strip_tags($text), 0, 120); 
                                ?>...
                            </p>

                            <!-- LINKED BY ID -->
                            <a href="blogview.php?id=<?php echo $row['id']; ?>" class="read-more">
                                Read Full Story &rarr;
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <p style="color: #999;">No published blog posts found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>