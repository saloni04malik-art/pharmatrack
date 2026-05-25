/* -----------------------------
   USER REGISTRATION VALIDATION
------------------------------*/
function validateUserRegister() {

    var uname = document.getElementById("uname").value;
    if (uname === "") {
        alert("Please enter your name");
        return false;
    }

    var email = document.getElementById("uemail").value;
    var email_pattern = /^([a-zA-Z0-9._]+)@([a-zA-Z]+)\.([a-zA-Z]+)$/;

    if (email === "") {
        alert("Please enter your email");
        return false;
    }

    if (email_pattern.test(email) == false) {
        alert("Entered wrong email");
        return false;
    }

    var password = document.getElementById("upassword").value;
    var password_pattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{6,20}$/;

    if (password === "") {
        alert("Please enter password");
        return false;
    }

    if (password_pattern.test(password) == false) {
        alert("Password must contain uppercase, lowercase and number");
        return false;
    }

    return true;
}



/* -----------------------------
   PHARMACY REGISTRATION
------------------------------*/
function validatePharmacyRegister() {

    var pname = document.getElementById("pname").value;
    if (pname === "") {
        alert("Please enter pharmacy name");
        return false;
    }

    var email = document.getElementById("pemail").value;
    var email_pattern = /^([a-zA-Z0-9._]+)@([a-zA-Z]+)\.([a-zA-Z]+)$/;

    if (email === "") {
        alert("Please enter email");
        return false;
    }

    if (email_pattern.test(email) == false) {
        alert("Entered wrong email");
        return false;
    }

    var pw = document.getElementById("ppassword").value;
    var pw_pattern = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{6,20}$/;

    if (pw === "") {
        alert("Please enter password");
        return false;
    }

    if (pw_pattern.test(pw) == false) {
        alert("Password must contain uppercase, lowercase and number");
        return false;
    }

    var phone = document.getElementById("phone").value;
    var phone_pattern = /^[7-9]{1}[0-9]{9}$/;

    if (phone === "") {
        alert("Please enter phone number");
        return false;
    }

    if (phone_pattern.test(phone) == false) {
        alert("Invalid phone number it must be 10 digits starting with 7, 8 or 9");
        return false;
    }

    var address = document.getElementById("address").value;
    if (address === "") {
        alert("Please enter address");
        return false;
    }

    return true;
}



/* -----------------------------
   USER LOGIN
------------------------------*/
function validateUserLogin() {

    var email = document.getElementById("uemail").value;
    var pass = document.getElementById("upassword").value;

    if (email === "") {
        alert("Please enter email");
        return false;
    }

    if (pass === "") {
        alert("Please enter password");
        return false;
    }

    return true;
}



/* -----------------------------
   PHARMACY LOGIN
------------------------------*/
function validatePharmacyLogin() {

    var email = document.getElementById("pemail").value;
    var pass = document.getElementById("ppassword").value;

    if (email === "") {
        alert("Please enter email");
        return false;
    }

    if (pass === "") {
        alert("Please enter password");
        return false;
    }

    return true;
}
