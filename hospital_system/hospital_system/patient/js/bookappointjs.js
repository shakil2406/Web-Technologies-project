window.onload = function(){
document.getElementById("appointmentForm").addEventListener("submit", validateAppointmentForm);
}
function validateAppointmentForm(e) {
    let isValid = true;

    // Clear previous error messages
    const errorFields = ["fnameErrorr","specialError","appointError","reasonError"];
    errorFields.forEach(id => {
        document.getElementById(id).innerHTML = "";
    });

    // Patient Name validation
    const patientName = document.getElementById("patientName").value.trim();
    if(patientName === "") {
        document.getElementById("fnameErrorr").innerHTML = "Please enter patient name";
        isValid = false;
    }

    // Doctor selection validation
    const doctorName = document.getElementById("doctorName").value;
    if(doctorName === "") {
        document.getElementById("specialError").innerHTML = "Please select a doctor";
        isValid = false;
    }

    // Appointment Date validation
    const appointmentDate = document.getElementById("appointmentDate").value;
    if(appointmentDate === "") {
        document.getElementById("appointError").innerHTML = "Please select appointment date";
        isValid = false;
    }

    // Reason validation
    const reason = document.getElementById("reason").value.trim();
    if(reason === "") {
        document.getElementById("reasonError").innerHTML = "Please enter the reason for appointment";
        isValid = false;
    }

    // Prevent form submission if validation fails
    if(!isValid) {
        e.preventDefault();
    }
}
