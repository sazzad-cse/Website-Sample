const tabLogin    = document.getElementById('tabLogin');
const tabRegister = document.getElementById('tabRegister');
const loginForm   = document.getElementById('loginForm');
const regForm     = document.getElementById('registerForm');
const otpForm     = document.getElementById('otpForm');
const formAlert   = document.getElementById('formAlert');
const formSuccess = document.getElementById('formSuccess');

const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function clearAlerts() {
  formAlert.style.display = 'none';
  formSuccess.style.display = 'none';
  document.querySelectorAll('.error-msg').forEach((el) => (el.textContent = ''));
  document.querySelectorAll('input').forEach((el) => el.classList.remove('input-error'));
}

function showError(msg) {
  formAlert.textContent = msg;
  formAlert.style.display = 'block';
  formSuccess.style.display = 'none';
}

function showSuccess(msg) {
  formSuccess.textContent = msg;
  formSuccess.style.display = 'block';
  formAlert.style.display = 'none';
}

function switchToLogin() {
  clearAlerts();
  tabLogin.classList.add('active');
  tabRegister.classList.remove('active');
  loginForm.style.display = 'block';
  regForm.style.display = 'none';
  otpForm.style.display = 'none';
}

function switchToRegister() {
  clearAlerts();
  tabRegister.classList.add('active');
  tabLogin.classList.remove('active');
  loginForm.style.display = 'none';
  regForm.style.display = 'block';
  otpForm.style.display = 'none';
}

tabLogin.addEventListener('click', switchToLogin);
tabRegister.addEventListener('click', switchToRegister);
document.getElementById('backToRegBtn').addEventListener('click', switchToRegister);

// ================= 1. LOGIN SUBMIT =================
loginForm.addEventListener('submit', function (event) {
  event.preventDefault();
  clearAlerts();

  const emailEl = document.getElementById('loginEmail');
  const passEl  = document.getElementById('loginPassword');
  const email   = emailEl.value.trim();
  const pass    = passEl.value;
  let valid = true;

  if (!email || !emailRegex.test(email)) {
    document.getElementById('loginEmailError').textContent = 'Warning: Enter a valid email address.';
    emailEl.classList.add('input-error');
    valid = false;
  }
  if (!pass) {
    document.getElementById('loginPassError').textContent = 'Warning: Password cannot be empty.';
    passEl.classList.add('input-error');
    valid = false;
  }
  if (!valid) return;

  const btn = document.getElementById('loginBtn');
  btn.disabled = true;
  btn.textContent = 'Logging in...';

  const fd = new FormData();
  fd.append('action', 'login');
  fd.append('email', email);
  fd.append('password', pass);

  fetch('auth.php', { method: 'POST', body: fd })
    .then((r) => r.json())
    .then((res) => {
      btn.disabled = false;
      btn.textContent = 'Log In';
      if (res.success) {
        window.location.href = res.redirect;
      } else {
        showError(res.message);
      }
    })
    .catch(() => {
      btn.disabled = false;
      btn.textContent = 'Log In';
      showError('Cannot reach auth.php. Open this project via http://localhost/...');
    });
});

// ================= 2. REGISTER SUBMIT (SEND OTP) =================
regForm.addEventListener('submit', function (event) {
  event.preventDefault();
  clearAlerts();

  const nameEl  = document.getElementById('regName');
  const emailEl = document.getElementById('regEmail');
  const passEl  = document.getElementById('regPassword');

  const name  = nameEl.value.trim();
  const email = emailEl.value.trim();
  const pass  = passEl.value;
  let valid = true;

  if (!/^[a-zA-Z\s.]{2,50}$/.test(name)) {
    document.getElementById('regNameError').textContent = 'Warning: Enter a valid name (letters and spaces only).';
    nameEl.classList.add('input-error');
    valid = false;
  }
  if (!email || !emailRegex.test(email)) {
    document.getElementById('regEmailError').textContent = 'Warning: Enter a valid email address.';
    emailEl.classList.add('input-error');
    valid = false;
  }
  if (pass.length < 6) {
    document.getElementById('regPassError').textContent = 'Warning: Password must be at least 6 characters.';
    passEl.classList.add('input-error');
    valid = false;
  }
  if (!valid) return;

  const btn = document.getElementById('regBtn');
  btn.disabled = true;
  btn.textContent = 'Sending OTP...';

  const fd = new FormData();
  fd.append('action', 'register_send_otp');
  fd.append('name', name);
  fd.append('email', email);
  fd.append('password', pass);

  fetch('auth.php', { method: 'POST', body: fd })
    .then((r) => r.json())
    .then((res) => {
      btn.disabled = false;
      btn.textContent = 'Send Verification OTP';
      if (res.success) {
        regForm.style.display = 'none';
        otpForm.style.display = 'block';
        document.getElementById('otpInfo').textContent = res.message + ' Check your inbox or spam folder.';
      } else {
        showError(res.message);
      }
    })
    .catch(() => {
      btn.disabled = false;
      btn.textContent = 'Send Verification OTP';
      showError('Cannot reach auth.php. Make sure Apache & MySQL are running.');
    });
});

// ================= 3. VERIFY OTP SUBMIT =================
otpForm.addEventListener('submit', function (event) {
  event.preventDefault();
  clearAlerts();

  const otpEl = document.getElementById('otpInput');
  const otp   = otpEl.value.trim();

  if (!/^\d{6}$/.test(otp)) {
    document.getElementById('otpError').textContent = 'Warning: OTP must be a 6-digit number.';
    otpEl.classList.add('input-error');
    return;
  }

  const btn = document.getElementById('otpBtn');
  btn.disabled = true;
  btn.textContent = 'Verifying...';

  const fd = new FormData();
  fd.append('action', 'register_verify_otp');
  fd.append('otp', otp);

  fetch('auth.php', { method: 'POST', body: fd })
    .then((r) => r.json())
    .then((res) => {
      btn.disabled = false;
      btn.textContent = 'Verify & Create Account';
      if (res.success) {
        regForm.reset();
        otpForm.reset();
        switchToLogin();
        document.getElementById('loginEmail').value = res.email || '';
        showSuccess(res.message);
      } else {
        showError(res.message);
      }
    })
    .catch(() => {
      btn.disabled = false;
      btn.textContent = 'Verify & Create Account';
      showError('Failed to verify OTP.');
    });
});