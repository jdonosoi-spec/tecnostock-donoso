document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-confirmar]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
      if (!window.confirm(formulario.dataset.confirmar)) evento.preventDefault();
    });
  });

  document.querySelectorAll('form[data-validar]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
      if (!formulario.checkValidity()) {
        evento.preventDefault();
        formulario.reportValidity();
      }
    });
  });
});
