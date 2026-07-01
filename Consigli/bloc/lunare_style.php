<style>
	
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







/* =========================================
   КОЛЬОРОВІ ІНДИКАТОРИ ФАЗ
   ========================================= */
.phase-crescente {
    color: #1976d2 !important; /* Синій для росту */
    font-weight: bold;
    position: relative;
}

.phase-crescente::before {
    content: "🌙↑ ";
    font-size: 1.2rem;
}

.phase-calante {
    color: #d32f2f !important; /* Червоний для спадання */
    font-weight: bold;
}

.phase-calante::before {
    content: "🌙↓ ";
    font-size: 1.2rem;
}

/* =========================================
   АДАПТАЦІЯ ДЛЯ МОБІЛЬНИХ (СМАРТФОНІВ)
   ========================================= */
@media (max-width: 600px) {
    /* Ховаємо колонку "Notes" на малих екранах для читабельності */
    .sowing-table th:nth-child(4), 
    .sowing-table td:nth-child(4) {
        display: none; 
    }
    
    .sowing-table td {
        padding: 12px 8px;
        font-size: 1.2rem;
    }
}







/* Контейнер таймлайну */
.lunar-timeline-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
    width: 100%;
    margin-top: 15px;
}

/* Базовий стиль картки */
.t-item {
    display: flex;
    align-items: stretch;
    background: #ffffff; 
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(0, 0, 0, 0.05);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.t-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
}

/* Ліва колонка з датою */
.t-date-col {
    background: #f8f9fa; 
    padding: 15px;
    min-width: 110px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    border-right: 1px solid rgba(0, 0, 0, 0.05);
}

/* Права колонка з текстом */
.t-content-col {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Типографіка тексту */
.t-day { font-size: 1.6rem; font-weight: 800; color: #1a1a1a; line-height: 1; margin-bottom: 4px; }
.t-month { font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 700; letter-spacing: 1px; }

/* Змінено: збільшено шрифт та вирівняно по центру */
.t-title { 
    font-size: 1.4rem; 
    font-weight: 700; 
    color: #1a1a1a; 
    margin-bottom: 12px; 
    display: flex; 
    align-items: center; 
    justify-content: center; /* Центрування вмісту flex */
    text-align: center;
    gap: 10px; 
}

/* Змінено: збільшено шрифт, відступ 1-го рядка та вирівнювання по ширині */
.t-desc { 
    font-size: 1.15rem; 
    color: #4a4a4a; 
    line-height: 1.6; 
    margin: 0; 
    text-indent: 1.5em; /* Відступ першого рядка */
    text-align: justify; /* Вирівнювання по ширині */
    font-family: 'Segoe UI', Tahoma, sans-serif; 
}

/* =========================================
   ІНДИВІДУАЛЬНІ КОЛЬОРИ ДЛЯ КОЖНОЇ ФАЗИ
   ========================================= */

.type-crescente .t-date-col { border-left: 6px solid #3b82f6; }
.type-crescente .t-title { color: #2563eb; }

.type-calante .t-date-col { border-left: 6px solid #f97316; }
.type-calante .t-title { color: #ea580c; }

.type-evento-piena { background: #fffdf5; border: 1px solid #fde047; }
.type-evento-piena .t-date-col { background: #fef9c3; border-left: 6px solid #eab308; }
.type-evento-piena .t-title { color: #ca8a04; }

.type-evento-nuova { background: #1f2937; color: #ffffff; border: none; }
.type-evento-nuova .t-date-col { background: #111827; border-left: 6px solid #4b5563; border-right: none; }
.type-evento-nuova .t-day { color: #ffffff; }
.type-evento-nuova .t-month { color: #9ca3af; }
.type-evento-nuova .t-title { color: #ffffff; }
.type-evento-nuova .t-desc { color: #fca5a5; font-weight: 600; text-align: center; text-indent: 0;} /* Для попередження центрування краще */

.type-evento-primo .t-date-col { border-left: 6px solid #8b5cf6; } 
.type-evento-primo .t-title { color: #7c3aed; }

.type-evento-ultimo .t-date-col { border-left: 6px solid #10b981; } 
.type-evento-ultimo .t-title { color: #059669; }

/* =========================================
   АДАПТАЦІЯ ДЛЯ МОБІЛЬНИХ ТЕЛЕФОНІВ
   ========================================= */
@media (max-width: 600px) {
    .t-item { flex-direction: column; border-radius: 12px; }
    
    .t-date-col { 
        min-width: 100%; 
        border-right: none; 
        border-bottom: 1px solid rgba(0,0,0,0.05); 
        border-left: none !important; 
        border-top: 6px solid; 
        padding: 12px; 
        flex-direction: row; 
        gap: 12px; 
    }
    
    .type-crescente .t-date-col { border-top-color: #3b82f6; }
    .type-calante .t-date-col { border-top-color: #f97316; }
    .type-evento-piena .t-date-col { border-top-color: #eab308; }
    .type-evento-nuova .t-date-col { border-top-color: #4b5563; border-bottom: 1px solid #374151; }
    .type-evento-primo .t-date-col { border-top-color: #8b5cf6; }
    .type-evento-ultimo .t-date-col { border-top-color: #10b981; }

    .t-day { margin-bottom: 0; font-size: 1.4rem; }
    .t-content-col { padding: 15px; }
    .t-title { font-size: 1.3rem; }
    
    /* На мобільних вирівнювання по ширині іноді робить великі пробіли, тому можна залишити, але зменшити шрифт */
    .t-desc { font-size: 1.1rem; }
}




















/* Ізоляція від стилів теми сайту */
.lw-container, .lw-container * {
  box-sizing: border-box !important;
}

.lw-container {
  width: 100% !important; /* На всю ширину батьківського блоку */
  max-width: 100% !important; 
  background: #ffffff !important;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  padding: 25px !important;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
  color: #333 !important;
  margin: 0 auto !important;
  display: block !important;
}

.lw-header { text-align: center; margin-bottom: 25px; }
.lw-header h3 { margin: 0 0 8px 0 !important; color: #2c5e1a !important; font-size: 24px !important; font-weight: bold !important;}
.lw-header p { margin: 0 !important; font-size: 15px !important; color: #666 !important; }

/* Вкладки */
.lw-tabs { 
  display: flex !important; 
  flex-direction: row !important;
  gap: 10px !important; 
  margin-bottom: 25px !important; 
  background: #f0f5ee !important; 
  border-radius: 8px !important; 
  padding: 6px !important; 
}

.lw-tab { 
  flex: 1 !important; 
  padding: 12px !important; 
  border: none !important; 
  background: transparent !important; 
  font-size: 16px !important; 
  font-weight: 600 !important; 
  color: #555 !important; 
  cursor: pointer !important; 
  border-radius: 6px !important; 
  transition: 0.3s !important; 
  text-align: center !important;
  width: auto !important;
}

.lw-tab.active { background: #4caf50 !important; color: white !important; box-shadow: 0 2px 4px rgba(0,0,0,0.2) !important; }

/* Випадаючі списки (Сітка: 3 в ряд на ПК) */
.lw-inputs { 
  display: grid !important; 
  grid-template-columns: repeat(3, 1fr) !important; /* 3 рівні колонки */
  gap: 15px !important; 
  margin-bottom: 25px !important; 
}

.lw-select { 
  width: 100% !important; 
  padding: 14px !important; 
  border: 1px solid #ccc !important; 
  border-radius: 8px !important; 
  font-size: 16px !important; 
  color: #222 !important; 
  background-color: #fcfcfc !important; 
  outline: none !important; 
  cursor: pointer !important;
  height: 50px !important;
  -webkit-appearance: none !important;
  appearance: none !important;
  background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23333%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: right 15px top 50% !important;
  background-size: 12px auto !important;
}

.lw-btn { 
  width: 100% !important; 
  padding: 16px !important; 
  background-color: #2c5e1a !important; 
  color: white !important; 
  border: none !important; 
  border-radius: 8px !important; 
  font-size: 18px !important; 
  font-weight: bold !important; 
  cursor: pointer !important; 
  transition: 0.3s !important; 
}
.lw-btn:hover { background-color: #214713 !important; }

/* Результати */
.lw-results-box { margin-top: 25px !important; padding: 20px !important; background-color: #f8fbf8 !important; border: 1px solid #d4e8d4 !important; border-radius: 8px !important; }
.lw-results-box.hidden { display: none !important; }

.lw-summary { font-size: 15px !important; color: #333 !important; background: #fff !important; padding: 12px !important; border-radius: 6px !important; border: 1px solid #eee !important; margin: 0 0 15px 0 !important; text-align: center !important; }
.lw-method { background-color: #e8f5e9 !important; color: #2e7d32 !important; padding: 12px !important; border-radius: 6px !important; font-size: 15px !important; margin-bottom: 15px !important; text-align: center !important; font-weight: bold !important; }
.lw-method.hidden { display: none !important; }

/* Основний блок списку: додаємо відступ справа (padding-right: 15px) */
.lw-list { 
  list-style: none !important; 
  padding: 0 15px 0 0 !important; /* 15px справа відсуває текст від скролбара */
  margin: 0 !important; 
  max-height: 300px !important; 
  overflow-y: auto !important; 
  /* Налаштування тонкого скролбара для Firefox */
  scrollbar-width: thin !important;
  scrollbar-color: #a5d6a7 #f0f5ee !important; 
}

/* --- СТИЛІЗАЦІЯ СКРОЛБАРА ДЛЯ Chrome, Safari, Edge --- */

/* Ширина самої смуги прокрутки */
.lw-list::-webkit-scrollbar {
  width: 8px !important; 
}

/* Доріжка (фон), по якій їздить повзунок */
.lw-list::-webkit-scrollbar-track {
  background: #f0f5ee !important; /* Ніжно-зелений фон (як у вкладок) */
  border-radius: 4px !important;
}

/* Сам повзунок (який ми тягнемо) */
.lw-list::-webkit-scrollbar-thumb {
  background: #a5d6a7 !important; /* Приємний зелений колір */
  border-radius: 4px !important;
}

/* Повзунок при наведенні мишки */
.lw-list::-webkit-scrollbar-thumb:hover {
  background: #4caf50 !important; /* Темнішає при наведенні */
}
.lw-list li { display: flex !important; justify-content: space-between !important; align-items: center !important; padding: 15px 0 !important; border-bottom: 1px solid #eaeaea !important; font-size: 16px !important; }
.lw-list li:last-child { border-bottom: none !important; }
.lw-phase { font-size: 16px !important; color: #555 !important; display: flex !important; align-items: center !important; gap: 8px !important; }
.lw-warning { color: #c62828 !important; font-weight: bold !important; text-align: center !important; background: #ffebee !important; padding: 15px !important; border-radius: 6px !important; font-size: 15px !important; justify-content: center !important; }

/* Адаптація під мобільні екрани */
@media screen and (max-width: 768px) {
  .lw-inputs { grid-template-columns: 1fr !important; } /* Списки стають один під одним */
  .lw-tabs { flex-direction: column !important; } /* Кнопки стають одна під одною */
  .lw-list li { flex-direction: column !important; align-items: flex-start !important; gap: 8px !important; }
}





/* Базовий контейнер */
.accordion-header-moon {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    margin: 15px 0;
    min-height: 80px; /* Мінімальна висота для мобільних */
}

/* Місяць */
.accordion-header-moon .main-moon-container {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    margin: 0;
}

/* Текст */
.calendar-text {
    text-align: center;
    color: #EDEDED;
    font-size: 1.4rem; /* Збільшуємо шрифт за замовчуванням */
    font-weight: 600;
    width: 100%;
    padding: 0 15px; /* Мінімальні відступи по боках */
    z-index: 1;
    line-height: 1.2;
}

/* --- ПК ВЕРСІЯ --- */
@media (min-width: 769px) {
    .accordion-header-moon {
        min-height: 180px; /* Висота під великий місяць 160px */
    }
    .accordion-header-moon .main-moon-container {
        left: 30px;
    }
    .calendar-text {
        font-size: 1.8rem; /* Ще більший шрифт на ПК */
    }
}

/* --- МОБІЛЬНА ВЕРСІЯ (До 768px) --- */
@media (max-width: 768px) {
    .accordion-header-moon {
        /* На мобільних ми можемо відмовитися від абсолютного позиціонування, 
           якщо хочемо, щоб текст був ідеально по центру екрана, а місяць — над ним. 
           Або залишаємо як є, але прибираємо завеликий padding. */
        flex-direction: column; /* Ставимо місяць над текстом для ідеального центру */
        min-height: auto;
        gap: 10px;
    }

    .accordion-header-moon .main-moon-container {
        position: static; /* Повертаємо місяць у потік */
        transform: none;
        width: 80px;  /* Розмір місяця на мобілках */
        height: 80px;
    }

    .calendar-text {
        padding: 0; 
        font-size: 1.4rem; /* Великий читабельний текст */
        display: block;
    }
}







</style>	