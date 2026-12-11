const recherche = document.getElementById('recherche');
const resultats = document.getElementById('resultat');
const selectClient = document.getElementById('id_client');

recherche.addEventListener('input', async function () {

    const valeur = recherche.value.trim();

    if (valeur === '') {
        resultats.innerHTML = '';
        return;
    }

    try {
        const reponse = await fetch(
            '/client/recherche?recherche=' + encodeURIComponent(valeur)
        );

        if (!reponse.ok) {
            throw new Error('Erreur HTTP : ' + reponse.status);
        }

        const clients = await reponse.json();

        resultats.innerHTML = '';

        if (clients.length === 0) {
            resultats.textContent = 'Aucun client trouvé.';
            return;
        }

        clients.forEach(client => {

            const element = document.createElement('div');

            element.textContent = client.nom + ' - ' + client.telephone;

            element.style.cursor = 'pointer';

            // Sélectionner le client en cliquant sur son résultat
            element.addEventListener('click', function () {

                selectClient.value = client.id_client;

                resultats.innerHTML = '';
                recherche.value = client.nom;
            });

            resultats.appendChild(element);
        });

    } catch (erreur) {
        console.error('Erreur de recherche :', erreur);
        resultats.textContent = 'Une erreur est survenue.';
    }
});