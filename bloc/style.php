<style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-family: -apple-system, system-ui, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
   :root {
  color-scheme: light dark;
}


font {
    font-family: inherit !important;
}
.grid-item p, .grid-item blockquote, .grid-item ul li, .grid-item ol li {
    font-family: 'Segoe UI', Tahoma, sans-serif !important;
}
/* Залізно фіксуємо GreatVibes для логотипа та тексту .sub */
.menu a.logo, .menu a.logo *,
.sub, .sub > font, .sub > p, .sub > p > font,
.ghost-text, .ghost-text * {
    font-family: 'GreatVibes', cursive !important;
}

/* ПОВЕРТАЄМО оригінальний шрифт для заголовка H2 всередині .sub і захищаємо його */
.sub h2, .sub h2 * {
    font-family: 'Segoe UI', sans-serif !important;
}

.grid-item p, 
.grid-item blockquote, 
.grid-item ul li, 
.grid-item ol li {
    font-family: 'Segoe UI', Tahoma, sans-serif !important;
}
@font-face {
  font-display: swap; 
  font-family: 'GreatVibes';
  font-style: normal;
  font-weight: 400;
  src: url('https://giardino.bio/fonts/great-vibes-v21-cyrillic_cyrillic-ext_greek-ext_latin_latin-ext_vietnamese-regular.woff2') format('woff2'), /* Chrome 36+, Opera 23+, Firefox 39+, Safari 12+, iOS 10+ */
       url('https://giardino.bio/fonts/great-vibes-v21-cyrillic_cyrillic-ext_greek-ext_latin_latin-ext_vietnamese-regular.ttf') format('truetype'); /* Chrome 4+, Firefox 3.5+, IE 9+, Safari 3.1+, iOS 4.2+, Android Browser 2.2+ */
}
   body {
	
      min-height: 100vh;
      line-height: 1.4;
      color: #f5f3d3;
      font-size: 18px;
	/*background: #0090f7;*/	
	/*background: linear-gradient(90deg,rgba(0, 144, 247, 1) 0%, rgba(156, 214, 255, 1) 50%, rgba(0, 144, 247, 1) 100%);*/
  	 background-color: #0f0000; 
   background-image: url('https://giardino.bio/img/f.jpg'); 
    background-repeat: repeat;
    background-position: top left;
	-webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      transition: filter 0.3s ease;
    }
    .skip-link {
      position: absolute;
      left: -999px;
      top: 10px;
      background: #ffffff;
      color: #243385;
      padding: 8px 12px;
      z-index: 9999;
      border-radius: 6px;
    }
    .skip-link:focus {
      left: 10px;
    }
    h1,h2,h3,h4,h5,h6 { color: #243385; font-weight:700; line-height:1.2; margin-top:1.2rem; margin-bottom:0.5rem; }
    p { margin: 0 0 1rem 0; }
    h1 { font-size: clamp(1.6rem, 2.5vw, 2rem); }
    h2 { font-size: clamp(1.25rem, 2.1vw, 1.6rem); }
    h3 { font-size: 1.2rem; }
    /* Layout grid */
    .container {
      display: grid;
      grid-template-areas:
        "header"
        "main"
        "footer";
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
   padding: 5px;
    }
    header {
      grid-area: header;
      position: relative;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      border-radius: 8px;
      overflow: hidden;
      min-height: 40vh;
    }	
	.site-header {
  width: 100%;
}
.hero-header {
  width: 100%;
  min-height: 100vh; 
  position: relative;
}	

.hero {
  position: absolute;
  inset: 0;
  overflow: hidden;
  will-change: transform;
}
.hero img {
  width: 100%;
  height: 120%; 
  object-fit: cover;
  transform: translateY(0);
  will-change: transform;
}
    header .overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35));
      z-index: 1;
    }
    .brand {
      position: relative;
      z-index: 2;
      padding: 0 20px;
      display: inline-block;
    }
    .white-bold-text {
      color: #fff;
      font-weight: 800;
      font-size: clamp(1.8rem, 6vw, 4rem);
      padding: 10px 14px;
      border-radius: 6px;

      box-shadow: 0 6px 12px rgba(0,0,0,0.2);
    }
    main {
 grid-area: main;
    width: 100%;
    margin: 0 auto;
    gap: 25px;
    }
.grid-container {
 display: grid;
    gap: 25px;
    width: 100%;
    max-width: none; 
    margin: 0 auto;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}
@media (max-width: 600px) {
    .grid-container {
        grid-template-columns: 1fr;
    }
}
  .grid-item {
  position: relative;
 /* background-image: url("https://giardino.bio/img/f.jpg");*/
background-color: rgba(245, 243, 211, 0.8);
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
/* backdrop-filter: blur(8px);*/
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
/* border-radius: 20px;*/
  padding: 30px 25px;
  opacity: 0;
  transform: translateY(30px);
  transition: opacity 0.8s ease, transform 0.8s ease;
  overflow: hidden; 
  
   background-image: 
                /* Плямистий ефект */
                radial-gradient(circle at 10% 10%, rgba(224, 194, 151, 0.4) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(199, 161, 107, 0.5) 0%, transparent 30%),
                radial-gradient(circle at 50% 50%, rgba(240, 224, 194, 0.3) 0%, transparent 50%),
                /* Текстура легких волокон */
                repeating-linear-gradient(rgba(0,0,0,0.01) 0px, rgba(0,0,0,0.01) 1px, transparent 1px, transparent 10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        .grid-item::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
            box-shadow: inset 0 0 50px rgba(89, 61, 36, 0.3);
            -webkit-mask-image: 
                radial-gradient(circle, #fff 98%, transparent 100%),
                linear-gradient(to right, #fff 50%, transparent 51%);
            -webkit-mask-size: 8px 8px, 100% 100%;
            -webkit-mask-repeat: repeat-x, no-repeat;
            -webkit-mask-position: top center, center center;
            mask-image: 
                radial-gradient(circle, #fff 98%, transparent 100%),
                linear-gradient(to bottom, #fff 99%, transparent 100%);
            mask-size: 8px 8px, 100% 100%;
            mask-repeat: repeat-x, no-repeat;
            mask-position: bottom left, top right;
        }
        .grid-item::before {
			width: 100%;
			height: 100%;
			opacity: 0;
			transition: opacity 0.8s ease;
			border-radius: 20px;
			/* z-index: 0;*/			
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -2;
            mask-image: 
            radial-gradient(circle, #fff 98%, transparent 100%);
            mask-size: 8px 8px;
            mask-repeat: repeat-y;
            mask-position: center left;
        } 
	/*-webkit-box-shadow: -8px 19px 95px 36px rgba(0, 0, 0, 0.2) inset;*/
	/*-moz-box-shadow: -8px 19px 95px 36px rgba(0, 0, 0, 0.2) inset;*/
	/*box-shadow: -8px 19px 95px 36px rgba(0, 0, 0, 0.2) inset;*/
	}

		.grid-item.visible {
		opacity: 1;
		transform: translateY(0);
		}
		.grid-item.visible::before {
		opacity: 1;
		}
		.grid-item h1,
		.grid-item h2,
		.grid-item h3,
		.grid-item h4,
		.grid-item p,
		.grid-item ul,
		.grid-item ol,
		.grid-item blockquote,
		.grid-item a {
	position: relative;
	z-index: 1;
	color: #1a1a1a;
		}
	.grid-item ol {
		padding-left: 20px;
		}
    .grid-item h1 {
		text-align: center;
		font-size: 2rem;
		margin-top: 0;
		margin-bottom: 15px;	
		color: #1a1a1a;
		}
  .grid-item h2 {
    text-align: center;
    font-size: 1.8rem;
    margin-top: 0;
    margin-bottom: 15px;	
	  color: #1a1a1a;
  }
  .grid-item h3 {
    text-align: center;
    font-size: 1.6rem;
    margin-top: 0;
    margin-bottom: 15px;	
	  color: #000000;
  }
    .grid-item h4 {
    text-align: center;
    font-size: 1.2rem;
    margin-top: 0;
    margin-bottom: 15px;	
	  color: #0090F7;
  }
  .grid-item p {
    text-align: justify;
    text-indent: 1.5em; 
    color: #1a1a1a;
	display: block;
    font-size: 1.4rem;
    line-height: 1.7;
	font-family: 'Segoe UI', Tahoma, sans-serif;
  }
    .grid-item blockquote {
    text-align: justify;
    text-indent: 1.3em; 
    color: #1a1a1a;
	display: block;
    font-size: 1.2rem;
    line-height: 1.5;
	font-family: 'Segoe UI', Tahoma, sans-serif;
  }
  .grid-item a {
    display: inline-block;
  margin-left: auto;  
  color: #0095ff;
  font-size: 1.8rem;
  font-weight: 500;
  text-decoration: none;
  position: relative;
  display: inline-block;
  padding-bottom: 4px;
  transition: color 0.3s ease;
}
.grid-item a::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 0;
  height: 2px;
  background-color: currentColor;
  transition: width 0.3s ease;
}
.grid-item a:hover {
  color: #1e90ff;
}
.grid-item a:hover::after {
  width: 100%;
}
.link-wrapper {
  display: flex;
  justify-content: flex-end;
}
  .grid-item ul {
    list-style: none;
    padding-left: 0;
  }
.grid-item ul li, .grid-item ol li {
    position: relative;
    padding-left: 25px;
    margin-bottom: 10px;
    color: #1a1a1a;
    font-size: 1.4rem;
    line-height: 1.7;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}
  .grid-item ul li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 0;
    color: #1a1a1a;
  text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
  display: inline-block;
  border-radius: 4px;
    font-weight: bold;
  }
 .grid-item img {
    width: 100% !important;
    height: auto !important;
    aspect-ratio: auto !important;
    max-height: 80vh;
    object-fit: contain;
    margin: 0 auto 15px auto;
    display: block;
    position: relative;
    z-index: 1;
}
.grid-item::before {
    pointer-events: none;
}
  .grid-item img:hover {
    transform: scale(1.05);
    opacity: 0.95;
  }
  @media (max-width: 1024px) {
    .grid-container {
      grid-template-columns: repeat(2, 1fr);
    }
	.grid-item h1 {
      font-size: 1.8rem;
    }
    .grid-item h2 {
      font-size: 1.6rem;
    }
    .grid-item h3 {
      font-size: 1.6rem;
    }
    .grid-item p {
      font-size: 1.4rem;
    }
  }
  @media (max-width: 600px) {
    .grid-container {
      grid-template-columns: 1fr;
    }
	    .grid-item h1 {
      font-size: 2rem;
    }
    .grid-item h2 {
      font-size: 1.8rem;
    }
	    .grid-item h3 {
      font-size: 1.6rem;
    }
    .grid-item p {
      font-size: 1.4rem;
    }
.grid-item ul li, .grid-item ol li {
    font-size: 1.4rem;
    line-height: 1.7;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}
  }
.full-width-section {
  width: 100vw;
  margin-left: calc(50% - 50vw);
  margin-right: calc(50% - 50vw);
  padding: 5px 5px;
}
.grid-item--wide {
  max-width: 1200px;
  margin: 0 auto;
}

    .table-container {
        width: 100%;
        max-width: 900px; 
        margin: 0 auto;
		position: relative; 
		z-index: 10;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border-radius: 10px;
        background-color: rgba(0, 0, 0, 0.3);
        overflow: hidden;
    }
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        table-layout: fixed; 
		color: #ffffff;		
    }
    .modern-table th, 
    .modern-table td {
        padding: 16px 20px;
        word-wrap: break-word;
        hyphens: auto;
		 border-bottom: 1px solid #D9D9D9;
    }
    .modern-table thead tr {
        background-color: rgba(0, 0, 0, 0.3);
        color: #ffffff;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9em;
        letter-spacing: 0.5px;
		 border-bottom: 2px solid #D9D9D9;
    }
    .modern-table tbody tr {
        border-bottom: 1px solid rgba(0, 0, 0, 0.8);
        transition: background-color 0.3s ease;
    }
    .modern-table tbody tr:nth-of-type(even) {
        background-color: rgba(0, 0, 0, 0.3);
    }
    .modern-table tbody tr:last-of-type {
        border-bottom: 2px solid #D9D9D9;
    }
    .modern-table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.4);
    }
    @media (max-width: 600px) {
        .modern-table th, 
        .modern-table td {
            padding: 10px 8px;
            font-size: 13px;
        }     
        .modern-table thead tr {
            font-size: 0.8em;
        }
    }

    footer {
      grid-area: footer;
      background-color: rgba(0, 0, 0, 0.3);
      color: white;
      text-align: center;
      padding: 20px;
      border-radius: 8px;
    }
  
.site-header {  
  width: 100%;
  position: sticky;
  top: 0;
  z-index: 9990;
  transition: transform 0.3s ease-in-out;
  will-change: transform;
}

.site-header.menu-hidden {
  transform: translateY(-100%);
}


.menu {
  background: linear-gradient( to bottom, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.45) 50%, rgba(0,0,0,0.15) 100% ), 
              linear-gradient( to right, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.05) 40%, rgba(0,0,0,0.05) 60%, rgba(0,0,0,0.25) 100% ), 
              url('/img/breadcrumbs.jpg');
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
  position: relative;
  z-index: 3;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
  max-width: 1200px;
  margin: 0 auto;
  width: 100%;
  padding: 12px;
}
   .menu.menu-hidden {
  transform: translateY(-100%);
}

.menu a.logo {
  font-family: 'GreatVibes', cursive;
  font-size: 2.6rem;
  font-weight: normal;
  color: #ffffff;
  text-decoration: none;
  letter-spacing: 2px;
  line-height: 1; 
  display: inline-flex; 
  align-items: center;
  margin: 0;
  padding: 0;
  text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.9);
  transition: transform 0.3s ease, color 0.3s ease;
}
.menu a.logo:hover {
  color: #9CD6FF;
  transform: scale(1.05) rotate(-2deg);
}
#menu-button { 
  background: linear-gradient( rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.45) 50%, rgba(0,0,0,0.15) 100% ); 
  box-shadow: 0px 10px 25px -5px rgba(0,0,0,0.6), 0 0 8px rgba(255,255,255,0.8); 
  background-size: contain; 
  background-repeat: no-repeat; 
  background-position: center; 
  color: #fff;
  border: 2px solid #fff; 
  padding: 10px 14px; 
  border-radius: 50%;
  font-size: 1.3rem; 
  cursor: pointer; 
  display: none; 
}  
   nav.site-nav {
	   display: flex; gap: 12px;
   align-items: center;
   }
   nav.site-nav a { display: inline-block;
   text-decoration: none;
   color: #fff;
   text-transform: uppercase;
   padding: 8px 14px;
   border-radius: 999px;
   transition: background 0.3s, box-shadow 0.3s;
   }
   nav.site-nav a:hover,
   nav.site-nav a:focus { background-color: rgba(255,255,255,0.12);
   outline: none; box-shadow: 0 4px 8px rgba(0,0,0,0.2);
   } 
.mobile-panel 
{
  position: fixed;
  top: 0;
  right: -100%;
  width: 100%;
  height: 100vh;
  background: linear-gradient(to bottom, rgba(0,0,0,0.75) 0%, rgba(0,0,0,0.45) 50%, rgba(0,0,0,0.15) 100%), 
              linear-gradient(to right, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.05) 40%, rgba(0,0,0,0.05) 60%, rgba(0,0,0,0.25) 100%), 
              url('/img/f.jpg');
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 24px;
  z-index: 10000;
  opacity: 0;
  pointer-events: none;
  visibility: hidden;
  transition: right 0.4s ease, opacity 0.4s ease;
}
.mobile-panel.show {
  right: 0;
  opacity: 1;
  pointer-events: auto;
  visibility: visible;
} 
   .mobile-panel a { color: #ffffff;
   font-size: 1.75rem;
   font-weight: 700;
   text-decoration: none;
   padding: 16px 24px;
   border-radius: 12px;
   transition: all 0.3s ease; }
   
   .mobile-panel a:hover { background: rgba(255, 255, 255, 0.2); 
   color: #fffd00; 
   transform: scale(1.05); 
   } 
   @media (min-width: 992px) 
   { main { grid-template-columns: repeat(3, 1fr); } 
   #menu-button { display: none; } 
   .mobile-panel { display: none; } }
   @media (max-width: 991px) 
   { nav.site-nav { display: none;
   } 
   #menu-button { display: inline-block;
   } } 
   ::-webkit-scrollbar { width: 10px; height: 10px; } 
   ::-webkit-scrollbar-track { background: linear-gradient(90deg,#f5f7ff,#dae0ff,#f5f7ff);
   } 
   ::-webkit-scrollbar-thumb { background: linear-gradient(90deg,#afbdfd,#dde3ff,#afbdfd);
   border-radius: 8px;
   } 
   :focus { outline: 3px solid #e0e9fa;
   outline-offset: 2px;
   } 
   :focus:not(:focus-visible) { 
   outline: none; 
   }
   @media (prefers-reduced-motion: reduce) 
   { html { scroll-behavior: auto; } 
   .mobile-panel { transition: none !important; } } 
   .close-btn { 
   position: absolute;
   top: 14px;
   right: 
   14px; 
   font-size: 2.2rem;
   line-height: 1; 
   background: transparent;
   color: #ffffff;
   border: none; cursor: pointer;
   padding: 6px; z-index: 10001;
   transition: opacity 0.25s ease; 
   } 
   .close-btn:hover, 
   .close-btn:focus 
   { opacity: 0.7;
   outline: none; 
   } 
   .modal-wrapper { position: fixed;
   top: 0;
   left:0; right:0;
   display: block;
   text-align: center;
   z-index: 9999; 
   } 
   .mobile-panel { 
   opacity: 0; 
   pointer-events: none;
   transition: opacity 0.4s ease; 
   } 
   .mobile-panel.show { 
   opacity: 1;
   pointer-events: auto;
   }
	
	
	
.sub h2 {
    color: rgba(255, 255, 255, 0.9);
    text-shadow: 0 2px 4px rgba(0,0,0,0.6);
    font-size: 3vw;
    text-transform: uppercase;
    letter-spacing: 0.15em;
    line-height: 1.1;
    margin-bottom: 0.5em;
	text-align: center;
    font-family: 'Segoe UI', sans-serif;
}
@media (max-width: 768px) {
    .sub h2 {
        font-size: 8vw;
        margin-top: 30vw;
		line-height: 1;
    }
}
@media (max-width: 480px) {
    .sub h2 {
        font-size: 8vw;
        margin-top: 30vw;
		line-height: 1;
    }
}
@media (min-width: 1200px) {
    .sub h2 {
        font-size: 6vw;
    }
}
.sub {
  font-family: 'GreatVibes', cursive;
    font-size: 5vw;
    text-align: center;
    margin-top: 10px;
    position: relative;
    z-index: 2;
}
@media (max-width: 768px) {
    .sub {
        font-size: 3em;
		line-height: 1;
    }
}
@media (max-width: 480px) {
    .sub {
        font-size: 2.8em;
        line-height: 1;
    }
    .sub p {
        text-indent: 0;
    }
}
@media (min-width: 1200px) {
    .sub {
        font-size: 3vw;
    }
}
    @media (prefers-reduced-motion: reduce) {
      h1, h1::after {
        animation: none;
      }
    }
.ghost-text {
	  font-size: clamp(4rem, 6vw, 7rem);
  color: rgba(255,255,255,0.08);
  -webkit-text-stroke: 2px #000;
	font-weight: 800;
	 font-family: 'GreatVibes', cursive;
	letter-spacing: 0.1em;
	text-align: center;
  -webkit-text-stroke: 2px rgba(0, 0, 0, 1);
text-shadow: -1px -1px 1px rgba(255,255,255,.1), 1px 1px 1px rgba(0,0,0,.5);
text-shadow: 2px 2px 0px #4f2f1c, 5px 4px 0px rgba(0,0,0,0.15);
  -webkit-font-smoothing: antialiased;
}
@media (min-width: 1400px) {
  .ghost-text {
  white-space: nowrap;
    font-size: 6rem;
    letter-spacing: 0.05em;
    -webkit-text-stroke: 3px #000;
  }
}
@media (max-width: 480px) {
  .ghost-text {
    font-size: 3.2rem;
    letter-spacing: 0.05em;
  }
}
.her-hr {
  width: 80%;
  height: 0.2vw;
  border: none;
  margin: 20px auto 30px;
  background: linear-gradient(
    to right,
    transparent,
    #ffffff 20%,
    #ffffff 50%,
    #ffffff 80%,
    transparent
  );
}
@media (max-width: 480px) {
  .her-hr {
    width: 80%;
    height: 0.5vw;
  }
}
.fb-custom-share {
    display: inline-flex;
    align-items: center;
    gap: 8px;

    background: #060080;
    color: #fff;

    padding: 12px 18px;
    border-radius: 10px;

    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    transition: all .25s ease;
}
.fb-custom-share:hover {
    background: #0900bd;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(24,119,242,.5);
}
.fb-custom-share::before {
    content: "";
    width: 18px;
    height: 18px;
    background: url("https://giardino.bio/img/facebook/Facebook_f_logo.svg")
                no-repeat center / contain;
}
 .accordion {
	  max-width: 1200px;
  margin: 10px auto 0 auto;
  box-sizing: border-box;
  overflow: hidden;
  position: relative; 
      border-top: 1px solid #ccc;
    }

    .accordion-item {
      border-bottom: 1px solid #ccc;
    }

    .accordion-header {
      background: #000000;
      border: none;
      width: 100%;
	  margin: 10px 0 10px 0;
      text-align: center;
      padding: 1rem;
      font-size: 1.8rem;
      font-weight: 600;
      color: #fff;
      cursor: pointer;
      position: relative;
      transition: background 0.3s ease;
	  position: relative; /* Обов'язково, щоб стрілка не тікала до краю всього екрана */
    width: 100%;
    box-sizing: border-box; /* Гарантує, що 100% ширини включає в себе падінги */
    overflow: hidden; /* Обрізає все, що намагається вилізти за межі */
    padding-right: 3rem !important; /* Залишаємо місце справа, щоб текст не наїжджав на стрілку */
    }

    .accordion-header:hover {
      background: #000000;
    }

    .accordion-header::after {
      content: '\25BC';
      position: absolute;
      right: 1rem;
      transition: transform 0.3s ease;
	  content: '\25BC';
    position: absolute;
    right: 20px; /* Фіксований відступ від правого внутрішнього краю */
    top: 50%;
    transform: translateY(-50%); /* Центруємо стрілку вертикально */
    font-size: 1.2rem;
    pointer-events: none; /* Щоб клік по стрілці проходив крізь неї на кнопку */
}

/* Корекція для активного стану (коли акордеон відкритий) */
.accordion-header.active::after {
    transform: translateY(-50%) rotate(180deg); /* Зберігаємо центрування при повороті */
    }

    .accordion-header.active::after {
      transform: rotate(180deg);
    }

    .accordion-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.6s ease, padding 0.3s ease;
      padding: 0 1rem;
    }

    .accordion-content.open {
      padding: 1rem;
    }

    .accordion-content p {
      margin: 0;
      line-height: 1.6;
    }

    @media (max-width: 600px) {
      .plant-card {
        margin: 1rem;
      }
    }

.article-body {
    width: 100%;
    display: block;
}
.article-body::after {
    content: "";
    display: block;
    clear: both;
}

.accordion-header-moon {
  display: flex;
  align-items: center;
  text-align: center;
  gap: 10px;
  margin: 20px 0 10px 0;
}


.modern-photo-block {
    padding: 0;
    line-height: 0;
    margin: 0 0 20px 0;
    width: 100%;
    float: none;
	position: relative;
    z-index: 2;
}
.responsive-img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;

    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);

    cursor: zoom-in;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.responsive-img:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
}
@media (min-width: 768px)
 {
    .modern-photo-block {
        float: left;
        width: 40%;
        margin: 0 25px 20px 0;
    }

}
.image-caption {
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(5px);
    color: #fff;
    padding: 12px 20px;
    position: absolute;
    bottom: 0;
    width: 100%;
    font-size: 0.9rem;
    font-style: italic;
    border-top: 1px solid rgba(255,255,255,0.1);
}
@media (max-width: 600px) {
    .article-image-container {
        margin: 1.5rem -10px;
        width: calc(100% + 20px);
    }
    .modern-image-wrapper {
        border-radius: 10px;
    }
}
  .image-wrapper {
 display: flex;
    flex-wrap: wrap;

    border-radius: 10px;
    overflow: hidden;
    max-width: 1200px;
    width: 100%;
}
.responsive-img {
    width: 100%;
    height: auto;
    display: block;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    border-radius: 12px; 
    cursor: zoom-in;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.responsive-img:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.25);
}
.lightbox {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.85);
    backdrop-filter: blur(8px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 100000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.4s ease, visibility 0.4s ease;
}

.lightbox.active {
    opacity: 1;
    visibility: visible;
}

.lightbox-img {
    max-width: 90vw !important;
    max-height: 85vh !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain;
    border-radius: 8px;
    box-shadow: 0 10px 50px rgba(0, 0, 0, 0.5);
    transform: scale(0.8);
    transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    margin: 0;
}

.lightbox.active .lightbox-img {
    transform: scale(1);
}
.lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 40px;
    cursor: pointer;
    transition: color 0.3s ease, transform 0.3s ease;
    z-index: 10000;
}
.lightbox-close:hover {
    color: #ff4757;
    transform: scale(1.1);
}
.ghost-text:empty {
    display: none;
}


.breadcrumbs {
	 background:
    linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.2)),
  url('https://giardino.bio/img/breadcrumbs.jpg') center/cover no-repeat;
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  justify-content: center;
  position: relative;
  z-index: 2;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.breadcrumbs li {
  display: flex;
  align-items: center;
  font-size: 1.5em;
  white-space: normal;
  margin-bottom: 5px;
}
.breadcrumbs li a {
  color: #9CD6FF;
  text-decoration: none;
  transition: color 0.3s ease;
  text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.9);
}
.breadcrumbs li a:hover {
  color: #DEF2FF; 
  text-decoration: underline;
}
.breadcrumbs li:not(:last-child)::after {
  content: '❯';
  margin: 0 12px;
  color: #DEF2FF;
  font-size: 12px;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
  /* Щоб розділювач не переносився окремо від пункту */
  display: inline-block;
  vertical-align: middle;
}
.breadcrumbs li:last-child {
  color: #DEF2FF;
  font-weight: 600;
  text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.9);
  pointer-events: none;
  white-space: normal;
}

.wood-container {
  background-image: url('/img/breadcrumbs.jpg');
  background-size: cover;
  background-position: center;
  padding: 15px 30px;
/*  border-radius: 8px; */
  display: block; 
  width: 100%;
  max-width: 1200px;
  margin: 10px auto 0 auto;
  box-sizing: border-box;
  overflow: hidden;
  position: relative; 
  z-index: 2;        
  box-shadow: 0px 5px 15px -5px rgba(0, 0, 0, 0.6); 
}
.wood-container::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.5); 
  z-index: 2;
}

	.wood-container h1 {
	position: relative;
    z-index: 3;
    text-align: center;
    font-size: 2rem;
    margin-top: 0;
    margin-bottom: 15px;	
	  color: #E8E8E8;
  }
 	.wood-container h2 {
	position: relative;
    z-index: 3;
    text-align: center;
    font-size: 1.8rem;
    margin-top: 0;
    margin-bottom: 15px;	
	  color: #E8E8E8;
  } 
  
   	.wood-container p {
	position: relative;
    z-index: 3;
    text-align: center;
    font-size: 1.3rem;
    margin-top: 0;
    margin-bottom: 15px;	
	  color: #E8E8E8;
  } 

  </style>
</head>