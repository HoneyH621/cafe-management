const form = document.getElementById('loginForm');
const messageDiv = document.getElementById('loginMessage');

form.addEventListener('submit', function(event) {
  event.preventDefault();

  messageDiv.textContent = '';
  messageDiv.classList.remove('error', 'success');

  const usernameOrEmail = form.loginUsername.value.trim();
  const password = form.loginPassword.value;

  if (!usernameOrEmail) {
    messageDiv.textContent = 'Please enter your username or email.';
    messageDiv.classList.add('error');
    return;
  }

  if (!password) {
    messageDiv.textContent = 'Please enter your password.';
    messageDiv.classList.add('error');
    return;
  }

  if (password.length < 6) {
    messageDiv.textContent = 'Password must be at least 6 characters.';
    messageDiv.classList.add('error');
    return;
  }

  // Accept all valid usernames/emails and passwords
  messageDiv.textContent = `Welcome, ${usernameOrEmail}! Redirecting to menu page...`;
  messageDiv.classList.add('success');
  form.reset();

  setTimeout(() => {
    window.location.href = 'menu.html';
  }, 1500);
});

