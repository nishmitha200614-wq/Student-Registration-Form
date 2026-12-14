
$(document).ready(function() {

    $("#registrationForm").submit(function(event) {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let college = $("#college").val().trim();
        let department = $("#department").val();
        let year = $("#year").val();

        if (name === "" || email === "" || phone === "" ||
            college === "" || department === "" || year === "") {

            alert("Please fill in all required fields.");
            event.preventDefault();

        } else {
            alert("Submitting your application!");
        }

    });

});
