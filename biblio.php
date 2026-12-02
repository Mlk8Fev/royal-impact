<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Bibliothèque Royale — Ressources chrétiennes pour les jeunes de Royal Impact. Télécharge nos livres et guides spirituels.">
  <title>Bibliothèque Royale — Royal Impact</title>
  <link rel="icon" type="image/png" href="images/1blanc.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="css/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --gold:       #E3B871;
      --gold-light: #F5D49A;
      --gold-dim:   rgba(227,184,113,0.13);
      --gold-b:     rgba(227,184,113,0.25);
      --navy:       #09091A;
      --navy-2:     #10102A;
      --navy-3:     #191836;
      --text:       #EEECf8;
      --muted:      #6E6E9A;
      --glass:      rgba(255,255,255,0.04);
      --glass-b:    rgba(255,255,255,0.07);
      --disp:       'Syne', sans-serif;
      --body:       'Inter', sans-serif;
      --r-m:        20px;
      --r-l:        28px;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }
    body { background: var(--navy); color: var(--text); font-family: var(--body); overflow-x: clip; line-height: 1.65; }
    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }
    ul { list-style: none; }

    .container { max-width: 1200px; margin: 0 auto; padding: 0 28px; }
    .sp { padding: 100px 0; }
    .gold { color: var(--gold); }

    .tag {
      display: inline-flex; align-items: center; gap: 8px;
      background: var(--gold-dim); border: 1px solid var(--gold-b);
      border-radius: 100px; padding: 7px 18px;
      font-size: 11px; font-weight: 600; color: var(--gold);
      letter-spacing: .12em; text-transform: uppercase; margin-bottom: 22px;
    }
    .sec-title { font-family: var(--disp); font-size: clamp(30px,4vw,50px); font-weight: 800; line-height: 1.1; letter-spacing: -1px; margin-bottom: 18px; }
    .sec-sub { font-size: 16px; color: var(--muted); line-height: 1.8; }

    /* Reveal */
    .reveal { opacity:0; transform:translateY(28px); transition: opacity .7s ease, transform .7s ease; }
    .reveal.on { opacity:1; transform:none; }
    .d1{transition-delay:.1s} .d2{transition-delay:.2s} .d3{transition-delay:.3s}

    /* Preloader */
    #pre { position:fixed; inset:0; z-index:9999; background:var(--navy); display:flex; align-items:center; justify-content:center; transition:opacity .5s,visibility .5s; }
    #pre.gone { opacity:0; visibility:hidden; }
    .pre-ring { width:48px; height:48px; border:2px solid rgba(227,184,113,.2); border-top-color:var(--gold); border-radius:50%; animation:spin .85s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }

    /* HERO */
    #hero {
      min-height: 55vh;
      display: flex; align-items: center;
      position: relative; overflow: hidden;
      padding-top: 140px; padding-bottom: 80px;
      text-align: center;
      background:
        radial-gradient(ellipse 90% 70% at 50% -5%, rgba(34,27,70,.9) 0%, transparent 55%),
        radial-gradient(ellipse 60% 50% at 80% 90%, rgba(227,184,113,.05) 0%, transparent 55%);
    }
    #stars { position:absolute; inset:0; pointer-events:none; }
    .star { position:absolute; width:2px; height:2px; border-radius:50%; background:rgba(238,236,248,.3); animation:twinkle var(--d,3s) var(--dl,0s) ease-in-out infinite alternate; }
    @keyframes twinkle { from{opacity:.1;transform:scale(1)} to{opacity:.8;transform:scale(1.5)} }

    .hero-inner { position:relative; z-index:2; max-width:720px; margin:0 auto; }
    .hero-badge { display:inline-flex; align-items:center; gap:9px; background:var(--gold-dim); border:1px solid var(--gold-b); border-radius:100px; padding:8px 18px; font-size:12px; font-weight:600; color:var(--gold); letter-spacing:.08em; margin-bottom:24px; }
    .hero-badge::before { content:''; width:6px; height:6px; background:var(--gold); border-radius:50%; animation:pdot 2s ease-in-out infinite; }
    @keyframes pdot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(1.6)} }
    .hero-h1 { font-family:var(--disp); font-size:clamp(38px,6vw,72px); font-weight:800; line-height:1.07; letter-spacing:-2px; margin-bottom:18px; }
    .hero-h1 .hi { color:var(--gold); text-shadow:0 0 40px rgba(227,184,113,.35); }
    .hero-sub { font-size:17px; color:var(--muted); line-height:1.75; }

    /* BOOKS GRID */
    .books-section { background:var(--navy-2); border-top:1px solid var(--glass-b); }

    .books-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
    }

    /* Book card */
    .book-card {
      background: var(--glass);
      border: 1px solid var(--glass-b);
      border-radius: var(--r-l);
      overflow: hidden;
      position: relative;
      transition: border-color .3s, transform .3s, box-shadow .3s;
      display: flex;
      flex-direction: column;
    }
    .book-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      opacity: 0;
      transition: opacity .3s;
    }
    .book-card:hover {
      border-color: var(--gold-b);
      transform: translateY(-8px);
      box-shadow: 0 32px 64px rgba(0,0,0,.4);
    }
    .book-card:hover::before { opacity: 1; }

    /* Cover */
    .book-cover {
      position: relative;
      aspect-ratio: 3/4;
      overflow: hidden;
      background: var(--navy-3);
    }
    .book-cover img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: transform .5s ease;
    }
    .book-card:hover .book-cover img { transform: scale(1.04); }

    /* Coming soon overlay */
    .book-soon {
      position: absolute;
      inset: 0;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 12px;
      background: linear-gradient(135deg, var(--navy-2), var(--navy-3));
    }
    .book-soon i { font-size: 52px; color: var(--gold-b); }
    .book-soon span {
      font-family: var(--disp);
      font-size: 14px;
      font-weight: 700;
      color: var(--muted);
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    /* Ribbon */
    .book-ribbon {
      position: absolute;
      top: 16px; right: -8px;
      background: var(--gold);
      color: var(--navy);
      font-family: var(--disp);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .06em;
      text-transform: uppercase;
      padding: 5px 16px 5px 12px;
      border-radius: 4px 0 0 4px;
      z-index: 2;
    }
    .book-ribbon::after {
      content: '';
      position: absolute;
      right: -8px; top: 0;
      border-width: 12px 0 12px 8px;
      border-style: solid;
      border-color: transparent transparent transparent var(--gold-dark, #c49a50);
    }

    /* Body */
    .book-body {
      padding: 24px 24px 28px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    .book-body h3 {
      font-family: var(--disp);
      font-size: 18px;
      font-weight: 700;
      margin-bottom: 10px;
      color: var(--text);
      line-height: 1.3;
    }
    .book-body p {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.7;
      flex: 1;
      margin-bottom: 20px;
    }

    .btn-dl {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--gold);
      color: var(--navy);
      font-family: var(--disp);
      font-weight: 700;
      font-size: 13px;
      padding: 11px 22px;
      border-radius: 100px;
      transition: all .3s;
      align-self: flex-start;
    }
    .btn-dl:hover {
      background: var(--gold-light);
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(227,184,113,.35);
    }

    .btn-soon {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: transparent;
      color: var(--muted);
      font-family: var(--disp);
      font-weight: 600;
      font-size: 13px;
      padding: 10px 20px;
      border-radius: 100px;
      border: 1px solid var(--glass-b);
      cursor: default;
      align-self: flex-start;
    }

    /* CTA */
    .cta-box {
      background: linear-gradient(135deg, rgba(34,27,70,.8), rgba(227,184,113,.05));
      border: 1px solid var(--gold-b);
      border-radius: var(--r-l);
      padding: 56px 48px;
      text-align: center;
    }
    .cta-box h2 { font-family:var(--disp); font-size:clamp(26px,3.5vw,40px); font-weight:800; margin-bottom:14px; }
    .cta-box p { color:var(--muted); font-size:16px; margin-bottom:32px; max-width:480px; margin-left:auto; margin-right:auto; }
    .btn-g { display:inline-flex; align-items:center; gap:8px; background:var(--gold); color:var(--navy); font-family:var(--disp); font-weight:700; font-size:15px; padding:14px 30px; border-radius:100px; transition:all .3s; }
    .btn-g:hover { background:var(--gold-light); transform:translateY(-2px); box-shadow:0 14px 36px rgba(227,184,113,.35); }

    /* FOOTER */
    #footer { background:var(--navy-2); border-top:1px solid var(--glass-b); padding:32px 0; }
    .footer-row { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; }
    .footer-logo { display:flex; align-items:center; gap:10px; }
    .footer-logo img { width:30px; height:30px; object-fit:contain; }
    .footer-logo b { font-family:var(--disp); font-size:15px; font-weight:700; }
    .footer-nav { display:flex; gap:22px; flex-wrap:wrap; }
    .footer-nav a { font-size:13px; color:var(--muted); transition:color .2s; }
    .footer-nav a:hover { color:var(--gold); }
    .footer-copy { font-size:12px; color:var(--muted); }

    /* Responsive */
    @media(max-width:900px) {
      .books-grid { grid-template-columns: repeat(2, 1fr); }
      .cta-box { padding: 40px 24px; }
    }
    @media(max-width:540px) {
      .books-grid { grid-template-columns: 1fr; }
      .footer-row { flex-direction:column; text-align:center; }
      .footer-nav { justify-content:center; }
    }
  </style>
  <link rel="stylesheet" href="css/royal-impact.css?v=2">
  <link rel="stylesheet" href="css/navigation.css?v=2">
  <script src="js/navigation.js" defer></script>
</head>
<body class="library-page">

<!-- Preloader -->
<div id="pre"><div class="pre-ring"></div></div>

<?php require __DIR__ . '/includes/site-navigation.php'; ?>

<!-- HERO -->
<section id="hero">
  <div id="stars"></div>
  <div class="container">
    <div class="hero-inner">
      <div class="hero-badge"><i class="bi bi-book-fill"></i> Ressources Spirituelles</div>
      <h1 class="hero-h1">Bibliothèque<br><span class="hi">Royale</span></h1>
      <p class="hero-sub">Des ressources chrétiennes soigneusement sélectionnées pour t'aider à grandir dans ta foi et à t'ancrer dans la Parole de Dieu.</p>
    </div>
  </div>
</section>

<!-- BOOKS -->
<section class="books-section sp">
  <div class="container">

    <div style="text-align:center;margin-bottom:56px;" class="reveal">
      <span class="tag"><i class="bi bi-collection-fill"></i> Notre Collection</span>
      <h2 class="sec-title">Nos <span class="gold">Livres</span></h2>
      <p class="sec-sub" style="max-width:520px;margin:0 auto;">Télécharge gratuitement nos ressources pour te fortifier dans ta marche avec Christ.</p>
    </div>

    <div class="books-grid">

      <!-- Livre 1 — disponible -->
      <div class="book-card reveal d1">
        <div class="book-cover">
          <div class="book-ribbon">Disponible</div>
          <img src="images/Debuter.png" alt="Débuter en tant que jeune chrétien">
        </div>
        <div class="book-body">
          <h3>Débuter en tant que jeune chrétien</h3>
          <p>Un guide essentiel pour tout jeune qui commence sa marche avec Christ. Découvre les bases solides de la foi chrétienne et comment vivre pleinement ta relation avec Dieu.</p>
          <a href="docs/Débuter en tant que jeune chrétien.pdf" class="btn-dl" download>
            <i class="bi bi-download"></i> Télécharger
          </a>
        </div>
      </div>

      <!-- Livre 2 — bientôt -->
      <div class="book-card reveal d2">
        <div class="book-cover">
          <div class="book-soon">
            <i class="bi bi-hourglass-split"></i>
            <span>Bientôt</span>
          </div>
        </div>
        <div class="book-body">
          <h3>Livre 2 — À venir</h3>
          <p>Un nouveau titre de la Bibliothèque Royale est en cours de préparation. Reste connecté pour être informé de sa sortie.</p>
          <span class="btn-soon"><i class="bi bi-clock"></i> En préparation</span>
        </div>
      </div>

      <!-- Livre 3 — bientôt -->
      <div class="book-card reveal d3">
        <div class="book-cover">
          <div class="book-soon">
            <i class="bi bi-hourglass-split"></i>
            <span>Bientôt</span>
          </div>
        </div>
        <div class="book-body">
          <h3>Livre 3 — À venir</h3>
          <p>La collection continue de s'agrandir. De nouveaux contenus spirituels seront bientôt disponibles pour enrichir ta croissance dans la foi.</p>
          <span class="btn-soon"><i class="bi bi-clock"></i> En préparation</span>
        </div>
      </div>

    </div>

    <!-- CTA -->
    <div class="cta-box reveal" style="margin-top:64px;">
      <h2>Rejoins la <span class="gold">communauté</span></h2>
      <p>Pour être informé des nouvelles ressources dès leur sortie, rejoins notre groupe WhatsApp ou suis-nous sur les réseaux.</p>
      <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
        <a href="https://chat.whatsapp.com/EZkCDRBq8yf1sJXK7z80JJ" class="btn-g">
          <i class="bi bi-whatsapp"></i> Rejoindre WhatsApp
        </a>
        <a href="index.php" style="display:inline-flex;align-items:center;gap:8px;background:transparent;color:var(--text);font-family:var(--disp);font-weight:600;font-size:15px;padding:13px 28px;border-radius:100px;border:1px solid var(--glass-b);transition:all .3s;" onmouseover="this.style.borderColor='rgba(227,184,113,.25)';this.style.color='#E3B871'" onmouseout="this.style.borderColor='rgba(255,255,255,0.07)';this.style.color='var(--text)'">
          <i class="bi bi-arrow-left"></i> Retour à l'accueil
        </a>
      </div>
    </div>

  </div>
</section>

<!-- Footer -->
<footer id="footer">
  <div class="container">
    <div class="footer-row">
      <div class="footer-logo">
        <img src="images/1blanc.png" alt="Royal Impact">
        <b>Royal Impact</b>
      </div>
      <nav class="footer-nav">
        <a href="index.php">Accueil</a>
        <a href="ADN.php">Arche de Noé</a>
        <a href="fairedon.php">Faire un Don</a>
        <a href="biblio.php">Bibliothèque</a>
        <a href="semerRI.php">Semer dans RI</a>
        <?php require __DIR__ . '/includes/admin-footer-link.php'; ?>
      </nav>
      <p class="footer-copy">© 2024 Royal Impact — Tous droits réservés.</p>
    </div>
  </div>
</footer>

<script>
  window.addEventListener('load', () => setTimeout(() => document.getElementById('pre').classList.add('gone'), 400));

  const sc = document.getElementById('stars');
  for (let i = 0; i < 70; i++) {
    const s = document.createElement('div'); s.className = 'star';
    s.style.cssText = `left:${Math.random()*100}%;top:${Math.random()*100}%;`;
    s.style.setProperty('--d',  (2+Math.random()*4).toFixed(1)+'s');
    s.style.setProperty('--dl', (Math.random()*4).toFixed(1)+'s');
    sc.appendChild(s);
  }

  const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('on'); });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
</body>
</html>
