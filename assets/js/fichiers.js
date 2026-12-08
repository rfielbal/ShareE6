const champ = document.getElementById('fichier');
const message = document.getElementById('messageFichier');

// Exécute les contrôles sur les pages contenant le formulaire.
if (champ && message) {
    champ.addEventListener('change', function () {
        const fichier = champ.files[0];

        // Efface l'erreur précédente à chaque nouvelle sélection.
        champ.setCustomValidity('');
        message.textContent = '';
        message.classList.remove('text-danger');

        if (!fichier) {
            return;
        }

        const extensions = ['pdf', 'png', 'jpg', 'jpeg'];
        const extension = fichier.name.split('.').pop().toLowerCase();
        let erreur = '';

        // Vérifie la taille en octets, puis l'extension du fichier.
        if (fichier.size > 2000000) {
            erreur = 'Le fichier dépasse la limite de 2 Mo.';
        } else if (!extensions.includes(extension)) {
            erreur = 'Choisissez un fichier PDF, PNG ou JPG.';
        }

        // Bloque l'envoi du formulaire si une erreur est présente.
        champ.setCustomValidity(erreur);

        if (erreur) {
            message.textContent = erreur;
            message.classList.add('text-danger');
        } else {
            // Affiche le nom sans interpréter de HTML.
            message.textContent = 'Fichier sélectionné : ' + fichier.name;
        }
    });
}