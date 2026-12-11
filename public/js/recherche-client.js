const recherche = document.getElementById('recherche');
const resultats = document.getElementById('resultats');

// Détecter chaque frappe
recherche.addEventListener('input', async function () {

    // Récupérer ce que l'utilisateur a tapé
    const valeur = recherche.value.trim();

    // Vider les résultats si la recherche est vide
    if (valeur === '') {
        resultats.innerHTML = '';
        return;
    }

    try {
        // Envoyer la recherche à FlightPHP
        const reponse = await fetch(
            '/client/recherche?recherche=' + encodeURIComponent(valeur)
        );

        // Récupérer les données JSON
        const clients = await reponse.json();

        // Vider les anciens résultats
        resultats.innerHTML = '';

        // Vérifier si aucun client n'a été trouvé
        if (clients.length === 0) {
            resultats.textContent = 'Aucun client trouvé.';
            return;
        }

        // Afficher chaque client
        clients.forEach(client => {
            const element = document.createElement('div');

            element.textContent =
                client.nom + ' - ' + client.telephone;

            resultats.appendChild(element);
        });

    } catch (erreur) {
        console.error('Erreur de recherche :', erreur);
        resultats.textContent = 'Une erreur est survenue.';
    }
});