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
            const file = field.files?.[0];
            const value = file ? file.name : field.value.trim();
            const isValid = pattern && value !== '' && pattern.test(value);
            let error = isValid ? '' : 'Vérifiez la valeur saisie.';

            // La regex vérifie le nom du fichier. Sa taille se lit en octets.
            if (field.type === 'file') {
                if (!file) {
                    error = 'Sélectionnez un fichier.';
                } else if (file.size > 2000000) {
                    error = 'Le fichier dépasse la limite de 2 Mo.';
                } else if (!isValid) {
                    error = 'Choisissez un fichier PDF, PNG ou JPG.';
                }

                const message = form.querySelector('#messageFichier');
                message.textContent = file ? error || 'Fichier sélectionné : ' + file.name : '';
                message.classList.toggle('text-danger', Boolean(file && error));
            }

            field.setCustomValidity(error);
            field.setAttribute('aria-invalid', String(Boolean(error)));
            if (error) formIsValid = false;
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
