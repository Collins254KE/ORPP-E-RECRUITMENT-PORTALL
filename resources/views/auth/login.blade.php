<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ORPP E-Recruitment Login</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

  <style>
    body {
      font-family: 'Open Sans', Arial, sans-serif;
      background-color: #f7f9fb;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
    }

    .header-strip {
      background-color: #002147;
      height: 8px;
      width: 100%;
      position: fixed;
      top: 0;
      left: 0;
    }

    .container {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 380px;
      text-align: center;
    }

    .logo {
      width: 220px;
      height: auto;
      margin-bottom: 15px;
    }

    h2 {
      color: #002147;
      margin-bottom: 5px;
      font-weight: 700;
    }

    p.subtitle {
      color: #555;
      margin-bottom: 25px;
      font-size: 14px;
    }

    label {
      font-weight: 600;
      display: block;
      text-align: left;
      margin-top: 15px;
      color: #333;
      font-size: 14px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-top: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      font-size: 14px;
    }

    .password-wrapper {
      position: relative;
    }

    .password-wrapper input {
      padding-right: 40px;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: #002147;
      font-size: 18px;
      padding: 0;
    }

    button[type="submit"] {
      background-color: #002147;
      color: white;
      padding: 12px;
      margin-top: 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-weight: 600;
      font-size: 15px;
    }

    button[type="submit"]:hover {
      background-color: #004080;
    }

    .ecitizen-btn {
      margin-top: 15px;
      width: 100%;
      background-color: #f9a825;
      color: #002147;
      padding: 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      font-size: 15px;
    }

    .ecitizen-btn:hover {
      background-color: #f7b733;
    }

    .footer-links {
      margin-top: 20px;
      font-size: 13px;
      color: #333;
      text-align: center;
    }

    .footer-links a {
      color: #002147;
      text-decoration: none;
      font-weight: 600;
    }

    .footer-links a:hover {
      text-decoration: underline;
    }

    footer {
      margin-top: 25px;
      font-size: 13px;
      color: #777;
      text-align: center;
    }

    .toast {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      padding: 14px 20px;
      color: white;
      border-radius: 6px;
      z-index: 1000;
      transition: opacity 0.5s;
      display: none;
      font-size: 14px;
    }

    .alert-success {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 15px;
    }
  </style>
</head>

<body>
  <div class="header-strip"></div>

  <div class="container">
    <img src="/assets/img/images.png" alt="ORPP Logo" class="logo" />
    <h2>E-RECRUITMENT PORTAL</h2>
    <p class="subtitle">Office of the Registrar of Political Parties</p>

    {{-- Success alert after email verification --}}
    @if(session('verified'))
      <div class="alert-success">
        Email verified successfully. You may now log in.
      </div>
    @endif

    <div class="toast" id="toast"></div>

    <form id="loginForm" action="/auth/signin" method="POST" onsubmit="return handleLogin(event)">
      @csrf
      <label for="login">Email / ID</label>
      <input type="text" id="login" name="login" placeholder="Enter Email or ID" required />

      <label for="psw">Password</label>
      <div class="password-wrapper">
        <input type="password" id="psw" name="psw" placeholder="Enter Password" required />
        <button type="button" class="toggle-password" aria-label="Show password">
          <i class="fas fa-eye"></i>
        </button>
      </div>

      <button type="submit" id="btnSubmit">Log In</button>
    </form>

    <!--<button class="ecitizen-btn" type="button" onclick="window.location.href='{{ url('/auth/ecitizen-login') }}'">
      <i class="fas fa-id-card"></i> Sign In with E-Citizen
    </button>
-->

    <div class="footer-links">
      <p><a href="{{ route('password.request') }}">Forgot Password?</a></p>
      <p>First time user? <a href="/auth/register">Create Account Here</a></p>
    </div>
  </div>

  <footer>
    © {{ date('Y') }} Office of the Registrar of Political Parties (ORPP) — All Rights Reserved.
  </footer>

  @if(session('verified'))
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        showToast('Your email has been verified. Please log in.', true);
      });
    </script>
  @endif

  <script>
    // Toggle password visibility
    const togglePasswordBtn = document.querySelector('.toggle-password');
    const passwordInput = document.getElementById('psw');
    const eyeIcon = togglePasswordBtn.querySelector('i');

    togglePasswordBtn.addEventListener('click', () => {
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
        togglePasswordBtn.setAttribute('aria-label', 'Hide password');
      } else {
        passwordInput.type = 'password';
        eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
        togglePasswordBtn.setAttribute('aria-label', 'Show password');
      }
    });

    // Toast message
    function showToast(message, isSuccess) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.style.backgroundColor = isSuccess ? '#28a745' : '#dc3545';
      toast.style.display = 'block';
      setTimeout(() => { toast.style.display = 'none'; }, 3000);
    }

    // AJAX login handler
    function handleLogin(event) {
      event.preventDefault();
      const btnSubmit = document.getElementById('btnSubmit');
      btnSubmit.textContent = 'Logging in...';
      btnSubmit.disabled = true;

      const form = document.getElementById('loginForm');
      const formData = new FormData(form);

      fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
      })
        .then(response => response.json())
        .then(data => {
          btnSubmit.textContent = 'Log In';
          btnSubmit.disabled = false;

          if (data.status === 'success') {
            showToast('Login successful!', true);
            setTimeout(() => window.location.href = '/dashboard', 800);
          } else if (data.errors) {
            let errorMessage = Object.values(data.errors).flat().join('\n');
            showToast(errorMessage, false);
          } else {
            showToast(data.message || 'Login failed.', false);
          }
        })
        .catch(error => {
          console.error('Error:', error);
          btnSubmit.textContent = 'Log In';
          btnSubmit.disabled = false;
          showToast('An error occurred. Please try again.', false);
        });

      return false;
    }
  </script>
</body>
</html>
