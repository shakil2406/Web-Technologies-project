// Wait until the page is loaded
window.onload = function() {
    document.getElementById("PatientForm").addEventListener("submit", validateForm);
};

function validateForm(e) {
    let isValid = true;

    // Clear previous error messages
    document.getElementById("fnameErrorr").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("genderError").innerHTML = "";
    document.getElementById("additionalInfoError")?.remove(); // optional if missing
    document.getElementById("specializationError")?.remove();
    document.getElementById("addressError")?.remove();

    // Full Name Validation
    let fullName = document.getElementById("fullName").value.trim();
    if(fullName === "") {
        document.getElementById("fnameErrorr").innerHTML = "Please enter your full name";
        isValid = false;
    }

    // Email Validation
    let email = document.getElementById("email").value.trim();
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if(email === "") {
        document.getElementById("emailError").innerHTML = "Please enter your email";
        isValid = false;
    } else if(!emailPattern.test(email)) {
        document.getElementById("emailError").innerHTML = "Invalid email format";
        isValid = false;
    }

    // Password Validation
    let password = document.getElementsByName("password")[0].value.trim();
    if(password === "") {
        alert("Please enter your password");
        isValid = false;
    } else if(password.length < 6) {
        alert("Password must be at least 6 characters");
        isValid = false;
    }

    // Gender Validation
    let gender = document.querySelector('input[name="gender"]:checked');
    if(!gender) {
        document.getElementById("genderError").innerHTML = "Please select your gender";
        isValid = false;
    }

    // Address Validation
    let address = document.getElementById("address").value.trim();
    if(address === "") {
        if(!document.getElementById("addressError")) {
            let p = document.createElement("p");
            p.id = "addressError";
            p.className = "error-message";
            document.getElementById("address").parentNode.appendChild(p);
        }
        document.getElementById("addressError").innerHTML = "Please enter your address";
        isValid = false;
    }

    // Medical Information Validation
    let additionalInfo = document.getElementById("additionalInfo").value.trim();
    if(additionalInfo === "") {
        if(!document.getElementById("additionalInfoError")) {
            let p = document.createElement("p");
            p.id = "additionalInfoError";
            p.className = "error-message";
            document.getElementById("additionalInfo").parentNode.appendChild(p);
        }
        document.getElementById("additionalInfoError").innerHTML = "Please enter medical information";
        isValid = false;
    }

    // Specialization Validation
    let specialization = document.getElementById("specialization").value;
    if(specialization === "") {
        if(!document.getElementById("specializationError")) {
            let p = document.createElement("p");
            p.id = "specializationError";
            p.className = "error-message";
            document.getElementById("specialization").parentNode.appendChild(p);
        }
        document.getElementById("specializationError").innerHTML = "Please select specialization";
        isValid = false;
    }

    // If the form is invalid, prevent submission
    if(!isValid) {
        e.preventDefault();
    }
}
