<?php require '../bloc/head.php';?>
 <!-- Title & SEO -->
  <title itemprop="headline">Potatura dell’Olivo: Guida Completa, Tecniche e Periodo Ideale</title>
  <meta name="description" content="Scopri come e quando potare l'olivo per massimizzare la produzione di olio. Guida pratica su tecniche di taglio, strumenti e segreti degli esperti. Leggi di più!">
  <meta name="keywords" content="potatura olivo, periodo potatura olivo, tecniche potatura olivo, potatura a vaso policonico, cura olivo, attrezzi per potatura, produzione olio d'oliva">
  <link rel="canonical" href="https://giardino.bio/cura/Potatura_olivo.php">
  <meta name="author" content="Redazione Giardino.bio">

  <!-- Open Graph / social -->
  <meta property="og:title" content="Potatura dell’Olivo: Guida Completa, Tecniche e Periodo Ideale">
  <meta property="og:site_name" content="giardino.bio">
  <meta property="og:url" content="https://giardino.bio/cura/Potatura_olivo.php">
  <meta property="og:description" content="Scopri come e quando potare l'olivo per massimizzare la produzione di olio. Guida pratica su tecniche di taglio, strumenti e segreti degli esperti. Leggi di più!">
  <meta property="og:image" content="https://giardino.bio/img/facebook/Giardino_fb.jpg">
  <meta property="og:image:width" content="968">
  <meta property="og:image:height" content="504">
  <meta name="twitter:card" content="summary_large_image">
  <meta property="og:type" content="website">

	<?php require '../bloc/head2.php';?>  
	
	<style>
	.moon-today {
    display: flex;
    justify-content: center;
    margin: 0 auto 20px;
    width: 100%;
}

.moon-today-card {
    width: 100%;
    max-width: 1024px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 20px 24px;
    text-align: center;
    border-radius: 22px;
   background: linear-gradient(
    135deg,
    rgba(0, 40, 110, 0.8),
    rgba(0, 32, 87, 0.8)
);
    color: #fff;
    box-shadow: 0 12px 32px rgba(0, 25, 80, 0.18);
}

.moon-today-label {
    font-size: 1.1rem;
    font-weight: 600;
    opacity: 0.9;
    letter-spacing: 0.3px;
}

.moon-today-value {
    font-size: 1.5rem;
    font-weight: 700;
    line-height: 1.35;
}

.article-body-center {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    justify-content: center;
    gap: 16px;
    margin-top: 20px;
}

.moon-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-align: center;
    padding: 18px 22px;
    width: 100%;
    min-height: 120px;
    border-radius: 18px;
    border: 1px solid rgba(0, 0, 0, 0.06);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.07);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.moon-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, 0.10);
}

.moon-card__title {
    font-size: 1.3rem;
    font-weight: 700;
    line-height: 1.3;
}

.moon-card__date {
    font-size: 1.4rem;
    font-weight: 600;
    line-height: 1.4;
}

.moon-card--waning {
    background: linear-gradient(135deg, rgba(255, 241, 242, 0.8), rgba(255, 228, 230, 0.8));
}


.moon-card--waxing {
    background: linear-gradient(135deg, rgba(234, 248, 253, 0.8), rgba(207, 239, 255, 0.8));
}

@media (min-width: 768px) {
    .article-body-center {
        flex-direction: row;
    }

    .moon-card {
        flex: 1 1 0;
    }
}
.moon-icon {
    display: inline-block;
    animation: moon-float 5s ease-in-out infinite;
    will-change: transform;
}

@keyframes moon-float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-4px);
    }
}
.moon-card__title {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
@media (prefers-reduced-motion: reduce) {
    .moon-icon {
        animation: none;
    }
}

.moon-divider {
    width: 72%;
    height: 2px;
    margin: 10px 0 12px;
    border: none;
    border-radius: 999px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,0.85),
        transparent
    );
    box-shadow: 0 0 8px rgba(255,255,255,0.18);
}


.zone-box { margin-bottom: 25px; }
    .zone-badge { 
        display: inline-block; padding: 5px 12px; border-radius: 20px; 
        font-size: 0.85em; font-weight: bold; margin-bottom: 12px;
    }
    .badge-nord { background: #e3f2fd; color: #1976d2; }
    .badge-centro { background: #fff8e1; color: #f57f17; }
    .badge-sud { background: #ffebee; color: #d32f2f; }

    .task-list { list-style: none; padding: 0; margin: 0; }
    .task-list li { margin-bottom: 10px; position: relative; padding-left: 28px; font-size: 0.95em; }
    .task-list li::before { content: "🌱"; position: absolute; left: 0; top: 0px; }
    .task-list.prune li::before { content: "✂️"; }



.lunar-widget-container {
    font-family: 'Inter', sans-serif;
    background-color: var(--bg-color, #030712);
    color: var(--text-main, #f9fafb);
    width: 100%;
    min-height: 600px;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative; 
    overflow: hidden; 
}

.stars-container {
    position: absolute;
    top: -50px; left: -50px; right: -50px; bottom: -50px;
    z-index: 0;
    pointer-events: none;
    transition: transform 0.1s ease-out;
    background-image: 
        radial-gradient(1px 1px at 10% 20%, #fff, transparent),
        radial-gradient(1px 1px at 30% 60%, #fff, transparent),
        radial-gradient(2px 2px at 50% 40%, rgba(255,255,255,0.8), transparent),
        radial-gradient(1px 1px at 70% 80%, #fff, transparent),
        radial-gradient(2px 2px at 90% 10%, rgba(255,255,255,0.6), transparent);
    background-size: 200px 200px;
    opacity: 0.5;
}

.app-wrapper {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: row;
    gap: 30px;
    max-width: 1000px;
    width: 100%;
}

.today-panel {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    padding: 30px;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.today-title {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.today-date {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-bottom: 25px;
}

.main-moon-container {
    width: 160px;
    height: 160px;
    margin-bottom: 25px;
    filter: drop-shadow(0 0 20px rgba(255,255,255,0.2));
    transition: transform 0.3s ease;
}        

.main-moon-container:hover {
    transform: scale(1.05);
    filter: drop-shadow(0 0 30px rgba(255,255,255,0.4));
}

.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    width: 100%;
}

.stat-card {
    background: rgba(0,0,0,0.3);
    padding: 15px;
    border-radius: 16px;
    border: 1px solid var(--glass-border);
}

.stat-card.full-width {
    grid-column: span 2;
}

.stat-label {
    font-size: 0.75rem;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
}

.stat-value {
    font-size: 1.1rem;
    font-weight: 600;
}

.calendar-panel {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: 24px;
    padding: 30px;
    backdrop-filter: blur(16px);
    flex: 2;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.calendar-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.calendar-header button {
    background: rgba(255,255,255,0.1);
    border: none;
    color: white;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.2s;
}

.calendar-header button:hover {
    background: rgba(255,255,255,0.2);
}

.weekdays {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    font-size: 0.8rem;
    color: var(--text-muted);
    margin-bottom: 15px;
    text-transform: uppercase;
}

.days-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 8px;
}

.day {
    aspect-ratio: 1/1.2;
    background: rgba(0,0,0,0.2);
    border-radius: 12px;
    border: 1px solid transparent;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding-top: 5px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
}

.day:hover {
    background: rgba(255,255,255,0.05);
    border-color: var(--glass-border);
    transform: translateY(-2px);
}

.day.today {
    border-color: rgba(255, 255, 255, 0.4);
    background: rgba(255,255,255,0.08);
}

.day.empty {
    background: transparent;
    cursor: default;
}

.day-number {
    font-size: 0.85rem;
    margin-bottom: 2px;
    color: var(--text-muted);
    align-self: flex-start;
    padding-left: 8px;
}

.day.today .day-number {
    color: white;
    font-weight: bold;
}

.mini-moon {
    width: 32px;
    height: 32px;
    margin-top: auto;
    margin-bottom: 8px;
}


@media (max-width: 768px) {
    .app-wrapper {
        flex-direction: column;
        gap: 12px;
    }

    .lunar-widget-container {
        padding: 5px 10px; 
        min-height: auto;
    }

    .today-panel {
        padding: 10px 15px; 
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
    }

    .today-title {
        width: 100%;
        font-size: 1.4rem;
        margin-bottom: 2px;
    }
    
    .today-date {
        width: 100%;
        font-size: 1rem;
        margin-bottom: 8px;
    }

    .main-moon-container {
        width: 80px;
        height: 80px;
        margin-bottom: 0;
        margin-right: 15px;
    }

    .stats-grid {
        flex: 1;
        grid-template-columns: 1fr 1fr;
        gap: 8px; 
    }

    .stat-card {
        padding: 8px;
        border-radius: 10px;
    }

    .stat-label {
        font-size: 0.75rem;
    }

    .stat-value {
        font-size: 1.05rem !important;
    }

    .calendar-panel {
        padding: 15px;
    }
    .calendar-header { margin-bottom: 10px; }
    .calendar-header h2 { font-size: 1.1rem; }
    .calendar-header button { padding: 5px 12px; }
    .days-grid { gap: 4px; }
    .day { border-radius: 8px; padding-top: 2px; }
    .day-number { font-size: 0.75rem; padding-left: 4px; }
    .mini-moon { width: 20px; height: 20px; margin-bottom: 4px; }
}





/* Стилізація заголовка над таблицею */
.table-header-box {
    text-align: center;
    margin-bottom: 20px;
    padding: 10px;
}

.table-header-box h3 {
    color: #243385; /* Колір як у ваших заголовків */
    font-size: 1.8rem;
    margin-bottom: 5px;
}

/* Специфічні стилі для таблиці посівів */
.sowing-table {
    background-color: rgba(255, 255, 255, 0.05); /* Напівпрозорий фон для темної теми */
}

.sowing-table td {
    font-size: 1.1rem;
    color: #1a1a1a; /* Колір тексту для світлого фону ваших карток */
}

/* Кольорові індикатори фаз */
.phase-crescente {
    color: #1976d2 !important; /* Синій для росту */
    font-weight: bold;
    position: relative;
}

.phase-crescente::before {
    content: "🌙↑ ";
    font-size: 0.9rem;
}

.phase-calante {
    color: #d32f2f !important; /* Червоний/Помаранчевий для спадання */
    font-weight: bold;
}

.phase-calante::before {
    content: "🌙↓ ";
    font-size: 0.9rem;
}

/* Адаптація для мобілок */
@media (max-width: 600px) {
    .sowing-table th:nth-child(4), 
    .sowing-table td:nth-child(4) {
        display: none; /* Ховаємо колонку "Notes" на малих екранах для читабельності */
    }
    
    .sowing-table td {
        padding: 12px 8px;
        font-size: 0.95rem;
    }
}










.lunar-summary-container {
    padding: 20px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 15px;
    border: 1px solid rgba(0, 0, 0, 0.1);
}

.lunar-timeline {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-top: 25px;
    position: relative;
    padding-bottom: 20px;
}

/* Лінія посередині */
.lunar-timeline::before {
    content: '';
    position: absolute;
    top: 45px;
    left: 5%;
    right: 5%;
    height: 2px;
    background: linear-gradient(90deg, #d32f2f, #1976d2);
    z-index: 0;
}

.timeline-step, .timeline-point {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    z-index: 1;
}

.phase-icon {
    font-size: 1.5rem;
    margin-bottom: 5px;
    background: #fff;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.phase-date { font-weight: bold; font-size: 0.9rem; margin-top: 15px; }
.phase-name { font-size: 0.8rem; color: #666; }
.phase-action { 
    font-size: 0.75rem; 
    margin-top: 5px; 
    padding: 2px 6px; 
    background: #eee; 
    border-radius: 4px;
    font-weight: 600;
}

/* Маркери точок (чверті та молодик) */
.point-marker {
    width: 12px;
    height: 12px;
    background: #243385;
    border-radius: 50%;
    margin-top: 40px;
    border: 2px solid #fff;
}

.new-moon { background: #000; }
.point-info { font-size: 0.75rem; margin-top: 8px; line-height: 1.2; }

/* Кольори для фаз */
.calante .phase-action { color: #d32f2f; border: 1px solid #d32f2f; background: #fff5f5; }
.crescente .phase-action { color: #1976d2; border: 1px solid #1976d2; background: #f0f7ff; }

/* Адаптація для мобільних */
@media (max-width: 768px) {
    .lunar-timeline {
        flex-direction: column;
        align-items: flex-start;
        padding-left: 30px;
    }
    .lunar-timeline::before {
        left: 35px;
        top: 0;
        bottom: 0;
        width: 2px;
        height: 100%;
    }
    .timeline-step, .timeline-point {
        flex-direction: row;
        gap: 20px;
        margin-bottom: 15px;
        text-align: left;
    }
    .point-marker { margin-top: 0; margin-left: -5px; }
    .phase-date { margin-top: 0; }
}
</style>
</style>	
	<?php require '../bloc/style.php';?>
	<?php require '../bloc/body.php';?> 
	 <header>
      <div class="hero" aria-hidden="true">
        <picture>
          <source media="(min-width: 992px)" srcset="../img/Giardino-tablet1.jpg" type="image/avif">
          <source media="(min-width: 600px)" srcset="../img/Giardino-mobile.jpg" type="image/webp">
          <img src="../img/Giardino-mobile.jpg" alt="Immagine giardino - Giardini italiani" width="1920" height="1080" fetchpriority="high" loading="eager">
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
   <h2>Seminare con la Luna</h2>
   <hr>   
   Guida pratica
   <p>
     al giardinaggio.</div>	  
    </header>
  <div class="container">
<main id="main" tabindex="-1">

<!--
<nav aria-label="breadcrumbs" class="wood-breadcrumbs-container">
-->

<nav aria-label="breadcrumbs" >
  <ul class="breadcrumbs">
    <li><a href="https://giardino.bio/index.php">Home</a></li>
    <li><a href="https://giardino.bio/Consigli.php">Consigli</a></li>
    <li><a href="https://giardino.bio/Consigli/">Calendario lunare</a></li>
    <li aria-current="page">Calendario lunare di marzo</li>
  </ul>
</nav>

<section class="full-width-section">



 <article>

   <div class="wood-container">
    <h1>🌙 Marzo nell'Orto: Il Risveglio</h1>
	<p>Semine, potature e segreti per un raccolto abbondante.</p>
</div>




<div class="accordion">
    <div class="accordion-item">
        <button class="accordion-header">

		Mostra il Calendario Lunare Interattivo
	
	<hr>
		
	<div class="accordion-header-moon">
<div class="main-moon-container"></div>
<span class="calendar-text" style="color: #000DFF;">visualizza l'intero calendario</span>
</div>	
		
		
	
		</button>
        
        <div class="accordion-content">


<div class="lunar-widget-container">



    <div class="stars-container" id="stars"></div>

    <div class="app-wrapper">
        <div class="today-panel">
            <h1 class="today-title">Luna Oggi</h1>
            <div class="today-date" id="current-date-text"></div>
            
<div class="main-moon-container"></div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Illuminazione</div>
                    <div class="stat-value" id="illumination-text">0%</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Fase</div>
                    <div class="stat-value" id="phase-name-text" style="font-size: 0.9rem;">-</div>
                </div>
                <div class="stat-card full-width">
                    <div class="stat-label">Segno Zodiacale</div>
                    <div class="stat-value" id="zodiac-text">-</div>
                </div>
                <div class="stat-card full-width">
                    <div class="stat-label">Sorgere / Tramontare</div>
                    <div class="stat-value" id="rise-set-text" style="font-size: 1rem;">--:-- / --:--</div>
                </div>
            </div>
        </div>

        <div class="calendar-panel">
            <div class="calendar-header">
                <button id="prev-month">&larr;</button>
                <h2 id="calendar-month-year">Marzo 2026</h2>
                <button id="next-month">&rarr;</button>
            </div>
            
            <div class="weekdays">
                <div>Lun</div><div>Mar</div><div>Mer</div><div>Gio</div><div>Ven</div><div>Sab</div><div>Dom</div>
            </div>
            
            <div class="days-grid" id="calendar-grid">
                </div>
        </div>
    </div>
   </div>
   
     </div>
	   </div>
	     </div>
    <script>
        // --- Астрономічна Математика ---
        
        // Розрахунок фази (від 0 до 1, де 0 = Молодик, 0.5 = Повня)
        function getMoonPhase(date) {
            // Епоха для розрахунку (Відомий Молодик: 6 січня 2000)
            const epoch = new Date("2000-01-06T12:24:01Z").getTime();
            const synodicMonth = 29.53058867 * 86400000; // в мілісекундах
            let phase = ((date.getTime() - epoch) % synodicMonth) / synodicMonth;
            if (phase < 0) phase += 1;
            return phase;
        }

        // Відсоток освітлення
        function getIllumination(phase) {
            return Math.round((1 - Math.cos(phase * 2 * Math.PI)) / 2 * 100);
        }

        // Приблизний час сходу/заходу залежно від фази
        function getRiseSet(phase) {
            const riseH = (6 + phase * 24) % 24;
            const setH = (18 + phase * 24) % 24;
            
            const formatTime = (time) => {
                let h = Math.floor(time).toString().padStart(2, '0');
                let m = Math.floor((time % 1) * 60).toString().padStart(2, '0');
                return `${h}:${m}`;
            };
            return `${formatTime(riseH)} / ${formatTime(setH)}`;
        }

        // Приблизний знак Зодіаку Місяця (екліптична довгота)
        function getZodiac(date) {
            const signs = [
                "Ariete ♈", "Toro ♉", "Gemelli ♊", "Cancro ♋", 
                "Leone ♌", "Vergine ♍", "Bilancia ♎", "Scorpione ♏", 
                "Sagittario ♐", "Capricorno ♑", "Acquario ♒", "Pesci ♓"
            ];
            const epoch = new Date('2000-01-01T00:00:00Z').getTime();
            const days = (date.getTime() - epoch) / 86400000;
            // 218.316 = Довгота в епоху, 13.176396 = градусів на день
            let longitude = (218.316 + 13.176396 * days) % 360;
            if (longitude < 0) longitude += 360;
            return signs[Math.floor(longitude / 30)];
        }

        // Назва фази (Італійською)
        function getPhaseName(phase) {
            if (phase <= 0.02 || phase >= 0.98) return "Luna Nuova";
            if (phase < 0.23) return "Luna Crescente";
            if (phase <= 0.27) return "Primo Quarto";
            if (phase < 0.48) return "Gibbosa Crescente";
            if (phase <= 0.52) return "Luna Piena";
            if (phase < 0.73) return "Gibbosa Calante";
            if (phase <= 0.77) return "Ultimo Quarto";
            return "Luna Calante";
        }

        // --- Генерація SVG Місяця ---
        function createMoonSVG(phase) {
            // Створюємо динамічний векторний шлях (тінь Місяця)
            let sweep = phase <= 0.5 ? 0 : 1;
            let mag = Math.cos(phase * 2 * Math.PI);
            let rx = 50 * Math.abs(mag);

            // Якщо фаза 0 (Молодик) або 1
            if (phase <= 0.01 || phase >= 0.99) {
                return `<svg viewBox="0 0 100 100" width="100%" height="100%">
                            <circle cx="50" cy="50" r="49" fill="#1a1c23" stroke="#ffffff33" stroke-width="1"/>
                        </svg>`;
            }
            // Повня
            if (phase >= 0.49 && phase <= 0.51) {
                return `<svg viewBox="0 0 100 100" width="100%" height="100%" style="filter: drop-shadow(0 0 10px #fff);">
                            <circle cx="50" cy="50" r="49" fill="#f9fafb"/>
                        </svg>`;
            }

            // Малюємо освітлену частину
            let d;
            if (phase < 0.5) {
                // Зростаючий (Світло справа)
                sweep = phase < 0.25 ? 0 : 1;
                d = `M 50,1 A 49,49 0 0,1 50,99 A ${rx},49 0 0,${sweep} 50,1 Z`;
            } else {
                // Спадаючий (Світло зліва)
                sweep = phase < 0.75 ? 1 : 0;
                d = `M 50,1 A 49,49 0 0,0 50,99 A ${rx},49 0 0,${sweep} 50,1 Z`;
            }

            return `
                <svg viewBox="0 0 100 100" width="100%" height="100%">
                    <circle cx="50" cy="50" r="49" fill="#1a1c23" />
                    <path d="${d}" fill="#f9fafb" />
                    <circle cx="50" cy="50" r="49" fill="none" stroke="#ffffff33" stroke-width="1"/>
                </svg>
            `;
        }


        // --- Логіка Інтерфейсу ---
        let currentDate = new Date(); // Зчитає сьогоднішню дату (з ОС)
        const monthNames = ["Gennaio", "Febbraio", "Marzo", "Aprile", "Maggio", "Giugno", "Luglio", "Agosto", "Settembre", "Ottobre", "Novembre", "Dicembre"];

        function updateTodayView(date) {
            const phase = getMoonPhase(date);
            
            document.getElementById('current-date-text').innerText = 
                `${date.getDate()} ${monthNames[date.getMonth()]} ${date.getFullYear()}`;
            
            // Генеруємо SVG місяця один раз
const moonSVG = createMoonSVG(phase);

// Знаходимо всі контейнери для місяця на сторінці
const moonContainers = document.querySelectorAll('.main-moon-container');

// Вставляємо місяць у кожен знайдений контейнер
moonContainers.forEach(container => {
    container.innerHTML = moonSVG;
});
            document.getElementById('illumination-text').innerText = `${getIllumination(phase)}%`;
            document.getElementById('phase-name-text').innerText = getPhaseName(phase);
            document.getElementById('zodiac-text').innerText = getZodiac(date);
            document.getElementById('rise-set-text').innerText = getRiseSet(phase);
        }

        function renderCalendar(month, year) {
            const grid = document.getElementById('calendar-grid');
            grid.innerHTML = '';
            document.getElementById('calendar-month-year').innerText = `${monthNames[month]} ${year}`;

            // Перший день місяця (0 - неділя, переводимо в понеділок як 1)
            let firstDay = new Date(year, month, 1).getDay();
            firstDay = firstDay === 0 ? 6 : firstDay - 1; 

            const daysInMonth = new Date(year, month + 1, 0).getDate();

            // Пусті клітинки
            for (let i = 0; i < firstDay; i++) {
                grid.innerHTML += `<div class="day empty"></div>`;
            }

            const today = new Date();

            // Дні місяця
            for (let day = 1; day <= daysInMonth; day++) {
                const dateObj = new Date(year, month, day);
                const phase = getMoonPhase(dateObj);
                const isToday = (day === today.getDate() && month === today.getMonth() && year === today.getFullYear());
                
                const dayEl = document.createElement('div');
                dayEl.className = `day ${isToday ? 'today' : ''}`;
                dayEl.innerHTML = `
                    <span class="day-number">${day}</span>
                    <div class="mini-moon">${createMoonSVG(phase)}</div>
                `;

                // При кліку на день в календарі - оновлюємо "Сьогоднішню" панель цим днем
                dayEl.addEventListener('click', () => updateTodayView(dateObj));

                grid.appendChild(dayEl);
            }
        }

        // Обробка подій кнопок
        document.getElementById('prev-month').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate.getMonth(), currentDate.getFullYear());
        });

        document.getElementById('next-month').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate.getMonth(), currentDate.getFullYear());
        });

// --- Ефект Паралаксу Зірок ---
        const stars = document.getElementById('stars');

        // 1. Для ПК (рух мишею)
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth - 0.5) * 20;
            const y = (e.clientY / window.innerHeight - 0.5) * 20;
            stars.style.transform = `translate(${x}px, ${y}px)`;
        });

        // 2. Для мобільних (ведення пальцем по екрану)
        document.addEventListener('touchmove', (e) => {
            if(e.touches.length > 0) {
                const touch = e.touches[0];
                const x = (touch.clientX / window.innerWidth - 0.5) * 20;
                const y = (touch.clientY / window.innerHeight - 0.5) * 20;
                stars.style.transform = `translate(${x}px, ${y}px)`;
            }
        });

        // 3. Супер-фішка для мобільних: Гіроскоп (нахил телефону)
        window.addEventListener('deviceorientation', (e) => {
            // e.gamma - нахил вліво/вправо, e.beta - нахил вперед/назад
            if (e.gamma !== null && e.beta !== null) {
                // Обмежуємо значення, щоб зорі не "відлітали" занадто далеко
                let gamma = Math.max(-45, Math.min(45, e.gamma)); 
                let beta = Math.max(-45, Math.min(45, e.beta));
                
                const x = (gamma / 45) * 15; 
                const y = (beta / 45) * 15;
                
                stars.style.transform = `translate(${x}px, ${y}px)`;
            }
        });
        // Ініціалізація
        updateTodayView(currentDate);
        renderCalendar(currentDate.getMonth(), currentDate.getFullYear());

    </script>







 <div class="grid-item grid-item--wide">
<div class="article-body">


<div class="grid-item grid-item--wide">
   





    <h3 id="dynamic-march-title" style="text-align:center;">🌙 Fasi Lunari - Marzo</h3>
    
    <div id="dynamic-lunar-cards" class="article-body-center">
        <p style="text-align:center;">Calcolo fasi lunari in corso...</p>
    </div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    // 1. Визначаємо поточний рік і оновлюємо заголовок
    const currentYear = new Date().getFullYear();
    document.getElementById('dynamic-march-title').innerText = `🌙 Fasi Lunari - Marzo ${currentYear}`;

    // 2. Формула розрахунку фази Місяця (використовує вашу існуючу логіку)
    const epoch = new Date("2000-01-06T12:24:01Z").getTime();
    const synodicMonth = 29.53058867 * 86400000;
    
    function getPhase(date) {
        let phase = ((date.getTime() - epoch) % synodicMonth) / synodicMonth;
        return phase < 0 ? phase + 1 : phase;
    }

    // 3. Шукаємо дати Повні та Молодика для березня поточного року
    let fullMoonDay = 0;
    let newMoonDay = 0;

    for (let day = 1; day <= 31; day++) {
        let phase = getPhase(new Date(currentYear, 2, day, 12, 0, 0)); // 2 = Березень
        
        // Повня (близько 0.5)
        if (phase >= 0.47 && phase <= 0.53 && fullMoonDay === 0) fullMoonDay = day;
        // Молодик (близько 0 або 1)
        if ((phase >= 0.96 || phase <= 0.04) && newMoonDay === 0) newMoonDay = day;
    }

    // 4. Будуємо HTML карток залежно від того, що йде раніше
    const container = document.getElementById('dynamic-lunar-cards');
    let cardsHTML = '';

    if (fullMoonDay < newMoonDay) {
        // Сценарій 2026 року (Спочатку Повня, потім Молодик)
        
        // Блок 1: Початок місяця (Вирішує проблему 1 і 2 березня!)
        if (fullMoonDay > 1) {
            cardsHTML += `
            <div class="moon-card moon-card--waxing">
                <div class="moon-card__title"><strong>🌒 Crescente</strong></div>
                <div class="moon-card__date">1 - ${fullMoonDay - 1} Mar</div>
                <p style="font-size: 0.85rem; opacity: 0.8;">Semina ortaggi da frutto.</p>
            </div>`;
        }

        // Блок 2: Повня та спадання
        cardsHTML += `
        <div class="moon-card moon-card--waning">
            <div class="moon-card__title"><strong>🌕 Piena: ${fullMoonDay} Mar</strong></div>
            <hr class="moon-divider">
            <div class="moon-card__date">${fullMoonDay} - ${newMoonDay - 1} Mar (Calante)</div>
            <p style="font-size: 0.85rem; opacity: 0.8;">Potatura e semina radici.</p>
        </div>`;

        // Блок 3: Молодик та ріст (З виправленим кольором тексту!)
        cardsHTML += `
        <div class="moon-card" style="background: linear-gradient(135deg, #1f2937, #000); color: #fff; border: 1px solid #4b5563;">
            <div class="moon-card__title"><strong>🌑 Nuova: ${newMoonDay} Mar</strong></div>
            <hr class="moon-divider" style="background: rgba(255,255,255,0.3);">
            <div class="moon-card__date">${newMoonDay} - 31 Mar (Crescente)</div>
            <p style="font-size: 0.95rem; color: #ffffff !important; font-weight: 600;">Giorno di riposo: non seminare il ${newMoonDay}.</p>
        </div>`;
        
    } else {
        // Сценарій інших років (Спочатку Молодик, потім Повня)
        if (newMoonDay > 1) {
            cardsHTML += `
            <div class="moon-card moon-card--waning">
                <div class="moon-card__title"><strong>🌘 Calante</strong></div>
                <div class="moon-card__date">1 - ${newMoonDay - 1} Mar</div>
                <p style="font-size: 0.85rem; opacity: 0.8;">Potatura e radici.</p>
            </div>`;
        }

        cardsHTML += `
        <div class="moon-card" style="background: linear-gradient(135deg, #1f2937, #000); color: #fff; border: 1px solid #4b5563;">
            <div class="moon-card__title"><strong>🌑 Nuova: ${newMoonDay} Mar</strong></div>
            <hr class="moon-divider" style="background: rgba(255,255,255,0.3);">
            <div class="moon-card__date">${newMoonDay} - ${fullMoonDay - 1} Mar (Crescente)</div>
            <p style="font-size: 0.95rem; color: #ffffff !important; font-weight: 600;">Giorno di riposo: non seminare il ${newMoonDay}.</p>
        </div>`;

        cardsHTML += `
        <div class="moon-card moon-card--waning">
            <div class="moon-card__title"><strong>🌕 Piena: ${fullMoonDay} Mar</strong></div>
            <hr class="moon-divider">
            <div class="moon-card__date">${fullMoonDay} - 31 Mar (Calante)</div>
            <p style="font-size: 0.85rem; opacity: 0.8;">Potatura e semina radici.</p>
        </div>`;
    }

    // Виводимо згенеровані картки на сторінку
    container.innerHTML = cardsHTML;
});
</script>

	
	
	
	
	
</div>









<div class="grid-item">
    <h3>📅 Fasi Lunari di Marzo 2026</h3>
    <ul class="task-list">
        <li><strong>Luna Piena:</strong> 3 Marzo (Ideale per concimare)</li>
        <li><strong>Ultimo Quarto:</strong> 11 Marzo (Inizio Luna Calante)</li>
        <li><strong>Luna Nuova:</strong> 19 Marzo (Riposo vegetativo)</li>
        <li><strong>Primo Quarto:</strong> 26 Marzo (Inizio Luna Crescente)</li>
    </ul>
</div>


<div class="grid-item grid-item--wide">
    <div class="table-header-box">
        <h3>🌱 Tabella delle Semine di Marzo</h3>
        <p>Segui le fasi lunari per massimizzare il successo del tuo orto.</p>
    </div>
    
    <div class="table-container">
        <table class="modern-table sowing-table">
            <thead>
                <tr>
                    <th>Ortaggio</th>
                    <th>Fase Lunare</th>
                    <th>Metodo</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>🍅 Pomodori</strong></td>
                    <td class="phase-crescente">Crescente</td>
                    <td>Semenzaio</td>
                    <td>Tenerli al caldo (min 20°C)</td>
                </tr>
                <tr>
                    <td><strong>🥬 Insalata (Lattuga)</strong></td>
                    <td class="phase-crescente">Crescente</td>
                    <td>Pieno campo</td>
                    <td>Resiste bene ai piccoli sbalzi</td>
                </tr>
                <tr>
                    <td><strong>🥕 Carote</strong></td>
                    <td class="phase-calante">Calante</td>
                    <td>Pieno campo</td>
                    <td>Terreno soffice, senza sassi</td>
                </tr>
                <tr>
                    <td><strong>🧄 Cipolle & Aglio</strong></td>
                    <td class="phase-calante">Calante</td>
                    <td>Pieno campo</td>
                    <td>Distanza 15cm tra i bulbi</td>
                </tr>
                <tr>
                    <td><strong>🍆 Melanzane</strong></td>
                    <td class="phase-crescente">Crescente</td>
                    <td>Semenzaio</td>
                    <td>Crescita lenta, anticipare ora</td>
                </tr>
                <tr>
                    <td><strong>🥔 Patate</strong></td>
                    <td class="phase-calante">Calante</td>
                    <td>Pieno campo</td>
                    <td>Interrare a 10-15cm di profondità</td>
                </tr>
                <tr>
                    <td><strong>🌿 Basilico</strong></td>
                    <td class="phase-crescente">Crescente</td>
                    <td>Vaso / Indoor</td>
                    <td>Molta luce, teme il freddo notturno</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>


<div class="moon-today" id="moonToday">
<!--    <div class="moon-today-card">
        <span class="moon-today-label">🌙 Oggi in Italia</span>
        <span class="moon-today-value" id="moonTodayValue">Caricamento...</span>
    </div>-->
</div>

<div class="article-body-center">
    <div class="moon-card moon-card--waning">
        <div class="moon-card__title">
            <span class="moon-icon">🌘</span>
            <strong>Luna Calante</strong>
        </div>
        <hr class="moon-divider">
        <div class="moon-card__date">4 - 17 Marzo</div>
    </div>

    <div class="moon-card moon-card--waxing">
        <div class="moon-card__title">
            <span class="moon-icon">🌒</span>
            <strong>Luna Crescente</strong>
        </div>
        <hr class="moon-divider">
        <div class="moon-card__date">1 - 2 Marzo | 19 - 31 Marzo</div>
    </div>
</div>

</div>
</div>



  <div class="wood-container">
    <h2>🌍 Regola del Microclima:</h2>
	</div>
	 <div class="grid-item grid-item--wide">
	 
		<div class="article-body">
	    <p>Vivi in Liguria (es. Genova),
		in Sicilia o vicino al mare? Sei in anticipo di 15 giorni! Vivi in montagna 
		(Alpi/Appennini)? Il rischio di gelate è alto, aspetta aprile per i trapianti all'aperto.
	</p>
</div> 
</div>

	  <div class="wood-container">
	<h2>Luna Calante</h2>
	<p>(Radici, potature e concimazioni)</p>
	</div>
	 <div class="grid-item grid-item--wide">
 <div class="zone-box">
                <span class="zone-badge badge-nord">🔵 Nord</span>
                <ul class="task-list prune">
                    <li>Potatura di meli, peri, kiwi e vite (prima che piangano).</li>
                    <li>Semina in semenzaio: porri, cipolle, sedano.</li>
                </ul>
            </div>
            <div class="zone-box">
                <span class="zone-badge badge-centro">🟡 Centro</span>
                <ul class="task-list prune">
                    <li>Fine potatura dell'olivo.</li>
                    <li>Semina all'aperto: carote, ravanelli, spinaci, barbabietole.</li>
                </ul>
            </div>
            <div class="zone-box">
                <span class="zone-badge badge-sud">🔴 Sud e Isole</span>
                <ul class="task-list">
                    <li>Raccolta degli ultimi agrumi invernali.</li>
                    <li>Messa a dimora di patate e topinambur.</li>
                </ul>
            </div>
</div>

  <div class="wood-container">
    <h2>Luna Crescente </h2>
	</div>
	 <div class="grid-item grid-item--wide">
	 		<div class="article-body">

 <div class="zone-box">
                <span class="zone-badge badge-nord">🔵 Nord</span>
                <ul class="task-list">
                    <li>Semina protetta (al caldo): pomodori, peperoni, melanzane, basilico.</li>
                    <li>Innesti a spacco sui fruttiferi.</li>
                </ul>
            </div>
            <div class="zone-box">
                <span class="zone-badge badge-centro">🟡 Centro</span>
                <ul class="task-list">
                    <li>Trapianto all'aperto di lattughe, bietole e cicorie.</li>
                    <li>Semina all'aperto: piselli, fave, fagiolini precoci.</li>
                </ul>
            </div>
            <div class="zone-box">
                <span class="zone-badge badge-sud">🔴 Sud e Isole</span>
                <ul class="task-list">
                    <li>Semina e trapianto all'aperto: pomodori, zucchine, cetrioli, meloni.</li>
                    <li>Innesti a corona sugli agrumi.</li>
                </ul>
            </div>

</div>


	 

	</div>
    <h2>💡 I 6 Segreti di Marzo</h2>
   <div class="wood-container">
    <h2>🪴 Orto sul Balcone</h2>
	</div>
	 <div class="grid-item grid-item--wide">
	     		<div class="article-body">
    <figure class="modern-photo-block">
        <img 
            src="../img/cura/Potatura_Olivo_004.jpg" 
            alt="Vaso Policonico" 
            class="responsive-img"
			loading="lazy"
        >
    </figure>
            <p>Prepara vasi profondi (30-40cm) per i pomodorini. Semina il basilico,
			ma <strong>tienilo in casa</strong> dietro una finestra luminosa: 
			le notti di marzo lo ucciderebbero.</p>
</div>
	 
	 


</div>

   <div class="wood-container">
    <h2>🤝 Consociazione d'Oro</h2>
	</div>
	 <div class="grid-item grid-item--wide">
	            <p>Semini le carote? <strong>Aggiungi le cipolle vicino!</strong>
			È la coppia perfetta: l'odore della cipolla allontana la mosca 
			della carota, e viceversa.</p>
	 </div>
	
	   <div class="wood-container">
    <h2>🦠 Prevenzione Malattie</h2>
	 </div>
	   <div class="grid-item grid-item--wide">
	   		<div class="article-body">
    <figure class="modern-photo-block">
        <img 
            src="../img/cura/Potatura_Olivo_005.jpg" 
            alt="tipo di taglio" 
            class="responsive-img"
			loading="lazy">
    </figure>
            <p>Attenzione alla <strong>Bolla del pesco</strong> e al Corineo: 
			fate un trattamento con <strong>poltiglia bordolese (verderame)</strong> 
			prima che i fiori si aprano. Evitate ristagni d'acqua.</p>
</div>

 </div>

    <div class="wood-container">
    <h2>🛡️ Allerta Parassiti</h2>
	 </div>
	    <div class="grid-item grid-item--wide">
            <p>Le piogge risvegliano <strong>lumache e chiocciole</strong>, 
			pronte a divorare l'insalata. Crea barriere con cenere di legna 
			o usa trappole ecologiche alla birra.</p>

 </div>
     <div class="wood-container">
    <h2>💧 Regola dell'Acqua</h2>
	 </div>
	    <div class="grid-item grid-item--wide">
            <p>A marzo <strong>si annaffia solo al mattino</strong>. 
			L'acqua residua nel terreno di sera, unita al calo termico
			notturno, può far gelare le radici tenere.</p>

 </div>
      <div class="wood-container">
    <h2>🌸 Fiori e Aromatiche</h2>
	 </div>
	    <div class="grid-item grid-item--wide">
            <p>Non solo ortaggi! È il momento di potare le rose (Luna Calante) 
			e seminare tageti, calendule e nasturzi (Luna Crescente)
			per attirare preziose api nel vostro orto.</p>

 </div>
 
  <h2>❓ Domande Frequenti (FAQ) - Marzo nell'Orto</h2>
       <div class="wood-container">
    <h2>Quando piantare i pomodori a marzo?</h2>
	 </div>
	    <div class="grid-item grid-item--wide">
            <p>Al Nord e al Centro si seminano solo in semenzaio riscaldato (Luna Crescente). 
			Al Sud e sulle coste si possono iniziare i trapianti all'aperto se non c'è rischio di gelate.</p>

 </div>
        <div class="wood-container">
    <h2>Si può potare con la luna crescente?</h2>
	 </div>
	    <div class="grid-item grid-item--wide">
            <p>È sconsigliato. La potatura (soprattutto di vite e alberi da frutto)
			va fatta sempre in <strong>Luna Calante</strong>, per evitare un'eccessiva 
			fuoriuscita di linfa ("pianto" della pianta).</p>

 </div>
 
 
</article>




  </div>
</section>


<div class="lightbox" id="lightbox" aria-hidden="true">
    <button class="lightbox-close" id="lightboxClose" aria-label="chiudere">&times;</button>
    <img src="" alt="Immagine ingrandita" class="lightbox-img" id="lightboxImg">
</div>




<script>
// Створюємо функцію, яка містить усю логіку лайтбоксу
let lightboxInitialized = false;

function initLightbox() {
    // Якщо вже ініціалізовано — зупиняємо виконання, щоб не дублювати
    if (lightboxInitialized) return;
    lightboxInitialized = true;

    const images = document.querySelectorAll('.responsive-img');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const closeBtn = document.getElementById('lightboxClose');

    if (images.length > 0 && lightbox) {
        images.forEach(img => {
            img.addEventListener('click', function(e) {
                const source = this.getAttribute('src');
                const altText = this.getAttribute('alt'); 

                lightboxImg.setAttribute('src', source); 
                if (altText) lightboxImg.setAttribute('alt', altText);

                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden'; 
            });
        });
    }

    const closeLightbox = () => {
        lightbox.classList.remove('active');
        document.body.style.overflow = ''; 
        setTimeout(() => {
            lightboxImg.setAttribute('src', '');
        }, 400); 
    };

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    
    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox.classList.contains('active')) {
            closeLightbox();
        }
    });
}

// Запускаємо скрипт ТІЛЬКИ після першої взаємодії користувача зі сторінкою
const userEvents = ['scroll', 'pointerdown', 'keydown', 'touchstart'];

userEvents.forEach(ev => {
    // { passive: true, once: true } означає, що подія спрацює лише один раз і не буде гальмувати скрол
    window.addEventListener(ev, initLightbox, { passive: true, once: true });
});
</script>


   </main>
    <footer>

<a
  class="fb-custom-share"
  href="https://www.facebook.com/sharer/sharer.php?u=https://giardino.bio/cura/Potatura_olivo.php"
  target="_blank"
  rel="noopener"
>
  Condividere
</a>


<script>
    document.querySelectorAll('.accordion-header').forEach(button => {
        button.addEventListener('click', () => {
            const accordionContent = button.nextElementSibling;
            
            // Перемикаємо клас для стрілочки
            button.classList.toggle('active');
            
            // Логіка плавного відкриття/закриття на будь-яку висоту
            if (button.classList.contains('active')) {
                accordionContent.classList.add('open');
                // Динамічно задаємо точну висоту контенту (щоб календар не обрізався)
                accordionContent.style.maxHeight = accordionContent.scrollHeight + "px";
            } else {
                accordionContent.classList.remove('open');
                // Ховаємо назад
                accordionContent.style.maxHeight = 0;
            }
        });
    });

    // Фікс для ресайзу екрану: якщо повернути телефон горизонтально, висота перерахується
    window.addEventListener('resize', () => {
        document.querySelectorAll('.accordion-header.active').forEach(button => {
            const accordionContent = button.nextElementSibling;
            accordionContent.style.maxHeight = accordionContent.scrollHeight + "px";
        });
    });
</script>


  <?php require '../bloc/footer.php';?> 