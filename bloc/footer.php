<hr class="her-hr"></hr>	

      <p>Copyright 2026 Giardino.bio</p>
    </footer>
  </div>
</div>

  <script>
  const items = document.querySelectorAll('.grid-item');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if(entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, { threshold: 0.1 });

  items.forEach(item => observer.observe(item));
</script>
 <script>
  // Логіка мобільного меню (Виправлена)
  (function() {
    const menuBtn = document.getElementById('menu-button');
    const panel = document.getElementById('mobile-panel');
    const closeBtn = document.getElementById('close-mobile');

    if (!menuBtn || !panel) return;

    function openPanel() {
      panel.classList.add('show');
      // ВАЖЛИВО: змінюємо aria-hidden на false, щоб меню стало "видимим" для браузера
      panel.setAttribute('aria-hidden', 'false'); 
      menuBtn.setAttribute('aria-expanded', 'true');
      
      const firstLink = panel.querySelector('a');
      if (firstLink) firstLink.focus();
      
      document.body.style.overflow = 'hidden';
    }

    function closePanel() {
      panel.classList.remove('show');
      // Повертаємо aria-hidden="true", коли меню закрите
      panel.setAttribute('aria-hidden', 'true'); 
      menuBtn.setAttribute('aria-expanded', 'false');
      
      document.body.style.overflow = '';
    }

    menuBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      if (panel.classList.contains('show')) {
        closePanel();
      } else {
        openPanel();
      }
    });

    if (closeBtn) closeBtn.addEventListener('click', closePanel);

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && panel.classList.contains('show')) {
        closePanel();
      }
    });

    document.addEventListener('click', function(e) {
      if (panel.classList.contains('show') && !panel.contains(e.target) && !menuBtn.contains(e.target)) {
        closePanel();
      }
    });
  })();
</script>
<script>
  (function() {
    let lastScroll = 0;
    // ТЕПЕР ШУКАЄМО .site-header замість .menu
    const header = document.querySelector('.site-header'); 
    const mobilePanel = document.getElementById('mobile-panel');
        
    if (!header) return;

    window.addEventListener('scroll', () => {
      const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
            
      if (mobilePanel && mobilePanel.classList.contains('show')) return;

      if (currentScroll > lastScroll && currentScroll > 100) {
        header.classList.add('menu-hidden'); // Ховаємо шапку
      } else {
        header.classList.remove('menu-hidden'); // Показуємо шапку
      }
            
      lastScroll = currentScroll <= 0 ? 0 : currentScroll; 
    }, { passive: true });
  })();
</script>



 <!-- Lazy load Google Tag Manager -->
<script>
(function() {
  const GTM_ID = 'GTM-PRZVDC45'; // встав свій GTM ID
  let loadedGTM = false;

  function loadGTM() {
    if (loadedGTM) return;
    loadedGTM = true;

    // Стандартний скрипт GTM
    (function(w,d,s,l,i){
      w[l]=w[l]||[];
      w[l].push({'gtm.start': new Date().getTime(), event:'gtm.js'});
      var f=d.getElementsByTagName(s)[0],
          j=d.createElement(s),
          dl=l!='dataLayer'?'&l='+l:'';
      j.async=true;
      j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;
      f.parentNode.insertBefore(j,f);
    })(window, document, 'script', 'dataLayer', GTM_ID);
  }

  const events = ['scroll', 'pointerdown', 'keydown', 'touchstart'];
  events.forEach(ev => document.addEventListener(ev, loadGTM, { passive: true }));
})();
</script>

<!-- Lazy load GTM noscript fallback -->
<noscript>
  <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PRZVDC45"
          height="0" width="0" style="display:none;visibility:hidden"></iframe>
</noscript>

</body>
</html>
