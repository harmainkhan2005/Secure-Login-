<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Code — SecureAuth</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
  <div class="brand">
    <div class="brand-icon">
      <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </div>
    <span class="brand-name">SecureAuth</span>
  </div>

  <a href="forgot_password.html" class="back-link">
    <svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
    Back
  </a>

  <h1 class="page-title">Enter verification code</h1>
  <p class="page-subtitle">We sent a 6-digit code to your email address. It expires in <strong id="timer">10:00</strong>.</p>

  <form action="verify_otp.php" method="POST" id="otpForm">
    <input type="hidden" name="email" value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">

    <div class="otp-inputs" id="otpInputs">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" name="d1" required autocomplete="one-time-code">
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" name="d2" required>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" name="d3" required>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" name="d4" required>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" name="d5" required>
      <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]" name="d6" required>
    </div>

    <button type="submit" class="btn-primary">Verify code</button>
  </form>

  <div style="text-align:center; margin-top:18px;">
    <span style="font-size:13px; color:var(--text-secondary);">Didn't receive it? </span>
    <a href="forgot_password.html" class="link" style="font-size:13px; font-weight:600; color:var(--text-primary);">Resend code</a>
  </div>

  <div class="security-note" style="margin-top:22px;">
    <svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
    Never share this code with anyone
  </div>
</div>

<script>
// OTP auto-advance
const inputs = document.querySelectorAll('#otpInputs input');
inputs.forEach((input, i) => {
  input.addEventListener('input', e => {
    const val = e.target.value.replace(/\D/g, '');
    e.target.value = val;
    if (val && i < inputs.length - 1) inputs[i + 1].focus();
  });
  input.addEventListener('keydown', e => {
    if (e.key === 'Backspace' && !e.target.value && i > 0) inputs[i - 1].focus();
  });
  input.addEventListener('paste', e => {
    const text = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
    if (text) {
      e.preventDefault();
      [...text].forEach((ch, j) => { if (inputs[j]) inputs[j].value = ch; });
      inputs[Math.min(text.length, inputs.length - 1)].focus();
    }
  });
});

// Countdown timer
let secs = 600;
const timerEl = document.getElementById('timer');
const tick = setInterval(() => {
  secs--;
  const m = Math.floor(secs / 60).toString().padStart(2, '0');
  const s = (secs % 60).toString().padStart(2, '0');
  timerEl.textContent = `${m}:${s}`;
  if (secs <= 60) timerEl.style.color = 'var(--danger)';
  if (secs <= 0) { clearInterval(tick); timerEl.textContent = 'expired'; }
}, 1000);

// Combine OTP on submit
document.getElementById('otpForm').addEventListener('submit', function() {
  const otp = [...inputs].map(i => i.value).join('');
  const hidden = document.createElement('input');
  hidden.type = 'hidden';
  hidden.name = 'otp';
  hidden.value = otp;
  this.appendChild(hidden);
});
</script>

</body>
</html>
