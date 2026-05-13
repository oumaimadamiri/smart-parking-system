function update() {
    fetch('../api/api.php')
        .then(response => response.json())
        .then(data => {
            document.getElementById('PLACE1').innerText = 'PLACE 1'/*: ${data.PLACE1}*/;
            document.getElementById('PLACE2').innerText = 'PLACE 2';
            document.getElementById('PLACE3').innerText = 'PLACE 3';
            const place1Element = document.getElementById('PLACE1');
            place1Element.classList.remove('occupe', 'disponible');
            place1Element.classList.add(data.PLACE1 === 'occupe' ? 'occupe' : 'disponible');
            
            const place2Element = document.getElementById('PLACE2');
            place2Element.classList.remove('occupe', 'disponible');
            place2Element.classList.add(data.PLACE2 === 'occupe' ? 'occupe' : 'disponible');
            
            const place3Element = document.getElementById('PLACE3');
            place3Element.classList.remove('occupe', 'disponible');
            place3Element.classList.add(data.PLACE3 === 'occupe' ? 'occupe' : 'disponible');
        })
        .catch(error => console.error('Erreur lors de la récupération des données :', error));
}

update();
setInterval(update, 1000);