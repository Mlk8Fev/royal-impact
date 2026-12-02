<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Faire un don — Semer dans l'ONG Arche de Noé et Royal Impact. Chaque don transforme une vie.">
  <title>Faire un Don — Royal Impact</title>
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

    .reveal { opacity:0; transform:translateY(28px); transition:opacity .7s ease,transform .7s ease; }
    .reveal.on { opacity:1; transform:none; }
    .d1{transition-delay:.1s} .d2{transition-delay:.2s} .d3{transition-delay:.3s} .d4{transition-delay:.4s}

    #pre { position:fixed; inset:0; z-index:9999; background:var(--navy); display:flex; align-items:center; justify-content:center; transition:opacity .5s,visibility .5s; }
    #pre.gone { opacity:0; visibility:hidden; }
    .pre-ring { width:48px; height:48px; border:2px solid rgba(227,184,113,.2); border-top-color:var(--gold); border-radius:50%; animation:spin .85s linear infinite; }
    @keyframes spin { to{transform:rotate(360deg);} }

    /* HERO */
    #hero {
      min-height: 60vh;
      display: flex; align-items: center;
      position: relative; overflow: hidden;
      padding-top: 130px; padding-bottom: 80px;
      background:
        radial-gradient(ellipse 90% 70% at 50% -5%, rgba(34,27,70,.9) 0%, transparent 55%),
        radial-gradient(ellipse 60% 50% at 80% 80%, rgba(227,184,113,.05) 0%, transparent 55%);
    }
    #stars { position:absolute; inset:0; pointer-events:none; }
    .star { position:absolute; width:2px; height:2px; border-radius:50%; background:rgba(238,236,248,.3); animation:twinkle var(--d,3s) var(--dl,0s) ease-in-out infinite alternate; }
    @keyframes twinkle { from{opacity:.1;transform:scale(1)} to{opacity:.8;transform:scale(1.5)} }
    .hero-center { position:relative; z-index:2; text-align:center; max-width:720px; margin:0 auto; }
    .hero-badge { display:inline-flex; align-items:center; gap:9px; background:var(--gold-dim); border:1px solid var(--gold-b); border-radius:100px; padding:8px 18px; font-size:12px; font-weight:600; color:var(--gold); letter-spacing:.08em; margin-bottom:24px; }
    .hero-badge::before { content:''; width:6px; height:6px; background:var(--gold); border-radius:50%; animation:pdot 2s ease-in-out infinite; }
    @keyframes pdot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(1.6)} }
    .hero-h1 { font-family:var(--disp); font-size:clamp(36px,5.5vw,68px); font-weight:800; line-height:1.07; letter-spacing:-2px; margin-bottom:18px; }
    .hero-h1 .hi { color:var(--gold); text-shadow:0 0 40px rgba(227,184,113,.35); }
    .hero-sub { font-size:18px; color:var(--muted); line-height:1.75; margin-bottom:40px; }

    .btn-g { display:inline-flex; align-items:center; gap:8px; background:var(--gold); color:var(--navy); font-family:var(--disp); font-weight:700; font-size:15px; padding:14px 30px; border-radius:100px; transition:all .3s; }
    .btn-g:hover { background:var(--gold-light); transform:translateY(-2px); box-shadow:0 14px 36px rgba(227,184,113,.35); }
    .btn-o { display:inline-flex; align-items:center; gap:8px; background:transparent; color:var(--text); font-family:var(--disp); font-weight:600; font-size:15px; padding:13px 28px; border-radius:100px; border:1px solid var(--glass-b); transition:all .3s; }
    .btn-o:hover { border-color:var(--gold-b); color:var(--gold); }

    /* CARDS */
    .card { background:var(--glass); border:1px solid var(--glass-b); border-radius:var(--r-l); padding:36px 32px; transition:border-color .3s,transform .3s,box-shadow .3s; position:relative; overflow:hidden; }
    .card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,transparent,var(--gold),transparent); opacity:0; transition:opacity .3s; }
    .card:hover { border-color:var(--gold-b); transform:translateY(-4px); box-shadow:0 24px 48px rgba(0,0,0,.3); }
    .card:hover::before { opacity:1; }

    .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:24px; }

    .sec-dark  { background:var(--navy); }
    .sec-dark2 { background:var(--navy-2); border-top:1px solid var(--glass-b); border-bottom:1px solid var(--glass-b); }

    .feat-icon { width:52px; height:52px; border-radius:16px; background:var(--gold-dim); border:1px solid var(--gold-b); display:flex; align-items:center; justify-content:center; font-size:24px; color:var(--gold); margin-bottom:20px; }
    .step-num { font-family:var(--disp); font-size:48px; font-weight:800; color:var(--gold-b); line-height:1; margin-bottom:12px; }

    /* Payment cards */
    .pay-card {
      background: linear-gradient(135deg, rgba(34,27,70,.6), rgba(227,184,113,.04));
      border: 1px solid var(--gold-b);
      border-radius: var(--r-l);
      padding: 40px 36px;
      text-align: center;
      transition: transform .3s, box-shadow .3s;
    }
    .pay-card:hover { transform:translateY(-6px); box-shadow:0 28px 56px rgba(0,0,0,.35); }
    .pay-card img { max-height: 100px; max-width: 200px; object-fit:contain; margin:0 auto 24px; border-radius:12px; }
    .pay-card h3 { font-family:var(--disp); font-size:24px; font-weight:700; margin-bottom:16px; }
    .pay-card .info-row { display:flex; flex-direction:column; gap:8px; margin-top:16px; }
    .pay-card .info-row p { font-size:15px; color:var(--muted); }
    .pay-card .info-row strong { color:var(--text); }
    .pay-num { font-family:var(--disp); font-size:28px; font-weight:800; color:var(--gold); letter-spacing:.04em; margin:16px 0; }

    /* CTA box */
    .cta-box { background:linear-gradient(135deg,rgba(34,27,70,.8),rgba(227,184,113,.06)); border:1px solid var(--gold-b); border-radius:var(--r-l); padding:56px 48px; text-align:center; }
    .cta-box h2 { font-family:var(--disp); font-size:clamp(26px,3.5vw,42px); font-weight:800; margin-bottom:16px; }
    .cta-box p { color:var(--muted); font-size:17px; margin-bottom:36px; max-width:560px; margin-left:auto; margin-right:auto; }

    /* Social instagram btn */
    .insta-btn { display:inline-flex; align-items:center; gap:10px; background:linear-gradient(135deg,#e1306c,#833ab4,#405de6); color:#fff; font-family:var(--disp); font-weight:700; font-size:15px; padding:14px 30px; border-radius:100px; transition:all .3s; }
    .insta-btn:hover { transform:translateY(-2px); box-shadow:0 12px 32px rgba(225,48,108,.3); }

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

    @media(max-width:900px) {
      .grid-3 { grid-template-columns:1fr; }
      .grid-2 { grid-template-columns:1fr; }
      .cta-box { padding:40px 24px; }
    }
    @media(max-width:560px) {
      .hero-cta { flex-direction:column; align-items:center; }
      .btn-g,.btn-o { width:100%; justify-content:center; }
    }
  </style>
  <link rel="stylesheet" href="css/royal-impact.css?v=2">
  <link rel="stylesheet" href="css/navigation.css?v=2">
  <script src="js/navigation.js" defer></script>
</head>
<body>

<div id="pre"><div class="pre-ring"></div></div>

<?php require __DIR__ . '/includes/site-navigation.php'; ?>

<!-- HERO -->
<section id="hero">
  <div id="stars"></div>
  <div class="container">
    <div class="hero-center">
      <div class="hero-badge">Semer, c'est faire confiance à Dieu</div>
      <h1 class="hero-h1">Semer dans<br><span class="hi">l'Arche de Noé</span></h1>
      <p class="hero-sub">Chaque don, même ponctuel, est précieux. Sème ce que tu peux, et sois assuré que Dieu te bénira pour ta générosité.</p>
      <div class="hero-cta" style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap;">
        <a href="#methodes" class="btn-g"><i class="bi bi-heart-fill"></i> Voir les méthodes de don</a>
        <a href="ADN.php" class="btn-o"><i class="bi bi-arrow-left"></i> Retour à l'ADN</a>
      </div>
    </div>
  </div>
</section>

<!-- COMMENT S'IMPLIQUER -->
<section class="sp sec-dark">
  <div class="container">
    <div style="text-align:center;margin-bottom:56px;" class="reveal">
      <span class="tag"><i class="bi bi-lightning-fill"></i> Agir ensemble</span>
      <h2 class="sec-title">Comment <span class="gold">S'Impliquer ?</span></h2>
      <p class="sec-sub" style="max-width:560px;margin:0 auto;">Il y a plusieurs façons de participer à la mission de l'Arche de Noé. Choisis celle qui correspond à ton cœur.</p>
    </div>
    <div class="grid-3">

      <div class="card reveal d1">
        <div class="step-num">01</div>
        <div class="feat-icon"><i class="bi bi-hammer"></i></div>
        <h3 style="font-family:var(--disp);font-size:21px;font-weight:700;margin-bottom:12px;">Deviens un Bâtisseur de l'Arche</h3>
        <p class="sec-sub">Contribue directement à nos actions caritatives. Ton engagement nous permet de réaliser des projets qui apportent aide et réconfort à ceux qui en ont le plus besoin.</p>
      </div>

      <div class="card reveal d2">
        <div class="step-num">02</div>
        <div class="feat-icon"><i class="bi bi-gift-fill"></i></div>
        <h3 style="font-family:var(--disp);font-size:21px;font-weight:700;margin-bottom:12px;">Fais des Dons en Nature</h3>
        <p class="sec-sub">Soutiens-nous en faisant des dons en nature lors de nos appels aux dons. Nous acceptons volontiers des contributions telles que nourriture, vêtements, ou autres ressources utiles. Chaque don aide à répondre aux besoins immédiats de notre communauté.</p>
      </div>

      <div class="card reveal d3">
        <div class="step-num">03</div>
        <div class="feat-icon"><i class="bi bi-coin"></i></div>
        <h3 style="font-family:var(--disp);font-size:21px;font-weight:700;margin-bottom:12px;">Deviens Partenaire Financier</h3>
        <p class="sec-sub" style="margin-bottom:16px;">Ton soutien financier est essentiel pour notre mission. En tant que partenaire financier, tu investis dans des initiatives qui transforment des vies et renforcent les valeurs de compassion et de solidarité.</p>
        <ul style="display:flex;flex-direction:column;gap:10px;">
          <li style="display:flex;align-items:flex-start;gap:10px;color:var(--muted);font-size:14px;">
            <i class="bi bi-check-circle-fill" style="color:var(--gold);margin-top:3px;flex-shrink:0;"></i>
            <span>Adhère au <a href="semerRI.php" style="color:var(--gold);font-weight:600;">Projet ADN</a> pour un soutien régulier à la mission d'évangélisation.</span>
          </li>
          <li style="display:flex;align-items:flex-start;gap:10px;color:var(--muted);font-size:14px;">
            <i class="bi bi-check-circle-fill" style="color:var(--gold);margin-top:3px;flex-shrink:0;"></i>
            <span>Sème directement dans l'ONG selon tes possibilités — chaque contribution, même ponctuelle, est précieuse.</span>
          </li>
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- MÉTHODES DE DON -->
<section id="methodes" class="sp sec-dark2">
  <div class="container">
    <div style="text-align:center;margin-bottom:56px;" class="reveal">
      <span class="tag"><i class="bi bi-credit-card-2-front-fill"></i> Paiement</span>
      <h2 class="sec-title">Méthodes de <span class="gold">Don</span></h2>
      <p class="sec-sub" style="max-width:480px;margin:0 auto;">Deux méthodes simples et rapides pour semer dans l'Arche de Noé depuis ta mobile money.</p>
    </div>

    <div class="grid-2">

      <!-- WAVE -->
      <div class="pay-card reveal d1">
        <img src="images/Logo Wave.jpg" alt="Wave">
        <h3>Wave</h3>
        <p class="sec-sub" style="margin-bottom:0;">Effectue ton don via Wave en utilisant le numéro ou le QR code ci-dessous.</p>
        <div class="pay-num">07 02 88 62 60</div>
        <div class="info-row">
          <p>Bénéficiaire : <strong>Brou Brou Romaric Cyrille</strong></p>
        </div>
        <div style="margin-top:24px;">
          <img src="images/QRWave.jpg" alt="QR Code Wave" style="width:140px;height:140px;object-fit:contain;border-radius:12px;margin:0 auto;border:1px solid var(--glass-b);">
          <p style="font-size:12px;color:var(--muted);margin-top:10px;">Scanner le QR code Wave</p>
        </div>
      </div>

      <!-- ORANGE MONEY -->
      <div class="pay-card reveal d2">
        <img src="images/OrangeMoney Logo.png" alt="Orange Money">
        <h3>Orange Money</h3>
        <p class="sec-sub" style="margin-bottom:0;">Envoie ton don via Orange Money au numéro suivant.</p>
        <div class="pay-num">07 02 88 62 60</div>
        <div class="info-row">
          <p>Bénéficiaire : <strong>Brou Brou Romaric Cyrille</strong></p>
        </div>
        <div style="margin-top:24px;padding:20px;background:var(--glass);border:1px solid var(--glass-b);border-radius:16px;">
          <i class="bi bi-phone-fill" style="font-size:48px;color:var(--gold);display:block;margin-bottom:8px;"></i>
          <p style="font-size:13px;color:var(--muted);">Compose *144# puis envoie au numéro indiqué</p>
        </div>
      </div>

    </div>

    <!-- Instagram ADN -->
    <div class="reveal" style="text-align:center;margin-top:56px;">
      <p class="sec-sub" style="margin-bottom:20px;">Suis l'ONG Arche de Noé sur Instagram pour rester informé de nos actions :</p>
      <a href="https://www.instagram.com/ong_archedenoe?igsh=eXRpcmg4dXg3N3Mw" class="insta-btn">
        <i class="bi bi-instagram"></i> @ong_archedenoe
      </a>
    </div>
  </div>
</section>

<!-- CTA FINAL -->
<section class="sp sec-dark">
  <div class="container">
    <div class="cta-box reveal">
      <h2>Chaque graine plantée <span class="gold">porte du fruit</span></h2>
      <p>Que tu sèmes 500 F ou 500 000 F, ton don a le même poids aux yeux de Dieu. Merci de faire partie de cette aventure d'amour concret.</p>
      <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="ADN.php" class="btn-o"><i class="bi bi-arrow-left"></i> Retour à l'Arche de Noé</a>
        <a href="semerRI.php" class="btn-g"><i class="bi bi-coin"></i> Semer dans Royal Impact</a>
      </div>
    </div>
  </div>
</section>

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
        <a href="semerRI.php">Semer dans RI</a>
        <a href="biblio.php">Bibliothèque</a>
        <?php require __DIR__ . '/includes/admin-footer-link.php'; ?>
      </nav>
      <p class="footer-copy">© 2024 Royal Impact — Tous droits réservés.</p>
    </div>
  </div>
</footer>

<script>
  window.addEventListener('load', () => setTimeout(() => document.getElementById('pre').classList.add('gone'), 400));

  const sc = document.getElementById('stars');
  for (let i = 0; i < 60; i++) {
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
