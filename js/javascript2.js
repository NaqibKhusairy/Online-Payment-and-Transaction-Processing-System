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

document.querySelectorAll(".printbtn").forEach(btn => {
    btn.addEventListener("click", function() {

        const paymentID = this.dataset.paymentid;
        const username  = this.dataset.username;
        const date      = this.dataset.date;
        const payfor    = this.dataset.payfor;
        const amount    = this.dataset.amount;

        let win = window.open('', '', 'width=700,height=600');

        win.document.write(`
        <html>
        <head>
            <title>Payment Receipt</title>
            <style>
                body{font-family:Arial;padding:20px}
                h2{text-align:center}
                table{width:100%;border-collapse:collapse}
                td,th{border:1px solid #000;padding:8px}
            </style>
        </head>
        <body>
            <h2>OPTPS Payment Receipt</h2>
            <table>
                <tr><th>Username</th><td>${username}</td></tr>
                <tr><th>Date</th><td>${date}</td></tr>
                <tr><th>Payment For</th><td>${payfor}</td></tr>
                <tr><th>Amount</th><td>RM ${amount}</td></tr>
            </table>
        </body>
        </html>
        `);

        win.document.close();
        win.print();
    });
});

function toggleAmount() {
    let amt = document.getElementById("walletAmount");
    let real = amt.getAttribute("data-amount");

    if (amt.innerText.includes("*")) {
        amt.innerText = "RM " + real;
    } else {
        amt.innerText = "RM ****";
    }
}

document.querySelectorAll(".detailBtn").forEach(btn=>{
    btn.addEventListener("click",function(){
        document.getElementById("dUser").innerText   = this.dataset.user;
        document.getElementById("dDate").innerText   = this.dataset.date;
        document.getElementById("dPayfor").innerText = this.dataset.payfor;
        document.getElementById("dAmount").innerText = this.dataset.amount;
    });
});


document.addEventListener('DOMContentLoaded', function() {

    const dialog = document.querySelector('.dialog');
    const closeButton = document.querySelector('.close-button');

    document.querySelectorAll('.open-button').forEach(button => {
        button.addEventListener('click', function() {
            
            dialog.showModal();
        });
    });

    closeButton.addEventListener('click', function() {
        dialog.close();
    });

    // Auto-open dialog if URL contains ?openDialog=true
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('openDialog') === 'true') {
        dialog.showModal();
    }

});

function setAmount(val) {
    document.getElementById("amountInput").value = val;
}

function submitCard(method){
    let card = prompt("Enter your 16-digit card number:");

    if(card === null) return;

    if(!/^[0-9]{16}$/.test(card)){
        alert("Invalid card number.");
        return;
    }

    document.getElementById("method").value = method;
    document.getElementById("cardNo").value = card;
    document.addmoneyForm.submit();
}

function submitFPX(){
    document.getElementById("method").value = "fpx";
    document.addmoneyForm.submit();
}

// Toggle password visibility
document.getElementById('showPassword').addEventListener('change', function() {
    const passwordField = document.getElementById('password');
    if (this.checked) {
        passwordField.type = 'text';
    } else {
        passwordField.type = 'password';
    }
});

