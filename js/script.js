document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("formCadastro");

  if (form) {
    form.addEventListener("submit", function (event) {
      const nome = document.getElementById("nome").value.trim();
      const email = document.getElementById("email").value.trim();
      const idade = document.getElementById("idade").value.trim();

      if (!nome || !email || !idade) {
        event.preventDefault();
        alert("Por favor, preencha todos os campos.");
      }
    });
  }
});