<div class="sidebar">
  <div>
    <div class="logo">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo">
    </div>

    <div class="menu">
      <!-- Dashboard -->
      <a href="<?= base_url('dashboard') ?>" class="menu-link">
        <div class="menu-item active">
          <span>DASHBOARD</span>
        </div>
      </a>

      <!-- Master Data -->
      <div class="menu-item" onclick="toggleDropdown(this)">
        <span>MASTER DATA</span>
        <span class="dropdown-arrow">▼</span>
      </div>
      <div class="submenu">
        <a href="<?= base_url('beras') ?>" class="submenu-link">
          <div class="submenu-item">
            <span>Data Beras</span>
            <img src="<?= base_url('assets/icon/beras.png') ?>" class="icon">
          </div>
        </a>
        <a href="<?= base_url('pemasok') ?>" class="submenu-link">
          <div class="submenu-item">
            <span>Data Pemasok</span>
            <img src="<?= base_url('assets/icon/pemasok.png') ?>" class="icon">
          </div>
        </a>
        <a href="<?= base_url('pelanggan') ?>" class="submenu-link">
          <div class="submenu-item">
            <span>Data Pelanggan</span>
            <img src="<?= base_url('assets/icon/pelanggan.png') ?>" class="icon">
          </div>
        </a>
        <a href="<?= base_url('pengguna') ?>" class="submenu-link">
          <div class="submenu-item">
            <span>Data Pengguna</span>
            <img src="<?= base_url('assets/icon/user.png') ?>" class="icon">
          </div>
        </a>
      </div>

      <!-- Transaksi -->
      <div class="menu-item" onclick="toggleDropdown(this)">
        <span>TRANSAKSI</span>
        <span class="dropdown-arrow">▼</span>
      </div>
      <div class="submenu">
        <a href="<?= base_url('transaksimasuk') ?>" class="submenu-link">
          <div class="submenu-item">
            <span>Transaksi Masuk</span>
            <img src="<?= base_url('assets/icon/masuk.png') ?>" class="icon">
          </div>
        </a>
        <a href="<?= base_url('transaksikeluar') ?>" class="submenu-link">
          <div class="submenu-item">
            <span>Transaksi Keluar</span>
            <img src="<?= base_url('assets/icon/keluar.png') ?>" class="icon">
          </div>
        </a>
      </div>
    </div>
  </div>

  <!-- Logout -->
  <div class="logout-wrapper">
    <a href="<?= base_url('logout') ?>" class="logout-section" onclick="return confirmLogout();">
      <img src="<?= base_url('assets/img/logout.png') ?>" alt="Logout" /> Logout
    </a>
  </div>
</div>
