// Formulaire de contact : envoi à Netlify Forms sans quitter la page
document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('form[name="contact"]');
  if (!form) return;

  const status = document.getElementById('form-status');
  const button = form.querySelector('button[type="submit"]');

  const showStatus = (text, ok) => {
    status.textContent = text;
    status.className = 'mt-3 text-center ' + (ok ? 'form-status-success' : 'form-status-error');
  };

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    button.disabled = true;
    showStatus('Envoi en cours…', true);

    try {
      const response = await fetch('/', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams(new FormData(form)).toString(),
      });
      if (!response.ok) throw new Error('HTTP ' + response.status);
      form.reset();
      showStatus('Merci, votre message a bien été envoyé ! Je vous recontacte rapidement.', true);
    } catch (error) {
      showStatus("Une erreur est survenue, le message n'a pas pu être envoyé. Réessayez ou écrivez-moi directement par email.", false);
    } finally {
      button.disabled = false;
    }
  });
});
