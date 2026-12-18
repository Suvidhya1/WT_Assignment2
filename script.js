
$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let phone = $("#phone").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        alert("Submitting registration form!");

    });

});
