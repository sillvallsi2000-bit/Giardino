 <script>
(function () {

  const GA_ID = 'G-S7V8VH7V6Q';

  const loadScript = (src, place = 'body') => {
    const s = document.createElement('script');
    s.src = src;
    s.async = true;
    s.defer = true;
    document[place].appendChild(s);
  };

  const loadFB = () => {
    if (window.__fb_loaded) return;
    window.__fb_loaded = true;

    loadScript(
      'https://connect.facebook.net/uk_UA/sdk.js#xfbml=1&version=v21.0&appId=320915221872858'
    );
  };

  const loadGtag = () => {
    if (window.__ga_loaded) return;
    window.__ga_loaded = true;

    window.dataLayer = window.dataLayer || [];
    window.gtag = (...args) => window.dataLayer.push(args);

    loadScript(`https://www.googletagmanager.com/gtag/js?id=${GA_ID}`, 'head');

    gtag('js', new Date());
    gtag('config', GA_ID);
  };

  const onFirstInteraction = (callback) => {
    const handler = () => {
      callback();
      events.forEach(ev => window.removeEventListener(ev, handler));
    };
    const events = ['scroll', 'pointerdown', 'keydown', 'touchstart'];
    events.forEach(ev =>
      window.addEventListener(ev, handler, { passive: true })
    );
  };

  onFirstInteraction(() => {
    loadGtag();
    loadFB();
  });

})();
</script> 
	 <!-- Favicon -->
<link rel="apple-touch-icon" sizes="180x180" href="https://giardino.bio/img/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="https://giardino.bio/img/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="https://giardino.bio/img/favicon/favicon-16x16.png">
<link rel="manifest" href="https://giardino.bio/img/favicon/site.webmanifest">






