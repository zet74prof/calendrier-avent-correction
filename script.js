// Révélation du message au clic sur une case (étape 4)
document.querySelectorAll('.case').forEach(function (uneCase) {
    uneCase.style.cursor = 'pointer';
    uneCase.addEventListener('click', function () {
        const message = uneCase.querySelector('.message');
        if (message) {
            message.hidden = !message.hidden;
        }
    });
});

// Bonus : révélation automatique des cases déjà passées au chargement
const maintenant = new Date();
const mois  = maintenant.getMonth();   // 0 = janvier ... 11 = décembre !
const jour  = maintenant.getDate();
// En décembre : ouvrir jusqu'au jour actuel ; hors décembre (mode démo) : tout ouvrir
const jourLimite = (mois === 11) ? jour : 24;

document.querySelectorAll('.case').forEach(function (uneCase) {
    const numero  = parseInt(uneCase.querySelector('.numero').textContent, 10);
    const message = uneCase.querySelector('.message');
    if (message && numero <= jourLimite) {
        message.hidden = false;
    }
});
