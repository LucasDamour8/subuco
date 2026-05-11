<?php
// Enable error reporting to catch any hosting issues immediately
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'includes/dbd.php';

// Verify the connection variable exists from dbd.php
if (!isset($conn)) {
    die("Database connection error: Variable \$conn not found.");
}

// Fetch only 'Active' announcements
$query = "SELECT * FROM announcements WHERE status='Active' ORDER BY created_at DESC";
$announcements = mysqli_query($conn, $query);

include 'includes/header.php';
?>

<style>
    :root {
        --subuco-green: #2d5a27;
        --text-dark: #333;
    }

    .announcement-section {
        padding: 140px 5% 60px;
        min-height: 80vh;
        background-color: #f9f9f9;
    }

    .container {
        max-width: 1000px;
        margin: 0 auto;
    }

    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .page-header h2 {
        color: var(--subuco-green);
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .announcement-card {
        background: #fff;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border-left: 8px solid var(--subuco-green);
        transition: transform 0.2s;
    }

    .announcement-card:hover {
        transform: translateY(-3px);
    }

    /* Type-based coloring */
    .type-info { border-left-color: #0c5460; background-color: #f0faff; }
    .type-success { border-left-color: #155724; background-color: #f6fff8; }
    .type-warning { border-left-color: #856404; background-color: #fffdf5; }

    .ann-meta {
        font-size: 0.85rem;
        color: #888;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
    }

    .ann-title {
        font-size: 1.6rem;
        color: #111;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: bold;
    }

    .badge-info { background: #bee5eb; color: #0c5460; }
    .badge-success { background: #c3e6cb; color: #155724; }
    .badge-warning { background: #ffeeba; color: #856404; }

    @media (max-width: 768px) {
        .announcement-section { padding-top: 100px; }
        .ann-title { font-size: 1.3rem; }
    }
</style>

<section class="announcement-section">
    <div class="container">
        
        <div class="page-header">
            <h2>Latest Announcements</h2>
            <p>Stay updated with the latest news from SUBUCO.</p>
        </div>

        <div class="announcement-list">
            <?php if($announcements && mysqli_num_rows($announcements) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($announcements)): 
                    $typeClass = "type-" . htmlspecialchars($row['type']);
                    $badgeClass = "badge-" . htmlspecialchars($row['type']);
                ?>
                    <div class="announcement-card <?php echo $typeClass; ?>">
                        <div class="ann-meta">
                            <span><i class="fa fa-calendar"></i> <?php echo date('F d, Y', strtotime($row['created_at'])); ?></span>
                            <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($row['type']); ?></span>
                        </div>

                        <h3 class="ann-title"><?php echo htmlspecialchars($row['title']); ?></h3>
                        
                        <div class="ann-content">
                            <?php echo nl2br(htmlspecialchars($row['content'])); ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 50px; background: #fff; border-radius: 12px;">
                    <i class="fa fa-bullhorn" style="font-size: 3rem; color: #ccc; margin-bottom: 20px;"></i>
                    <p style="color: #999;">No active announcements at this time.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>