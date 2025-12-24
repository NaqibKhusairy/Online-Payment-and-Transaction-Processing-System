function searchHistory() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let table = document.getElementById("HistoryTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) { 
        let cols = rows[i].getElementsByTagName("td");
        let match = false;

        for (let j = 0; j < cols.length; j++) {
            if (cols[j].innerHTML.toLowerCase().indexOf(input) > -1) {
                match = true;
                break;
            }
        }

        rows[i].style.display = match ? "" : "none";
    }
}


document.addEventListener('DOMContentLoaded', function() {

    const dialog = document.querySelector('.dialog');
    const closeButton = document.querySelector('.close-button');

    document.querySelectorAll('.open-button').forEach(button => {
        button.addEventListener('click', function() {

            document.getElementById('d_userid').value = this.dataset.username;
            document.getElementById('d_fullname').value = this.dataset.name;
            document.getElementById('d_email').value = this.dataset.email;
            document.getElementById('d_phone').value = this.dataset.phone;
            
            dialog.showModal();
        });
    });

    closeButton.addEventListener('click', function() {
        dialog.close();
    });
});