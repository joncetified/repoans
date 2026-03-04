<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Register - Aplikasi Perpustakaan</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bodymenu">

  @if(session('success'))
  @endif

  @if(session('error'))
  @endif

  <div id="popupModal" class="modal" aria-hidden="true" role="dialog">
    <div class="modal-content">
      <p id="modalText">Silahkan isi form pendaftaran!</p>
      <button type="button" id="closeModal" class="btn-close">OK</button>
    </div>
  </div>

  <div class="login-wrapper">
    <div class="login-box">
     <form method="POST" action="{{ route('register.post') }}" id="register-form">
      @csrf
      <h2>Daftar Akun</h2>

      @if ($errors->any())
        <div style="background:#fee2e2;padding:10px;border-radius:6px;margin-bottom:10px;color:#b91c1c;">
          <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <input name="name" type="text" placeholder="Nama" required>
      <input name="email" type="email" placeholder="Email" autocomplete="username" required>
      <input name="password" type="password" placeholder="Password" autocomplete="new-password" required>
      <input name="password_confirmation" type="password" placeholder="Konfirmasi Password" autocomplete="new-password" required>

      <select name="jenis_kelamin" style="margin-bottom:10px;padding:8px;border-radius:6px;border:1px solid #ccc;">
        <option value="">Jenis Kelamin (opsional)</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>

      <button type="submit" class="btn-login">Daftar</button>

      <p class="text-center" style="margin-top:10px;">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
    </form>
  </div>
</div>
<script src="{{ asset('js/js.js') }}"></script>
<script>
  @if(session('error'))
  document.addEventListener('DOMContentLoaded', () => {
    showModal("{{ session('error') }}");
  });
  @endif

  @if(session('success'))
  document.addEventListener('DOMContentLoaded', () => {
    showModal("{{ session('success') }}", true);
  });
  @endif

  // Client-side check to ensure passwords match
  document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    if (form) {
      form.addEventListener('submit', (e) => {
        const p1 = form.querySelector('input[name="password"]').value;
        const p2 = form.querySelector('input[name="password_confirmation"]').value;
        if (p1 !== p2) {
          e.preventDefault();
          showModal('Password dan konfirmasi tidak sama!');
        }
      });
    }
  });
</script>
</body>
</html>
