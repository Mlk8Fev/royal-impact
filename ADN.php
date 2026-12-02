<?php
declare(strict_types=1);

require __DIR__ . '/includes/news.php';
require __DIR__ . '/includes/news-layout.php';

try {
    $collection = ri_find_post(ri_mysql(), RI_COLLECTION_SLUG);
} catch (RuntimeException $error) {
    error_log('Royal Impact : La Grande Collecte indisponible [' . $error->getCode() . ']');
    $collection = null;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ONG Arche de Noé — Manifester concrètement l'amour de Dieu. Parce qu'aimer c'est agir.">
  <title>ONG Arche de Noé — Royal Impact</title>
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
    .sec-title {
      font-family: var(--disp); font-size: clamp(30px, 4vw, 50px);
      font-weight: 800; line-height: 1.1; letter-spacing: -1px; margin-bottom: 18px;
    }
    .sec-sub { font-size: 16px; color: var(--muted); line-height: 1.8; }

    /* Reveal */
    .reveal { opacity:0; transform:translateY(28px); transition: opacity .7s ease, transform .7s ease; }
    .reveal.on { opacity:1; transform:none; }
    .d1{transition-delay:.1s} .d2{transition-delay:.2s} .d3{transition-delay:.3s} .d4{transition-delay:.4s}

    /* Preloader */
    #pre { position:fixed; inset:0; z-index:9999; background:var(--navy); display:flex; align-items:center; justify-content:center; transition:opacity .5s,visibility .5s; }
    #pre.gone { opacity:0; visibility:hidden; }
    .pre-ring { width:48px; height:48px; border:2px solid rgba(227,184,113,.2); border-top-color:var(--gold); border-radius:50%; animation:spin .85s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }

    /* HERO */
    #hero {
      min-height: 70vh;
      display: flex; align-items: center;
      position: relative; overflow: hidden;
      padding-top: 130px; padding-bottom: 80px;
      background:
        radial-gradient(ellipse 90% 70% at 50% -5%, rgba(34,27,70,.9) 0%, transparent 55%),
        radial-gradient(ellipse 50% 50% at 85% 80%, rgba(227,184,113,.05) 0%, transparent 55%);
    }
    #stars { position:absolute; inset:0; pointer-events:none; }
    .star { position:absolute; width:2px; height:2px; border-radius:50%; background:rgba(238,236,248,.3); animation:twinkle var(--d,3s) var(--dl,0s) ease-in-out infinite alternate; }
    @keyframes twinkle { from{opacity:.1;transform:scale(1)} to{opacity:.8;transform:scale(1.5)} }

    .hero-inner {
      position: relative;
      z-index: 2;
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
      grid-template-areas: "intro media" "actions media";
      column-gap: clamp(28px, 5vw, 64px);
      align-items: center;
    }
    .hero-text { grid-area: intro; align-self: end; }
    .hero-vis, .hero-featured { grid-area: media; }
    .hero-badge { display:inline-flex; align-items:center; gap:9px; background:var(--gold-dim); border:1px solid var(--gold-b); border-radius:100px; padding:8px 18px; font-size:12px; font-weight:600; color:var(--gold); letter-spacing:.08em; margin-bottom:24px; }
    .hero-badge::before { content:''; width:6px; height:6px; background:var(--gold); border-radius:50%; animation:pdot 2s ease-in-out infinite; }
    @keyframes pdot { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(1.6)} }
    .hero-h1 { font-family:var(--disp); font-size:clamp(36px,5vw,64px); font-weight:800; line-height:1.07; letter-spacing:-2px; margin-bottom:18px; }
    .hero-h1 .hi { color:var(--gold); text-shadow:0 0 40px rgba(227,184,113,.35); }
    .hero-sub { font-size:17px; color:var(--muted); line-height:1.75; margin-bottom:36px; }
    .hero-vis { position:relative; }
    .hero-featured { min-width: 0; }
    .hero-featured .news-card { border-color: var(--gold-b); }
    .hero-featured-label {
      margin-bottom: 0.65rem;
      color: var(--gold);
      font-size: 0.87rem;
      font-weight: 700;
    }
    @media (min-width: 621px) {
      .hero-featured .news-feed .news-card {
        grid-template-columns: minmax(0, 34%) minmax(0, 1fr);
      }
    }
    .hero-frame { position:relative; border-radius:var(--r-l); overflow:hidden; }
    .hero-frame::after { content:''; position:absolute; inset:0; border:1px solid var(--gold-b); border-radius:var(--r-l); pointer-events:none; z-index:2; }
    .hero-frame::before { content:''; position:absolute; inset:0; background:linear-gradient(160deg,transparent 50%,rgba(9,9,26,.6) 100%); z-index:1; pointer-events:none; }
    .hero-frame img { width:100%; height:420px; object-fit:cover; border-radius:var(--r-l); display:block; }
    .btn-g { display:inline-flex; align-items:center; gap:8px; background:var(--gold); color:var(--navy); font-family:var(--disp); font-weight:700; font-size:15px; padding:14px 30px; border-radius:100px; transition:all .3s; }
    .btn-g:hover { background:var(--gold-light); transform:translateY(-2px); box-shadow:0 14px 36px rgba(227,184,113,.35); }
    .btn-o { display:inline-flex; align-items:center; gap:8px; background:transparent; color:var(--text); font-family:var(--disp); font-weight:600; font-size:15px; padding:13px 28px; border-radius:100px; border:1px solid var(--glass-b); transition:all .3s; }
    .btn-o:hover { border-color:var(--gold-b); color:var(--gold); }
    .hero-actions { grid-area:actions; align-self:start; display:flex; gap:14px; flex-wrap:wrap; }

    /* GLASS CARD */
    .card {
      background: var(--glass);
      border: 1px solid var(--glass-b);
      border-radius: var(--r-l);
      padding: 36px 32px;
      transition: border-color .3s, transform .3s, box-shadow .3s;
      position: relative; overflow: hidden;
    }
    .card::before { content:''; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,transparent,var(--gold),transparent); opacity:0; transition:opacity .3s; }
    .card:hover { border-color:var(--gold-b); transform:translateY(-4px); box-shadow:0 24px 48px rgba(0,0,0,.3); }
    .card:hover::before { opacity:1; }

    /* 2-col grid */
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:24px; }
    .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }

    /* Section dividers */
    .sec-dark  { background:var(--navy); }
    .sec-dark2 { background:var(--navy-2); border-top:1px solid var(--glass-b); border-bottom:1px solid var(--glass-b); }

    /* Testimonials */
    .test-card { background:var(--glass); border:1px solid var(--glass-b); border-radius:var(--r-l); padding:32px; transition:border-color .3s,transform .3s; }
    .test-card:hover { border-color:var(--gold-b); transform:translateY(-4px); }
    .test-card .quote { font-size:40px; font-family:var(--disp); color:var(--gold); line-height:1; margin-bottom:12px; }
    .test-card p { font-size:15px; color:var(--muted); line-height:1.8; margin-bottom:20px; font-style:italic; }
    .test-card .author { font-size:14px; font-weight:600; color:var(--text); }

    /* Activity card */
    .activity-grid { display:grid; grid-template-columns:1fr 1fr; gap:32px; align-items:center; }
    .activity-img { border-radius:var(--r-l); overflow:hidden; }
    .activity-img img { width:100%; height:340px; object-fit:cover; display:block; border-radius:var(--r-l); }

    /* Feature icon */
    .feat-icon { width:48px; height:48px; border-radius:14px; background:var(--gold-dim); border:1px solid var(--gold-b); display:flex; align-items:center; justify-content:center; font-size:22px; color:var(--gold); margin-bottom:18px; }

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

    /* CTA section */
    .cta-box { background:linear-gradient(135deg, rgba(34,27,70,.8), rgba(227,184,113,.06)); border:1px solid var(--gold-b); border-radius:var(--r-l); padding:56px 48px; text-align:center; }
    .cta-box h2 { font-family:var(--disp); font-size:clamp(28px,3.5vw,44px); font-weight:800; margin-bottom:16px; }
    .cta-box p { color:var(--muted); font-size:17px; margin-bottom:36px; }

    /* Responsive */
    @media(max-width:900px) {
      .hero-inner {
        grid-template-columns: minmax(0, 1fr);
        grid-template-areas: "intro" "actions" "media";
        gap: 24px;
      }
      .hero-inner:has(.hero-featured) {
        grid-template-areas: "intro" "media" "actions";
      }
      .hero-sub { margin-bottom: 0; }
      .hero-frame img { height:320px; }
      .grid-2 { grid-template-columns:1fr; }
      .grid-3 { grid-template-columns:1fr; }
      .activity-grid { grid-template-columns:1fr; }
      .cta-box { padding:40px 24px; }
    }
    @media (max-width: 620px) {
      .hero-featured .news-feed .news-card-picture img { height: 10rem; }
    }
    @media(max-width:560px) {
      .hero-actions { flex-direction:column; }
      .btn-g,.btn-o { width:100%; justify-content:center; }
    }
  </style>
  <link rel="stylesheet" href="css/royal-impact.css?v=2">
  <link rel="stylesheet" href="css/actualites.css">
  <link rel="stylesheet" href="css/navigation.css?v=2">
  <script src="js/navigation.js" defer></script>
</head>
<body>

<!-- Preloader -->
<div id="pre"><div class="pre-ring"></div></div>

<?php require __DIR__ . '/includes/site-navigation.php'; ?>

<!-- HERO -->
<section id="hero">
  <div id="stars"></div>
  <div class="container">
    <div class="hero-inner">
      <div class="hero-text">
        <div class="hero-badge">Parce qu'aimer c'est agir</div>
        <h1 class="hero-h1">ONG<br><span class="hi">Arche de Noé</span></h1>
        <p class="hero-sub">Manifester concrètement l'amour de Dieu et prouver à ceux qui sont dans le besoin que la main de Dieu n'est pas trop courte pour agir dans leur vie.</p>
      </div>
      <?php if ($collection): ?>
      <div class="hero-featured">
        <p class="hero-featured-label">Appel urgent aux dons</p>
        <div class="news-feed">
          <?php ri_post_card($collection, true, true); ?>
        </div>
      </div>
      <?php else: ?>
      <div class="hero-vis reveal">
        <div class="hero-frame">
          <img src="images/CRC1.jpg" alt="Arche de Noé — Action caritative">
        </div>
      </div>
      <?php endif ?>
      <div class="hero-actions">
        <a href="fairedon.php" class="btn-g"><i class="bi bi-heart-fill"></i> Faire un Don</a>
        <a href="#contexte" class="btn-o">En savoir plus <i class="bi bi-arrow-down"></i></a>
      </div>
    </div>
  </div>
</section>

<!-- CONTEXTE & VISION -->
<section id="contexte" class="sp sec-dark">
  <div class="container">
    <div style="text-align:center;margin-bottom:56px;" class="reveal">
      <span class="tag"><i class="bi bi-info-circle-fill"></i> Notre Mission</span>
      <h2 class="sec-title">Contexte &amp; <span class="gold">Vision</span></h2>
    </div>
    <div class="grid-2">
      <div class="card reveal d1">
        <div class="feat-icon"><i class="bi bi-globe2"></i></div>
        <h3 style="font-family:var(--disp);font-size:22px;font-weight:700;margin-bottom:14px;">Contexte et Problématique</h3>
        <p class="sec-sub">Dans le monde actuel, beaucoup de gens croient que l'amour est devenu un vain mot, dénué de sens et d'impact tangible. La foi en Dieu est souvent mise à l'épreuve. Face à la détresse et à la misère omniprésentes, l'évangile, bien qu'essentiel, ne suffit pas toujours seul à soulager les souffrances. C'est dans ce contexte que s'illustre l'ONG Arche de Noé — apporter à la fois l'évangile et un soutien matériel concret.</p>
      </div>
      <div class="card reveal d2">
        <div class="feat-icon"><i class="bi bi-eye-fill"></i></div>
        <h3 style="font-family:var(--disp);font-size:22px;font-weight:700;margin-bottom:14px;">Vision &amp; Mission de l'ADN</h3>
        <p class="sec-sub" style="margin-bottom:16px;">Depuis sa création, l'Arche de Noé (ADN) s'est donnée pour mission de manifester concrètement l'amour de Dieu et de prouver à ceux qui sont dans le besoin que la main de Dieu n'est pas trop courte pour agir dans leur vie.</p>
        <p class="sec-sub">À travers nos actions, nous réalisons des missions variées : dons, aides financières et soutien matériel pour ceux qui en ont besoin.</p>
      </div>
    </div>
  </div>
</section>

<!-- IMPACT & ACTIVITÉ -->
<section class="sp sec-dark2">
  <div class="container">
    <div style="text-align:center;margin-bottom:56px;" class="reveal">
      <span class="tag"><i class="bi bi-stars"></i> Ce que nous faisons</span>
      <h2 class="sec-title">Impact &amp; <span class="gold">Réalisations</span></h2>
    </div>

    <!-- Impact text -->
    <div class="card reveal" style="margin-bottom:24px;">
      <p class="sec-sub" style="font-size:17px;">Le plus important pour notre organisation est d'aider le maximum de personnes selon notre capacité. En effet, quelle plus belle preuve d'amour en tant que chrétien pour notre prochain que d'apporter aide et soutien à ceux qui en ont besoin ? Nos dévouements et nos efforts ont permis d'aider de nombreuses personnes. Chaque histoire que nous partageons ici est un témoignage vivant de l'impact positif que notre organisation a eu sur la vie de ceux que nous avons touchés.</p>
    </div>

    <!-- Activité récente -->
    <div class="card reveal" style="margin-top:16px;">
      <div class="activity-grid">
        <div>
          <span class="tag"><i class="bi bi-calendar-event-fill"></i> Août 2023</span>
          <h3 style="font-family:var(--disp);font-size:26px;font-weight:700;margin-bottom:16px;">« Orphelins, mais pas seuls »</h3>
          <p class="sec-sub" style="margin-bottom:18px;">Notre activité caritative du mois d'Août 2023 nous a conduits à visiter deux orphelinats :</p>
          <ul style="display:flex;flex-direction:column;gap:12px;">
            <li style="display:flex;align-items:flex-start;gap:12px;color:var(--muted);font-size:15px;">
              <i class="bi bi-check-circle-fill" style="color:var(--gold);margin-top:3px;flex-shrink:0;"></i>
              Le <strong style="color:var(--text);">02 Août 2023</strong> au centre Oméga de Grand-Bassam.
            </li>
            <li style="display:flex;align-items:flex-start;gap:12px;color:var(--muted);font-size:15px;">
              <i class="bi bi-check-circle-fill" style="color:var(--gold);margin-top:3px;flex-shrink:0;"></i>
              Le <strong style="color:var(--text);">04 Août 2023</strong>, fin de notre action caritative à Bingerville.
            </li>
          </ul>
        </div>
        <div class="activity-img">
          <img src="images/CRC1.jpg" alt="Activité caritative — Orphelins, mais pas seuls">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TÉMOIGNAGES -->
<section class="sp sec-dark">
  <div class="container">
    <div style="text-align:center;margin-bottom:56px;" class="reveal">
      <span class="tag"><i class="bi bi-chat-quote-fill"></i> Ils témoignent</span>
      <h2 class="sec-title">Des Vies <span class="gold">Transformées</span></h2>
      <p class="sec-sub" style="margin:0 auto;text-align:center;">Chaque témoignage est la preuve vivante que l'amour de Dieu agit concrètement à travers votre générosité.</p>
    </div>
    <div class="grid-3">

      <div class="test-card reveal d1">
        <div class="quote">&ldquo;</div>
        <p>Tout d'abord, je tiens à remercier chaleureusement la famille Royal Impact et l'ONG Arche de Noé. Sans leur aide, j'aurais probablement encore perdu une année de plus. Après avoir obtenu mon bac en 2020, mes parents n'avaient plus les moyens de financer mes études. Ainsi, j'ai pu avoir une aide de 60 000 F CFA, afin de compléter mon inscription. Je suis infiniment reconnaissante pour ce soutien. Que Dieu vous bénisse pour votre générosité.</p>
        <div class="author"><i class="bi bi-person-fill" style="color:var(--gold);margin-right:6px;"></i>Dera</div>
      </div>

      <div class="test-card reveal d2">
        <div class="quote">&ldquo;</div>
        <p>Depuis quelque temps, je traversais des difficultés sur tous les plans : mental, physique, financier. Dans cette période de troubles, je me suis tourné vers mon responsable qui m'a dirigé vers l'ONG Arche De Noé. À ma grande surprise, j'ai reçu un soutien incroyable — non seulement mental, mais aussi une aide financière significative qui m'a permis de régler certains besoins et de passer un concours. Je tiens vraiment à remercier l'ONG de m'avoir épaulé.</p>
        <div class="author"><i class="bi bi-person-fill" style="color:var(--gold);margin-right:6px;"></i>Anonyme</div>
      </div>

      <div class="test-card reveal d3">
        <div class="quote">&ldquo;</div>
        <p>Nous étions confrontés à quelques soucis qui nous mettaient dans une position assez compliquée. À la suite de difficultés financières, ma famille et moi nous sommes retrouvés sans maison pendant un certain temps. Bien qu'ayant amassé un peu d'argent, les fonds étaient insuffisants. Après avoir sollicité l'ONG qui a répondu favorablement à notre requête, nous avons pu régler notre problème.</p>
        <div class="author"><i class="bi bi-person-fill" style="color:var(--gold);margin-right:6px;"></i>Anonyme</div>
      </div>

    </div>

    <!-- CTA -->
    <div class="cta-box reveal" style="margin-top:56px;">
      <h2>Rejoins le mouvement <span class="gold">d'amour concret</span></h2>
      <p>Chaque sème que tu fais permet de changer une vie. Ensemble, montrons que la main de Dieu n'est pas trop courte.</p>
      <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
        <a href="fairedon.php" class="btn-g"><i class="bi bi-heart-fill"></i> Faire un Don</a>
        <a href="semerRI.php" class="btn-o"><i class="bi bi-coin"></i> Semer dans Royal Impact</a>
      </div>
    </div>

  </div>
</section>

<!-- FOOTER -->
<footer id="footer">
  <div class="container">
    <div class="footer-row">
      <div class="footer-logo">
        <img src="images/1blanc.png" alt="Royal Impact">
        <b>Royal Impact</b>
      </div>
      <nav class="footer-nav">
        <a href="index.php">Accueil</a>
        <a href="index.php#projects">Projets</a>
        <a href="ADN.php">Arche de Noé</a>
        <a href="fairedon.php">Faire un Don</a>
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
