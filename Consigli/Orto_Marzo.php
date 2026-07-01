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



/* =========================================
   СТИЛІЗАЦІЯ ЗАГОЛОВКА НАД ТАБЛИЦЕЮ
   ========================================= */
.table-header-box {
    text-align: center;
    margin-bottom: 20px;
    padding: 10px;
}

/* Захист заголовка від глобальних стилів теми */
.grid-item .table-header-box h3 {
    color: #000000 !important; 
    font-size: 1.5rem !important; 
    margin-bottom: 5px;
    text-shadow: none !important; 
}

.table-header-box p {
    color: #000000 !important; 
    font-size: 1.2rem; 
    margin-top: 5px;
}

/* =========================================
   КОНТЕЙНЕР ТАБЛИЦІ ТА ЇЇ ДИЗАЙН
   ========================================= */
.table-container {
    background-color: rgba(0, 0, 0, 0.03) !important; 
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05) !important;
}

/* Шапка таблиці */
.modern-table thead tr {
    background-color: rgba(0, 0, 0, 0.08) !important; 
    color: #000000 !important; 
    border-bottom: 2px solid rgba(0, 0, 0, 0.2) !important;
}

/* Рядки таблиці */
.modern-table tbody tr {
    border-bottom: 1px solid rgba(0, 0, 0, 0.1) !important; 
}

/* Ледве помітний фон для парних рядків */
.modern-table tbody tr:nth-of-type(even) {
    background-color: rgba(0, 0, 0, 0.03) !important; 
}

/* Ефект підсвічування при наведенні мишкою */
.modern-table tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.08) !important; 
}

/* Текст у клітинках таблиці */
.sowing-table td {
    font-size: 1.2rem;
    color: #1a1a1a !important; 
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






  <div class="wood-container">
    <h2 id="dynamic-march-title">Calendario Completo dell'Orto</h2>
	</div>

 <div class="grid-item grid-item--wide">
<div class="article-body">



    
    <div id="dynamic-timeline" class="lunar-timeline-list">
        <p style="text-align:center; color: #1a1a1a;">Generazione del calendario in corso...</p>
    </div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    const currentYear = new Date().getFullYear();
    // Прибрано 📅 із динамічного заголовка
    document.getElementById('dynamic-march-title').innerText = `Calendario Completo dell'Orto - Marzo ${currentYear}`;

    const epoch = new Date("2000-01-06T12:24:01Z").getTime();
    const synodicMonth = 29.53058867 * 86400000;

    function getPhase(date) {
        let phase = ((date.getTime() - epoch) % synodicMonth) / synodicMonth;
        return phase < 0 ? phase + 1 : phase;
    }

    let events = {};
    let prevPhase = getPhase(new Date(currentYear, 2, 0, 12, 0, 0));

    // Шукаємо 4 головні події та додаємо іконки рослин/дій
    for(let d = 1; d <= 31; d++) {
        let phase = getPhase(new Date(currentYear, 2, d, 12, 0, 0));
        if (prevPhase < 0.25 && phase >= 0.25) events[d] = { name: 'Primo Quarto', icon: '🌓', desc: 'Metà crescita. Continua la semina di ortaggi da frutto e da foglia 🍅 🥬.', class: 'type-evento-primo' };
        else if (prevPhase < 0.5 && phase >= 0.5) events[d] = { name: 'Luna Piena', icon: '🌕', desc: 'Picco di energia. Raccogli le erbe officinali 🌿 e preparati alla fase calante.', class: 'type-evento-piena' };
        else if (prevPhase < 0.75 && phase >= 0.75) events[d] = { name: 'Ultimo Quarto', icon: '🌗', desc: 'Metà calo. Momento eccellente per iniziare le potature ✂️ e pulire l\'orto.', class: 'type-evento-ultimo' };
        else if (prevPhase > 0.8 && phase < 0.2) events[d] = { name: 'Luna Nuova', icon: '🌑', desc: 'GIORNO DI RIPOSO ASSOLUTO 🛑: non seminare, non trapiantare e non potare oggi.', class: 'type-evento-nuova' };
        prevPhase = phase;
    }

    function getPhaseType(d) {
        let phase = getPhase(new Date(currentYear, 2, d, 12, 0, 0));
        return (phase > 0.01 && phase < 0.5) ? 'crescente' : 'calante';
    }

    let chunks = [];
    let periodStart = 1;
    let currentType = getPhaseType(1);

    for(let d = 1; d <= 31; d++) {
        if (events[d]) {
            if (d > periodStart) chunks.push({ start: periodStart, end: d - 1, type: currentType, isEvent: false });
            chunks.push({ start: d, end: d, event: events[d], isEvent: true });
            periodStart = d + 1;
            if (d < 31) currentType = getPhaseType(d + 1);
        } else {
            let dType = getPhaseType(d);
            if (dType !== currentType) {
                if (d > periodStart) chunks.push({ start: periodStart, end: d - 1, type: currentType, isEvent: false });
                periodStart = d;
                currentType = dType;
            }
        }
    }
    if (periodStart <= 31) chunks.push({ start: periodStart, end: 31, type: currentType, isEvent: false });

    const container = document.getElementById('dynamic-timeline');
    let html = '';

    chunks.forEach(chunk => {
        if (chunk.isEvent) {
            html += `
            <div class="t-item ${chunk.event.class}">
                <div class="t-date-col">
                    <span class="t-day">${chunk.start}</span>
                    <span class="t-month">Marzo</span>
                </div>
                <div class="t-content-col">
                    <div class="t-title"><span class="moon-icon" style="font-size:1.5rem;">${chunk.event.icon}</span> ${chunk.event.name}</div>
                    <div class="t-desc">${chunk.event.desc}</div>
                </div>
            </div>`;
        } else {
            let title = chunk.type === 'crescente' ? '🌒 Luna Crescente' : '🌘 Luna Calante';
            // Додані емодзі для різних типів рослин
            let desc = chunk.type === 'crescente'
                ? 'Le linfe salgono verso l\'alto: è il periodo perfetto per seminare e trapiantare ortaggi da frutto e da foglia come pomodori 🍅, insalate 🥬, melanzane 🍆, peperoni e basilico 🌿.'
                : 'Le linfe scendono verso le radici: sfrutta questi giorni per potare gli alberi da frutto ✂️, seminare radici e bulbi come patate 🥔, cipolle 🧅, aglio 🧄 e carote 🥕.';
            let cssClass = chunk.type === 'crescente' ? 'type-crescente' : 'type-calante';
            let dateText = chunk.start === chunk.end ? chunk.start : `${chunk.start} - ${chunk.end}`;

            html += `
            <div class="t-item ${cssClass}">
                <div class="t-date-col">
                    <span class="t-day">${dateText}</span>
                    <span class="t-month">Marzo</span>
                </div>
                <div class="t-content-col">
                    <div class="t-title">${title}</div>
                    <div class="t-desc">${desc}</div>
                </div>
            </div>`;
        }
    });

    container.innerHTML = html;
});
</script>




</div>
</div>







  <div class="wood-container">
    <h2>🌱 Tabella delle Semine di Marzo</h2>
	</div>
 <div class="grid-item grid-item--wide">
 
 <div class="table-header-box">
    <h3>Segui le fasi lunari per massimizzare il successo del tuo orto.</h3>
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
                <td><strong>🍆 Melanzane & Peperoni</strong></td>
                <td class="phase-crescente">Crescente</td>
                <td>Semenzaio</td>
                <td>Crescita lenta, anticipare ora</td>
            </tr>
            <tr>
                <td><strong>🥒 Zucchine</strong></td>
                <td class="phase-crescente">Crescente</td>
                <td>Semenzaio</td>
                <td>Seminare a fine mese</td>
            </tr>
            <tr>
                <td><strong>🌿 Basilico</strong></td>
                <td class="phase-crescente">Crescente</td>
                <td>Vaso / Indoor</td>
                <td>Molta luce, teme il freddo notturno</td>
            </tr>
            <tr>
                <td><strong>🥬 Insalata (Lattuga)</strong></td>
                <td class="phase-calante">Calante</td>
                <td>Pieno campo</td>
                <td>Seminare in calante per evitare la prefioritura</td>
            </tr>
            <tr>
                <td><strong>🥕 Carote & Ravanelli</strong></td>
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
                <td><strong>🥔 Patate</strong></td>
                <td class="phase-calante">Calante</td>
                <td>Pieno campo</td>
                <td>Interrare a 10-15cm di profondità</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="microclimate-box" style="margin-top: 20px; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #4CAF50; border-radius: 4px;">
    <h4>🌡️ Attenzione al Microclima di Marzo</h4>
    <p>Marzo è un mese "pazzo" (<em>"Marzo pazzerello, guarda il sole e prendi l'ombrello"</em>). Le temperature possono variare drasticamente:</p>
    <ul style="margin-top: 10px;">
        <li><strong>Semenzaio (Indoor):</strong> Mantieni un'umidità costante ma evita i ristagni d'acqua per prevenire malattie fungine. Usa un coperchio trasparente per creare un "effetto serra".</li>
        <li><strong>Pieno Campo:</strong> Se si prevedono gelate notturne tardive, copri le giovani piantine con del <em>tessuto non tessuto (TNT)</em>.</li>
        <li><strong>Esposizione:</strong> Assicurati che le piante in vaso ricevano almeno 6-8 ore di luce solare diretta per evitare che si "allunghino" troppo (eziolatura).</li>
    </ul>
</div>


</div>



  <div class="wood-container">
    <h2>🌍 Regola del Microclima:</h2>
	</div>
	 <div class="grid-item grid-item--wide">
	 
	 
	 
	 
	<div class="lw-container">
  <div class="lw-header">
    <h3>Calendario Lunare Agricolo</h3>
    <p>Calcolo automatico fasi lunari e stagionalità</p>
  </div>

  <div class="lw-tabs">
    <button class="lw-tab active" data-action="semina">Semina</button>
    <button class="lw-tab" data-action="potatura">Potatura</button>
    <button class="lw-tab" data-action="raccolto">Raccolto</button>
  </div>

  <div class="lw-inputs">
    <select id="lw-region" class="lw-select">
      <option value="" disabled selected>🌍 Seleziona Regione...</option>
      <option value="nord">Nord Italia (Clima più freddo)</option>
      <option value="centro">Centro Italia (Clima temperato)</option>
      <option value="sud">Sud e Isole (Clima mite)</option>
    </select>

    <select id="lw-crop" class="lw-select">
      <option value="" disabled selected>🌱 Seleziona Coltura...</option>
      <option value="pomodori">Pomodori (Помідори)</option>
      <option value="patate">Patate (Картопля)</option>
      <option value="viti">Viti (Виноградна лоза)</option>
      <option value="olivi">Olivi / Ulivi (Оливкові дерева)</option>
      <option value="zucchine">Zucchine (Кабачки)</option>
      <option value="melanzane">Melanzane (Баклажани)</option>
      <option value="peperoni">Peperoni (Солодкий перець)</option>
      <option value="cipolle">Cipolle (Цибуля)</option>
      <option value="aglio">Aglio (Часник)</option>
      <option value="carote">Carote (Морква)</option>
      <option value="lattuga">Lattuga / Insalata (Салат)</option>
      <option value="fragole">Fragole (Полуниця)</option>
      <option value="cavoli">Cavoli / Broccoli (Капуста/Броколі)</option>
      <option value="fagioli">Fagioli (Квасоля)</option>
      <option value="piselli">Piselli (Горох)</option>
      <option value="melo">Melo (Яблуня)</option>
      <option value="pero">Pero (Груша)</option>
      <option value="pesco">Pesco (Персик)</option>
      <option value="limone">Limone (Лимон)</option>
      <option value="basilico">Basilico (Базилік)</option>
    </select>
    
    <select id="lw-month" class="lw-select">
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