<?php
// 1. Database Connection
include 'includes/dbd.php';

$pageTitle = "HOME-SUBUCO";

// Fetching blogs - Limited to 3 for the 3-column layout
$blogs = mysqli_query($conn, "
    SELECT * FROM content 
    WHERE category='blog' AND status='published' 
    ORDER BY id DESC 
    LIMIT 3
");

// Fetching announcements
$announcements = mysqli_query($conn, "
    SELECT * FROM announcements 
    WHERE status='Active' 
    ORDER BY id DESC 
    LIMIT 5
");

// --- Fetching 4 images for the Home Gallery ---
$gallery_images = mysqli_query($conn, "
    SELECT * FROM gallery 
    ORDER BY created_at DESC 
    LIMIT 4
");

// Manually defining the images from your root folder for the slider
$hero_slides = ['garden.jpeg', 'hotel.jpeg', 'room.jpeg', 'sale.jpeg'];

include 'includes/header.php';
?>

<style>
/* --- HERO SLIDER ANIMATION --- */
.hero { position: relative; height: 85vh; overflow: hidden; background: #000; }
.hero-slider { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
.hero-slide { 
    position: absolute; 
    top: 0; 
    left: 0; 
    width: 100%; 
    height: 100%; 
    opacity: 0; 
    transition: opacity 1.5s ease-in-out; 
    z-index: 1; 
}
.hero-slide.active { opacity: 1; z-index: 2; }
.hero-slide img { width: 100%; height: 100%; object-fit: cover; }

.overlay { 
    position: absolute; 
    top: 0; 
    left: 0; 
    width: 100%; 
    height: 100%; 
    background: rgba(0,0,0,0.5); 
    z-index: 3; 
}

.hero-content { position: relative; z-index: 4; color: #fff; text-align: center; top: 50%; transform: translateY(-50%); }

/* --- BLOG SECTION (3 COLUMNS) --- */
#blogs { padding: 60px 0; background-color: #f8f9fa; }
.blog-grid { 
    display: grid; 
    grid-template-columns: repeat(3, 1fr); 
    gap: 30px; 
    max-width: 1200px; 
    margin: 0 auto; 
}
.blog-card { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: flex; flex-direction: column; }
.blog-card img { width: 100%; height: 200px; object-fit: cover; }
.blog-content { padding: 20px; flex-grow: 1; }
.blog-content h3 { color: #0056b3; margin-bottom: 15px; font-size: 1.2rem; }
.btn-read-more { background: #fbb03b; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; float: right; margin-top: 10px; }

/* --- HOME GALLERY SECTION --- */
.home-gallery { padding: 60px 0; background: #fff; }
.gallery-mini-grid { 
    display: grid; 
    grid-template-columns: repeat(4, 1fr); 
    gap: 15px; 
    max-width: 1200px; 
    margin: 0 auto; 
}
.gallery-item { height: 250px; border-radius: 10px; overflow: hidden; position: relative; border: 1px solid #eee; }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: 0.4s; }
.gallery-item:hover img { transform: scale(1.1); }
.btn-view-all { display: block; width: fit-content; margin: 30px auto 0; padding: 10px 25px; background: #2d5a27; color: #fff; text-decoration: none; border-radius: 50px; font-weight: 600; }

@media (max-width: 992px) { 
    .blog-grid { grid-template-columns: repeat(2, 1fr); } 
    .gallery-mini-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) { 
    .blog-grid { grid-template-columns: 1fr; } 
    .gallery-mini-grid { grid-template-columns: 1fr; }
}
</style>

<section class="hero">
    <div class="hero-slider">
        <?php foreach($hero_slides as $index => $image): ?>
            <div class="hero-slide <?php echo ($index === 0) ? 'active' : ''; ?>">
                <img src="<?php echo $image; ?>" alt="Subuco Hero">
            </div>
        <?php endforeach; ?>
    </div>

    <div class="overlay"></div>

    <div class="container hero-content">
        <h1>Where Peace Meets Purpose</h1>
        <p>A Christ-centered retreat and hospitality center in Kigali City.</p>
        <p class="verse">“Be still, and know that I am God.” Psalm 46:10</p>

        <div class="hero-highlights">
            <div class="highlight-grid">
                <div class="highlight-item">✔ Conference & Meeting Halls</div>
                <div class="highlight-item">✔ Wedding & Garden Venues</div>
                <div class="highlight-item">✔ Accommodation & Dining</div>
                <div class="highlight-item">✔ Retreat & Prayer Spaces</div>
            </div>
        </div>

        <div class="hero-buttons">
            <a href="#booking" class="btn btn-primary">Book Your Stay</a>
            <a href="#services" class="btn btn-outline">Explore Services</a>
        </div>
    </div>
</section>

<section class="section" id="services">
    <div class="container">
        <div class="section-title"><h2>What We Do</h2></div>
        <div class="grid">
            <div class="card"><h3>Conferences</h3><p>Professional meeting spaces.</p></div>
            <div class="card"><h3>Weddings</h3><p>Peaceful garden ceremonies.</p></div>
            <div class="card"><h3>Retreats</h3><p>Spiritual renewal spaces.</p></div>
            <div class="card"><h3>Dining</h3><p>Fresh local meals.</p></div>
        </div>
    </div>
</section>

<section class="section light-section" id="booking">
    <div class="container">
        <div class="section-title">
            <h2>Book Your Stay / Event</h2>
            <p>Reserve rooms or venues instantly.</p>
        </div>
        <div class="contact-wrapper">
            <div style="width: 100%;">
                <?php if (isset($_GET['booking']) && $_GET['booking'] == 'success'): ?>
                    <div id="success-alert" style="background: #dcfce7; border: 1px solid #16a34a; color: #166534; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                        <h4 style="margin: 0; font-weight: bold;">✅ Request Sent Successfully!</h4>
                        <p style="margin: 5px 0 0;">Thank you for reaching out. We have received your booking and <strong>we are about to reach out to you soon.</strong></p>
                    </div>
                <?php endif; ?>

                <form action="book.php" method="POST">
                    <input type="text" name="applicant_name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email Address" required>
                    <input type="text" name="phone" placeholder="Phone Number" required>
                    <select name="event_type" required>
                        <option value="">Select Service</option>
                        <option value="Room Booking">Room Booking</option>
                        <option value="Conference">Conference</option>
                        <option value="Wedding">Wedding</option>
                        <option value="Retreat">Retreat</option>
                    </select>
                    <input type="date" name="preferred_date" required>
                    <textarea name="details" placeholder="Additional Details"></textarea>
                    <button type="submit" class="btn btn-primary">Send Booking</button>
                </form>
            </div>
            
            <div>
                <h3>Contact us</h3>
                <p>+250 788 000 000</p>
                <p>info@subuco.rw</p>
                <p>Kigali, Rwanda</p>
            </div>
        </div>
    </div>
</section>

<section class="section" id="announcements">
    <div class="container">
        <div class="section-title"><h2>Announcements</h2></div>
        <div class="announcement-grid">
            <?php if(mysqli_num_rows($announcements) > 0): ?>
                <?php while($a = mysqli_fetch_assoc($announcements)): ?>
                    <div class="announcement-card">
                        <span class="badge <?php echo $a['type']; ?>"><?php echo $a['type']; ?></span>
                        <h3><?php echo $a['title']; ?></h3>
                        <p><?php echo substr(strip_tags($a['content']), 0, 120); ?>...</p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No active announcements.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section id="blogs">
    <div class="container">
        <div class="section-title" style="text-align: center; margin-bottom: 40px;">
            <h2>Latest News</h2>
        </div>
        <div class="blog-grid">
            <?php if(mysqli_num_rows($blogs) > 0): ?>
                <?php while($b = mysqli_fetch_assoc($blogs)): ?>
                    <div class="blog-card">
                        <img src="assets/uploads/blogs/<?php echo $b['image_path']; ?>" alt="News">
                        <div class="blog-content">
                            <h3><?php echo $b['title']; ?></h3>
                            <p><?php echo substr(strip_tags($b['body']), 0, 100); ?>...</p>
                            <a href="blogview.php?slug=<?php echo $b['slug']; ?>" class="btn-read-more">Read More</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center;">No current news.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="home-gallery">
    <div class="container">
        <div class="section-title" style="text-align: center; margin-bottom: 40px;">
            <h2>Experience Gallery</h2>
            <p>Capturing the serene moments of Subuco Retreat</p>
        </div>
        <div class="gallery-mini-grid">
            <?php if(mysqli_num_rows($gallery_images) > 0): ?>
                <?php while($g = mysqli_fetch_assoc($gallery_images)): ?>
                    <div class="gallery-item">
                        <img src="assets/uploads/gallery/<?php echo $g['image_name']; ?>" alt="<?php echo htmlspecialchars($g['caption']); ?>">
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="grid-column: 1/-1; text-align: center;">Gallery images are being prepared.</p>
            <?php endif; ?>
        </div>
        <a href="gallery.php" class="btn-view-all">View Full Gallery</a>
    </div>
</section>

<section class="section dark-section" id="contact">
    <div class="container">
        <div class="section-title"><h2>Contact Us</h2></div>
        <div class="contact-wrapper">
            <div style="width: 100%;">
                <?php if (isset($_GET['contact']) && $_GET['contact'] == 'success'): ?>
                    <div id="contact-success-alert" style="background: #dcfce7; border: 1px solid #16a34a; color: #166534; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center;">
                        <h4 style="margin: 0; font-weight: bold;">✅ Message Sent Successfully!</h4>
                        <p style="margin: 5px 0 0;">Thank you for your interest. <strong>We are about to reach out to you soon.</strong></p>
                    </div>
                <?php endif; ?>

                <form action="contact_process.php" method="POST">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="text" name="subject" placeholder="Subject">
                    <textarea name="message" placeholder="Message" required></textarea>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// HERO SLIDER - 8 SECOND INTERVAL
let slides = document.querySelectorAll('.hero-slide');
let current = 0;

if(slides.length > 1) {
    setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, 8000); 
}

// Auto-scroll to success messages if present
window.onload = function() {
    const bookingAlert = document.getElementById('success-alert');
    const contactAlert = document.getElementById('contact-success-alert');
    
    if (bookingAlert) {
        bookingAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else if (contactAlert) {
        contactAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
};
</script>

<?php include 'includes/footer.php'; ?>