<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FAQ | The Intellectual Summit</title>
  <meta name="description" content="Frequently asked questions about The Intellectual Summit, the three programme tracks, and the next Summit.">
  <meta name="theme-color" content="#1b2a4a">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="The Intellectual Summit">
  <meta property="og:title" content="FAQ | The Intellectual Summit">
  <meta property="og:description" content="Frequently asked questions about The Intellectual Summit, the three programme tracks, and the next Summit.">
  <link rel="canonical" href="/faq">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/responsive.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <?php tis_render_header('faq'); ?>
  <main id="main">
    <section class="hero hero-page">
      <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="/">Home</a> <span aria-hidden="true">/</span> <span>FAQ</span></nav>
        <span class="eyebrow">FAQ</span>
        <h1>Answers before you reserve.</h1>
        <p class="lead">The questions people ask most about the platform and the next Summit.</p>
      </div>
    </section>

    <section class="section section-white">
      <div class="container container-narrow">
        <div class="faq-list">
          <details class="faq reveal">
            <summary>What is The Intellectual Summit?</summary>
            <div class="faq-body"><p>The Intellectual Summit  trains young people to think clearly, speak with conviction, and lead beyond their immediate circle. It began as a single webinar and has grown into a full platform of talks, workshops, and a yearly gathering.</p></div>
          </details>
          <details class="faq reveal">
            <summary>Who is it for?</summary>
            <div class="faq-body"><p>It is built for young people who refuse to think small: students, young professionals, and the mentors who work with them. If you are ready to lead rather than observe, the room is designed for you.</p></div>
          </details>
          <details class="faq reveal">
            <summary>When and where is the next Summit?</summary>
            <div class="faq-body"><p>The date and venue for the next Summit will be announced soon. It will be an in person event running across a single day. Use the contact form to be notified as soon as details and tickets are released.</p></div>
          </details>
          <details class="faq reveal">
            <summary>What happens on the day?</summary>
            <div class="faq-body"><p>A single day of talks, mentorship, and conversation, structured around the three outcomes TIS is built on: purpose, voice, and reach. A general networking session is included for everyone attending.</p></div>
          </details>
          <details class="faq reveal">
            <summary>What access tiers are available?</summary>
            <div class="faq-body"><p>Three: Regular, VIP, and VVIP Special Session. Regular includes event access, a TIS curated food pack, a branded lanyard, and a welcome drink. VIP includes everything in Regular, plus a TIS T-shirt, souvenir item, reserved seating, and branded items. VVIP includes everything in VIP, plus a closed-door session with speakers, front row VVIP seating, a certificate, a professional photo session, and an exclusive gift pack.</p></div>
          </details>
          <details class="faq reveal">
            <summary>Is seating limited?</summary>
            <div class="faq-body"><p>Yes. Seating is limited across all three tiers, which is why tickets are booked in advance rather than at the door. Tickets open once the date is announced.</p></div>
          </details>
          <details class="faq reveal">
            <summary>Do I need public speaking experience to attend?</summary>
            <div class="faq-body"><p>No. The Voice track exists precisely because most people have not been trained to speak. Sessions are practical and are run in front of a real room so you can practise rather than only listen.</p></div>
          </details>
          <details class="faq reveal">
            <summary>What should I bring or prepare?</summary>
            <div class="faq-body"><p>Bring a question you genuinely want answered, and if you plan to speak, an idea you are prepared to defend. The sessions are structured around participation.</p></div>
          </details>
          <details class="faq reveal">
            <summary>Is the Summit only for people in Okada or Lagos?</summary>
            <div class="faq-body"><p>The platform is Lagos born and the 2026 gathering was held in Okada, but the standard TIS works to is deliberately global. Anyone able to attend in person on the day is welcome.</p></div>
          </details>
          <details class="faq reveal">
            <summary>How do I reserve a seat or ask a question?</summary>
            <div class="faq-body"><p>Tickets for the next Summit open once the date is announced. Until then, send the enquiry form on the contact page with the tier you are considering and we will notify you when tickets open. You can ask any question through the same form.</p></div>
          </details>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-inner">
            <div>
              <span class="eyebrow">Next step</span>
              <h2>Still have a question?</h2>
              <p class="lead">Send it through the enquiry form and include the tier you are considering.</p>
            </div>
            <div class="btn-row" style="flex-direction:column;align-items:stretch">
              <a class="btn btn-primary btn-block" href="/contact">Ask a question <span class="arrow" aria-hidden="true">&rarr;</span></a>
              <a class="btn btn-outline btn-block" href="/summit#tiers">See the tiers</a>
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
