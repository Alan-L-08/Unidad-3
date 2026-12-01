$(function () {
  $('.delete-form').on('submit', function (event) {
    if (!window.confirm('¿Seguro que quieres eliminar este libro? Esta acción no se puede deshacer.')) {
      event.preventDefault();
    }
  });

  $('.needs-validation').on('submit', function (event) {
    if (!this.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
      $(this).addClass('was-validated');
    }
  });
});
