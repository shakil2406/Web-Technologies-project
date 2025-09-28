window.onload = function(){
document.getElementById("updatePasswordForm").addEventListener("submit", validatePasswordForm);
}
function validatePasswordForm(e) {
    let isValid = true;

    
    let fullname = document.getElementById("fullname").value.trim();
    if (fullname === "") {
        document.getElementById("fnameErrorr").innerHTML = "Please enter your username";
        isValid = false;
    } else {
        document.getElementById("fnameErrorr").innerHTML = "";
    }

    
    let oldPassword = document.getElementById("oldPassword").value.trim();
    if (oldPassword === "") {
        document.getElementById("opassErrorr").innerHTML = "Please enter old password";
        isValid = false;
    } else {
        document.getElementById("opassErrorr").innerHTML = "";
    }

   
    let newPassword = document.getElementById("newPassword").value.trim();
    if (newPassword === "") {
        document.getElementById("npassErrorr").innerHTML = "Please enter new password";
        isValid = false;
    } else if (newPassword.length < 6) {
        document.getElementById("npassErrorr").innerHTML = "New password must be at least 6 characters";
        isValid = false;
    } else {
        document.getElementById("npassErrorr").innerHTML = "";
    }

    
    let confirmPassword = document.getElementById("confirmPassword").value.trim();
    if (confirmPassword === "") {
        document.getElementById("cpassErrorr").innerHTML = "Please confirm your new password";
        isValid = false;
    } else if (confirmPassword !== newPassword) {
        document.getElementById("cpassErrorr").innerHTML = "Passwords do not match";
        isValid = false;
    } else {
        document.getElementById("cpassErrorr").innerHTML = "";
    }

   
    if (!isValid) {
        e.preventDefault();
    }
}
