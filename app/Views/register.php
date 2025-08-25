<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Sistem Manajemen Persediaan Beras</title>
  <style>
    * {
      box-sizing: border-box;
    }
    
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .card {
      background-color: #ffffff;
      padding: 40px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }
    
    .logo img {
      width: 200px;
    }
    
    .form-input, .form-select {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: none;
      border-radius: 10px;
      background-color: #ccc;
      color: #000;
      font-size: 14px;
    }
    
    .form-select {
      cursor: pointer;
    }
    
    .form-select option {
      background-color: #fff;
      color: #000;
    }
    
    .form-button {
      width: 100%;
      margin-top: 100px;
      padding: 12px;
      background-color: #5cb85c;
      color: #000;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    
    .form-button:hover {
      background-color: #4cae4c;
    }
    
    .error-msg, .success-msg {
      font-size: 14px;
      margin: 10px 0;
    }
    
    .error-msg {
      color: red;
    }
    
    .success-msg {
      color: green;
    }
    
    .login-link {
      margin-top: 15px;
      font-size: 14px;
    }
    
    .login-link a {
      color: #5cb85c;
      text-decoration: none;
      font-weight: bold;
    }
    
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  
  <div class="card">
    <div class="logo">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo">
      <br>
    </div>
    
    <?php if (session()->has('errors')): ?>
  <div class="error-msg">
    <?php foreach (session('errors') as $error): ?>
      <?= $error ?><br>
    <?php endforeach ?>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <p class="error-msg"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
      <p class="success-msg"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>
    
    <form method="post" action="<?= base_url('register/proses_register') ?>">
      <input type="text" name="nama_lengkap" class="form-input" placeholder="Nama Lengkap" required>
      
      <input type="text" name="username" class="form-input" placeholder="Username" required>
      
      <input type="password" name="password" class="form-input" placeholder="Password (min. 5 karakter)" required minlength="5">
      
      <button type="submit" class="form-button">Submit</button>
    </form>
    
    <div class="login-link">
      Sudah punya akun? <a href="<?= base_url('login') ?>">Login disini</a>
    </div>
  </div>
  
</body>
</html>