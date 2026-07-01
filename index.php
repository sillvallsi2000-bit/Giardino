<?php require 'bloc/head.php';?>
 <!-- Title & SEO -->
  <title itemprop="headline">Giardini italiani — guida, piante, paesaggio</title>
  <meta name="description" content="Giardini italiani è una guida completa al mondo del verde: piante da interno ed esterno, giardini storici e moderni, cura del verde e letture consigliate per appassionati di botanica e paesaggio.">
  <meta name="keywords" content="giardini italiani, piante, cura delle piante, giardini storici, paesaggio, botanica, libri su piante, giardinaggio, design del giardino, giardini d’Italia">
  <link rel="canonical" href="https://giardino.bio/index.php">
  <meta name="author" content="Redazione Giardino.bio">

  <!-- Open Graph / social -->
  <meta property="og:title" content="Giardini italiani">
  <meta property="og:site_name" content="giardino.bio">
  <meta property="og:url" content="https://giardino.bio/index.php">
  <meta property="og:description" content="Giardini italiani è una guida completa al mondo del verde: piante da interno ed esterno, giardini storici e moderni, cura del verde e letture consigliate per appassionati di botanica e paesaggio.">
  <meta property="og:image" content="https://giardino.bio/img/facebook/Giardino_fb.jpg">
  <meta property="og:image:width" content="968">
  <meta property="og:image:height" content="504">
  <meta name="twitter:card" content="summary_large_image">
  <meta property="og:type" content="website">

	<?php require 'bloc/head2.php';?>  
	
	
	
	
	
	<?php require 'bloc/style.php';?>
	<?php require 'bloc/body.php';?> 
	 <header>
      <div class="hero" aria-hidden="true">
        <picture>
          <source media="(min-width: 992px)" srcset="img/Giardino-tablet1.jpg" type="image/avif">
          <source media="(min-width: 600px)" srcset="img/Giardino-mobile.jpg" type="image/webp">
          <img src="img/Giardino-mobile.jpg" alt="Immagine giardino - Giardini italiani" width="1920" height="1080" fetchpriority="high" loading="eager">
        </picture>
      </div>
      <div class="overlay" aria-hidden="true"></div>
<script>
(() => {
  const heroImg = document.querySelector('.hero img');
  if (!heroImg) return;

  let latestScroll = 0;
  let ticking = false;

  function onScroll() {
    latestScroll = window.scrollY;
    if (!ticking) {
      window.requestAnimationFrame(update);
      ticking = true;
    }
  }

  function update() {
    const speed = 0.35; // сила параллакса
    heroImg.style.transform =
      `translateY(${latestScroll * speed}px)`;
    ticking = false;
  }

  window.addEventListener('scroll', onScroll, { passive: true });
})();
</script>

   <div class="sub">
   <h2>Giardino.bio</h2>
   <hr>   
   Il giardino dei sogni
   <p>
   inizia qui.</div>	  
    </header>
  <div class="container">
<main id="main" tabindex="-1">

<div class="grid-container">

  <!-- Sezione: Piante -->
  <div class="grid-item">
    <img src="img/piante.webp"
         alt="Piante Mediterranee e Costiere"
         width="483"
         height="483"
         loading="lazy">

    <h2>Piante</h2>

    <p>
      Scopri descrizioni, immagini e consigli per prenderti cura delle tue piante in modo efficace.
    </p>

    <ul>
      <li>Piante Mediterranee e Costiere</li>
      <li>Alberi e Arbusti Autoctoni</li>
      <li>Piante Coltivate Principali</li>
      <li>Piante Ornamentali Comuni</li>
    </ul>

    <div class="link-wrapper">
      <a href="piante.php" target="_blank" rel="noopener">Avanti</a>
    </div>
  </div>

  <!-- Sezione: Giardini -->
  <div class="grid-item">
    <img src="img/giardini.webp"
         alt="Giardini storici e contemporanei italiani"
         width="483"
         height="483"
         loading="lazy">

    <h2>Giardini italiani</h2>

    <p>
      Esplora i giardini storici, contemporanei e urbani d’Italia, con approfondimenti su design, botanica e tradizioni paesaggistiche.
    </p>

    <ul>
      <li>Giardini storici e ville</li>
      <li>Giardini moderni e urbani</li>
      <li>Tecniche di progettazione paesaggistica</li>
    </ul>

    <div class="link-wrapper">
      <a href="giardini.php" target="_blank" rel="noopener">Avanti</a>
    </div>
  </div>

  <!-- Sezione: Cura -->
  <div class="grid-item">
    <img src="img/cura.webp"
         alt="Cura delle piante da interno ed esterno"
         width="483"
         height="483"
         loading="lazy">

    <h2>Cura delle piante</h2>

    <p>
      Scopri guide pratiche per mantenere piante sane e rigogliose, sia in casa sia in giardino.
    </p>

    <ul>
      <li>Irrigazione corretta</li>
      <li>Potatura e concimazione</li>
      <li>Protezione da parassiti e malattie</li>
    </ul>

    <div class="link-wrapper">
      <a href="cura.php" target="_blank" rel="noopener">Avanti</a>
    </div>
  </div>

</div>

<section class="full-width-section">
  <div class="grid-item grid-item--wide">

    <h1>Giardini italiani e cura delle piante</h1>

    <p>
      Benvenuto su <strong>Giardino.bio</strong>, la guida completa ai
      <strong>giardini italiani</strong> e al
      <strong>giardinaggio sostenibile</strong>.
      Scopri come coltivare piante mediterranee, alberi da frutto,
      fiori autoctoni e ortaggi biologici rispettando la natura e il clima del nostro territorio.
    </p>

    <p>
      Promuoviamo un <strong>approccio ecologico</strong> al verde,
      valorizzando la <em>biodiversità</em> e le tecniche di
      permacultura, mulching e irrigazione naturale.
    </p>

    <p>
      Che tu abbia un piccolo balcone, un orto o un ampio giardino,
      su <strong>Giardino.bio</strong> troverai consigli pratici,
      guide dettagliate e ispirazione per creare uno spazio verde autentico
      e in armonia con l’ambiente.
    </p>

    <h2>Piante mediterranee e autoctone</h2>
    <p>
      Scopri le piante tipiche italiane e mediterranee, con consigli su esposizione,
      irrigazione e manutenzione. Impara a riconoscere arbusti, alberi e fiori
      resistenti alla siccità e al clima locale.
    </p>

    <h2>Giardini italiani storici e moderni</h2>
    <p>
      Esplora i giardini storici, ville e parchi urbani italiani.
      Approfondimenti sul design paesaggistico, la botanica
      e le tradizioni del giardinaggio italiano.
    </p>

    <h2>Cura delle piante</h2>
    <p>
      Guide pratiche per mantenere le tue piante sane e rigogliose:
      potatura, concimazione, irrigazione e prevenzione di malattie e parassiti.
      Consigli utili sia per piante da interno che da giardino.
    </p>

    <p>
      A cura della <strong>Redazione Giardino.bio</strong>,
      il progetto dedicato alla scoperta dei giardini italiani,
      alla cura delle piante e al paesaggio mediterraneo.
    </p>

  </div>
</section>

   </main>
    <footer>

<a
  class="fb-custom-share"
  href="https://www.facebook.com/sharer/sharer.php?u=https://giardino.bio/index.php"
  target="_blank"
  rel="noopener"
>
  Condividere
</a>
  <?php require 'bloc/footer.php';?> 