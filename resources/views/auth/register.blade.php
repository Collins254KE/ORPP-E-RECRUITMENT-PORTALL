<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ORPP E-Recruitment Portal - Registration</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    body {
      font-family: Arial, Helvetica, sans-serif;
      background: #f5f7fa;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .card-header {
      background-color: #003366; /* ORPP deep blue */
      padding: 25px 20px;
      text-align: center;
      color: white;
      font-weight: 800;
      letter-spacing: 2px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      user-select: none;
      border-bottom: 3px solid #ffcc00; /* ORPP yellow highlight */
      width: 100%;
      max-width: 500px;
      border-top-left-radius: 8px;
      border-top-right-radius: 8px;
    }

    .container {
      background-color: white;
      padding: 20px 30px;
      border-radius: 0 0 8px 8px;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
      width: 500px;
      box-sizing: border-box;
    }

    h1 {
      margin: 0;
      font-size: 22px;
    }

    p {
      text-align: center;
      margin-bottom: 20px;
      font-size: 1rem;
      color: #444;
    }

    label {
      font-weight: 600;
      margin-bottom: 5px;
      display: block;
    }

    input[type=text],
    input[type=tel],
    input[type=email],
    input[type=password],
    select {
      width: 100%;
      padding: 12px 15px;
      margin: 6px 0 14px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 16px;
      box-sizing: border-box;
      transition: border-color 0.3s ease;
    }

    input:focus, select:focus {
      border-color: #005fcc;
      outline: none;
    }

    .row {
      display: flex;
      gap: 15px;
      flex-wrap: wrap;
    }

    .column {
      flex: 1;
      min-width: 140px;
      display: flex;
      flex-direction: column;
    }

    button {
      background-color: #005fcc;
      color: white;
      padding: 14px 0;
      margin: 12px 0 0 0;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      width: 100%;
      font-size: 1.1rem;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    button:hover {
      background-color: #0047b3;
    }

    .footer {
      text-align: center;
      margin-top: 15px;
      font-size: 0.9rem;
      color: #555;
    }

    .footer a {
      color: #005fcc;
      text-decoration: none;
      font-weight: 600;
    }

    .footer a:hover {
      text-decoration: underline;
    }

    .terms {
      margin: 10px 0 20px 0;
      font-size: 0.9rem;
    }

    .terms input[type="checkbox"] {
      margin-right: 8px;
      vertical-align: middle;
      cursor: pointer;
    }

    .terms a {
      color: #005fcc;
      text-decoration: none;
      font-weight: 600;
    }

    .terms a:hover {
      text-decoration: underline;
    }

    .text-red-500 { color: red; }

    /* Footer bar */
    footer {
      text-align: center;
      padding: 10px;
      color: #777;
      font-size: 0.85rem;
      margin-top: 20px;
    }
  </style>
</head>

<body>

  <!-- Header -->
  <div class="card-header">
    <h1>ORPP E-Recruitment Portal Registration</h1>
  </div>

  <!-- Registration Form -->
  <div class="container">
    <p>Please fill in this form to create an account.</p>

    <form id="registrationForm" method="post" enctype="application/x-www-form-urlencoded" onsubmit="return handleRegistration(event)">
      @csrf
      @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif

      <!-- Split Name Section -->
      <div class="row">
        <div class="column">
          <label for="surname"><b>Surname <span class="text-red-500">*</span></b></label>
          <input type="text" name="surname" id="surname" placeholder="Surname" required />
        </div>
        <div class="column">
          <label for="first_name"><b>First Name <span class="text-red-500">*</span></b></label>
          <input type="text" name="first_name" id="first_name" placeholder="First Name" required />
        </div>
        <div class="column">
          <label for="other_name"><b>Other Names <span class="text-red-500">*</span></b></label>
          <input type="text" name="other_name" id="other_name" placeholder="Other Names" required />
        </div>
      </div>

      <div class="column">
        <label for="id_passport"><b>ID / Passport Number <span class="text-red-500">*</span></b></label>
        <input type="text" placeholder="ID or Passport Number" name="id_passport" id="id_passport" maxlength="10" pattern="\d{1,10}" inputmode="numeric" required />
      </div>

      <div class="column">
        <label for="phone"><b>Phone Number <span class="text-red-500">*</span></b></label>
        <input type="tel" placeholder="Phone Number" name="phone" id="phone" pattern="\d{10}" maxlength="10" required />
      </div>

      <div class="column">
        <label for="email"><b>Email <span class="text-red-500">*</span></b></label>
        <input type="email" placeholder="Enter Email" name="email" id="email" required />
      </div>

      <div class="row">
        <div class="column" style="position: relative;">
          <label for="psw"><b>Password <span class="text-red-500">*</span></b></label>
          <input type="password" placeholder="Enter Password" name="psw" id="psw" required style="width: 100%; padding-right: 40px;">
          <i id="togglePassword" class="fas fa-eye" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #555;"></i>
        </div>

        <div class="column" style="position: relative;">
          <label for="psw_confirmation"><b>Confirm Password <span class="text-red-500">*</span></b></label>
          <input type="password" placeholder="Confirm Password" name="psw_confirmation" id="psw_confirmation" required style="width: 100%; padding-right: 40px;">
          <i id="toggleConfirmPassword" class="fas fa-eye" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #555;"></i>
        </div>
      </div>

      <div class="terms">
        <input type="checkbox" id="terms" name="terms" value="terms" required />
        <label for="terms">
          By creating an account you agree to our
          <a href="javascript:void(0);" onclick="document.getElementById('termsModal').style.display='flex';">
            Terms & Privacy <span class="text-red-500">*</span>
          </a>.
        </label>
      </div>

      <button type="submit" id="registerBtn">Register</button>
    </form>

    <div class="footer">
      <p>Already have an account? <a href="/auth/login">Sign in</a>.</p>
    </div>
  </div>

  <!-- Footer bar -->
  <footer>
    &copy; 2025 Office of the Registrar of Political Parties (ORPP). All rights reserved.
  </footer>

  <!-- Terms Modal -->
  <!-- (kept identical) -->
  <div id="termsModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
    background:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:999;">
    <div style="background:white; padding:20px; max-width:600px; max-height:80vh; overflow-y:auto; border-radius:8px;">
      <h2>ORPP Terms & Privacy Policy</h2>
      <h3>Privacy Statement</h3>
      <ol>
        <li><strong>Purpose of Data Collection</strong><br> The Office of the Registrar of Political Parties (ORPP) collects personal information solely to process your employment applications.</li>
        <li><strong>Use of Your Data</strong><br> Your data will be used to evaluate qualifications, communicate about recruitment stages, and comply with legal requirements.</li>
        <li><strong>Data Security</strong><br> ORPP ensures your personal information is stored securely and accessed only by authorized personnel.</li>
        <li><strong>Confidentiality Assurance</strong><br> All documents and personal data submitted are handled with strict confidentiality.</li>
        <li><strong>Accuracy of Information</strong><br> You must provide accurate and complete information; false data may lead to disqualification.</li>
        <li><strong>Consent to Use Data</strong><br> By registering, you consent to the collection, storage, and use of your personal data as described.</li>
      </ol>
      <div class="d-flex gap-3 mt-3">
        <button id="acceptBtn" type="button" class="btn btn-success">Accept</button>
        <button id="declineBtn" type="button" class="btn btn-danger">Decline</button>
      </div>
    </div>
  </div>

  <!-- Decline Message Modal -->
  <div id="declinePopup" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
    background:rgba(0,0,0,0.6); z-index:1000; justify-content:center; align-items:center;">
    <div style="background:white; padding:30px 40px; max-width:500px; text-align:center; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.2);">
      <i class="fas fa-exclamation-triangle" style="color:#f44336; font-size:48px; margin-bottom:20px;"></i>
      <h2 style="color:#333;">Terms Not Accepted</h2>
      <p style="font-size:16px; color:#555;">You must accept the Terms and Privacy Policy to create an account.</p>
      <button onclick="closeDeclinePopup()" style="margin-top:20px; background:#005fcc; color:white; border:none; padding:12px 24px; border-radius:5px; cursor:pointer;">Okay</button>
    </div>
  </div>

  <!-- Scripts -->
  <script>
    function showToast(message, isSuccess) {
      const toast = document.createElement('div');
      toast.textContent = message;
      toast.style.backgroundColor = isSuccess ? 'blue' : '#f44336';
      toast.style.color = 'white';
      toast.style.position = 'fixed';
      toast.style.bottom = '20px';
      toast.style.left = '50%';
      toast.style.transform = 'translateX(-50%)';
      toast.style.padding = '16px';
      toast.style.borderRadius = '4px';
      document.body.appendChild(toast);
      setTimeout(() => document.body.removeChild(toast), 3000);
    }

    function validatePasswordStrength(password) {
      const strongPasswordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
      return strongPasswordRegex.test(password);
    }

    function handleRegistration(event) {
      event.preventDefault();
      const registerBtn = document.getElementById('registerBtn');
      registerBtn.disabled = true;
      registerBtn.textContent = 'Registering...';

      const password = document.getElementById('psw').value;
      const confirmPassword = document.getElementById('psw_confirmation').value;

      if (!validatePasswordStrength(password)) {
        showToast('Password must meet complexity requirements.', false);
        registerBtn.disabled = false;
        registerBtn.textContent = 'Register';
        return false;
      }

      if (password !== confirmPassword) {
        showToast('Passwords do not match.', false);
        registerBtn.disabled = false;
        registerBtn.textContent = 'Register';
        return false;
      }

      const form = document.getElementById('registrationForm');
      const formData = new FormData(form);
      const fullName = [formData.get('surname'), formData.get('first_name'), formData.get('other_name')].join(' ');
      formData.set('name', fullName.trim());

      fetch('/auth/signup', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      })
        .then(res => res.json())
        .then(data => {
          if (data.status === 'success') {
            showToast('Registration successful! Redirecting...', true);
            setTimeout(() => window.location.href = data.redirect || '/auth/login', 2000);
          } else {
            showToast('Registration failed.', false);
          }
        })
        .catch(() => {
          showToast('An error occurred. Please try again.', false);
        })
        .finally(() => {
          registerBtn.disabled = false;
          registerBtn.textContent = 'Register';
        });
    }

    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function () {
      this.value = this.value.replace(/\D/g, '');
    });

    function setupPasswordToggle(toggleId, inputId) {
      const toggle = document.getElementById(toggleId);
      const input = document.getElementById(inputId);
      toggle.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.classList.toggle('fa-eye');
        toggle.classList.toggle('fa-eye-slash');
      });
    }

    setupPasswordToggle('togglePassword', 'psw');
    setupPasswordToggle('toggleConfirmPassword', 'psw_confirmation');

    function closeDeclinePopup() {
      document.getElementById('declinePopup').style.display = 'none';
    }

    const termsModal = document.getElementById('termsModal');
    const acceptBtn = document.getElementById('acceptBtn');
    const declineBtn = document.getElementById('declineBtn');

    acceptBtn.addEventListener('click', () => {
      termsModal.style.display = 'none';
      document.getElementById('terms').checked = true;
      alert('You may now complete registration.');
    });

    declineBtn.addEventListener('click', () => {
      termsModal.style.display = 'none';
      document.getElementById('declinePopup').style.display = 'flex';
    });
  </script>

</body>
</html>
