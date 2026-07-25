<?php
// On inclut le fichier de connexion à la base de données.
require_once 'db_connect.php'; 

// On initialise un tableau vide pour les formations.
$formations = [];

// On récupère dynamiquement la liste des formations.
try {
    $stmt = $pdo->query("SELECT id, intitule FROM formations ORDER BY intitule ASC");
    $formations = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Erreur de récupération des formations: " . $e->getMessage());
    die("Une erreur est survenue lors du chargement des formations. Veuillez réessayer plus tard.");
}
?>
<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission - Lancez Votre Avenir | CFP-MD</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        'brand-blue': '#00539C', 'brand-blue-light': '#006ace',
                        'neutral': { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 300: '#cbd5e1', 400: '#94a3b8', 500: '#64748b', 600: '#475569', 700: '#334155', 800: '#1e293b', 900: '#0f172a' }
                    }
                }
            }
        }
    </script>
    <style>
        html, body { height: 100%; overflow: hidden; }
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }

        .form-step {
            transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .form-step.hidden {
            opacity: 0; transform: translateY(15px); position: absolute; width: 100%; pointer-events: none;
        }
        
        .form-input { 
            width: 100%; padding: 0.65rem 1rem; background-color: rgba(0, 0, 0, 0.25); border: 1px solid rgba(255, 255, 255, 0.2); 
            border-radius: 0.5rem; transition: all 0.2s; color: #f1f5f9;
        }
        .form-input::placeholder { color: #94a3b8; }
        .form-input:focus { 
            outline: none; border-color: #006ace; background-color: rgba(0, 0, 0, 0.3); box-shadow: 0 0 0 3px rgba(0, 106, 206, 0.5); 
        }
        .form-input.border-red-500 { border-color: #ef4444 !important; }

        .radio-label { 
            flex: 1; text-align: center; padding: 0.65rem; border: 2px solid rgba(255, 255, 255, 0.2); border-radius: 0.5rem; 
            cursor: pointer; transition: all 0.2s ease-in-out; font-weight: 500; color: #e2e8f0;
        }
        input[type="radio"]:checked + .radio-label { 
            background-color: #00539C; color: white; border-color: #006ace; font-weight: 600;
        }
        select.form-input { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e"); background-position: right 0.5rem center; background-repeat: no-repeat; background-size: 1.5em 1.5em; padding-right: 2.5rem; }
        select.form-input:required:invalid { color: #94a3b8; }
        
        /* CORRIGÉ : Style pour rendre les options du menu déroulant visibles */
        select option {
            background: #1e293b;
            color: #f1f5f9;
        }
    </style>
</head>

<body class="bg-cover bg-center bg-fixed" style="background-image: url('https://images.unsplash.com/photo-1580894908361-967195033215?q=80&w=2070&auto=format&fit=crop');">
    
    <!-- <header class="bg-black/25 backdrop-blur-md shadow-lg fixed top-0 left-0 right-0 z-50">
       <nav class="container mx-auto px-4 sm:px-6 py-3 flex justify-between items-center">
            <a href="index.php" class="flex-shrink-0"><img src="./assets/images/logo-cfp-md.jpg" alt="Logo CFP-MD" class="h-12 w-12 sm:h-14 sm:w-14"></a>
            <div class="hidden md:flex items-center space-x-8 text-white font-medium">
                <a href="index.php" class="hover:text-neutral-300 transition-colors duration-300">Accueil</a>
                <a href="formations.php" class="hover:text-neutral-300 transition-colors duration-300">Formations</a>
                <a href="a-propos.php" class="hover:text-neutral-300 transition-colors duration-300">À propos</a>
                <a href="contact.php" class="hover:text-neutral-300 transition-colors duration-300">Contact</a>
            </div>
            <div class="flex items-center">
                 <a href="#admission" class="bg-brand-blue text-white font-bold py-2 px-6 rounded-full shadow-lg hover:bg-brand-blue-light transition-all duration-300">Admission</a>
            </div>
       </nav>
    </header> -->

    <main id="admission" class="h-full w-full flex items-center justify-center pt-20 pb-4 px-4">
        <div class="absolute inset-0 bg-neutral-900/60"></div>

        <div class="w-full max-w-4xl bg-black/50 backdrop-blur-2xl rounded-2xl shadow-2xl border border-white/10 z-10 flex flex-col">
            
            <!-- En-tête de la carte -->
            <div class="p-4 sm:p-6 flex-shrink-0">
                <div class="text-center">
                    
                    <!-- NOUVEAU : Logo ajouté au-dessus du titre -->
                    <a href="index.php" class="inline-block mb-4">
                        <img src="./assets/images/logo.png" alt="Logo CFP-MD" class="h-16 sm:h-20 w-auto">
                    </a>

                    <h1 class="text-xl sm:text-3xl font-bold text-white tracking-tight">Obtenez votre certification professionnelle</h1>
                    <div class="mt-3 sm:mt-4 flex justify-center items-center gap-2 sm:gap-3">
                        <span class="bg-brand-blue text-white text-xs sm:text-base font-bold px-3 py-1 sm:px-4 sm:py-1.5 rounded-full shadow-lg">DQP</span>
                        <span class="bg-brand-blue text-white text-xs sm:text-base font-bold px-3 py-1 sm:px-4 sm:py-1.5 rounded-full shadow-lg">CQP</span>
                        <span class="bg-brand-blue text-white text-xs sm:text-base font-bold px-3 py-1 sm:px-4 sm:py-1.5 rounded-full shadow-lg">AQP</span>
                    </div>
                </div>
                
                <div class="mt-4 sm:mt-6 px-2 sm:px-6">
                    <div class="flex justify-between items-center mb-1 font-semibold text-xs sm:text-sm">
                         <span id="progress-text" class="text-white"></span>
                         <span id="progress-percentage" class="text-neutral-300"></span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div id="progress-bar" class="bg-brand-blue h-2 rounded-full transition-all duration-500 ease-out"></div>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <form id="admission-form" action="traitement_admission.php" method="POST" novalidate class="flex-grow flex flex-col overflow-hidden">
                
                <!-- Conteneur des étapes avec défilement interne -->
                <div class="px-4 sm:px-6 py-2 overflow-y-auto">
                    <div class="relative min-h-[360px] sm:min-h-[400px]">
                         <!-- Le JS injectera les étapes ici -->
                    </div>
                </div>

                <!-- Boutons de navigation -->
                <div class="p-4 sm:p-5 mt-auto flex-shrink-0 border-t border-white/20 flex justify-between items-center">
                    <button type="button" id="prev-btn" class="bg-white/10 text-neutral-200 font-bold py-2 px-5 rounded-full transition-all duration-300 hover:bg-white/20 disabled:opacity-50" disabled>Précédent</button>
                    <button type="button" id="next-btn" class="bg-brand-blue text-white font-bold py-2 px-6 sm:py-3 sm:px-8 rounded-full shadow-lg transition-all duration-300 hover:bg-brand-blue-light hover:scale-105 transform disabled:opacity-50">Suivant</button>
                </div>
            </form>
        </div>
    </main>
    
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('admission-form');
        const formStepsContainer = form.querySelector('.relative'); // Le conteneur à l'intérieur du formulaire
        
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');
        const progressPercentage = document.getElementById('progress-percentage');
        
        // CORRIGÉ : On injecte le HTML des étapes directement pour plus de stabilité
        formStepsContainer.innerHTML = `
            <!-- Étape 1 -->
            <div class="form-step" data-step="1">
                <h2 class="text-xl font-semibold mb-5 text-center text-white">Informations Personnelles</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                    <input type="text" name="nom_complet" placeholder="Nom complet" required class="form-input"><input type="date" name="date_naissance" required class="form-input text-neutral-400"><select name="sexe" required class="form-input text-neutral-400"><option value="" disabled selected>Sexe</option><option value="homme">Homme</option><option value="femme">Femme</option></select><input type="text" name="ville" placeholder="Ville" required class="form-input"><input type="text" name="profession" placeholder="Profession / Occupation" required class="form-input"><input type="tel" name="telephone" placeholder="Téléphone" required class="form-input"><input type="email" name="email" placeholder="Adresse Email" required class="form-input md:col-span-2">
                </div>
            </div>
            <!-- Étape 2 -->
            <div class="form-step" data-step="2">
                 <h2 class="text-xl font-semibold mb-5 text-center text-white">Choix de la Formation</h2>
                 <div class="space-y-5">
                    <div><label class="font-medium text-neutral-200 text-sm">Type de formation</label><div class="flex flex-col sm:flex-row gap-3 mt-2"><input type="radio" name="type_formation" value="en_ligne" id="en_ligne" class="hidden" required><label for="en_ligne" class="radio-label">En Ligne</label><input type="radio" name="type_formation" value="presentiel" id="presentiel" class="hidden" required><label for="presentiel" class="radio-label">Présentiel</label><input type="radio" name="type_formation" value="hybride" id="hybride" class="hidden" required><label for="hybride" class="radio-label">Hybride</label></div></div>
                    <div><label class="font-medium text-neutral-200 text-sm">Horaire</label><div class="flex flex-col sm:flex-row gap-3 mt-2"><input type="radio" name="horaire" value="matin" id="matin" class="hidden" required><label for="matin" class="radio-label">Matin</label><input type="radio" name="horaire" value="soir" id="soir" class="hidden" required><label for="soir" class="radio-label">Soir</label><input type="radio" name="horaire" value="flexible" id="flexible" class="hidden" required><label for="flexible" class="radio-label">Flexible</label></div></div>
                    <div><label class="font-medium text-neutral-200 text-sm">Durée</label><div class="flex flex-col sm:flex-row gap-3 mt-2"><input type="radio" name="duree" value="courte" id="courte" class="hidden" required><label for="courte" class="radio-label">Courte durée</label><input type="radio" name="duree" value="longue" id="longue" class="hidden" required><label for="longue" class="radio-label">Longue durée</label></div></div>
                    <div><label for="formation_id" class="font-medium text-neutral-200 text-sm">Formation souhaitée</label><select name="formation_id" id="formation_id" required class="form-input mt-2 text-neutral-400"><option value="" disabled selected>-- Choisissez une formation --</option><?php foreach ($formations as $formation): ?><option value="<?= htmlspecialchars($formation['id']) ?>"><?= htmlspecialchars($formation['intitule']) ?></option><?php endforeach; ?></select></div>
                    <div><label for="source_decouverte" class="font-medium text-neutral-200 text-sm">Comment nous avez-vous connu ?</label><select name="source_decouverte" id="source_decouverte" required class="form-input mt-2 text-neutral-400"><option value="" disabled selected>-- Choisissez une option --</option><option value="Réseaux sociaux">Réseaux sociaux</option><option value="Google">Moteur de recherche</option><option value="Bouche à oreille">Bouche à oreille</option><option value="Publicité">Publicité</option><option value="Recommandation">Recommandation</option><option value="Autre">Autre</option></select></div>
                 </div>
            </div>
            <!-- Étape 3 -->
            <div class="form-step" data-step="3">
                 <h2 class="text-xl font-semibold mb-5 text-center text-white">Un dernier mot ?</h2>
                 <label for="motivation" class="block text-sm font-medium text-neutral-200 mb-2">Vos motivations (optionnel)</label>
                 <textarea name="motivation" id="motivation" rows="10" class="form-input" placeholder="Exprimez-vous ici..."></textarea>
            </div>
            <!-- Étape 4 -->
            <div class="form-step" data-step="4">
                <h2 class="text-xl font-semibold mb-5 text-center text-white">Vérification</h2>
                <div id="summary" class="bg-white/5 p-4 rounded-lg max-h-80 overflow-y-auto"></div>
                <div class="mt-5"><label for="confirmation_prerequis" class="flex items-center justify-center cursor-pointer p-2 rounded-md hover:bg-white/10"><input type="checkbox" name="confirmation_prerequis" id="confirmation_prerequis" value="1" required class="h-5 w-5 rounded border-neutral-300 text-brand-blue focus:ring-brand-blue"><span class="ml-3 text-sm text-neutral-200">Je confirme avoir lu les prérequis.</span></label></div>
            </div>
        `;
        
        const steps = Array.from(form.querySelectorAll('.form-step'));
        let currentStep = 1;
        const totalSteps = steps.length;

        function updateUI() {
            const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
            progressBar.style.width = `${progress}%`;
            progressText.textContent = `Étape ${currentStep}/${totalSteps}`;
            progressPercentage.textContent = `${Math.round(progress)}%`;

            steps.forEach(step => {
                step.classList.toggle('hidden', parseInt(step.dataset.step) !== currentStep);
            });

            prevBtn.disabled = currentStep === 1;
            nextBtn.textContent = (currentStep === totalSteps) ? 'Soumettre' : 'Suivant';
        }

        function validateStep(stepNumber) {
            const currentStepDiv = steps.find(step => parseInt(step.dataset.step) === stepNumber);
            let isValid = true;
            currentStepDiv.querySelectorAll('[required]').forEach(input => {
                input.classList.remove('border-red-500');
                if ((input.type === 'checkbox' && !input.checked) || (input.type !== 'checkbox' && !input.value.trim())) {
                    isValid = false;
                    input.classList.add('border-red-500');
                }
            });
            return isValid;
        }

        function updateSummary() {
            const summaryContainer = form.querySelector('#summary');
            const labels = {'nom_complet': 'Nom','date_naissance': 'Naissance','sexe': 'Sexe','ville': 'Ville','profession': 'Profession','telephone': 'Téléphone','email': 'Email','type_formation': 'Modalité','horaire': 'Horaire','duree': 'Durée','formation_id': 'Formation','source_decouverte': 'Source','motivation': 'Message'};
            const formData = new FormData(form);
            let html = '<dl class="divide-y divide-white/10">';
            for (let [key, value] of formData.entries()) {
                let displayValue = value.toString().trim().replace(/_/g, ' ');
                if (key === 'formation_id' && value) {
                    const option = form.querySelector(`#formation_id option[value="${value}"]`);
                    displayValue = option ? option.textContent.trim() : 'N/A';
                }
                if (displayValue && labels[key]) {
                    html += `<div class="py-2.5 sm:grid sm:grid-cols-3 sm:gap-4"><dt class="text-sm font-medium text-neutral-300">${labels[key]}</dt><dd class="mt-1 text-sm text-white sm:mt-0 sm:col-span-2 font-light capitalize">${displayValue}</dd></div>`;
                }
            }
            html += '</dl>';
            summaryContainer.innerHTML = html;
        }

        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (currentStep === totalSteps) {
                if(validateStep(currentStep)) form.submit(); // Soumet le formulaire si c'est la dernière étape
                return;
            }

            if (validateStep(currentStep)) {
                currentStep++;
                if (currentStep === totalSteps) updateSummary();
                updateUI();
            }
        });

        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (currentStep > 1) {
                currentStep--;
                updateUI();
            }
        });

        updateUI();
    });
    </script>
</body>
</html>