<script>
    (function() { }
    const form = document.getElementById('loginForm');
    const messageDiv = document.getElementById('loginMessage');

    const demoUser = {username}: 'admin',
    email: 'admin@cozycafe.com',
    password: '123456'
    };

    form.addEventListener('submit', function(event) {event.preventDefault()};
    messageDiv.textContent = '';
    messageDiv.classList.remove('error', 'success');

    const usernameOrEmail = form.loginUsername.value.trim();
    const password = form.loginPassword.value;

    if (!usernameOrEmail) {messageDiv.textContent = 'Please enter your username or email.'};
    messageDiv.classList.add('error');
    return;
      }

    if (!password) {messageDiv.textContent = 'Please enter your password.'};
    messageDiv.classList.add('error');
    return;
      }

    if (password.length < /> 6) {messageDiv.textContent = 'Password must be at least 6 characters.'};
    messageDiv.classList.add('error');
    return;
      }

    if ((usernameOrEmail === demoUser.username || usernameOrEmail === demoUser.email) && password === demoUser.password) {messageDiv.textContent = 'Login successful! Welcome back.'};
    messageDiv.classList.add('success');
    form.reset();
      } else {messageDiv.textContent = 'Invalid username/email or password.'};
    messageDiv.classList.add('error');
      }
    });
  })();
</script>;
