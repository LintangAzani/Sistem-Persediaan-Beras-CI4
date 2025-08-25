// Flag untuk mencegah multiple executions
let isSettingActiveMenu = false;

// Fungsi untuk toggle dropdown
function toggleDropdown(element) {
  // Jangan toggle jika sedang setting active menu
  if (isSettingActiveMenu) {
    return;
  }

  const submenu = element.nextElementSibling;
  const arrow = element.querySelector('.dropdown-arrow');

  // Tutup dropdown lain yang terbuka (kecuali yang sedang active)
  document.querySelectorAll('.submenu.open').forEach(menu => {
    if (menu !== submenu) {
      // Cek apakah menu ini memiliki submenu yang active
      const hasActiveSubmenu = menu.querySelector('.submenu-item.active');
      if (!hasActiveSubmenu) {
        menu.classList.remove('open');
        const menuArrow = menu.previousElementSibling.querySelector('.dropdown-arrow');
        if (menuArrow) {
          menuArrow.classList.remove('open');
        }
      }
    }
  });

  // Toggle dropdown yang diklik hanya jika tidak memiliki item active
  const hasActiveSubmenu = submenu.querySelector('.submenu-item.active');
  if (!hasActiveSubmenu) {
    submenu.classList.toggle('open');
    arrow.classList.toggle('open');
  }
}

// Fungsi untuk set active menu berdasarkan URL
function setActiveMenuFromURL() {
  // Set flag untuk mencegah toggle dropdown
  isSettingActiveMenu = true;
  
  const currentPath = window.location.pathname;
  const pathSegments = currentPath.split('/').filter(segment => segment !== '');
  
  console.log('Current path:', currentPath);
  console.log('Path segments:', pathSegments);
  
  // Reset all active states
  document.querySelectorAll('.menu-item').forEach(item => {
    item.classList.remove('active');
  });
  document.querySelectorAll('.submenu-item').forEach(item => {
    item.classList.remove('active');
  });

  // Function untuk mendeteksi kategori dan submenu berdasarkan path segments
  function analyzePathSegments(segments) {
    let category = null;
    let submenu = null;
    
    // Cek setiap segment untuk menentukan kategori dan submenu
    for (let segment of segments) {
      // Dashboard
      if (segment === 'dashboard') {
        return { category: 'dashboard', submenu: null };
      }
      
      // Master Data
      if (segment === 'beras') {
        category = 'master-data';
        submenu = 'Data Beras';
      } else if (segment === 'data-pemasok' || segment === 'pemasok') {
        category = 'master-data';
        submenu = 'Data Pemasok';
      } else if (segment === 'data-pelanggan' || segment === 'pelanggan') {
        category = 'master-data';
        submenu = 'Data Pelanggan';
      } else if (segment === 'data-pengguna' || segment === 'pengguna') {
        category = 'master-data';
        submenu = 'Data Pengguna';
      }
      
      // Transaksi
      else if (segment === 'transaksimasuk') {
        category = 'transaksi';
        submenu = 'Transaksi Masuk';
      } else if (segment === 'transaksikeluar') {
        category = 'transaksi';
        submenu = 'Transaksi Keluar';
      }
      
      // Laporan
      else if (segment === 'laporanmasuk') {
        category = 'laporan';
        submenu = 'Laporan Masuk';
      } else if (segment === 'laporankeluar') {
        category = 'laporan';
        submenu = 'Laporan Keluar';
      }
    }
    
    return { category, submenu };
  }

  // Analisis path untuk mendapatkan kategori dan submenu
  const result = analyzePathSegments(pathSegments);
  
  console.log('Analysis result:', result);

  // Tutup semua dropdown terlebih dahulu
  document.querySelectorAll('.submenu').forEach(menu => {
    menu.classList.remove('open');
  });
  document.querySelectorAll('.dropdown-arrow').forEach(arrow => {
    arrow.classList.remove('open');
  });

  // Set active menu based on analysis result
  if (result.category === 'dashboard') {
    // Dashboard active
    const dashboardLink = document.querySelector('a[href*="dashboard"]');
    if (dashboardLink) {
      const dashboardItem = dashboardLink.querySelector('.menu-item');
      if (dashboardItem) {
        dashboardItem.classList.add('active');
      }
    }
  } else if (result.category) {
    // Find and activate parent menu item
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
      const menuSpan = item.querySelector('span');
      if (menuSpan) {
        const menuText = menuSpan.textContent.toLowerCase();
        const categoryText = result.category.replace('-', ' ');
        
        if (menuText.includes(categoryText)) {
          item.classList.add('active');
          
          // Open the dropdown dengan delay untuk mencegah flicker
          setTimeout(() => {
            const submenu = item.nextElementSibling;
            const arrow = item.querySelector('.dropdown-arrow');
            if (submenu && arrow) {
              submenu.classList.add('open');
              arrow.classList.add('open');
            }
          }, 50);
        }
      }
    });

    // Find and activate specific submenu item
    if (result.submenu) {
      setTimeout(() => {
        const submenuItems = document.querySelectorAll('.submenu-item');
        submenuItems.forEach(item => {
          const itemSpan = item.querySelector('span');
          if (itemSpan && itemSpan.textContent === result.submenu) {
            item.classList.add('active');
          }
        });
      }, 100);
    }
  }

  // Reset flag setelah selesai dengan delay
  setTimeout(() => {
    isSettingActiveMenu = false;
  }, 200);
}

// Fungsi untuk menjaga dropdown tetap terbuka saat hover
function keepDropdownOpen(menuItem) {
  const submenu = menuItem.nextElementSibling;
  if (submenu) {
    let timeoutId;
    
    menuItem.addEventListener('mouseleave', function() {
      timeoutId = setTimeout(() => {
        if (!submenu.matches(':hover') && !menuItem.matches(':hover')) {
          // Hanya tutup jika tidak ada yang active di submenu
          const hasActiveSubmenu = submenu.querySelector('.submenu-item.active');
          if (!hasActiveSubmenu && !isSettingActiveMenu) {
            submenu.classList.remove('open');
            const arrow = menuItem.querySelector('.dropdown-arrow');
            if (arrow) {
              arrow.classList.remove('open');
            }
          }
        }
      }, 300);
    });
    
    submenu.addEventListener('mouseenter', function() {
      clearTimeout(timeoutId);
    });
    
    submenu.addEventListener('mouseleave', function() {
      timeoutId = setTimeout(() => {
        const hasActiveSubmenu = submenu.querySelector('.submenu-item.active');
        if (!hasActiveSubmenu && !isSettingActiveMenu) {
          submenu.classList.remove('open');
          const arrow = menuItem.querySelector('.dropdown-arrow');
          if (arrow) {
            arrow.classList.remove('open');
          }
        }
      }, 300);
    });
  }
}

// Fungsi untuk menangani klik pada submenu
function handleSubmenuClick(element, event) {
  // Jangan prevent default, biarkan link berfungsi normal
  // State akan diatur ulang oleh setActiveMenuFromURL() setelah page load
}

// Legacy functions (untuk kompatibilitas)
function selectMenu(element) {
  // Function ini tidak diperlukan lagi karena menggunakan real navigation
  // State akan dikelola oleh setActiveMenuFromURL()
}

function selectSubmenu(element) {
  // Function ini tidak diperlukan lagi karena menggunakan real navigation
  // State akan dikelola oleh setActiveMenuFromURL()
}

function updatePageContent(pageName) {
  const currentPageElement = document.getElementById('current-page');
  const pageContentElement = document.getElementById('page-content');
  
  if (currentPageElement) {
    currentPageElement.textContent = pageName;
  }
  
  if (pageContentElement) {
    pageContentElement.innerHTML = `
      <h2 style="color: #2f2f2f; margin-bottom: 20px;">${pageName}</h2>
      <p style="color: #666; line-height: 1.6;">
        Halaman ${pageName} sedang dalam pengembangan.
      </p>
    `;
  }
}

function goToDashboard() {
  window.location.href = base_url + 'dashboard';
}

function confirmLogout() {
  return confirm("Apakah Anda yakin ingin logout?");
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
  // Set active menu berdasarkan URL saat ini dengan delay
  setTimeout(() => {
    setActiveMenuFromURL();
  }, 100);
  
  // Setup event listeners untuk dropdown behavior
  const menuItems = document.querySelectorAll('.menu-item');
  menuItems.forEach(item => {
    if (item.nextElementSibling && item.nextElementSibling.classList.contains('submenu')) {
      keepDropdownOpen(item);
    }
  });
  
  // Tambahkan smooth transition untuk submenu items
  const submenuLinks = document.querySelectorAll('.submenu-link');
  submenuLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      // Tambahkan sedikit delay untuk visual feedback
      const submenuItem = this.querySelector('.submenu-item');
      if (submenuItem && !isSettingActiveMenu) {
        submenuItem.style.transform = 'translateX(8px)';
        submenuItem.style.transition = 'transform 0.15s ease';
        setTimeout(() => {
          submenuItem.style.transform = '';
        }, 150);
      }
    });
  });
});

// Update active menu saat halaman berubah (untuk SPA atau AJAX navigation)
window.addEventListener('popstate', function() {
  setTimeout(() => {
    setActiveMenuFromURL();
  }, 100);
});

// Tambahkan event listener untuk mencegah multiple clicks
document.addEventListener('click', function(e) {
  if (isSettingActiveMenu && (e.target.classList.contains('menu-item') || e.target.closest('.menu-item'))) {
    e.preventDefault();
    e.stopPropagation();
  }
});