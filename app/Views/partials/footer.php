<?php
declare(strict_types=1);
?>
<?php if ($minimalFooter): ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-bottom" style="margin-top:0">
      <p>&copy; <?= date('Y') ?> The Intellectual Summit. Global Relevance.</p>
      <span>Questions? <a href="mailto:tickets@theintellectualsummit.com">tickets@theintellectualsummit.com</a></span>
    </div>
  </div>
</footer>
<?php else: ?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a class="brand" href="/"><span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i></span><span class="brand-text"><span class="brand-name">The Intellectual Summit</span><span class="brand-tag">Global Relevance</span></span></a>
        <p style="margin-top:1.1rem;max-width:32ch">A Platform that trains young people to think clearly, speak with conviction, and lead beyond their immediate circle.</p>
        <p class="social-handle">Follow @theintellectualsummit</p>
        <div class="social-row">
          <a href="https://www.instagram.com/theintellectualsummit/" target="_blank" rel="noopener noreferrer" aria-label="Follow @theintellectualsummit on Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm0 2h10c1.65 0 3 1.35 3 3v10c0 1.65-1.35 3-3 3H7c-1.65 0-3-1.35-3-3V7c0-1.65 1.35-3 3-3zm5 3.5A4.5 4.5 0 1 0 12 16.5 4.5 4.5 0 0 0 12 7.5zm0 2A2.5 2.5 0 1 1 12 14.5 2.5 2.5 0 0 1 12 9.5zM17.25 6A1.25 1.25 0 1 0 17.25 8.5 1.25 1.25 0 0 0 17.25 6z"/></svg></a>
          <a href="https://www.tiktok.com/@theintellectualsummit" target="_blank" rel="noopener noreferrer" aria-label="Follow @theintellectualsummit on TikTok"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.6 7.2a5.7 5.7 0 0 1-3.5-1.2A5.7 5.7 0 0 1 14.5 2h-3.6v13.1a2.9 2.9 0 1 1-2-2.8v-3.7A6.6 6.6 0 1 0 14.5 15V9.7a9.3 9.3 0 0 0 5.1 1.5z"/></svg></a>
        </div>
      </div>
      <div>
        <h4>Explore</h4>
        <ul class="footer-links">
          <li><a href="/">Home</a></li>
          <li><a href="/about">About TIS</a></li>
          <li><a href="/why-us">Why choose us</a></li>
          <li><a href="/process">How it works</a></li>
          <li><a href="/faq">FAQ</a></li>
        </ul>
      </div>
      <div>
        <h4>Programmes</h4>
        <ul class="footer-links">
          <li><a href="/programme-purpose">Purpose</a></li>
          <li><a href="/programme-voice">Voice</a></li>
          <li><a href="/programme-reach">Reach</a></li>
          <li><a href="/programmes">All programmes</a></li>
          <li><a href="/summit">The next Summit</a></li>
          <li><a href="/speakers">Speakers &amp; panelists</a></li>
          <li><a href="/gallery">Gallery</a></li>
        </ul>
      </div>
      <div>
        <h4>The next Summit</h4>
        <ul class="footer-links">
          <li>Date: to be announced</li>
          <li>Venue: to be announced</li>
          <li>In person, one day</li>
        </ul>
        <a class="btn btn-primary" style="margin-top:1.25rem" href="<?= tis_cta_href() ?>"><?= tis_cta_label('Reserve a seat') ?> <span class="arrow" aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> The Intellectual Summit. Global Relevance.</p>
<?php if ($founderCredit): ?>
      <p>Founded by Dr Jochebed Emuveyan, Founder, The Intellectual Summit.</p>
<?php else: ?>
      <span>Crafted with intention and love by <a href="https://jotechtotech.com">JoTechToTech</a>.</span>
<?php endif; ?>
    </div>
  </div>
</footer>
<?php endif; ?>
