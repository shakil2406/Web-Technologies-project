window.onload = function(){
document.getElementById("sendMessageForm").addEventListener("submit", validateSendMessageForm);
}
function validateSendMessageForm(e) {
    let isValid = true;

    // Clear previous error messages
    const errorFields = ["fnameErrorr","dnameErrorr","messageErrorr"];
    errorFields.forEach(id => {
        document.getElementById(id).innerHTML = "";
    });

    // Patient Name validation
    const patientName = document.getElementById("patientName").value.trim();
    if(patientName === "") {
        document.getElementById("fnameErrorr").innerHTML = "Please enter your name";
        isValid = false;
    }

    // Doctor selection validation
    const doctorName = document.getElementById("doctorName").value;
    if(doctorName === "") {
        document.getElementById("dnameErrorr").innerHTML = "Please select a doctor";
        isValid = false;
    }

    // Message validation
    const message = document.getElementById("message").value.trim();
    if(message === "") {
        document.getElementById("messageErrorr").innerHTML = "Please write your message";
        isValid = false;
    }

    // Prevent form submission if validation fails
    if(!isValid) {
        e.preventDefault();
    }
}
