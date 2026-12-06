document.addEventListener('DOMContentLoaded', function () {
  var input = document.getElementById('password');
  var button = document.getElementById('togglePassword');
  if (!input || !button) return;

  button.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
  });
});