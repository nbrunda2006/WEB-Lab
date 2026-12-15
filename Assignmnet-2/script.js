$(document).ready(function () {
  const today = new Date();
  const maxDate = new Date(today.getFullYear() - 18, today.getMonth(), today.getDate());
  const yyyy = maxDate.getFullYear();
  const mm = String(maxDate.getMonth() + 1).padStart(2, "0");
  const dd = String(maxDate.getDate()).padStart(2, "0");
  $("#dob").attr("max", `${yyyy}-${mm}-${dd}`);

  $("#phone").on("input", function () {
    this.value = this.value.replace(/\D/g, "").slice(0, 10);
  });

  $("#registrationForm").on("submit", function (event) {
    const email = $("input[name='email']").val().trim();
    const phone = $("#phone").val().trim();
    const dob = $("#dob").val();
    let message = "";

    if (!this.checkValidity()) {
      event.preventDefault();
      message = "Please complete all required fields correctly.";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      event.preventDefault();
      message = "Please enter a valid email address.";
    } else if (!/^\d{10}$/.test(phone)) {
      event.preventDefault();
      message = "Phone number must contain exactly 10 digits.";
    } else if (dob && new Date(dob + "T00:00:00") > maxDate) {
      event.preventDefault();
      message = "You must be at least 18 years old to register.";
    }

    $("#formMessage").text(message);
  });

  $("#registrationForm").on("reset", function () {
    $("#formMessage").text("");
  });
});
