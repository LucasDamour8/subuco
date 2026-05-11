<?php
// 1. Database Connection
include 'includes/dbd.php';

// 2. Fetch Gallery Data
// This query fetches ALL images with no WHERE conditions to ensure full coverage
$query = "SELECT * FROM gallery ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

include 'includes/header.php';
?>

<style>
    :root {
        --subuco-primary: #2d5a27; /* Matching your green theme */
        --subuco-accent: #10b981;
        --glass: rgba(255, 255, 255, 0.95);
    }

    .gallery-container {
        padding: 160px 5% 80px;
        max-width: 1300px;
        margin: auto;
    }

    .gallery-title {
        text-align: center;
        margin-bottom: 50px;
    }

    .gallery-title h1 {
        font-size: 2.5rem;
        color: #1e293b;
        font-weight: 800;
    }

    /* 3. Responsive Grid System */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
    }

    /* 4. Hover & Interaction Styles */
    .gallery-card {
        position: relative;
        height: 300px;
        border-radius: 20px;
        overflow: hidden;
        cursor: pointer;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .gallery-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
    }

    .gallery-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
    }

    .gallery-card:hover img {
        transform: scale(1.1);
    }

    /* Hover Overlay */
    .card-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 25px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .gallery-card:hover .card-overlay {
        opacity: 1;
    }

    .card-overlay span {
        color: var(--subuco-accent);
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .card-overlay h3 {
        color: white;
        margin: 5px 0 0;
        font-size: 1.25rem;
    }

    /* 5. Designed Modal System */
    .g-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(8px);
        z-index: 9999;
        padding: 20px;
        align-items: center;
        justify-content: center;
    }

    .g-modal-content {
        background: white;
        width: 100%;
        max-width: 1100px;
        border-radius: 24px;
        display: flex;
        flex-direction: row; /* Horizontal for desktop */
        overflow: hidden;
        animation: slideUp 0.4s ease;
    }

    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .g-modal-view {
        flex: 1.5;
        background: #000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .g-modal-view img {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
    }

    .g-modal-info {
        flex: 1;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .g-modal-info .tag {
        display: inline-block;
        background: #f1f5f9;
        color: var(--subuco-primary);
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .g-modal-info h2 { font-size: 2rem; color: #1e293b; margin-bottom: 20px; }
    .g-modal-info p { color: #64748b; line-height: 1.8; font-size: 1.1rem; }

    .close-g {
        position: absolute;
        top: 30px;
        right: 30px;
        color: white;
        font-size: 2rem;
        cursor: pointer;
    }

    /* Responsiveness for Mobile */
    @media (max-width: 900px) {
        .g-modal-content { flex-direction: column; max-height: 90vh; overflow-y: auto; }
        .g-modal-info { padding: 25px; }
    }
</style>

<div class="gallery-container">
    <div class="gallery-title">
        <h1>Our Experience Gallery</h1>
        <p>Glimpses of peace and purpose at Subuco</p>
    </div>

    <div class="gallery-grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="gallery-card" onclick="openGallery('<?= $row['image_name'] ?>', '<?= addslashes($row['caption']) ?>', '<?= addslashes($row['category']) ?>', '<?= addslashes($row['description']) ?>')">
                <img src="assets/uploads/gallery/<?= $row['image_name'] ?>" alt="Subuco Gallery">
                <div class="card-overlay">
                    <span><?= htmlspecialchars($row['category']) ?></span>
                    <h3><?= htmlspecialchars($row['caption']) ?></h3>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div id="galleryModal" class="g-modal">
    <span class="close-g" onclick="closeGallery()">&times;</span>
    <div class="g-modal-content">
        <div class="g-modal-view">
            <img id="modalImg" src="" alt="">
        </div>
        <div class="g-modal-info">
            <div>
                <span class="tag" id="modalCat">Category</span>
                <h2 id="modalTitle">Image Title</h2>
                <p id="modalDesc">Description text goes here.</p>
            </div>
        </div>
    </div>
</div>

<script>
    function openGallery(img, title, cat, desc) {
        document.getElementById('modalImg').src = 'assets/uploads/gallery/' + img;
        document.getElementById('modalTitle').innerText = title;
        document.getElementById('modalCat').innerText = cat;
        document.getElementById('modalDesc').innerText = desc || "No additional details provided.";
        document.getElementById('galleryModal').style.display = 'flex';
        document.body.style.overflow = 'hidden'; // Stop background scrolling
    }

    function closeGallery() {
        document.getElementById('galleryModal').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close when clicking outside the box
    window.onclick = function(event) {
        let modal = document.getElementById('galleryModal');
        if (event.target == modal) { closeGallery(); }
    }
</script>

<?php include 'includes/footer.php'; ?>