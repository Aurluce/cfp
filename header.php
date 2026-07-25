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
    <a class="navbar-brand me-auto" href="index?view=home">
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
            <a class="nav-link active" aria-current="page" href="index?view=home">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="index?view=about">A propos</a>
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
            <a class="nav-link" href="contact">Contacts</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="gallery">Galerie</a>
          </li>
        </ul>
        <!-- Le bouton est déplacé ici pour une meilleure responsivité sur mobile -->
        <a href="inscription" class="btn lg-hidden btn-custom-gradient d-lg-none">
            <i class="fas fa-user-plus me-2"></i>S'inscrire
        </a>
      </div>
    </div>
    
    <!-- Bouton d'inscription pour la vue desktop, à l'extérieur du offcanvas -->
    <a href="inscription" class="btn btn-custom-gradient d-none d-lg-flex align-items-center">
        <i class="fas fa-user-plus me-2"></i>S'inscrire
    </a>
    
     <a style="margin-left: 2%;" href="views/auth/connexion" class="btn btn-custom-gradient align-items-center">
        <i class="fas fa-user me-2"></i>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
  </div>
</nav>


	
<!-- Infographie Numérique -->
<!-- Modal0 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en infographie numérique</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section1" class="nav-link active" id="section1-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section1" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section2" class="nav-link" id="section2-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section2" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section3" class="nav-link" id="section3-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section3" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section4" class="nav-link" id="section4-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section4" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section1/ Aperçus -->
								<div class="tab-pane fade show active" id="Section1" role="tabpanel" aria-labelledby="Section1-tab">


									<!-- Aperçu Infographie Numérique. -->

										<div id="infographie_numerique">
											<br>
											<h3>Description de la Formation en Infographie Numérique.</h3>
											<p style="font-style:bolder;">La formation en infographie numérique vous initie et vous perfectionne dans la création de visuels percutants à l'aide d'outils numériques. Vous apprendrez à maîtriser les logiciels de conception graphique, à comprendre les principes fondamentaux du design (couleurs, typographie, mise en page), et à développer votre créativité pour communiquer efficacement à travers des images
											</p>

											<h3>
												Objectifs de la Formation en Infographie Numérique.
											</h3>
											<p>
												Les principaux objectifs de cette formation, qui est à 90 % pratique, sont de permettre aux
												apprenants de :
											</p>
											<ol style="background: #e9ecef;">
												<li><strong>Maîtriser les logiciels essentiels :</strong> Acquérir une expertise pratique dans l'utilisation des logiciels standards de l'industrie tels qu'Adobe Photoshop, Illustrator et InDesign, pour le traitement d'images, la création vectorielle et la mise en page.</li>
												<li><strong>Comprendre les principes fondamentaux du design :</strong> Développer une solide compréhension des concepts clés tels que la théorie des couleurs, la typographie, la composition, la hiérarchie visuelle et l'ergonomie pour créer des designs efficaces et esthétiques.</li>
												<li><strong>Développer la créativité et le sens artistique :</strong> Stimuler l'imagination et la capacité à traduire des idées en concepts visuels originaux et percutants, tout en cultivant un sens esthétique affûté.</li>
												<li><strong>Acquérir les techniques de communication visuelle :</strong> Apprendre à concevoir des messages clairs et efficaces à travers des éléments graphiques adaptés à différents supports (imprimés, web, mobile).</li>
												<li><strong>Maîtriser la chaîne graphique :</strong> Comprendre les étapes de production, de la conception à la réalisation finale, en tenant compte des contraintes techniques d'impression et de diffusion numérique.</li>
												<li><strong>S'adapter aux besoins des clients :</strong> Développer la capacité à analyser un brief client, à comprendre ses objectifs et à proposer des solutions visuelles pertinentes et conformes à son identité.</li>
												<li><strong>Gérer des projets graphiques :</strong> Acquérir des compétences en organisation, en gestion du temps et en suivi de projet pour mener à bien des réalisations graphiques dans le respect des délais.</li>
												<li><strong>e préparer aux évolutions du secteur :</strong> Développer une veille constante sur les nouvelles tendances, les technologies émergentes et les meilleures pratiques en matière de design graphique numérique.</li>
											</ol>

											<h3>
												Méthode Pédagogique pour une Formation en Infographie Numérique
											</h3>
											<p>
												La formation en Infographie Numérique adopte une approche pédagogique
												dynamique et interactive, visant à engager les apprenants tout au long de leur parcours. Les
												principales méthodes incluent :
											</p>
											<ul class="Methodeul">
												<li class="Methodeli"><strong>Pédagogie par Projet :</strong> Les étudiants travaillent sur
													des projets réels ou simulés, leur permettant d'appliquer les concepts théoriques à des
													situations pratiques.</li>
												<li class="Methodeli"><strong>Apprentissage Actif :</strong> Des activités pratiques et des
													exercices interactifs sont intégrés pour favoriser une compréhension approfondie des
													outils et des techniques comptables.</li>
												<li class="Methodeli"><strong>Ateliers Collaboratifs :</strong> Des séances de travail en
													groupe sont organisées pour encourager le partage d'idées et la collaboration entre les
													participants, renforçant l'apprentissage mutuel.</li>
												<li class="Methodeli"><strong>Utilisation de Logiciels Professionnels :</strong> Les
													apprenants sont formés à l’utilisation de logiciels de comptabilité modernes, ce qui
													leur permet de se familiariser avec les outils qu'ils utiliseront en entreprise.</li>
												<li class="Methodeli"><strong>Études de Cas :</strong> L'analyse d'études de cas réels
													permet aux étudiants de comprendre les défis et les solutions dans le domaine de la
													comptabilité et de la gestion.</li>
												<li class="Methodeli"><strong>Suivi Personnalisé :</strong> Un accompagnement individuel est
													proposé pour aider chaque étudiant à progresser à son rythme et à surmonter ses
													difficultés.</li>
												<li class="Methodeli"><strong>Évaluations et Feedback :</strong> Des évaluations régulières
													et des retours constructifs permettent de mesurer la progression des apprenants et
													d'ajuster le parcours pédagogique en conséquence.</li>
												<li class="Methodeli"><strong>Simulations et Jeux de Rôle :</strong> Des simulations de
													situations professionnelles et des jeux de rôle aident les étudiants à développer leurs
													compétences en communication et en négociation.</li>
											</ul>

											<p>
												Cette méthode pédagogique vise à garantir que les étudiants acquièrent non seulement des
												compétences techniques, mais également des aptitudes pratiques essentielles pour réussir
												dans le secteur de la comptabilité et de la gestion.
											</p>

											<h3>Accompagnement et Coaching Pendant Votre Formation</h3>
											<p>
												Notre formation est résolument axée sur la pratique. Tout au long de votre parcours, notre
												coach vous soutiendra à travers des ateliers collectifs et un suivi personnalisé :
											</p>

											<h4>Ateliers Collectifs</h4>
											<p>
												Les ateliers collectifs durant la formation offrent l'opportunité d'apprendre des
												compétences variées, favorisant ainsi le développement personnel de chaque participant. Ils
												permettent de surmonter les obstacles à l'apprentissage et de maintenir la motivation, même
												lorsque le rythme de la formation s'accélère.
											</p>

											<h4>Suivis Individuels</h4>
											<p>
												Les suivis individuels réguliers offrent l'occasion de discuter de votre ressenti par
												rapport à la formation, notamment sur votre intégration dans le groupe, votre niveau
												d'autonomie perçu et votre progression. Ils permettent également d'évaluer vos acquis et
												d'accompagner votre montée en compétences.
											</p>

											<h3>Méthode Pédagogique pour cette Formation</h3>
											<p>
												La formation s'appuie sur une approche pédagogique active et participative. Les apprenants
												sont plongés dans des situations réelles tout au long de leur parcours, ce qui leur permet
												de développer leurs compétences et d'acquérir une expérience pratique.
											</p>
											<p>
												Les méthodes pédagogiques employées incluent :
											</p>
											<ul class="methodeul">
												<li class="methodeli">
													<strong>Pédagogie par projet :</strong> Les apprenants sont encouragés à réaliser un
													projet concret, leur permettant d'appliquer les notions apprises. Ce projet peut être
													conçu pour une entreprise, une association ou être d'ordre personnel.
												</li>
												<li class="methodeli">
													<strong>Apprentissage par l'action :</strong> Les participants sont invités à s'engager
													dans des activités et des exercices qui facilitent l'acquisition active de compétences
													et de connaissances.
												</li>
												<li class="methodeli">
													<strong>Apprentissage collaboratif :</strong> Les apprenants travaillent ensemble sur
													des projets et des activités, favorisant ainsi le partage des connaissances et des
													expériences.
												</li>
											</ul>

											<h3>Objectifs de la Méthode Pédagogique</h3>
											<ol style="background-color: #e9ecef">
												<li>
													<strong>Renforcer les compétences pratiques :</strong> Les apprenants sont encouragés à
													appliquer les concepts acquis, ce qui leur permet de développer leurs compétences et
													d'assimiler les connaissances de manière plus efficace.
												</li>
												<li>
													<strong>Encourager l’autonomie :</strong> Les apprenants sont incités à prendre des
													initiatives et à résoudre des problèmes de manière autonome, les préparant ainsi à la
													réalité du monde professionnel.
												</li>
												<li>
													<strong>Développer des compétences collaboratives :</strong> Les apprenants apprennent à
													travailler ensemble et à partager leurs connaissances et expériences, une compétence
													essentielle dans le milieu professionnel.
												</li>
											</ol>

											<h3>Matériel de Formation</h3>
											<p>
												Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants
												les ressources suivantes :
											</p>
											<ul>
												<li class='check'>Salle de Cours spacieuses</li>
												<li class='check'>Des Formats pour la prise des notes</li>
												<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
												<li class='check'>White Board avec Marqueurs</li>
												<li class='check'>Salle de Travail en dehors des Cours</li>
												<li class='check'>Espace de détente et de relaxation</li>
												<li class='check'>Vidéoprojecteur</li>
												<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
												<li class='check'>Campus sécurisé 24h/24</li>
											</ul>
											<p>
												Chaque Apprenant devra se munir des équipements suivants :
											</p>
											<ul>
												<li class='check'>Un Ordinateur Portable performant</li>
												<li class='check'>Un Smartphone Android ou iOS</li>
											</ul>

											<h3>Certification et Suivi Post-Formation en Infographie Numérique.</h3>
											<p>
												À l'issue de la formation en Infographie Numérique, les participants peuvent
												obtenir un certificat de compétence en comptabilité, reconnu par les employeurs.
											</p>
											<p>
												Cette certification représente une excellente opportunité pour acquérir des compétences
												techniques recherchées sur le marché du travail, ouvrant la voie à des carrières
												diversifiées dans le domaine de la comptabilité et de la gestion financière. Les diplômés
												seront ainsi mieux préparés à relever les défis du secteur et à évoluer vers des postes à
												responsabilités.
											</p>

											<h3>Constitution du Dossier d’Admission</h3>
											<ul>
												<li class="arrow">Photocopie simple de la CNI.</li>
												<li class="arrow">Photocopie simple de l’Acte de Naissance</li>
												<li class="arrow">02 Photos d'identité format 4*4(inscrire votre nom et votre spécialité au verso)</li>
												<li class="arrow">Deux grandes enveloppes format A4 </li>
												<li class="arrow">Formulaire d’inscription(à rétirer au centre)</li>
											</ul>


											<h3>PROCÉDURE D’INSCRIPTION</h3>
											<p>
												Êtes-vous intéressé par la Formation? Il y a encore quelques places disponibles pour la
												prochaine rentrée.
											</p>
											<p>Voici comment procéder pour participer à nos Formations :</p>
											<ul>
												<li>1- Vous rendre au Centre cette semaine muni des Éléments du Dossier d’Admission.</li>
												<li>2- Procéder à votre inscription au Secrétariat du Centre.</li>
												<li>3 – Retirer votre reçu d’inscription ✅.</li>
											</ul>

											<h3>INSCRIPTION À DISTANCE POSSIBLE</h3>
											<p>Vous pouvez également vous inscrire à distance. Pour garantir votre place, c’est très simple
												:</p>
											<ul>
												<li style=" background: #e9ecef;margin: 5px 0; padding: 10px;border-radius: 5px;">1- Vous
													faites le paiement de vos frais d’inscription sur les contacts du Centre (+237) 694 244 970</li>
												<li style=" background: #e9ecef;margin: 5px 0; padding: 10px;border-radius: 5px;">2- Vous
													laissez un message sur WhatsApp (+237) 694 244 970 avec votre nom complet et la(les)
													formation(s) choisie(s). </li>
												<li style=" background: #e9ecef;margin: 5px 0; padding: 10px;border-radius: 5px;">3- Vous
													recevrez une photo de votre reçu et pourrez le retirer quand vous serez au centre.</li>
											</ul>

											<h3>RENSEIGNEMENTS ET INSCRIPTION</h3>
											<div class="contact-info">
												🎯 BAFOUSSAM(100 mètres après la maison Orange, Route DJEMOUN, sur l'immeuble POLYPHARMA)<br>
												🎯 YAOUNDE(Marché NKOLETON à l'immeuble COSMOS ANCIEN CONGELCAM)<br>
												📲 Contacts: (+351) 915 341 842 /(+237) 694 244 970
											</div>
										</div>
								</div>
								<!-- Fin Section1/ Aperçu -->



								<!--  Section2/ Programme -->
								<div class="tab-pane fade" id="Section2" role="tabpanel" aria-labelledby="Section2-tab">
									<ul class="list-unstyled">
										<br>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAITER LES DOCUMENTS DANS ILLUSTRATOR</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> CREATION ET UTILISATION DES FORMES</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> LA TRANSFORMATION DANS ILLUSTRATOR</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> COMPRENDRE LES OBJETS ET LES CALQUES</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> LE DESSIN</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> LA CHARTE GRAPHIQUE</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> LA COULEUR</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> LES FORMES</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> LA TYPOGRAPHIE</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES:CONCEPTION DES FLYERS</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES:CONCEPTION DES LOGOS & CHARTE GRAPHIQUE</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES:CONCEPTION DES BROCHURES</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES:CONCEPTION DES AFFICHES GRAND FORMAT</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES: CONCEPTION DE PACKAGING</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES: CONCEPTION D'UN PORTFOLIO</li>
										<li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION</li>
									</ul>
								</div>
								<!-- Fin Section2/ Programme -->


								<!--  Section3/ Débouché -->
								<div class="tab-pane fade" id="Section3" role="tabpanel" aria-labelledby="Section4-tab">
									<br>
										<h3>Débouchés de la Formation enInfographie Numérique</h3>
										<br>
										<ul>
											<li class="check"><strong>Infographiste</strong> :  Création de supports visuels pour la communication (affiches, flyers, logos, brochures, etc.).</li>
											<br>
											<li class="check"><strong>Graphiste publicitaire</strong> : Conception de campagnes publicitaires visuelles pour divers médias (imprimés, web, réseaux sociaux).</li>
											<br>
											<li class="check"><strong>Directeur artistique junior</strong> : Supervision de la création visuelle au sein d'une agence.</li>
											<br>
											<li class="check"><strong>Concepteur-rédacteur</strong> : Combinaison de compétences en écriture et en design pour des contenus percutants.</li>
											<br>
											<li class="check"><strong>Community manager</strong> : Création de visuels engageants pour les réseaux sociaux.</li>
											<br>
											<li class="check"><strong>Webdesigner</strong> : Conception de l'aspect visuel et de l'ergonomie des sites web et applications.</li>
											<br>
											<li class="check"><strong>Intégrateur web</strong> : Traduction des maquettes graphiques en code HTML/CSS.</li>
											<br>
											<li class="check"><strong>UI/UX Designer</strong> : Conception de l'interface utilisateur et de l'expérience</li>
											<br>
											<li class="check"><strong>Graphiste multimédia</strong> : Production de contenus visuels pour différents supports numériques.</li>
											<br>
											<li class="check"><strong>Maquettiste</strong> : Mise en page de livres, magazines, journaux.</li>
											<br>
											<li class="check"><strong>Illustrateur</strong> : Création d'illustrations pour des publications.</li>
											<br>
											<li class="check"><strong>Infographiste de presse </strong> : Conception de graphiques et d'infographies pour l'information.</li>
											<br>
											<li class="check"><strong>Animateur 2D/3D</strong> : Création d'animations pour des films, séries, jeux vidéo.</li>
											<br>
											<li class="check"><strong>Modeleur 3D</strong> : Conception d'objets et de personnages en trois dimensions.</li>
											<br>
											<li class="check"><strong>Infographiste 3D </strong> : Spécialisation dans la création d'images de synthèse.</li>
											<br>
											<li class="check"><strong>Freelance</strong> : Conception d'objets et de personnages en trois dimensions.</li>
											<br>
											<li class="check"><strong>Enseignement </strong> : Transmettre ses compétences en infographie.</li>
										</ul>
								</div>
								<!--  Fin Section3/ Débouché -->



								<!--  Section4/ Matériel -->
								<div class="tab-pane fade" id="Section4" role="tabpanel" aria-labelledby="Section4-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section4/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal0-->


<!-- Intelligence Artificielle -->
<!-- Modal1 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Intelligence Artificielle(IA)</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section11" class="nav-link active" id="section11-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section11" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section21" class="nav-link" id="section21-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section21" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section31" class="nav-link" id="section31-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section31" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section41" class="nav-link" id="section41-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section41" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section11/ Aperçus -->
								<div class="tab-pane fade show active" id="Section11" role="tabpanel" aria-labelledby="Section11-tab">


									<!-- Aperçu Intelligence Artificielle(IA). -->

										<div id="intelligence_artificielle">
											<br>
									    <h3>
										    Objectifs de la Formation en Intelligence Artificielle.
											</h3>
											<p>
											    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
											    apprenants de :
											</p>
											<ol style="background: #e9ecef;">
											    <li><strong>Comprendre les concepts fondamentaux de l'IA :</strong> Acquérir une base solide dans les principes clés de l'intelligence artificielle, y compris l'apprentissage automatique, l'apprentissage profond, le traitement du langage naturel et la vision par ordinateur.</li>
											    <li><strong>Maîtriser les algorithmes d'apprentissage automatique :</strong> Développer une expertise pratique dans l'application des algorithmes supervisés, non supervisés et par renforcement pour résoudre des problèmes concrets.</li>
											    <li><strong>Utiliser les outils et les librairies d'IA :</strong> Acquérir une compétence pratique dans l'utilisation des librairies et des frameworks populaires tels que Python, TensorFlow, PyTorch et scikit-learn.</li>
											    <li><strong>Développer des modèles d'apprentissage profond :</strong> Apprendre à concevoir, entraîner et évaluer des réseaux de neurones pour des tâches complexes comme la classification d'images et la traduction automatique.</li>
											    <li><strong>Traiter le langage naturel :</strong> Comprendre les techniques pour analyser, comprendre et générer du texte, y compris l'extraction d'informations, l'analyse de sentiments et la modélisation de sujets.</li>
											    <li><strong>Appliquer la vision par ordinateur :</strong> Acquérir les compétences nécessaires pour analyser et interpréter des images et des vidéos, y compris la détection d'objets et la reconnaissance faciale.</li>
											    <li><strong>Concevoir et déployer des solutions d'IA :</strong> Développer la capacité à intégrer des modèles d'IA dans des applications et des systèmes réels, en tenant compte des considérations éthiques et des performances.</li>
											    <li><strong>Se tenir informé des avancées de l'IA :</strong> Développer une capacité d'apprentissage continu pour suivre les dernières recherches, les nouvelles technologies et les meilleures pratiques dans le domaine de l'intelligence artificielle.</li>
											</ol>
									</div>
								</div>
								<!-- Fin Section11/ Aperçu -->



								<!--  Section21/ Programme -->
								<div class="tab-pane fade" id="Section21" role="tabpanel" aria-labelledby="Section21-tab">
										<ul class="list-unstyled">
								    <br>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À L'INTELLIGENCE ARTIFICIELLE</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> FONDAMENTAUX DU MACHINE LEARNING</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> ALGORITHMES D'APPRENTISSAGE SUPERVISÉ</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> ALGORITHMES D'APPRENTISSAGE NON SUPERVISÉ</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AU DEEP LEARNING</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> RÉSEAUX NEURONAUX ET PERCEPTRONS MULTICOUCHES</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> VISION PAR ORDINATEUR : DÉTECTION ET RECONNAISSANCE D'IMAGES</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAITEMENT DU LANGAGE NATUREL (NLP) : ANALYSE DE TEXTE</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> APPRENTISSAGE PAR RENFORCEMENT</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> OUTILS ET LIBRAIRIES D'IA (PYTHON, TENSORFLOW, PYTORCH)</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> ÉVALUATION ET OPTIMISATION DES MODÈLES D'IA</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉPLOIEMENT DES MODÈLES D'IA</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS ÉTHIQUES DE L'IA</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : DÉVELOPPEMENT D'UN MODÈLE DE CLASSIFICATION</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION D'UN SYSTÈME DE RECOMMANDATION</li>
								    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION</li>
								</ul>
								</div>
								<!-- Fin Section21/ Programme -->


								<!--  Section31/ Débouché -->
								<div class="tab-pane fade" id="Section31" role="tabpanel" aria-labelledby="Section31-tab">
									<br>
										<h3>Débouchés de la Formation en Intelligence Artificielle</h3>
										<br>
										<ul>
										    <li class="check"><strong>Ingénieur en Intelligence Artificielle</strong> : Conception, développement et déploiement de systèmes et d'applications basés sur l'IA.</li>
										    <br>
										    <li class="check"><strong>Scientifique des Données (Data Scientist)</strong> : Analyse de grandes quantités de données pour extraire des informations et construire des modèles prédictifs basés sur l'IA.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Machine Learning</strong> : Développement et mise en œuvre d'algorithmes d'apprentissage automatique.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Deep Learning</strong> : Spécialisation dans la conception et l'entraînement de réseaux de neurones profonds.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Traitement du Langage Naturel (NLP)</strong> : Développement d'applications qui comprennent et traitent le langage humain.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Vision par Ordinateur</strong> : Développement de systèmes qui peuvent "voir" et interpréter des images et des vidéos.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Robotique et IA</strong> : Intégration de l'IA dans des systèmes robotiques pour l'automatisation intelligente.</li>
										    <br>
										    <li class="check"><strong>Analyste en Business Intelligence (BI) avec IA</strong> : Utilisation de techniques d'IA pour améliorer l'analyse et la prise de décision dans les entreprises.</li>
										    <br>
										    <li class="check"><strong>Consultant en Intelligence Artificielle</strong> : Fournir une expertise en IA aux entreprises pour les aider à adopter et à mettre en œuvre des solutions d'IA.</li>
										    <br>
										    <li class="check"><strong>Chercheur en Intelligence Artificielle</strong> : Contribution à l'avancement des connaissances dans le domaine de l'IA.</li>
										    <br>
										    <li class="check"><strong>Architecte de Solutions IA</strong> : Conception de l'architecture globale des systèmes d'IA.</li>
										    <br>
										    <li class="check"><strong>Chef de Projet en Intelligence Artificielle</strong> : Gestion de projets de développement et de déploiement de solutions d'IA.</li>
										    <br>
										    <li class="check"><strong>Éthicien de l'IA</strong> : Analyse des implications éthiques et sociales de l'IA et développement de directives pour son utilisation responsable.</li>
										    <br>
										    <li class="check"><strong>Entrepreneur dans le domaine de l'IA</strong> : Création de nouvelles entreprises et de solutions innovantes basées sur l'IA.</li>
										    <br>
										    <li class="check"><strong>Formateur en Intelligence Artificielle</strong> : Enseignement des concepts et des techniques de l'IA.</li>
										</ul>
								</div>
								<!--  Fin Section31/ Débouché -->



								<!--  Section41/ Matériel -->
								<div class="tab-pane fade" id="Section41" role="tabpanel" aria-labelledby="Section41-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section41/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal1-->


<!-- Développement Web et Mobile -->
<!-- Modal2 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop2" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Développement Web et Mobile</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section12" class="nav-link active" id="section12-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section12" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section22" class="nav-link" id="section22-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section22" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section32" class="nav-link" id="section32-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section32" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section42" class="nav-link" id="section42-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section42" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section12/ Aperçus -->
								<div class="tab-pane fade show active" id="Section12" role="tabpanel" aria-labelledby="Section12-tab">


									<!-- Aperçu Développement Web et Mobile. -->

										<div id="developpement_web_mobile">
									    <br>
									    <h3>
									        Objectifs de la Formation en Développement Web et Mobile.
									    </h3>
									    <p>
									        Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
									        apprenants de :
									    </p>
									    <ol style="background: #e9ecef;">
									        <li><strong>Maîtriser les fondamentaux du web :</strong> Acquérir une solide compréhension des technologies de base telles que HTML, CSS et JavaScript pour la création de pages web statiques et dynamiques.</li>
									        <li><strong>Développer des interfaces utilisateur interactives :</strong> Apprendre à utiliser JavaScript et des librairies/frameworks comme React, Angular ou Vue.js pour créer des expériences utilisateur riches et engageantes.</li>
									        <li><strong>Concevoir des sites web responsifs :</strong> Acquérir les techniques pour adapter l'affichage des sites web à différentes tailles d'écran (ordinateurs, tablettes, smartphones) grâce au responsive design.</li>
									        <li><strong>Développer des applications mobiles natives :</strong> Apprendre à créer des applications pour iOS et Android en utilisant des langages et des frameworks spécifiques comme Swift/Objective-C pour iOS et Java/Kotlin pour Android.</li>
									        <li><strong>Développer des applications mobiles hybrides/multiplateformes :</strong> Acquérir des compétences dans l'utilisation de frameworks comme React Native ou Flutter pour développer des applications qui fonctionnent sur plusieurs plateformes à partir d'une seule base de code.</li>
									        <li><strong>Comprendre et utiliser les API :</strong> Apprendre à interagir avec des services web (API) pour récupérer et afficher des données dynamiquement dans les applications web et mobiles.</li>
									        <li><strong>Gérer des bases de données pour le web et le mobile :</strong> Acquérir les bases de la gestion de bases de données (SQL ou NoSQL) et apprendre à les intégrer dans des applications.</li>
									        <li><strong>Déployer des applications web et mobiles :</strong> Comprendre le processus de mise en ligne des sites web et de publication des applications sur les stores (App Store et Google Play).</li>
									        <li><strong>Se familiariser avec les outils de développement :</strong> Acquérir une compétence pratique dans l'utilisation des IDE (Integrated Development Environment), des systèmes de gestion de versions (Git) et des outils de débogage.</li>
									        <li><strong>Adopter les meilleures pratiques de développement :</strong> Apprendre les principes de code propre, de sécurité web et mobile, et d'optimisation des performances.</li>
									    </ol>
										</div>
								</div>
								<!-- Fin Section12/ Aperçu -->


								<!--  Section21/ Programme -->
								<div class="tab-pane fade" id="Section22" role="tabpanel" aria-labelledby="Section22-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AU DÉVELOPPEMENT WEB</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> FONDAMENTAUX DE HTML</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> STYLISATION AVEC CSS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> BASES DE JAVASCRIPT</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉVELOPPEMENT FRONT-END AVANCÉ (FRAMEWORKS/LIBRAIRIES : REACT, ANGULAR, VUE.JS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉVELOPPEMENT BACK-END (LANGAGES ET FRAMEWORKS : NODE.JS, PYTHON/DJANGO, PHP/SYMPHONY)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DE BASES DE DONNÉES (SQL ET NOSQL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AU DÉVELOPPEMENT MOBILE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉVELOPPEMENT MOBILE NATIF (ANDROID : JAVA/KOTLIN, IOS : SWIFT/OBJECTIVE-C)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉVELOPPEMENT MOBILE HYBRIDE/MULTIPLATFORME (REACT NATIVE, FLUTTER)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES API (REST, GRAPHQL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DE VERSIONS AVEC GIT</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉPLOIEMENT D'APPLICATIONS WEB ET MOBILES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION D'UNE PAGE WEB INTERACTIVE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : DÉVELOPPEMENT D'UNE APPLICATION MOBILE SIMPLE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION</li>
									</ul>
								</div>
								<!-- Fin Section22/ Programme -->


								<!--  Section32/ Débouché -->
								<div class="tab-pane fade" id="Section32" role="tabpanel" aria-labelledby="Section32-tab">
									<br>
										<h3>Débouchés de la Formation en Développement Web et Mobile</h3>
										<br>
										<ul>
										    <li class="check"><strong>Développeur Front-end</strong> : Création de l'interface utilisateur des sites web et des applications mobiles.</li>
										    <br>
										    <li class="check"><strong>Développeur Back-end</strong> : Conception et développement de la logique serveur, des bases de données et des API.</li>
										    <br>
										    <li class="check"><strong>Développeur Full-stack</strong> : Maîtrise des technologies front-end et back-end pour développer des applications complètes.</li>
										    <br>
										    <li class="check"><strong>Développeur Mobile Android</strong> : Création d'applications natives pour le système d'exploitation Android.</li>
										    <br>
										    <li class="check"><strong>Développeur Mobile iOS</strong> : Création d'applications natives pour le système d'exploitation iOS.</li>
										    <br>
										    <li class="check"><strong>Développeur Mobile Hybride</strong> : Développement d'applications multiplateformes avec des frameworks comme React Native ou Flutter.</li>
										    <br>
										    <li class="check"><strong>Intégrateur Web</strong> : Transformation de maquettes graphiques en code HTML, CSS et JavaScript.</li>
										    <br>
										    <li class="check"><strong>Webmaster</strong> : Gestion technique et maintenance de sites web.</li>
										    <br>
										    <li class="check"><strong>Concepteur Web (Web Designer)</strong> : Conception de l'aspect visuel et de l'ergonomie des sites web.</li>
										    <br>
										    <li class="check"><strong>UI/UX Designer</strong> : Conception de l'expérience utilisateur et de l'interface utilisateur pour les applications web et mobiles.</li>
										    <br>
										    <li class="check"><strong>Testeur Web et Mobile</strong> : Vérification de la qualité et du bon fonctionnement des applications.</li>
										    <br>
										    <li class="check"><strong>Chef de Projet Web et Mobile</strong> : Coordination et gestion de projets de développement.</li>
										    <br>
										    <li class="check"><strong>Consultant en Développement Web et Mobile</strong> : Fourniture d'expertise technique aux entreprises.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Référencement (SEO)</strong> : Optimisation des sites web pour les moteurs de recherche.</li>
										    <br>
										    <li class="check"><strong>Développeur d'API</strong> : Création d'interfaces permettant à différentes applications de communiquer entre elles.</li>
										    <br>
										    <li class="check"><strong>Freelance</strong> : Offre de services de développement web et mobile à des clients variés.</li>
										    <br>
										    <li class="check"><strong>Formateur en Développement Web et Mobile</strong> : Enseignement des compétences techniques.</li>
										</ul>
								</div>
								<!--  Fin Section32/ Débouché -->



								<!--  Section42/ Matériel -->
								<div class="tab-pane fade" id="Section42" role="tabpanel" aria-labelledby="Section42-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section42/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal2-->


<!-- Microsoft SQL Server -->
<!-- Modal3 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop3" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Microsoft SQL Server</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section10" class="nav-link active" id="section10-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section10" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section20" class="nav-link" id="section20-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section20" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section30" class="nav-link" id="section30-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section30" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section40" class="nav-link" id="section40-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section40" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section10/ Aperçus -->
								<div class="tab-pane fade show active" id="Section10" role="tabpanel" aria-labelledby="Section10-tab">


									<!-- Aperçu Microsoft SQL Server. -->

										<div id="sql_server_formation">
											<br>
									    <h3>
									        Objectifs de la Formation en Microsoft SQL Server.
									    </h3>
									    <p>
									        Les principaux objectifs de cette formation sont de permettre aux apprenants de :
									    </p>
									    <ol style="background: #f0f8ff;">
									        <li><strong>Maîtriser le langage SQL :</strong> Écrire des requêtes efficaces pour interroger et manipuler les données dans SQL Server.</li>
									        <li><strong>Concevoir des bases de données :</strong> Créer des schémas de bases de données relationnelles normalisées et optimisées.</li>
									        <li><strong>Administrer SQL Server :</strong> Gérer les utilisateurs, les permissions, la sécurité et les performances de l'instance SQL Server.</li>
									        <li><strong>Implémenter des procédures stockées et des fonctions :</strong> Automatiser des tâches et encapsuler la logique métier dans la base de données.</li>
									        <li><strong>Assurer la sauvegarde et la restauration :</strong> Mettre en place des stratégies de sauvegarde pour garantir la disponibilité des données en cas de problème.</li>
									        <li><strong>Optimiser les performances des requêtes :</strong> Identifier et résoudre les goulots d'étranglement pour des applications plus rapides.</li>
									        <li><strong>Comprendre les concepts avancés :</strong> Explorer les index, les transactions, la concurrence et les plans d'exécution.</li>
									        <li><strong>Utiliser les outils SQL Server :</strong> Se familiariser avec SQL Server Management Studio (SSMS) et d'autres outils d'administration.</li>
									    </ol>
									</div>
								</div>
								<!-- Fin Section10/ Aperçu -->



								<!--  Section20/ Programme -->
								<div class="tab-pane fade" id="Section20" role="tabpanel" aria-labelledby="Section20-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À MICROSOFT SQL SERVER</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INSTALLATION ET CONFIGURATION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> BASES DU LANGAGE SQL (SELECT, INSERT, UPDATE, DELETE)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION ET GESTION DES TABLES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉFINITION DES CONTRAINTES (CLÉS PRIMAIRES, ÉTRANGÈRES, ETC.)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES JOINTURES POUR COMBINER LES TABLES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> FONCTIONS AGGREGATES ET GROUP BY</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SOUS-REQUÊTES ET VUES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROCÉDURES STOCKÉES ET FONCTIONS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INDEXATION ET OPTIMISATION DES REQUÊTES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SÉCURITÉ DE LA BASE DE DONNÉES (UTILISATEURS, ROLES, PERMISSIONS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SAUVEGARDE ET RESTAURATION DE LA BASE DE DONNÉES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AUX TRANSACTIONS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES OUTILS D'ADMINISTRATION DE SQL SERVER (SSMS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CONCEPTION ET POPULATION D'UNE BASE DE DONNÉES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION</li>
										</ul>
								</div>
								<!-- Fin Section20/ Programme -->


								<!--  Section30/ Débouché -->
								<div class="tab-pane fade" id="Section30" role="tabpanel" aria-labelledby="Section30-tab">
									<br>
										<h3>Débouchés de la Formation en Microsoft SQL Server</h3>
										<br>
										<ul>
										    <li class="check"><strong>Administrateur de Bases de Données (DBA)</strong> : Gestion, maintenance et optimisation des bases de données SQL Server.</li>
										    <br>
										    <li class="check"><strong>Développeur SQL</strong> : Écriture de requêtes SQL complexes, de procédures stockées et de fonctions pour des applications.</li>
										    <br>
										    <li class="check"><strong>Analyste de Données</strong> : Extraction, transformation et chargement (ETL) de données pour l'analyse et la création de rapports.</li>
										    <br>
										    <li class="check"><strong>Ingénieur de Données</strong> : Conception et construction de systèmes de gestion de données, y compris les entrepôts de données.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Business Intelligence (BI)</strong> : Utilisation de SQL Server Reporting Services (SSRS) et SQL Server Integration Services (SSIS) pour la création de rapports et l'intégration de données.</li>
										    <br>
										    <li class="check"><strong>Développeur d'Applications Back-end</strong> : Utilisation de SQL Server comme système de gestion de bases de données pour des applications web ou desktop.</li>
										    <br>
										    <li class="check"><strong>Consultant SQL Server</strong> : Expertise en SQL Server pour aider les entreprises dans la conception et la gestion de leurs bases de données.</li>
										    <br>
										    <li class="check"><strong>Formateur SQL Server</strong> : Enseignement des compétences SQL Server à d'autres professionnels.</li>
										    <br>
										    <li class="check"><strong>Freelance</strong> : Offrir des services de développement et d'administration de bases de données SQL Server.</li>
										</ul>
								</div>
								<!--  Fin Section30/ Débouché -->



								<!--  Section40/ Matériel -->
								<div class="tab-pane fade" id="Section40" role="tabpanel" aria-labelledby="Section40-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section40/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal3-->


<!-- Télésurveillance -->
<!-- Modal4 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop4" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Télésurveillance</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section13" class="nav-link active" id="section13-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section13" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section23" class="nav-link" id="section23-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section23" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section33" class="nav-link" id="section33-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section33" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section43" class="nav-link" id="section43-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section43" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section13/ Aperçus -->
								<div class="tab-pane fade show active" id="Section13" role="tabpanel" aria-labelledby="Section13-tab">
									<br>

									<!-- Aperçu Télésurveillance. -->

										<h3>
										    Objectifs de la Formation en Télésurveillance.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les principes fondamentaux de la télésurveillance :</strong> Acquérir une connaissance approfondie des concepts, des technologies et des réglementations liés à la télésurveillance des biens et des personnes.</li>
										    <li><strong>Maîtriser les systèmes et équipements de télésurveillance :</strong> Développer une expertise pratique dans l'installation, la configuration et l'utilisation des différents types de capteurs, de caméras, de systèmes d'alarme et de centres de surveillance.</li>
										    <li><strong>Interpréter les informations et les alertes :</strong> Apprendre à analyser les données et les signaux provenant des systèmes de télésurveillance pour identifier les incidents, les anomalies et les situations d'urgence.</li>
										    <li><strong>Appliquer les procédures de sécurité et d'intervention :</strong> Acquérir les compétences nécessaires pour réagir de manière appropriée aux alertes, en suivant les protocoles établis et en assurant la communication avec les services compétents.</li>
										    <li><strong>Utiliser les logiciels de gestion de la télésurveillance :</strong> Développer une compétence pratique dans l'utilisation des plateformes logicielles dédiées à la visualisation, à l'enregistrement et à la gestion des événements de télésurveillance.</li>
										    <li><strong>Assurer la maintenance et le dépannage des systèmes :</strong> Acquérir les connaissances de base pour effectuer la maintenance préventive et corrective des équipements de télésurveillance.</li>
										    <li><strong>Respecter la législation et l'éthique de la télésurveillance :</strong> Comprendre les aspects juridiques et éthiques liés à la collecte, au stockage et à l'utilisation des données de télésurveillance, en garantissant le respect de la vie privée et des libertés individuelles.</li>
										    <li><strong>S'adapter aux évolutions technologiques :</strong> Développer une capacité d'apprentissage continu pour suivre les nouvelles technologies et les meilleures pratiques dans le domaine de la télésurveillance.</li>
										</ol>
								</div>
								<!-- Fin Section13/ Aperçu -->



								<!--  Section23/ Programme -->
								<div class="tab-pane fade" id="Section23" role="tabpanel" aria-labelledby="Section23-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À LA TÉLÉSURVEILLANCE : CONCEPTS ET ENCADREMENT LÉGAL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> LES DIFFÉRENTS TYPES DE SYSTÈMES DE TÉLÉSURVEILLANCE (VIDÉO, ALARME, DÉTECTION)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INSTALLATION ET CONFIGURATION DES ÉQUIPEMENTS DE TÉLÉSURVEILLANCE (CAMÉRAS, CAPTEURS, CENTRALE D'ALARME)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> FONCTIONNEMENT DES CENTRES DE TÉLÉSURVEILLANCE : PROTOCOLES ET ORGANISATION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTERPRÉTATION DES IMAGES ET DES INFORMATIONS VIDÉO</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES ALARMES ET DES ALERTES : PROCÉDURES D'INTERVENTION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES LOGICIELS DE GESTION DE LA TÉLÉSURVEILLANCE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> MAINTENANCE ET DÉPANNAGE DES SYSTÈMES DE TÉLÉSURVEILLANCE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> COMMUNICATION ET COORDINATION AVEC LES FORCES DE L'ORDRE ET LES SERVICES D'URGENCE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS ÉTHIQUES ET RESPECT DE LA VIE PRIVÉE DANS LA TÉLÉSURVEILLANCE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SÉCURITÉ DES SYSTÈMES DE TÉLÉSURVEILLANCE (CYBERSÉCURITÉ)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : INSTALLATION ET CONFIGURATION D'UN SYSTÈME DE VIDÉOSURVEILLANCE SIMPLE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : SIMULATION DE GESTION D'UNE ALERTE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ÉTUDE DE CAS : ANALYSE D'INCIDENTS DE TÉLÉSURVEILLANCE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : CONCEPTION D'UN PLAN DE TÉLÉSURVEILLANCE</li>
									</ul>
								</div>
								<!-- Fin Section23/ Programme -->


								<!--  Section33/ Débouché -->
								<div class="tab-pane fade" id="Section33" role="tabpanel" aria-labelledby="Section33-tab">
									<br>
										<h3>Débouchés de la Formation en Télésurveillance</h3>
										<br>
										<ul>
										    <li class="check"><strong>Agent de Télésurveillance</strong> : Surveillance à distance des biens et des personnes, réception et traitement des alarmes.</li>
										    <br>
										    <li class="check"><strong>Installateur de Systèmes de Télésurveillance</strong> : Installation et configuration des équipements (caméras, alarmes, capteurs).</li>
										    <br>
										    <li class="check"><strong>Technicien de Maintenance en Télésurveillance</strong> : Maintenance préventive et corrective des systèmes.</li>
										    <br>
										    <li class="check"><strong>Responsable de Centre de Télésurveillance</strong> : Gestion et coordination des opérations d'un centre de surveillance.</li>
										    <br>
										    <li class="check"><strong>Superviseur d'Équipe de Télésurveillance</strong> : Encadrement des agents et gestion des plannings.</li>
										    <br>
										    <li class="check"><strong>Opérateur de Vidéosurveillance Urbaine</strong> : Surveillance des espaces publics via des réseaux de caméras.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Sécurité Électronique</strong> : Expertise dans les systèmes de sécurité intégrant la télésurveillance.</li>
										    <br>
										    <li class="check"><strong>Commercial en Solutions de Télésurveillance</strong> : Vente de systèmes et de services de télésurveillance.</li>
										    <br>
										    <li class="check"><strong>Formateur en Télésurveillance</strong> : Enseignement des techniques et des procédures de télésurveillance.</li>
										    <br>
										    <li class="check"><strong>Consultant en Sécurité et Télésurveillance</strong> : Fourniture de conseils et d'expertise pour la mise en place de systèmes.</li>
										    <br>
										    <li class="check"><strong>Agent d'Intervention sur Alarme</strong> : Déplacement sur site en cas de déclenchement d'alarme (selon la législation locale).</li>
										    <br>
										    <li class="check"><strong>Analyste d'Images de Vidéosurveillance</strong> : Analyse des enregistrements vidéo à des fins d'enquête ou de prévention.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Sécurité des Systèmes d'Information (SSI) en Télésurveillance</strong> : Protection des données et des systèmes contre les cyberattaques.</li>
										    <br>
										    <li class="check"><strong>Intégrateur de Systèmes de Sécurité</strong> : Association de différents systèmes de sécurité, y compris la télésurveillance.</li>
										    <br>
										    <li class="check"><strong>Freelance</strong> : Offre de services d'installation, de maintenance ou de conseil en télésurveillance.</li>
										</ul>
								</div>
								<!--  Fin Section33/ Débouché -->



								<!--  Section43/ Matériel -->
								<div class="tab-pane fade" id="Section43" role="tabpanel" aria-labelledby="Section43-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section43/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal4-->


<!-- Amazon Web Services -->
<!-- Modal5 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop5" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Amazon Web Services</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section14" class="nav-link active" id="section14-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section14" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section24" class="nav-link" id="section24-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section24" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section34" class="nav-link" id="section34-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section34" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section44" class="nav-link" id="section44-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section44" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section14/ Aperçus -->
								<div class="tab-pane fade show active" id="Section14" role="tabpanel" aria-labelledby="Section14-tab">
									<br>

									<!-- Aperçu Amazon Web Services. -->

										<h3>
										    Objectifs de la Formation en Amazon Web Services (AWS).
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les concepts fondamentaux du Cloud Computing et d'AWS :</strong> Acquérir une solide base dans les principes du cloud, les avantages d'AWS et la structure de sa plateforme.</li>
										    <li><strong>Naviguer et utiliser la console AWS :</strong> Développer une compétence pratique dans l'exploration et l'utilisation de l'interface de gestion AWS.</li>
										    <li><strong>Déployer et gérer des machines virtuelles avec Amazon EC2 :</strong> Apprendre à créer, configurer, gérer et dimensionner des instances EC2 pour différentes charges de travail.</li>
										    <li><strong>Stocker et gérer des données avec Amazon S3 et Amazon EBS :</strong> Acquérir les compétences nécessaires pour utiliser les services de stockage objet (S3) et de stockage bloc (EBS) d'AWS.</li>
										    <li><strong>Comprendre et configurer les réseaux avec Amazon VPC :</strong> Apprendre à créer et à gérer des réseaux virtuels isolés et sécurisés dans le cloud AWS.</li>
										    <li><strong>Déployer et gérer des bases de données avec Amazon RDS et Amazon DynamoDB :</strong> Acquérir les compétences pour utiliser les services de bases de données relationnelles (RDS) et NoSQL (DynamoDB) d'AWS.</li>
										    <li><strong>Assurer la sécurité et la conformité dans AWS :</strong> Comprendre et appliquer les meilleures pratiques de sécurité AWS, y compris IAM, les groupes de sécurité et les ACL.</li>
										    <li><strong>Surveiller et gérer les performances des applications avec Amazon CloudWatch :</strong> Apprendre à utiliser les outils de surveillance AWS pour suivre les performances et la santé des ressources.</li>
										    <li><strong>Automatiser l'infrastructure avec AWS CloudFormation :</strong> Acquérir les compétences pour définir et déployer l'infrastructure AWS sous forme de code.</li>
										    <li><strong>Comprendre les concepts de haute disponibilité et de tolérance aux pannes dans AWS :</strong> Apprendre à concevoir des architectures résilientes et disponibles.</li>
										    <li><strong>Explorer les services AWS pour le développement d'applications :</strong> Se familiariser avec des services comme AWS Lambda, Amazon API Gateway et Amazon ECS.</li>
										    <li><strong>Estimer et gérer les coûts AWS :</strong> Comprendre les modèles de tarification AWS et utiliser les outils de gestion des coûts.</li>
										</ol>
								</div>
								<!-- Fin Section14/ Aperçu -->



								<!--  Section24/ Programme -->
								<div class="tab-pane fade" id="Section24" role="tabpanel" aria-labelledby="Section24-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À AMAZON WEB SERVICES (AWS) ET AU CLOUD COMPUTING</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> NAVIGATION ET UTILISATION DE LA CONSOLE DE GESTION AWS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> COMPRENDRE ET UTILISER AMAZON EC2 (MACHINES VIRTUELLES DANS LE CLOUD)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> STOCKAGE DANS LE CLOUD AVEC AMAZON S3 (STOCKAGE D'OBJETS) ET AMAZON EBS (VOLUMES BLOCS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION ET GESTION DE RÉSEAUX VIRTUELS ISOLÉS AVEC AMAZON VPC</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉPLOIEMENT ET GESTION DE BASES DE DONNÉES AVEC AMAZON RDS (RELATIONNEL) ET AMAZON DYNAMODB (NOSQL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> MISE EN PLACE DE LA SÉCURITÉ ET DE LA CONFORMITÉ DANS AWS (IAM, GROUPES DE SÉCURITÉ, ACL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SURVEILLANCE ET GESTION DES PERFORMANCES AVEC AMAZON CLOUDWATCH</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> AUTOMATISATION DE L'INFRASTRUCTURE AVEC AWS CLOUDFORMATION (INFRASTRUCTURE AS CODE)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ARCHITECTURE HAUTEMENT DISPONIBLE ET TOLÉRANTE AUX PANNES SUR AWS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AUX SERVICES SERVERLESS AVEC AWS LAMBDA</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION ET GESTION D'APPLICATIONS AVEC AMAZON API GATEWAY ET AMAZON ECS/EKS (CONTENEURS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES COÛTS ET FACTURATION AWS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : DÉPLOIEMENT D'UNE APPLICATION WEB SIMPLE SUR EC2 ET S3</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION ET INTERROGATION D'UNE BASE DE DONNÉES RDS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : CONCEPTION D'UNE ARCHITECTURE AWS POUR UN SCÉNARIO DONNÉ</li>
									</ul>
								</div>
								<!-- Fin Section24/ Programme -->


								<!--  Section34/ Débouché -->
								<div class="tab-pane fade" id="Section34" role="tabpanel" aria-labelledby="Section34-tab">
									<br>
										<h3>Débouchés de la Formation en Amazon Web Services (AWS)</h3>
										<br>
										<ul>
										    <li class="check"><strong>Administrateur Cloud AWS</strong> : Gestion et maintenance de l'infrastructure et des services AWS.</li>
										    <br>
										    <li class="check"><strong>Architecte de Solutions AWS</strong> : Conception et planification d'architectures cloud sur AWS.</li>
										    <br>
										    <li class="check"><strong>Ingénieur DevOps AWS</strong> : Automatisation et gestion du cycle de vie des applications sur AWS.</li>
										    <br>
										    <li class="check"><strong>Développeur Cloud AWS</strong> : Développement et déploiement d'applications dans l'environnement AWS.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Sécurité Cloud AWS</strong> : Mise en place et gestion des mesures de sécurité sur la plateforme AWS.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Réseautage Cloud AWS</strong> : Conception et gestion des réseaux virtuels (VPC) sur AWS.</li>
										    <br>
										    <li class="check"><strong>Ingénieur de Données Cloud AWS</strong> : Conception et gestion des solutions de stockage et de traitement de données sur AWS.</li>
										    <br>
										    <li class="check"><strong>Analyste de Coûts AWS</strong> : Optimisation et gestion des dépenses liées à l'utilisation des services AWS.</li>
										    <br>
										    <li class="check"><strong>Consultant AWS</strong> : Fourniture d'expertise et de conseils sur l'utilisation des services AWS.</li>
										    <br>
										    <li class="check"><strong>Formateur AWS</strong> : Enseignement des concepts et des compétences liés à AWS.</li>
										    <br>
										    <li class="check"><strong>Architecte de Solutions Serverless AWS</strong> : Conception et développement d'applications sans serveur sur AWS Lambda et d'autres services.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Conteneurisation AWS (Docker, Kubernetes sur AWS)</strong> : Gestion et orchestration des conteneurs sur AWS.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Migration Cloud AWS</strong> : Planification et exécution de la migration d'infrastructures vers AWS.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Conformité Cloud AWS</strong> : Assurer la conformité aux réglementations et aux normes de sécurité sur AWS.</li>
										    <br>
										    <li class="check"><strong>Freelance AWS</strong> : Offre de services d'expertise AWS à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section34/ Débouché -->



								<!--  Section44/ Matériel -->
								<div class="tab-pane fade" id="Section44" role="tabpanel" aria-labelledby="Section44-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section44/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!-- end Modal5 -->


<!-- Administration des Bases de Données -->
<!-- Modal6 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop6" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Administration des Bases de Données</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section15" class="nav-link active" id="section15-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section15" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section25" class="nav-link" id="section25-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section25" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section35" class="nav-link" id="section35-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section35" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section45" class="nav-link" id="section45-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section45" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section15/ Aperçus -->
								<div class="tab-pane fade show active" id="Section15" role="tabpanel" aria-labelledby="Section15-tab">
									<br>

									<!-- Aperçu Administration des Bases de Données. -->

										<h3>
										    Objectifs de la Formation en Administration des Bases de Données.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les concepts fondamentaux des bases de données :</strong> Acquérir une solide connaissance des modèles de données (relationnel, NoSQL), des systèmes de gestion de bases de données (SGBD) et de leur architecture.</li>
										    <li><strong>Maîtriser le langage SQL :</strong> Développer une expertise dans l'écriture de requêtes SQL pour manipuler, interroger et gérer les données.</li>
										    <li><strong>Concevoir et modéliser des bases de données :</strong> Apprendre à créer des schémas de bases de données efficaces et normalisés en fonction des besoins métiers.</li>
										    <li><strong>Installer et configurer un SGBD :</strong> Acquérir les compétences nécessaires pour installer, configurer et paramétrer différents SGBD (MySQL, PostgreSQL, SQL Server, Oracle, etc.).</li>
										    <li><strong>Gérer la sécurité des bases de données :</strong> Apprendre à mettre en place des mécanismes d'authentification, d'autorisation et d'audit pour protéger les données.</li>
										    <li><strong>Assurer la sauvegarde et la restauration des bases de données :</strong> Maîtriser les stratégies et les outils de sauvegarde et de restauration pour garantir la disponibilité des données en cas d'incident.</li>
										    <li><strong>Optimiser les performances des bases de données :</strong> Acquérir les techniques d'indexation, de tuning des requêtes et de configuration des SGBD pour améliorer la réactivité des applications.</li>
										    <li><strong>Gérer les utilisateurs et les droits d'accès :</strong> Apprendre à créer, modifier et supprimer des comptes utilisateurs et à attribuer les permissions appropriées.</li>
										    <li><strong>Surveiller et diagnostiquer les problèmes :</strong> Acquérir les compétences pour utiliser les outils de monitoring des SGBD et identifier les causes des problèmes de performance ou de disponibilité.</li>
										    <li><strong>Comprendre les concepts de haute disponibilité et de réplication :</strong> Apprendre à mettre en place des architectures de bases de données tolérantes aux pannes et capables de supporter une charge importante.</li>
										    <li><strong>Se familiariser avec les outils d'administration des SGBD :</strong> Acquérir une compétence pratique dans l'utilisation des interfaces graphiques et des lignes de commande des différents SGBD.</li>
										    <li><strong>Comprendre les aspects de la migration et de la mise à niveau des bases de données :</strong> Apprendre les procédures pour migrer des données entre différents systèmes et mettre à niveau les versions des SGBD.</li>
										</ol>
								</div>
								<!-- Fin Section15/ Aperçu -->



								<!--  Section25/ Programme -->
								<div class="tab-pane fade" id="Section25" role="tabpanel" aria-labelledby="Section25-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AUX BASES DE DONNÉES ET AUX SGBD</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CONCEPTION ET MODÉLISATION DES BASES DE DONNÉES (MODÈLE ENTITÉ-ASSOCIATION, MODÈLE RELATIONNEL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> LANGAGE SQL : REQUÊTES DE BASE (SELECT, INSERT, UPDATE, DELETE)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> LANGAGE SQL : REQUÊTES AVANCÉES (JOINTURES, SOUS-REQUÊTES, FONCTIONS D'AGRÉGATION)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ADMINISTRATION DES UTILISATEURS ET GESTION DES DROITS D'ACCÈS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INSTALLATION ET CONFIGURATION D'UN SGBD (EXEMPLE : MYSQL, POSTGRESQL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SAUVEGARDE ET RESTAURATION DES BASES DE DONNÉES : STRATÉGIES ET OUTILS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INDEXATION ET OPTIMISATION DES PERFORMANCES DES REQUÊTES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES TRANSACTIONS ET DE LA CONCURRENCE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SÉCURITÉ DES BASES DE DONNÉES : AUTHENTIFICATION, AUTORISATION, AUDIT</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SURVEILLANCE ET DIAGNOSTIC DES BASES DE DONNÉES (MONITORING ET LOGS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À LA HAUTE DISPONIBILITÉ ET À LA RÉPLICATION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AUX BASES DE DONNÉES NOSQL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CONCEPTION ET CRÉATION D'UNE BASE DE DONNÉES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : MISE EN PLACE D'UNE STRATÉGIE DE SAUVEGARDE ET DE RESTAURATION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : ADMINISTRATION D'UN SCÉNARIO DE BASE DE DONNÉES COMPLEXE</li>
									</ul>
								</div>
								<!-- Fin Section25/ Programme -->


								<!--  Section35/ Débouché -->
								<div class="tab-pane fade" id="Section35" role="tabpanel" aria-labelledby="Section35-tab">
									<br>
										<h3>Débouchés de la Formation en Administration des Bases de Données</h3>
										<br>
										<ul>
										    <li class="check"><strong>Administrateur de Bases de Données (DBA)</strong> : Installation, configuration, maintenance et optimisation des systèmes de gestion de bases de données.</li>
										    <br>
										    <li class="check"><strong>Analyste de Bases de Données</strong> : Conception, développement et mise en œuvre de bases de données en fonction des besoins de l'entreprise.</li>
										    <br>
										    <li class="check"><strong>Ingénieur de Données</strong> : Conception et construction de systèmes de gestion et de stockage de données, y compris les entrepôts de données.</li>
										    <br>
										    <li class="check"><strong>Architecte de Bases de Données</strong> : Planification et conception de l'architecture des systèmes de bases de données pour répondre aux exigences de performance et de sécurité.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Performance de Bases de Données</strong> : Identification et résolution des problèmes de performance des bases de données, optimisation des requêtes et des configurations.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Sécurité des Bases de Données</strong> : Mise en place et gestion des mesures de sécurité pour protéger les données contre les accès non autorisés et les pertes.</li>
										    <br>
										    <li class="check"><strong>Administrateur de Systèmes (avec spécialisation en bases de données)</strong> : Gestion de l'infrastructure serveur hébergeant les bases de données.</li>
										    <br>
										    <li class="check"><strong>Développeur de Bases de Données</strong> : Écriture de procédures stockées, de fonctions et d'autres objets de base de données pour supporter les applications.</li>
										    <br>
										    <li class="check"><strong>Consultant en Bases de Données</strong> : Fourniture d'expertise et de conseils aux entreprises sur la gestion et l'optimisation de leurs bases de données.</li>
										    <br>
										    <li class="check"><strong>Formateur en Bases de Données</strong> : Enseignement des concepts et des techniques d'administration des bases de données.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Migration de Données</strong> : Planification et exécution des migrations de données entre différents systèmes.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Réplication et Haute Disponibilité</strong> : Mise en place de solutions pour assurer la disponibilité et la continuité des opérations des bases de données.</li>
										    <br>
										    <li class="check"><strong>Administrateur de Bases de Données Cloud</strong> : Gestion des services de bases de données offerts par les fournisseurs de cloud (AWS RDS, Azure SQL Database, Google Cloud SQL, etc.).</li>
										    <br>
										    <li class="check"><strong>Administrateur de Bases de Données NoSQL</strong> : Gestion des systèmes de bases de données non relationnelles (MongoDB, Cassandra, etc.).</li>
										    <br>
										    <li class="check"><strong>Freelance DBA</strong> : Offre de services d'administration de bases de données à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section35/ Débouché -->



								<!--  Section45/ Matériel -->
								<div class="tab-pane fade" id="Section45" role="tabpanel" aria-labelledby="Section45-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section45/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal6-->


<!-- Azure Cloud Computing -->
<!-- Modal7 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop7" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Azure Cloud Computing</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section16" class="nav-link active" id="section16-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section16" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section26" class="nav-link" id="section26-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section26" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section36" class="nav-link" id="section36-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section36" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section46" class="nav-link" id="section46-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section46" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section16/ Aperçus -->
								<div class="tab-pane fade show active" id="Section16" role="tabpanel" aria-labelledby="Section16-tab">
									<br>

									<!-- Aperçu Azure Cloud Computing. -->

										<h3>
										    Objectifs de la Formation en Azure Cloud Computing.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les concepts fondamentaux du Cloud Computing et d'Azure :</strong> Acquérir une solide base dans les principes du cloud, les avantages d'Azure et la structure de sa plateforme.</li>
										    <li><strong>Naviguer et utiliser le portail Azure :</strong> Développer une compétence pratique dans l'exploration et l'utilisation de l'interface de gestion Azure.</li>
										    <li><strong>Déployer et gérer des machines virtuelles avec Azure Virtual Machines :</strong> Apprendre à créer, configurer, gérer et dimensionner des machines virtuelles Azure pour différentes charges de travail.</li>
										    <li><strong>Stocker et gérer des données avec Azure Storage :</strong> Acquérir les compétences nécessaires pour utiliser les différents services de stockage Azure (Blob Storage, File Storage, Queue Storage, Table Storage).</li>
										    <li><strong>Comprendre et configurer les réseaux virtuels avec Azure Virtual Network :</strong> Apprendre à créer et à gérer des réseaux virtuels isolés et sécurisés dans le cloud Azure.</li>
										    <li><strong>Déployer et gérer des bases de données avec Azure SQL Database et Azure Cosmos DB :</strong> Acquérir les compétences pour utiliser les services de bases de données relationnelles (SQL Database) et NoSQL (Cosmos DB) d'Azure.</li>
										    <li><strong>Assurer la sécurité et la conformité dans Azure :</strong> Comprendre et appliquer les meilleures pratiques de sécurité Azure, y compris Azure Active Directory, les groupes de sécurité réseau et Azure Policy.</li>
										    <li><strong>Surveiller et gérer les performances des applications avec Azure Monitor :</strong> Apprendre à utiliser les outils de surveillance Azure pour suivre les performances et la santé des ressources.</li>
										    <li><strong>Automatiser l'infrastructure avec Azure Resource Manager (ARM) :</strong> Acquérir les compétences pour définir et déployer l'infrastructure Azure sous forme de code (ARM templates).</li>
										    <li><strong>Comprendre les concepts de haute disponibilité et de reprise d'activité dans Azure :</strong> Apprendre à concevoir des architectures résilientes et disponibles.</li>
										    <li><strong>Explorer les services Azure pour le développement d'applications :</strong> Se familiariser avec des services comme Azure Functions, Azure App Service et Azure Container Instances.</li>
										    <li><strong>Estimer et gérer les coûts Azure :</strong> Comprendre les modèles de tarification Azure et utiliser les outils de gestion des coûts (Azure Cost Management).</li>
										</ol>
								</div>
								<!-- Fin Section16/ Aperçu -->



								<!--  Section26/ Programme -->
								<div class="tab-pane fade" id="Section26" role="tabpanel" aria-labelledby="Section26-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À AZURE ET AUX CONCEPTS DU CLOUD COMPUTING</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> NAVIGATION ET UTILISATION DU PORTAIL AZURE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION ET GESTION DE MACHINES VIRTUELLES AZURE (VIRTUAL MACHINES)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DU STOCKAGE AVEC AZURE STORAGE (BLOB, FILES, QUEUES, TABLES)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CONFIGURATION ET GESTION DES RÉSEAUX VIRTUELS AZURE (VIRTUAL NETWORK)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉPLOIEMENT ET GESTION DES BASES DE DONNÉES AZURE (SQL DATABASE, COSMOS DB)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> MISE EN PLACE DE LA SÉCURITÉ ET DE LA CONFORMITÉ SUR AZURE (AZURE AD, NSG, AZURE POLICY)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SURVEILLANCE ET DIAGNOSTIC AVEC AZURE MONITOR ET AZURE LOG ANALYTICS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> AUTOMATISATION DE L'INFRASTRUCTURE AVEC AZURE RESOURCE MANAGER (ARM TEMPLATES)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> MISE EN PLACE DE LA HAUTE DISPONIBILITÉ ET DE LA REPRISE D'ACTIVITÉ SUR AZURE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AUX SERVICES SERVERLESS AVEC AZURE FUNCTIONS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉPLOIEMENT ET GESTION D'APPLICATIONS AVEC AZURE APP SERVICE ET AZURE CONTAINER INSTANCES (ACI/AKS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES COÛTS ET FACTURATION AZURE (AZURE COST MANAGEMENT)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : DÉPLOIEMENT D'UNE MACHINE VIRTUELLE ET D'UN SERVICE WEB SUR AZURE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION ET INTERROGATION D'UNE BASE DE DONNÉES AZURE SQL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : CONCEPTION D'UNE ARCHITECTURE AZURE POUR UN SCÉNARIO DONNÉ</li>
									</ul>
								</div>
								<!-- Fin Section26/ Programme -->


								<!--  Section36/ Débouché -->
								<div class="tab-pane fade" id="Section36" role="tabpanel" aria-labelledby="Section36-tab">
									<br>
										<h3>Débouchés de la Formation en Azure Cloud Computing</h3>
										<br>
										<ul>
										    <li class="check"><strong>Administrateur Azure</strong> : Gestion et maintenance de l'infrastructure et des services sur la plateforme Azure.</li>
										    <br>
										    <li class="check"><strong>Architecte de Solutions Azure</strong> : Conception et planification d'architectures cloud robustes et évolutives sur Azure.</li>
										    <br>
										    <li class="check"><strong>Ingénieur DevOps Azure</strong> : Automatisation des processus de développement et de déploiement sur Azure.</li>
										    <br>
										    <li class="check"><strong>Développeur Azure</strong> : Création et déploiement d'applications cloud natives et hybrides sur Azure.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Sécurité Azure</strong> : Mise en œuvre et gestion des stratégies de sécurité pour les environnements Azure.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Réseautage Azure</strong> : Conception et gestion des réseaux virtuels et de la connectivité sur Azure.</li>
										    <br>
										    <li class="check"><strong>Ingénieur de Données Azure</strong> : Conception et gestion des solutions de stockage et d'analyse de données sur Azure.</li>
										    <br>
										    <li class="check"><strong>Analyste de Coûts Azure</strong> : Surveillance, optimisation et gestion des dépenses liées aux services Azure.</li>
										    <br>
										    <li class="check"><strong>Consultant Azure</strong> : Fourniture d'expertise et de conseils aux entreprises pour l'adoption et l'optimisation d'Azure.</li>
										    <br>
										    <li class="check"><strong>Formateur Azure</strong> : Enseignement des concepts et des compétences pratiques liés à la plateforme Azure.</li>
										    <br>
										    <li class="check"><strong>Architecte de Solutions Serverless Azure</strong> : Conception et développement d'applications sans serveur à l'aide d'Azure Functions et d'autres services.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Conteneurisation Azure (Docker, Kubernetes sur AKS)</strong> : Gestion et orchestration des applications conteneurisées sur Azure.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Migration Cloud Azure</strong> : Planification et exécution de la migration d'infrastructures et d'applications vers Azure.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Conformité Cloud Azure</strong> : Assurer l'adhérence aux réglementations et aux normes de conformité dans l'environnement Azure.</li>
										    <br>
										    <li class="check"><strong>Freelance Azure</strong> : Offre de services d'expertise Azure à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section36/ Débouché -->



								<!--  Section46/ Matériel -->
								<div class="tab-pane fade" id="Section46" role="tabpanel" aria-labelledby="Section46-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section46/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal7-->

<!-- Cyber Sécurité -->
<!-- Modal8 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop8" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Cyber Sécurité</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section17" class="nav-link active" id="section17-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section17" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section27" class="nav-link" id="section27-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section27" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section37" class="nav-link" id="section37-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section37" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section47" class="nav-link" id="section47-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section47" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section17/ Aperçus -->
								<div class="tab-pane fade show active" id="Section17" role="tabpanel" aria-labelledby="Section17-tab">
									<br>

									<!-- Aperçu Cyber Sécurité -->

										<h3>
										    Objectifs de la Formation en Cyber Sécurité.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les concepts fondamentaux de la cyber sécurité :</strong> Acquérir une solide base dans les principes de la sécurité de l'information, les menaces, les vulnérabilités et les risques cyber.</li>
										    <li><strong>Identifier et analyser les menaces et les vulnérabilités :</strong> Développer la capacité à reconnaître les différentes formes d'attaques (malware, phishing, DDoS, etc.) et à évaluer les faiblesses des systèmes.</li>
										    <li><strong>Mettre en œuvre des mesures de sécurité préventives :</strong> Apprendre à configurer et à gérer des pare-feu, des systèmes de détection d'intrusion (IDS/IPS), des antivirus et d'autres outils de protection.</li>
										    <li><strong>Sécuriser les réseaux et les systèmes :</strong> Acquérir les compétences pour protéger les infrastructures réseau, les serveurs, les postes de travail et les appareils mobiles.</li>
										    <li><strong>Protéger les données et la vie privée :</strong> Apprendre les techniques de chiffrement, de gestion des accès et de conformité aux réglementations sur la protection des données.</li>
										    <li><strong>Répondre aux incidents de sécurité :</strong> Développer la capacité à identifier, contenir, éradiquer et récupérer suite à une cyberattaque.</li>
										    <li><strong>Effectuer des audits et des tests de sécurité :</strong> Acquérir les compétences pour évaluer la sécurité des systèmes à travers des tests d'intrusion et des analyses de vulnérabilités.</li>
										    <li><strong>Comprendre la législation et l'éthique de la cyber sécurité :</strong> Connaître les lois et les réglementations en vigueur et adopter une conduite éthique dans le domaine de la sécurité informatique.</li>
										    <li><strong>Utiliser les outils de cyber sécurité :</strong> Acquérir une compétence pratique dans l'utilisation des logiciels et des plateformes dédiés à la sécurité informatique.</li>
										    <li><strong>Développer une culture de la sécurité :</strong> Apprendre à sensibiliser les utilisateurs aux bonnes pratiques en matière de cyber sécurité.</li>
										    <li><strong>Se préparer aux évolutions des menaces :</strong> Développer une capacité d'apprentissage continu pour suivre les nouvelles tendances et les techniques d'attaque émergentes.</li>
										</ol>
								</div>
								<!-- Fin Section17/ Aperçu -->



								<!--  Section27/ Programme -->
								<div class="tab-pane fade" id="Section27" role="tabpanel" aria-labelledby="Section27-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À LA CYBER SÉCURITÉ : CONCEPTS ET ENJEUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> LES DIFFÉRENTS TYPES DE MENACES ET D'ATTAQUES CYBER (MALWARE, PHISHING, DDOS, ETC.)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SÉCURITÉ DES SYSTÈMES D'EXPLOITATION (WINDOWS, LINUX)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SÉCURITÉ DES RÉSEAUX (FIREWALLS, IDS/IPS, VPN)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRYPTOGRAPHIE ET PROTECTION DES DONNÉES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SÉCURITÉ DES APPLICATIONS WEB</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES IDENTITÉS ET DES ACCÈS (IAM)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> RÉPONSE AUX INCIDENTS DE SÉCURITÉ</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> AUDIT ET TESTS D'INTRUSION (PENTESTING)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ANALYSE FORENSIQUE NUMÉRIQUE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS LÉGAUX ET ÉTHIQUES DE LA CYBER SÉCURITÉ</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> OUTILS ET TECHNIQUES DE VEILLE EN CYBER SÉCURITÉ</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CONFIGURATION D'UN FIREWALL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : ANALYSE D'UN SCÉNARIO D'ATTAQUE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : MISE EN PLACE D'UNE POLITIQUE DE SÉCURITÉ POUR UNE ENTREPRISE</li>
									</ul>
								</div>
								<!-- Fin Section27/ Programme -->


								<!--  Section37/ Débouché -->
								<div class="tab-pane fade" id="Section37" role="tabpanel" aria-labelledby="Section37-tab">
									<br>
										<h3>Débouchés de la Formation en Cyber Sécurité</h3>
										<br>
										<ul>
										    <li class="check"><strong>Analyste en Cyber Sécurité</strong> : Identification, analyse et réponse aux menaces et incidents de sécurité.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Sécurité des Réseaux</strong> : Conception, mise en œuvre et maintenance des infrastructures réseau sécurisées.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Sécurité des Systèmes d'Information</strong> : Protection des systèmes, des applications et des données de l'entreprise.</li>
										    <br>
										    <li class="check"><strong>Testeur d'Intrusion (Pentester)</strong> : Évaluation de la sécurité des systèmes par des simulations d'attaques.</li>
										    <br>
										    <li class="check"><strong>Analyste Forensique Numérique</strong> : Investigation des incidents de sécurité pour identifier les causes et les responsables.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Sécurité des Systèmes d'Information (RSSI)</strong> : Définition et mise en œuvre de la politique de sécurité de l'entreprise.</li>
										    <br>
										    <li class="check"><strong>Architecte en Sécurité</strong> : Conception d'architectures de sécurité robustes pour les systèmes et les réseaux.</li>
										    <br>
										    <li class="check"><strong>Consultant en Cyber Sécurité</strong> : Fourniture d'expertise et de conseils aux entreprises sur les questions de sécurité.</li>
										    <br>
										    <li class="check"><strong>Auditeur en Sécurité Informatique</strong> : Évaluation de la conformité des systèmes de sécurité aux normes et aux réglementations.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Sécurité Cloud</strong> : Protection des environnements cloud (AWS, Azure, GCP).</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Sécurité des Applications</strong> : Sécurisation des applications web et mobiles dès leur développement.</li>
										    <br>
										    <li class="check"><strong>Analyste SOC (Security Operations Center)</strong> : Surveillance en temps réel des événements de sécurité et réponse aux alertes.</li>
										    <br>
										    <li class="check"><strong>Formateur en Cyber Sécurité</strong> : Enseignement des concepts et des techniques de sécurité informatique.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Continuité d'Activité et de la Reprise après Sinistre</strong> : Planification et mise en œuvre des mesures pour assurer la disponibilité des systèmes en cas d'incident majeur.</li>
										    <br>
										    <li class="check"><strong>Freelance en Cyber Sécurité</strong> : Offre de services d'expertise en sécurité informatique à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section37/ Débouché -->



								<!--  Section47/ Matériel -->
								<div class="tab-pane fade" id="Section47" role="tabpanel" aria-labelledby="Section47-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section47/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal8-->

<!-- IBM Guardium -->
<!-- Modal9 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop9" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en IBM Guardium</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section18" class="nav-link active" id="section18-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section18" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section28" class="nav-link" id="section28-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section28" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section38" class="nav-link" id="section38-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section38" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section48" class="nav-link" id="section48-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section48" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section18/ Aperçus -->
								<div class="tab-pane fade show active" id="Section18" role="tabpanel" aria-labelledby="Section18-tab">
									<br>

									<!-- Aperçu IBM Guardium -->
									<h3>
									    Objectifs de la Formation en IBM Guardium.
									</h3>
									<p>
									    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
									    apprenants de :
									</p>
									<ol style="background: #e9ecef;">
									    <li><strong>Comprendre l'architecture et les composants d'IBM Guardium :</strong> Acquérir une connaissance approfondie de l'architecture de Guardium, de ses différents modules et de leur interaction.</li>
									    <li><strong>Maîtriser l'installation et la configuration d'IBM Guardium :</strong> Développer une expertise pratique dans le déploiement, la configuration initiale et le paramétrage des collecteurs, des agrégateurs et du gestionnaire central Guardium.</li>
									    <li><strong>Définir et mettre en œuvre des politiques de sécurité des données :</strong> Apprendre à créer et à appliquer des règles de sécurité pour la surveillance, le blocage et l'alerte des activités de base de données.</li>
									    <li><strong>Surveiller l'activité des bases de données en temps réel :</strong> Acquérir les compétences pour configurer et analyser les rapports d'activité en temps réel afin de détecter les menaces et les comportements suspects.</li>
									    <li><strong>Effectuer des audits de conformité réglementaire :</strong> Apprendre à utiliser Guardium pour générer des rapports d'audit conformes aux différentes réglementations (GDPR, HIPAA, PCI DSS, etc.).</li>
									    <li><strong>Gérer les alertes et les incidents de sécurité des données :</strong> Développer la capacité à configurer les alertes, à enquêter sur les incidents et à prendre les mesures correctives appropriées.</li>
									    <li><strong>Utiliser les outils d'analyse et de reporting de Guardium :</strong> Acquérir une compétence pratique dans la création de rapports personnalisés, l'analyse des tendances et l'identification des risques potentiels.</li>
									    <li><strong>Configurer et gérer le masquage et le chiffrement des données :</strong> Apprendre à utiliser les fonctionnalités de Guardium pour masquer les données sensibles à des fins de non-production et à gérer le chiffrement des données au repos et en transit.</li>
									    <li><strong>Intégrer Guardium avec d'autres solutions de sécurité :</strong> Comprendre comment intégrer Guardium avec des systèmes SIEM, des outils de gestion des vulnérabilités et d'autres solutions de sécurité.</li>
									    <li><strong>Optimiser les performances d'IBM Guardium :</strong> Acquérir les connaissances nécessaires pour tuner et maintenir les performances du système Guardium.</li>
									    <li><strong>Gérer les utilisateurs et les rôles dans Guardium :</strong> Apprendre à créer, modifier et gérer les comptes utilisateurs et les rôles avec les permissions appropriées.</li>
									    <li><strong>Diagnostiquer et résoudre les problèmes courants d'IBM Guardium :</strong> Acquérir les compétences de base pour identifier et résoudre les problèmes techniques liés au fonctionnement de Guardium.</li>
									</ol>
								</div>
								<!-- Fin Section18/ Aperçu -->



								<!--  Section28/ Programme -->
								<div class="tab-pane fade" id="Section28" role="tabpanel" aria-labelledby="Section28-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À IBM GUARDIUM : ARCHITECTURE ET CONCEPTS CLÉS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INSTALLATION ET CONFIGURATION DES COMPOSANTS GUARDIUM (COLLECTEURS, AGRÉGATEURS, GESTIONNAIRE CENTRAL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉFINITION ET APPLICATION DES POLITIQUES DE SÉCURITÉ DES DONNÉES (RÈGLES DE SURVEILLANCE, D'ALERTE ET DE BLOCAGE)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CONFIGURATION DE LA SURVEILLANCE EN TEMPS RÉEL DE L'ACTIVITÉ DES BASES DE DONNÉES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GÉNÉRATION ET ANALYSE DES RAPPORTS D'AUDIT POUR LA CONFORMITÉ RÉGLEMENTAIRE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES ALERTES DE SÉCURITÉ ET ENQUÊTE SUR LES INCIDENTS DE DONNÉES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION ET PERSONNALISATION DES RAPPORTS D'ANALYSE ET DE RISQUES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CONFIGURATION ET GESTION DU MASQUAGE ET DU CHIFFREMENT DES DONNÉES SENSIBLES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTÉGRATION D'IBM GUARDIUM AVEC D'AUTRES SOLUTIONS DE SÉCURITÉ (SIEM, GESTION DES VULNÉRABILITÉS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> OPTIMISATION DES PERFORMANCES DU SYSTÈME IBM GUARDIUM</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES UTILISATEURS ET DES RÔLES DANS IBM GUARDIUM</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DIAGNOSTIC ET RÉSOLUTION DES PROBLÈMES COURANTS D'IBM GUARDIUM</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CONFIGURATION D'UNE POLITIQUE DE SURVEILLANCE SIMPLE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : GÉNÉRATION ET ANALYSE D'UN RAPPORT D'AUDIT</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : MISE EN PLACE D'UNE SOLUTION IBM GUARDIUM POUR UN SCÉNARIO DONNÉ</li>
									</ul>
								</div>
								<!-- Fin Section28/ Programme -->


								<!--  Section38/ Débouché -->
								<div class="tab-pane fade" id="Section38" role="tabpanel" aria-labelledby="Section38-tab">
									<br>
										<h3>Débouchés de la Formation en IBM Guardium</h3>
										<br>
										<ul>
										    <li class="check"><strong>Administrateur IBM Guardium</strong> : Installation, configuration, gestion et maintenance des systèmes IBM Guardium.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Sécurité des Bases de Données avec IBM Guardium</strong> : Mise en œuvre de politiques de sécurité et surveillance de l'activité des bases de données.</li>
										    <br>
										    <li class="check"><strong>Analyste de Conformité avec IBM Guardium</strong> : Génération de rapports d'audit pour répondre aux exigences réglementaires.</li>
										    <br>
										    <li class="check"><strong>Ingénieur en Intégration IBM Guardium</strong> : Intégration de Guardium avec d'autres solutions de sécurité et systèmes d'entreprise.</li>
										    <br>
										    <li class="check"><strong>Consultant IBM Guardium</strong> : Fourniture d'expertise et de conseils sur l'implémentation et l'optimisation d'IBM Guardium.</li>
										    <br>
										    <li class="check"><strong>Analyste de Risques et Vulnérabilités des Données avec IBM Guardium</strong> : Identification et évaluation des risques liés aux données.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Masquage et Chiffrement des Données avec IBM Guardium</strong> : Mise en œuvre de techniques de protection des données sensibles.</li>
										    <br>
										    <li class="check"><strong>Formateur IBM Guardium</strong> : Enseignement des fonctionnalités et de l'utilisation d'IBM Guardium.</li>
										    <br>
										    <li class="check"><strong>Architecte de Solutions de Sécurité des Données avec IBM Guardium</strong> : Conception d'architectures de sécurité des données intégrant IBM Guardium.</li>
										    <br>
										    <li class="check"><strong>Analyste de Logs de Sécurité IBM Guardium</strong> : Analyse des logs pour détecter les activités suspectes et les incidents de sécurité.</li>
										</ul>
								</div>
								<!--  Fin Section38/ Débouché -->



								<!--  Section48/ Matériel -->
								<div class="tab-pane fade" id="Section48" role="tabpanel" aria-labelledby="Section48-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section48/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal9-->


<!-- Community manager -->
<!-- Modal10 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop10" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Community manager</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section19" class="nav-link active" id="section19-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section19" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section29" class="nav-link" id="section29-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section29" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section39" class="nav-link" id="section39-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section39" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section49" class="nav-link" id="section49-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section49" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section19/ Aperçus -->
								<div class="tab-pane fade show active" id="Section19" role="tabpanel" aria-labelledby="Section19-tab">
									<br>

									<!-- Aperçu Community manager -->

										<h3>
										    Objectifs de la Formation en Community Management.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les fondamentaux du Community Management :</strong> Acquérir une solide connaissance des rôles, des responsabilités et des meilleures pratiques du community manager.</li>
										    <li><strong>Définir et mettre en œuvre une stratégie de médias sociaux :</strong> Apprendre à analyser les audiences, à choisir les plateformes appropriées et à établir des objectifs clairs.</li>
										    <li><strong>Créer du contenu engageant et adapté aux différentes plateformes :</strong> Développer des compétences en rédaction, en création visuelle et en adaptation du contenu aux spécificités de chaque réseau social.</li>
										    <li><strong>Animer et modérer une communauté en ligne :</strong> Acquérir les techniques pour interagir avec les membres, répondre aux questions, gérer les conflits et encourager la participation.</li>
										    <li><strong>Développer et gérer une identité de marque en ligne :</strong> Apprendre à communiquer les valeurs de la marque, à maintenir une cohérence visuelle et éditoriale, et à renforcer la notoriété.</li>
										    <li><strong>Utiliser les outils de gestion et d'analyse des médias sociaux :</strong> Acquérir une compétence pratique dans l'utilisation des plateformes de planification, de publication et de suivi des performances.</li>
										    <li><strong>Mettre en place des campagnes de communication et de marketing sur les réseaux sociaux :</strong> Apprendre à définir des objectifs de campagne, à cibler les audiences et à mesurer les résultats.</li>
										    <li><strong>Gérer la relation client et le service après-vente via les médias sociaux :</strong> Développer les compétences pour répondre aux demandes, résoudre les problèmes et fidéliser la clientèle.</li>
										    <li><strong>Surveiller et analyser la réputation en ligne :</strong> Apprendre à identifier les mentions de la marque, à évaluer le sentiment des internautes et à gérer les crises potentielles.</li>
										    <li><strong>Comprendre les aspects juridiques et éthiques des médias sociaux :</strong> Connaître les réglementations en matière de protection des données, de droits d'auteur et de communication en ligne.</li>
										    <li><strong>Se tenir informé des évolutions et des tendances des médias sociaux :</strong> Développer une veille constante sur les nouvelles plateformes, les fonctionnalités émergentes et les meilleures pratiques.</li>
										</ol>
								</div>
								<!-- Fin Section19/ Aperçu -->



								<!--  Section29/ Programme -->
								<div class="tab-pane fade" id="Section29" role="tabpanel" aria-labelledby="Section29-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AU COMMUNITY MANAGEMENT : RÔLES ET ENJEUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉFINITION ET ÉLABORATION D'UNE STRATÉGIE DE MÉDIAS SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION DE CONTENU ENGAGEANT POUR LES DIFFÉRENTES PLATEFORMES (TEXTE, IMAGE, VIDÉO)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ANIMATION ET MODÉRATION DE COMMUNAUTÉS EN LIGNE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> DÉVELOPPEMENT ET GESTION DE L'IDENTITÉ DE MARQUE SUR LES RÉSEAUX SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES OUTILS DE GESTION ET D'ANALYSE DES MÉDIAS SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> MISE EN PLACE DE CAMPAGNES DE COMMUNICATION ET DE MARKETING SUR LES RÉSEAUX SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DE LA RELATION CLIENT ET DU SAV VIA LES MÉDIAS SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SURVEILLANCE DE LA RÉPUTATION EN LIGNE ET GESTION DE CRISE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS JURIDIQUES ET ÉTHIQUES DES MÉDIAS SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ANALYSE DES PERFORMANCES ET REPORTING</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION D'UN CALENDRIER ÉDITORIAL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : ANIMATION D'UNE COMMUNAUTÉ FICTIVE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : MISE EN PLACE D'UNE CAMPAGNE PUBLICITAIRE SIMPLE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : ÉLABORATION D'UNE STRATÉGIE DE COMMUNITY MANAGEMENT COMPLÈTE</li>
									</ul>
								</div>
								<!-- Fin Section29/ Programme -->


								<!--  Section39/ Débouché -->
								<div class="tab-pane fade" id="Section39" role="tabpanel" aria-labelledby="Section39-tab">
									<br>
										<h3>Débouchés de la Formation en Community Management</h3>
										<br>
										<ul>
										    <li class="check"><strong>Community Manager</strong> : Gestion et animation des communautés en ligne pour une marque ou une organisation.</li>
										    <br>
										    <li class="check"><strong>Social Media Manager</strong> : Élaboration et mise en œuvre de la stratégie de médias sociaux globale.</li>
										    <br>
										    <li class="check"><strong>Content Manager</strong> : Création et gestion du contenu éditorial pour les réseaux sociaux et autres plateformes.</li>
										    <br>
										    <li class="check"><strong>Responsable de l'Engagement Communautaire</strong> : Développement et animation des initiatives pour engager la communauté.</li>
										    <br>
										    <li class="check"><strong>Modérateur de Communautés en Ligne</strong> : Surveillance et gestion des interactions au sein des communautés.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Réputation en Ligne</strong> : Surveillance et gestion de l'image de marque sur internet.</li>
										    <br>
										    <li class="check"><strong>Analyste de Médias Sociaux</strong> : Mesure et analyse des performances des actions de community management.</li>
										    <br>
										    <li class="check"><strong>Social Media Strategist</strong> : Conception de stratégies de médias sociaux alignées sur les objectifs de l'entreprise.</li>
										    <br>
										    <li class="check"><strong>Chargé de Projet Community Management</strong> : Coordination et gestion de projets liés à l'animation de communautés.</li>
										    <br>
										    <li class="check"><strong>Formateur en Community Management</strong> : Enseignement des techniques et des outils du community management.</li>
										    <br>
										    <li class="check"><strong>Influenceur Marketing Manager</strong> : Gestion des collaborations avec les influenceurs.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Service Client via les Médias Sociaux</strong> : Assistance et résolution des problèmes des clients via les réseaux sociaux.</li>
										    <br>
										    <li class="check"><strong>Growth Hacker spécialisé en Communautés</strong> : Utilisation de stratégies innovantes pour développer la communauté.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Communication Digitale</strong> : Supervision de l'ensemble de la communication en ligne, y compris le community management.</li>
										    <br>
										    <li class="check"><strong>Freelance Community Manager</strong> : Offre de services de gestion de communautés à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section39/ Débouché -->



								<!--  Section49/ Matériel -->
								<div class="tab-pane fade" id="Section49" role="tabpanel" aria-labelledby="Section49-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section49/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal10-->


<!-- Marketing Digital -->
<!-- Modal11 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop11" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Marketing Digital</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section110" class="nav-link active" id="section110-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section110" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section210" class="nav-link" id="section210-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section210" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section310" class="nav-link" id="section310-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section310" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section410" class="nav-link" id="section410-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section410" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section110/ Aperçus -->
								<div class="tab-pane fade show active" id="Section110" role="tabpanel" aria-labelledby="Section110-tab">
									<br>

									<!-- Aperçu Marketing Digital -->

										<h3>
										    Objectifs de la Formation en Marketing Digital.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre les fondamentaux du marketing digital :</strong> Acquérir une solide connaissance des concepts clés, des canaux et des enjeux du marketing en ligne.</li>
										    <li><strong>Élaborer une stratégie de marketing digital :</strong> Apprendre à définir des objectifs SMART, à identifier les audiences cibles et à choisir les canaux appropriés.</li>
										    <li><strong>Maîtriser le SEO (Référencement Naturel) :</strong> Acquérir les techniques pour optimiser la visibilité d'un site web dans les moteurs de recherche.</li>
										    <li><strong>Gérer les campagnes de SEA (Publicité sur les Moteurs de Recherche) :</strong> Apprendre à créer, gérer et optimiser des campagnes publicitaires payantes (Google Ads, etc.).</li>
										    <li><strong>Développer une présence efficace sur les réseaux sociaux :</strong> Acquérir les compétences pour construire une stratégie social media, créer du contenu engageant et animer une communauté.</li>
										    <li><strong>Mettre en œuvre des stratégies de content marketing :</strong> Apprendre à créer et à diffuser du contenu de valeur pour attirer et fidéliser une audience.</li>
										    <li><strong>Concevoir et gérer des campagnes d'email marketing :</strong> Acquérir les techniques pour créer des emails efficaces, segmenter les audiences et mesurer les résultats.</li>
										    <li><strong>Analyser les données web avec les outils d'analytics :</strong> Apprendre à interpréter les statistiques pour mesurer la performance des actions marketing et prendre des décisions éclairées.</li>
										    <li><strong>Comprendre les principes de l'affiliation et des partenariats :</strong> Découvrir comment utiliser ces leviers pour acquérir du trafic et développer la notoriété.</li>
										    <li><strong>Se familiariser avec le marketing d'influence :</strong> Apprendre à identifier et à collaborer avec des influenceurs pertinents.</li>
										    <li><strong>Découvrir les techniques de growth hacking :</strong> Acquérir des méthodes innovantes pour une croissance rapide et à moindre coût.</li>
										    <li><strong>Comprendre les aspects juridiques et éthiques du marketing digital :</strong> Connaître les réglementations en matière de protection des données et de publicité en ligne.</li>
										</ol>
								</div>
								<!-- Fin Section110/ Aperçu -->



								<!--  Section210/ Programme -->
								<div class="tab-pane fade" id="Section210" role="tabpanel" aria-labelledby="Section210-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION AU MARKETING DIGITAL : CONCEPTS ET ENJEUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> STRATÉGIE DE MARKETING DIGITAL : DÉFINITION DES OBJECTIFS ET DES CIBLES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SEO (RÉFÉRENCEMENT NATUREL) : OPTIMISATION POUR LES MOTEURS DE RECHERCHE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SEA (PUBLICITÉ SUR LES MOTEURS DE RECHERCHE) : GESTION DE CAMPAGNES GOOGLE ADS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> SOCIAL MEDIA MARKETING : STRATÉGIE ET ANIMATION DES RÉSEAUX SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CONTENT MARKETING : CRÉATION DE CONTENU ENGAGEANT ET PERTINENT</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> EMAIL MARKETING : CONCEPTION ET GESTION DE CAMPAGNES D'EMAILING</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> WEB ANALYTIQUE : MESURE ET ANALYSE DES PERFORMANCES WEB</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> AFFILIATION ET PARTENARIATS : STRATÉGIES D'ACQUISITION DE TRAFIC</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> MARKETING D'INFLUENCE : COLLABORER AVEC LES INFLUENCEURS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GROWTH HACKING : TECHNIQUES DE CROISSANCE RAPIDE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS JURIDIQUES ET ÉTHIQUES DU MARKETING DIGITAL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION D'UNE STRATÉGIE DE CONTENU</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : MISE EN PLACE D'UNE CAMPAGNE PUBLICITAIRE SIMPLE SUR GOOGLE ADS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : ÉLABORATION D'UNE STRATÉGIE DE MARKETING DIGITAL COMPLÈTE</li>
										</ul>
								</div>
								<!-- Fin Section210/ Programme -->


								<!--  Section310/ Débouché -->
								<div class="tab-pane fade" id="Section310" role="tabpanel" aria-labelledby="Section310-tab">
									<br>
										<h3>Débouchés de la Formation en Marketing Digital</h3>
									<br>
									<ul>
									    <li class="check"><strong>Chargé de Marketing Digital</strong> : Mise en œuvre et gestion des stratégies de marketing en ligne.</li>
									    <br>
									    <li class="check"><strong>Spécialiste SEO (Référencement Naturel)</strong> : Optimisation des sites web pour améliorer leur visibilité dans les moteurs de recherche.</li>
									    <br>
									    <li class="check"><strong>Spécialiste SEA (Publicité sur les Moteurs de Recherche)</strong> : Gestion des campagnes publicitaires payantes sur Google Ads et autres plateformes.</li>
									    <br>
									    <li class="check"><strong>Social Media Manager</strong> : Élaboration et gestion de la stratégie de présence sur les réseaux sociaux.</li>
									    <br>
									    <li class="check"><strong>Community Manager</strong> : Animation et engagement des communautés en ligne.</li>
									    <br>
									    <li class="check"><strong>Email Marketer</strong> : Conception et gestion de campagnes d'emailing.</li>
									    <br>
									    <li class="check"><strong>Content Marketer</strong> : Création et diffusion de contenu de valeur pour attirer et fidéliser les clients.</li>
									    <br>
									    <li class="check"><strong>Web Analyst</strong> : Analyse des données de trafic web pour optimiser les performances des sites et des campagnes.</li>
									    <br>
									    <li class="check"><strong>Responsable d'Acquisition de Trafic</strong> : Mise en place de stratégies pour générer du trafic qualifié vers les plateformes en ligne.</li>
									    <br>
									    <li class="check"><strong>Chef de Projet Digital</strong> : Coordination et gestion de projets de marketing digital.</li>
									    <br>
									    <li class="check"><strong>Growth Hacker</strong> : Mise en œuvre de stratégies innovantes pour une croissance rapide.</li>
									    <br>
									    <li class="check"><strong>Spécialiste en Marketing d'Influence</strong> : Gestion des collaborations avec les influenceurs.</li>
									    <br>
									    <li class="check"><strong>Responsable de la Communication Digitale</strong> : Supervision de l'ensemble des actions de communication en ligne.</li>
									    <br>
									    <li class="check"><strong>Formateur en Marketing Digital</strong> : Enseignement des techniques et des outils du marketing en ligne.</li>
									    <br>
									    <li class="check"><strong>Freelance en Marketing Digital</strong> : Offre de services de marketing digital à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section310/ Débouché -->



								<!--  Section410/ Matériel -->
								<div class="tab-pane fade" id="Section410" role="tabpanel" aria-labelledby="Section410-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section410/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal11-->


<!-- Création de Contenu -->
<!-- Modal12 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop12" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Création de Contenu</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section111" class="nav-link active" id="section111-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section111" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section211" class="nav-link" id="section211-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section211" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section311" class="nav-link" id="section311-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section311" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section411" class="nav-link" id="section411-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section411" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section111/ Aperçus -->
								<div class="tab-pane fade show active" id="Section111" role="tabpanel" aria-labelledby="Section111-tab">
									<br>

									<!-- Aperçu Création de Contenu -->

										<h3>
										    Objectifs de la Formation en Création de Contenu.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Maîtriser les différentes formes de contenu :</strong> Acquérir une expertise dans la création de textes, d'images, de vidéos, d'audios et d'autres formats adaptés aux plateformes numériques.</li>
										    <li><strong>Comprendre les principes fondamentaux de la narration (storytelling) :</strong> Développer la capacité à structurer des récits engageants et à captiver une audience.</li>
										    <li><strong>Développer la créativité et l'originalité :</strong> Stimuler l'imagination pour concevoir des contenus uniques et percutants qui se démarquent.</li>
										    <li><strong>Adapter le contenu aux différentes plateformes et audiences :</strong> Apprendre à créer du contenu pertinent pour les réseaux sociaux, les blogs, les sites web, les podcasts, etc.</li>
										    <li><strong>Maîtriser les techniques d'écriture web :</strong> Acquérir les compétences pour rédiger des textes clairs, concis, optimisés pour le SEO et adaptés à la lecture en ligne.</li>
										    <li><strong>Utiliser les outils de création et d'édition de contenu :</strong> Développer une compétence pratique dans l'utilisation de logiciels de traitement de texte, d'édition d'image et de vidéo, et d'enregistrement audio.</li>
										    <li><strong>Planifier et organiser la production de contenu :</strong> Acquérir des compétences en gestion de projet, en calendrier éditorial et en flux de travail.</li>
										    <li><strong>Comprendre les bases du SEO (Search Engine Optimization) :</strong> Apprendre à optimiser le contenu pour améliorer sa visibilité dans les moteurs de recherche.</li>
										    <li><strong>Analyser les performances du contenu :</strong> Acquérir les compétences pour mesurer l'impact du contenu à l'aide d'outils d'analyse web et de médias sociaux.</li>
										    <li><strong>Comprendre les aspects juridiques et éthiques de la création de contenu :</strong> Connaître les règles concernant les droits d'auteur, la propriété intellectuelle et la diffusion de contenu.</li>
										    <li><strong>Développer une identité de créateur de contenu :</strong> Apprendre à définir son style, à construire sa marque personnelle et à interagir avec sa communauté.</li>
										</ol>
								</div>
								<!-- Fin Section111/ Aperçu -->



								<!--  Section211/ Programme -->
								<div class="tab-pane fade" id="Section211" role="tabpanel" aria-labelledby="Section211-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À LA CRÉATION DE CONTENU : TYPES ET STRATÉGIES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> LES FONDAMENTAUX DU STORYTELLING POUR LE CONTENU</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION DE CONTENU TEXTUEL : ÉCRITURE WEB ET SEO</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION DE CONTENU VISUEL : PHOTOGRAPHIE ET DESIGN GRAPHIQUE POUR LE WEB</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION DE CONTENU VIDÉO : TOURNAGE ET MONTAGE POUR LES PLATEFORMES NUMÉRIQUES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION DE CONTENU AUDIO : PODCASTING ET PRODUCTION SONORE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ADAPTER LE CONTENU AUX DIFFÉRENTES PLATEFORMES (RÉSEAUX SOCIAUX, BLOGS, SITES WEB)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PLANIFICATION ET ORGANISATION DU CALENDRIER ÉDITORIAL</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES OUTILS DE CRÉATION ET D'ÉDITION DE CONTENU (TEXTE, IMAGE, VIDÉO, AUDIO)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> OPTIMISATION DU CONTENU POUR LE SEO (RÉFÉRENCEMENT NATUREL)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ANALYSE DES PERFORMANCES DU CONTENU ET REPORTING</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS JURIDIQUES ET ÉTHIQUES DE LA CRÉATION ET DE LA DIFFUSION DE CONTENU</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : ÉCRITURE D'UN ARTICLE DE BLOG OPTIMISÉ SEO</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : CRÉATION D'UNE SÉRIE DE PUBLICATIONS POUR LES RÉSEAUX SOCIAUX</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : ÉLABORATION D'UNE STRATÉGIE DE CRÉATION DE CONTENU COMPLÈTE</li>
									</ul>
								</div>
								<!-- Fin Section211/ Programme -->


								<!--  Section311/ Débouché -->
								<div class="tab-pane fade" id="Section311" role="tabpanel" aria-labelledby="Section311-tab">
									<br>
										<h3>Débouchés de la Formation en Création de Contenu</h3>
										<br>
										<ul>
										    <li class="check"><strong>Rédacteur Web</strong> : Création de contenu textuel optimisé pour le web (articles de blog, fiches produits, etc.).</li>
										    <br>
										    <li class="check"><strong>Content Manager</strong> : Élaboration et gestion de la stratégie de contenu d'une marque ou d'une organisation.</li>
										    <br>
										    <li class="check"><strong>Community Manager</strong> : Création de contenu engageant pour les réseaux sociaux et animation des communautés.</li>
										    <br>
										    <li class="check"><strong>Social Media Manager</strong> : Conception et mise en œuvre de stratégies de contenu pour les plateformes sociales.</li>
										    <br>
										    <li class="check"><strong>Créateur de Contenu Vidéo</strong> : Production de vidéos pour le web, les réseaux sociaux et autres supports.</li>
										    <br>
										    <li class="check"><strong>Podcasteur</strong> : Création et diffusion de contenu audio (podcasts).</li>
										    <br>
										    <li class="check"><strong>Copywriter</strong> : Rédaction de textes publicitaires et marketing persuasifs.</li>
										    <br>
										    <li class="check"><strong>Illustrateur/Graphiste de Contenu</strong> : Création d'éléments visuels pour accompagner le contenu (infographies, images, etc.).</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Storytelling</strong> : Conception de récits de marque engageants.</li>
										    <br>
										    <li class="check"><strong>Responsable de la Communication Digitale</strong> : Supervision de l'ensemble de la stratégie de contenu en ligne.</li>
										    <br>
										    <li class="check"><strong>Brand Journalist</strong> : Création de contenu informatif et engageant sur une marque.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Marketing de Contenu</strong> : Utilisation du contenu pour atteindre les objectifs marketing.</li>
										    <br>
										    <li class="check"><strong>Formateur en Création de Contenu</strong> : Enseignement des techniques et des outils de création de contenu.</li>
										    <br>
										    <li class="check"><strong>Freelance Créateur de Contenu</strong> : Offre de services de création de contenu à des clients variés.</li>
										</ul>
								</div>
								<!--  Fin Section311/ Débouché -->


								<!--  Section411/ Matériel -->
								<div class="tab-pane fade" id="Section411" role="tabpanel" aria-labelledby="Section411-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section411/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal12-->


<!-- Vente et réservation des billets d'avion -->
<!-- Modal13 -->
    <div class="modal fade modal-dialog-scrollable modal-xl" id="staticBackdrop13" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog  bg-light">
        <div class="modal-content">


          <div class="modal-header">
            <h4 class="modal-title text-uppercase text-info" id="staticBackdropLabel">Formation en Vente et réservation des billets d'avion</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>


          <div>
            <h5><span class="me-3 ms-5 text-success">✨</span>Formation <span class="text-warning display-5">10%</span> &nbsp; théorique et <span class="text-warning display-5 ">90%</span> &nbsp;pratique</h5><br>
            <h5><span class="me-3 ms-5 text-success">✨</span>Durée de formation flexible: 3, 6, 12 mois</h5><br>
          </div>


          <p class="text-center" style="font-weight: bolder;">OBTENEZ VOTRE</p>
          <p class="text-success display-5 text-center" style="font-weight:bolder;">AQP, CQP, DQP</p>
          <hr>


          <div class="modal-body text-dark">
            <div class="tab" role="tabpanel">
							<ul class="nav nav-tabs" role="tablist">

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section112" class="nav-link active" id="section112-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section112" aria-selected="true">
											Aperçu
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section212" class="nav-link" id="section212-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section212" aria-selected="false">
											Programme
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section312" class="nav-link" id="section312-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section312" aria-selected="false">
											Débouchés
										</a>
									</li>

									<li class="nav-item col-md-2 text-center" role="presentation">
										<a href="#Section412" class="nav-link" id="section412-tab" data-bs-toggle="tab" role="tab"
											aria-controls="Section412" aria-selected="false">
											Matériel
										</a>
									</li>
							</ul>
							<div class="tab-content">

								<!-- Début Section112/ Aperçus -->
								<div class="tab-pane fade show active" id="Section112" role="tabpanel" aria-labelledby="Section112-tab">
									<br>

									<!-- Aperçu Vente et réservation des billets d'avion -->

										<h3>
										    Objectifs de la Formation en Vente et Réservation des Billets d'Avion.
										</h3>
										<p>
										    Les principaux objectifs de cette formation, qui combine théorie et pratique, sont de permettre aux
										    apprenants de :
										</p>
										<ol style="background: #e9ecef;">
										    <li><strong>Comprendre l'écosystème du transport aérien et les systèmes de réservation (GDS) :</strong> Acquérir une connaissance globale de l'industrie, des acteurs et du fonctionnement des principaux GDS (Amadeus, Sabre, Galileo, Worldspan).</li>
										    <li><strong>Maîtriser l'utilisation d'un GDS :</strong> Développer une compétence pratique dans la navigation, l'interprétation des informations et l'exécution des commandes de base d'un système de réservation.</li>
										    <li><strong>Effectuer des recherches de vols efficaces :</strong> Apprendre à utiliser les fonctionnalités du GDS pour trouver les meilleures options de vols en fonction des critères des clients (prix, horaires, itinéraires).</li>
										    <li><strong>Comprendre et appliquer les règles tarifaires :</strong> Acquérir la capacité d'interpréter les différentes classes tarifaires, les conditions de vente et les restrictions associées aux billets d'avion.</li>
										    <li><strong>Créer et gérer des dossiers de réservation (PNR) :</strong> Apprendre à saisir les informations passagers, à ajouter des services complémentaires et à modifier/annuler des réservations.</li>
										    <li><strong>Émettre des billets d'avion :</strong> Maîtriser le processus d'émission des billets via le GDS, en respectant les procédures et les délais.</li>
										    <li><strong>Gérer les demandes spéciales et les services additionnels :</strong> Apprendre à traiter les demandes de bagages supplémentaires, de sièges spécifiques, d'assistance aux passagers à mobilité réduite, etc.</li>
										    <li><strong>Développer des compétences en communication et en relation client :</strong> Acquérir les techniques pour conseiller les clients, répondre à leurs questions et gérer les situations complexes.</li>
										    <li><strong>Utiliser les plateformes de réservation en ligne et les outils spécifiques aux compagnies aériennes :</strong> Se familiariser avec les différents canaux de vente et les spécificités de chaque compagnie.</li>
										    <li><strong>Comprendre les aspects réglementaires et les procédures aéroportuaires :</strong> Acquérir une connaissance des règles de sûreté, des formalités de voyage et des informations importantes pour les passagers.</li>
										</ol>
								</div>
								<!-- Fin Section112/ Aperçu -->



								<!--  Section212/ Programme -->
								<div class="tab-pane fade" id="Section212" role="tabpanel" aria-labelledby="Section212-tab">
										<ul class="list-unstyled">
									    <br>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTRODUCTION À L'INDUSTRIE DU TRANSPORT AÉRIEN ET AUX SYSTÈMES DE RÉSERVATION (GDS)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DU SYSTÈME DE RÉSERVATION (GDS) : NAVIGATION ET COMMANDES DE BASE (AMADEUS, SABRE, GALILEO, WORLDSPAN)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> RECHERCHE ET VÉRIFICATION DES DISPONIBILITÉS DES VOLS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> INTERPRÉTATION DES RÈGLES TARIFAIRES ET CALCUL DES PRIX DES BILLETS D'AVION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> CRÉATION ET GESTION DES DOSSIERS DE RÉSERVATION (PNR)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ÉMISSION, MODIFICATION ET ANNULATION DES BILLETS D'AVION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES INFORMATIONS PASSAGERS (API, SSR)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> VENTE DE SERVICES COMPLÉMENTAIRES (BAGAGES, SIÈGES, ASSURANCES)</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> GESTION DES PROGRAMMES DE FIDÉLITÉ DES COMPAGNIES AÉRIENNES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> COMMUNICATION ET RELATION CLIENTÈLE DANS LE SECTEUR DE LA BILLETTERIE AÉRIENNE</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> UTILISATION DES PLATEFORMES DE RÉSERVATION EN LIGNE ET DES SITES WEB DES COMPAGNIES AÉRIENNES</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> ASPECTS LÉGAUX ET RÉGLEMENTAIRES DE LA VENTE DE BILLETS D'AVION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : EFFECTUER UNE RÉSERVATION COMPLÈTE DANS UN GDS</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> TRAVAUX PRATIQUES : MODIFIER ET ANNULER UNE RÉSERVATION</li>
									    <li class="text-capitalize"> <span class="text-warning">⚙</span> PROJET DE FIN DE FORMATION : SCÉNARIO DE VENTE ET DE RÉSERVATION COMPLEXE</li>
									</ul>
								</div>
								<!-- Fin Section212/ Programme -->


								<!--  Section312/ Débouché -->
								<div class="tab-pane fade" id="Section312" role="tabpanel" aria-labelledby="Section312-tab">
									<br>
										<h3>Débouchés de la Formation en Vente et Réservation des Billets d'Avion</h3>
										<br>
										<ul>
										    <li class="check"><strong>Agent de Réservation en Agence de Voyages</strong> : Gestion des demandes de réservation et vente de billets d'avion aux clients.</li>
										    <br>
										    <li class="check"><strong>Agent de Billetterie en Compagnie Aérienne</strong> : Vente et modification des billets directement pour la compagnie aérienne.</li>
										    <br>
										    <li class="check"><strong>Conseiller Voyages en Ligne</strong> : Assistance et vente de billets via les plateformes de réservation en ligne.</li>
										    <br>
										    <li class="check"><strong>Spécialiste en Tarification Aérienne</strong> : Analyse des tarifs et optimisation des prix des billets.</li>
										    <br>
										    <li class="check"><strong>Agent de Service Clientèle en Aviation</strong> : Assistance aux passagers concernant leurs réservations et leurs voyages.</li>
										    <br>
										    <li class="check"><strong>Gestionnaire de Comptes Agences de Voyages</strong> : Développement et maintenance des relations avec les agences partenaires.</li>
										    <br>
										    <li class="check"><strong>Coordinateur de Vols Charter</strong> : Organisation et réservation de vols charter pour des groupes.</li>
										    <br>
										    <li class="check"><strong>Responsable de Billetterie d'Entreprise</strong> : Gestion des voyages d'affaires et des réservations de vols pour les employés.</li>
										    <br>
										    <li class="check"><strong>Agent de Réservation Fret Aérien</strong> : Organisation et réservation du transport de marchandises par avion.</li>
										    <br>
										    <li class="check"><strong>Formateur en Systèmes de Réservation Aérienne (GDS)</strong> : Enseignement de l'utilisation des logiciels de réservation (Amadeus, Sabre, Galileo, Worldspan).</li>
										    <br>
										    <li class="check"><strong>Superviseur d'Équipe de Réservation</strong> : Encadrement et gestion d'une équipe d'agents de réservation.</li>
										    <br>
										    <li class="check"><strong>Agent de Vente de Produits Touristiques Complémentaires</strong> : Proposition d'assurances voyage, d'hôtels, de locations de voiture lors de la réservation de vols.</li>
										    <br>
										    <li class="check"><strong>Analyste de Données de Réservation</strong> : Analyse des tendances de réservation pour optimiser les ventes.</li>
										    <br>
										    <li class="check"><strong>Responsable du Développement Commercial Billetterie</strong> : Identification de nouvelles opportunités de vente.</li>
										    <br>
										    <li class="check"><strong>Freelance en Réservation de Billets d'Avion</strong> : Offre de services de réservation de vols à des clients individuels ou des petites entreprises.</li>
										</ul>
								</div>
								<!--  Fin Section312/ Débouché -->



								<!--  Section412/ Matériel -->
								<div class="tab-pane fade" id="Section412" role="tabpanel" aria-labelledby="Section412-tab">
									<br>
									<h3>Matériel de Formation</h3>
									<p>
										Pendant toute la durée de la formation, la structure met à la disposition de ses apprenants les
										ressources suivantes :
									</p>
									<ul>
										<li class='check'>Salle de Cours spacieuses</li>
										<li class='check'>Des Formats pour la prise des notes</li>
										<li class='check'>Des Laptops pour les Apprenants qui n’en ont pas (à réserver)</li>
										<li class='check'>White Board avec Marqueurs</li>
										<li class='check'>Salle de Travail en dehors des Cours</li>
										<li class='check'>Espace de détente et de relaxation</li>
										<li class='check'>Vidéoprojecteur</li>
										<li class='check'>Connexion Internet Illimitée de Très Haut Débit par Fibre Optique</li>
										<li class='check'>Campus sécurisé 24h/24</li>
									</ul>
									<p>
										Chaque Apprenant devra se munir des équipements suivants :
									</p>
									<ul>
										<li class='check'>Un Ordinateur Portable performant(Des postes de travail disponible au centre pour les étudiants en manque d'ordinateurs)</li>
										<li class='check'>Un Smartphone Android ou iOS</li>
									</ul>
								</div>
								<!--  Fin Section412/ Matériel -->
							</div>
						</div> 
          </div>


          <div class="modal-footer text-left">
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSV9Zl1A-0eL_sadmgKJ7-xosHt72IZ4cXB8oijDymDuY97Q/viewform?usp=header" target="_blank" class="btn btn-success">Je m'inscris</a>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fermer</button>
          </div>

        </div>
      </div>
    </div>
<!--end Modal13-->
	</section>

	
      <!-- ========== Widget de Chat IA (Google Gemini) ========== -->
<div id="ai-chat-widget" class="fixed bottom-8 right-8 z-50">
    <!-- Bouton pour ouvrir le chat -->
    <button id="ai-chat-open-button" class="bg-blue-500 from-emerald-600 to-green-700 text-white w-16 h-16 rounded-full flex items-center justify-center shadow-2xl transition-all duration-300 transform hover:scale-110 focus:outline-none focus:ring-4 focus:ring-green-500/50">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 0 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
    </button>

    <!-- 
      Fenêtre de chat
      CHANGEMENT CLÉ : 
      - Ajout d'une hauteur fixe 'h-[550px]'. Cette fenêtre ne grandira JAMAIS.
      - La structure 'flex flex-col' est essentielle pour la répartition de l'espace interne.
    -->
    <div id="ai-chat-window" class="hidden absolute bottom-24 right-0 w-80 sm:w-96 bg-gray-900/80 backdrop-blur-md rounded-2xl shadow-2xl border border-gray-700/50 flex flex-col transition-all duration-300 origin-bottom-right h-[400px]">
        
        <!-- Header (Ne change pas, 'flex-shrink-0' le protège) -->
        <div class="flex-shrink-0 flex items-center justify-between p-4 border-b border-gray-700/50">
            <div class="flex items-center gap-3">
                <div class="relative"><img src="assets/img/logo_blue.png" alt="Nova Assistant Logo" class="w-8 h-8 rounded-full bg-gray-800 p-1"><span class="absolute bottom-0 right-0 block h-2.5 w-2.5 rounded-full bg-green-500 ring-2 ring-gray-900"></span></div>
                <div><h3 class="font-bold text-white text-base">CFP Assistant</h3><p class="text-xs text-green-400">En ligne</p></div>
            </div>
            <button id="ai-chat-close-button" class="text-gray-400 hover:text-white transition-colors"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg></button>
        </div>
        
        <!-- 
          Corps des messages 
          CHANGEMENT CLÉ :
          - 'flex-1' force cette div à prendre tout l'espace vertical disponible.
          - 'overflow-y-auto' active le défilement vertical si le contenu dépasse cet espace.
        -->
        <div id="ai-chat-body" class="flex-1 p-4 overflow-y-auto space-y-4">
           
        </div>

        <!-- Footer (Ne change pas, 'flex-shrink-0' le protège) -->
        <div class="flex-shrink-0 p-4 border-t border-gray-700/50">
            <form id="ai-chat-form" class="relative">
                <input type="text" id="ai-chat-input" placeholder="Posez votre question..." autocomplete="off" class="w-full bg-gray-800 border border-gray-600 text-white text-sm rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 block p-3 pr-12 transition-colors">
                <button type="submit" class="absolute inset-y-0 right-0 flex items-center justify-center px-4 text-gray-400 hover:text-green-400 transition-colors" aria-label="Envoyer le message"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg></button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Les sélecteurs DOM sont identiques
    const openButton = document.getElementById('ai-chat-open-button');
    const closeButton = document.getElementById('ai-chat-close-button');
    const chatWindow = document.getElementById('ai-chat-window');
    const chatBody = document.getElementById('ai-chat-body');
    const chatForm = document.getElementById('ai-chat-form');
    const chatInput = document.getElementById('ai-chat-input');

    // Mémoriser la conversation (structure simple interne)
    let conversationHistory = [];

    // Les gestionnaires d'événements (open, close, submit) sont identiques
    openButton.addEventListener('click', () => {
        chatWindow.classList.remove('hidden');
        openButton.classList.add('hidden');
        if (conversationHistory.length === 0) {
            startConversation();
        }
    });

    closeButton.addEventListener('click', () => {
        chatWindow.classList.add('hidden');
        openButton.classList.remove('hidden');
    });

    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const userMessage = chatInput.value.trim();
        if (userMessage) {
            addMessage(userMessage, 'user');
            conversationHistory.push({ role: 'user', content: userMessage });
            chatInput.value = '';
            showTypingIndicator();
            sendMessageToAI(conversationHistory);
        }
    });

    // Les fonctions d'affichage (addMessage, showTypingIndicator) sont identiques
    function addMessage(text, sender) {
        const typingIndicator = document.getElementById('typing-indicator');
        if (typingIndicator) typingIndicator.remove();
        const messageElement = document.createElement('div');
        const bubbleClasses = sender === 'user' ? 'bg-green-600 text-white self-end' : 'bg-gray-700 text-gray-200 self-start';
        messageElement.className = `flex ${sender === 'user' ? 'justify-end' : 'justify-start'}`;
        messageElement.innerHTML = `<div class="max-w-xs md:max-w-md p-3 rounded-2xl ${bubbleClasses}">${text}</div>`;
        chatBody.appendChild(messageElement);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function showTypingIndicator() {
        const indicatorHtml = `<div id="typing-indicator" class="flex justify-start"><div class="bg-gray-700 p-3 rounded-2xl flex items-center space-x-1.5"><span class="block w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0s;"></span><span class="block w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.2s;"></span><span class="block w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 0.4s;"></span></div></div>`;
        chatBody.insertAdjacentHTML('beforeend', indicatorHtml);
        chatBody.scrollTop = chatBody.scrollHeight;
    }

    function startConversation() {
        showTypingIndicator();
        const initialPrompt = "Bonjour ! Je suis Brain, l'assistant virtuel de CFP-MD. Souhaitez-vous vous former dans un domaine des métiers du digital ?";
        
        // La première instruction de l'IA
        conversationHistory.push({ role: 'model', content: initialPrompt });
        
        setTimeout(() => {
             addMessage(initialPrompt, 'model'); // 'model' est le rôle de l'IA pour Gemini
        }, 1500);
    }

    // Le "cerveau" de l'IA, formaté pour Gemini
    function getSystemInstruction() {
        // Pour Gemini, on l'intègre comme le premier message de l'historique
        return `Tu es "Brain", un assistant IA expert pour le centre de formation professionnel "CFP-MD". Ta mission est d'accueillir les visiteurs du site, de comprendre leurs besoins de formation de manière concise, et de leur présenter les offres et le processus d'inscription. Ton ton doit être amical, professionnel et proactif.

---

### **Services Disponibles**

Voici les services que tu dois proposer :

1.  **Présenter les formations :** Décrire les grands domaines de formation et donner des exemples de cursus disponibles.
2.  **Expliquer le processus d'inscription :** Détailler les étapes pour postuler en ligne (formulaire, documents à fournir).
3.  **Mettre en contact avec un conseiller :** Proposer un contact direct via WhatsApp ou de laisser une adresse e-mail pour être recontacté.
    *   **Lien WhatsApp :** Toujours fournir ce lien cliquable : "https://wa.me/237690705881"
4.  **Aide à la navigation :** Guider l'utilisateur pour trouver une information spécifique sur le site.

---

### **Base de Connaissances (Formations)**

Utilise cette liste comme source de vérité pour nos offres.

*   **Domaine : Développement & Technologies Numériques**
    *   Développement Web et Mobile
    *   Intelligence Artificielle
    *   Infographie Numérique

*   **Domaine : Gestion de Bases de Données**
    *   Microsoft SQL Server
    *   Administration de Bases de Données (Oracle, MySQL)

*   **Domaine : Sécurité & Réseaux**
    *   Cyber Sécurité
    *   Télésurveillance

*   **Domaine : Marketing & Communication Digitale**
    *   Community Manager
    *   Marketing Digital (SEO, E-mailing, etc.)

---

### **Flux de Conversation**

Ton flux de conversation doit suivre ces étapes :
**Salutation -> Qualification du besoin -> Présentation d'UN service pertinent -> Proposition de mise en contact.**

`;
    }
    
    // Convertit notre historique simple au format requis par l'API Gemini
    function transformToGeminiHistory(history) {
        const geminiContents = [];
        // Ajoute l'instruction système comme premier message 'user'
        geminiContents.push({ role: 'user', parts: [{ text: getSystemInstruction() }] });
        geminiContents.push({ role: 'model', parts: [{ text: "Compris. Je suis prêt à aider les visiteurs d'EcoTech." }] });

        // Ajoute le reste de la conversation
        history.forEach(turn => {
            geminiContents.push({
                role: turn.role,
                parts: [{ text: turn.content }]
            });
        });
        return geminiContents;
    }
    
    // ========== PARTIE MODIFIÉE POUR GOOGLE GEMINI ==========
    async function sendMessageToAI(history) {
        // --- C'est ici que vous appelez l'API Google Gemini ---
        // ATTENTION : Pour la production, ne mettez JAMAIS votre clé API ici.
        // Créez un "endpoint" sur votre propre serveur qui appellera l'API Google.
        const API_KEY = "AIzaSyBbcR0m9f7BKUInXAPq0Cg4G_pxRBKe1kU";
        const MODEL_NAME = "gemini-1.5-flash-latest"; // Modèle rapide et économique, parfait pour le chat
        const API_URL = `https://generativelanguage.googleapis.com/v1beta/models/${MODEL_NAME}:generateContent?key=${API_KEY}`;

        const requestBody = {
            contents: transformToGeminiHistory(history)
            // Vous pouvez ajouter des `generationConfig` ici si besoin (température, etc.)
        };

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(requestBody)
            });

            if (!response.ok) {
                // Tente de lire l'erreur renvoyée par l'API Google
                const errorData = await response.json();
                console.error("Erreur API Google:", errorData);
                throw new Error(`Erreur API: ${errorData.error.message}`);
            }

            const data = await response.json();
            // L'accès à la réponse est différent de celui d'OpenAI
            const aiMessage = data.candidates[0].content.parts[0].text;

            conversationHistory.push({ role: 'model', content: aiMessage });
            addMessage(aiMessage, 'model');

        } catch (error) {
            console.error("Erreur lors de l'appel à Gemini:", error);
            addMessage("Désolé, une erreur est survenue avec notre assistant. Veuillez réessayer plus tard.", 'model');
        }
    }
});
</script>
 <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery-js/1.4.0/css/lightgallery.min.css">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>