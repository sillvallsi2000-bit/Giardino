<?php require '../bloc/head.php';?>
 <!-- Title & SEO -->
  <title itemprop="headline">Calendario lunare: influenza della luna su piante e giardino | Giardino.bio</title>
  <meta name="description" content="Scopri il calendario lunare di Giardino.bio: guida pratica alle fasi lunari per semina, potatura e trapianti. Ottimizza la crescita delle tue piante in armonia con la luna.">
  <meta name="keywords" content="calendario lunare, fasi lunari giardinaggio, quando piantare, luna crescente calante, semina luna, potatura luna, giardinaggio sostenibile, giardino.bio">
  <link rel="canonical" href="https://giardino.bio/Consigli/calendario_lunare.php">
  <meta name="author" content="Redazione Giardino.bio">

  <!-- Open Graph / social -->
  <meta property="og:title" content="Calendario lunare: influenza della luna su piante e giardino | Giardino.bio">
  <meta property="og:site_name" content="giardino.bio">
  <meta property="og:url" content="https://giardino.bio/Consigli/calendario_lunare.php">
  <meta property="og:description" content="Scopri il calendario lunare di Giardino.bio: guida pratica alle fasi lunari per semina, potatura e trapianti. Ottimizza la crescita delle tue piante in armonia con la luna.">
  <meta property="og:image" content="https://giardino.bio/img/facebook/calendario_lunare.jpg">
  <meta property="og:image:width" content="968">
  <meta property="og:image:height" content="504">
  <meta name="twitter:card" content="summary_large_image">
  <meta property="og:type" content="website">

	<?php require '../bloc/head2.php';?>  
	<?php require 'bloc/lunare_style.php';?>  	
	<?php require '../bloc/style.php';?>
	<?php require '../bloc/body.php';?> 
	 <header>
      <div class="hero" aria-hidden="true">
        <picture>
          <source media="(min-width: 992px)" srcset="../img/Giardino-tablet1.jpg" type="image/avif">
          <source media="(min-width: 600px)" srcset="../img/Giardino-mobile.jpg" type="image/webp">
          <img src="../img/Giardino-mobile.jpg" alt="Immagine giardino - Giardini italiani" width="1920" height="1080" fetchpriority="high" loading="eager" decoding="async">
        </picture>
      </div>
      <div class="overlay" aria-hidden="true"></div>
<script>
(() => {
  const heroImg = document.querySelector('.hero img');
  const header = document.querySelector('header');
  if (!heroImg || !header) return;

  let latestScroll = 0;
  let ticking = false;

  function update() {
    // Рахуємо тільки якщо header видно на екрані
    if (latestScroll <= header.offsetHeight) {
      const speed = 0.35;
      heroImg.style.transform = `translateY(${latestScroll * speed}px)`;
    }
    ticking = false;
  }

  window.addEventListener('scroll', () => {
    latestScroll = window.scrollY;
    if (!ticking) {
      window.requestAnimationFrame(update);
      ticking = true;
    }
  }, { passive: true });
})();
</script>

   <div class="sub">
   <h2>Calendario lunare</h2>
   <hr>   
   La forza della luna 
   <p>
     per il benessere delle tue piante.</div>	  
    </header>
  <div class="container">
<main id="main" tabindex="-1">
<nav aria-label="breadcrumbs" >
  <ul class="breadcrumbs">
    <li><a href="https://giardino.bio/index.php">Home</a></li>
    <li><a href="https://giardino.bio/Consigli.php">Consigli</a></li>
    <li aria-current="page">Calendario lunare</li>
  </ul>
</nav>

<section class="full-width-section">



 <article>
        <div class="wood-container">
            <h1>🌙 Calendario lunare: la forza della luna per il benessere delle tue piante</h1>
            <p>Ottimizza il tuo giardino seguendo i cicli naturali.</p>
        </div>
        <section class="grid-item grid-item--wide">
            <p>
                Da secoli, la saggezza contadina ci insegna che non è solo il lavoro umano a far crescere rigoglioso un giardino. 
                Esiste un ritmo invisibile, dettato dalle fasi lunari, che influenza profondamente il movimento della linfa nelle piante e la capacità di germinazione dei semi. 
                Su <strong>Giardino.bio</strong>, abbiamo creato il tuo alleato naturale per un orto e un giardino in perfetto equilibrio.
            </p>
            <h2>Perché seguire le fasi lunari?</h2>
            <p>
                Conoscere il ciclo lunare significa lavorare in sinergia con la natura. Durante la <strong>luna crescente</strong>, la linfa risale verso le parti aeree della pianta, favorendo lo sviluppo di foglie e frutti; è il momento ideale per la semina. 
                Nella <strong>luna calante</strong>, al contrario, l'energia si concentra verso le radici, rendendo questo periodo perfetto per la potatura e il trapianto.
            </p>
           <h3>Come utilizzare il nostro calendario</h3>
            <p>
                Il nostro calendario lunare è stato progettato per offrirti indicazioni chiare e immediate. Che tu stia curando un agrumeto, un olivo o il tuo orto biologico, potrai pianificare ogni attività — dalla semina alla raccolta — nel momento più propizio. 
                Utilizzare questa guida significa meno stress per le tue piante e raccolti più abbondanti e naturali.
            </p>
        </section>
<!--
<div class="accordion">
    <div class="accordion-item">
        <button class="accordion-header">

		Mostra il Calendario Lunare Interattivo
	
	<hr>
		
	<div class="accordion-header-moon">
<div class="main-moon-container"></div>
<span class="calendar-text" style="color: #EDEDED;">visualizza l'intero calendario</span>
</div>	
		
		
	
		</button>
        
        <div class="accordion-content">




     </div>
	   </div>
	     </div>


-->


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















  <div class="wood-container">
    <h2>Calendario Lunare Agricolo</h2>
	</div>
	 <div class="grid-item grid-item--wide">
	 
	 
	 
	 
	<div class="lw-container">
  <div class="lw-header">
    <h3>Calcolo automatico fasi lunari e stagionalità</h3>
    <p></p>
  </div>

  <div class="lw-tabs">
    <button class="lw-tab active" data-action="semina">Semina</button>
    <button class="lw-tab" data-action="potatura">Potatura</button>
    <button class="lw-tab" data-action="raccolto">Raccolto</button>
  </div>

  <div class="lw-inputs">
    <select id="lw-region" class="lw-select" aria-label="Seleziona la tua regione">
      <option value="" disabled selected>🌍 Seleziona Regione...</option>
      <option value="nord">Nord Italia (Clima più freddo)</option>
      <option value="centro">Centro Italia (Clima temperato)</option>
      <option value="sud">Sud e Isole (Clima mite)</option>
    </select>

    <select id="lw-crop" class="lw-select" aria-label="Seleziona la coltura">
      <option value="" disabled selected>🌱 Seleziona Coltura...</option>
      <option value="pomodori">Pomodori</option>
      <option value="patate">Patate</option>
      <option value="viti">Viti</option>
      <option value="olivi">Ulivi</option>
      <option value="zucchine">Zucchine</option>
      <option value="melanzane">Melanzane</option>
      <option value="peperoni">Peperoni</option>
      <option value="cipolle">Cipolle</option>
      <option value="aglio">Aglio</option>
      <option value="carote">Carote</option>
      <option value="lattuga">Lattuga</option>
      <option value="fragole">Fragole</option>
      <option value="cavoli">Cavoli / Broccoli</option>
      <option value="fagioli">Fagioli</option>
      <option value="piselli">Piselli</option>
      <option value="melo">Melo</option>
      <option value="pero">Pero</option>
      <option value="pesco">Pesco</option>
      <option value="limone">Limone</option>
      <option value="basilico">Basilico</option>
    </select>
    
    <select id="lw-month" class="lw-select" aria-label="Seleziona il mese">
      <option value="all" style="font-weight: bold; color: #2c5e1a;">📅 Trova mesi ideali (Tutto l'anno)</option>
      <option value="0">Gennaio</option>
      <option value="1">Febbraio</option>
      <option value="2">Marzo</option>
      <option value="3">Aprile</option>
      <option value="4">Maggio</option>
      <option value="5">Giugno</option>
      <option value="6">Luglio</option>
      <option value="7">Agosto</option>
      <option value="8">Settembre</option>
      <option value="9">Ottobre</option>
      <option value="10">Novembre</option>
      <option value="11">Dicembre</option>
    </select>
  </div>

  <button id="lw-calc-btn" class="lw-btn">Trova Giorni Favorevoli</button>

  <div id="lw-results" class="lw-results-box hidden">
    <p id="lw-summary" class="lw-summary"></p> 
    <div id="lw-method" class="lw-method hidden"></div>
    <ul id="lw-list" class="lw-list"></ul>
  </div>
</div>
<script>
	document.addEventListener('DOMContentLoaded', () => {
  // База агрономічних правил (20 культур)
  const agricolturaRegole = {
    pomodori: { semina: { fase: 'crescente', mesi: [1, 2, 3, 4], metodi: { 1: "in serra (Nord) / semenzaio (Sud)", 2: "in semenzaio", 3: "pieno campo (Sud) / serra (Nord)", 4: "pieno campo" } }, potatura: { fase: 'calante', mesi: [4, 5, 6, 7] }, raccolto: { fase: 'crescente', mesi: [5, 6, 7, 8, 9] } },
    patate: { semina: { fase: 'calante', mesi: [1, 2, 3, 4], metodi: { 1: "pieno campo (solo Sud/Isole)", 2: "pieno campo (Centro/Sud)", 3: "pieno campo (Tutta Italia)", 4: "pieno campo (Nord/Montagna)" } }, potatura: null, raccolto: { fase: 'calante', mesi: [5, 6, 7, 8, 9] } },   
    viti: { semina: { fase: 'crescente', mesi: [0, 1, 2, 10, 11], metodi: { default: "impianto barbatelle in pieno campo" } }, potatura: { fase: 'calante', mesi: [0, 1, 5, 6, 11] }, raccolto: { fase: 'calante', mesi: [7, 8, 9] } },   
    olivi: { semina: { fase: 'crescente', mesi: [1, 2, 3, 8, 9, 10], metodi: { default: "impianto in pieno campo" } }, potatura: { fase: 'calante', mesi: [0, 1, 2, 3, 6, 7] }, raccolto: { fase: 'calante', mesi: [9, 10, 11] } },
    zucchine: { semina: { fase: 'crescente', mesi: [2, 3, 4, 5], metodi: { 2: "in serra/semenzaio", 3: "pieno campo (Sud)", 4: "pieno campo (Tutta Italia)" } }, potatura: null, raccolto: { fase: 'crescente', mesi: [5, 6, 7, 8, 9] } },
    melanzane: { semina: { fase: 'crescente', mesi: [1, 2, 3, 4], metodi: { 1: "semenzaio riscaldato", 3: "trapianto (Sud)", 4: "trapianto in pieno campo" } }, potatura: { fase: 'calante', mesi: [5, 6, 7] }, raccolto: { fase: 'crescente', mesi: [6, 7, 8, 9] } },
    peperoni: { semina: { fase: 'crescente', mesi: [1, 2, 3, 4], metodi: { 1: "semenzaio riscaldato", 4: "trapianto in pieno campo" } }, potatura: { fase: 'calante', mesi: [5, 6, 7] }, raccolto: { fase: 'crescente', mesi: [6, 7, 8, 9] } },
    cipolle: { semina: { fase: 'calante', mesi: [1, 2, 8, 9, 10], metodi: { default: "pieno campo (semina autunnale o primaverile)" } }, potatura: null, raccolto: { fase: 'calante', mesi: [4, 5, 6, 7] } },
    aglio: { semina: { fase: 'calante', mesi: [0, 1, 9, 10, 11], metodi: { default: "piantare gli spicchi in pieno campo" } }, potatura: null, raccolto: { fase: 'calante', mesi: [5, 6, 7] } },
    carote: { semina: { fase: 'calante', mesi: [1, 2, 3, 4, 5, 6], metodi: { default: "semina diretta in pieno campo" } }, potatura: null, raccolto: { fase: 'calante', mesi: [4, 5, 6, 7, 8, 9, 10] } },
    lattuga: { semina: { fase: 'calante', mesi: [1, 2, 3, 4, 7, 8], metodi: { default: "per evitare la pre-fioritura, seminare in luna calante" } }, potatura: null, raccolto: { fase: 'calante', mesi: [3, 4, 5, 6, 9, 10] } },
    fragole: { semina: { fase: 'crescente', mesi: [2, 3, 7, 8], metodi: { 2: "trapianto piantine", 7: "impianto estivo" } }, potatura: { fase: 'calante', mesi: [8, 9] }, raccolto: { fase: 'crescente', mesi: [4, 5, 6] } },
    cavoli: { semina: { fase: 'crescente', mesi: [4, 5, 6, 7], metodi: { default: "semenzaio estivo per trapianto autunnale" } }, potatura: null, raccolto: { fase: 'crescente', mesi: [9, 10, 11, 0, 1] } },
    fagioli: { semina: { fase: 'crescente', mesi: [3, 4, 5, 6], metodi: { default: "semina diretta all'aperto quando non c'è rischio gelo" } }, potatura: null, raccolto: { fase: 'crescente', mesi: [5, 6, 7, 8, 9] } },
    piselli: { semina: { fase: 'crescente', mesi: [1, 2, 9, 10, 11], metodi: { default: "semina autunnale (Sud/Centro) o primaverile (Nord)" } }, potatura: null, raccolto: { fase: 'crescente', mesi: [3, 4, 5] } },
    melo: { semina: { fase: 'crescente', mesi: [0, 1, 2, 9, 10, 11], metodi: { default: "impianto astoni a riposo vegetativo" } }, potatura: { fase: 'calante', mesi: [0, 1, 2, 6, 7] }, raccolto: { fase: 'calante', mesi: [7, 8, 9, 10] } },
    pero: { semina: { fase: 'crescente', mesi: [0, 1, 2, 9, 10, 11], metodi: { default: "impianto a riposo vegetativo" } }, potatura: { fase: 'calante', mesi: [0, 1, 2, 6, 7] }, raccolto: { fase: 'calante', mesi: [7, 8, 9] } },
    pesco: { semina: { fase: 'crescente', mesi: [0, 1, 2, 9, 10, 11], metodi: { default: "impianto a riposo vegetativo" } }, potatura: { fase: 'calante', mesi: [0, 1, 5, 6] }, raccolto: { fase: 'crescente', mesi: [5, 6, 7, 8] } },
    limone: { semina: { fase: 'crescente', mesi: [2, 3, 4], metodi: { default: "trapianto in vaso o pieno campo (solo Sud/zone miti)" } }, potatura: { fase: 'calante', mesi: [5, 6] }, raccolto: { fase: 'crescente', mesi: [10, 11, 0, 1, 2, 3, 4] } },
    basilico: { semina: { fase: 'calante', mesi: [2, 3, 4, 5], metodi: { default: "semina calante per evitare fioritura precoce" } }, potatura: { fase: 'calante', mesi: [5, 6, 7, 8] }, raccolto: { fase: 'crescente', mesi: [5, 6, 7, 8, 9] } }
  };

  function calcolaFaseLunare(date) {
    const year = date.getFullYear();
    const month = date.getMonth() + 1;
    const day = date.getDate();
    let r = year % 100; r %= 19; if (r > 9) { r -= 19; }
    r = ((r * 11) % 30) + parseInt(month) + parseInt(day);
    if (month < 3) { r += 2; }
    r -= (year < 2000) ? 4 : 8.3; 
    r = Math.floor(r + 0.5) % 30; if (r < 0) { r += 30; }

    if (r === 0 || r === 29) return { id: 'nuova', text: 'Luna nuova', icon: '🌑' };
    if (r > 0 && r < 14) return { id: 'crescente', text: 'Luna crescente', icon: '🌒' };
    if (r === 14 || r === 15) return { id: 'piena', text: 'Luna piena', icon: '🌕' };
    return { id: 'calante', text: 'Luna calante', icon: '🌘' };
  }

  const actionBtns = document.querySelectorAll('.lw-tab');
  let currentAction = 'semina';

  actionBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      actionBtns.forEach(b => b.classList.remove('active'));
      e.target.classList.add('active');
      currentAction = e.target.getAttribute('data-action');
      document.getElementById('lw-results').classList.add('hidden');
    });
  });

  const today = new Date();
  // Можна залишити 'all' за замовчуванням, або поточний місяць
  // document.getElementById('lw-month').value = 'all';

  document.getElementById('lw-calc-btn').addEventListener('click', () => {
    const regionSelect = document.getElementById('lw-region');
    const cropSelect = document.getElementById('lw-crop');
    const monthSelect = document.getElementById('lw-month');
    
    if(!regionSelect.value || !cropSelect.value) {
      alert("Per favore, seleziona una regione e una coltura.");
      return;
    }

    const crop = cropSelect.value;
    const monthValue = monthSelect.value; // Може бути 'all' або число
    const year = today.getFullYear(); 

    const actionText = document.querySelector(`.lw-tab.active`).innerText;
    const cropText = cropSelect.options[cropSelect.selectedIndex].text.split(' (')[0];
    const monthText = monthSelect.options[monthSelect.selectedIndex].text.split(' (')[0];
    
    document.getElementById('lw-summary').innerHTML = 
      `Risultati per: <strong>${actionText}</strong> | <strong>${cropText}</strong> | <strong>${monthText}</strong>`;
    
    trovaGiorni(currentAction, crop, monthValue, year);
  });

  function trovaGiorni(azione, coltura, meseSelezionato, anno) {
    const resultsList = document.getElementById('lw-list');
    const resultsArea = document.getElementById('lw-results');
    
    resultsList.innerHTML = ''; 
    const regola = agricolturaRegole[coltura][azione];

    // Якщо дія не застосовується до культури (напр. обрізка моркви)
    if (regola === null || regola === undefined) {
      let msg = "Questa azione non è applicabile per questa coltura.";
      if (azione === 'potatura') {
        msg = "✂️ Questa coltura non richiede potatura.";
      }
      resultsList.innerHTML = `<li class="lw-warning" style="background:#e3f2fd; color:#1565c0;">${msg}</li>`;
      resultsArea.classList.remove('hidden');
      return;
    }

    // Визначаємо, які місяці перевіряти
    let mesiDaControllare = meseSelezionato === 'all' ? regola.mesi : [parseInt(meseSelezionato)];

    // Якщо вибрано конкретний місяць, і він не підходить
    if (meseSelezionato !== 'all' && !regola.mesi.includes(mesiDaControllare[0])) {
      resultsList.innerHTML = `<li class="lw-warning">⚠️ In questo mese non è consigliato effettuare questa operazione. Attendi il periodo giusto.</li>`;
      resultsArea.classList.remove('hidden');
      return;
    }

    let trovatoQualcosa = false;

    // Проходимо по кожному дозволеному місяцю
    mesiDaControllare.sort((a, b) => a - b).forEach(m => {
      let giorniFavorevoli = [];
      const giorniNelMese = new Date(anno, m + 1, 0).getDate();

      for (let giorno = 1; giorno <= giorniNelMese; giorno++) {
        const dataCorrente = new Date(anno, m, giorno);
        const faseLunare = calcolaFaseLunare(dataCorrente);

        if (faseLunare.id === regola.fase) {
          giorniFavorevoli.push({ giorno: giorno, fase: faseLunare });
        }
      }

      if (giorniFavorevoli.length > 0) {
        trovatoQualcosa = true;
        
        // Отримуємо метод посадки/догляду саме для цього місяця
        let metodoText = "";
        if (regola.metodi) {
          metodoText = regola.metodi[m] || regola.metodi['default'] || "";
        }

        let periodoStart = giorniFavorevoli[0].giorno;
        let periodoEnd = periodoStart;
        let faseComune = giorniFavorevoli[0].fase;

        for (let i = 1; i < giorniFavorevoli.length; i++) {
          if (giorniFavorevoli[i].giorno === periodoEnd + 1) {
            periodoEnd = giorniFavorevoli[i].giorno;
          } else {
            stampaRisultato(periodoStart, periodoEnd, faseComune, m, metodoText, resultsList);
            periodoStart = giorniFavorevoli[i].giorno;
            periodoEnd = periodoStart;
            faseComune = giorniFavorevoli[i].fase;
          }
        }
        stampaRisultato(periodoStart, periodoEnd, faseComune, m, metodoText, resultsList);
      }
    });

    if (!trovatoQualcosa) {
      resultsList.innerHTML = `<li class="lw-warning">Nessun giorno ideale trovato per il periodo selezionato.</li>`;
    }

    resultsArea.classList.remove('hidden');
  }

  // Оновлена функція виводу (додає метод вирощування всередину списку)
  function stampaRisultato(start, end, fase, mese, metodo, contenitore) {
    const mesiNomi = ["Gennaio", "Febbraio", "Marzo", "Aprile", "Maggio", "Giugno", "Luglio", "Agosto", "Settembre", "Ottobre", "Novembre", "Dicembre"];
    const testoGiorno = start === end ? start : `${start} al ${end}`;
    
    let metodoHtml = '';
    if (metodo) {
      metodoHtml = `<div style="font-size: 13px; color: #2e7d32; margin-top: 6px;">📍 <em>Consigliato: ${metodo}</em></div>`;
    }
    
    const li = document.createElement('li');
    li.style.flexDirection = "column";
    li.style.alignItems = "flex-start";
    li.innerHTML = `
      <div style="display: flex; justify-content: space-between; width: 100%; align-items: center;">
        <strong>Dal ${testoGiorno} ${mesiNomi[mese]}</strong>
        <span class="lw-phase">${fase.icon} ${fase.text}</span>
      </div>
      ${metodoHtml}
    `;
    contenitore.appendChild(li);
  }
});
</script>	 
	 
	 
	 
	 
		<div class="article-body">

</div> 
</div>

	

	  

 


 
 
</article>




  </div>
</section>


<div class="lightbox" id="lightbox">
    <button class="lightbox-close" id="lightboxClose" aria-label="chiudere">&times;</button>
    <img src="" alt="Immagine ingrandita" class="lightbox-img" id="lightboxImg" decoding="async">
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
				lightbox.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden'; 
            });
        });
    }

    const closeLightbox = () => {
        lightbox.classList.remove('active');
		lightbox.setAttribute('aria-hidden', 'true');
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