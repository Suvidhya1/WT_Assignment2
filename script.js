
$(document).ready(function () {

    $("#registrationForm").submit(function (event) {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let address = $("#address").val().trim();

        let phonePattern = /^[0-9]{10}$/;

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        $("#error").hide().text("");

        if (name.length < 2) {

            event.preventDefault();

            $("#error").text("Enter a valid name.").fadeIn();

        } else if (!emailPattern.test(email)) {

            event.preventDefault();

            $("#error").text("Enter a valid email.").fadeIn();

        } else if (!phonePattern.test(phone)) {

            event.preventDefault();

            $("#error").text("Enter a valid 10-digit phone number.").fadeIn();

        } else if (address === "") {

            event.preventDefault();

            $("#error").text("Enter your address.").fadeIn();

        } else {

            $("#submitBtn").text("Submitting...");
            $("#submitBtn").prop("disabled", true);

        }

    });

    // Clear error messages when the form is reset

    $("#registrationForm").on("reset", function () {

        $("#error").hide().text("");

        $("#submitBtn").text("Register Now");
        $("#submitBtn").prop("disabled", false);

    });

});
