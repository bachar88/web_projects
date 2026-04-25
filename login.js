function validateLogin() {
  const username = document.getElementById('user').value.trim();
  const password = document.getElementById('pass').value.trim();

  if (username === '' || password === '') {
	alert('Erreur: Le nom d\'utilisateur et le mot de passe ne peuvent pas être vides.');
	return false;
  }

  return true;
}

document.getElementById('loginForm').addEventListener('submit', function(event) {
  if (!validateLogin()) {
	event.preventDefault();
  }
});
