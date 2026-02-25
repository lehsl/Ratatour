const form = document.getElementById("form");

form.addEventListener("submit", function(e) {
  e.preventDefault();

  const formData = new FormData(form);

  fetch(form.action, {
    method: "POST",
    body: formData,
    headers: {
      'Accept': 'application/json'
    }
  })
  .then(response => {
    if (response.ok) {
      alert("Mensagem enviada com sucesso!");
      form.reset();
    } else {
      alert("Ocorreu um erro ao enviar. Tente novamente mais tarde.");
    }
  })
  .catch(() => {
    alert("Ocorreu um erro ao enviar. Tente novamente mais tarde.");
  });
});

function voltarMainApp() {
  window.location.href = '../index.html?from=mainapp';
}
