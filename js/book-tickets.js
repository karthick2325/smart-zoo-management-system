// ================= YOUR EXISTING CODE (FIXED) =================

// Prices
const PRICE = {
    standard: 500,
    vip: 1000
};

const CHILD_PRICE = {
    standard: 300,
    vip: 300
};

const SENIOR_PRICE = 200;

// Get inputs safely
const adultInput  = document.querySelectorAll(".count-row input")[0];
const childInput  = document.querySelectorAll(".count-row input")[1];
const seniorInput = document.querySelectorAll(".count-row input")[2];

const totalBox = document.querySelector(".total b");
const tierRadios = document.querySelectorAll("input[name='tier']");

// ================= CALCULATION =================
function calculateTotal() {

    let adults  = parseInt(adultInput.value) || 0;
    let kids    = parseInt(childInput.value) || 0;
    let seniors = parseInt(seniorInput.value) || 0;

    let selectedTier = document.querySelector("input[name='tier']:checked");

    if (!selectedTier) {
        totalBox.innerHTML = "₹0.00";
        return;
    }

    let tier = selectedTier.value;

    let adultTotal   = adults * PRICE[tier];
    let childrenTotal= kids * CHILD_PRICE[tier];
    let seniorTotal  = seniors * SENIOR_PRICE;

    let totalCost = adultTotal + childrenTotal + seniorTotal;

    totalBox.innerHTML = "₹" + totalCost.toFixed(2);
}

// Event listeners
adultInput.addEventListener("input", calculateTotal);
childInput.addEventListener("input", calculateTotal);
seniorInput.addEventListener("input", calculateTotal);

tierRadios.forEach(radio => {
    radio.addEventListener("change", calculateTotal);
});


// ================= FINAL TICKET GENERATION =================

function generateTicket(){

    let date = document.querySelector("input[name='visit_date']").value;
    let adults   = adultInput.value;
    let children = childInput.value;
    let seniors  = seniorInput.value;

    let tierRadio = document.querySelector("input[name='tier']:checked");

    if(!date || !tierRadio || (Number(adults)+Number(children)+Number(seniors)) === 0){
        alert("Please select Date, Ticket Count and Tier!");
        return;
    }

    let total = totalBox.innerText.replace("₹","").trim();

    fetch("../php/confirm-booking.php", {   // ✅ corrected file
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body:
            "visit_date=" + encodeURIComponent(date) +
            "&adults="    + encodeURIComponent(adults) +
            "&children="  + encodeURIComponent(children) +
            "&seniors="   + encodeURIComponent(seniors) +
            "&tier="      + encodeURIComponent(tierRadio.value)
    })
    .then(res => res.text())
    .then(res => {
        window.location.href = "../zoo-visitor-dashboard.php";
    })
    .catch(() => {
        alert("Server error while booking ticket");
    });
}
