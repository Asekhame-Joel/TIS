<?php
declare(strict_types=1);
require __DIR__ . '/_bootstrap.php';
$homeTiers = tis_ticket_tiers();
$salesOpen = tis_ticket_sales_open();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>The Intellectual Summit | Global Relevance</title>
  <meta name="description" content="A Platform training young people to think clearly, speak with conviction and lead beyond their circle. The next Summit is coming: date and venue to be announced.">
  <meta name="theme-color" content="#1b2a4a">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="The Intellectual Summit">
  <meta property="og:title" content="The Intellectual Summit | Global Relevance">
  <meta property="og:description" content="A Platform training young people to think clearly, speak with conviction and lead beyond their circle. The next Summit is coming: date and venue to be announced.">
  <link rel="canonical" href="/">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= tis_asset('/assets/css/responsive.css') ?>">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <?php tis_render_header('home'); ?>
  <main id="main">
    <section class="hero hero-home">
      <div class="container hero-inner">
        <div>
          <span class="eyebrow">The next Summit &middot; Coming soon</span>
          <h1>Global <em>Relevance</em></h1>
          <p class="lead">The Intellectual Summit  trains young people to think clearly, speak with conviction, and lead beyond their immediate circle. One local room. A global standard.</p>
          <div class="btn-row" style="margin-top:2rem">
            <a class="btn btn-primary" href="<?= tis_cta_href() ?>"><?= tis_cta_label('Reserve a seat') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
            <a class="btn btn-outline" href="/programmes">What we build</a>
          </div>
          <div class="hero-meta">
            <span>Date to be announced</span><span>Venue to be announced</span><span>In person, one day</span>
          </div>
        </div>
        <aside class="hero-flyer-card reveal" aria-label="Speakers from The Intellectual Summit 2026">
          <figure class="hero-flyer-frame">
            <img
              src="<?= tis_asset('/assets/images/summit-2026-lineup.webp') ?>"
              alt="Speakers and panelists from The Intellectual Summit 2026: Victory Ashaka, Dr Harmony U. Ibezim, Divine M. Chukwuemeka, King Ken, Osuchukwu K. Obiagboso and convener Unique Epunam."
              width="1200"
              height="1500"
              fetchpriority="high"
              decoding="async"
            >
            <figcaption class="hero-flyer-badge">Summit 2026 &middot; Past edition</figcaption>
          </figure>
          <a class="btn btn-primary btn-block hero-flyer-cta" href="/summit#tiers">Explore ticket packages <span aria-hidden="true">&#8594;</span></a>
        </aside>
      </div>
    </section>

    <div class="marquee" aria-hidden="true">
      <div class="marquee-track">
        <span>Global Relevance</span><span>The Intellectual Summit</span><span>Global Relevance</span><span>The Intellectual Summit</span>
        <span>Global Relevance</span><span>The Intellectual Summit</span><span>Global Relevance</span><span>The Intellectual Summit</span>
      </div>
    </div>

    <section class="section section-white">
      <div class="container split">
        <div class="reveal">
          <span class="eyebrow">About TIS</span>
          <h2>Built for young people who refuse to think small.</h2>
          <p>The Intellectual Summit exists so that a young person's postcode does not decide the size of their ambition. We bring structured mentorship, public speaking practice, and honest conversation about purpose to a generation ready to lead, not just observe.</p>
          <p>What began as a single webinar has grown into a full platform: talks, workshops, and a yearly gathering that draws students, young professionals, and mentors into one room to think together.</p>
          <div class="btn-row" style="margin-top:1.75rem"><a class="btn btn-outline" href="/about">More about the platform</a></div>
        </div>
        <div class="reveal reveal-delay-1">
          <p class="highlight">Relevance is not given. It is built, one clear idea and one honest room at a time.</p>
          <p style="margin-top:1.25rem;font-weight:700;color:var(--ink)">Dr Jochebed Emuveyan</p>
          <p style="margin-top:-0.9rem;font-size:0.9rem;color:var(--muted)">Founder, The Intellectual Summit</p>
          <div class="pill-row" style="margin-top:2rem">
            <span class="pill">Structured mentorship</span>
            <span class="pill">Public speaking practice</span>
            <span class="pill">Honest conversation</span>
            <span class="pill">Yearly gathering</span>
          </div>
        </div>
      </div>
    </section>

    <section class="section section-cream">
      <div class="container">
        <div class="section-head center reveal">
          <span class="eyebrow">What we build</span>
          <h2>Three things every session is designed to leave behind.</h2>
          <p class="lead">Every talk, workshop, and mentorship track at TIS is built around these outcomes.</p>
        </div>
        <div class="grid grid-3">
          <article class="card reveal reveal-delay-0">
            <div class="icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polygon points="16 8 14 14 8 16 10 10 16 8"/></svg></div>
            <span class="card-tag">Purpose</span>
            <h3>Clarity of direction</h3>
            <p>Guided sessions that help young people name what they actually want, instead of borrowing someone else's definition of success.</p>
            <div class="card-foot"><a class="btn btn-ghost" href="/programme-purpose">Explore Purpose <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </article>
          <article class="card reveal reveal-delay-1">
            <div class="icon-badge blue" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><line x1="12" y1="18" x2="12" y2="21"/></svg></div>
            <span class="card-tag">Voice</span>
            <h3>The courage to speak</h3>
            <p>Practical public speaking and communication training, tested in front of a real room, not a mirror.</p>
            <div class="card-foot"><a class="btn btn-ghost" href="/programme-voice">Explore Voice <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </article>
          <article class="card reveal reveal-delay-2">
            <div class="icon-badge teal" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18a15 15 0 0 1 0-18"/></svg></div>
            <span class="card-tag">Reach</span>
            <h3>A wider standard</h3>
            <p>Exposure to ideas, mentors, and conversations that stretch ambition past the local and toward the global.</p>
            <div class="card-foot"><a class="btn btn-ghost" href="/programme-reach">Explore Reach <span class="arrow" aria-hidden="true">&rarr;</span></a></div>
          </article>
        </div>
        <div style="text-align:center;margin-top:2.5rem"><a class="btn btn-navy" href="/programmes">See all programmes</a></div>
      </div>
    </section>

    <section class="section section-white">
      <div class="container">
        <div class="section-head reveal">
          <span class="eyebrow">Why choose TIS</span>
          <h2>A room built to change how you think, speak and aim.</h2>
          <p class="lead">The reasons young people and mentors keep coming back to the platform.</p>
        </div>
        <div class="grid grid-3">
          <article class="card reveal reveal-delay-0">
            <div class="icon-badge" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4"/></svg></div>
            <h3>Outcome led, not motivation led</h3>
            <p>Every talk, workshop and mentorship track is built around three outcomes: purpose, voice and reach. Sessions are designed to leave something behind, not just a good feeling.</p>
          </article>
          <article class="card reveal reveal-delay-1">
            <div class="icon-badge blue" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.2"/><path d="M3 20a6 6 0 0 1 12 0"/><path d="M16 5.5a3 3 0 0 1 0 5.8M17 20a6 6 0 0 0-2-4.4"/></svg></div>
            <h3>One room, mixed generations</h3>
            <p>Students, young professionals and mentors sit in the same room. The conversation is not filtered through a stage; it happens between people who need each other.</p>
          </article>
          <article class="card reveal reveal-delay-2">
            <div class="icon-badge teal" aria-hidden="true"><svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0 0 14 0"/><line x1="12" y1="18" x2="12" y2="21"/></svg></div>
            <h3>Practice in front of a real audience</h3>
            <p>Public speaking is trained where it counts, in front of a live room, with feedback that is honest enough to be useful.</p>
          </article>
        </div>
        <div style="text-align:center;margin-top:2.5rem"><a class="btn btn-outline" href="/why-us">All the reasons to attend</a></div>
      </div>
    </section>

    <section class="section section-navy">
      <div class="container">
        <div class="section-head center reveal">
          <span class="eyebrow">How it works</span>
          <h2>From first look to a seat in the hall.</h2>
          <p class="lead">A short, clear path to the next Summit.</p>
        </div>
        <div class="grid grid-3" style="gap:1.75rem">
          <div class="reveal reveal-delay-0">
            <span class="eyebrow">Step 01</span>
            <h3 style="font-size:1.2rem">Discover the platform</h3>
            <p>Read what TIS is built to do and which of the three tracks, Purpose, Voice or Reach, speaks to where you are right now.</p>
          </div>
          <div class="reveal reveal-delay-1">
            <span class="eyebrow">Step 02</span>
            <h3 style="font-size:1.2rem">Choose your access tier</h3>
            <p>Regular, VIP, or VVIP, with a carefully selected package for every attendee.</p>
          </div>
          <div class="reveal reveal-delay-2">
            <span class="eyebrow">Step 03</span>
            <h3 style="font-size:1.2rem">Reserve your seat</h3>
            <p>Seating is limited across all three tiers. Tickets open once the date is announced, and a seat is confirmed by payment rather than at the door.</p>
          </div>
        </div>
        <div style="text-align:center;margin-top:2.75rem"><a class="btn btn-outline" href="/process">See the full process</a></div>
      </div>
    </section>

    <section class="section section-cream" id="event">
      <div class="container">
        <div class="section-head center reveal">
          <span class="eyebrow">Upcoming main event</span>
          <h2>The next Intellectual Summit is coming.</h2>
          <p class="lead">Date and venue to be announced. Here is what each ticket package includes, so you can decide before tickets open.</p>
        </div>
        <div class="home-ticket-showcase reveal" aria-label="Summit ticket options">
          <div class="home-tier-grid">
            <article class="home-tier-card home-tier-standard reveal reveal-delay-0" aria-labelledby="home-standard-title">
        
              <div class="home-tier-card-body">
                <span class="home-tier-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="home-tier-kicker">Essential admission</span>
                <h3 id="home-standard-title"><?= htmlspecialchars((string) $homeTiers['standard']['label']) ?></h3>
                <p>Your essential Summit package, including a welcome drink.</p>
                <ul class="home-tier-benefits"><li>Event access</li><li>TIS curated food pack</li><li>Branded lanyard</li><li>Welcome drink on arrival</li><li>Certificate of participation</li></ul>
              </div>
              <footer class="home-tier-card-footer">
<?php if ($salesOpen): ?>
                <span class="home-ticket-price-label"></span>
                <p class="home-ticket-price"><span>NGN</span><strong><?= number_format(((int) $homeTiers['standard']['ticket_price_kobo']) / 100, 0) ?></strong></p>
                <small>Per attendee · checkout charges shown before payment</small>
<?php else: ?>
                <p class="home-ticket-price home-ticket-price-pending"><strong>Pricing to be announced</strong></p>
                <small>Announced with the date · per attendee</small>
<?php endif; ?>
                <a class="btn btn-outline btn-block home-tier-button" href="<?= tis_cta_href('standard') ?>"><?= tis_cta_label('Reserve Regular', 'Notify me about Regular') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
              </footer>
            </article>

            <article class="home-tier-card home-tier-featured reveal reveal-delay-1" aria-labelledby="home-premium-title">
            
              <div class="home-tier-card-body">
                <span class="home-tier-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="home-tier-kicker">Elevated experience</span>
                <h3 id="home-premium-title"><?= htmlspecialchars((string) $homeTiers['premium']['label']) ?></h3>
                <p>Everything in Regular, with enhanced comfort and branded items.</p>
                <ul class="home-tier-benefits"><li>Everything in Regular</li><li>TIS T-shirt + souvenir item</li><li>Reserved seating</li><li>Branded items</li><li>Certificate of participation</li></ul>
              </div>
              <footer class="home-tier-card-footer">
<?php if ($salesOpen): ?>
                <span class="home-ticket-price-label"></span>
                <p class="home-ticket-price"><span>NGN</span><strong><?= number_format(((int) $homeTiers['premium']['ticket_price_kobo']) / 100, 0) ?></strong></p>
                <small>Per attendee · checkout charges shown before payment</small>
<?php else: ?>
                <p class="home-ticket-price home-ticket-price-pending"><strong>Pricing to be announced</strong></p>
                <small>Announced with the date · per attendee</small>
<?php endif; ?>
                <a class="btn btn-primary btn-block home-tier-button" href="<?= tis_cta_href('premium') ?>"><?= tis_cta_label('Reserve VIP', 'Notify me about VIP') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
              </footer>
            </article>

            <article class="home-tier-card home-tier-vip reveal reveal-delay-2" aria-labelledby="home-vip-title">
          
              <div class="home-tier-card-body">
                <span class="home-tier-mark" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="home-tier-kicker">Special session</span>
                <h3 id="home-vip-title"><?= htmlspecialchars((string) $homeTiers['vip']['label']) ?></h3>
                <p>Exclusive speaker access, premium seating, and special VVIP benefits.</p>
                <ul class="home-tier-benefits"><li>Everything in VIP</li><li>Exclusive closed-door session with speakers</li><li>Front row VVIP seating</li><li>Certificate of participation</li><li>Professional photo session with speakers</li><li>Exclusive VVIP gift pack</li></ul>
              </div>
              <footer class="home-tier-card-footer">
<?php if ($salesOpen): ?>
                <span class="home-ticket-price-label"></span>
                <p class="home-ticket-price"><span>NGN</span><strong><?= number_format(((int) $homeTiers['vip']['ticket_price_kobo']) / 100, 0) ?></strong></p>
                <small>Per attendee · checkout charges shown before payment</small>
<?php else: ?>
                <p class="home-ticket-price home-ticket-price-pending"><strong>Pricing to be announced</strong></p>
                <small>Announced with the date · per attendee</small>
<?php endif; ?>
                <a class="btn btn-navy btn-block home-tier-button" href="<?= tis_cta_href('vip') ?>"><?= tis_cta_label('Reserve VVIP', 'Notify me about VVIP') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
              </footer>
            </article>
          </div>
        </div>
        <div style="text-align:center;margin-top:2.5rem"><a class="btn btn-navy" href="/summit">Full event details</a></div>
      </div>
    </section>

    <section class="section section-white">
      <div class="container container-narrow">
        <div class="section-head center reveal">
          <span class="eyebrow">Questions</span>
          <h2>Answers before you reserve.</h2>
        </div>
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
        </div>
        <div style="text-align:center;margin-top:2.25rem"><a class="btn btn-outline" href="/faq">Read the full FAQ</a></div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="cta-banner reveal">
          <div class="cta-inner">
            <div>
              <span class="eyebrow">Next step</span>
              <h2>Take the seat, then take the room.</h2>
              <p class="lead">Seating for the next Summit will be limited across three tiers. Ask to be notified when tickets open, or send a question first.</p>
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
