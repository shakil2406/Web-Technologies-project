window.onload = function(){
document.getElementById("updateProfileForm").addEventListener("submit", validateUpdateProfileForm);
}
function validateUpdateProfileForm(e) {
    let isValid = true;

    // Clear previous error messages
    const errorFields = ["fnameErrorr","classErrorr","addresserror","genderError","medicalInfoError"];
    errorFields.forEach(id => {
        document.getElementById(id).innerHTML = "";
    });

    // Full Name validation
    const fullname = document.getElementById("fullname").value.trim();
    if(fullname === "") {
        document.getElementById("fnameErrorr").innerHTML = "Please enter your full name";
        isValid = false;
    }

    // Email validation
    const email = document.getElementById("email").value.trim();
    if(email === "") {
        document.getElementById("classErrorr").innerHTML = "Please enter your email";
        isValid = false;
    } else if(email.indexOf("@") === -1) {
        document.getElementById("classErrorr").innerHTML = "Email must contain @ symbol";
        isValid = false;
    }

    // Address validation
    const address = document.getElementById("address").value.trim();
    if(address === "") {
        document.getElementById("addresserror").innerHTML = "Please enter your address";
        isValid = false;
    }

    // Gender validation
    const gender = document.querySelector('input[name="gender"]:checked');
    if(!gender) {
        document.getElementById("genderError").innerHTML = "Please select your gender";
        isValid = false;
    }

    // Medical Information validation
    const medicalInfo = document.getElementById("medicalInfo").value.trim();
    if(medicalInfo === "") {
        document.getElementById("medicalInfoError").innerHTML = "Please update medical information";
        isValid = false;
    }

    // Prevent form submission if any validation failed
    if(!isValid) {
        e.preventDefault();
    }
}
