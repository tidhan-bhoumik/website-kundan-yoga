</main>

<style>
.site-footer{
  --f-accent:#fcd34d; --f-text:#ffffff; --f-muted:#dbe4ff; --f-dark:#312e81; --f-teal:#0f766e;
  position:relative; margin-top:90px; color:var(--f-text); font-size:15px; line-height:1.7;
  background:linear-gradient(135deg,#312e81 0%,#1e40af 50%,#0f766e 100%);
  overflow:hidden;
}
/* soft glow shapes */
.site-footer::before,.site-footer::after{
  content:""; position:absolute; border-radius:50%; pointer-events:none;
}
.site-footer::before{width:380px;height:380px;right:-120px;top:-120px;background:rgba(255,255,255,.07)}
.site-footer::after{width:300px;height:300px;left:-100px;bottom:-140px;background:rgba(255,255,255,.06)}
.site-footer .wrap{position:relative; z-index:1}

/* wave divider */
.site-footer .fwave{position:absolute; top:-1px; left:0; width:100%; height:48px; display:block; z-index:1}
.site-footer .fwave path{fill:var(--page-bg,#fff)}

/* CTA strip */
.site-footer .fcta{
  display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;
  margin-top:80px; padding:26px 30px; border-radius:18px;
  background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.22);
  -webkit-backdrop-filter:blur(6px); backdrop-filter:blur(6px);
}
.site-footer .fcta h3{margin:0 0 4px; color:#fff; font-size:22px}
.site-footer .fcta p{margin:0; color:var(--f-muted)}
.site-footer .fbtn{
  display:inline-block; padding:12px 26px; border-radius:30px; background:#fff; color:var(--f-dark);
  font-weight:700; text-decoration:none; transition:.25s; box-shadow:0 6px 18px rgba(0,0,0,.15);
}
.site-footer .fbtn:hover{transform:translateY(-2px); box-shadow:0 10px 24px rgba(0,0,0,.22)}

/* grid */
.site-footer .fgrid{
  display:grid; grid-template-columns:1.5fr 1fr 1fr 1.3fr; gap:44px; padding:54px 0 40px;
}
.site-footer h4{
  color:#fff; font-size:17px; margin:0 0 18px; position:relative; padding-bottom:10px; letter-spacing:.3px;
}
.site-footer h4::after{
  content:""; position:absolute; left:0; bottom:0; width:34px; height:3px; border-radius:3px; background:var(--f-accent);
}
.site-footer p{margin:0 0 10px}
.site-footer .fcol a{
  display:block; color:var(--f-text); text-decoration:none; padding:4px 0; transition:.2s;
}
.site-footer .fcol .flink::before{
  content:"›"; color:var(--f-accent); margin-right:8px; font-weight:700; display:inline-block; transition:.2s;
}
.site-footer .fcol .flink:hover{color:var(--f-accent); padding-left:4px}
.site-footer .fcol .flink:hover::before{margin-right:12px}

/* logo card */
.site-footer .flogo{
  display:inline-flex; align-items:center; justify-content:center; margin-bottom:18px; padding:12px 18px;
  background:#fff; border-radius:16px; box-shadow:0 10px 26px rgba(0,0,0,.2);
}
.site-footer .flogo img{display:block; height:70px; width:auto; max-width:220px; object-fit:contain}
.site-footer .flogo-text{display:none; font-size:26px; font-weight:700; color:var(--f-dark)}
.site-footer .flogo-text b{color:var(--f-teal)}
.site-footer .ftag{color:var(--f-accent); font-weight:600; letter-spacing:.4px}

/* socials */
.site-footer .fsocial{display:flex; gap:10px; margin-top:16px}
.site-footer .fsocial a{
  width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center;
  background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25); padding:0; transition:.25s;
}
.site-footer .fsocial a:hover{background:var(--f-accent); border-color:var(--f-accent); transform:translateY(-3px)}
.site-footer .fsocial svg{width:18px; height:18px; fill:#fff; transition:.25s}
.site-footer .fsocial a:hover svg{fill:var(--f-dark)}

/* timings + contact */
.site-footer .frow{display:flex; gap:12px; align-items:flex-start; margin-bottom:12px}
.site-footer .fico{
  flex:0 0 34px; height:34px; border-radius:10px; background:rgba(255,255,255,.15);
  display:flex; align-items:center; justify-content:center;
}
.site-footer .fico svg{width:17px; height:17px; fill:none; stroke:var(--f-accent); stroke-width:2; stroke-linecap:round; stroke-linejoin:round}
.site-footer .frow small{display:block; color:var(--f-muted); font-size:12px; text-transform:uppercase; letter-spacing:.8px}
.site-footer .frow span,.site-footer .frow a{color:#fff; font-weight:500}
.site-footer .frow a{padding:0}
.site-footer .frow a:hover{color:var(--f-accent)}
.site-footer .fnote{font-size:13px; color:var(--f-muted)}

/* keyboard focus */
.site-footer a:focus-visible{outline:2px solid var(--f-accent); outline-offset:3px; border-radius:6px}

/* bottom bar */
.site-footer .fbottom{border-top:1px solid rgba(255,255,255,.2); background:rgba(0,0,0,.15)}
.site-footer .fbottom-in{
  display:flex; justify-content:space-between; align-items:center; gap:12px; padding:18px 0; font-size:14px; color:var(--f-muted);
}
.site-footer .flinks{color:var(--f-muted); white-space:nowrap}
.site-footer .flinks a{display:inline; margin:0; padding:0; color:var(--f-text); font-weight:700; text-decoration:none; transition:color .2s}
.site-footer .flinks a:hover{color:var(--f-accent); text-decoration:underline}

@media(max-width:960px){
  .site-footer .fgrid{grid-template-columns:1fr 1fr; gap:36px}
}
@media(max-width:560px){
  .site-footer{margin-top:70px}
  .site-footer .fcta{padding:22px 20px; margin-top:70px; text-align:center; justify-content:center}
  .site-footer .fgrid{grid-template-columns:1fr; padding:40px 0 26px}
  .site-footer .fbottom-in{flex-direction:column; text-align:center; gap:6px}
  .site-footer .flinks{white-space:normal; text-align:center}
}
</style>

<footer class="site-footer">
  <svg class="fwave" viewBox="0 0 1440 48" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0,0 L1440,0 L1440,10 C1100,60 700,-10 0,36 Z"/>
  </svg>

  <div class="wrap">
    <div class="fcta">
      <div>
        <h3>Begin your yoga journey today</h3>
        <p>Join our morning or evening batch &ndash; online or offline.</p>
      </div>
      <a class="fbtn" href="<?= url('contact') ?>">Book a free trial</a>
    </div>
  </div>

  <div class="wrap fgrid">
    <div class="fcol fbrand">
      <a class="flogo" href="<?= url() ?>" aria-label="Kundan Yoga home">
        <img src="<?= asset('/img/logo.jpg') ?>" alt="Kundan Yoga"
             onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
        <span class="flogo-text">Kundan<b>Yoga</b></span>
      </a>
      <p class="ftag">Yoga &bull; Wellness &bull; Education &bull; Research</p>
      <p>Online &amp; offline programs. Individual &amp; group sessions.</p>
      <div class="fsocial">
        <!-- replace # with real links -->
        <a href="https://www.facebook.com/YogawithKundan/" aria-label="Facebook" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3.2h-3.1V8.8c0-.9.3-1.5 1.6-1.5h1.7V4.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2.3H7.5V14h2.8v8h3.2z"/></svg>
        </a>
        <a href="https://www.instagram.com/kundan.yog/" aria-label="Instagram" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><path fill-rule="evenodd" d="M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4H7.6zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.3-3.5a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z"/></svg>
        </a>
        <a href="https://www.youtube.com/@yogacharyakundan" aria-label="YouTube" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><path d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 7.2C2 8.8 2 12 2 12s0 3.2.4 4.8a2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8c.4-1.6.4-4.8.4-4.8s0-3.2-.4-4.8zM10 15V9l5.2 3-5.2 3z"/></svg>
        </a>
        <a href="https://wa.me/7903181568" aria-label="WhatsApp" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1-.8-.4-1.7-.9-2.6-2.1-.2-.3.2-.3.6-1 .1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.8.8-1 1.6-.7 2.7.5 1.8 1.7 3.2 3.3 4.1 1.3.7 2.4.9 3.2.7.6-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2l-.5-.3z"/></svg>
        </a>
      </div>
    </div>

    <div class="fcol">
      <h4>Explore</h4>
      <a class="flink" href="<?= url('about') ?>">About</a>
      <a class="flink" href="<?= url('programs') ?>">Programs</a>
      <a class="flink" href="<?= url('teacher-training') ?>">Teacher Training</a>
      <a class="flink" href="<?= url('blog') ?>">Blog</a>
      <a class="flink" href="<?= url('gallery') ?>">Gallery</a>
      <a class="flink" href="<?= url('donate') ?>">Donations</a>
      <a class="flink" href="<?= url('contact') ?>">Contact</a>
      <a class="flink" href="<?= url('/admin/admin') ?>">Admin login</a>
    </div>

    <div class="fcol">
      <h4>Class timings</h4>
      <div class="frow">
        <div class="fico"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg></div>
        <div><small>Morning</small><span>5:30 AM &ndash; 9:20 AM</span></div>
      </div>
      <div class="frow">
        <div class="fico"><svg viewBox="0 0 24 24"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></div>
        <div><small>Evening</small><span>4:30 PM &ndash; 8:20 PM</span></div>
      </div>
      <p class="fnote">Monday to Friday (Sat &amp; Sun off)</p>
    </div>

    <div class="fcol">
      <h4>Get in touch</h4>
      <div class="frow">
        <div class="fico"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
        <div><small>Phone</small><a href="tel:+917903181568">+91 79031 81568</a></div>
      </div>
      <div class="frow">
        <div class="fico"><svg viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg></div>
        <div><small>Email</small><a href="mailto:info@admin.kundanyoga.com">info@admin.kundanyoga.com</a></div>
      </div>
      <div class="frow">
        <div class="fico"><svg viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="3"/></svg></div>
        <div><small>Mode</small><span>Online &amp; Offline</span></div>
      </div>
    </div>
  </div>

  <div class="fbottom">
    <div class="wrap fbottom-in">
      <span>&copy; <?= date('Y') ?> Kundan Yoga. All rights reserved.</span>
      <span class="flinks">Design &amp; Developed By <a href="https://tidhansolutations.com/" target="_blank" rel="noopener">Tidhan Software Developers</a></span>
    </div>
  </div>
</footer>

<script src="<?= asset('js/main.js') ?>"></script>
</body></html>