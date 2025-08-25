<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistem Manajemen Persediaan Beras</title>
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
    
    .form-input {
      width: 100%;
      padding: 12px;
      margin: 8px 0;
      border: none;
      border-radius: 10px;
      background-color: #ccc;
      color: #000;
      font-size: 14px;
    }
    
    .form-button {
      width: 100%;
      margin-top: 214px;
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
    
    .error-msg {
      color: red;
      font-size: 14px;
      margin: 10px 0;
    }
    
    .register-link {
      margin-top: 15px;
      font-size: 14px;
    }
    
    .register-link a {
      color: #5cb85c;
      text-decoration: none;
      font-weight: bold;
    }
    
    .register-link a:hover {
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
    
    <link rel="stylesheet" href="<?= base_url('assets/css/getflashdata.css') ?>">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
    
    <form method="post" action="<?= base_url('login/proses') ?>">
      <input type="text" name="username" class="form-input" placeholder="Username" required>
      <input type="password" name="password" class="form-input" placeholder="Password" required>
      <button type="submit" class="form-button">Login</button>
    </form>
    
    <div class="register-link">
      Belum punya akun? <a href="<?= base_url('register') ?>">Daftar disini</a>
    </div>
  </div>
  
</body>
</html>