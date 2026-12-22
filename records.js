function selectRow(row) {
    var previous = document.querySelector("tr.selected");
    if (previous) {
        previous.className = "";
    }
    row.className = "selected";
    var form = document.getElementById("recordForm");
    form.reset();
    document.getElementById("recordId").value = row.dataset.id;
    document.getElementById("error").textContent = "";

    for (var i = 0; i < row.cells.length; i++) {
        var cell = row.cells[i];
        var field = document.getElementById("results").rows[0].cells[i].dataset.field;
        if (field) {
            var input = document.getElementById(field);
            if (cell.dataset.value != null) {
                input.value = cell.dataset.value;
            } else {
                input.value = cell.textContent;
            }
        }
    }
    var save = document.getElementById("save");
    if (save && save.dataset.update) {
        save.textContent = save.dataset.update;
    }
    var create = document.getElementById("create");
    if (create) {
        create.hidden = true;
    }
    form.scrollIntoView({block: "nearest"});
}

function clearRecord() {
    document.getElementById("recordForm").reset();
    document.getElementById("recordId").value = "";
    document.getElementById("error").textContent = "";
    var row = document.querySelector("tr.selected");
    if (row) {
        row.className = "";
    }
    var save = document.getElementById("save");
    if (save && save.dataset.add) {
        save.textContent = save.dataset.add;
    }
    var create = document.getElementById("create");
    if (create) {
        create.hidden = false;
    }
}

function validateRecord(event, validate) {
    var button = event.submitter;
    if (!button) {
        return false;
    }
    var action = button.value;
    var id = document.getElementById("recordId").value;
    if (id == "" && action != "save" && action != "create") {
        return showError("Double-click a row first.");
    }
    if (action == "delete" || action == "reject") {
        return confirm("Are you sure you want to " + action + " the selected record?");
    }
    if (action == "approve") {
        return true;
    }
    return validate();
}

document.addEventListener("keydown", function (event) {
    if (event.key == "Enter" && event.target.matches("tr[data-id]")) {
        selectRow(event.target);
    }
});

document.addEventListener("click", function (event) {
    var row = event.target.closest("tr[data-id]");
    if (row && window.matchMedia("(pointer: coarse)").matches) {
        selectRow(row);
    }
});

var request;

function getData(url) {
    var xhttp = new XMLHttpRequest();
    request = xhttp;

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && request == xhttp) {
            var notice = document.getElementById("notice");
            if (this.status != 200 || this.responseText.indexOf('<p id="message"') != 0) {
                if (this.responseURL.indexOf("?expired=1") != -1) {
                    window.location.replace(this.responseURL);
                    return;
                }
                notice.textContent = "Could not load the page. Check Apache and MySQL.";
                notice.className = "notice error";
                notice.hidden = false;
                document.getElementById("page").hidden = false;
                return;
            }

            var result = document.createElement("div");
            result.innerHTML = this.responseText;
            var message = result.querySelector("#message");
            notice.textContent = message.textContent;
            notice.className = "notice " + message.className;
            notice.hidden = message.textContent == "";

            if (document.getElementById("recordType")) {
                showRecords();
            }
            if (document.getElementById("results")) {
                showTable(result);
            }
            if (document.getElementById("station")) {
                document.getElementById("station").innerHTML = result.querySelector("select").innerHTML;
            }
            if (document.getElementById("bookingRickshaw")) {
                document.getElementById("bookingRickshaw").innerHTML = result.querySelector("select").innerHTML;
                document.getElementById("bookingDate").min = result.querySelector("#tomorrow").textContent;
            }
            if (document.getElementById("areas")) {
                document.getElementById("areas").innerHTML = result.querySelector("datalist").innerHTML;
            }
            if (document.getElementById("fullname") && !document.getElementById("recordType")) {
                showProfile(result);
            }
            if (document.getElementById("rickshaws") && !document.getElementById("recordType")) {
                showDashboard(result);
            }
            document.getElementById("page").hidden = false;
        }
    };
    xhttp.open("GET", url, true);
    xhttp.send();
}

function showTable(result) {
    var table = document.getElementById("results");
    var body = table.tBodies[0];
    body.innerHTML = result.querySelector("tbody").innerHTML;

    if (body.rows.length == 0) {
        var cell = body.insertRow().insertCell();
        cell.colSpan = table.rows[0].cells.length;
        cell.className = "empty";
        cell.textContent = table.dataset.empty;
    }
}

function showProfile(result) {
    document.getElementById("fullname").value = result.querySelector("#name").textContent;
    document.getElementById("email").value = result.querySelector("#email").textContent;
    document.getElementById("phone").value = result.querySelector("#phone").textContent;
    if (document.getElementById("role")) {
        document.getElementById("role").value = result.querySelector("#role").textContent;
    }
}

window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        location.reload();
    }
});
