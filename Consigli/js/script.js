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
