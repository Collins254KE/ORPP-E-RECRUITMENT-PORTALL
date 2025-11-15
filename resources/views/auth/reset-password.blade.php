<!DOCTYPE html>
<html>
<head>
  <title>Reset Password</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

<style>
    body {
      font-family: Arial, sans-serif;
      background-color: #F4F5F7; /* ORPP light gray */
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background-color: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      width: 300px;
    }

    h2 {
      text-align: center;
      color: #002147; /* ORPP primary blue */
    }

    input[type=email] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    button {
      background-color: #002147; /* ORPP primary blue */
      color: white;
      padding: 12px;
      border: none;
      border-radius: 4px;
      width: 100%;
      cursor: pointer;
    }

    button:hover {
      background-color: #00152f; /* darker ORPP hover */
    }

    .toast {
      position: fixed;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      background-color: #002147; /* ORPP primary */
      color: white;
      padding: 12px;
      border-radius: 4px;
      display: none;
    }
</style>

</head>
<body>

<div class="container">
  <h2>Reset Password</h2>
  <form id="resetForm" onsubmit="return sendResetLink(event)">
    <input type="email" name="email" placeholder="Enter registered email" required>
    <button type="submit">Send Reset Link</button>
  </form>
</div>

<div class="toast" id="toast"></div>

<script>
  // Function to show toast messages
  function showToast(message, isSuccess = true) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.style.backgroundColor = isSuccess ? 'blue' : '#f44336';
    toast.style.display = 'block';
    setTimeout(() => toast.style.display = 'none', 3000);
  }

  // Function to send reset link via AJAX
  function sendResetLink(event) {
    event.preventDefault();

    const form = document.getElementById('resetForm');
    const button = form.querySelector('button');
    button.disabled = true;

    const formData = new FormData(form);

    fetch('/password/email', { // Update with your actual route if different
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      button.disabled = false;
      if (data.status === 'success') {
        showToast('Reset link sent to your email!', true);
      } else {
        showToast(data.message || 'Something went wrong', false);
      }
    })
    .catch(error => {
      button.disabled = false;
      console.error('Error:', error);
      showToast('An unexpected error occurred.', false);
    });
  }
</script>

</body>

</html>
