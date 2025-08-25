<div class="main">
  <div class="header">
    <div class="header-title">LOGISTIQ BERAS</div>
    <div class="profile">
      <div class="profile-name">
        <?php 
        // Ambil nama pengguna dari session
        if (session()->get('logged_in')) {
          // Cek apakah ada nama_lengkap di session
          if (session()->get('nama_lengkap')) {
            echo session()->get('nama_lengkap');
          } 
          // Jika tidak ada nama_lengkap, gunakan username
          elseif (session()->get('username')) {
            echo session()->get('username');
          }
          // Fallback jika tidak ada keduanya
          else {
            echo 'User';
          }
        } else {
          echo 'Guest';
        }
        ?>
      </div>
    <div class="profile-icon">
      <?php 
      $user_images = session()->get('images');

      if (!empty($user_images)) {
          if (file_exists(FCPATH . 'uploads/pengguna/' . $user_images)) {
              $foto_header = base_url('uploads/pengguna/' . $user_images);
              ?>
              <img src="<?= $foto_header ?>" 
                  alt="Profile" 
                  style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover"
                  onerror="this.src='<?= base_url('assets/img/default.png') ?>'">
              <?php
          } else {
              echo session()->get('role') == 'admin' ? '👑' : '👤';
          }
      } else {
          echo session()->get('role') == 'admin' ? '👑' : '👤';
      }
      ?>
      </div>
    </div>
  </div>