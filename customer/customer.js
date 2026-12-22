function chooseRickshaw() {
    var list = document.getElementById("bookingRickshaw");
    var option = list.options[list.selectedIndex];
    document.getElementById("bookingArea").value = option.dataset.area || "";
}

function validateDayBooking() {
    var date = document.getElementById("bookingDate");
    var area = document.getElementById("bookingArea").value.trim();
    var pickup = document.getElementById("bookingPickup").value.trim();

    if (date.value == "" || date.value < date.min) {
        return showError("Please select a date at least one day from today.");
    }
    if (document.getElementById("bookingRickshaw").value == "" || area == "") {
        return showError("Please select a registered rickshaw.");
    }
    if (pickup == "") {
        return showError("Please enter the pickup address.");
    }
    return true;
}

function validateComplaint() {
    var number = document.getElementById("complaintRickshaw").value.trim();
    var rider = document.getElementById("complaintRider").value.trim();
    var details = document.getElementById("complaintDetails").value.trim();

    if (!/^R-[0-9]{3}$/.test(number)) {
        return showError("Enter a rickshaw number like R-101.");
    }
    if (rider == "" || details == "") {
        return showError("Please enter the rider name and complaint details.");
    }
    return true;
}

function validateDonation() {
    var amount = document.getElementById("donationAmount");
    if (amount.value == "" || !amount.validity.valid) {
        return showError("Enter a valid amount of at least 1 taka.");
    }
    return true;
}

function calculateFare() {
    var distance = Number(document.getElementById("distanceKm").value);
    var result = document.getElementById("fareResult");
    var rows = document.getElementById("fareRows").rows;
    if (distance <= 0 || isNaN(distance)) {
        result.textContent = "Please enter a valid distance.";
        return;
    }
    for (var i = 0; i < rows.length; i++) {
        var cells = rows[i].cells;
        if (cells.length == 3 && distance >= Number(cells[0].textContent) && distance <= Number(cells[1].textContent)) {
            var fare = distance * Number(cells[2].textContent);
            result.textContent = "Estimated fare: ৳" + fare.toFixed(2);
            return;
        }
    }
    result.textContent = "No fare has been set for this distance.";
}

function searchAvailability() {
    var area = document.getElementById("areaSearch").value.trim();
    getData("availability.php?data=1&area=" + encodeURIComponent(area));
}

function showAllRickshaws() {
    document.getElementById("areaSearch").value = "";
    searchAvailability();
}

function showDashboard(result) {
    document.getElementById("bookings").textContent = result.querySelector("#bookings").textContent;
    document.getElementById("complaints").textContent = result.querySelector("#complaints").textContent;
    document.getElementById("donations").textContent = result.querySelector("#donations").textContent;
    document.getElementById("rickshaws").textContent = result.querySelector("#rickshaws").textContent;
}
