<footer class="ebd-site-footer">
  <div class="ebd-site-footer__main">
    <div class="ebd-site-footer__pitch">
      <p class="ebd-site-footer__eyebrow">What’s Coming</p>
      <h2 class="ebd-site-footer__title">Editorials, Interviews<br>&amp; Storytelling</h2>
      <p class="ebd-site-footer__lede">Join us as we redefine luxury and help set a new standard.</p>
    </div>

    <form class="ebd-site-footer__waitlist" method="post" action="{{ home_url('/') }}">
      <label class="ebd-site-footer__sr" for="ebd-waitlist-name">Name</label>
      <input id="ebd-waitlist-name" type="text" name="name" placeholder="Your name" autocomplete="name" required>
      <label class="ebd-site-footer__sr" for="ebd-waitlist-email">Email</label>
      <input id="ebd-waitlist-email" type="email" name="email" placeholder="Your email" autocomplete="email" required>
      <button type="submit">Join the waitlist</button>
      <p class="ebd-site-footer__status" role="status" hidden></p>
    </form>
  </div>

  <div class="ebd-site-footer__meta">
    <p class="ebd-site-footer__note">If you would like to get involved with sponsorship, partnership or an advertorial in the new magazine, get in touch.</p>
    <div class="ebd-site-footer__bar">
      <a class="ebd-site-footer__involve" href="mailto:info@robertastylelee.co.uk?subject=EBD%20magazine%20%E2%80%94%20sponsorship%2C%20partnership%20or%20advertorial">Sponsorship · Partnership · Advertorial</a>
      <p class="ebd-site-footer__founder">
        Founded by <a href="https://robertastylelee.co.uk">Roberta Lee</a>
      </p>
      <nav aria-label="Footer">
        <a href="{{ home_url('/legal/privacy-policy/') }}">Privacy</a>
        <a href="{{ home_url('/legal/terms-of-use/') }}">Terms</a>
        <a href="{{ home_url('/legal/legal-notice/') }}">Legal</a>
      </nav>
    </div>
  </div>
</footer>

<script>
  document.querySelector('.ebd-site-footer__waitlist')?.addEventListener('submit', (event) => {
    event.preventDefault();
    const status = event.currentTarget.querySelector('.ebd-site-footer__status');
    if (!status) return;
    status.hidden = false;
    status.textContent = 'This preview keeps your details on the page. The waitlist is not connected yet.';
  });
</script>
