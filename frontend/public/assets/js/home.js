function update() {
    fetch('apiHome.php')
        .then(response => response.json())
        .then(data => { 
            document.getElementById('capacite').innerText = data.capacite;
            document.getElementById('dispo').innerText = data.dispo;
            document.getElementById('occupees').innerText = data.occupees;
        })
        .catch(error => console.error('Erreur de récupération des données:', error));
}

window.onload = function() {
    update();
    setInterval(update, 1000); // Rafraîchir toutes les 3 secondes
}
