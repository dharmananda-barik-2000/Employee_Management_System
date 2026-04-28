<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dharmananda Barik | PHP Developer | Codeignater</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
body{
    font-family:'Poppins',sans-serif;
    background:#0f172a;
    color:#fff;
}

.navbar{
    background:linear-gradient(90deg,#6366f1,#9333ea);
}

.hero{
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#1e293b,#020617);
}

.hero-container{
    display:flex;
    align-items:center;
    gap:50px;
    flex-wrap:wrap;
    justify-content:center;
}

.profile-img{
    width:220px;
    height:220px;
    border-radius:50%;
    object-fit:cover;
    border:5px solid #6366f1;
    box-shadow:0 0 30px rgba(99,102,241,0.6);
}

.hero-text h1{
    font-size:3rem;
    font-weight:700;
}

.hero-text p{
    opacity:0.8;
}

.btn-custom{
    background:linear-gradient(90deg,#6366f1,#9333ea);
    border:none;
    padding:10px 25px;
    border-radius:30px;
    color:#fff;
}

.section{padding:80px 0}

.card{
    background:rgba(255,255,255,0.05);
    border:none;
    border-radius:15px;
    backdrop-filter:blur(10px);
    color:#fff;
}

.card:hover{transform:translateY(-10px);transition:.3s}

.section-light{background:#f8f9fa;color:#000}

.timeline{border-left:3px solid #6366f1;padding-left:20px}
.timeline-item{margin-bottom:30px}

.skill-bar{background:#1e293b;border-radius:10px}
.skill-fill{height:10px;background:linear-gradient(90deg,#6366f1,#9333ea)}

.glass-footer{
    position: relative;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(15px);
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 50px 0;
    margin-top: 80px;
    overflow: hidden;
}

/* Gradient glow animation */
.glass-footer::before{
    content:'';
    position:absolute;
    width:300%;
    height:300%;
    top:-100%;
    left:-100%;
    background: radial-gradient(circle, #6366f1, #9333ea, transparent);
    animation: rotateGlow 10s linear infinite;
    opacity:0.15;
}

@keyframes rotateGlow{
    0%{ transform: rotate(0deg); }
    100%{ transform: rotate(360deg); }
}

/* Content on top of glow */
.glass-footer .container{
    position: relative;
    z-index: 2;
}

/* Title */
.footer-title{
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Social icons */
.social-icons a{
    display: inline-block;
    margin: 0 12px;
    font-size: 22px;
    color: #fff;
    transition: all 0.4s ease;
}

/* Hover animation */
.social-icons a:hover{
    transform: translateY(-8px) scale(1.2);
    color: #9333ea;
    text-shadow: 0 0 15px #9333ea;
}

/* Bottom text */
.footer-text{
    opacity: 0.7;
    font-size: 14px;
}

/* Education Glass Card */
.edu-card{
    background: linear-gradient(135deg, rgba(99,102,241,0.25), rgba(147,51,234,0.25));
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    color: #fff;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

/* Glow animation */
.edu-card::before{
    content:'';
    position:absolute;
    width:200%;
    height:200%;
    top:-50%;
    left:-50%;
    background: radial-gradient(circle, #6366f1, transparent, #9333ea);
    opacity:0.15;
    transition: 0.6s;
}

/* Hover effect */
.edu-card:hover{
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(147,51,234,0.35);
}

.edu-card:hover::before{
    transform: rotate(180deg);
}

/* Institute text */
.edu-institute{
    opacity: 0.85;
    margin-top: 10px;
    color: #333;
}

/* Year badge */
.edu-year{
    background: linear-gradient(90deg,#6366f1,#9333ea);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    color: #fff;
}

.degree{
	color: #6366f1;
}

.project-card{
    background: linear-gradient(135deg, rgba(56,189,248,0.25), rgba(14,165,233,0.25));
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    border-radius: 16px;
    color: #fff;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

/* Glow effect */
.project-card::before{
    content:'';
    position:absolute;
    width:200%;
    height:200%;
    top:-50%;
    left:-50%;
    background: radial-gradient(circle, #38bdf8, transparent, #0ea5e9);
    opacity:0.15;
    transition: 0.6s;
}

/* Hover */
.project-card:hover{
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(14,165,233,0.35);
}

.project-card:hover::before{
    transform: rotate(180deg);
}

/* Title */
.project-title{
    font-weight: 600;
    margin-bottom: 10px;
}

/* Description */
.project-desc{
    opacity: 0.85;
    font-size: 14px;
}

/* Button */
.project-btn{
    display: inline-block;
    margin-top: 10px;
    color: #38bdf8;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}

.project-btn:hover{
    color: #0ea5e9;
    text-decoration: underline;
}

</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="#">Dharmananda</a>
</div>
</nav>

<!-- HERO WITH PHOTO -->
<section class="hero">
<div class="hero-container" data-aos="fade-up">

<img src="<?php echo base_url('assets/images/dharma.jpeg'); ?>" class="profile-img" alt="Profile">

<div class="hero-text">
<h1>Dharmananda Barik</h1>
<p>PHP Developer | CodeIgniter | ERP Systems | REST APIs</p>
<a href="#projects" class="btn btn-custom mt-3">View Projects</a>
<a href="<?= base_url('assets/resume/Dharmananda_Barik_Resume.pdf'); ?>" 
   class="btn btn-outline-light mt-2" download>
   Download Resume
</a>
</div>

</div>
</section>

<!-- SKILLS -->
<section class="section text-center">
<div class="container">
<h2>Skills</h2>

<p>PHP</p>
<div class="skill-bar"><div class="skill-fill" style="width:90%"></div></div>

<p class="mt-3">CodeIgniter</p>
<div class="skill-bar"><div class="skill-fill" style="width:85%"></div></div>

<p class="mt-3">MySQL</p>
<div class="skill-bar"><div class="skill-fill" style="width:88%"></div></div>

<p class="mt-3">jQuery & AJAX</p>
<div class="skill-bar"><div class="skill-fill" style="width:80%"></div></div>

</div>
</section>

<!-- EXPERIENCE -->
<section class="section">
<div class="container">
<h2 class="text-center">Experience</h2>
<div class="timeline mt-4">

<div class="timeline-item">
<h5>Associate Software Engineer</h5>
<span>DBI | 2022 - 2024</span>
<p>Built ERP modules, handled 10,000+ API requests/day, optimized queries by 60%.</p>
</div>

</div>
</div>
</section>

<!-- EDUCATION -->
<section class="section section-light">
<div class="container">
<h2 class="text-center mb-5">Education</h2>
<div class="row">

<?php foreach($education as $e){ ?>
<div class="col-md-6 mb-4">
    <div class="edu-card p-4">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0 degree"><?php echo $e->degree; ?></h5>
            <span class="edu-year"><?php echo $e->year; ?></span>
        </div>

        <p class="edu-institute"><?php echo $e->institute; ?></p>

    </div>
</div>
<?php } ?>

</div>
</div>
</section>

<section id="projects" class="section">
<div class="container">
<h2 class="text-center mb-5">Projects</h2>
<div class="row">

<?php foreach($projects as $p){ ?>
<div class="col-md-4 mb-4">
    <div class="project-card p-4">

        <h5 class="project-title"><?php echo $p->title; ?></h5>
        <p class="project-desc"><?php echo $p->description; ?></p>

        <!-- <a href="#" class="project-btn">View Project →</a> -->

    </div>
</div>
<?php } ?>

</div>
</div>
</section>

<!-- CONTACT -->
<section class="section text-center">
<div class="container">
<h2>Contact</h2>
<form id="contactForm" class="mt-4" style="max-width:500px;margin:auto">
<input type="text" name="name" class="form-control mb-3" placeholder="Your Name">
<input type="email" name="email" class="form-control mb-3" placeholder="Your Email">
<textarea name="message" class="form-control mb-3"></textarea>
<button class="btn btn-custom w-100">Send</button>
</form>
</div>
</section>

<footer class="glass-footer text-center">
    <div class="container">
        
        <h5 class="footer-title">Let's Connect</h5>

        <div class="social-icons">
            <a href="https://instagram.com/yourusername" target="_blank">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.facebook.com/dharmananda.barik.965" target="_blank">
                <i class="fab fa-facebook"></i>
            </a>
            <a href="https://www.linkedin.com/in/dharmananda-barik-b2676423b/" target="_blank">
                <i class="fab fa-linkedin"></i>
            </a>
            <a href="dharmanandabarik.barik@gmail.com">
                <i class="fas fa-envelope"></i>
            </a>
        </div>

        <p class="footer-text mt-3">
            © <?php echo date('Y'); ?> Dharmananda Barik • Crafted with 💻
        </p>

    </div>
</footer>

<script>
AOS.init();
$('#contactForm').submit(function(e){
 e.preventDefault();
 alert('Message Sent');
});
</script>

</body>
</html>

