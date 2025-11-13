<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ORPP E-Recruitment Registration</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

  <style>
    /* --- Layout --- */
    body {
      font-family: 'Open Sans', Arial, sans-serif;
      background-color: #f7f9fb;
      margin: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .header-strip {
      background-color: #002147;
      height: 8px;
      width: 100%;
      position: fixed;
      top: 0;
      left: 0;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 60px 20px 20px 20px; /* top padding accounts for header */
    }

    .container {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 400px;
      text-align: center;
      position: relative;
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
    input[type="email"],
    input[type="tel"],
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
      font-size: 13px;
      color: #777;
      text-align: center;
      padding: 15px 20px;
      background-color: transparent;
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

    /* --- Terms Modal --- */
    #termsModal {
      display: none;
      position: fixed;
      top:0; left:0;
      width:100%; height:100%;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 999;
    }

    #termsModal .modal-content {
      background: white;
      padding: 20px;
      max-width: 600px;
      max-height: 80vh;
      overflow-y: auto;
      border-radius: 8px;
    }

    #termsModal h2, #termsModal h3 {
      color: #002147;
      margin-bottom: 10px;
    }

    #termsModal ol li {
      margin-bottom: 10px;
      font-size: 14px;
    }

    #termsModal button {
      margin-top: 10px;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      font-size: 14px;
    }

    #acceptBtn { background: #002147; color: white; }
    #declineBtn { background: #f44336; color: white; }

    /* --- Decline popup --- */
    #declinePopup {
      display: none;
      position: fixed;
      top:0; left:0;
      width:100%; height:100%;
      background: rgba(0,0,0,0.6);
      z-index: 1000;
      justify-content: center;
      align-items: center;
    }

    #declinePopup .popup-content {
      background: white;
      padding: 30px 40px;
      max-width: 500px;
      text-align: center;
      border-radius: 12px;
      box-shadow:0 0 20px rgba(0,0,0,0.2);
    }

    #declinePopup .popup-content button {
      margin-top: 20px;
      background: #002147;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 6px;
      cursor: pointer;
    }

    .text-red {
      color: red;
    }
  </style>
</head>
<body>
  <div class="header-strip"></div>

  <main>
    <div class="container">
      <img src="/assets/img/images.png" alt="ORPP Logo" class="logo" />
      <h2>E-RECRUITMENT PORTAL</h2>
      <p class="subtitle">Office of the Registrar of Political Parties</p>

      <div class="toast" id="toast"></div>

      <form id="registrationForm" method="POST" onsubmit="return handleRegistration(event)">
        @csrf

        <label for="surname">Surname <span class="text-red">*</span></label>
        <input type="text" id="surname" name="surname" placeholder="Surname" required />

        <label for="first_name">First Name <span class="text-red">*</span></label>
        <input type="text" id="first_name" name="first_name" placeholder="First Name" required />

        <label for="other_name">Other Names <span class="text-red">*</span></label>
        <input type="text" id="other_name" name="other_name" placeholder="Other Names" required />

        <label for="id_passport">ID / Passport Number <span class="text-red">*</span></label>
        <input type="text" id="id_passport" name="id_passport" maxlength="10" placeholder="ID or Passport" required />

        <label for="phone">Phone Number <span class="text-red">*</span></label>
        <input type="tel" id="phone" name="phone" maxlength="10" placeholder="07XXXXXXXX" required />

        <label for="email">Email <span class="text-red">*</span></label>
        <input type="email" id="email" name="email" placeholder="Enter Email" required />

        <label for="psw">Password <span class="text-red">*</span></label>
        <div class="password-wrapper">
          <input type="password" id="psw" name="psw" placeholder="Enter Password" required />
          <button type="button" class="toggle-password">
            <i class="fas fa-eye"></i>
          </button>
        </div>

        <label for="psw_confirmation">Confirm Password <span class="text-red">*</span></label>
        <div class="password-wrapper">
          <input type="password" id="psw_confirmation" name="psw_confirmation" placeholder="Confirm Password" required />
          <button type="button" class="toggle-password" id="toggleConfirmPassword">
            <i class="fas fa-eye"></i>
          </button>
        </div>

        <div style="margin-top:15px; font-size:13px; display: flex; align-items: center; gap: 5px;">
    <input type="checkbox" id="terms" name="terms" required />
    <label for="terms" style="margin: 0;">
        I accept the 
        <a href="javascript:void(0);" onclick="document.getElementById('termsModal').style.display='flex'">
            Terms & Privacy
        </a>
    </label>
</div>

        <button type="submit">Register</button>
      </form>

      <div class="footer-links">
        <p>Already have an account? <a href="/auth/login">Sign In</a></p>
      </div>
    </div>
  </main>

  <footer>
    © {{ date('Y') }} Office of the Registrar of Political Parties (ORPP) — All Rights Reserved.
  </footer>

  <!-- Terms Modal -->
  <div id="termsModal" style="display:flex; flex-direction:column; align-items:center;">
    <div class="modal-content">
      <h2>ORPP Terms & Privacy Policy</h2>
      <h3>Privacy Statement</h3>
      <ol>
        <li><strong>Purpose of Data Collection:</strong> Personal info is collected to process applications.</li>
        <li><strong>Use of Your Data:</strong> Evaluate qualifications, communicate recruitment stages.</li>
        <li><strong>Data Security:</strong> Data stored securely, only authorized access.</li>
        <li><strong>Confidentiality:</strong> Documents and data handled confidentially.</li>
        <li><strong>Accuracy:</strong> Provide accurate info; false info may lead to disqualification.</li>
        <li><strong>Consent:</strong> Registering consents to collection and use as stated.</li>
      </ol>
      <div style="display:flex; justify-content:flex-end; gap:10px;">
        <button id="acceptBtn">Accept</button>
        <button id="declineBtn">Decline</button>
      </div>
    </div>
  </div>

  <!-- Decline popup -->
  <div id="declinePopup">
    <div class="popup-content">
      <i class="fas fa-exclamation-triangle" style="color:#f44336; font-size:48px; margin-bottom:20px;"></i>
      <h2>Terms Not Accepted</h2>
      <p>You must accept the Terms and Privacy Policy to create an account.</p>
      <button onclick="closeDeclinePopup()">Okay</button>
    </div>
  </div>

  <script>
    // Toggle password
    const togglePasswordBtns = document.querySelectorAll('.toggle-password');
    togglePasswordBtns.forEach((btn, i) => {
      const input = i === 0 ? document.getElementById('psw') : document.getElementById('psw_confirmation');
      const icon = btn.querySelector('i');
      btn.addEventListener('click', () => {
        if(input.type === 'password') {
          input.type = 'text';
          icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
          input.type = 'password';
          icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
      });
    });

    function showToast(message, isSuccess) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.style.backgroundColor = isSuccess ? '#28a745' : '#dc3545';
      toast.style.display = 'block';
      setTimeout(()=>{ toast.style.display='none'; }, 3000);
    }

    function handleRegistration(e) {
      e.preventDefault();
      const password = document.getElementById('psw').value;
      const confirm = document.getElementById('psw_confirmation').value;
      const registerBtn = e.target.querySelector('button[type="submit"]');

      if(password !== confirm){
        showToast('Passwords do not match', false);
        return false;
      }

      registerBtn.disabled = true;
      registerBtn.textContent = 'Registering...';
      const formData = new FormData(e.target);
      const fullName = (formData.get('surname') + ' ' + formData.get('first_name') + ' ' + formData.get('other_name')).trim();
      formData.set('name', fullName);

      fetch('/auth/signup', {
        method: 'POST',
        body: formData,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
      })
      .then(res => res.json())
      .then(data => {
        registerBtn.disabled = false;
        registerBtn.textContent = 'Register';
        if(data.status==='success'){
          showToast('Registration successful! Redirecting...', true);
          setTimeout(()=>window.location.href=data.redirect||'/auth/login',2000);
        } else {
          let msg='Registration failed:\n';
          if(data.errors){
            for(const val of Object.values(data.errors)){
              msg+=val.join(', ')+'\n';
            }
          } else msg+=data.message||'Error occurred.';
          showToast(msg,false);
        }
      })
      .catch(err=>{
        console.error(err);
        showToast('An error occurred. Try again.', false);
        registerBtn.disabled = false;
        registerBtn.textContent = 'Register';
      });

      return false;
    }

    // Terms modal logic
    const termsModal = document.getElementById('termsModal');
    const acceptBtn = document.getElementById('acceptBtn');
    const declineBtn = document.getElementById('declineBtn');

    acceptBtn.addEventListener('click',()=>{
      termsModal.style.display='none';
      document.getElementById('terms').checked=true;
      showToast('Terms accepted. Complete registration.',true);
    });

    declineBtn.addEventListener('click',()=>{
      termsModal.style.display='none';
      document.getElementById('declinePopup').style.display='flex';
    });

    function closeDeclinePopup(){
      document.getElementById('declinePopup').style.display='none';
    }

    // Phone input: only digits
    document.getElementById('phone').addEventListener('input',function(){
      this.value = this.value.replace(/\D/g,'').slice(0,10);
    });

    document.getElementById('id_passport').addEventListener('input',function(){
      this.value = this.value.replace(/\D/g,'').slice(0,10);
    });
  </script>
</body>
</html>
