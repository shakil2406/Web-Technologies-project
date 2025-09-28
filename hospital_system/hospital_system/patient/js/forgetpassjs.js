// Attach submit event listener
window.onload = function() {
    document.getElementById("forgetPasswordForm").addEventListener("submit", validateForgetPasswordForm);
};

function validateForgetPasswordForm(e) {
    let isValid = true;

    // Clear previous error messages
    document.getElementById("fnameErrorr").innerHTML = "";
    document.getElementById("passErrorr").innerHTML = "";
    document.getElementById("newpassErrorr").innerHTML = "";

    // Username validation
    const fullname = document.getElementById("fullname").value.trim();
    if(fullname === "") {
        document.getElementById("fnameErrorr").innerHTML = "Please enter your username";
        isValid = false;
    }

    // New password validation
    const newPassword = document.getElementById("newPassword").value.trim();
    if(newPassword === "") {
        document.getElementById("passErrorr").innerHTML = "Please enter new password";
        isValid = false;
    } else if(newPassword.length < 6) {
        document.getElementById("passErrorr").innerHTML = "Password must be at least 6 characters";
        isValid = false;
    }

    // Confirm password validation
    const confirmPassword = document.getElementById("confirmPassword").value.trim();
    if(confirmPassword === "") {
        document.getElementById("newpassErrorr").innerHTML = "Please confirm your new password";
        isValid = false;
    } else if(confirmPassword !== newPassword) {
        document.getElementById("newpassErrorr").innerHTML = "Passwords do not match";
        isValid = false;
    }

    // Prevent form submission if any validation failed
    if(!isValid) {
        e.preventDefault();
    }
}
