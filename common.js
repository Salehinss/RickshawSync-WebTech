function showError(message) {
    var errorBox = document.getElementById("error");
    errorBox.className = "error";
    errorBox.textContent = message;
    return false;
}

function validateAccount(newAccount) {
    var name = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email");
    var phone = document.getElementById("phone").value.trim();
    var role = document.getElementById("role");
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm").value;

    if (name == "") {
        return showError("Please enter your full name.");
    }
    if (email.value.trim() == "" || email.validity.typeMismatch || email.value.indexOf(".") == -1) {
        return showError("Please enter a valid email address.");
    }
    if (!/^01[0-9]{9}$/.test(phone)) {
        return showError("Enter an 11-digit phone number starting with 01.");
    }
    if (role && role.value == "") {
        return showError("Please select an employee role.");
    }
    if ((newAccount || password != "") && password.trim().length < 6) {
        return showError("Password must contain at least 6 characters.");
    }
    if (password !== confirm) {
        return showError("The passwords do not match.");
    }
    return true;
}

function showNewPassword(checked) {
    var type = checked ? "text" : "password";
    document.getElementById("password").type = type;
    document.getElementById("confirm").type = type;
}

function validateSignup() {
    if (!validateAccount(true)) {
        return false;
    }
    if (!document.getElementById("terms").checked) {
        return showError("Please agree to the Terms and Conditions.");
    }
    return sendAuth(false);
}

function validateEmployeeSignup() {
    if (document.getElementById("role").value == "") {
        return showError("Please select your preferred role.");
    }
    return validateSignup();
}

function validateAdminSignup() {
    return validateSignup();
}

function validateLogin(emailId, passwordId, errorId) {
    var email = document.getElementById(emailId).value.trim();
    var password = document.getElementById(passwordId).value;
    document.getElementById(errorId).textContent = "";

    if (email == "" || email.indexOf("@") == -1 || email.indexOf(".") == -1) {
        return showError("Please enter a valid email address.");
    }
    if (password == "") {
        return showError("Please enter your password.");
    }
    return sendAuth(false);
}

function validateAdminLogin() {
    return validateLogin("adminEmail", "adminPassword", "error");
}

function sendAuth(first) {
    var form = document.getElementById("authForm");
    var button = document.getElementById("first");
    var page = "auth.php";

    if (button) {
        button.hidden = true;
    }
    if (first) {
        page = "first-admin.php";
    }

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4) {
            if (this.status == 403) {
                showError("The first admin must be confirmed on localhost.");
            } else if (this.status != 200) {
                showError("Check Apache and MySQL.");
            } else if (this.responseURL.indexOf(".html") != -1) {
                window.location.href = this.responseURL;
            } else if (this.responseText == "first") {
                showError("No admin has been approved yet. Confirm this first account on localhost.");
                button.hidden = false;
            } else {
                showError(this.responseText);
            }
        }
    };
    xhttp.open("POST", page, true);
    xhttp.send(new FormData(form));
    return false;
}

if (document.getElementById("authForm")) {
    if (location.search == "?registered=1") {
        var messageBox = document.getElementById("error");
        messageBox.className = "success";
        messageBox.textContent = "Account created. Please log in.";
        if (document.body.className != "customer") {
            messageBox.textContent = "Signup submitted. Admin confirmation is required.";
        }
    }
    if (location.search == "?confirmed=1") {
        var notice = document.getElementById("error");
        notice.className = "success";
        notice.textContent = "First admin confirmed. Please log in.";
    }
    if (location.search == "?expired=1") {
        showError("Please log in to continue.");
    }
}
