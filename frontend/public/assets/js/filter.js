document.addEventListener('DOMContentLoaded', () => {
    const filterForm = document.getElementById('filter-form');
    const filterId = document.getElementById('filter-id');
    const filterIdv = document.getElementById('filter-idv');
    const filterDateE = document.getElementById('filter-dateE');
    const filterDateS = document.getElementById('filter-dateS');
    const filterDuree = document.getElementById('filter-duree');
    const table = document.getElementById('vehicle-table').getElementsByTagName('tbody')[0];

    filterForm.addEventListener('input', () => {
        const id = filterId.value.toLowerCase();
        const idv = filterIdv.value.toLowerCase();
        const dateE = filterDateE.value;
        const dateS = filterDateS.value;
        const dureeValue = parseInt(filterDuree.value);
        const dureeOption = document.querySelector('input[name="duree-option"]:checked').value;

        for (let row of table.rows) {
            let showRow = true;

            if (id && !row.getAttribute('data-id').toLowerCase().includes(id)) {
                showRow = false;
            }
            if (idv && !row.getAttribute('data-idv').toLowerCase().includes(idv)) {
                showRow = false;
            }
            if (dateE && row.getAttribute('data-datee') < dateE) {
                showRow = false;
            }
            if (dateS && row.getAttribute('data-dates') > dateS) {
                showRow = false;
            }

            const rowDuree = parseInt(row.getAttribute('data-duree'));
            switch (dureeOption) {
                case 'max':
                    if (dureeValue && rowDuree > dureeValue) {
                        showRow = false;
                    }
                    break;
                case 'min':
                    if (dureeValue && rowDuree < dureeValue) {
                        showRow = false;
                    }
                    break;
                case 'egal':
                    if (dureeValue && rowDuree !== dureeValue) {
                        showRow = false;
                    }
                    break;
            }

            row.style.display = showRow ? '' : 'none';
        }
    });
});
