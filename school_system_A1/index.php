<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>St Alphonsus Primary School</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
  <script defer src="/school_system_A1/assets/js/slideshow.js"></script>
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus Primary School</div>
        <div class="brand-sub">Kindness • Academic Excellence • Community</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="#about">About</a>
      <a class="pill" href="#admissions">Admissions</a>
      <a class="pill" href="#contact">Contact</a>
      <a class="pill" href="/school_system_A1/login.php">Login</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="hero">
    <div class="hero-grid">

      <!-- Slideshow -->
      <div class="slideshow" data-slideshow>
        <img class="slide active" src="/school_system_A1/assets/img/hero/slide1.jpg" alt="School slide 1">
        <img class="slide" src="/school_system_A1/assets/img/hero/slide2.jpg" alt="School slide 2">
        <img class="slide" src="/school_system_A1/assets/img/hero/slide3.jpg" alt="School slide 3">
        <img class="slide" src="/school_system_A1/assets/img/hero/slide4.jpg" alt="School slide 4">
        <img class="slide" src="/school_system_A1/assets/img/hero/slide5.jpg" alt="School slide 5">

        <div class="slide-overlay"></div>

        <div class="dots" aria-label="Slideshow dots">
          <div class="dot active"></div>
          <div class="dot"></div>
          <div class="dot"></div>
          <div class="dot"></div>
          <div class="dot"></div>
        </div>

        <button class="slide-arrow prev" type="button" data-prev aria-label="Previous slide">‹</button>
        <button class="slide-arrow next" type="button" data-next aria-label="Next slide">›</button>

        <div class="slide-caption">
          St Alphonsus Primary School
          <small>A safe environment for children to be comfortable at all times ✿</small>
        </div>
      </div>

      <!-- Right hero card -->
      <div class="card">
        <div class="h1">Welcome ✿</div>
        <p class="muted">
          A growing community, focused on allowing children to explore their imagination.
          Find out more about admissions below, contact the main office or login to the school portal.
        </p>

        <div class="btnrow">
          <a class="btn" href="/school_system_A1/login.php">School Portal</a>
        </div>

        
        <div style="margin-top:14px;">
          <div class="kbd">Click to change quote</div>
          <div class="quote" data-quote style="margin-top:10px;">
            “Be the reason someone smiles today.”
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- About / Admissions / Contact -->
  <div class="section" id="about">
    <div class="card">
      <h3>About Us <span class="kbd">Our Story</span></h3>
      <p class="muted">
        As a private institution we prioritise developing a helpful and loving community where everybody is appreciated.
      </p>
      <p class="muted">• Safeguarding support<br>• Mental Health speecialists<br>• Universal learning</p>
    </div>

    <div class="card" id="admissions">
      <h3>Admissions <span class="kbd">Apply</span></h3>
      <p class="muted">
        Interested in joining us at St Alphonsus? Book a tour, request an application pack, or contact our office for more guidance.
      </p>
      <div class="btnrow">
        <a class="btn" href="/school_system_A1/request_pack.php">Request a pack</a>
        <a class="btn btn-ghost" href="/school_system_A1/book_visit.php">Book a visit</a>
      </div>
    </div>

    <div class="card" id="contact">
      <h3>Contact <span class="kbd">Office</span></h3>
      <p class="muted">
        <strong>Phone:</strong> 0161 1234 567<br>
        <strong>Email:</strong> office@stalphonsus.primary.co.uk<br>
        <strong>Address:</strong> London, UK
      </p>
      <p class="muted">Open: Mon–Fri • 8:00am–4:00pm</p>
    </div>
  </div>

  
  <div class="decor">
    <div class="polaroid">
      <img src="/school_system_A1/assets/img/stickers/calculator.jpg" alt="Study tools">
      <div class="cap">Study tools ✿ <small>bring joy to simple things</small></div>
    </div>

    <div class="polaroid">
      <img src="/school_system_A1/assets/img/stickers/post-its.jpg" alt="Noticeboard">
      <div class="cap">Notice board ♡ <small>reminders, wins, little messages</small></div>
    </div>

    <div class="polaroid" style="grid-column: 1 / -1;">
      <img src="/school_system_A1/assets/img/stickers/notes.jpg" alt="Notes">
      <div class="cap">Notes corner ✿ <small>stay organised, be responsible</small></div>
    </div>
  </div>

  <div class="footer">
    <div>© <?php echo date('Y'); ?> St Alphonsus Primary School</div>
    <div>Portal access • Attendance • Behaviour • Trips • Library</div>
  </div>

</div>

</body>
</html>
