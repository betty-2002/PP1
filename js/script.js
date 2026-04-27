// Message produit ajouté disparaît après 2 secondes
setTimeout(function() {
    var msg = document.getElementById('message-ajout');
    if (msg) {
        msg.style.display = 'none';
    }
}, 2000);

// Confirmation avant supprimer un produit du panier
var boutonSupprimer = document.querySelectorAll('.btn-supprimer');
boutonSupprimer.forEach(function(bouton) {
    bouton.addEventListener('click', function(e) {
        if (!confirm('Voulez-vous supprimer ce produit du panier ?')) {
            e.preventDefault();
        }
    });
});