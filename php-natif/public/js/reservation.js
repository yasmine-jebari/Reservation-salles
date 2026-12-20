document.addEventListener('DOMContentLoaded', function () {
    var date  = document.querySelector('input[name="date"]');
    var debut = document.querySelector('input[name="debut"]');
    var fin   = document.querySelector('input[name="fin"]');
    if (!date || !debut || !fin) return;

    // 1. Impossible de choisir une date passée dans le calendrier
    var now = new Date();
    date.min = now.getFullYear() + '-'
        + String(now.getMonth() + 1).padStart(2, '0') + '-'
        + String(now.getDate()).padStart(2, '0');

    // 2. Quand on choisit l'heure de début, la fin se remplit avec +1 h
    debut.addEventListener('change', function () {
        if (!debut.value || fin.value) return;
        var parties = debut.value.split(':');
        var h = parseInt(parties[0], 10) + 1;
        if (h > 23) return;
        fin.value = String(h).padStart(2, '0') + ':' + parties[1];
        verifier();
    });

    // 3. Message clair si la fin n'est pas après le début
    function verifier() {
        if (debut.value && fin.value && fin.value <= debut.value) {
            fin.setCustomValidity("L'heure de fin doit être après l'heure de début.");
        } else {
            fin.setCustomValidity('');
        }
    }
    debut.addEventListener('input', verifier);
    fin.addEventListener('input', verifier);
});