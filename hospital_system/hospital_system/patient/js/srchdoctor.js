window.onload = function(){
document.getElementById("searchDoctorForm").addEventListener("submit", validateSearchForm);
}
function validateSearchForm(e) {
    let isValid = true;

    // Get doctor name value
    let doctorName = document.getElementById("doctorName").value.trim();
    if (doctorName === "") {
        document.getElementById("dnameErrorr").innerHTML = "Please enter doctor name";
        isValid = false;
    } else {
        document.getElementById("dnameErrorr").innerHTML = "";
    }

    // Get specialization value
    let specialization = document.getElementById("specialization").value;
    if (specialization === "") {
        document.getElementById("sErrorr").innerHTML = "Please select specialization";
        isValid = false;
    } else {
        document.getElementById("sErrorr").innerHTML = "";
    }

    // Prevent form submission if validation fails
    if (!isValid) {
        e.preventDefault();
    }
}
