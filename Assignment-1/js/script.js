$(document).ready(function () {
  // Mobile navigation menu
  $(".menu-toggle").on("click", function () {
    $(".nav").toggleClass("open");
  });

  // Display the current year in the footer
  $("#year").text(new Date().getFullYear());

  // Print the current page or save it as a PDF
  $("#printPage").on("click", function () {
    window.print();
  });

  // Highlight the current page in the navigation
  const currentPage = window.location.pathname.split("/").pop() || "index.html";
  $(".nav a").each(function () {
    if ($(this).attr("href") === currentPage) {
      $(this).addClass("active");
    }
  });
});
