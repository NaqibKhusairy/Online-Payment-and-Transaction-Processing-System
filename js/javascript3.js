function toggleAmount() {
    let amt = document.getElementById("walletAmount");
    let real = amt.getAttribute("data-amount");

    if (amt.innerText.includes("*")) {
        amt.innerText = "RM " + real;
    } else {
        amt.innerText = "RM ****";
    }
}
