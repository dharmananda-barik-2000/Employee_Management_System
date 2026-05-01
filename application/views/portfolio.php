<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dharmananda Barik | PHP Developer</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
<div class="container">
<a class="navbar-brand fw-bold" href="#">Dharmananda</a>
</div>
</nav>

<div id="loader">
    <div class="glass-box">
        <div class="spinner"></div>
        <p class="loading-text">Sending...</p>
    </div>
</div>

<!-- HERO WITH PHOTO -->
<section class="hero">
<div class="hero-container" data-aos="fade-up">

<img src="<?php echo base_url('assets/images/dharma.jpeg'); ?>" class="profile-img" alt="Profile">

<div class="hero-text">
<h1>Dharmananda Barik</h1>
<p>PHP Developer | CodeIgniter | ERP Systems | REST APIs</p>
<a href="#projects" class="btn btn-custom mt-3">View Projects</a>
<a href="<?= base_url('assets/resume/Dharmananda_Barik_Resume.pdf'); ?>" 
   class="btn btn-outline-light mt-2 btn btn-custom mt-3" download>
   Download Resume
</a>
<a href="https://github.com/dharmananda-barik-2000" class="btn btn-custom mt-3">GitHub</a>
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

<section class="section">
  <div class="container">
    <h2>🚀 Featured Project</h2>

    <div class="card p-4">
      <h4>Employee Management System</h4>

      <p>
        Built a complete admin dashboard using CodeIgniter with authentication,
        employee management, and AJAX-based interactions.
      </p>

      <ul>
        <li>✔ MVC Architecture (CodeIgniter)</li>
        <li>✔ Secure Login System</li>
        <li>✔ Dynamic Dashboard</li>
        <li>✔ AJAX CRUD Operations</li>
      </ul>

      <a href="http://your-live-link.com" class="btn btn-success">View Live Project</a>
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
<input type="text" id="name" name="name" class="form-control mb-3" placeholder="Your Name">
<span id="name_error" style="color:red"></span>
<input type="email" id="email" name="email" class="form-control mb-3" placeholder="Your Email">
<span id="email_error" style="color:red"></span>
<textarea name="message" id="message" class="form-control mb-3" placeholder="Write a Message"></textarea>
<span id="message_error" style="color:red"></span>
<button class="btn btn-custom w-100">Send</button>
</form>
</div>
</section>

<footer class="glass-footer text-center">
    <div class="container">
        
        <h5 class="footer-title">Let's Connect</h5>

        <div class="social-icons">
            <a href="https://www.naukri.com/mnjuser/profile" target="_blank">
                <i class="fas fa-briefcase"></i>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
AOS.init();

$('#contactForm').submit(function(e){
    e.preventDefault();

    var name = $('#name').val();
    var email = $('#email').val();
    var message = $('#message').val();

    // Clear previous errors
    $("#name_error").html('');
    $("#email_error").html('');
    $("#message_error").html('');

    if(name == '' || email == '' || message == ''){
        
        if(name == ''){
            $("#name_error").html('This field is required');
        }
        if(email == ''){
            $("#email_error").html('This field is required');
        }
        if(message == ''){
            $("#message_error").html('This field is required');
        }

        return false;

    } else {

        $.ajax({
            url: "<?php echo base_url('Portfolio/contact_submit'); ?>",  
            type: "POST",
            data: {
                name: name,
                email: email,
                message: message
            },

            beforeSend: function(){
                $('#loader').addClass('active');
                $('button[type="submit"]').prop('disabled', true);
            },

            success: function(response){
                $('#loader').removeClass('active');

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Message sent!',
                    showConfirmButton: false,
                    timer: 2000
                });

                $('#contactForm')[0].reset();
            },

            error: function(){
                $('#loader').removeClass('active');

                Swal.fire({
                    icon: 'error',
                    title: 'Failed!',
                    text: 'Something went wrong'
                });
            },

            complete: function(){
                $('button[type="submit"]').prop('disabled', false);
            }
        });

    }
});
</script>

</body>
</html>

