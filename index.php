<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Royal Impact — Une famille de Jeunes Christ-Authentiques qui impactent la jeunesse à travers le monde par la parole, la prière et l'action.">
  <meta name="theme-color" content="#0A0918">
  <title>Royal Impact</title>
  <link rel="icon" type="image/png" href="images/1blanc.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="css/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* ============================================================
       VARIABLES & RESET
    ============================================================ */
    :root {
      --gold:        #E3B871;
      --gold-light:  #F5D49A;
      --gold-dim:    rgba(227,184,113,0.15);
      --gold-border: rgba(227,184,113,0.25);
      --navy:        #09091A;
      --navy-2:      #10102A;
      --navy-3:      #191836;
      --purple:      #221B46;
      --text:        #EEECf8;
      --muted:       #6E6E9A;
      --glass:       rgba(255,255,255,0.04);
      --glass-b:     rgba(255,255,255,0.07);
      --disp:        'Syne', sans-serif;
      --body:        'Inter', sans-serif;
      --r-s:         12px;
      --r-m:         20px;
      --r-l:         28px;
      --r-xl:        40px;
    }

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }

    body {
      background: var(--navy);
      color: var(--text);
      font-family: var(--body);
      overflow-x: clip;
      line-height: 1.65;
    }

    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }
    ul { list-style: none; }

    /* ============================================================
       LAYOUT UTILS
    ============================================================ */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 28px;
    }

    .sp { padding: 120px 0; }
    .sp-sm { padding: 80px 0; }

    .gold { color: var(--gold); }

    .tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--gold-dim);
      border: 1px solid var(--gold-border);
      border-radius: 100px;
      padding: 7px 18px;
      font-size: 11px;
      font-weight: 600;
      color: var(--gold);
      letter-spacing: 0.12em;
      text-transform: uppercase;
      margin-bottom: 22px;
    }

    .sec-title {
      font-family: var(--disp);
      font-size: clamp(34px, 4.5vw, 54px);
      font-weight: 800;
      line-height: 1.08;
      letter-spacing: -1px;
      margin-bottom: 18px;
    }

    .sec-sub {
      font-size: 17px;
      color: var(--muted);
      line-height: 1.75;
      max-width: 560px;
    }

    /* ============================================================
       ANIMATIONS
    ============================================================ */
    .reveal        { opacity:0; transform:translateY(32px);  transition: opacity .7s ease, transform .7s ease; }
    .reveal-left   { opacity:0; transform:translateX(-40px); transition: opacity .7s ease, transform .7s ease; }
    .reveal-right  { opacity:0; transform:translateX(40px);  transition: opacity .7s ease, transform .7s ease; }
    .reveal.on, .reveal-left.on, .reveal-right.on { opacity:1; transform:none; }

    .d1 { transition-delay: .1s; }
    .d2 { transition-delay: .2s; }
    .d3 { transition-delay: .3s; }
    .d4 { transition-delay: .4s; }
    .d5 { transition-delay: .5s; }

    /* ============================================================
       PRELOADER
    ============================================================ */
    #pre {
      position: fixed;
      inset: 0;
      z-index: 9999;
      background: var(--navy);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: opacity .5s ease, visibility .5s ease;
    }
    #pre.gone { opacity: 0; visibility: hidden; }
    .pre-ring {
      width: 52px; height: 52px;
      border: 2px solid rgba(227,184,113,.2);
      border-top-color: var(--gold);
      border-radius: 50%;
      animation: spin .85s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ============================================================
       HERO
    ============================================================ */
    #hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      padding-top: 110px;
      padding-bottom: 80px;
    }

    .hero-bg {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse 90% 70% at 50% -5%, rgba(34,27,70,.9) 0%, transparent 55%),
        radial-gradient(ellipse 60% 50% at 85% 85%, rgba(227,184,113,.055) 0%, transparent 55%),
        radial-gradient(ellipse 50% 50% at 10% 70%, rgba(25,24,54,.6) 0%, transparent 50%);
    }

    /* Stars */
    #stars {
      position: absolute;
      inset: 0;
      pointer-events: none;
    }
    .star {
      position: absolute;
      width: 2px; height: 2px;
      border-radius: 50%;
      background: rgba(238,236,248,.35);
      animation: twinkle var(--d,3s) var(--dl,0s) ease-in-out infinite alternate;
    }
    @keyframes twinkle {
      from { opacity: .1; transform: scale(1); }
      to   { opacity: .9; transform: scale(1.6); }
    }

    .hero-inner {
      position: relative;
      z-index: 2;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 64px;
      align-items: center;
    }

    /* Pulse dot badge */
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: var(--gold-dim);
      border: 1px solid var(--gold-border);
      border-radius: 100px;
      padding: 8px 18px;
      font-size: 12px;
      font-weight: 600;
      color: var(--gold);
      letter-spacing: .08em;
      margin-bottom: 28px;
    }
    .hero-badge::before {
      content: '';
      width: 6px; height: 6px;
      background: var(--gold);
      border-radius: 50%;
      animation: pdot 2s ease-in-out infinite;
    }
    @keyframes pdot {
      0%,100% { opacity:1; transform:scale(1); }
      50%      { opacity:.4; transform:scale(1.6); }
    }

    .hero-h1 {
      font-family: var(--disp);
      font-size: clamp(40px, 5.5vw, 70px);
      font-weight: 800;
      line-height: 1.06;
      letter-spacing: -2px;
      margin-bottom: 22px;
    }
    .hero-h1 .hi {
      color: var(--gold);
      text-shadow: 0 0 40px rgba(227,184,113,.4);
    }

    .hero-sub {
      font-size: clamp(15px, 1.5vw, 18px);
      color: var(--muted);
      line-height: 1.75;
      margin-bottom: 44px;
      max-width: 480px;
    }

    .hero-actions {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
    }

    .btn-g {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--gold);
      color: var(--navy);
      font-family: var(--disp);
      font-weight: 700;
      font-size: 15px;
      padding: 14px 30px;
      border-radius: 100px;
      transition: all .3s;
    }
    .btn-g:hover {
      background: var(--gold-light);
      transform: translateY(-2px);
      box-shadow: 0 14px 36px rgba(227,184,113,.35);
    }
    .btn-o {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: transparent;
      color: var(--text);
      font-family: var(--disp);
      font-weight: 600;
      font-size: 15px;
      padding: 13px 28px;
      border-radius: 100px;
      border: 1px solid var(--glass-b);
      transition: all .3s;
    }
    .btn-o:hover {
      border-color: var(--gold-border);
      color: var(--gold);
    }

    /* Hero image */
    .hero-vis {
      position: relative;
    }
    .hero-frame {
      position: relative;
      border-radius: var(--r-l);
      overflow: hidden;
    }
    .hero-frame::after {
      content: '';
      position: absolute;
      inset: 0;
      border: 1px solid var(--gold-border);
      border-radius: var(--r-l);
      pointer-events: none;
      z-index: 2;
    }
    .hero-frame img {
      width: 100%;
      height: 520px;
      object-fit: cover;
      border-radius: var(--r-l);
      display: block;
    }
    /* Gradient overlay on hero image */
    .hero-frame::before {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(160deg, transparent 50%, rgba(9,9,26,.7) 100%);
      z-index: 1;
      border-radius: var(--r-l);
      pointer-events: none;
    }

    /* Floating card */
    .hero-card {
      position: absolute;
      bottom: 28px; left: 28px;
      background: rgba(9,9,26,.82);
      backdrop-filter: blur(20px);
      border: 1px solid var(--glass-b);
      border-radius: var(--r-m);
      padding: 18px 22px;
      z-index: 3;
    }
    .hero-card small {
      font-size: 12px;
      color: var(--muted);
      display: block;
      margin-bottom: 3px;
    }
    .hero-card strong {
      font-family: var(--disp);
      font-size: 26px;
      font-weight: 800;
      color: var(--gold);
    }

    /* Glow blob behind image */
    .hero-glow {
      position: absolute;
      width: 420px; height: 420px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(227,184,113,.1) 0%, transparent 70%);
      top: 50%; left: 50%;
      transform: translate(-50%, -50%);
      pointer-events: none;
      z-index: 0;
    }

    /* Scroll cue */
    .scroll-cue {
      position: absolute;
      bottom: 32px; left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
      color: var(--muted);
      font-size: 11px;
      letter-spacing: .12em;
      text-transform: uppercase;
    }
    .scroll-line {
      width: 1px; height: 40px;
      background: linear-gradient(to bottom, var(--gold), transparent);
      animation: sl 1.8s ease-in-out infinite;
    }
    @keyframes sl {
      0%   { transform: scaleY(0); transform-origin: top; }
      49%  { transform: scaleY(1); transform-origin: top; }
      50%  { transform: scaleY(1); transform-origin: bottom; }
      100% { transform: scaleY(0); transform-origin: bottom; }
    }

    /* ============================================================
       STATS BAR
    ============================================================ */
    #stats {
      background: var(--navy-2);
      border-top: 1px solid var(--glass-b);
      border-bottom: 1px solid var(--glass-b);
    }
    .stats-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
    }
    .stat {
      text-align: center;
      padding: 48px 24px;
      position: relative;
    }
    .stat + .stat::before {
      content: '';
      position: absolute;
      left: 0; top: 20%; height: 60%;
      width: 1px;
      background: var(--glass-b);
    }
    .stat-n {
      font-family: var(--disp);
      font-size: 52px;
      font-weight: 800;
      color: var(--gold);
      line-height: 1;
      display: block;
      margin-bottom: 8px;
    }
    .stat-l {
      font-size: 13px;
      color: var(--muted);
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    /* ============================================================
       ABOUT
    ============================================================ */
    #about { background: var(--navy); }

    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }

    .about-img-wrap {
      position: relative;
    }
    /* Decorative rings */
    .ring {
      position: absolute;
      border-radius: 50%;
      border: 1px solid var(--gold-border);
      pointer-events: none;
    }
    .ring-1 { width: 130px; height: 130px; top: -20px; right: -20px; }
    .ring-2 { width: 80px;  height: 80px;  bottom: -16px; left: -16px; background: var(--navy-3); }

    .about-img {
      width: 100%;
      height: 520px;
      object-fit: cover;
      border-radius: var(--r-l);
    }

    .about-text .sec-sub { max-width: 100%; margin-bottom: 32px; }

    .vision-box {
      background: var(--glass);
      border: 1px solid var(--glass-b);
      border-radius: var(--r-m);
      padding: 28px 32px;
    }
    .vision-box h4 {
      font-family: var(--disp);
      font-size: 17px;
      font-weight: 700;
      color: var(--gold);
      margin-bottom: 12px;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .vision-box p {
      font-size: 15px;
      color: var(--muted);
      line-height: 1.8;
    }

    /* ============================================================
       PROJECTS
    ============================================================ */
    #projects {
      background: var(--navy-2);
      border-top: 1px solid var(--glass-b);
    }
    .projects-head {
      text-align: center;
      margin-bottom: 60px;
    }
    .projects-head .sec-sub { margin: 0 auto; }

    .proj-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }

    .proj-card {
      background: var(--glass);
      border: 1px solid var(--glass-b);
      border-radius: var(--r-l);
      padding: 36px 30px 32px;
      position: relative;
      overflow: hidden;
      transition: border-color .3s, transform .3s, box-shadow .3s;
    }
    .proj-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      opacity: 0;
      transition: opacity .3s;
    }
    .proj-card:hover {
      border-color: var(--gold-border);
      transform: translateY(-6px);
      box-shadow: 0 28px 56px rgba(0,0,0,.35);
    }
    .proj-card:hover::before { opacity: 1; }

    .proj-logo {
      height: 68px;
      width: auto;
      max-width: 160px;
      object-fit: contain;
      margin-bottom: 22px;
    }
    .proj-card h3 {
      font-family: var(--disp);
      font-size: 21px;
      font-weight: 700;
      margin-bottom: 12px;
      color: var(--text);
    }
    .proj-card p {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.75;
      margin-bottom: 22px;
    }
    .proj-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: var(--gold);
      transition: gap .2s;
    }
    .proj-link:hover { gap: 10px; }

    .proj-card.hl {
      background: linear-gradient(140deg, rgba(34,27,70,.7), rgba(227,184,113,.05));
      border-color: var(--gold-border);
    }

    /* ============================================================
       ZONES D'IMPACT
    ============================================================ */
    #zones { background: var(--navy); }

    .zones-top {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: center;
      margin-bottom: 56px;
    }
    .zones-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }

    .zone {
      position: relative;
      border-radius: var(--r-m);
      overflow: hidden;
      cursor: default;
    }
    .zone img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .5s ease;
      filter: brightness(.65);
      min-height: 180px;
    }
    .zone:hover img { transform: scale(1.06); filter: brightness(.85); }
    .zone-info {
      position: absolute;
      bottom: 0; left: 0; right: 0;
      padding: 32px 16px 16px;
      background: linear-gradient(to top, rgba(9,9,26,.95), transparent);
    }
    .zone-info h4 {
      font-family: var(--disp);
      font-size: 15px;
      font-weight: 700;
      margin-bottom: 3px;
    }
    .zone-info p {
      font-size: 12px;
      color: var(--muted);
      line-height: 1.4;
    }
    .zone.big {
      grid-column: span 2;
      min-height: 280px;
    }
    .zone.big img { min-height: 280px; }

    /* ============================================================
       GALLERY
    ============================================================ */
    #gallery {
      background: var(--navy-2);
      border-top: 1px solid var(--glass-b);
    }
    .gal-head { text-align: center; margin-bottom: 48px; }
    .gal-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }
    .gal-item {
      border-radius: var(--r-m);
      overflow: hidden;
      aspect-ratio: 4/3;
    }
    .gal-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .45s ease;
    }
    .gal-item:hover img { transform: scale(1.05); }

    /* ============================================================
       JOIN / CONTACT
    ============================================================ */
    #join {
      background: var(--navy);
      position: relative;
      overflow: hidden;
    }
    #join::before {
      content: '';
      position: absolute;
      top: -240px; left: 50%;
      transform: translateX(-50%);
      width: 900px; height: 640px;
      background: radial-gradient(ellipse, rgba(34,27,70,.75) 0%, transparent 70%);
      pointer-events: none;
    }
    .join-inner {
      text-align: center;
      position: relative;
      z-index: 2;
      max-width: 760px;
      margin: 0 auto;
    }
    .join-inner .sec-title { font-size: clamp(34px, 4.5vw, 58px); margin-bottom: 18px; }
    .join-inner .sec-sub { margin: 0 auto 52px; max-width: 100%; }

    .join-btns {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      justify-content: center;
      margin-bottom: 52px;
    }
    .btn-wa {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      background: #25D366;
      color: #fff;
      font-family: var(--disp);
      font-weight: 700;
      font-size: 15px;
      padding: 15px 32px;
      border-radius: 100px;
      transition: all .3s;
    }
    .btn-wa:hover {
      background: #1DB954;
      transform: translateY(-2px);
      box-shadow: 0 12px 32px rgba(37,211,102,.3);
    }

    .social-row {
      display: flex;
      justify-content: center;
      gap: 12px;
      margin-bottom: 44px;
    }
    .soc-btn {
      width: 48px; height: 48px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--glass);
      border: 1px solid var(--glass-b);
      font-size: 19px;
      color: var(--muted);
      transition: all .2s;
    }
    .soc-btn:hover {
      background: var(--gold-dim);
      border-color: var(--gold-border);
      color: var(--gold);
      transform: translateY(-2px);
    }

    .contact-row {
      display: flex;
      justify-content: center;
      gap: 28px;
      flex-wrap: wrap;
    }
    .contact-item {
      display: flex;
      align-items: center;
      gap: 9px;
      font-size: 14px;
      color: var(--muted);
    }
    .contact-item i { color: var(--gold); font-size: 16px; }

    /* ============================================================
       FOOTER
    ============================================================ */
    #footer {
      background: var(--navy-2);
      border-top: 1px solid var(--glass-b);
      padding: 34px 0;
    }
    .footer-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 16px;
    }
    .footer-logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .footer-logo img { width: 30px; height: 30px; object-fit: contain; }
    .footer-logo b {
      font-family: var(--disp);
      font-size: 15px;
      font-weight: 700;
    }
    .footer-nav {
      display: flex;
      gap: 22px;
      flex-wrap: wrap;
    }
    .footer-nav a {
      font-size: 13px;
      color: var(--muted);
      transition: color .2s;
    }
    .footer-nav a:hover { color: var(--gold); }
    .footer-copy {
      font-size: 12px;
      color: var(--muted);
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 1024px) {
      .hero-inner { grid-template-columns: 1fr; gap: 48px; }
      .hero-frame img { height: 380px; }
      .hero-sub { max-width: 100%; }
      .about-grid { grid-template-columns: 1fr; gap: 48px; }
      .proj-grid { grid-template-columns: repeat(2, 1fr); }
      .zones-top { grid-template-columns: 1fr; gap: 32px; }
      .zones-grid { grid-template-columns: repeat(2, 1fr); }
      .stats-row { grid-template-columns: repeat(2, 1fr); }
      .stat + .stat:nth-child(2)::before { display: none; }
    }

    @media (max-width: 768px) {
      .sp { padding: 80px 0; }
      .proj-grid { grid-template-columns: 1fr; }
      .gal-grid { grid-template-columns: repeat(2, 1fr); }
      .zones-grid { grid-template-columns: 1fr 1fr; }
      .zone.big { grid-column: span 2; }
      .footer-row { flex-direction: column; text-align: center; }
      .footer-nav { justify-content: center; }
      .hero-h1 { letter-spacing: -1px; }
    }

    @media (max-width: 560px) {
      .stats-row { grid-template-columns: 1fr 1fr; }
      .zones-grid { grid-template-columns: 1fr; }
      .zone.big { grid-column: span 1; }
      .gal-grid { grid-template-columns: 1fr; }
      .join-btns { flex-direction: column; align-items: center; }
      .hero-actions { flex-direction: column; }
      .btn-g, .btn-o, .btn-wa { width: 100%; justify-content: center; }
    }
  </style>
  <link rel="stylesheet" href="css/royal-impact.css?v=2">
  <link rel="stylesheet" href="css/navigation.css?v=2">
  <script src="js/navigation.js" defer></script>
</head>
<body class="home-page">

<!-- ==================== PRELOADER ==================== -->
<div id="pre">
  <div class="pre-ring"></div>
</div>

<?php require __DIR__ . '/includes/site-navigation.php'; ?>

<!-- ==================== HERO ==================== -->
<section id="hero">
  <div class="hero-bg"></div>
  <div id="stars"></div>
  <div class="container">
    <div class="hero-inner">

      <!-- Text -->
      <div class="hero-text">
        <div class="hero-badge">Because Christian is the New Trend</div>
        <h1 class="hero-h1">
          <span class="hero-welcome">Bienvenue à</span>
          <span class="hi">Royal Impact</span>
        </h1>
        <p class="hero-sub">
          Une famille de Jeunes Christ-Authentiques portant le message de l'Évangile dans les nations, par la parole, la prière et l'action.
        </p>
        <div class="hero-actions">
          <a href="https://chat.whatsapp.com/EZkCDRBq8yf1sJXK7z80JJ" class="btn-g">
            <i class="bi bi-whatsapp"></i> Rejoindre la famille
          </a>
          <a href="#about" class="btn-o">Découvrir <i class="bi bi-arrow-right"></i></a>
        </div>
      </div>

      <!-- Image -->
      <div class="hero-vis reveal-right">
        <div class="hero-glow"></div>
        <div class="hero-frame">
          <img src="images/RD.jpg" alt="Royal Impact — Assemblée">
        </div>
        <div class="hero-card">
          <small>Membres actifs</small>
          <strong>1 000 +</strong>
        </div>
      </div>

    </div>
  </div>
  <div class="scroll-cue">
    <div class="scroll-line"></div>
    <span>Scroll</span>
  </div>
</section>

<!-- ==================== STATS ==================== -->
<section id="stats">
  <div class="container">
    <div class="stats-row">
      <div class="stat reveal d1">
        <span class="stat-n" data-to="15" data-sfx="+">0</span>
        <span class="stat-l">Zones d'Impact</span>
      </div>
      <div class="stat reveal d2">
        <span class="stat-n" data-to="5" data-sfx="">0</span>
        <span class="stat-l">Grands Projets</span>
      </div>
      <div class="stat reveal d3">
        <span class="stat-n" data-to="1000" data-sfx="+">0</span>
        <span class="stat-l">Membres Actifs</span>
      </div>
      <div class="stat reveal d4">
        <span class="stat-n" data-to="8" data-sfx="+">0</span>
        <span class="stat-l">Territoires Conquis</span>
      </div>
    </div>
  </div>
</section>

<!-- ==================== ABOUT ==================== -->
<section id="about" class="sp">
  <div class="container">
    <div class="about-grid">

      <div class="about-img-wrap reveal-left">
        <div class="ring ring-1"></div>
        <div class="ring ring-2"></div>
        <img src="images/PHOTO ASSEMBLE.jpg" alt="Assemblée Royal Impact" class="about-img">
      </div>

      <div class="about-text reveal-right">
        <span class="tag"><i class="bi bi-people-fill"></i> Notre Identité</span>
        <h2 class="sec-title">À Propos de <span class="gold">Royal Impact</span></h2>
        <p class="sec-sub">Royal Impact est une institution chrétienne créée dans l'optique d'impacter la jeunesse par l'annonce de la parole de l'Évangile, par des moments de prières, mais aussi par une ambiance du style <em>s'enjailler en Jésus</em>.</p>
        <br>
        <p class="sec-sub" style="font-size:16px;">Au travers de Royal Impact nous voulons montrer que c'est possible d'être jeune tout en assumant pleinement sa foi en Jésus-Christ. La vision est de faire de la jeune génération un témoignage du salut de Jésus dans les nations.</p>
        <br><br>
        <div class="vision-box">
          <h4><i class="bi bi-eye-fill"></i> Notre Vision</h4>
          <p>Impacter la jeune génération afin qu'elle soit un témoignage du salut de Christ dans les nations. Annoncer Christ aux jeunes d'ici et d'ailleurs, qui deviendront des hommes et femmes ancrés dans la foi chrétienne, exerçant leurs dons et talents au service du Seigneur pour promouvoir, dans la société d'aujourd'hui et de demain, les valeurs du royaume des cieux.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ==================== PROJECTS ==================== -->
<section id="projects" class="sp">
  <div class="container">
    <div class="projects-head reveal">
      <span class="tag"><i class="bi bi-lightning-fill"></i> Nos Initiatives</span>
      <h2 class="sec-title">Nos <span class="gold">Projets</span></h2>
      <p class="sec-sub">Des initiatives portées par la foi pour transformer chaque sphère de la société.</p>
    </div>
    <div class="proj-grid">

      <div class="proj-card hl reveal d1">
        <img src="images/ADN.PNG" class="proj-logo" alt="Arche de Noé">
        <h3>Arche de Noé</h3>
        <p>ADN est un système de partenariat financier destiné à toutes les zones d'influence de Royal Impact ainsi qu'au grand public. Il sert à organiser les programmes et à poser des actions sociales concrètes.</p>
        <a href="ADN.php" class="proj-link">Voir le projet <i class="bi bi-arrow-right"></i></a><br><br>
        <a href="fairedon.php" class="proj-link" style="color:var(--muted);font-size:12px;">Semer dans Arche de Noé <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="proj-card reveal d2">
        <img src="images/NDS.png" class="proj-logo" alt="Nuit du Surnaturel">
        <h3>Nuit du Surnaturel</h3>
        <p>La Nuit du Surnaturel (NDS) est un moment de prière intense qui se déroule entre 23h et 2h, où la gloire de Dieu se manifeste puissamment et transforme des vies.</p>
      </div>

      <div class="proj-card reveal d3">
        <img src="images/Radah-Club.png" class="proj-logo" alt="Radah Club">
        <h3>Radah Club</h3>
        <p>Radah Club est un espace où esprit et intellect se rencontrent pour développer des idées entrepreneuriales dans tous les domaines, en tant que chrétiens engagés dans la société.</p>
      </div>

      <div class="proj-card reveal d2">
        <img src="images/Radah.png" class="proj-logo" alt="Radah">
        <h3>Radah</h3>
        <p>Radah est notre programme annuel phare, destiné à inspirer et fortifier notre communauté avec la puissance du Seigneur, rassemblant les zones d'impact autour d'une même vision.</p>
      </div>

      <div class="proj-card reveal d3">
        <img src="images/Therapy Session.png" class="proj-logo" alt="Therapy Session">
        <h3>Therapy Session</h3>
        <p>Therapy Session est un programme conçu pour guérir les cœurs, travailler le mental, et renforcer les individus pour qu'ils deviennent des personnes solides et rayonnantes dans la société.</p>
      </div>

    </div>
  </div>
</section>

<!-- ==================== ZONES D'IMPACT ==================== -->
<section id="zones" class="sp">
  <div class="container">
    <div class="zones-top">
      <div class="reveal-left">
        <span class="tag"><i class="bi bi-globe2"></i> Présence Mondiale</span>
        <h2 class="sec-title">Nos Zones<br><span class="gold">d'Impact</span></h2>
      </div>
      <div class="reveal-right">
        <p class="sec-sub">Découvre les équipes de Royal Impact et leurs actions en Afrique, en Europe et en Amérique du Nord.</p>
        <a class="btn-o zone-directory-link" href="zones.php">Découvrir les zones d’impact</a>
      </div>
    </div>
    <div class="zones-grid">
      <div class="zone big reveal d1">
        <img src="images/CIV.png" alt="Côte d'Ivoire">
        <div class="zone-info">
          <h4>Côte d'Ivoire</h4>
          <p>Abidjan Sud · Abidjan Nord · Bingerville · Sud-Comoé · Yamoussoukro · Yopougon</p>
        </div>
      </div>
      <div class="zone reveal d2">
        <img src="images/France.png" alt="" loading="lazy">
        <div class="zone-info">
          <h4>France</h4>
        </div>
      </div>
      <div class="zone reveal d3">
        <img src="images/Senegall.png" alt="" loading="lazy">
        <div class="zone-info">
          <h4>Dakar</h4>
          <p>Sénégal</p>
        </div>
      </div>
      <div class="zone reveal d4">
        <img src="images/presentations/lome-ouaga/logo.webp" alt="" loading="lazy">
        <div class="zone-info">
          <h4>Lomé–Ouaga</h4>
          <p>Togo et Burkina Faso</p>
        </div>
      </div>
      <div class="zone reveal d5">
        <img src="images/Canada.jpg" alt="" loading="lazy">
        <div class="zone-info">
          <h4>North America</h4>
          <p>Canada et États-Unis</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== GALLERY ==================== -->
<section id="gallery" class="sp">
  <div class="container">
    <div class="gal-head reveal">
      <span class="tag"><i class="bi bi-images"></i> Nos Moments</span>
      <h2 class="sec-title">La Vie de la <span class="gold">Communauté</span></h2>
    </div>
    <div class="gal-grid">
      <div class="gal-item reveal d1">
        <img src="images/CRC1.jpg" alt="Royal Impact – Communauté">
      </div>
      <div class="gal-item reveal d2">
        <img src="images/CRC2.jpg" alt="Royal Impact – Communauté">
      </div>
      <div class="gal-item reveal d3">
        <img src="images/CRC3.jpg" alt="Royal Impact – Communauté">
      </div>
    </div>
  </div>
</section>

<!-- ==================== JOIN ==================== -->
<section id="join" class="sp">
  <div class="container">
    <div class="join-inner reveal">
      <span class="tag"><i class="bi bi-heart-fill"></i> Rejoins-nous</span>
      <h2 class="sec-title">Fais Partie de la <span class="gold">Famille</span></h2>
      <p class="sec-sub">Rejoins la communauté des lions prêts à changer le monde. Ensemble, nous faisons de chaque génération un témoignage vivant du salut de Christ.</p>
      <div class="join-btns">
        <a href="https://chat.whatsapp.com/EZkCDRBq8yf1sJXK7z80JJ" class="btn-wa">
          <i class="bi bi-whatsapp"></i> Rejoindre via WhatsApp
        </a>
        <a href="biblio.php" class="btn-o">
          <i class="bi bi-book-fill"></i> Bibliothèque Royale
        </a>
        <a href="semerRI.php" class="btn-o">
          <i class="bi bi-coin"></i> Semer dans Royal Impact
        </a>
      </div>
      <div class="social-row">
        <a href="https://www.facebook.com/Royal.Impact76"                                    class="soc-btn" aria-label="Facebook">  <i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/royal.impact?igsh=MTg5NG9rN2Q5cndtNQ=="          class="soc-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="https://www.youtube.com/@royalimpactofficiel"                               class="soc-btn" aria-label="YouTube">  <i class="bi bi-youtube"></i></a>
        <a href="https://www.tiktok.com/@royal_impact"                                       class="soc-btn" aria-label="TikTok">   <i class="bi bi-tiktok"></i></a>
      </div>
      <div class="contact-row">
        <div class="contact-item">
          <i class="bi bi-envelope-fill"></i>
          <a href="mailto:info.royalimpact@gmail.com">info.royalimpact@gmail.com</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer id="footer">
  <div class="container">
    <div class="footer-row">
      <div class="footer-logo">
        <img src="images/1blanc.png" alt="Royal Impact">
        <b>Royal Impact</b>
      </div>
      <nav class="footer-nav">
        <a href="#about">À Propos</a>
        <a href="#projects">Projets</a>
        <a href="zones.php">Zones d’impact</a>
        <a href="ADN.php">Arche de Noé</a>
        <a href="biblio.php">Bibliothèque</a>
        <a href="semerRI.php">Faire un Don</a>
        <?php require __DIR__ . '/includes/admin-footer-link.php'; ?>
      </nav>
      <p class="footer-copy">© 2024 Royal Impact — Tous droits réservés.</p>
    </div>
  </div>
</footer>

<!-- ==================== JS ==================== -->
<script>
  /* --- Preloader --- */
  window.addEventListener('load', () => {
    setTimeout(() => document.getElementById('pre').classList.add('gone'), 400);
  });

  /* --- Stars --- */
  const sc = document.getElementById('stars');
  for (let i = 0; i < 90; i++) {
    const s = document.createElement('div');
    s.className = 'star';
    s.style.cssText = `left:${Math.random()*100}%;top:${Math.random()*100}%;`;
    s.style.setProperty('--d',  (2 + Math.random()*4).toFixed(1)+'s');
    s.style.setProperty('--dl', (Math.random()*4).toFixed(1)+'s');
    sc.appendChild(s);
  }

  /* --- Reveal on scroll --- */
  const revEls = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('on'); });
  }, { threshold: 0.1 });
  revEls.forEach(el => io.observe(el));

  /* --- Animated counters --- */
  const counters = document.querySelectorAll('.stat-n[data-to]');
  const cio = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (!e.isIntersecting || e.target._done) return;
      e.target._done = true;
      const target = +e.target.dataset.to;
      const sfx    = e.target.dataset.sfx ?? '+';
      const dur    = 1600;
      const step   = target / (dur / 16);
      let cur = 0;
      const tick = setInterval(() => {
        cur += step;
        if (cur >= target) { cur = target; clearInterval(tick); }
        e.target.textContent = Math.floor(cur).toLocaleString('fr-FR') + sfx;
      }, 16);
    });
  }, { threshold: 0.6 });
  counters.forEach(c => cio.observe(c));
</script>

</body>
</html>
