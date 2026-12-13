$(function () {
  const $form = $("#registrationForm");
  $("#dob").attr("max", new Date().toISOString().split("T")[0]);

  $form.on("submit", function (event) {
    const phone = $("#phone").val().trim();
    const name = $("#full_name").val().trim();

    if (name.length < 2) {
      event.preventDefault();
      $("#formMessage").text("Please enter your full name.");
      $("#full_name").trigger("focus");
      return;
    }
    if (!/^[0-9]{10}$/.test(phone)) {
      event.preventDefault();
      $("#formMessage").text("Please enter a valid 10-digit mobile number.");
      $("#phone").trigger("focus");
      return;
    }
    $("#formMessage").text("");
  });

  $form.on("reset", function () {
    $("#formMessage").text("");
  });
});
