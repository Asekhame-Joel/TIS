<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Our Process | The Intellectual Summit</title>
  <meta name="description" content="How attending The Intellectual Summit works, from discovering the platform and choosing a tier to the day itself.">
  <meta name="theme-color" content="#1b2a4a">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="The Intellectual Summit">
  <meta property="og:title" content="Our Process | The Intellectual Summit">
  <meta property="og:description" content="How attending The Intellectual Summit works, from discovering the platform and choosing a tier to the day itself.">
  <link rel="canonical" href="/process">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/responsive.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <?php tis_render_header('process'); ?>
  <main id="main">
    <section class="hero hero-page">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span aria-hidden="true">/</span> <span>Process</span></nav>
        <span class="eyebrow">Our process</span>
        <h1>From first look to a seat in the hall.</h1>
        <p class="lead">A clear path through the platform, ending with one day in the hall at the next Summit.</p>
      </div>
    </section>

    <section class="section section-white">
      <div class="container">
        <div class="steps">
          <div class="step reveal"><h3>Discover the platform</h3><p>Read what TIS is built to do and which of the three tracks, Purpose, Voice or Reach, speaks to where you are right now.</p></div>
          <div class="step reveal"><h3>Choose your ticket package</h3><p>Regular, VIP, or VVIP Special Session, each with a distinct Summit experience.</p></div>
          <div class="step reveal"><h3>Reserve your seat</h3><p>Tickets open once the date is announced. Seating is limited across all three tiers, so a seat is confirmed by payment rather than at the door.</p></div>
          <div class="step reveal"><h3>Prepare before the day</h3><p>Come with a question you actually want answered and, if you intend to speak, an idea you are willing to defend. The sessions reward preparation.</p></div>
          <div class="step reveal"><h3>Attend the Summit</h3><p>One day in person: talks, mentorship and conversation, with a general networking session for everyone attending.</p></div>
          <div class="step reveal"><h3>Keep building afterwards</h3><p>Leave with a direction you can write down, a voice you have tested in public, and people you met in the room. Relevance is built, not given.</p></div>
        </div>
      </div>
    </section>

    <section class="section section-cream">
      <div class="container split">
        <div class="reveal">
          <span class="eyebrow">On the day</span>
          <h2>How a Summit day is structured.</h2>
          <p>A single day of talks, mentorship, and conversation. The three outcomes, purpose, voice and reach, run through the programme rather than sitting in separate boxes.</p>
          <p>Regular includes event access, a TIS curated food pack, a branded lanyard, and a welcome drink. VIP includes everything in Regular, plus a TIS T-shirt, souvenir item, reserved seating, and branded items. VVIP includes everything in VIP, plus the exclusive closed-door speaker session, front row seating, a certificate, professional photos, and an exclusive gift pack.</p>
        </div>
        <div class="reveal reveal-delay-1">
          <div class="card">
            <h3>Event essentials</h3>
            <dl class="fact-list">
              <div class="fact"><dt>Date</dt><dd>To be announced</dd></div>
              <div class="fact"><dt>Venue</dt><dd>To be announced</dd></div>
              <div class="fact"><dt>Format</dt><dd>In person, one day</dd></div>
              <div class="fact"><dt>Seating</dt><dd>Limited, three tiers</dd></div>
            </dl>
            <div class="card-foot"><a class="btn btn-primary btn-block" href="<?= tis_cta_href() ?>"><?= tis_cta_label('Reserve a seat') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-inner">
            <div>
              <span class="eyebrow">Next step</span>
              <h2>Start at step one.</h2>
              <p class="lead">Read what the platform is built to do, then choose the tier that matches how deep you want to go.</p>
            </div>
            <div class="btn-row" style="flex-direction:column;align-items:stretch">
              <a class="btn btn-primary btn-block" href="/programmes">Explore the programmes <span class="arrow" aria-hidden="true">&rarr;</span></a>
              <a class="btn btn-outline btn-block" href="/summit">Event details</a>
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
