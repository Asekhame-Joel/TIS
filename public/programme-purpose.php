<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Purpose — Clarity of direction | The Intellectual Summit</title>
  <meta name="description" content="Guided sessions that help young people name what they actually want, instead of borrowing someone else's definition of success.">
  <meta name="theme-color" content="#1b2a4a">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="The Intellectual Summit">
  <meta property="og:title" content="Purpose — Clarity of direction | The Intellectual Summit">
  <meta property="og:description" content="Guided sessions that help young people name what they actually want, instead of borrowing someone else's definition of success.">
  <link rel="canonical" href="/programme-purpose">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/responsive.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <?php tis_render_header('programmes'); ?>
  <main id="main">
    <section class="hero hero-page">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span aria-hidden="true">/</span> <span>Purpose</span></nav>
        <span class="eyebrow">Programme &middot; Purpose</span>
        <h1>Clarity of direction</h1>
        <p class="lead">Guided sessions that help young people name what they actually want, instead of borrowing someone else's definition of success.</p>
      </div>
    </section>

    <section class="section section-white">
      <div class="container split">
        <div class="reveal">
          <span class="eyebrow">What it is</span>
          <h2>Purpose: why it exists</h2>
          <p>Purpose is the first track at The Intellectual Summit because everything else depends on it. A young person who cannot say what they want will spend years working hard in a direction someone else chose for them.</p>
          <p>The Purpose track uses guided sessions and honest conversation rather than motivational speaking. Participants are asked to put words to their own ambition, examine where that ambition came from, and test whether it still holds when it is said out loud in a room of peers.</p><p>Sessions are structured, not open-ended. Each one moves from reflection, to articulation, to a written direction the participant can return to after the room empties.</p>
        </div>
        <div class="reveal reveal-delay-1">
          <div class="card">
            <div class="icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polygon points="16 8 14 14 8 16 10 10 16 8"/></svg></div>
            <h3>What you get</h3>
            <ul class="check-list" style="margin-top:1rem"><li>Name your own definition of success rather than inheriting one</li><li>Separate genuine ambition from borrowed expectation</li><li>Leave with a written statement of direction you can revisit</li><li>Practise saying what you want in front of people who will ask why</li></ul>
            <div class="card-foot"><a class="btn btn-primary btn-block" href="<?= tis_cta_href() ?>"><?= tis_cta_label('Reserve a seat') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-cream">
      <div class="container container-narrow" style="text-align:center">
        <span class="eyebrow" style="justify-content:center">Who it is for</span>
        <p class="highlight" style="border-left:0;border-top:3px solid var(--gold);padding:1.25rem 0 0">Students and young professionals who feel capable but undirected, and anyone about to make a decision about study, work or leadership.</p>
      </div>
    </section>

    <section class="section section-white">
      <div class="container">
        <div class="section-head reveal"><span class="eyebrow">Also at TIS</span><h2>The other two tracks.</h2></div>
        <div class="grid grid-2">
          <article class="card reveal">
            <div class="icon-badge blue" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><line x1="12" y1="18" x2="12" y2="21"/></svg></div>
            <span class="card-tag">Voice</span>
            <h3>The courage to speak</h3>
            <p>Practical public speaking and communication training, tested in front of a real room, not a mirror.</p>
            <div class="card-foot"><a class="btn btn-ghost" href="/programme-voice">Explore Voice <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </article>
          <article class="card reveal">
            <div class="icon-badge teal" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18a15 15 0 0 1 0-18"/></svg></div>
            <span class="card-tag">Reach</span>
            <h3>A wider standard</h3>
            <p>Exposure to ideas, mentors, and conversations that stretch ambition past the local and toward the global.</p>
            <div class="card-foot"><a class="btn btn-ghost" href="/programme-reach">Explore Reach <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-inner">
            <div>
              <span class="eyebrow">Next step</span>
              <h2>Ready to work on purpose?</h2>
              <p class="lead">The next Summit runs all three tracks in one day, in one hall. Date and venue to be announced.</p>
            </div>
            <div class="btn-row" style="flex-direction:column;align-items:stretch">
              <a class="btn btn-primary btn-block" href="<?= tis_cta_href() ?>"><?= tis_cta_label('Reserve a seat') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
              <a class="btn btn-outline btn-block" href="/contact">Ask a question</a>
            </div>
          </div>
        </div>
      </div>
    </section>


  </main>

  <?php tis_render_footer(); ?>

  <script src="<?= tis_asset('/assets/js/main.js') ?>"></script>
</body>
</html>
