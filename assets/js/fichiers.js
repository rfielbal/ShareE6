const patterns = {
    fichier: /\.(pdf|png|jpe?g)$/i,
    user: /^[1-9]\d*$/,
};

document.querySelectorAll('[data-profile-validation]').forEach(form => {
    const fields = form.querySelectorAll('[data-validate]');
    const submitButton = form.querySelector('[type="submit"]');
    const classement = form.querySelector('[data-classement]');

    if (!submitButton) return;

    function validateForm() {
        let formIsValid = true;

        fields.forEach(field => {
            const fieldName = field.dataset.validate;
            const pattern = patterns[fieldName];

            let value = field.value.trim();
            if (field.type === 'file' && field.files.length > 0) {
                value = field.files[0].name;
            }

            const isValid = pattern
                && value !== ''
                && pattern.test(value);

            let error = '';
            if (field.type === 'file') {
                const file = field.files[0];
                const message = form.querySelector('#messageFichier');

                // La taille se vérifie en octets, séparément de l’extension.
                if (!file) {
                    error = 'Sélectionnez un fichier.';
                } else if (file.size > 2000000) {
                    error = 'Le fichier dépasse la limite de 2 Mo.';
                } else if (!isValid) {
                    error = 'Choisissez un fichier PDF, PNG ou JPG.';
                }

                message.textContent = '';
                message.classList.remove('text-danger');
                if (file && error) {
                    message.textContent = error;
                    message.classList.add('text-danger');
                } else if (file) {
                    message.textContent = 'Fichier sélectionné : ' + file.name;
                }
            } else if (!isValid) {
                error = 'Vérifiez la valeur saisie.';
            }

            field.setCustomValidity(error);
            field.setAttribute('aria-invalid', String(error !== ''));
            if (error !== '') {
                formIsValid = false;
            }
        });

        // Une seule case cochée suffit pour tout le groupe.
        if (classement && !classement.querySelector('input:checked')) {
            formIsValid = false;
        }

        submitButton.disabled = !formIsValid;
    }

    form.addEventListener('input', validateForm);
    form.addEventListener('change', validateForm);
    validateForm();
});
