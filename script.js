$(document).ready(function () {

    // Set maximum date to today
    const today = new Date().toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Form validation
    $("#registrationForm").on("submit", function (event) {

        let error = "";

        const name = $("#fullname").val().trim();
        const phone = $("#phone").val().trim();
        const pincode = $("#pincode").val().trim();
        const dob = $("#dob").val();
        const address = $("#address").val().trim();

        if (name.length < 3) {
            error = "Please enter a name with at least 3 characters.";
        }
        else if (!/^[6-9][0-9]{9}$/.test(phone)) {
            error = "Please enter a valid 10-digit mobile number.";
        }
        else if (!/^[0-9]{6}$/.test(pincode)) {
            error = "Please enter a valid 6-digit PIN code.";
        }
        else if (!dob || dob > today) {
            error = "Please select a valid date of birth.";
        }
        else if (address.length < 5) {
            error = "Please enter a complete address.";
        }

        if (error !== "") {
            event.preventDefault();
            $("#errorMessage").text(error).hide().fadeIn();
            return;
        }

        $("#errorMessage").text("");
    });

    // Remove error when user edits the form
    $("#registrationForm input, #registrationForm select, #registrationForm textarea")
        .on("input change", function () {
            $("#errorMessage").text("");
        });

    // Reset form
    $("#registrationForm").on("reset", function () {
        $("#errorMessage").text("");
    });

});