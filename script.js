$(document).ready(function () {

    var fields = ["name", "usn", "dob", "gender", "email", "mobile", "address", "course", "semester"];

    // Block future dates of birth
    var now = new Date();
    var today = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().split("T")[0];
    $("#dob").attr("max", today);

    // Returns an error message for a field, or "" when it is valid
    function getError(field) {
        if (field === "gender") {
            return $("input[name='gender']:checked").length ? "" : "Please select your gender.";
        }
        var value = $.trim($("#" + field).val());
        if (value === "") return "This field is required.";
        if (field === "dob" && value >= today) return "Date of birth must be in the past.";
        if (field === "usn" && !/^[A-Za-z0-9]{10}$/.test(value)) return "USN must be 10 letters and numbers.";
        if (field === "email" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return "Enter a valid email address.";
        if (field === "mobile" && !/^[0-9]{10}$/.test(value)) return "Mobile number must be exactly 10 digits.";
        return "";
    }

    // Green borders, counters and progress bar (no error text)
    function refresh() {
        var done = 0;
        $.each(fields, function (i, f) {
            var valid = getError(f) === "";
            if (valid) done++;
            $("#" + f).toggleClass("ok", valid);
        });
        $("#usnCount").text($("#usn").val().length + "/10");
        $("#mobCount").text($("#mobile").val().length + "/10");
        $("#count").text(done + " of 9 completed");
        $("#bar").css("width", (done / 9 * 100) + "%");
    }

    // Shows or clears the error message of one field
    function validate(field) {
        var message = getError(field);
        var box = $("[name='" + field + "']").first().closest(".field");
        box.find(".error").text(message);
        $("#" + field).toggleClass("invalid", message !== "");
        return message === "";
    }

    $("#regForm").on("submit", function (event) {
        var firstWrong = null;
        $.each(fields, function (i, f) {
            if (!validate(f) && firstWrong === null) firstWrong = f;
        });
        if (firstWrong !== null) {
            event.preventDefault();
            $("[name='" + firstWrong + "']").first().focus();
        }
    });

    $("#regForm").on("input change", "input, select, textarea", refresh);
    $("#regForm").on("change", "input, select, textarea", function () { validate(this.name); });

    // Only digits in the mobile number, capital letters in the USN
    $("#mobile").on("input", function () { this.value = this.value.replace(/[^0-9]/g, ""); });
    $("#usn").on("input", function () { this.value = this.value.toUpperCase(); });

    $("#regForm").on("reset", function () {
        $(".error").text("");
        $(".invalid").removeClass("invalid");
        setTimeout(refresh, 0);
    });

    refresh();
});
