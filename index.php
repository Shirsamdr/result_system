<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'db_config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PEC Result Hub | Pokhara Engineering College</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --primary: #0f172a;      /* Deep Navy */
      --secondary: #334155;    /* Slate */
      --accent: #6366f1;       /* Indigo/Purple for modern look */
      --accent-gold: #F59E0B;  /* Amber Gold */
      --bg-light: #f8fafc;
      --glass-bg: rgba(255, 255, 255, 0.85);
      --glass-border: rgba(255, 255, 255, 0.6);
      --card-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      /* Animated Background */
      background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
	  background-size: 400% 400%;
	  animation: gradientBG 15s ease infinite;
      color: var(--primary);
      overflow-x: hidden;
      min-height: 100vh;
    }
    
    @keyframes gradientBG {
	  0% { background-position: 0% 50%; }
	  50% { background-position: 100% 50%; }
	  100% { background-position: 0% 50%; }
	}

    /* --- New Welcome Banner --- */
    .welcome-banner {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(99, 102, 241, 0.85)), url('images/college_pattern.png'); /* Add a subtle pattern if you have one */
        background-size: cover;
        border-radius: 30px;
        padding: 4rem 2rem;
        color: white;
        box-shadow: 0 20px 40px -15px rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        margin-bottom: 3rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
        animation: rotate 20s linear infinite;
    }
    @keyframes rotate { from { transform: rotate(0deg); } to { transform: rotate(360deg); }}

    .banner-content { position: relative; z-index: 2; }
    .banner-title { font-weight: 800; letter-spacing: -1px; text-shadow: 0 2px 10px rgba(0,0,0,0.2); }
    .banner-subtitle { font-size: 1.1rem; opacity: 0.9; max-width: 700px; margin: 0 auto; }


    /* --- Enhanced Glass Cards --- */
    .glass-card {
      background: var(--glass-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 2px solid var(--glass-border);
      border-radius: 24px;
      padding: 2rem;
      box-shadow: var(--card-shadow);
      transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1); /* Bouncy effect */
      height: 100%;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }

    .glass-card::after { /* Subtle glow on hover */
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 50% -20%, rgba(99, 102, 241, 0.2), transparent 70%);
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: -1;
    }

    .glass-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 20px 40px -10px rgba(99, 102, 241, 0.3);
      border-color: rgba(99, 102, 241, 0.5);
    }
    .glass-card:hover::after { opacity: 1; }

    /* --- Info Icons --- */
    .icon-box {
      width: 70px;
      height: 70px;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      margin-bottom: 1.5rem;
      transition: transform 0.4s ease;
      box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1);
    }
    
    /* Unique Gradients for Icons */
    .icon-blue { background: linear-gradient(135deg, #bae6fd 0%, #3b82f6 100%); color: white; }
    .icon-green { background: linear-gradient(135deg, #bbf7d0 0%, #22c55e 100%); color: white; }
    .icon-gold { background: linear-gradient(135deg, #fde68a 0%, #f59e0b 100%); color: white; }
    .icon-purple { background: linear-gradient(135deg, #e9d5ff 0%, #a855f7 100%); color: white; }

    .glass-card:hover .icon-box { transform: rotateY(15deg) rotateX(5deg) scale(1.1); }

    /* --- AI Feature Card --- */
    .ai-card {
      background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(240,245,255,0.9));
      border: 2px solid rgba(99, 102, 241, 0.3);
      animation: border-pulse 3s infinite;
    }
    @keyframes border-pulse {
        0% { border-color: rgba(99, 102, 241, 0.3); box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15); }
        50% { border-color: rgba(99, 102, 241, 0.8); box-shadow: 0 8px 32px 0 rgba(99, 102, 241, 0.4); }
        100% { border-color: rgba(99, 102, 241, 0.3); box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15); }
    }

    .ai-badge {
      background: linear-gradient(90deg, #6366f1, #ec4899);
      color: white;
      padding: 5px 15px;
      border-radius: 30px;
      font-size: 0.8rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 5px 15px -5px rgba(99, 102, 241, 0.5);
    }

    /* --- Hero Section Redesign --- */
    .hero {
      position: relative;
      height: 55vh;
      min-height: 400px;
      border-radius: 35px;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 3rem 0;
      background-size: cover;
      background-position: center;
      background-image: url('images/hero.webp');
      transition: background-image 0.5s ease-in-out;
      box-shadow: 0 30px 60px -20px rgba(0, 0, 0, 0.6);
      border: 3px solid rgba(255,255,255,0.2);
    }

    .hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(to right, rgba(15, 23, 42, 0.95), rgba(15, 23, 42, 0.6));
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      width: 100%;
      padding: 0 3rem;
    }

    .department-btn {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border: 2px solid rgba(255, 255, 255, 0.3);
      color: white;
      padding: 1.5rem;
      border-radius: 20px;
      font-weight: 700;
      text-align: center;
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
      display: block;
      text-decoration: none;
      overflow: hidden;
      position: relative;
    }
    
    .department-btn i { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }

    .department-btn:hover {
      background: white;
      color: var(--primary);
      transform: translateY(-5px) scale(1.05);
      border-color: white;
      box-shadow: 0 15px 30px -10px rgba(255, 255, 255, 0.5);
    }
    .department-btn:hover i { transform: scale(1.2) rotate(-10deg); color: var(--accent); }


    /* --- Dashboard Widgets --- */
    .widget-title {
      font-size: 1.2rem;
      font-weight: 800;
      color: var(--primary);
      margin-bottom: 1.5rem;
      display: flex;
      align-items: center;
      gap: 12px;
      padding-bottom: 12px;
      border-bottom: 2px dashed rgba(99, 102, 241, 0.2);
    }

    /* Notices List Animation */
    .notice-list .notice-item {
        opacity: 0;
        transform: translateX(-20px);
        animation: slideInLeft 0.5s ease forwards;
    }
    @keyframes slideInLeft { to { opacity: 1; transform: translateX(0); } }
    .notice-list .notice-item:nth-child(1) { animation-delay: 0.2s; }
    .notice-list .notice-item:nth-child(2) { animation-delay: 0.4s; }
    .notice-list .notice-item:nth-child(3) { animation-delay: 0.6s; }

    .notice-item {
      padding: 15px;
      border-radius: 16px;
      background: rgba(255,255,255,0.6);
      border: 1px solid rgba(255,255,255,0.8);
      margin-bottom: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      position: relative;
      padding-left: 24px;
      box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }

    .notice-item::before {
      content: '';
      position: absolute;
      left: 8px;
      top: 50%;
      transform: translateY(-50%);
      width: 8px;
      height: 8px;
      background: var(--accent-gold);
      border-radius: 50%;
      box-shadow: 0 0 10px var(--accent-gold);
    }

    .notice-item:hover { background: white; transform: translateX(8px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }

    /* Feedback Form */
    .modern-input {
      background: rgba(255,255,255,0.8);
      border: 2px solid #e2e8f0;
      border-radius: 16px;
      padding: 14px 18px;
      width: 100%;
      transition: all 0.3s;
      margin-bottom: 1rem;
      font-weight: 500;
    }

    .modern-input:focus {
      background: white;
      border-color: var(--accent);
      outline: none;
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
    }

    .btn-gradient {
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      color: white;
      border: none;
      padding: 16px;
      border-radius: 16px;
      width: 100%;
      font-weight: 700;
      letter-spacing: 1px;
      text-transform: uppercase;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }
    
    .btn-gradient::before {
        content: '';
        position: absolute;
        top: 0; left: -100%; width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.7s;
    }

    .btn-gradient:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 30px -10px rgba(99, 102, 241, 0.5);
    }
    .btn-gradient:hover::before { left: 100%; }

  </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="container py-4">
  
  <div class="welcome-banner" data-aos="zoom-out-down" data-aos-duration="1000">
      <div class="banner-content">
          <h1 class="display-4 banner-title mb-3">Welcome to PEC Result Hub</h1>
          <p class="banner-subtitle">Your central academic command center. Access real-time results, faculty announcements, and AI-powered performance insights in one secure location.</p>
      </div>
  </div>


  <div class="row g-4 mb-5">
    <div class="col-lg-3 col-md-6" data-aos="flip-up" data-aos-delay="100">
      <div class="glass-card text-center">
        <div class="icon-box icon-blue mx-auto"><i class="fas fa-university"></i></div>
        <h5 class="fw-bold">4 Departments</h5>
        <p class="small text-muted mb-0">Specialized Engineering Programs</p>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6" data-aos="flip-up" data-aos-delay="250">
      <div class="glass-card text-center">
        <div class="icon-box icon-green mx-auto"><i class="fas fa-database"></i></div>
        <h5 class="fw-bold">Digital Records</h5>
        <p class="small text-muted mb-0">Secure Semester-wise Data</p>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6" data-aos="flip-up" data-aos-delay="400">
      <div class="glass-card text-center">
        <div class="icon-box icon-gold mx-auto"><i class="fas fa-bolt"></i></div>
        <h5 class="fw-bold">Instant Notices</h5>
        <p class="small text-muted mb-0">Real-time Admin Updates</p>
      </div>
    </div>
    
    <div class="col-lg-3 col-md-6" data-aos="flip-up" data-aos-delay="550">
      <div class="glass-card text-center">
        <div class="icon-box icon-purple mx-auto"><i class="fas fa-layer-group"></i></div>
        <h5 class="fw-bold">Resources</h5>
        <p class="small text-muted mb-0">Curated Study Materials</p>
      </div>
    </div>

    <div class="col-12" data-aos="zoom-in-up" data-aos-delay="700">
      <div class="glass-card ai-card d-flex flex-column flex-md-row align-items-center justify-content-between p-4 px-md-5">
        <div class="d-flex align-items-center gap-4 mb-3 mb-md-0">
          <div style="font-size: 3.5rem; color: #6366f1; filter: drop-shadow(0 0 10px rgba(99,102,241,0.5));">
            <i class="fas fa-robot fa-bounce" style="--fa-animation-duration: 3s;"></i>
          </div>
          <div>
            <div class="mb-2"><span class="ai-badge"><i class="fas fa-star me-1"></i> New Feature</span></div>
            <h3 class="fw-bold mb-1">AI Academic Assistant</h3>
            <p class="text-muted mb-0 fs-5">Get smart performance analysis and grade predictions.</p>
          </div>
        </div>
        <button class="btn btn-dark rounded-pill px-5 py-3 fw-bold" style="box-shadow: 0 10px 20px -5px rgba(0,0,0,0.3);">Explore AI Tools <i class="fas fa-rocket ms-2"></i></button>
      </div>
    </div>
  </div>

  <div class="hero" id="hero" data-aos="fade-up" data-aos-duration="1200">
    <div class="hero-overlay"></div>
    <div class="hero-content text-white">
      <div class="row align-items-center">
          <div class="col-lg-5 mb-4 mb-lg-0 text-center text-lg-start">
              <h2 class="display-5 fw-bold mb-3" style="text-shadow: 0 2px 15px black;">Explore Your Faculty</h2>
              <p class="opacity-75 mb-0 fs-5">Hover over a department to preview, click to dive into specific results and academic structures.</p>
          </div>
          <div class="col-lg-7">
              <div class="row g-3">
                <div class="col-6">
                  <a href="department_results.php?dept=computer" class="department-btn" data-bg="images/diploma.jpeg">
                    <i class="fas fa-laptop-code d-block mb-3 fs-2"></i> Computer Eng.
                  </a>
                </div>
                <div class="col-6">
                  <a href="department_results.php?dept=civil" class="department-btn" data-bg="images/civil.jpg">
                    <i class="fas fa-hard-hat d-block mb-3 fs-2"></i> Civil Eng.
                  </a>
                </div>
                <div class="col-6">
                  <a href="department_results.php?dept=architecture" class="department-btn" data-bg="images/architecture.jpg">
                    <i class="fas fa-drafting-compass d-block mb-3 fs-2"></i> Architecture
                  </a>
                </div>
                <div class="col-6">
                  <a href="department_results.php?dept=it" class="department-btn" data-bg="images/computer1.jpg">
                    <i class="fas fa-network-wired d-block mb-3 fs-2"></i> Info. Tech.
                  </a>
                </div>
              </div>
          </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-2 pb-5">
    <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
      <div class="glass-card">
        <div class="widget-title">
          <i class="fas fa-bullhorn text-warning fa-shake"></i> Latest Announcements
        </div>
        <div class="notice-list">
          <?php
          $notices = $conn->query("SELECT n.*, t.full_name as teacher FROM notices n LEFT JOIN teachers t ON n.teacher_id=t.id ORDER BY created_at DESC LIMIT 3");
          if($notices->num_rows > 0):
            while($n = $notices->fetch_assoc()):
          ?>
            <div class="notice-item" onclick="location.href='notice_detail.php?id=<?= $n['id'] ?>'">
              <h6 class="fw-bold mb-1 text-dark"><?= $n['title'] ?></h6>
              <div class="d-flex justify-content-between text-muted" style="font-size: 0.85rem;">
                 <span><i class="far fa-user-circle me-1 text-primary"></i> <?= $n['teacher'] ?></span>
                 <span><i class="far fa-clock me-1 text-success"></i> <?= date('M j', strtotime($n['created_at'])) ?></span>
              </div>
            </div>
          <?php endwhile; else: echo "<p class='text-muted text-center py-3'>No notices found.</p>"; endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="college_updates.php" class="btn btn-outline-primary rounded-pill px-4 fw-bold">View Archive →</a>
        </div>
      </div>
    </div>

    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
      <div class="glass-card" style="background: linear-gradient(to bottom right, rgba(255,255,255,0.9), rgba(240,248,255,0.9));">
        <div class="widget-title">
          <i class="fas fa-calendar-day text-primary fa-flip" style="--fa-animation-duration: 3s;"></i> Academic Calendar
        </div>
        <div class="events-list">
          <?php
          $events = $conn->query("SELECT * FROM academic_events ORDER BY start_date ASC LIMIT 4");
          if($events->num_rows > 0):
            while($e = $events->fetch_assoc()):
              $month = date('M', strtotime($e['start_date']));
              $day = date('d', strtotime($e['start_date']));
          ?>
            <div class="d-flex align-items-center gap-3 mb-3 p-2 rounded-4" style="background: rgba(255,255,255,0.5); border: 1px solid rgba(255,255,255,0.8);">
              <div class="text-center rounded-4 p-2 text-white shadow-sm" style="background: var(--accent); min-width: 65px;">
                <div class="text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 1px;"><?= $month ?></div>
                <div class="fw-bolder" style="font-size: 1.5rem; line-height: 1;"><?= $day ?></div>
              </div>
              <div class="flex-grow-1">
                <span class="d-block fw-bold text-dark" style="font-size: 1.05rem;"><?= $e['title'] ?></span>
              </div>
            </div>
          <?php endwhile; else: echo "<p class='text-muted text-center py-3'>No upcoming events.</p>"; endif; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-3" data-aos="fade-left" data-aos-delay="600">
      <div class="glass-card" style="background: rgba(255, 255, 255, 0.95);">
        <div class="widget-title border-0 pb-0 mb-3">
          <i class="fas fa-comments text-success fa-bounce"></i> Quick Feedback
        </div>
        <p class="small text-muted mb-4">Found a bug or have a suggestion? Let us know!</p>
        <form action="submit_feedback.php" method="POST">
          <div class="mb-3 position-relative">
              <i class="fas fa-user position-absolute text-muted" style="top: 18px; left: 15px;"></i>
              <input type="text" name="student_name" class="modern-input ps-5" placeholder="Your Name" required>
          </div>
          <div class="mb-3 position-relative">
              <i class="fas fa-pen position-absolute text-muted" style="top: 18px; left: 15px;"></i>
              <textarea name="feedback" rows="3" class="modern-input ps-5" placeholder="Your Message..." required style="resize: none;"></textarea>
          </div>
          <button type="submit" class="btn-gradient">SEND MESSAGE <i class="fas fa-paper-plane ms-2"></i></button>
        </form>
      </div>
    </div>
  </div>

</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
  // Initialize Animate On Scroll with richer settings
  AOS.init({
    duration: 800,
    easing: 'cubic-bezier(0.25, 0.46, 0.45, 0.94)', // Smoother easing
    once: true,
    offset: 120,
    mirror: false
  });

  // Smooth Hero Background Transition
  const hero = document.getElementById('hero');
  const deptButtons = document.querySelectorAll('.department-btn');

  deptButtons.forEach(btn => {
    btn.addEventListener('mouseenter', () => {
      const img = btn.dataset.bg;
      if(img) {
        hero.style.backgroundImage = `url('${img}')`;
      }
    });
  });
</script>

</body>
</html>