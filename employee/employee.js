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

function showDashboard(result) {
    document.getElementById("rickshaws").textContent = result.querySelector("#rickshaws").textContent;
    document.getElementById("employees").textContent = result.querySelector("#employees").textContent;
    document.getElementById("stations").textContent = result.querySelector("#stations").textContent;
}
