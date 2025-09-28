function validateLogin() {
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value.trim();

    if (email === '' || password === '') {
        alert('Email and password are required.');
        return false;
    }
    var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!re.test(email)) {
        alert('Enter a valid email.');
        return false;
    }
    return true;
}


function validateRegister() {
    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email_reg').value.trim();
    var phone = document.getElementById('phone').value.trim();
    var specialization = document.getElementById('specialization').value.trim();
    var pass = document.getElementById('password_reg').value;
    var confirm = document.getElementById('confirm_password').value;

    if (name === '' || email === '' || phone === '' || specialization === '' || pass === '') {
        alert('Please fill all required fields.');
        return false;
    }
    var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!re.test(email)) {
        alert('Enter a valid email.');
        return false;
    }
    if (!/^[0-9]{8,15}$/.test(phone)) {
        alert('Phone must be 8-15 digits.');
        return false;
    }
    if (pass.length < 6) {
        alert('Password must be at least 6 characters.');
        return false;
    }
    if (pass !== confirm) {
        alert('Passwords do not match.');
        return false;
    }
    // optional: validate file size (not possible reliably from all browsers)
    return true;
}
