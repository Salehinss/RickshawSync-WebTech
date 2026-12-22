function validateAdminAccount() {
    var id = document.getElementById("recordId").value;
    return validateAccount(id == "");
}

function validateFareForm() {
    var from = document.getElementById("fareFrom");
    var to = document.getElementById("fareTo");
    var rate = document.getElementById("fareRate");

    if (from.value == "" || to.value == "" || !from.validity.valid || !to.validity.valid || Number(to.value) <= Number(from.value)) {
        return showError("Enter a distance range from 0 to 10 km. The end must be greater than the start.");
    }
    if (rate.value == "" || !rate.validity.valid) {
        return showError("Enter a fare from 10 to 200 taka per km.");
    }
    return true;
}

function validateChargingStation() {
    var name = document.getElementById("stationName").value.trim();
    var area = document.getElementById("stationArea").value.trim();
    var address = document.getElementById("stationAddress").value.trim();
    if (name == "" || area == "" || address == "") {
        return showError("Enter the station name, area and address.");
    }
    return true;
}

function updateComplaint() {
    if (document.getElementById("inputStatus").value == "") {
        return showError("Select an action.");
    }
    return true;
}

function validateRickshawRegistration() {
    var number = document.getElementById("rickNo").value.trim();
    var name = document.getElementById("riderName").value.trim();
    var nid = document.getElementById("riderNid").value.trim();
    var phone = document.getElementById("riderPhn").value.trim();
    var area = document.getElementById("riderArea").value.trim();
    var station = document.getElementById("station").value;

    if (!/^R-[0-9]{3}$/.test(number)) {
        return showError("Use R- followed by three digits, for example R-101.");
    }
    if (name == "" || area == "") {
        return showError("Please enter the rider name and area.");
    }
    if (!/^[0-9]+$/.test(nid) || (nid.length != 10 && nid.length != 13 && nid.length != 17)) {
        return showError("NID must contain 10, 13 or 17 digits.");
    }
    if (!/^01[0-9]{9}$/.test(phone)) {
        return showError("Enter a valid 11-digit phone number.");
    }
    if (station == "") {
        return showError("Select a charging station.");
    }
    return true;
}

function getRecords() {
    var list = document.getElementById("recordType");
    document.getElementById("records").innerHTML = "";
    getData(list.dataset.page + "?data=1&type=" + list.value);
}

function showRecords() {
    var type = document.getElementById("recordType").value;
    var section = document.getElementById(type);
    document.getElementById("records").innerHTML = section.innerHTML;
}

function startRecords() {
    var type = new URLSearchParams(location.search).get("type");
    var list = document.getElementById("recordType");
    list.value = type;
    if (list.selectedIndex == -1) {
        list.selectedIndex = 0;
    }
    getRecords();
}

function showDashboard(result) {
    document.getElementById("customers").textContent = result.querySelector("#customers").textContent;
    document.getElementById("employees").textContent = result.querySelector("#employees").textContent;
    document.getElementById("rickshaws").textContent = result.querySelector("#rickshaws").textContent;
    document.getElementById("pending").textContent = result.querySelector("#pending").textContent;
}
