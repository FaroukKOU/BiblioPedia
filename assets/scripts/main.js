// Confirming delete actions

document.addEventListener("DOMContentLoaded", function () {
  var deleteLinks = document.querySelectorAll(".confirm-delete");
  deleteLinks.forEach(function (link) {
    link.addEventListener("click", function (e) {
      if (
        !confirm(
          "Are you sure you want to delete this item? This cannot be undone.",
        )
      ) {
        e.preventDefault();
      }
    });
  });
});
