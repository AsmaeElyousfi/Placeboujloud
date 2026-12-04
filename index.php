<?php
include "events.php";
include "artistes.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
   <script>
const eventsData = <?php echo json_encode($eventsData, JSON_PRETTY_PRINT); ?>;

console.log(eventsData);
</script>


<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<script src="https://cdn.jsdelivr.net/npm/translate@1/translate.min.js"></script>

<script src="js/Translations.js"></script>
<script src="js/Language.js"></script>
<script src="main.js" defer></script>
<title>Document</title>
</head>
<body>
<header id="header">
  <div class="header-container">
    
    <!-- Logo -->
    <div class="logo">
      <a href="#">
        <img src="img/c242aa73-386f-43e5-a691-b5010e427ba5.png" alt="Logo">
      </a>
    </div>

    <!-- Navigation -->
    <nav>
      <ul>
        <li data-i18n="accueil"><a href="#accueil">Accueil</a></li>
        <li data-i18n="histoire"><a href="#histoire">Histoire</a></li>
        <li data-i18n="portes"><a href="#portes">les portes</a></li>
        <li data-i18n="services"><a href="#services">Services</a></li>
        <li data-i18n="transport"><a href="#transports">transport</a></li>
        <li data-i18n="gallery"><a href="#gallerySection">Gallery</a></li>
        <li data-i18n="evenements"><a href="#eventsSection">Événements</a></li>
        <li data-i18n="artistes"><a href="#artistes">Artistes</a></li>
        <li data-i18n="calendrier"><a href="#calendrier">Calendrier</a></li>
      </ul>
    </nav>

    <!-- Header Actions (Language Switcher & Buttons) -->
    <div class="header-actions">
      <div class="language-switcher">
        <select id="langSelect" onchange="changeLanguage(this.value)">
          <option value="fr">FR 🇫🇷</option>
          <option value="en">EN 🇬🇧</option>
          <option value="ar">AR 🇲🇦</option>
        </select>
      </div>

      <!-- <button class="login"> 
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> 
        <span>Connexion</span>
      </button> -->
    </div>

  </div>
</header>
<main>
   <section class="hero" id="accueil" >
     
    <img src="img/23f1b9f4-c064-48f4-b80c-5db2e210786d.png" class="hero-image">
    <div class="overlay"></div>

    <div class="hero-content">

        <div class="left">

            <span class="icon">✦</span>
          <h1>
            <span data-i18n="hero_title" class="bjld">
                Boujloud Fés, </span><br>
                <span data-i18n="hero_subtitle" class="ptr">Patriment & Culture</span>
            </h1>

            <p data-i18n="hero_description">
                Symbole emblématique de la médina de Fès,
                space Boujloud vous invite à découvrir un patrimoine
                riche, vivant et authentique.
            </p>

            <div class="buttons">

                <a href="#services" class="btn1" data-i18n="hero_btn_discover">
                    📍 Découvrir les services
                </a>

                <a href="#eventsSection" class="btn2" data-i18n="hero_btn_events">
                    📅 Voir les événements
                </a>

            </div>

        </div>

    </div>

</section>


<section class="section-title" id="apropos">
    
    <!-- Icône décorative -->
    <div class="title-icon">
        
        <svg xmlns="http://www.w3.org/2000/svg"
        width="38"
        height="38"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        viewBox="0 0 24 24">
        
        <path d="M12 2l2.4 4.8L20 9l-4 4 1 6-5-2.8L7 19l1-6-4-4 5.6-2.2L12 2z"/>
        
    </svg>
    
</div>
<span class="minii" data-i18n="history">✦ Histoire</span>
<h2 class="section-title" >
    
    <span data-i18n="about_heading" class="his">histoire de</span>
    <span class="spotlight" data-i18n="about_spotlight" class="pb">la place Boujloud</span>
</h2>
     
    <div class="title-decoration">

        <span class="line"></span>
        
        <span class="diamond"></span>
        
        <span class="line"></span>

    </div>

    <p  data-i18n="about_sub">Au cœur de la médina de Fès</p>
    
</section>
<!--==========================
DECOUVERTE BOUJLOUD
===========================-->
<section class="discover-section" id="histoire">

    
    
    
    
    <!-- Carte 3 -->
    <div class="place-card">
        
        <div class="place-image">
            <img src="img\376007d4-36cd-45c8-b773-71ed52d5c933.jpeg" alt="Place Boujloud">
        </div>
        
        <div class="place-content">
            
            <div class="place-title">
                
               
                
                <div>
                    <h2 data-i18n="period1_title">1912 – 1956 : Les premiers aménagements</h2>
                    <div class="line"></div>
                </div>
                
            </div>
            
            <p data-i18n="period1_p1">
                Pendant la période du Protectorat français, les autorités ont entrepris plusieurs travaux d'aménagement autour de Bab Boujloud, afin de faciliter la circulation entre la médina et les nouveaux quartiers de Fès. Les abords de la porte ont été progressivement dégagés et organisés pour créer un espace plus vaste, capable d'accueillir les habitants, les commerçants et les voyageurs
            </p>
            
            <p data-i18n="period1_p2">
                Cette transformation a marqué le début de la création de la place Boujloud en tant qu'espace public reliant la ville ancienne à la ville moderne.
            </p>
            
        </div>
        
    </div>
    <div class="place-card">
        
        <div class="place-image">
            <img src="gallery\5092344a-14e2-4c02-b5ca-2246c13a2b75.png" alt="Place Boujloud">
        </div>

        <div class="place-content">

            <div class="place-title">
                
                
                
                <div>
                    <h2 data-i18n="period2_title">1960 – 1990 : Développement et animation de la place</h2>
                    <div class="line"></div>
                </div>
                
            </div>
            
            <p data-i18n="period2_p1">
                Après l'indépendance du Maroc en 1956, la place Boujloud a continué à se développer pour répondre aux besoins de la population. Des travaux d'amélioration ont été réalisés afin d'embellir l'espace et de faciliter l'accès à la médina.
            </p>

            <p data-i18n="period2_p2">
                La place est progressivement devenue un lieu de rencontre où les habitants se retrouvaient pour se promener, faire leurs achats ou se rendre dans les commerces voisins. Elle accueillait également des manifestations locales, des fêtes populaires et diverses activités culturelles, renforçant ainsi son rôle dans la vie quotidienne des Fassis.
            </p>
            
        </div>

    </div>
    <div class="place-card">
        
        <div class="place-image">
            <img src="img/WhatsApp Image 2026-07-13 at 11.46.49 AM.jpeg" alt="Place Boujloud">
        </div>
        
        <div class="place-content">
            
            <div class="place-title">

                
                
                <div>
                    <h2 data-i18n="period3_title">Depuis les années 2000 : Modernisation et valorisation touristique</h2>
                    <div class="line"></div>
                </div>
                
            </div>
            
            <p data-i18n="period3_p1">
                À partir des années 2000, la place Boujloud a bénéficié de plusieurs projets de réaménagement et de rénovation destinés à préserver son patrimoine tout en améliorant son attractivité. Les espaces publics ont été modernisés, l'éclairage et les équipements ont été renforcés, et la place est devenue un important pôle touristique.
            </p>
            
            
            
        </div>
        
    </div>
    
</section>


<!--==========================
Les statistiques 
===========================-->

<section class="stats-section" >
    
    <div class="stat-card">
        
        <div class="stat-item">
            
            <div class="stat-icon">
                
                <!-- Calendar -->
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none"
                stroke="#0B2D63" stroke-width="2">
                
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
                
            </svg>
            
        </div>
        
        <div class="stat-text">
            
            <h2 data-i18n="val">le XIIe–XIIIe siècle</h2>
            
            <p data-i18n="text">Construction de la place Boujloud</p>
            
            <span></span>
            
        </div>
        
        </div>

        <div class="divider"></div>
        
        <div class="stat-item">
            
            <div class="stat-icon">

                <!-- People -->
                <svg width="36" height="36" viewBox="0 0 24 24"
                fill="none" stroke="#0B2D63" stroke-width="2">
                
                    <circle cx="9" cy="8" r="3"/>
                    <circle cx="17" cy="9" r="2"/>
                    <path d="M3 20a6 6 0 0 1 12 0"/>
                    <path d="M15 20a4 4 0 0 1 6 0"/>
                    
                </svg>

            </div>
            
            <div class="stat-text">
                
                <h2 data-i18n="vall">Plusieurs</h2>
                
                <p data-i18n="textt">Festivals et événements chaque année</p>
                
                <span></span>
                
            </div>
            
        </div>
        
        <div class="divider"></div>
        
        <div class="stat-item">
            
            <div class="stat-icon">
                
                <!-- UNESCO -->
                <svg width="36" height="36" viewBox="0 0 24 24"
                fill="none" stroke="#0B2D63" stroke-width="2">
                
                <path d="M4 9h16"/>
                <path d="M5 9v9"/>
                <path d="M9 9v9"/>
                <path d="M15 9v9"/>
                <path d="M19 9v9"/>
                <path d="M3 18h18"/>
                <path d="M12 3l8 4H4z"/>
                
                </svg>
                
            </div>
            
            <div class="stat-text">
                
                <h2 data-i18n="valll">UNESCO</h2>
                
                <p data-i18n="texttt">Médina de Fès classée Patrimoine Mondial</p>
                
                <span></span>
                
            </div>

        </div>
        
    </div>
    
</section>


<!--==========================
Les portes  
===========================-->
<section class="portes-section" id="portes">
    <!-- Titre -->
    <div class="section-title">
        <span class="minii" data-i18n="portes_mini">✦ LES portes</span>
        <h2 data-i18n="portes_title">Les Portes Historiques de Fès</h2>
        <p data-i18n="portes_subtitle">Découvrez les portes emblématiques qui entourent espace Boujloude.</p>
    </div>
    
    <!-- Slider -->
    <div class="slider">
        <!-- Flèche gauche -->
        <button class="prev">&#10094;</button>

        <!-- Container -->
        <div class="slider-container">
            <div class="slider-track">

                <!-- CARTE 1 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/5032abce-eed4-4325-b4f4-301b69e14489.png" alt="">
                        <span class="badgee" data-i18n="badge_main">PORTE PRINCIPALE</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_boujloud_title">Bab Boujloud</h3>
                        <p data-i18n="porte_b_boujloud_desc">
                            La Porte Bleue de Fès, construite en 1913. Elle se trouve à l’entrée de la médina de Fès. Elle est connue pour ses magnifiques zelliges bleus et ses trois arches.
                        </p>
                        <div class="card-info">
                            <span data-i18n="place_boujloud">📍 Place Boujloud</span>
                            <span data-i18n="duree">🚶 3 min</span>
                        </div>
                        <a href="https://www.google.com/maps/place/Bab+Boujloud/@34.0614921,-4.9855869,154m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff4afd5cb578f:0x5d076627d9f8cae9!2sPlace+Boujloud,+F%C3%A8s!3b1!8m2!3d34.0607481!4d-4.9866128!16s%2Fg%2F11bzvdrzgj!3m5!1s0xd9ff4af0e94a903:0xeb1371f4654b8c3d!8m2!3d34.0617289!4d-4.9840054!16s%2Fg%2F119pg7sjs?entry=ttu&g_ep=EgoyMDI2MDcxNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>
                
                <!-- CARTE 2 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/e3fb5dcd-f90d-4b8d-a55c-8ca694170f41.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_mahrouk_title">Bab Mahrouk</h3>
                        <p data-i18n="porte_b_mahrouk_desc">
                            construite en 1204. Elle se trouve à l’entrée ouest de la médina de Fès. Elle se distingue par son architecture almohade et ses décorations en zelliges..
                        </p>
                        <div class="card-info">
                            <span data-i18n="porte_b_mahrouk_title">📍 Bab Mahrouk</span>
                            <span data-i18n="duree">🚶 15 min</span>
                        </div>
                        <a href="https://www.google.com/maps/place/Bab+Mahrouk/@34.0622133,-4.9859401,507m/data=!3m1!1e3!4m6!3m5!1s0xd9ff4afee5e1c0d:0x3672bfc5a7b519b4!8m2!3d34.0626318!4d-4.9860931!16s%2Fg%2F122vlg2r?entry=ttu&g_ep=EgoyMDI2MDcxNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>
                
                <!-- CARTE 3 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/ffa47065-cad4-44c1-82d2-4d300e96e5a2.png" alt="">
                        <span class="badge" data-i18n="badge_north">PORTE NORD</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_lmakina_title">Bab Lmakina</h3>
                        <p data-i18n="porte_b_lmakina_desc">
                            construite au XIXᵉ siècle. Elle se trouve près du palais royal de Fès. Elle est connue pour sa grande porte et son architecture inspirée des fortifications.
                        </p>
                        <div class="card-info">
                            <span data-i18n="porte_b_lmakina_title">📍 Bab Lmakina</span>
                            <span data-i18n="duree">🚶 18 min</span>
                        </div>
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>

                <!-- CARTE 4 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/3d773489-1775-48e9-9054-8456d849b665.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_dakkakin_title">Bab Dakkakin</h3>
                        <p data-i18n="porte_b_dakkakin_desc">
                            construite au XIXᵉ siècle. Elle se trouve près du palais royal de Fès. Elle est connue pour ses grandes portes et son architecture traditionnelle.
                        </p>
                        <div class="card-info">
                            <span data-i18n="porte_b_dakkakin.title">📍 Place Dakkakin</span>
                            <span data-i18n="duree">🚶 12 min</span>
                        </div>
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>
                
                <!-- CARTE 5 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/be6c7306-d029-4697-ab7d-987cc9759350.png" alt="">
                        <span class="badge" data-i18n="badge_south">PORTE SUD</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_segma_title">Bab Segma</h3>
                        <p data-i18n="porte_b_segma_desc">
                            construite au XIIIᵉ siècle. Elle se trouve à l’entrée de la médina de Fès. Elle est connue pour ses anciennes murailles et son architecture historique.
                        </p>
                        <div class="card-info">
                            <span data-i18n="porte_b_segma_title">📍 Bab Segma</span>
                            <span data-i18n="duree">🚶 22 min</span>
                        </div>
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>
                
                <!-- CARTE 6 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/dd7ae3ce-1dac-4ca6-b974-2346a326f86c.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_chems_title">Bab Chems</h3>
                        <p data-i18n="porte_b_chems_desc">
                           une ancienne porte de Fès. Elle se trouve près de la médina de Fès. Elle est connue pour son architecture traditionnelle et son importance historique.
                        </p>
                        <div class="card-info">
                            <span data-i18n="porte_b_chems_title">📍 Bab Chems</span>
                            <span data-i18n="duree">🚶 8 min</span>
                        </div>
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>

                <!-- CARTE 7 -->
                <div class="porte-card">
                    <div class="card-image">
                        <img src="img/91cb1753-677c-4cb6-a950-cfe48ebc662f.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>
                    <div class="card-content">
                        <h3 data-i18n="porte_b_chorfa_title">Bab Chorfa</h3>
                        <p data-i18n="porte_b_chorfa_desc">
                            Ancienne porte de Fès. Elle se trouve à l’entrée de la médina de Fès. Elle est connue pour son architecture traditionnelle et ses décorations en zelliges.
                        </p>
                        <div class="card-info">
                            <span data-i18n="porte_b_chorfa_title">📍 Bab Chorfa</span>
                            <span data-i18n="duree">🚶 10 min</span>
                        </div>
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">localisation</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Flèche droite -->
        <button class="next">&#10095;</button>
    </div>
</section>
<!--
<section class="portes-section" id="portes">
    
    <!-- Titre --
    <div class="section-title">
        <span class="minitt" data-i18n="portes_mini">✦ LES portes</span>
        <h2 data-i18n="portes_title">Les Portes Historiques de Fès</h2>
        <p   data-i18n="portes_subtitle">Découvrez les portes emblématiques qui entourent espace Boujloude.</p>
    </div>
    
    <!-- Slider --
    <div class="slider">
        
        <!-- Flèche gauche --
        <button class="prev">&#10094;</button>

        <!-- Container --
        <div class="slider-container">
            
            <div class="slider-track">

                <!-- ================== CARTE 1 ================== --
                
                <div class="porte-card">
                    
                    <div class="card-image">
                        <img src="img/5032abce-eed4-4325-b4f4-301b69e14489.png" alt="">
                        <span class="badgee" data-i18n="badge_main">PORTE PRINCIPALE</span>
                    </div>
                    
                    <div class="card-content">
                        
                        <h3 data-i18n="porte_b_boujloud_title">Bab Boujloud</h3>
                        
                        <p data-i18n="porte_b_boujloud_desc">
                            La Porte Bleue de Fès, construite en 1913. Elle se trouve à l’entrée de la médina de Fès.
                            Elle est connue pour ses magnifiques zelliges bleus et ses trois arches.
                            
                        </p>
                        
                        <div class="card-info" >
                            
                            <span data-i18n="place_boujloud">
                                📍 Place Boujloud
                            </span>
                            
                            <span data-i18n="duree">
                                🚶 3 min
                            </span>
                            
                        </div>

                        <a href="https://www.google.com/maps/place/Bab+Boujloud/@34.0614921,-4.9855869,154m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff4afd5cb578f:0x5d076627d9f8cae9!2sPlace+Boujloud,+F%C3%A8s!3b1!8m2!3d34.0607481!4d-4.9866128!16s%2Fg%2F11bzvdrzgj!3m5!1s0xd9ff4af0e94a903:0xeb1371f4654b8c3d!8m2!3d34.0617289!4d-4.9840054!16s%2Fg%2F119pg7sjs?entry=ttu&g_ep=EgoyMDI2MDcxNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="porte_location_btn">
                    localisation 
                </a>
                
            </div>
            
        </div>
        
        <!-- ================== CARTE 2 ================== --
        
        <div class="porte-card">
            
            <div class="card-image">
                <img src="img/e3fb5dcd-f90d-4b8d-a55c-8ca694170f41.png" alt="">
                <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
            </div>
            
            <div class="card-content">
                
                <h3 data-i18n="porte_b_mahrouk_title">Bab Mahrouk</h3>
                
                <p data-i18n="porte_b_mahrouk_desc">
                    construite en 1204. Elle se trouve à l’entrée ouest de la médina de Fès. 
                            Elle se distingue par son architecture almohade et ses décorations en zelliges..
                        </p>
                        
                        <div class="card-info">
                            
                            <span data-i18n="porte_b_mahrouk_title">
                                📍 Bab Mahrouk
                            </span>
                            
                            <span data-i18n="duree">
                                🚶 15 min
                            </span>
                            
                        </div>
                        
                        <a href="https://www.google.com/maps/place/Bab+Mahrouk/@34.0622133,-4.9859401,507m/data=!3m1!1e3!4m6!3m5!1s0xd9ff4afee5e1c0d:0x3672bfc5a7b519b4!8m2!3d34.0626318!4d-4.9860931!16s%2Fg%2F122vlg2r?entry=ttu&g_ep=EgoyMDI2MDcxNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="porte_location_btn">
                            localisation 
                        </a>
                        
                    </div>
                    
                </div>
                
                <!-- ================== CARTE 3 ================== --
                
                <div class="porte-card">
                    
                    <div class="card-image">
                        <img src="img/ffa47065-cad4-44c1-82d2-4d300e96e5a2.png" alt="">
                        <span class="badge" data-i18n="badge_north">PORTE NORD</span>
                    </div>
                    
                    <div class="card-content">
                        
                        <h3 data-i18n="porte_b_lmakina_title">Bab Lmakina</h3>
                        
                        <p data-i18n="porte_b_lmakina_desc">
                            construite au XIXᵉ siècle. Elle se trouve près du palais royal de Fès.
                            Elle est connue pour sa grande porte et son architecture inspirée des fortifications.
                        </p>
                        
                        <div class="card-info" data-i18n="place2.p1">
                            
                            <span data-i18n="porte_b_lmakina_title">
                                📍 Bab Lmakina
                            </span>
                            
                            <span data-i18n="duree">
                                🚶 18 min
                            </span>
                            
                        </div>

                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">
                    localisation 
                </a>

                    </div>
                    
                </div>

                <!-- ================== CARTE 4 ================== --

                <div class="porte-card">

                    <div class="card-image">
                        <img src="img/3d773489-1775-48e9-9054-8456d849b665.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>
                    
                    <div class="card-content">
                        
                        <h3 data-i18n="porte_b_dakkakin_title">Bab Dakkakin</h3>
                        
                        <p data-i18n="porte_b_dakkakin_desc">
                            construite au XIXᵉ siècle. Elle se trouve près du palais royal de Fès. 
                            Elle est connue pour ses grandes portes et son architecture traditionnelle.
                        </p>
                        
                        <div class="card-info">
                            
                            <span data-i18n="porte_b_dakkakin.title">
                                📍 Place Dakkakin
                            </span>
                            
                            <span data-i18n="duree">
                                🚶 12 min
                            </span>
                            
                        </div>
                        
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">
                            localisation 
                        </a>
                        
                    </div>
                    
                </div>
                
               
                
                
                
                <!-- ================== CARTE 6 ================== --
                
                <div class="porte-card">
                    
                    <div class="card-image">
                        <img src="img/be6c7306-d029-4697-ab7d-987cc9759350.png" alt="">
                        <span class="badge" data-i18n="badge_south">PORTE SUD</span>
                    </div>
                    
                    <div class="card-content">
                        
                        <h3 data-i18n="porte_b_segma_title">Bab Segma</h3>
                        
                        <p data-i18n="porte_b_segma_desc">
                            construite au XIIIᵉ siècle. Elle se trouve à l’entrée de la médina de Fès. 
                            Elle est connue pour ses anciennes murailles et son architecture historique.
                        </p>
                        
                        <div class="card-info">
                            
                            <span data-i18n="porte_b_segma_title">
                                📍 Bab Segma
                            </span>
                            
                            <span data-i18n="duree">
                                🚶 22 min
                            </span>
                            
                        </div>
                        
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">
                            localisation 
                        </a>
                        
                    </div>
                    
                </div>
                
                <!-- ================== CARTE 7 ================== --
                
                <div class="porte-card">

                    <div class="card-image">
                        <img src="img/dd7ae3ce-1dac-4ca6-b974-2346a326f86c.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>

                    <div class="card-content">
                        
                        <h3 data-i18n="porte_b_chems_title">Bab Chems</h3>

                        <p data-i18n="porte_b_chems_desc">
                           une ancienne porte de Fès. Elle se trouve près de la médina de Fès.
                            Elle est connue pour son architecture traditionnelle et son importance historique.
                        </p>
                        
                        <div class="card-info">
                            
                            <span data-i18n="porte_b_chems_title">
                                📍 Bab Chems
                            </span>

                            <span data-i18n="duree">
                                🚶 8 min
                            </span>
                            
                        </div>
                        
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">
                            localisation 
                        </a>
                        
                    </div>

                </div>

                <!-- ================== CARTE 8 ================== --
                
                <div class="porte-card">

                    <div class="card-image">
                        <img src="img/91cb1753-677c-4cb6-a950-cfe48ebc662f.png" alt="">
                        <span class="badge" data-i18n="badge_historic">PORTE HISTORIQUE</span>
                    </div>
                    
                    <div class="card-content">
                        
                        <h3 data-i18n="porte_b_chorfa_title">Bab Chorfa</h3>
                        
                        <p data-i18n="porte_b_chorfa_desc">
                            Ancienne porte de Fès. Elle se trouve à l’entrée de la médina de Fès.
                            Elle est connue pour son architecture traditionnelle et ses décorations en zelliges.
                        </p>
                        
                        <div class="card-info">
                            
                            <span data-i18n="porte_b_chorfa_title">
                                📍 Bab Chorfa
                            </span>
                            
                            <span data-i18n="duree">
                                🚶 10 min
                            </span>
                            
                        </div>
                        <a href="https://maps.google.com/?q=Bab+Boujloud+Fes" target="_blank" data-i18n="porte_location_btn">
                            localisation 
                        </a>
                        
                    </div>
                    
                </div>
                
            </div>
            
        </div>
        
        <!-- Flèche droite -
        <button class="next">&#10095;</button>
        
    </div>
</section> 
--------->
<!--=============================
A PROXIMITÉ DE BOUJLOUD
==============================-->

<section class="services-section" id="services">
    
    <div class="section-title">
        
        <span class="minii"  data-i18n="services_mini">
            ✦ les servivces
        </span>

        <h2  data-i18n="services_title">
            Découvrez les meilleurs services autour de espace Boujloud
        </h2>

        <p data-i18n="services_sub">
            Trouvez facilement un hôtel, un restaurant, un jardin,
            un hammam ou un parking à quelques minutes de la Porte Bleue.
        </p>

    </div>


    <!--========================
            TABS
    =========================-->

        <div class="service-tabs">

            <button class="tab-btn active" data-tab="hotels" data-i18n="tabs_hotels">
                🏨 Hotels & Riads
            </button>

            <button class="tab-btn" data-tab="restaurants" data-i18n="tabs_restaurants">
                🍽 Restaurants
            </button>

            <button class="tab-btn" data-tab="jardins" data-i18n="tabs_jardins">
                🌳 Jardins
            </button>

            <button class="tab-btn" data-tab="toilettes" data-i18n="tabs_toilettes">
                🚻 Toilettes publiques
            </button>

            <button class="tab-btn" data-tab="parkings" data-i18n="tabs_parkings">
                🚗 Parkings
            </button>

        </div>


    <!--===================================
          HOTELS & RIADS
    ====================================-->

    <div class="cards-container active" id="hotels">


        <!-- Card 1 -->
      
        <div class="service-card">
             

             
                
                <img src="img/7f3d942d-4fcd-4333-86b7-0711b7975e28.png" alt="La Kasbah Salam">

            <span class="rating" data-i18n="services_rating">⭐ 4.4</span>

            <div class="service-content">

                <h3 data-i18n="hotel_kasbah_title">La Kasbah Salam</h3>

                <p data-i18n="hotel_kasbah_desc">
                    Riad traditionnel avec patio, restaurant
                    et terrasse .
                </p>

                <ul>

        

                    <li data-i18n="hotel_kasbah_price">💰 322 DH/ nuit</li>

                    <li data-i18n="hotel_kasbah_hours">🕘 Ouvert 24h/24</li>

                </ul>

                    <a href="https://www.google.com/maps/place/La+Kasbah+Salam/@34.0613264,-4.9865184,15z/data=!4m22!1m11!3m10!1s0xd9ff4afa04adfcb:0x61ffc807fd1b50cd!2sLa+Kasbah+Salam!5m2!4m1!1i2!8m2!3d34.0621506!4d-4.9846146!10e5!16s%2Fg%2F11dxcvbsg3!3m9!1s0xd9ff4afa04adfcb:0x61ffc807fd1b50cd!5m2!4m1!1i2!8m2!3d34.0621506!4d-4.9846146!10e7!16s%2Fg%2F11dxcvbsg3?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D"
                    target="_blank" data-i18n="services_gmaps_link">

                    Voir sur Google Maps

                </a>

            </div>

        </div>


        <!-- Card 2 -->

        <div class="service-card">

            <img src="img/3567d599-1e35-42fb-b217-8ec48d615fbc.png" alt="Riad Laaroussa">

            <span class="rating" data-i18n="rating">⭐ 4.3</span>

            <div class="service-content">

                <h3 data-i18n="hotel_lalla_title">Dar Lalla Wafae</h3>

                <p data-i18n="hotel_lalla_desc">

                    Magnifique riad avec spa,
                    piscine et restaurant marocain.

                </p>

                <ul>

    

                    <li data-i18n="hotel_lalla_price">💰 140-150 DH / nuit  </li>

                    <li data-i18n="hotel_lalla_hours">🕘 Ouvert 24h/24</li>

                </ul>

                    <a href="https://www.google.com/maps/place/Dar+Lalla+Wafae/@34.0615493,-4.9874133,324m/data=!3m1!1e3!4m9!3m8!1s0xd9f8b1000000073:0x6bb78e00a0439600!5m2!4m1!1i2!8m2!3d34.0603498!4d-4.9846038!16s%2Fg%2F11f4wtmv69?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" data-i18n="services_gmaps_link">

                    Voir sur Google Maps

                </a>

            </div>

        </div>


        <!-- Card 3 -->

        <div class="service-card">

            <img src="img/fe05265d-2d0e-4227-83a5-72ab8fb4bc17.png" alt="Dar Bensouda">

            <span class="rating" data-i18n="services_rating">⭐ 4.0</span>

            <div class="service-content" >

                <h3 data-i18n="hotel_bab_boujloud_title">hotel bab boujloud</h3>

                <p data-i18n="hotel_bab_boujloud_desc">

                    Ancienne demeure transformée
                    en riad de luxe.

                </p>

                <ul>

                    

                    <li data-i18n="hotel_bab_boujloud_price">💰 208 DH / nuit</li>

                    <li data-i18n="hotel_bab_boujloud_hours">🕘 Ouvert 24h/24</li>

                </ul>

                <a href="https://www.google.com/maps/place/hotel+bab+boujloud/@34.0613014,-4.9838478,385m/data=!3m1!1e3!4m9!3m8!1s0xd9ff4af183844fb:0xa64059001e3beb82!5m2!4m1!1i1!8m2!3d34.0613265!4d-4.9838895!16s%2Fg%2F1hc37nv1p?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" data-i18n="services_gmaps_link">

                    Voir sur Google Maps

                </a>

            </div>

        </div>


        <!-- Card 4 -->

        <div class="service-card">

            <img src="img/ecbb6304-4822-46a5-aa1d-8b70da85ce43.png" alt="Palais Faraj">

            <span class="rating" data-i18n="services_rating">⭐ 4.8</span>

            <div class="service-content">

                <h3 data-i18n="hotel_haddaji_title">Riad Haddaji Fes</h3>

                <p data-i18n="hotel_haddaji_desc">

                    Hôtel de luxe avec vue
                    panoramique sur la médina.

                </p>

                <ul>

                    

                    <li data-i18n="hotel_haddaji_price">💰 245 DH / nuit</li>

                    <li data-i18n="hotel_haddaji_hours">🕘 Ouvert 24h/24</li>

                </ul>

                <a href="https://www.google.com/maps/place/Riad+Haddaji+Fes/@34.0611215,-4.9874091,315m/data=!3m1!1e3!4m9!3m8!1s0xd9ff4af0e08aa2d:0x856d7008b2100b3f!5m2!4m1!1i1!8m2!3d34.0609744!4d-4.9840462!16s%2Fg%2F11pdyk9jsj?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" data-i18n="services_gmaps_link">

                    Voir sur Google Maps

                </a>

            </div>

        </div>


        <!-- Card 5 -->

        <div class="service-card">

            <img src="img/62c4af49-6d60-4d22-a686-142ae745469f.png" alt="Riad Rcif">

            <span class="rating" data-i18n="services_rating">⭐ 4.5</span>

            <div class="service-content">

                <h3 data-i18n="hotel_nour_title">Dar Nour Fes</h3>

                <p data-i18n="hotel_nour_desc">

                    Riad authentique situé
                    au cœur de la médina.

                </p>

                <ul>

                  

                    <li data-i18n="hotel_nour_price">💰 À partir de 780 DH / nuit</li>

                    <li data-i18n="hotel_nour_hours">🕘 Ouvert 24h/24</li>

                </ul>

                <a href="https://www.google.com/maps/place/Dar+Nour+Fes/@34.0604853,-4.9851565,280m/data=!3m1!1e3!4m9!3m8!1s0xd9ff4ae2c412dbd:0x6d3ecc32c2deeb13!5m2!4m1!1i2!8m2!3d34.0602785!4d-4.9842254!16s%2Fg%2F11f4tbqzj7?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" data-i18n="services_gmaps_link">

                    Voir sur Google Maps

                </a>

            </div>

        </div>

        
        <div class="service-card" >

            <img src="img/88ea7b01-154d-4aa7-9a79-a62bd8026d43.png" alt="Riad Rcif">

            <span class="rating" data-i18n="services.rating">⭐ 4.5</span>

            <div class="service-content">

                <h3 data-i18n="hotel_fatimazahra_title">Dar Fatimazahra</h3>

                <p data-i18n="hotel_fatimazahra_desc">

                    Riad authentique situé
                    au cœur de la médina.

                </p>

                <ul data-i18n="">

                  

                    <li data-i18n="hotel_fatimazahra_price">💰 245-277 MAD / nuit</li>

                    <li data-i18n="hotel_fatimazahra_hours">🕘 Ouvert 24h/24</li>

                </ul >

                <a href="https://www.google.com/maps/place/Dar+Fatimazahra/@34.0603645,-4.984418,98m/data=!3m1!1e3!4m9!3m8!1s0xd9ff4af04ec05a9:0x69f795503705250!5m2!4m1!1i2!8m2!3d34.0604074!4d-4.984105!16s%2Fg%2F11b73ppy0l?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" data-i18n="services_gmaps_link">

                    Voir sur Google Maps

                </a>

            </div>

        </div>


    </div>

    
    <!-- jardiiiiiiiiiiiiiiiiiiiiiiiiiin -->
    <!--==========================
        JARDINS
===========================-->

<div class="cards-container" id="jardins">

    <!-- Carte 1 -->
    <div class="service-card">

        <img src="img/030c24fb-2e72-40ed-86e0-17bc6a78183a.png" alt="Jardin Jnan Sbil">

        <span class="rating" data-i18n="services.rating">⭐ 4.5</span>

        <div class="service-content">

            <h3 data-i18n="jardin_jnan_sbil_title">Jardin Jnan Sbil</h3>

            <p data-i18n="jardin_jnan_sbil_desc">
                Le plus célèbre jardin historique de Fès,
                idéal pour se détendre dans un cadre paisible.
            </p>

            <ul >
               
                <li data-i18n="jardin_jnan_sbil_walking_time">🚶 8 min à pied</li>
                <li data-i18n="jardin_jnan_sbil_free_entry">💰 Entrée gratuite</li>
                <li data-i18n="jardin_jnan_sbil_hours">🕘 08:00 - 19:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/Jnan+Sbil/@34.0581805,-4.9861488,770m/data=!3m1!1e3!4m15!1m7!3m6!1s0xd9ff500234d1aeb:0xded2b4e0c5abcae!2sEntrance+Jardin+Jnane+Sbil!8m2!3d34.0577008!4d-4.9864344!16s%2Fg%2F11zhl_9j8y!3m6!1s0xd9ff4ae09473177:0xd1011727d6b18241!8m2!3d34.0595715!4d-4.9882902!15sChpFbnRyYW5jZSBKYXJkaW4gSm5hbmUgU2JpbFocIhplbnRyYW5jZSBqYXJkaW4gam5hbmUgc2JpbJIBBmdhcmRlbpoBRENpOURRVWxSUVVOdlpFTm9kSGxqUmpsdlQycEdRazlIV1RCbGExSlVZVlZPY0UxRk1ETmxiVkY1VVRKa01FMUdSUkFC4AEA-gEECAAQOg!16s%2Fg%2F11cllb_j64?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D"data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 2 -->
    <div class="service-card">

        <img src="img/bf819f38-d837-43d0-84b0-bb0450537685.png" alt="Parc Boujloud">

        <span class="rating" data-i18n="services.rating">⭐ 4.5 </span>

        <div class="service-content">

            <h3 data-i18n="jardin_place_boujloud_title">jardin Place Boujloud</h3>

            <p data-i18n="jardin_place_boujloud_desc">
                Petit espace vert situé près de la Place Boujloud,
                parfait pour une promenade.
            </p>

            <ul>
             
                <li data-i18n="jardin_place_boujloud_walking_time">🚶 3 min à pied</li>
                <li data-i18n="jardin_place_boujloud_free_entry">💰 Gratuit</li>
                <li data-i18n="jardin_place_boujloud_hours">🕘 Ouvert 24h/24</li>
            </ul>

            <a href="https://www.google.com/maps/place/Jardin+Bab+Boujloud/@34.0614023,-4.9850347,78m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff4afd5cb578f:0x5d076627d9f8cae9!2sPlace+Boujloud,+F%C3%A8s!3b1!8m2!3d34.0607481!4d-4.9866128!16s%2Fg%2F11bzvdrzgj!3m5!1s0xd9ff50043817961:0x2f444dd5dfa8b99b!8m2!3d34.0614792!4d-4.9847778!16s%2Fg%2F11ynm0fr4z?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 3 -->
    <div class="service-card">

        <img src="img/5c33b9af-e1fc-4805-9d43-ecb510b124c2.png" alt="Jardin Batha">

        <span class="rating" data-i18n="services.rating">⭐ 4.6 </span>

        <div class="service-content">

            <h3 data-i18n="jardin_mehrouk_title">Jardin Bab Mehrouk</h3>

            <p data-i18n="jardin_mehrouk_desc">
                Jardin historique situé à proximité
                du Musée Batha.
            </p>

            <ul>
               
                <li data-i18n="jardin_mehrouk_walking_time">🚶 6 min à pied</li>
                <li data-i18n="jardin_mehrouk_free_entry">💰 Gratuit</li>
                <li data-i18n="jardin_mehrouk_hours">🕘 09:00 - 18:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/Jardin+Bab+Mehrouk/@34.0643771,-4.9839261,540m/data=!3m1!1e3!4m6!3m5!1s0xd9ff52bd115388b:0xc6659f105cc7194d!8m2!3d34.0633112!4d-4.9855801!16s%2Fg%2F11v5ts6hcc?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>
<!--
   
    <div class="service-card">

        <img src="img/esplanade-boujloud.jpg" alt="Esplanade Boujloud">

        <span class="rating" data-i18n="services.rating">⭐ 4.4 </span>

        <div class="service-content">

            <h3 data-i18n="place2_p1">Esplanade Boujloud</h3>

            <p data-i18n="place2">
                Grande esplanade accueillant
                plusieurs événements culturels.
            </p>

            <ul>
                <li data-i18n="rest_rim_location">📍 150 m de Bab Boujloud</li>
                <li data-i18n="rest_rim_walking_time">🚶 2 min à pied</li>
                <li data-i18n="rest_rim_free_entry">💰 Gratuit</li>
                <li data-i18n="rest_rim_hours">🕘 Accessible toute la journée</li>
            </ul>

            <a href="https://maps.google.com/?q=Place+Boujloud+Fes" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>


    <div class="service-card">

        <img src="img/jardin-medina.jpg" alt="Jardin de la Médina">

        <span class="rating" data-i18n="services.rating">⭐ 4.7 </span>

        <div class="service-content">

            <h3 data-i18n="jardin_medina_title">Jardin de la Médina</h3>

            <p data-i18n="jardin_medina_desc">
                Un espace calme offrant
                une belle vue sur la médina historique.
            </p>

            <ul>
                <li data-i18n="jardin_medina_location">📍 750 m de Bab Boujloud</li>
                <li data-i18n="jardin_medina_walking_time">🚶 10 min à pied</li>
                <li data-i18n="jardin_medina_free_entry">💰 Gratuit</li>
                <li data-i18n="jardin_medina_hours">🕘 08:30 - 18:30</li>
            </ul>

            <a href="https://maps.google.com/?q=Medina+Fes" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

</div>--- -->
</div>
<!-------------------------------------------Restaurants---------------------------------->


<div class="cards-container" id="restaurants">

    <!-- Carte 1 -->
     <div class="service-card">

        <img src="img/14087969-17ae-459d-8a17-478fd569ba30 (1).png" alt="Jardin Jnan Sbil">

        <span class="rating" data-i18n="services.rating">⭐ 4.7</span>

        <div class="service-content">

            <h3 data-i18n="rest_nagham_title">La Casa Nagham</h3>

            <p data-i18n="rest_nagham_desc">
                Le plus célèbre jardin historique de Fès,
                idéal pour se détendre dans un cadre paisible.
            </p>

            <ul>
                
                <li data-i18n="rest_nagham_walking_time">🚶 8 min à pied</li>
                <li data-i18n="rest_nagham_price">💰 50-100 MAD</li>
                <li data-i18n="rest_nagham_hours">🕘 11:00 - 23:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/La+Casa+Nagham/@34.0613402,-4.9839648,385m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff5894a5d07fb:0x212089b649649647!2sLa+Casa+Nagham!8m2!3d34.0613747!4d-4.9840082!10e9!16s%2Fg%2F11v9_yqd_r!3m5!1s0xd9ff5894a5d07fb:0x212089b649649647!8m2!3d34.0613747!4d-4.9840082!16s%2Fg%2F11v9_yqd_r?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>
    <!-- Carte 2 -->
       <div class="service-card">

        <img src="img/06b01734-167c-49d5-9fe5-35407c672521.png" alt="Parc Boujloud">

        <span class="rating" data-i18n="services.rating">⭐ 4.6</span>

        <div class="service-content" >

            <h3 data-i18n="rest_fez_friends_title">Fez & Friends</h3>

            <p data-i18n="rest_fez_friends_desc">
                Petit espace vert situé près de la Place Boujloud,
                parfait pour une promenade.
            </p>

            <ul>
                <li data-i18n="rest_fez_friends_walking_time">🚶 3 min à pied</li>
                <li data-i18n="rest_fez_friends_price">💰 00-150 MAD</li>
                <li data-i18n="rest_fez_friends_hours">🕘 08:00 - 23:00 </li>
            </ul>

            <a href="https://www.google.com/maps/place/Fez+%26+Friends/@34.0613402,-4.9839648,385m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff5894a5d07fb:0x212089b649649647!2sLa+Casa+Nagham!8m2!3d34.0613747!4d-4.9840082!10e9!16s%2Fg%2F11v9_yqd_r!3m5!1s0xd9ff5a8aa15db63:0xe09df0f2424afefb!8m2!3d34.0610434!4d-4.9835147!16s%2Fg%2F11td9jl5rh?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 3 -->
      <div class="service-card">

        <img src="img/497aa669-c156-461d-bff6-4e52c0ede945.png" alt="Jardin Batha">

        <span class="rating" data-i18n="services.rating">⭐ 4.8</span>

        <div class="service-content">

            <h3 data-i18n="rest_tifinar_title">Tifinar fes restaurant</h3>

            <p data-i18n="rest_tifinar_desc">
                Jardin historique situé à proximité
                du Musée Batha.
            </p>

            <ul>
                
                <li data-i18n="rest_tifinar_walking_time">🚶 6 min à pied</li>
                <li data-i18n="rest_tifinar_price">💰 50-100 MAD</li>
                <li data-i18n="rest_tifinar_hours">🕘 11:00 - 18:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/Tifinar+fes+restaurant/@34.0613402,-4.9839648,385m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff5894a5d07fb:0x212089b649649647!2sLa+Casa+Nagham!8m2!3d34.0613747!4d-4.9840082!10e9!16s%2Fg%2F11v9_yqd_r!3m5!1s0xd9ff5002fd1d363:0xde1489e474f2379b!8m2!3d34.0612736!4d-4.9838948!16s%2Fg%2F11vzvd6y22?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 4 -->
       <div class="service-card">

        <img src="img/8afe5225-83b2-4af2-88d5-fd8cd56f4ac5.png" alt="Esplanade Boujloud">

        <span class="rating" data-i18n="services.rating">⭐ 4.7</span>

        <div class="service-content">

            <h3 data-i18n="rest_rim_title">Restaurant Café RIM</h3>

            <p data-i18n="rest_rim_desc">
                Grande esplanade accueillant
                plusieurs événements culturels.
            </p>

            <ul>
                <li data-i18n="rest_rim_location">📍 150 m de Bab Boujloud</li>
                <li data-i18n="rest_rim_walking_time">🚶 2 min à pied</li>
                <li data-i18n="rest_rim_price">💰 50-100 MAD</li>
                <li data-i18n="rest_rim_hours">🕘 10:00 - 23:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/Restaurant+Caf%C3%A9+RIM/@34.0599518,-4.9894102,770m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff5894a5d07fb:0x212089b649649647!2sLa+Casa+Nagham!8m2!3d34.0613747!4d-4.9840082!10e9!16s%2Fg%2F11v9_yqd_r!3m5!1s0xd9ff50039ec3925:0xb1863419ae1b045c!8m2!3d34.0596809!4d-4.9886254!16s%2Fg%2F11w8_0f96y?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>


    <!-- Carte 5 -->
      <div class="service-card">

        <img src="img/e3fdf297-4abc-4997-8bf1-9d8b65285a26.png" alt="Jardin de la Médina">

        <span class="rating">⭐ 4.6</span>

        <div class="service-content">

            <h3 data-i18n="rest_garden_coffee_title">garden coffee</h3>

            <p data-i18n="rest_garden_coffee_desc">
                Un espace calme offrant
                une belle vue sur la médina historique.
            </p>

            <ul>
                <li data-i18n="rest_garden_coffee_walking_time">🚶 10 min à pied</li>
                <li data-i18n="rest_garden_coffee_price">💰 50-100 MAD</li>
                <li data-i18n="rest_garden_coffee_hours">🕘 08:30 - 18:30</li>
            </ul>

            <a href="https://www.google.com/maps/place/garden+coffee/@34.0599518,-4.9894102,770m/data=!3m1!1e3!4m15!1m8!3m7!1s0xd9ff5894a5d07fb:0x212089b649649647!2sLa+Casa+Nagham!8m2!3d34.0613747!4d-4.9840082!10e9!16s%2Fg%2F11v9_yqd_r!3m5!1s0xd9f8b7078d06d41:0xd4a28d6cb0894948!8m2!3d34.0599519!4d-4.9880641!16s%2Fg%2F11hyhjwy_g?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

</div>




<!---------------toilettes publiques----------------------->
<div class="cards-container" id="toilettes">

    <!-- Carte 1 -->
    <div class="service-card">

        <img src="gallery\Capture d'écran 2026-07-31 002048.png" alt="Jardin Jnan Sbil">

        <span class="rating">⭐ 5 </span>

        <div class="service-content">

            <h3 data-i18n="toilettes_publiques_title">WC Andalous n3</h3>

            <p data-i18n="toilettes_Andalouse_desc">
                les toilettes publiques pour hommes et femmes 
            </p>

            <ul>
                <li data-i18n="toilettes_Andalouse_location">📍 600m de Bab Boujloud</li>
                <li data-i18n="toilettes_Andalouse_duree">🚶 20 min à pied</li>
                <li data-i18n="toilettes_Andalouse_prix">💰 5 MAD</li>
                <li data-i18n="toilettes_Andalouse_horaire">🕘 08:00 - 19:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/WC+Andalous+n3/@34.0590591,-4.9918419,2903m/data=!3m1!1e3!4m10!1m2!2m1!1stoilette+public!3m6!1s0xd9ff3d6156ef98b:0xe0f54915c28e22a4!8m2!3d34.063637!4d-4.9683149!15sCg90b2lsZXR0ZSBwdWJsaWOSAQ9wdWJsaWNfYmF0aHJvb23gAQA!16s%2Fg%2F11rqv215w0?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

   

    

    <!-- Carte 4 -->
    <div class="service-card">

        <img src="gallery\Capture d'écran 2026-07-31 002319.png" alt="Esplanade Boujloud">

        <span class="rating" data-i18n="place2.p1">⭐ 4.4 </span>

        <div class="service-content">

            <h3 data-i18n="toilettes_publiques_title">wc</h3>

            <p data-i18n ="toilettes_publiques_desc" >  les toilettes publiques pour hommes et femmes 
               
            </p>

            <ul>
                <li data-i18n="toilettes_publiques_location">📍 150m de Bab Boujloud</li>
                <li data-i18n="toilettes_publiques_duree">🚶 20 min à pied</li>
                <li data-i18n="toilettes_publiques_prix">💰 5 MAD</li>
                <li data-i18n="toilettes_publiques_horaire">🕘 08:00 - 19:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/%EA%B3%B5%EC%A4%91%ED%99%94%EC%9E%A5%EC%8B%A4+(%EC%A3%BC%EC%B0%A8%EC%9E%A5)/@34.0637999,-5.0011774,2933m/data=!3m1!1e3!4m10!1m2!2m1!1stoilette+public!3m6!1s0xd9ff50058905275:0xc66ce1aa1d034256!8m2!3d34.0637999!4d-4.982123!15sCg90b2lsZXR0ZSBwdWJsaWOSAQ9wdWJsaWNfYmF0aHJvb23gAQA!16s%2Fg%2F11wxc7tk06?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

     <div class="service-card">

        <img src="gallery\Capture d'écran 2026-07-31 002319.png" alt="Esplanade Boujloud">

        <span class="rating" data-i18n="place2.p1">⭐ 4.4 </span>

        
        <div class="service-content">

            <h3 data-i18n="toilettes_pub_title">wc publique</h3>

            <p data-i18n ="toilettes_pub_desc" >  les toilettes public pour hommes et femmes 
               
            </p>

            <ul>
                <li data-i18n="toilettes_pub_location">📍 150m de Bab Boujloud</li>
                <li data-i18n="toilettes_pub_duree">🚶 20 min à pied</li>
                <li data-i18n="toilettes_pub_prix">💰 5 MAD</li>
                <li data-i18n="toilettes_pub_horaire">🕘 08:00 - 19:00</li>
            </ul>

            <a href="https://www.google.com/maps/place/toilette+publique,+F%C3%A8s+30050/@34.0422475,-5.0385072,5868m/data=!3m2!1e3!4b1!4m10!1m2!2m1!1stoilette+public!3m6!1s0xd9f8b37a34043b9:0xa9640dfffd515748!8m2!3d34.0422541!4d-4.9995384!15sCg90b2lsZXR0ZSBwdWJsaWOSAQt0b3duX3NxdWFyZeABAA!16s%2Fg%2F11bzv6xnjd?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>
    </div>

   
<!---------------parkings----------------------->
<div class="cards-container" id="parkings">

    <!-- Carte 1 -->
    <div class="service-card">

        <img src="img/9a938fe4-da1b-4084-9544-d7d5c6c88f1a.png" alt="Jardin Jnan Sbil">

        <span class="rating" data-i18n="parking.bab_boujloud.rating">⭐ 3.4</span>

        <div class="service-content">

            <h3 data-i18n="parking_bab_boujloud_title">Parking Bab Boujloud</h3>

            <p data-i18n="parking_bab_boujloud_desc">
                Le plus célèbre jardin historique de Fès,
                idéal pour se détendre dans un cadre paisible.
            </p>

            <ul>
              
                <li data-i18n="parking_bab_boujloud_duree" >🚶 8 min à pied</li>
                <li data-i18n="parking_bab_boujloud_prix">💰 5-20 MAD</li>
                 <li  data-i18n="parking_campinin_horaire">🕘 Ouvert 24h/24</li>
                
            </ul>

            <a href="https://www.google.com/maps/place/Parking+Bab+Boujloud/@34.0612915,-4.9867202,647m/data=!3m1!1e3!4m6!3m5!1s0xd9ff5005deaca77:0xe7c787e6b4fa7e02!8m2!3d34.061396!4d-4.985522!16s%2Fg%2F11xgg5_5x0?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 2 -->
   

    <!-- Carte 3 -->
    <div class="service-card">

        <img src="img/2e943e81-420d-4740-84e8-060eb5758960.png" alt="Jardin Batha">

        <span class="rating" data-i18n="rating">⭐ 4.8 </span>

        <div class="service-content">

            <h3 data-i18n="parking_jama3i_title">Jama3i Parking</h3>

            <p data-i18n="parking_jama3i_desc"> 
                Jardin historique situé à proximité
                du Musée Batha.
            </p>

            <ul>
             
                <li data-i18n="parking_jama3i_duree">🚶 6 min à pied</li>
                <li data-i18n="parking_jama3i_prix">💰 Gratuit</li>
                <li data-i18n="parking_jama3i_horaire">🕘 Ouvert 24h/24</li>
            </ul>

            <a href="https://www.google.com/maps/place/Jama3i+Parking/@34.0607609,-4.9857772,733m/data=!3m2!1e3!4b1!4m6!3m5!1s0xd9ff4aedf2dd7dd:0xb172ac16c9c9630c!8m2!3d34.0607609!4d-4.9832023!16s%2Fg%2F11f50sh137?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 4 -->
    <div class="service-card">

        <img src="img/4fda4684-0a75-481b-be4d-58aba459cb7a.png" alt="Esplanade Boujloud">

        <span class="rating"  data-i18n="rating" >⭐ 4.4 </span>

        <div class="service-content">

            <h3 data-i18n="parking_campinin_title">Campinin Parking</h3>

            <p data-i18n="parking_campinin_desc">
                Grande esplanade accueillant
                plusieurs événements culturels.
            </p>

            <ul>
                
                <li data-i18n="parking_campinin_duree">🚶 2 min à pied</li>
                <li data-i18n="parking_campinin_prix">💰 5-30 MAD</li>
                <li  data-i18n="parking_campinin_horaire">🕘 Ouvert 24h/24</li>
            </ul>

            <a href="https://www.google.com/maps/place/Campinin+Parking/@34.0488305,-5.0117842,5868m/data=!3m1!1e3!4m10!1m2!2m1!1sCampinin+Parking!3m6!1s0xd9ff4ae9aafb4c1:0x1d8c2bdafbfc1bba!8m2!3d34.0586505!4d-4.9837697!15sChBDYW1waW5pbiBQYXJraW5nWhIiEGNhbXBpbmluIHBhcmtpbmeSAQtwYXJraW5nX2xvdJoBI0NoWkRTVWhOTUc5blMwVkpRMEZuU1VOa2VqZDVNVUYzRUFF4AEA-gEECAAQRw!16s%2Fg%2F1td1r768?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>

        </div>

    </div>

    <!-- Carte 5 -->
    <div class="service-card">

        <img src="img/3cf390bd-5265-4ad1-8d58-eedf40a92674.png" alt="Jardin de la Médina">

        <span class="rating" data-i18n="rating">⭐ 4.7</span>

        <div class="service-content">

            <h3 data-i18n="parking_ain_azleten_title">Parking Ain Azleten</h3>

            <p data-i18n="parking_ain_azleten_desc">
                Un espace calme offrant
                une belle vue sur la médina historique.
            </p>

            <ul>
               
                <li data-i18n="parking_ain_azleten_duree">🚶 10 min à pied</li>
                <li data-i18n="parking_ain_azleten_prix">💰 10-100 MAD</li>
                <li data-i18n="parking_ain_azleten_horaire">🕘 ouvert 24/24</li>
            </ul>

            <a href="https://www.google.com/maps/search/Parking+Ain+Azleten+fes/@34.0653242,-4.9844591,733m/data=!3m2!1e3!4b1?entry=ttu&g_ep=EgoyMDI2MDcxNS4wIKXMDSoASAFQAw%3D%3D" target="_blank" data-i18n="services_gmaps_link">
                📍 Voir sur Google Maps
            </a>
 
        </div>

    </div>

</div>
</section>
</section>
<!------------------------- ------------------------------transports-------------------------------------------------------------- -->
<section class="trps-section" id="transports">
  
  <!-- Header -->
  <div class="trps-header">
    <span class="trps-sub-title" data-i18n="trps_sub_title">TRANSPORT</span>
    <h1 class="trps-title" data-i18n="trps_title">Transports vers Place Boujloud – Fès</h1>
    <div class="trps-divider"><span>◇</span></div>
    <p class="trps-desc" data-i18n="trps_desc">Choisissez le moyen de transport qui vous convient le mieux</p>
  </div>

  <!-- Tabs Navigation -->
  <div class="trps-tabs-header">
    <button class="trps-tab-btn trps-active" data-tab="bus">
      <i class="fa-solid fa-bus"></i>
      <span data-i18n="trps_tab_bus">Bus</span>
      <span class="trps-tab-badge trps-badge-blue" data-i18n="trps_tab_bus_count">5 lignes</span>
    </button>
    <button class="trps-tab-btn" data-tab="petit-taxi">
      <i class="fa-solid fa-taxi"></i>
      <span data-i18n="trps_tab_petit_taxi">Petit Taxi</span>
      <span class="trps-tab-badge trps-badge-green" data-i18n="trps_tab_petit_taxi_count">2 stations</span>
    </button>
    <button class="trps-tab-btn" data-tab="grand-taxi">
      <i class="fa-solid fa-car"></i>
      <span data-i18n="trps_tab_grand_taxi">Grand Taxi</span>
      <span class="trps-tab-badge trps-badge-orange" data-i18n="trps_tab_grand_taxi_count">3 stations</span>
    </button>
  </div>

  <!-- TAB CONTENT 1: BUS -->
  <div class="trps-tab-content trps-active" id="trps-tab-bus">
    <div class="trps-section-banner trps-banner-blue">
      <i class="fa-solid fa-bus"></i>
      <h3 data-i18n="trps_bus_banner_title">Lignes de Bus desservant Place Boujloud</h3>
    </div>

    <!-- Bus 47 -->
    <div class="trps-bus-card trps-border-blue">
      <div class="trps-bus-left">
        <div class="trps-bus-number trps-bg-blue" data-i18n="trps_bus_47_line">47</div>
        <div class="trps-bus-info">
          <h4 data-i18n="trps_bus_47_route">Gare ONCF ➔ Bab Boujloud</h4>
          <span class="trps-text-blue" data-i18n="trps_bus_47_line">Ligne 47</span>
        </div>
      </div>
      <div class="trps-bus-middle">
        <div class="trps-bus-timeline trps-timeline-blue">
          <div class="trps-step"><div class="trps-dot trps-dot-active"></div><span data-i18n="trps_bus_47_stop1">Gare ONCF</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_47_stop2">Avenue Hassan II</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_47_stop3">Atlas</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_47_stop4">Centre Ville</span></div>
          <div class="trps-step"><div class="trps-dot trps-dot-active-end"></div><span data-i18n="trps_bus_47_stop5">Bab Boujloud</span></div>
        </div>
        <div class="trps-bus-details">
          <span data-i18n="trps_bus_47_duration"><i class="fa-regular fa-clock"></i> <strong>18 min</strong> <small>Durée</small></span>
          <span data-i18n="trps_bus_47_price"><i class="fa-solid fa-money-bill-wave"></i> <strong>4 DH</strong> <small>Prix</small></span>
          <span data-i18n="trps_bus_47_capacity"><i class="fa-solid fa-users"></i> <strong>60 passagers</strong> <small>Capacité</small></span>
          <span data-i18n="trps_bus_47_stops_count"><i class="fa-solid fa-flag"></i> <strong>12 arrêts</strong> <small>Arrêts</small></span>
        </div>
      </div>
      
    </div>

    <!-- Bus 10 -->
    <div class="trps-bus-card trps-border-green">
      <div class="trps-bus-left">
        <div class="trps-bus-number trps-bg-green" data-i18n="trps_bus_10_line">10</div>
        <div class="trps-bus-info">
          <h4 data-i18n="trps_bus_10_route">Ben Deltoub ➔ Bab Boujloud</h4>
          <span class="trps-text-green" data-i18n="trps_bus_10_line">Ligne 10</span>
        </div>
      </div>
      <div class="trps-bus-middle">
        <div class="trps-bus-timeline trps-timeline-green">
          <div class="trps-step"><div class="trps-dot trps-dot-active"></div><span data-i18n="trps_bus_10_stop1">Ben Deltoub</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_10_stop2">Ain Chef</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_10_stop3">Quartier Atlas</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_10_stop4">Centre Ville</span></div>
          <div class="trps-step"><div class="trps-dot trps-dot-active-end"></div><span data-i18n="trps_bus_10_stop5">Bab Boujloud</span></div>
        </div>
        <div class="trps-bus-details">
          <span data-i18n="trps_bus_10_duration"><i class="fa-regular fa-clock"></i> <strong>20 min</strong> <small>Durée</small></span>
          <span data-i18n="trps_bus_10_price"><i class="fa-solid fa-money-bill-wave"></i> <strong>4 DH</strong> <small>Prix</small></span>
          <span data-i18n="trps_bus_10_capacity"><i class="fa-solid fa-users"></i> <strong>60 passagers</strong> <small>Capacité</small></span>
          <span data-i18n="trps_bus_10_stops_count"><i class="fa-solid fa-flag"></i> <strong>15 arrêts</strong> <small>Arrêts</small></span>
        </div>
      </div>
      
    </div>

    <!-- Bus 9 -->
    <div class="trps-bus-card trps-border-orange">
      <div class="trps-bus-left">
        <div class="trps-bus-number trps-bg-orange" data-i18n="trps_bus_9_line">9</div>
        <div class="trps-bus-info">
          <h4 data-i18n="trps_bus_9_route">Sidi Harazem ➔ Bab Boujloud</h4>
          <span class="trps-text-orange" data-i18n="trps_bus_9_line">Ligne 9</span>
        </div>
      </div>
      <div class="trps-bus-middle">
        <div class="trps-bus-timeline trps-timeline-orange">
          <div class="trps-step"><div class="trps-dot trps-dot-active"></div><span data-i18n="trps_bus_9_stop1">Sidi Harazem</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_9_stop2">Batha</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_9_stop3">Avenue des FAR</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_9_stop4">Centre Ville</span></div>
          <div class="trps-step"><div class="trps-dot trps-dot-active-end"></div><span data-i18n="trps_bus_9_stop5">Bab Boujloud</span></div>
        </div>
        <div class="trps-bus-details">
          <span data-i18n="trps_bus_9_duration"><i class="fa-regular fa-clock"></i> <strong>20 min</strong> <small>Durée</small></span>
          <span data-i18n="trps_bus_9_price"><i class="fa-solid fa-money-bill-wave"></i> <strong>4 DH</strong> <small>Prix</small></span>
          <span data-i18n="trps_bus_9_capacity"><i class="fa-solid fa-users"></i> <strong>60 passagers</strong> <small>Capacité</small></span>
          <span data-i18n="trps_bus_9_stops_count"><i class="fa-solid fa-flag"></i> <strong>14 arrêts</strong> <small>Arrêts</small></span>
        </div>
      </div>
      
    </div>

    <!-- Bus 11 -->
    <div class="trps-bus-card trps-border-purple">
      <div class="trps-bus-left">
        <div class="trps-bus-number trps-bg-purple" data-i18n="trps_bus_11_line">11</div>
        <div class="trps-bus-info">
          <h4 data-i18n="trps_bus_11_route">Aéroport ➔ Bab Mahrouk</h4>
          <span class="trps-text-purple" data-i18n="trps_bus_11_line">Ligne 11</span>
        </div>
      </div>
      <div class="trps-bus-middle">
        <div class="trps-bus-timeline trps-timeline-purple">
          <div class="trps-step"><div class="trps-dot trps-dot-active"></div><span data-i18n="trps_bus_11_stop1">Aéroport Fès</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_11_stop2">Route d'Imouzzer</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_11_stop3">Avenue Hassan II</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_11_stop4">Centre Ville</span></div>
          <div class="trps-step"><div class="trps-dot trps-dot-active-end"></div><span data-i18n="trps_bus_11_stop5">Bab Mahrouk</span></div>
        </div>
        <div class="trps-bus-details">
          <span data-i18n="trps_bus_11_duration"><i class="fa-regular fa-clock"></i> <strong>30 min</strong> <small>Durée</small></span>
          <span data-i18n="trps_bus_11_price"><i class="fa-solid fa-money-bill-wave"></i> <strong>5 DH</strong> <small>Prix</small></span>
          <span data-i18n="trps_bus_11_capacity"><i class="fa-solid fa-users"></i> <strong>60 passagers</strong> <small>Capacité</small></span>
          <span data-i18n="trps_bus_11_stops_count"><i class="fa-solid fa-flag"></i> <strong>16 arrêts</strong> <small>Arrêts</small></span>
        </div>
      </div>
      
    </div>

    <!-- Bus 13 -->
    <div class="trps-bus-card trps-border-red">
      <div class="trps-bus-left">
        <div class="trps-bus-number trps-bg-red" data-i18n="trps_bus_13_line">13</div>
        <div class="trps-bus-info">
          <h4 data-i18n="trps_bus_13_route">Ain Chkef ➔ Bab Boujloud</h4>
          <span class="trps-text-red" data-i18n="trps_bus_13_line">Ligne 13</span>
        </div>
      </div>
      <div class="trps-bus-middle">
        <div class="trps-bus-timeline trps-timeline-red">
          <div class="trps-step"><div class="trps-dot trps-dot-active"></div><span data-i18n="trps_bus_13_stop1">Ain Chkef</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_13_stop2">Quartier Atlas</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_13_stop3">Batha</span></div>
          <div class="trps-step"><div class="trps-dot"></div><span data-i18n="trps_bus_13_stop4">Centre Ville</span></div>
          <div class="trps-step"><div class="trps-dot trps-dot-active-end"></div><span data-i18n="trps_bus_13_stop5">Bab Boujloud</span></div>
        </div>
        <div class="trps-bus-details">
          <span data-i18n="trps_bus_13_duration"><i class="fa-regular fa-clock"></i> <strong>28 min</strong> <small>Durée</small></span>
          <span data-i18n="trps_bus_13_price"><i class="fa-solid fa-money-bill-wave"></i> <strong>4 DH</strong> <small>Prix</small></span>
          <span data-i18n="trps_bus_13_capacity"><i class="fa-solid fa-users"></i> <strong>60 passagers</strong> <small>Capacité</small></span>
          <span data-i18n="trps_bus_13_stops_count"><i class="fa-solid fa-flag"></i> <strong>13 arrêts</strong> <small>Arrêts</small></span>
        </div>
      </div>
    
    </div>

    <div class="trps-info-footer trps-footer-blue">
      <i class="fa-solid fa-circle-info" data-i18n="trps_bus_footer_info"></i> Les horaires peuvent varier selon le trafic et les jours fériés.
    </div>
  </div>

  <!-- TAB CONTENT 2: PETIT TAXI -->
  <div class="trps-tab-content" id="trps-tab-petit-taxi">
    <div class="trps-info-alert trps-alert-green">
      <div class="trps-alert-title"><i class="fa-solid fa-circle-info" data-i18n="trps_pt_alert_title"></i> Petit Taxi (Taxi Rouge)</div>
      <div class="trps-alert-desc" data-i18n="trps_pt_alert_desc">Les petits taxis (taxi rouge) circulent librement et vous déposent où vous le souhaitez dans la ville.</div>
    </div>

    <div class="trps-cards-grid">
      <!-- Station 1 -->
      

      <!-- Station 2 -->
      <div class="trps-taxi-card">
        <div class="trps-card-img">
          <img src="gallery\Capture d'écran 2026-07-30 234758.png" alt="Station Rcif">
          <span class="trps-badge-station trps-green-bg" data-i18n="trps_pt_station2_badge"><i class="fa-solid fa-user-group"></i> Station 2</span>
        </div>
        <div class="trps-card-body">
          <h4 class="trps-card-title" data-i18n="trps_pt_station2_title"><i class="fa-solid fa-location-dot trps-green-text"></i> Station de petit taxi</h4>
         
          <ul class="trps-taxi-specs">
            <li data-i18n="trps_pt_station2_availability"><span ><i class="fa-regular fa-clock"></i> Disponibilité</span><strong data-i18n="trps_pt_station2_availability_val">24h/24 – 7j/7</strong></li>
            <li data-i18n="trps_pt_station2_service"><span><i class="fa-solid fa-user-check"></i> Service</span><strong  data-i18n="trps_pt_station2_service_val">Départ immédiat</strong></li>
            <li data-i18n="trps_pt_station2_type"><span data-i18n="trps_pt_station2_type"><i class="fa-solid fa-taxi"></i> Type de taxi</span><span class="trps-tag-red" data-i18n="trps_pt_station2_type_val">Taxi Rouge</span></li>
          </ul>
          <a href="https://www.google.com/maps/place/Station+de+petit+taxi/@34.0443864,-4.996659,3a,75y,90t/data=!3m8!1e2!3m6!1sCIABIhDg05etSKj0soj6KijzJcK4!2e10!3e12!6shttps:%2F%2Flh3.googleusercontent.com%2Fgps-cs-s%2FAHRPTWlGlzaF0-ETUHpQTd58l7Vc7f3KHWxAWe5bdcvspGdLLlTQI9w4OycVIzLJZJcS5_uP10MmLN7JoRPdixFppAhYJtmV4-IMc_Xu1raz9Wf5Q42Dx8GKU0W2KkX-oNHR1rDncRzK7AVlVgA%3Dw86-h114-k-no!7i3024!8i4032!4m11!1m2!2m1!1spetite++taxi+!3m7!1s0xd9f8b49c5b065df:0x401f04a266a2d542!8m2!3d34.0444144!4d-4.9965852!10e5!15sCgxwZXRpdGUgIHRheGmSAQp0YXhpX3N0YW5k4AEA!16s%2Fg%2F1th88gy1?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" class="trps-btn-map trps-btn-outline-blue"><i class="fa-solid fa-map-marked-alt"></i> Voir sur la carte</a>
        </div>
      </div>

      <!-- Station 3 -->
      <div class="trps-taxi-card">
        <div class="trps-card-img">
          <img src="gallery\Capture d'écran 2026-07-30 235243.png" alt="Station Batha">
          <span class="trps-badge-station trps-green-bg" data-i18n="trps_pt_station3_badge"><i class="fa-solid fa-user-group"></i> Station 3</span>
        </div>
        <div class="trps-card-body">
          <h4 class="trps-card-title" data-i18n="trps_pt_station3_title"><i class="fa-solid fa-location-dot trps-green-text"></i> Station de Petit Taxis</h4>
   
          <ul class="trps-taxi-specs">
            <li ><span  data-i18n="trps_pt_station3_availability"><i class="fa-regular fa-clock"></i> Disponibilité</span><strong data-i18n="trps_pt_station3_availability_val">24h/24 – 7j/7</strong></li>
            <li ><span data-i18n="trps_pt_station3_service"><i class="fa-solid fa-user-check"></i> Service</span><strong  data-i18n="trps_pt_station3_service_val">Départ immédiat</strong></li>
            <li ><span data-i18n="trps_pt_station3_type"><i class="fa-solid fa-taxi"></i> Type de taxi</span><span class="trps-tag-red" data-i18n="trps_pt_station3_type_val">Taxi Rouge</span></li>
          </ul>
          <a href="https://www.google.com/maps/place/Station+de+Petit+Taxis/@34.0593904,-4.9840276,367m/data=!3m1!1e3!4m10!1m2!2m1!1spetite++taxi+!3m6!1s0xd9ff55cfcc9a4b3:0x8671d2859c4e1454!8m2!3d34.0593904!4d-4.9819152!15sCgxwZXRpdGUgIHRheGmSAQp0YXhpX3N0YW5k4AEA!16s%2Fg%2F11v9xk8nhw?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" class="trps-btn-map trps-btn-outline-blue"><i class="fa-solid fa-map-marked-alt"></i> Voir sur la carte</a>
        </div>
      </div>
    </div>

    <div class="trps-info-footer trps-footer-green">
      <span data-i18n="trps_pt_footer_info"><i class="fa-regular fa-lightbulb"></i> <strong>À savoir :</strong> Les petits taxis (taxi rouge) n'ont pas d'itinéraire fixe. Ils vous déposent directement à votre destination.</span>
      <i class="fa-solid fa-taxi trps-green-text"></i>
    </div>
  </div>

  <!-- TAB CONTENT 3: GRAND TAXI -->
  <div class="trps-tab-content" id="trps-tab-grand-taxi">
    <div class="trps-info-alert trps-alert-orange">
      <div class="trps-alert-title" data-i18n="trps_gt_alert_title"><i class="fa-solid fa-circle-info"></i> Grand Taxi</div>
      <div class="trps-alert-desc" data-i18n="trps_gt_alert_desc">Les grands taxis assurent des trajets interurbains depuis des stations fixes vers différentes destinations.</div>
    </div>

    <div class="trps-cards-grid">
      <!-- Grand Taxi 1 -->
      <div class="trps-taxi-card">
        <div class="trps-card-img">
          <img src="gallery\Capture d'écran 2026-07-30 233316.png" alt="Gare Routière">
          <span class="trps-badge-station trps-orange-bg" data-i18n="trps_gt_station1_badge">Station 1</span>
        </div>
        <div class="trps-card-body">
          <h4 class="trps-card-title" data-i18n="trps_gt_station1_title">Gare Routière</h4>
          <p class="trps-card-subtitle" data-i18n="trps_gt_station1_subtitle">Avenue des FAR</p>
          <p class="trps-distance-tag trps-orange-text" data-i18n="trps_gt_station1_distance"><i class="fa-solid fa-location-arrow"></i> À ~15 min de Place Boujloud</p>
          
          <div class="trps-destinations-box">
            <h5><i class="fa-solid fa-route trps-orange-text" data-i18n="trps_gt_destinations_title"></i> Destinations desservies</h5>
            <div class="trps-destinations-columns">
              <ul>
           
            </div>
          </div>
          <a href="https://www.google.com/maps/place/Gare+routi%C3%A8re+boujloud+-+F%C3%A8s/@34.063844,-4.9879795,927m/data=!3m1!1e3!4m6!3m5!1s0xd9ff5b72dd36e41:0x3497667a90255ca4!8m2!3d34.0641224!4d-4.9863187!16s%2Fg%2F11mvp1f9tv?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" class="trps-btn-map trps-btn-outline-orange"><i class="fa-solid fa-map-marked-alt"></i> Voir sur la carte</a>
        </div>
      </div>

      <!-- Grand Taxi 2 -->
      <div class="trps-taxi-card">
        <div class="trps-card-img">
          <img src="gallery\Capture d'écran 2026-07-30 235634.png" alt="Station Atlas">
          <span class="trps-badge-station trps-orange-bg" data-i18n="trps_gt_station2_badge">Station 2</span>
        </div>
        <div class="trps-card-body">
          <h4 class="trps-card-title" data-i18n="trps_gt_station2_title"> aeroport</h4>
          <p class="trps-card-subtitle" data-i18n="trps_gt_station2_subtitle">aeroport,voyage, excursions</p>
          <p class="trps-distance-tag trps-orange-text" data-i18n="trps_gt_station2_distance"><i class="fa-solid fa-location-arrow"></i> À ~20 min de Place Boujloud</p>
          
          <div class="trps-destinations-box">
            <h5><i class="fa-solid fa-route trps-orange-text" data-i18n="trps_gt_destinations_title"></i> Destinations desservies</h5>
            <div class="trps-destinations-columns">
            
            </div>
          </div>
          <a href="https://www.google.com/maps/place/Grand+Taxi+(+aeroport,voyage,+excursions)/@33.9800375,-5.1841663,23489m/data=!3m1!1e3!4m10!1m2!2m1!1sgrand+taxi+!3m6!1s0xd9f8b6ef35c3bc3:0xec2f927874fb37cb!8m2!3d33.9946922!4d-5.0568924!15sCgpncmFuZCB0YXhpkgEWdHJhbnNwb3J0YXRpb25fc2VydmljZeABAA!16s%2Fg%2F11ng55l5hw?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" class="trps-btn-map trps-btn-outline-orange"><i class="fa-solid fa-map-marked-alt"></i> Voir sur la carte</a>
        </div>
      </div>

      <!-- Grand Taxi 3 -->
      <div class="trps-taxi-card">
        <div class="trps-card-img">
          <img src="gallery\Capture d'écran 2026-07-31 000139.png" alt="Station Sidi Harazem">
          <span class="trps-badge-station trps-orange-bg" data-i18n="trps_gt_station3_badge">Station 3</span>
        </div>
        <div class="trps-card-body">
          <h4 class="trps-card-title" data-i18n="trps_gt_station3_title">Station Bensouda</h4>
          <p class="trps-card-subtitle" data-i18n="trps_gt_station3_subtitle">Taxi la gare, oued fes, Boujloud, sidi boujida, bab ftouh</p>
          <p class="trps-distance-tag trps-orange-text" data-i18n="trps_gt_station3_distance"><i class="fa-solid fa-location-arrow"></i> À ~25 min de Place Boujloud</p>
          
          <div class="trps-destinations-box">
            <h5><i class="fa-solid fa-route trps-orange-text" data-i18n="trps_gt_destinations_title"></i> Destinations desservies</h5>
            <div class="trps-destinations-columns">
            
            </div>
          </div>
          <a href="https://www.google.com/maps/place/Taxi+la+gare,+oued+fes,+Boujloud,+sidi+boujida,+bab+ftouh/@34.0158311,-5.0892606,5870m/data=!3m1!1e3!4m10!1m2!2m1!1sgrand+taxi+vers+boujloud+!3m6!1s0xd9f8bb555ff3715:0xaf4b94d3eccde79!8m2!3d34.0158311!4d-5.0511518!15sChhncmFuZCB0YXhpIHZlcnMgYm91amxvdWSSARZ0cmFuc3BvcnRhdGlvbl9zZXJ2aWNl4AEA!16s%2Fg%2F11kj244cjh?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D" class="trps-btn-map trps-btn-outline-orange"><i class="fa-solid fa-map-marked-alt"></i> Voir sur la carte</a>
        </div>
      </div>
    </div>

    <div class="trps-info-footer trps-footer-orange">
      <span data-i18n="trps_gt_footer_info"><i class="fa-solid fa-car"></i> <strong>À savoir :</strong> Les grands taxis partent uniquement lorsque le véhicule est plein. Les horaires peuvent varier selon la destination.</span>
      <i class="fa-solid fa-taxi trps-orange-text"></i>
    </div>
  </div>

</section>
<!-------------------------------------------------------------------gallery------------------------------>

    <section class="gallery-section" id="gallerySection">

  <!-- الهيدر ديال المعرض -->
  <div class="gallery-header">
    <span class="gallery-subtitle" data-i18n="gal_sub_title">GALERIE</span>
    <h2 data-i18n="gal_title">Galerie Photos & Vidéos</h2>
    <p data-i18n="gal_desc">Découvrez les plus beaux moments et les paysages magnifiques à travers notre collection.</p>
  </div>

  <!-- السلايدر الرئيسي -->
  <div class="gallery-slider">
    <div class="gallery-track">

      <!-- ==============================================
           8pics + 5 videos
      =============================================== -->
      
      <!-- 8 pics -->
      <div class="gallery-card">
        <img src="gallery\11f3e435-aac3-4f3a-bb59-87613be30d9e.png" alt="Gallery Image 1">
      </div>
      <div class="gallery-card">
        <img src="gallery\499402663_18314816815227793_8486536431341251973_n.jpg" alt="Gallery Image 2">
      </div>
      <div class="gallery-card">
        <img src="gallery\b231feff-dce7-45fb-b6ca-b0c9f7ed9194.png" alt="Gallery Image 3">
      </div>
      <div class="gallery-card">
        <img src="gallery\d2460202-3134-4cfc-8bbe-518e10eb2460.png" alt="Gallery Image 4">
      </div>
      <div class="gallery-card">
        <img src="gallery\488157753_18470625712070902_1347077749381129021_n.jpg" alt="Gallery Image 5">
      </div>
      <div class="gallery-card">
        <img src="gallery\WhatsApp Image 2026-07-28 at 11.36.jpeg" alt="Gallery Image 6">
      </div>
      <div class="gallery-card">
        <img src="gallery\WhatsApp Image 2026-07-28 at 11.36.49 AM.jpeg" alt="Gallery Image 7">
      </div>
      <div class="gallery-card">
        <img src="gallery\WhatsApp Image 2026-07-28 at 11.36.48 .jpeg" alt="Gallery Image 8">
      </div>

      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download.mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (1).mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (2).mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (3).mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (5).mp4" type="video/mp4">
        </video>
      </div>


      <!-- ==============================================
      =============================================== -->

      <div class="gallery-card">
        <img src="gallery\11f3e435-aac3-4f3a-bb59-87613be30d9e.png" alt="Gallery Image 1">
      </div>
      <div class="gallery-card">
        <img src="gallery\499402663_18314816815227793_8486536431341251973_n.jpg" alt="Gallery Image 2">
      </div>
      <div class="gallery-card">
        <img src="gallery\b231feff-dce7-45fb-b6ca-b0c9f7ed9194.png" alt="Gallery Image 3">
      </div>
      <div class="gallery-card">
        <img src="gallery\d2460202-3134-4cfc-8bbe-518e10eb2460.png" alt="Gallery Image 4">
      </div>
      <div class="gallery-card">
        <img src="gallery\488157753_18470625712070902_1347077749381129021_n.jpg.jpg" alt="Gallery Image 5">
      </div>
      <div class="gallery-card">
        <img src="gallery\WhatsApp Image 2026-07-28 at 11.36.jpeg" alt="Gallery Image 6">
      </div>
      <div class="gallery-card">
        <img src="gallery\WhatsApp Image 2026-07-28 at 11.36.49 AM.jpeg" alt="Gallery Image 7">
      </div>
      <div class="gallery-card">
        <img src="gallery\WhatsApp Image 2026-07-28 at 11.36.48 .jpeg" alt="Gallery Image 8">
      </div>

      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download.mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (1).mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (2).mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (3).mp4" type="video/mp4">
        </video>
      </div>
      <div class="gallery-card">
        <video autoplay loop muted playsinline>
          <source src="videos\download (5).mp4" type="video/mp4">
        </video>
      </div>

    </div>
  </div>

</section>

<!--==========================
        les evenements
===========================-->
<!--==========================
        les evenements
===========================-->
<section class="events-section" id="eventsSection">
  <div class="events-container">
    <div class="events-header">
        <span class="sub-title" data-i18n="events_sub">✦ Les evenements</span>
      <h2 data-i18n="events_title"> Événements à Place Boujloud</h2>
      <p data-i18n="events_desc">Découvrez les manifestations culturelles, festivals et concerts organisés au cœur de Fès.</p>
    </div>

    <!-- Filter Categories -->
    <div class="events-categories">
      <?php
      $sqlTotal = "SELECT COUNT(*) as total_all FROM evenements";
      $resTotal = mysqli_query($conn, $sqlTotal);
      $rowTotal = mysqli_fetch_assoc($resTotal);
      $totalAll = $rowTotal['total_all'];
      ?>

      <button class="cat-btn active" data-category="all" data-i18n="events_cat_all">
          Tous (<?= $totalAll ?>)
      </button>

      <?php
      $sqlCat = "SELECT c.*, COUNT(e.id) AS total 
                 FROM categories_evenements c 
                 LEFT JOIN evenements e ON e.categorie_id = c.id 
                 GROUP BY c.id";
      $resCat = mysqli_query($conn, $sqlCat);

      while ($cat = mysqli_fetch_assoc($resCat)): 
          $i18nCatData = json_encode([
              'fr' => ['nom' => $cat['nom']],
              'en' => ['nom' => $cat['nom_en'] ?? $cat['nom']],
              'ar' => ['nom' => $cat['nom_ar'] ?? $cat['nom']]
          ], JSON_UNESCAPED_UNICODE);
      ?>
          <button class="cat-btn" 
                  data-category="cat-<?= $cat['id'] ?>"
                  data-i18n-dynamic='<?= htmlspecialchars($i18nCatData, ENT_QUOTES, 'UTF-8') ?>'>
              <span data-i18n-field="nom"><?= htmlspecialchars($cat['nom']) ?></span> (<?= $cat['total'] ?>)
          </button>
      <?php endwhile; ?>
    </div>

    <!-- Grid Wrapper (3adi ma-ki-t7rrkch) -->
    <div class="events-wrapper">
      <div class="events-grid" id="eventsGrid">
        <?php
        $sqlEvents = "SELECT e.*, c.nom AS cat_nom 
                      FROM evenements e 
                      LEFT JOIN categories_evenements c ON e.categorie_id = c.id";
        $resEvents = mysqli_query($conn, $sqlEvents);
        
        $eventsArray = [];
        while ($row = mysqli_fetch_assoc($resEvents)) {
            $eventsArray[] = $row;
        }

        if (!function_exists('renderEventCard')) {
            function renderEventCard($event) {
                $i18nData = json_encode([
                    'fr' => [
                        'titre' => $event['titre_fr'] ?? $event['titre'],
                        'desc'  => $event['description_fr'] ?? $event['description']
                    ],
                    'en' => [
                        'titre' => $event['titre_en'] ?? $event['titre'],
                        'desc'  => $event['description_en'] ?? $event['description']
                    ],
                    'ar' => [
                        'titre' => $event['titre_ar'] ?? $event['titre'],
                        'desc'  => $event['description_ar'] ?? $event['description']
                    ]
                ], JSON_UNESCAPED_UNICODE);
                ?>
                <article 
                  class="event-card" 
                  data-id="<?= $event['id'] ?>" 
                  data-category="cat-<?= $event['categorie_id'] ?>"
                  data-i18n-dynamic='<?= htmlspecialchars($i18nData, ENT_QUOTES, 'UTF-8') ?>'>

                  <div class="card-image">
                    <img src="<?= htmlspecialchars($event['image']) ?>" alt="<?= htmlspecialchars($event['titre']) ?>">
                    <span class="badge"><?= htmlspecialchars($event['cat_nom']) ?></span>
                  </div>

                  <div class="card-content">
                    <h3 data-i18n-field="titre">
                      <?= htmlspecialchars($event['titre_fr'] ?? $event['titre']) ?>
                    </h3>
                    <p class="event-desc" data-i18n-field="desc">
                      <?= htmlspecialchars($event['description_fr'] ?? $event['description']) ?>
                    </p>
                  </div>

                </article>
                <?php
            }
        }

        foreach ($eventsArray as $event) {
            renderEventCard($event);
        }
        ?>
      </div>
    </div>

  </div>
</section>
<!-- ========---------------------------------les artiste ------------------------------========== -->
<!--==========================
    SECTION ARTISTES & INTERVENANTS
===========================-->
<section class="artistes-section" id="artistes">
  <div class="artistes-container">

    <div class="artistes-header">
      <span class="sub-title" data-i18n="artists_sub">✦ NOS ARTISTES</span>
      <h2 data-i18n="artists_title">Découvrez les Artistes & Intervenants</h2>
      <p data-i18n="artists_desc">Explorez les talents qui animent la Place Boujloud par catégorie.</p>
    </div>

    <!-- Filter Categories -->
  <div class="artist-filters">
  <?php
  $sqlTotalArt = "SELECT COUNT(*) as total_art FROM artistes";
  $resTotalArt = mysqli_query($conn, $sqlTotalArt);
  $rowTotalArt = mysqli_fetch_assoc($resTotalArt);
  $totalArt    = $rowTotalArt['total_art'] ?? 0;
  ?>

  <button class="filter-btn active" data-category="all" data-i18n="events_cat_all">
    Tous (<?= $totalArt ?>)
  </button>

  <?php
  
  $sqlCatArt = "SELECT c.*, COUNT(a.id) AS total 
                FROM categories_artistes c 
                LEFT JOIN artistes a ON a.categorie_id = c.id 
                GROUP BY c.id";
  $resCatArt = mysqli_query($conn, $sqlCatArt);

  if ($resCatArt) :
    while ($cat = mysqli_fetch_assoc($resCatArt)) : 
     
      $i18nCatArtData = json_encode([
          'fr' => ['nom' => $cat['nom']],
          'en' => ['nom' => $cat['nom_en'] ?? $cat['nom']],
          'ar' => ['nom' => $cat['nom_ar'] ?? $cat['nom']]
      ], JSON_UNESCAPED_UNICODE);
  ?>
      <button class="filter-btn" 
              data-category="cat-<?= $cat['id'] ?>"
              data-i18n-dynamic='<?= htmlspecialchars($i18nCatArtData, ENT_QUOTES, 'UTF-8') ?>'>
        <span data-i18n-field="nom"><?= htmlspecialchars($cat['nom']) ?></span> (<?= $cat['total'] ?>)
      </button>
    <?php endwhile;
  endif;
  ?>
</div>  

<!-- Grid des Cartes -->
<div class="artistes-grid">
  <?php
  $sqlArtistes = "SELECT a.*, c.nom AS cat_nom 
                  FROM artistes a 
                  LEFT JOIN categories_artistes c ON a.categorie_id = c.id";
  $resArtistes = mysqli_query($conn, $sqlArtistes);

  if ($resArtistes && mysqli_num_rows($resArtistes) > 0) :
    while ($art = mysqli_fetch_assoc($resArtistes)) : 
      
      $i18nArtData = json_encode([
          'fr' => [
              'nom'  => $art['nom_fr'] ?? $art['nom'],
              'desc' => $art['description_fr'] ?? $art['description']
          ],
          'en' => [
              'nom'  => $art['nom_en'] ?? $art['nom'],
              'desc' => $art['description_en'] ?? $art['description']
          ],
          'ar' => [
              'nom'  => $art['nom_ar'] ?? $art['nom'],
              'desc' => $art['description_ar'] ?? $art['description']
          ]
      ], JSON_UNESCAPED_UNICODE);
  ?>

      <div class="artist-card" 
           data-category="cat-<?= $art['categorie_id'] ?>"
           data-i18n-dynamic='<?= htmlspecialchars($i18nArtData, ENT_QUOTES, 'UTF-8') ?>'>
        
        <div class="artist-card-inner">

          <div class="artist-card-front">
            <div class="artist-img-box">
              <img src="<?= htmlspecialchars($art['image'] ?? 'images/default-artist.jpg') ?>" alt="<?= htmlspecialchars($art['nom']) ?>">
              <span class="artist-cat-badge"><?= htmlspecialchars($art['cat_nom'] ?? 'Artiste') ?></span>
            </div>
            <div class="artist-front-info">
              <h3 data-i18n-field="nom">
                <?= htmlspecialchars($art['nom_fr'] ?? $art['nom']) ?>
              </h3>
              <p class="artist-date">📅 <?= htmlspecialchars($art['date_event'] ?? '') ?></p>
            </div>
          </div>

          <!-- 🔵 FACE ARRIÈRE (الظهر) -->
          <div class="artist-card-back">
            <span class="back-cat"><?= htmlspecialchars($art['cat_nom'] ?? 'Artiste') ?></span>
            
            <!-- اسم الفنان المترجم فـ الظهر -->
            <h3 data-i18n-field="nom">
              <?= htmlspecialchars($art['nom_fr'] ?? $art['nom']) ?>
            </h3>
            
            <!-- وصف الفنان المترجم -->
            <p class="artist-desc" data-i18n-field="desc">
              <?= htmlspecialchars($art['description_fr'] ?? $art['description']) ?>
            </p>
            
            <hr>
            <ul class="artist-details">
              <li data-i18n="artists_location_label">📍 <strong>Lieu :</strong> <?= htmlspecialchars($art['lieu'] ?? 'Place Boujloud') ?></li>
              <li data-i18n="artists_duration_label">⏰ <strong>Durée :</strong> <?= htmlspecialchars($art['duree'] ?? '1h30') ?></li>
              <li data-i18n="artists_access_label">🎟️ <strong>Accès :</strong> <?= htmlspecialchars($art['acces'] ?? 'Gratuit') ?></li>
            </ul>
          </div>

        </div>
      </div>

    <?php endwhile;
  endif; ?>
</div>
</section>
<!-------------------------------calendrier------------------------------ --->

<section class="calendar-section" id="calendrier">
     <div class="artistess-container">

    <div class="artistess-header">
      <span class="sub-titlee" data-i18n="artistss_sub">✦ NOS celendrier</span>
      <h2 data-i18n="cal_title">Découvrez le calenderier </h2>
      <p data-i18n="cal_search_title">Explorez les talents qui animent la Place Boujloud par catégorie.</p>
    </div>

    <div class="calendar-container">

        <!-- ===== Calendrier ===== -->
        <div class="calendar-box">

            <div class="calendar-header">

                <button class="month-btn" id="prevMonth">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <h2 id="currentMonth"></h2>

                <button class="month-btn" id="nextMonth">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>

            </div>

            <div class="week-days">

                <div data-i18n="days_mon">Lun</div>
                <div data-i18n="days_tue">Mar</div>
                <div data-i18n="days_wed">Mer</div>
                <div data-i18n="days_thu">Jeu</div>
                <div data-i18n="days_fri">Ven</div>
                <div data-i18n="days_sat">Sam</div>
                <div data-i18n="days_sun">Dim</div>

            </div>

            <div class="calendar-grid" id="calendarGrid">


            </div>

        </div>

        <!-- ===== Événements ===== -->

                 <div class="calendar-events">

    <h3 data-i18n="cal_search_placeholder_label">Recherche d'événements</h3>

    <input data-i18n= "cal_search_placeholder"
        type="text"
        id="searchEvent"
        placeholder="Rechercher un événement..."
        
    >

    <div id="eventsList"></div>

</div>

           

        </div>

    </div>

</section>

<!-- Popup -->


<section class="event-details" id="eventDetails" style="display:none;">

    <div class="details-container">

        <img id="detailsImage" src="" alt="">

        <div class="details-content">

            <h2 id="detailsTitle"></h2>

            <p id="detailsDate"></p>

            <p id="detailsTime"></p>

            <p id="detailsPlace"></p>

            <p id="detailsDescription"></p>

        </div>

    </div>
    </div>

</section>
<!-- ---------------------------------------------fooooooooooooooooooter ------------------------------------------------>
  <footer class="site-footer">
    <!-- Top Decorative Emblem -->
    <div class="top-ornament">
      <span>✦</span>
    </div>

    <div class="footer-container">
      <!-- Column 1: Logo, About, Contact Info, Socials -->
      <div class="footer-col col-brand">
        <div class="brand-header">
          <img src="img\0e915722-19c5-449a-a5ac-88487e8bc6db.png" alt="Brand Icon" class="brand-icon">
          <div class="brand-title">
            <h2 data-i18n="footer_brand_title">LA PLACE BOUJLOUD</h2>
            <h3 data-i18n="footer_brand_sub">FÈS</h3>
          </div>
        </div>
        
        <p class="brand-desc" data-i18n="footer_brand_desc">
          Bienvenue à la Place Boujloud, cœur historique et culturel de Fès. Découvrez notre patrimoine, nos événements et la richesse de notre ville.
        </p>

    </div>
  

      <!-- Column 2: Navigation -->
      <div class="footer-col">
        <h4 class="col-title" data-i18n="footer_col_nav">NAVIGATION</h4>
        <div class="title-divider"   foot.services><span>✦</span></div>
        <!-- F le Footer: Beddel les href -->
        <ul class="footer-links">
          <li><a href="#accueil" data-i18n="footer_link_historic_home"><i class="fa-solid fa-chevron-right" ></i> Accueil</a></li>
          <li><a href="#histoire"  data-i18n="footer_link_historic"><i class="fa-solid fa-chevron-right"></i> Hestorique</a></li>
          <li><a href="#portes" data-i18n="footer_link_gates"><i class="fa-solid fa-chevron-right" ></i> Les Portes</a></li>
          <li><a href="#services" data-i18n="footer_col_services"><i class="fa-solid fa-chevron-right" ></i> Servises</a></li>
          <li><a href="#transports-boujloud" data-i18n="footer_link_transport"><i class="fa-solid fa-chevron-right" ></i> Transport</a></li>
            <li><a href="#gallerySection" data-i18n="footer_link_gallery"><i class="fa-solid fa-chevron-right" ></i> Galerie</a></li>
          <li><a href="#eventsSection" data-i18n="footer_link_events"><i class="fa-solid fa-chevron-right" ></i> Événements</a></li>
          <li><a href="#artistes" data-i18n="footer_link_artists"><i class="fa-solid fa-chevron-right" ></i> Artiste</a></li>
          <li><a href="#calendrier" data-i18n="footer_link_calendar"><i class="fa-solid fa-chevron-right" ></i> Calendrier</a></li>
        </ul>
      </div>

      <!-- Column 3: Services -->
     <div class="footer-col">
    <h4 class="col-title" data-i18n="footer_col_services">SERVICES</h4>
    <div class="title-divider"><span>✦</span></div>
    
    <ul class="service-links">
      <li>
        <i class="fas fa-calendar-alt"></i> <!-- Zid class d-l-icon dyal FontAwesome aw CSS dyalek -->
        <span data-i18n="footer_serv_calendar">Calendrier des événements</span>
      </li>
      <li>
        <i class="fas fa-map-marked-alt"></i> 
        <span data-i18n="footer_serv_map">Les transports</span>
      </li>
      <li>
        <i class="fas fa-parking"></i> 
        <span data-i18n="footer_serv_parking">Parking</span>
      </li>
      <li>
        <i class="fas fa-hotel"></i> 
        <span data-i18n="footer_serv_hotels">Hôtels</span>
      </li>
      <li>
        <i class="fas fa-utensils"></i> 
        <span data-i18n="footer_serv_restaurants">Restaurants</span>
      </li>
     
    </ul>
</div>

      <!-- Column 4: Liens Utiles -->
   

      <!-- Column 5: Newsletter -->
      <div class="footer-col">
        <h4 class="col-title" data-i18n="footer_col_newsletter">CONTACTER NOUS</h4>
        <div class="title-divider"><span>✦</span></div>
          <ul class="contact-info">
      <li data-i18n="footer_address"><i class="fa-solid fa-location-dot" ></i> <span>Place Boujloud, Fès 30000, Maroc</span></li>
      <li><i class="fa-solid fa-phone" data-i18n="footer_phone"></i> <span>+212 5 35 65 65 65</span></li>
      <li><i class="fa-solid fa-envelope" data-i18n="footer_email"></i> <span>contact@boujloud-fes.ma</span></li>
    </ul>

    <div class="social-links">
      <a href="https://www.facebook.com/communedefes/?locale=fr_FR"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="https://www.instagram.com/communedefes"><i class="fa-brands fa-instagram"></i></a>
      <a href="https://www.youtube.com/@communedefes"><i class="fa-brands fa-youtube"></i></a>
      <a href="https://www.google.com/maps/place/si%C3%A8ge+de+la+commune+de+Fes+%D9%85%D9%82%D8%B1+%D8%AC%D9%85%D8%A7%D8%B9%D8%A9+%D9%81%D8%A7%D8%B3%E2%80%AD/@34.0252519,-5.0478124,6994m/data=!3m1!1e3!4m6!3m5!1s0xd9f8b272d544f17:0xb768956b4b339d09!8m2!3d34.034446!4d-5.016249!16s%2Fg%2F1hdzn5hlk?entry=ttu&g_ep=EgoyMDI2MDcyOC4wIKXMDSoASAFQAw%3D%3D"><i class="fa-solid fa-map-pin"></i></a>
    </div>
      </div>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="footer-bottom">
      <div class="bottom-container">
        <div class="copyright">
          <span class="gold-icon" data-i18n="footer_copyright">✦</span> © 2026 Commune de Fès – Tous droits réservés
        </div>

  </footer>

</body>
</html>
