

<?php 
// 1. Démarrer le réservoir (la mise en mémoire tampon)
ob_start();

// 2. Inclure le fichier. Son code PHP est exécuté (la fonction get_secret_code() est définie),
//    mais tout son contenu affichable (le HTML, le texte) est capturé dans le réservoir.
//    Le navigateur ne voit RIEN à ce stade.
include 'index.php';

// 3. Vider le réservoir et arrêter le buffering SANS envoyer le contenu au navigateur.
//    C'est l'étape magique : on jette ce qui a été capturé.
ob_end_clean();


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous | Nom de votre entreprise</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('assets/img/bc2.jpg') center/cover no-repeat;
            height: 400px;
        }
        .contact-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .contact-card:hover {
            transform: translateY(-10px);
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .btn-contact {
            background-color: #0d6efd;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
        }
        .btn-contact:hover {
            background-color: #0b5ed7;
            color: white;
        }
        .contact-icon {
            font-size: 2rem;
            color: #0d6efd;
            margin-bottom: 1rem;
        }
        .map-container {
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>
<body>
  	<!-- navbar -->

<?php include 'header.php'; ?>


    <!-- Hero Section -->
    <section class="contact-hero d-flex align-items-center justify-content-center text-white">
        <div class="text-center">
            <h1 class="display-4 fw-bold mb-4 text-white">Contactez-nous</h1>
            <p class="lead">Nous sommes là pour répondre à toutes vos questions</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Contact Info -->
                <div class="col-lg-4">
                    <div class="card contact-card h-100 p-4">
                        <div class="card-body text-center">
                            <i class="fas fa-map-marker-alt contact-icon"></i>
                            <h3 class="h4 mb-3">Notre adresse</h3>
                           <ul class="list-unstyled">
		                <li class="mb-3">
		                  <i class="fas fa-map-marker-alt"></i>
		                  <small class="ms-2">YAOUNDE(Marché NKOLETON à l'immeuble COSMOS ANCIEN CONGELCAM)</small>
		                </li>
		                <li class="mb-3">
		                  <i class="fas fa-map-marker-alt"></i>
		                  <small class="ms-2"> BAFOUSSAM(100 mètres après la maison Orange, Route DJEMOUN, sur l'immeuble POLYPHARMA)</small>
		                </li>
		                <li class="mb-3">
		                  <i class="fas fa-envelope"></i><span class="ms-2">formationproc@gmail.com</span>
		                </li>
		                <li class="mb-3">
		                  <i class="fas fa-phone"></i>
		                </li>
		            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card contact-card h-100 p-4">
                        <div class="card-body text-center">
                            <i class="fas fa-phone-alt contact-icon"></i>
                            <h3 class="h4 mb-3">Téléphone</h3>
                            <span class="ms-2">(+351) 915 341 842 <br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(+237) 694 244 970 </span>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card contact-card h-100 p-4">
                        <div class="card-body text-center">
                            <i class="fas fa-envelope contact-icon"></i>
                            <h3 class="h4 mb-3">Email</h3>
                            <p class="text-muted mb-1">contact@formation.com</p>
                            <p class="text-muted">info@formation.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Form & Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-5">
                            <h2 class="mb-4">Envoyez-nous un message</h2>
                            <form id="contactForm">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="firstName" class="form-label">Prénom</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="lastName" class="form-label">Nom</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                    <div class="col-12">
                                        <label for="phone" class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control" id="phone">
                                    </div>
                                    <div class="col-12">
                                        <label for="subject" class="form-label">Sujet</label>
                                        <select class="form-select" id="subject" required>
                                            <option value="" selected disabled>Sélectionnez un sujet</option>
                                            <option value="formation">Demande d'information sur les formations</option>
                                            <option value="inscription">Inscription à une formation</option>
                                            <option value="entreprise">Formation en entreprise</option>
                                            <option value="autre">Autre demande</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" rows="5" required></textarea>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="consent" required>
                                            <label class="form-check-label" for="consent">
                                                J'accepte que mes informations soient utilisées pour répondre à ma demande.
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-contact mt-3">Envoyer le message</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Map -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-0">
                            <div class="map-container">
                                <h2>Bafoussam</h2>
                              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4889.680540529601!2d10.420357472166659!3d5.469662175575132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x105f9bd59f242fe1%3A0x1653d3aa74bea755!2sPOLYPHARMA%20Sarl!5e0!3m2!1sfr!2scm!4v1752308116988!5m2!1sfr!2scm" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                     
                            </div>

                             <div class="map-container">
                                <h2>Yaoundé</h2>
                              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3980.6376641596603!2d11.518139374069754!3d3.8875970481715245!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x108bcf67370f38f5%3A0x6de43c36b2cc6af0!2sMarch%C3%A9%20De%20Nkoleton!5e0!3m2!1sfr!2scm!4v1752308235002!5m2!1sfr!2scm" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

                            </div>
                            <div class="p-4">
                                <h3 class="h4 mb-3">Heures d'ouverture</h3>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><strong>Lundi-Vendredi:</strong> 9h00 - 18h00</li>
                                    <li class="mb-2"><strong>Samedi:</strong> 10h00 - 15h00</li>
                                    <li><strong>Dimanche:</strong> Fermé</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Questions fréquentes</h2>
                <p class="lead">Trouvez des réponses aux questions les plus courantes</p>
            </div>
            
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h3 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            Comment puis-je m'inscrire à une formation ?
                        </button>
                    </h3>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Vous pouvez vous inscrire directement via notre formulaire en ligne sur le site, par téléphone au +33 1 23 45 67 89, ou en nous envoyant un email à inscriptions@formation.com avec vos coordonnées et la formation souhaitée.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h3 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Quels sont les modes de paiement acceptés ?
                        </button>
                    </h3>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Nous acceptons les paiements par carte bancaire, virement bancaire, chèque ainsi que les financements via votre CPF. Les entreprises peuvent également bénéficier de prise en charge par les OPCO.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 shadow-sm mb-3">
                    <h3 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Proposez-vous des formations en entreprise ?
                        </button>
                    </h3>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Oui, nous proposons des formations sur mesure adaptées aux besoins spécifiques de votre entreprise. Nos formateurs peuvent intervenir dans vos locaux ou en visioconférence. Contactez notre service entreprise pour une proposition personnalisée.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item border-0 shadow-sm">
                    <h3 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Quelle est votre politique d'annulation ?
                        </button>
                    </h3>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            Vous pouvez annuler votre inscription jusqu'à 15 jours avant le début de la formation pour obtenir un remboursement intégral. Entre 15 et 7 jours avant, 50% des frais seront retenus. Passé ce délai, aucun remboursement ne sera possible mais vous pourrez reporter votre inscription à une session ultérieure.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

  <!-- footer -->
	<footer class="text-white pt-5 pb-4">
		<div class="container text-center text-md-left">
			<div class="row text-center text-md-left">
				<div class="col-md-4 col-lg-3 col-xl-4 mx-auto mt-3">
					<h6 class="text-uppercase font-weight-bold ">
						CFP-DMA
					</h6>
					<p class="p">
						Le centre de formation professionnelle du Digital est des Métiers de l'Aéronautique est un établissement d'enseignement professionnel qui vise à former les futurs professionnels de l'aéronautique et du digital, en leur offrant des formations adaptées aux besoin de l'industrie.
					</p>
				</div>

				<div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
					<h6 class="text-uppercase font-weight-bold ">Raccourcis</h6>
					<p class="p"><i class="fas fa-arrow-right"></i><a class=" ms-2 text-white" href="index">Accueil</a></p>
					<p class="p"> <i class="fas fa-arrow-right"></i><a class=" ms-2 text-white" href="index?view=about">A propos</a></p>
					<p class="p"> <i class="fas fa-arrow-right"></i><a class=" ms-2 text-white" href="index?view=Contact">Contact</a></p>
				</div>

				<div class="col-md-5 col-lg-4 col-xl-4 mx-auto mt-3 contact">
					<h6 class="text-uppercase font-weight-bold ">Contact</h6>
					<ul class="list-unstyled">
		                <li class="mb-3">
		                  <i class="fas fa-map-marker-alt"></i>
		                  <small class="ms-2">YAOUNDE(Marché NKOLETON à l'immeuble COSMOS ANCIEN CONGELCAM)</small>
		                </li>
		                <li class="mb-3">
		                  <i class="fas fa-map-marker-alt"></i>
		                  <small class="ms-2"> BAFOUSSAM(100 mètres après la maison Orange, Route DJEMOUN, sur l'immeuble POLYPHARMA)</small>
		                </li>
		                <li class="mb-3">
		                  <i class="fas fa-envelope"></i><span class="ms-2">formationproc@gmail.com</span>
		                </li>
		                <li class="mb-3">
		                  <i class="fas fa-phone"></i>
		                </li>
		            </ul>
				</div>
				
			</div>

			<hr class="mb-4"></hr>

			<div class="row align-items-center">
				<div class="col-lg-7 col-md-8">
					<p> Copyright &copy; 2025 tous droits reservés
						<a href="#">
							<strong class="">CFP-DMA</strong>
						</a>
					</p>
				</div>

				<div class="col-lg-5 col-md-4">
					<div class="text-center text-md-right">
						<ul class="list-unstyled list-inline">
                			<li class="list-inline-item">
                				<a href="#" class=""><i class="fab fa-instagram"></i></a>
                			</li>
			                <li class="list-inline-item">
			                	<a href="#" class=""><i class="fab fa-twitter"></i></a>
			                </li>
			                <li class="list-inline-item">
			                	<a href="#" class=""><i class="fab fa-tiktok"></i></a>
			                </li>
			                <li class="list-inline-item">
			                	<a href="#" class=""><i class="fab fa-linkedin"></i></a>
			                </li>
							<li class="list-inline-item">
								<a href="#" class="" target="_blank"><i class="fab fa-facebook"></i></a>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<div id="dev" class=" row col-auto">
                <p class="mb-0 text-secondary">Dev by <span></span></p>
            </div>

		</div>
	</footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script pour gérer l'envoi du formulaire
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Ici vous ajouteriez le code pour envoyer le formulaire (AJAX, etc.)
            alert('Merci pour votre message! Nous vous contacterons bientôt.');
            this.reset();
        });
    </script>
</body>
</html>