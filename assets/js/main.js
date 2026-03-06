$(document).ready(function () {
  $("#sidebarCollapse").on("click", function () {
    $("#sidebar").toggleClass("active");
  });

  // Auto-hide alerts after 3 seconds
  setTimeout(function () {
    $(".alert").fadeOut("slow");
  }, 3000);
});
