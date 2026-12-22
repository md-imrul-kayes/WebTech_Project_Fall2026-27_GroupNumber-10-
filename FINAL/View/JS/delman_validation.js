
function validateForm() {

    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let dob = document.getElementById("dob").value;
    let nid = document.getElementById("nid").value.trim();
    let vehicle = document.getElementById("vehicle").value;
    let plate = document.getElementById("plate").value.trim();
    let license = document.getElementById("license").value.trim();
    let area = document.getElementById("area").value;
    let experience = document.getElementById("experience").value.trim();
    let emergency = document.getElementById("emergency").value.trim();
    let password = document.getElementById("password").value;
    let cpassword = document.getElementById("cpassword").value;
    let gender = document.querySelector('input[name="gender"]:checked');
    let shift = document.querySelector('input[name="shift"]:checked');
    let photo = document.getElementById("photo");
    let terms = document.getElementById("terms").checked;

    let namePattern = /^[A-Za-z]+(?:[ .'-][A-Za-z]+)*$/;
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let phonePattern = /^01[3-9][0-9]{8}$/;

    let dobDate = new Date(dob);
    let today = new Date();
    let age = today.getFullYear() - dobDate.getFullYear();
    if (today.getMonth() < dobDate.getMonth() || (today.getMonth() == dobDate.getMonth() && today.getDate() < dobDate.getDate())) {
        age--;
    }

    if (fullname == "") {
        document.getElementById("delmanMessage").innerHTML = "Full name cannot be empty.";
        return false;
    }

    if (!namePattern.test(fullname)) {
        document.getElementById("delmanMessage").innerHTML = "Name should contain only letters.";
        return false;
    }

    if (email == "") {
        document.getElementById("delmanMessage").innerHTML = "Email cannot be empty.";
        return false;
    }

    if (!emailPattern.test(email)) {
        document.getElementById("delmanMessage").innerHTML = "Enter a valid email address.";
        return false;
    }

    if (phone == "") {
        document.getElementById("delmanMessage").innerHTML = "Phone number cannot be empty.";
        return false;
    }

    if (!phonePattern.test(phone)) {
        document.getElementById("delmanMessage").innerHTML = "Enter a valid Bangladeshi phone number.";
        return false;
    }

    if (dob == "") {
        document.getElementById("delmanMessage").innerHTML = "Please select date of birth.";
        return false;
    }

    if (dobDate > today || age < 18) {
        document.getElementById("delmanMessage").innerHTML = "You must be at least 18 years old.";
        return false;
    }

    if (gender == null) {
        document.getElementById("delmanMessage").innerHTML = "Please select a gender.";
        return false;
    }

    if (nid == "") {
        document.getElementById("delmanMessage").innerHTML = "NID number cannot be empty.";
        return false;
    }

    if (!/^([0-9]{10}|[0-9]{13}|[0-9]{17})$/.test(nid)) {
        document.getElementById("delmanMessage").innerHTML = "NID must be 10, 13 or 17 digits.";
        return false;
    }

    if (photo.files.length == 0) {
        document.getElementById("delmanMessage").innerHTML = "Please upload a profile photo.";
        return false;
    }

    if (!/\.(jpg|jpeg|png|gif)$/i.test(photo.files[0].name)) {
        document.getElementById("delmanMessage").innerHTML = "Only jpg, jpeg, png or gif files are allowed.";
        return false;
    }

    if (vehicle == "") {
        document.getElementById("delmanMessage").innerHTML = "Please select a vehicle type.";
        return false;
    }

    if (plate != "" && !/^[A-Za-z0-9 -]{4,20}$/.test(plate)) {
        document.getElementById("delmanMessage").innerHTML = "Enter a valid plate number.";
        return false;
    }

    if (license != "" && !/^[A-Za-z0-9-]{5,20}$/.test(license)) {
        document.getElementById("delmanMessage").innerHTML = "Enter a valid license number.";
        return false;
    }

    if (area == "") {
        document.getElementById("delmanMessage").innerHTML = "Please select a working area.";
        return false;
    }

    if (shift == null) {
        document.getElementById("delmanMessage").innerHTML = "Please select an availability shift.";
        return false;
    }

    if (experience == "") {
        document.getElementById("delmanMessage").innerHTML = "Experience cannot be empty.";
        return false;
    }

    if (!/^[0-9]{1,2}$/.test(experience) || experience > 30) {
        document.getElementById("delmanMessage").innerHTML = "Experience must be between 0 and 30 years.";
        return false;
    }

    if (emergency == "") {
        document.getElementById("delmanMessage").innerHTML = "Emergency contact number cannot be empty.";
        return false;
    }

    if (!phonePattern.test(emergency)) {
        document.getElementById("delmanMessage").innerHTML = "Enter a valid Bangladeshi phone number.";
        return false;
    }

    if (emergency == phone) {
        document.getElementById("delmanMessage").innerHTML = "Emergency contact must be different from your own number.";
        return false;
    }

    if (password == "") {
        document.getElementById("delmanMessage").innerHTML = "Password cannot be empty.";
        return false;
    }

    if (password.length < 6) {
        document.getElementById("delmanMessage").innerHTML = "Password must contain at least 6 characters.";
        return false;
    }

    if (!/[0-9]/.test(password)) {
        document.getElementById("delmanMessage").innerHTML = "Password must contain at least one number.";
        return false;
    }

    if (cpassword == "") {
        document.getElementById("delmanMessage").innerHTML = "Please confirm your password.";
        return false;
    }

    if (password != cpassword) {
        document.getElementById("delmanMessage").innerHTML = "Passwords do not match.";
        return false;
    }

    if (!terms) {
        document.getElementById("delmanMessage").innerHTML = "Please accept the terms and conditions.";
        return false;
    }

    return true;
}

document.getElementById("delmanForm").addEventListener("reset", function() {

    document.getElementById("delmanMessage").innerHTML = "";

});