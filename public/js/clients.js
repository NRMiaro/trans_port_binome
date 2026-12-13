document.querySelectorAll('.form-delete-client').forEach(form => {
    form.addEventListener('submit', function (event) {
        const confirmation = confirm(
            'Voulez-vous vraiment supprimer ce client ?'
        );

        if (!confirmation) {
            event.preventDefault();
        }
    });
});