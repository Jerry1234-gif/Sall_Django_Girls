<?php
session_start();
require_once __DIR__ . '/includes/config.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<main>
  <section class="hero shell">
    <div class="hero-copy">
      <div class="eyebrow"><span class="eyebrow-dot"></span> LEARN · CONNECT · GROW</div>
      <h1>Your way to become a <span>future leader</span> in technology.</h1>
      <p class="hero-text">Discover practical skills, build confidence, and connect with a community of girls shaping the future through technology.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="register.php">Get Started <span aria-hidden="true">→</span></a>
        <a class="btn btn-outline" href="index.php#programs">Explore Programs</a>
      </div>
      <p class="accepted-label">A welcoming place to learn, practise, and grow.</p>
      <div class="mini-proof"><span class="proof-mark">✦</span><span><strong>Learn at your pace</strong><small>Beginner-friendly learning and community support</small></span></div>
    </div>
    <div class="hero-visual" aria-label="Student learning technology">
      <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div><div class="orbit orbit-three"></div>
      <div class="hero-pink-disc"></div>
      <div class="hero-image-frame"><img src="assets/sall-home-reference.png" alt="Reference image selected for Sall's Django Girls homepage"></div>
      <div class="orbit-person person-one">DG</div><div class="orbit-person person-two">♡</div><div class="orbit-person person-three">✦</div>
      <div class="floating-card roadmap"><span class="float-icon pink-icon">↗</span><span><strong>Build your skills</strong><small>One step at a time</small></span></div>
      <div class="floating-card community"><span class="float-icon blue-icon">♡</span><span><strong>Find your people</strong><small>Learn better together</small></span></div>
    </div>
  </section>

  <section class="partner-strip shell">
    <span>YOUR JOURNEY STARTS HERE</span><strong>Curiosity</strong><b>✦</b><strong>Creativity</strong><b>✦</b><strong>Confidence</strong><b>✦</b><strong>Community</strong>
  </section>

  <section class="programs shell" id="programs">
    <div class="section-heading"><span class="eyebrow">WHAT YOU CAN EXPLORE</span><h2>Skills for your <span>next chapter.</span></h2><p>Start small, practise often, and discover what you are capable of creating.</p></div>
    <div class="program-grid">
      <article class="program-card"><div class="program-icon coral">⌘</div><h3>Digital Foundations</h3><p>Explore digital tools, online safety, and the building blocks of technology.</p><a href="register.php">Explore learning <span>→</span></a></article>
      <article class="program-card"><div class="program-icon lavender">✧</div><h3>Creative Coding</h3><p>Turn ideas into simple websites and projects while learning through practice.</p><a href="register.php">Start creating <span>→</span></a></article>
      <article class="program-card"><div class="program-icon sky">♡</div><h3>Community & Growth</h3><p>Share ideas, celebrate progress, and grow alongside other curious learners.</p><a href="register.php">Find your community <span>→</span></a></article>
    </div>
  </section>

  <section class="about shell" id="about">
    <div class="about-visual"><div class="about-circle"><span>DG</span></div><span class="decor decor-one">✦</span><span class="decor decor-two">♡</span><div class="about-note">Your ideas<br>belong here.</div></div>
    <div class="about-copy"><span class="eyebrow">ABOUT DJANGO GIRLS</span><h2>Technology is for <span>every girl.</span></h2><p>Django Girls is presented here as a welcoming student website concept that encourages girls to explore technology, learn practical skills, and create with confidence. This project includes account registration, secure login, and a personal dashboard.</p><ul><li>Beginner-friendly approach</li><li>Learning through practice</li><li>A community-minded experience</li></ul><a class="btn btn-primary" href="register.php">Start your journey <span>→</span></a></div>
  </section>

  <section class="community-band shell" id="community"><div><span class="eyebrow">YOUR NEXT STEP</span><h2>Bring your curiosity.<br><span>See where it takes you.</span></h2><p>Create an account to explore your personal Django Girls dashboard.</p></div><a class="btn btn-white" href="register.php">Join Django Girls <span>→</span></a></section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
