<?php
/* ======================
   SIMPLE CONTACT FORM
   ====================== */
$name = $email = $msg = "";
$sent = false;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["contact"])) {
    $name  = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $msg   = trim($_POST["message"]);

    $to      = "muhiddin@example.com";          // ← CHANGE TO YOUR EMAIL
    $subject = "Portfolio message from $name";
    $headers = "From: $email\r\nContent-Type: text/plain; charset=UTF-8";
    if (mail($to, $subject, $msg, $headers)) {
        $sent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Muhiddin | Full-Stack Developer</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- AOS (Animate On Scroll) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* ========== CSS VARIABLES ========== */
:root{
    --primary:#00c9ff;
    --secondary:#92fe9d;
    --bg:#0f0f0f;
    --text:#f1f1f1;
    --card:#1e1e1e;
    --radius:12px;
    --transition:.4s ease;
}
body.light{
    --bg:#ffffff;
    --text:#111111;
    --card:#f5f5f5;
}
/* ========== GLOBAL ========== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}
body{
    font-family:'Poppins',sans-serif;
    background:var(--bg);
    color:var(--text);
    scroll-behavior:smooth;
    transition:background .3s;
}
section{
    padding:80px 0;
}
.container{
    width:90%;
    max-width:1100px;
    margin:auto;
}
h1,h2,h3{ font-weight:700; line-height:1.2; }
a{ text-decoration:none; color:inherit; }
.btn{
    display:inline-block;
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    color:#000;
    padding:12px 28px;
    border-radius:30px;
    font-weight:600;
    transition:var(--transition);
}
.btn:hover{ transform:translateY(-3px); box-shadow:0 8px 20px rgba(0,201,255,.4); }
/* ========== HEADER ========== */
header{
    position:fixed;
    top:0;
    left:0;
    right:0;
    z-index:1000;
    background:rgba(15,15,15,.8);
    backdrop-filter:blur(10px);
    border-bottom:1px solid rgba(255,255,255,.1);
}
nav{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:18px 0;
}
.logo{ font-size:1.6rem; font-weight:700; }
.nav-links{
    list-style:none;
    display:flex;
    gap:28px;
}
.nav-links a{
    position:relative;
    font-weight:500;
}
.nav-links a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:-4px;
    width:0;
    height:2px;
    background:var(--primary);
    transition:width .3s;
}
.nav-links a:hover::after{ width:100%; }
.theme-toggle{
    background:none;
    border:none;
    color:var(--text);
    font-size:1.3rem;
    cursor:pointer;
}
/* ========== HERO ========== */
.hero{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    background:linear-gradient(135deg,var(--bg) 60%,#001220);
}
.hero h1{
    font-size:3rem;
    margin-bottom:12px;
}
.hero h1 span{
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}
.hero p{
    font-size:1.2rem;
    margin-bottom:30px;
}
/* ========== PROJECTS ========== */
.projects-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}
.project-card{
    background:var(--card);
    border-radius:var(--radius);
    overflow:hidden;
    transition:var(--transition);
    position:relative;
}
.project-card img{
    width:100%;
    height:180px;
    object-fit:cover;
}
.project-info{
    padding:22px;
}
.project-info h3{ margin-bottom:10px; }
.project-info p{ margin-bottom:18px; opacity:.85; }
.project-card:hover{ transform:translateY(-8px); box-shadow:0 12px 30px rgba(0,201,255,.25); }
/* ========== CONTACT ========== */
.contact-wrapper{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
}
.contact-form{
    background:var(--card);
    padding:30px;
    border-radius:var(--radius);
}
.contact-form input,
.contact-form textarea{
    width:100%;
    padding:14px;
    margin-bottom:18px;
    border:none;
    border-radius:6px;
    background:#222;
    color:var(--text);
    font-family:'Poppins',sans-serif;
}
body.light .contact-form input,
body.light .contact-form textarea{ background:#e4e4e4; color:#111; }
.contact-form textarea{ resize:vertical; min-height:140px; }
.status{
    margin-top:12px;
    font-weight:600;
}
.status.success{ color:var(--secondary); }
.status.error{ color:#ff4d4d; }
/* ========== FOOTER ========== */
footer{
    text-align:center;
    padding:30px 0;
    border-top:1px solid rgba(255,255,255,.1);
}
.socials a{
    margin:0 10px;
    font-size:1.4rem;
    transition:var(--transition);
}
.socials a:hover{ color:var(--primary); }
/* ========== RESPONSIVE ========== */
@media(max-width:768px){
    .nav-links{ display:none; }
    .hero h1{ font-size:2.2rem; }
    .contact-wrapper{ grid-template-columns:1fr; }
}
</style>
</head>
<body>

<!-- =======================
     HEADER
========================-->
<header>
  <nav class="container">
    <div class="logo">Muhiddin</div>
    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <button class="theme-toggle" id="themeToggle"><i class="fas fa-moon"></i></button>
  </nav>
</header>

<!-- =======================
     HERO
========================-->
<section id="home" class="hero">
  <div class="container">
    <h1 data-aos="fade-up">Hi, I'm <span>Muhiddin</span></h1>
    <p data-aos="fade-up" data-aos-delay="200">Full-Stack Developer from Xonqa, Xorazm.</p>
    <a href="#projects" class="btn" data-aos="fade-up" data-aos-delay="400">See My Work</a>
  </div>
</section>

<!-- =======================
     PROJECTS
========================-->
<section id="projects">
  <div class="container">
    <h2 data-aos="fade-right">Projects</h2><br>
    <div class="projects-grid">
      <!-- Project 1 -->
      <div class="project-card" data-aos="zoom-in">
        <img src="https://source.unsplash.com/600x400?technology" alt="Project 1">
        <div class="project-info">
          <h3>E-Commerce Platform</h3>
          <p>Built with Laravel + Vue.js — fully responsive, payment gateway integrated.</p>
          <a href="#" class="btn">Live Demo</a>
        </div>
      </div>
      <!-- Project 2 -->
      <div class="project-card" data-aos="zoom-in" data-aos-delay="100">
        <img src="https://source.unsplash.com/600x400?dashboard" alt="Project 2">
        <div class="project-info">
          <h3>Analytics Dashboard</h3>
          <p>Real-time data visualization using React, D3.js and REST APIs.</p>
          <a href="#" class="btn">Live Demo</a>
        </div>
      </div>
      <!-- Project 3 -->
      <div class="project-card" data-aos="zoom-in" data-aos-delay="200">
        <img src="https://source.unsplash.com/600x400?mobile" alt="Project 3">
        <div class="project-info">
          <h3>Task Manager App</h3>
          <p>Flutter + Firebase — offline-first, push notifications, cloud sync.</p>
          <a href="#" class="btn">Live Demo</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =======================
     CONTACT
========================-->
<section id="contact">
  <div class="container">
    <h2 data-aos="fade-right">Get In Touch</h2><br>
    <div class="contact-wrapper">
      <div data-aos="fade-up">
        <p>Feel free to reach out for collaborations or just a friendly hello.</p><br>
        <p><i class="fas fa-map-marker-alt"></i> Xonqa, Xorazm, Uzbekistan</p>
        <p><i class="fas fa-phone"></i> +998 97 777 77 77</p>
        <div class="socials">
          <a href="https://t.me/muhiddin" target="_blank"><i class="fab fa-telegram"></i></a>
          <a href="https://github.com/muhiddin" target="_blank"><i class="fab fa-github"></i></a>
          <a href="https://linkedin.com/in/muhiddin" target="_blank"><i class="fab fa-linkedin"></i></a>
        </div>
      </div>
      <form class="contact-form" method="post" data-aos="fade-up" data-aos-delay="200">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Message" required></textarea>
        <button type="submit" name="contact" class="btn">Send Message</button>
        <?php if($sent): ?>
          <div class="status success">Message sent successfully!</div>
        <?php elseif($_SERVER["REQUEST_METHOD"]=="POST"): ?>
          <div class="status error">Failed to send. Try again.</div>
        <?php endif; ?>
      </form>
    </div>
  </div>
</section>

<!-- =======================
     FOOTER
========================-->
<footer>
  <div class="container">
    <p>&copy; <?= date("Y") ?> Muhiddin. Crafted with ❤️ in Xonqa.</p>
  </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once:true, duration:700 });

  // Dark / Light toggle
  const toggle = document.getElementById('themeToggle');
  const body = document.body;
  const icon = toggle.querySelector('i');

  // Load saved theme
  if(localStorage.theme==='light') enableLight();

  toggle.addEventListener('click',()=>{
     if(body.classList.contains('light')){
        localStorage.theme='dark';
        enableDark();
     }else{
        localStorage.theme='light';
        enableLight();
     }
  });
  function enableLight(){
     body.classList.add('light');
     icon.classList.remove('fa-moon');
     icon.classList.add('fa-sun');
  }
  function enableDark(){
     body.classList.remove('light');
     icon.classList.remove('fa-sun');
     icon.classList.add('fa-moon');
  }
</script>
</body>
</html>

