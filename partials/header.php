<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!--Style Bootstrap  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">

    <!--style aos-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!--style fontawesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>

    <!--style swipper-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <!-- Autres Styles -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="assets/img/logo_blue.png">
<style>
	/* ===== Google Font (Optionnel, mais recommandé pour un look pro) ===== */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');



/* ===== NOUVEAU : Top Bar (MODIFIÉ POUR ÊTRE FIXE) ===== */
.top-bar {
    background-color: #0d2c4e; /* Un bleu foncé et sobre */
    padding: 0.5rem 0;
    color: #f8f9fa;
    font-size: 0.85rem;
	
    /* --- AJOUT --- */
    position: fixed;
    top: 0;
    left: 0;
    right: 0; /* ou width: 100%; */
    z-index: 1031; /* z-index élevé pour rester au-dessus de tout */
}
.top-bar a {
    color: #f8f9fa;
    text-decoration: none;
    transition: color 0.3s ease;
}
.top-bar a:hover {
    color: #4dabff; /* Une couleur d'accentuation vive */
}
.top-bar .social-icons a {
    margin: 0 0.5rem;
    font-size: 1rem;
}

/* ===== AMÉLIORÉ : Navbar Principale (MODIFIÉE POUR ÊTRE FIXE) ===== */
.navbar-custom {
    background: linear-gradient(90deg, rgba(255,255,255,1) 0%, rgb(205, 229, 247) 100%);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: background 0.3s ease;

    /* --- AJOUT --- */
    position: fixed;
    /* On la décale vers le bas pour la placer SOUS la top-bar.
       Cette valeur (2.5rem) correspond à la hauteur approximative de la .top-bar.
       Ajustez-la si besoin. */
    top: 2.5rem;
    left: 0;
    right: 0;
    z-index: 1030;
}
.navbar-custom .navbar-brand img {
    transition: transform 0.3s ease;
}
.navbar-custom .navbar-brand:hover img {
    transform: scale(1.1);
}

/* ===== AMÉLIORÉ : Liens de Navigation ===== */
.navbar-custom .nav-link {
    color: #0d2c4e;
    font-weight: 500;
    position: relative;
    padding-bottom: 0.5rem;
    margin: 0 0.5rem;
    transition: color 0.3s ease;
}

/* Animation de soulignement */
.navbar-custom .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background-color: #007bff;
    transition: width 0.4s ease;
}

.navbar-custom .nav-link:hover,
.navbar-custom .nav-link.active {
    color: #007bff;
}

.navbar-custom .nav-link:hover::after,
.navbar-custom .nav-link.active::after {
    width: 60%;
}

/* ===== AMÉLIORÉ : Menu Déroulant ===== */
.dropdown-menu {
    border: none;
    border-radius: 0.75rem;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    padding: 0.5rem 0;
}
.dropdown-menu-animated {
    animation: fadeInDown 0.3s ease-out;
}
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.dropdown-item {
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: background-color 0.2s ease, color 0.2s ease;
}
.dropdown-item:hover {
    background-color: #e3f2fd;
    color: #0056b3;
}
.dropdown-header {
    font-weight: 600;
    color: #0d2c4e;
}
.dropdown-divider {
    margin: 0.5rem 0;
}

/* ===== AMÉLIORÉ : Bouton "S'inscrire" ===== */
.btn-custom-gradient {
    background-image: linear-gradient(to right, #007bff 0%, #0056b3 100%);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 0.6rem 1.5rem;
    font-weight: 600;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex; /* Pour aligner l'icône et le texte */
    align-items: center;
}
.btn-custom-gradient:hover {
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0, 123, 255, 0.3);
}

/* Ajustements pour la vue mobile (Offcanvas) */
@media (max-width: 991.98px) {
    .nav-link {
        padding: 0.75rem 1rem;
        text-align: center;
    }
    .navbar-custom .nav-link::after {
        display: none; /* Désactiver l'animation de soulignement sur mobile */
    }
    .dropdown-menu {
        box-shadow: none;
        background-color: transparent;
        border: none;
    }
    .offcanvas-body .btn-custom-gradient {
        display: block;
        width: 80%;
        margin: 1rem auto 0;
        text-align: center;
    }
}

/* ===== Section Compteur Améliorée ===== */

/* Le conteneur principal de la section */
#counter {
    background-color: #f8f9fa; /* Un fond gris très clair pour un léger contraste */
    padding: 4rem 0; /* Plus d'espace vertical pour laisser respirer la section */
}

/* Style de base pour chaque carte */
.counter-card {
    background-color: #ffffff;
    border-radius: 15px; /* Bords plus arrondis pour un look moderne */
    padding: 2.5rem 1.5rem;
    text-align: center;
    border: 1px solid #e9ecef;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05); /* Une ombre douce et subtile */
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    height: 100%; /* Assure que toutes les cartes ont la même hauteur */
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Effet au survol de la souris */
.counter-card:hover {
    transform: translateY(-10px); /* Fait "flotter" la carte */
    box-shadow: 0 15px 30px rgba(0, 123, 255, 0.15); /* Une ombre plus prononcée et colorée */
    border-color: #007bff; /* Met en évidence la bordure avec la couleur d'accent */
}

/* Cercle coloré pour l'icône */
.counter-icon-wrapper {
    margin: 0 auto 1.5rem auto; /* Centre le cercle et ajoute de l'espace en dessous */
    width: 80px;
    height: 80px;
    background-image: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    border-radius: 50%; /* Pour créer un cercle parfait */
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-image 0.3s ease;
}

/* L'icône elle-même */
.counter-icon-wrapper i {
    font-size: 2.5rem; /* Taille de l'icône ajustée */
    color: #ffffff; /* Icône en blanc pour contraster avec le fond du cercle */
}

/* Change la couleur du cercle au survol de la carte */
.counter-card:hover .counter-icon-wrapper {
     background-image: linear-gradient(135deg, #0056b3 0%, #0d2c4e 100%);
}


/* Titre de la carte (ex: "Formations Orientées...") */
.counter-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #0d2c4e; /* Couleur bleu foncé sobre */
    margin-bottom: 1rem;
    flex-grow: 1; /* Permet au titre de prendre l'espace nécessaire pour aligner les chiffres */
}

/* Le chiffre du compteur */
.counter-number {
    font-size: 3.5rem;
    font-weight: 700;
    color: #007bff; /* Couleur d'accentuation pour attirer l'oeil */
    margin: 0;
}

/* Le signe "+" à côté du chiffre */
.counter-number span {
    color: #0d2c4e; /* Le "+" est plus discret */
}






/* ===== Section Compteur Améliorée ===== */

/* Le conteneur principal de la section */
#counter {

    padding: 4rem 0; /* Plus d'espace vertical pour laisser respirer la section */
}

/* Style de base pour chaque carte */
.counter-card {
    background: linear-gradient(90deg, rgba(255,255,255,1) 0%, rgb(205, 229, 247) 100%);
    border-radius: 15px; /* Bords plus arrondis pour un look moderne */
    padding: 2.5rem 1.5rem;
    text-align: center;
    border: 1px solid #e9ecef;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05); /* Une ombre douce et subtile */
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    height: 100%; /* Assure que toutes les cartes ont la même hauteur */
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Effet au survol de la souris */
.counter-card:hover {
    transform: translateY(-10px); /* Fait "flotter" la carte */
    box-shadow: 0 15px 30px rgba(0, 123, 255, 0.15); /* Une ombre plus prononcée et colorée */
    border-color: #007bff; /* Met en évidence la bordure avec la couleur d'accent */
}

/* Cercle coloré pour l'icône */
.counter-icon-wrapper {
    margin: 0 auto 1.5rem auto; /* Centre le cercle et ajoute de l'espace en dessous */
    width: 80px;
    height: 80px;
    background-image: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    border-radius: 50%; /* Pour créer un cercle parfait */
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-image 0.3s ease;
}

/* L'icône elle-même */
.counter-icon-wrapper i {
    font-size: 2.5rem; /* Taille de l'icône ajustée */
    color: #ffffff; /* Icône en blanc pour contraster avec le fond du cercle */
}

/* Change la couleur du cercle au survol de la carte */
.counter-card:hover .counter-icon-wrapper {
     background-image: linear-gradient(135deg, #0056b3 0%, #0d2c4e 100%);
}


/* Titre de la carte (ex: "Formations Orientées...") */
.counter-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #0d2c4e; /* Couleur bleu foncé sobre */
    margin-bottom: 1rem;
    flex-grow: 1; /* Permet au titre de prendre l'espace nécessaire pour aligner les chiffres */
}

/* Le chiffre du compteur */
.counter-number {
    font-size: 3.5rem;
    font-weight: 700;
    color: #007bff; /* Couleur d'accentuation pour attirer l'oeil */
    margin: 0;
}

/* Le signe "+" à côté du chiffre */
.counter-number span {
    color: #0d2c4e; /* Le "+" est plus discret */
}





/* ===== Section Bandeau de Contact Améliorée ===== */

.contact-bar-section {
    /* Un dégradé subtil est plus moderne qu'une couleur unie */
    background-image: linear-gradient(100deg, #0d2c4e 0%, #202c45 100%);
    padding: 2.5rem 0;
    margin-top: -10px; /* Conserve votre marge négative */
    position: relative;
    overflow: hidden; /* Nécessaire pour les éléments décoratifs */
}

/* Optionnel : Ajoute un cercle décoratif en fond pour un look pro */
.contact-bar-section::before {
    content: '';
    position: absolute;
    top: -50px;
    left: -50px;
    width: 200px;
    height: 200px;
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 50%;
    opacity: 0.5;
}

/* Conteneur principal utilisant Flexbox pour un alignement parfait */
.contact-bar-content {
    display: flex;
    justify-content: space-between; /* Espace les éléments à gauche et à droite */
    align-items: center; /* Centre verticalement */
    flex-wrap: wrap; /* Permet aux éléments de passer à la ligne sur mobile */
    gap: 1.5rem; /* Espace entre les éléments quand ils sont sur plusieurs lignes */
}

/* Style pour la partie texte à gauche */
.contact-bar-text h4 {
    color: rgba(255, 255, 255, 0.8); /* Un blanc moins intense pour le sous-titre */
    font-size: 1rem;
    font-weight: 400; /* Plus fin pour ne pas concurrencer le numéro */
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.5rem;
}

.contact-bar-text h3 {
    color: #ffffff;
    font-size: 1.8rem; /* Plus grand pour être bien visible */
    font-weight: 700; /* Plus gras */
    margin: 0;
    display: flex;
    align-items: center;
}

/* Style de l'icône téléphone */
.contact-bar-text h3 i {
    color: #4dabff; /* Couleur d'accentuation vive */
    margin-right: 1rem; /* Espace entre l'icône et le numéro */
    font-size: 1.6rem;
}

/* Style pour le bouton d'appel à l'action (CTA) */
.btn-contact-cta {
    background-color: #ffc107; /* Jaune vif pour un excellent contraste */
    color: #0d2c4e; /* Texte foncé pour la lisibilité */
    border: none;
    border-radius: 50px; /* Bords très arrondis */
    padding: 0.8rem 2rem;
    font-weight: 700;
    text-transform: uppercase;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    flex-shrink: 0; /* Empêche le bouton de rétrécir */
}

.btn-contact-cta:hover {
    color: #0d2c4e;
    background-color: #ffca2c;
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}


/* ===== Ajustements pour la vue mobile ===== */
@media (max-width: 991.98px) {
    .contact-bar-content {
        flex-direction: column; /* Empile les éléments verticalement */
        text-align: center; /* Centre tout le texte */
    }

    .contact-bar-text h3 {
       justify-content: center; /* Centre le numéro et l'icône */
       font-size: 1.5rem; /* Taille légèrement réduite pour mobile */
    }
}
</style>
	<title>Centre de Formation Professionnelle du digital et des métiers de l'aéronautique</title>
</head>
<body>
	

	<!-- navbar -->

<!-- NOUVEAU : Top Bar pour contact et réseaux sociaux -->
<div class="top-bar d-block ">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="contact-info d-flex">
      <a href="tel:(+351) 915 341 842"><i class="fas fa-phone-alt me-2"></i>(+351) 915 341 842</a>
      <a href="mailto:formationproc@gmail.com" class="d-none d-lg-block"><i class="fas fa-envelope me-2 ms-3"></i>formationproc@gmail.com</a>
    </div>
    <div class="social-icons">
      <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
      <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
      <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
    </div>
  </div>
</div>

<!-- AMÉLIORÉ : Navbar principale avec dégradé et nouveaux styles -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top navbar-custom">
  <div class="container">
    <a class="navbar-brand me-auto" href="index.php?view=home">
      <img src="assets/img/logo_blue.png" alt="logo" style="width: 70px; height: auto;">
    </a>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasNavbarLabel"><img src="assets/img/logo_blue.png" alt="logo" style="width: 70px; height: auto;"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-center flex-grow-1 pe-3">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php?view=home">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index.php?view=about">A propos</a>
          </li>
          <!-- Menu déroulant amélioré -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-graduation-cap"></i>  Nos Formations
            </a>
            <ul style="background-color: #0d2c4e;" class="dropdown-menu dropdown-menu-animated">
              <li><h6 class="dropdown-header">Nos Domaines de Formation</h6></li>
              
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop2"><i class="fas fa-code fa-fw me-2 text-primary"></i>Développement Web et Mobile</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop1"><i class="fas fa-brain fa-fw me-2 text-primary"></i>Intelligence Artificielle</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop"><i class="fas fa-paint-brush fa-fw me-2 text-primary"></i>Infographie Numérique</a></li>
              
              <li><hr class="dropdown-divider"></li>
              
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop3"><i class="fas fa-database fa-fw me-2 text-primary"></i>Microsoft SQL Server</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop6"><i class="fas fa-server fa-fw me-2 text-primary"></i>Admin. Bases de Données</a></li>
              
              <li><hr class="dropdown-divider"></li>

              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop8"><i class="fas fa-shield-alt fa-fw me-2 text-primary"></i>Cyber Sécurité</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop4"><i class="fas fa-eye fa-fw me-2 text-primary"></i>Télésurveillance</a></li>
              
              <li><hr class="dropdown-divider"></li>
              
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop10"><i class="fas fa-users fa-fw me-2 text-primary"></i>Community Manager</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#staticBackdrop11"><i class="fas fa-bullhorn fa-fw me-2 text-primary"></i>Marketing Digital</a></li>
              <!-- Ajoutez d'autres liens ici si nécessaire -->
            </ul>
          </li>
		   <li class="nav-item">
			<a class="nav-link" href="#">
		<i class="fa fa-award"></i> Certifications</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contacts</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="gallery.php">Galerie</a>
          </li>
        </ul>
        <!-- Le bouton est déplacé ici pour une meilleure responsivité sur mobile -->
        <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn lg-hidden btn-custom-gradient d-lg-none">
            <i class="fas fa-user-plus me-2"></i>S'inscrire
        </a>
      </div>
    </div>
    
    <!-- Bouton d'inscription pour la vue desktop, à l'extérieur du offcanvas -->
    <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-custom-gradient d-none d-lg-flex align-items-center">
        <i class="fas fa-user-plus me-2"></i>S'inscrire
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>


	
