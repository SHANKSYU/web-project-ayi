<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Santri | EBeranda</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <!-- Chart.js CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    /* ========== CSS ========== */
    :root {
      --bg-primary: #ffffff;
      --text-primary: #000000;
      --card-bg: #f9f9f9;
      --border-color: #ddd;
      --accent-color: #4a6fa5;
      --success-color: #28a745;
      --hover-bg: #f0f4ff;
    }

    [data-theme="dark"] {
      --bg-primary: #121212;
      --text-primary: #f1f1f1;
      --card-bg: #1e1e1e;
      --border-color: #333;
      --hover-bg: #2a2a2a;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background-color: var(--bg-primary);
      color: var(--text-primary);
      transition: background-color 0.3s, color 0.3s;
    }

    /* Navbar */
    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      background-color: var(--card-bg);
      border-bottom: 1px solid var(--border-color);
      flex-wrap: wrap;
    }

    .navbar-left .logo {
      font-size: 1.4rem;
      font-weight: bold;
    }
    .navbar-left .logo span {
      color: var(--accent-color);
    }

    .navbar-center nav {
      display: flex;
      gap: 1rem;
      align-items: center;
      flex-wrap: wrap;
      justify-content: center;
    }

    .navbar-center a {
      text-decoration: none;
      color: var(--text-primary);
      padding: 0.5rem 1rem;
      border-radius: 6px;
      transition: background 0.2s;
    }
    .navbar-center a:hover, .navbar-center a.active {
      background: var(--hover-bg);
    }

    .dropdown {
      position: relative;
    }
    .dropdown-content {
      display: none;
      position: absolute;
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 6px;
      min-width: 180px;
      z-index: 10;
      top: 100%;
      left: 0;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .dropdown:hover .dropdown-content {
      display: block;
    }
    .dropdown-content a {
      display: block;
      padding: 0.5rem 1rem;
    }
    .dropdown-content a:hover {
      background-color: var(--hover-bg);
    }

    .btn-portal {
      background-color: var(--accent-color);
      color: white !important;
      font-weight: bold;
      padding: 0.5rem 1rem;
      border-radius: 6px;
      text-decoration: none !important;
    }
    .btn-portal:hover {
      background-color: #3a5a80;
    }

    .navbar-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    #theme-toggle {
      background: none;
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      color: var(--text-primary);
    }
    .profile span {
      font-weight: 500;
    }
    .btn-profile {
      font-size: 0.9rem;
      color: var(--accent-color);
      text-decoration: none;
      margin-left: 0.5rem;
    }

    /* Main Container */
    .container {
      padding: 2rem;
      max-width: 1200px;
      margin: 0 auto;
    }

    /* Info Card */
    .info-card {
      background-color: var(--card-bg);
      padding: 1.5rem;
      border-radius: 10px;
      margin-bottom: 2rem;
      border-left: 4px solid var(--accent-color);
    }

    /* Stats Grid */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    .stat-card {
      background-color: var(--card-bg);
      padding: 1.5rem;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    .stat-value {
      font-size: 2rem;
      font-weight: bold;
      margin: 0.5rem 0;
      color: var(--accent-color);
    }

    .progress-bar {
      width: 100%;
      height: 8px;
      background-color: #e0e0e0;
      border-radius: 4px;
      overflow: hidden;
      margin: 0.75rem 0;
    }
    [data-theme="dark"] .progress-bar {
      background-color: #444;
    }
    .progress {
      height: 100%;
      background-color: var(--success-color);
    }
    .status-ontrack {
      color: var(--success-color);
      font-weight: bold;
    }

    /* Content Grid */
    .content-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .card {
      background-color: var(--card-bg);
      padding: 1.5rem;
      border-radius: 10px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .krs-list {
      list-style: none;
      padding: 0;
    }
    .krs-list li {
      padding: 0.5rem 0;
      border-bottom: 1px solid var(--border-color);
    }
    .krs-list li:last-child {
      border-bottom: none;
    }

    /* Charts */
    .chart-container {
      height: 250px;
      margin-top: 1rem;
    }

    /* Jadwal Table */
    .jadwal-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 1rem;
    }
    .jadwal-table th,
    .jadwal-table td {
      padding: 0.75rem;
      text-align: left;
      border-bottom: 1px solid var(--border-color);
    }
    .jadwal-table th {
      background-color: var(--hover-bg);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .navbar {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
      }
      .content-grid,
      .charts-grid {
        grid-template-columns: 1fr;
      }
      .stats-grid {
        grid-template-columns: 1fr 1fr;
      }
      .container {
        padding: 1rem;
      }
      .chart-container {
        height: 200px;
      }
    }
  </style>
</head>
<body>
  <!-- Header / Navbar -->
  <header class="navbar">
    <div class="navbar-left">
      <h1 class="logo">Dashboard Santri <span>EBeranda</span></h1>
    </div>

    <div class="navbar-center">
      <nav>
        <a href="#" class="active">Beranda</a>
        <a href="#">OKRS</a>
        <a href="#">Profile</a>
        <a href="#"><i class="fas fa-chart-line"></i></a>
        <div class="dropdown">
          <a href="#">Sekolah <i class="fas fa-chevron-down"></i></a>
          <div class="dropdown-content">
            <a href="#">Rapor</a>
            <a href="#">Jadwal Pelajaran</a>
            <a href="#">Absensi</a>
          </div>
        </div>
        <div class="dropdown">
          <a href="#">Keagamaan <i class="fas fa-chevron-down"></i></a>
          <div class="dropdown-content">
            <a href="#">Tahfidz</a>
            <a href="#">Kajian</a>
            <a href="#">Shalat Jamaah</a>
          </div>
        </div>
        <a href="#" class="btn-portal">Portal Akademik & Keagamaan</a>
      </nav>
    </div>

    <div class="navbar-right">
      <button id="theme-toggle" aria-label="Ganti tema">
        <i class="fas fa-sun"></i>
      </button>
      <div class="profile">
        <span>Ahmad Fauzi — X-A | NIS: 2024001</span>
        <a href="#" class="btn-profile">Lihat Profile →</a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main class="container">
    <!-- Santri Info Card -->
    <div class="card info-card">
      <h2>Selamat Datang, <strong>Ahmad Fauzi</strong></h2>
      <p>Kelas X-A • NIS: 2024001</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="card stat-card">
        <h3>Mata Pelajaran</h3>
        <p class="stat-value">12</p>
        <small>SMP: 8 | SMA: 10</small>
      </div>
      <div class="card stat-card">
        <h3>Juz Hafalan</h3>
        <p class="stat-value">5 / 15</p>
        <div class="progress-bar">
          <div class="progress" style="width: 33%"></div>
        </div>
        <small>Progress: 33%</small>
      </div>
      <div class="card stat-card">
        <h3>Prestasi Akademik</h3>
        <p class="stat-value">7</p>
        <small>Piala & Sertifikat</small>
      </div>
      <div class="card stat-card">
        <h3>Kegiatan Keagamaan</h3>
        <p class="stat-value">✓</p>
        <small>Kajian Rutin Mingguan</small>
      </div>
    </div>

    <!-- Grafik Nilai & Hafalan -->
    <div class="content-grid charts-grid">
      <div class="card">
        <h3>Perkembangan Nilai Akademik</h3>
        <div class="chart-container">
          <canvas id="nilaiChart"></canvas>
        </div>
      </div>

      <div class="card">
        <h3>Progress Hafalan per Bulan</h3>
        <div class="chart-container">
          <canvas id="hafalanChart"></canvas>
        </div>
      </div>
    </div>

    <!-- KRS & Tahfidz -->
    <div class="content-grid">
      <div class="card">
        <h3>KRS Semester Ini</h3>
        <ul class="krs-list">
          <li>Al-Qur’an & Hadits</li>
          <li>Fiqih</li>
          <li>Aqidah Akhlak</li>
          <li>Bahasa Arab</li>
          <li>Matematika</li>
          <li>Bahasa Indonesia</li>
        </ul>
      </div>

      <div class="card">
        <h3>Progress Tahfidz Al-Qur’an</h3>
        <div class="hafalan-detail">
          <p><strong>Juz Terakhir:</strong> Juz 5 (Al-Ma’idah)</p>
          <p><strong>Target Semester:</strong> 8 Juz</p>
          <p><strong>Status:</strong> <span class="status-ontrack">On Track</span></p>
          <div class="progress-bar">
            <div class="progress" style="width: 62.5%"></div>
          </div>
          <small>5 dari 8 juz — 62.5%</small>
        </div>
      </div>
    </div>

    <!-- Jadwal Kajian -->
    <div class="card">
      <h3>Jadwal & Kajian Rutin</h3>
      <table class="jadwal-table">
        <thead>
          <tr>
            <th>Hari</th>
            <th>Waktu</th>
            <th>Kajian</th>
            <th>Pemateri</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Senin</td><td>16.00–17.00</td><td>Tafsir Surah Al-Kahfi</td><td>Ust. Zainul</td></tr>
          <tr><td>Rabu</td><td>16.00–17.00</td><td>Hadits Arbain</td><td>Ust. Rofi’i</td></tr>
          <tr><td>Jumat</td><td>17.30–18.30</td><td>Kajian Akhlak</td><td>Ust. Lutfi</td></tr>
        </tbody>
      </table>
    </div>
  </main>

  <!-- JavaScript -->
  <script>
    // ========== JS ==========
    document.addEventListener('DOMContentLoaded', () => {
      const themeToggle = document.getElementById('theme-toggle');
      const body = document.documentElement;

      // Load saved theme
      const savedTheme = localStorage.getItem('theme') || 'light';
      body.setAttribute('data-theme', savedTheme);
      updateThemeIcon(savedTheme);

      // Toggle theme
      themeToggle.addEventListener('click', () => {
        const current = body.getAttribute('data-theme');
        const newTheme = current === 'light' ? 'dark' : 'light';
        body.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon(newTheme);
        // Update chart colors on theme change
        nilaiChart.update();
        hafalanChart.update();
      });

      function updateThemeIcon(theme) {
        const icon = themeToggle.querySelector('i');
        icon.className = theme === 'dark' ? 'fas fa-moon' : 'fas fa-sun';
      }

      // === Chart Colors Helper ===
      function getChartColors() {
        const isDark = body.getAttribute('data-theme') === 'dark';
        return {
          gridColor: isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)',
          tickColor: isDark ? '#f1f1f1' : '#000',
          backgroundColor: isDark ? 'rgba(60,60,60,0.2)' : 'rgba(200,200,200,0.1)',
          borderColor: '#4a6fa5',
          pointBackgroundColor: '#4a6fa5',
          barBackgroundColor: 'rgba(74, 111, 165, 0.6)',
        };
      }

      // === Nilai Akademik Chart (Line) ===
      const nilaiCtx = document.getElementById('nilaiChart').getContext('2d');
      const nilaiData = {
        labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
          label: 'Rata-rata Nilai',
          data: [88, 90, 89, 92, 91, 93],
          borderColor: '#4a6fa5',
          backgroundColor: 'rgba(74, 111, 165, 0.1)',
          tension: 0.3,
          fill: true
        }]
      };
      const nilaiChart = new Chart(nilaiCtx, {
        type: 'line',
        data: nilaiData,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              labels: {
                color: () => getChartColors().tickColor
              }
            }
          },
          scales: {
            x: {
              ticks: { color: () => getChartColors().tickColor },
              grid: { color: () => getChartColors().gridColor }
            },
            y: {
              min: 80,
              max: 100,
              ticks: { color: () => getChartColors().tickColor },
              grid: { color: () => getChartColors().gridColor }
            }
          }
        }
      });

      // === Hafalan Chart (Bar) ===
      const hafalanCtx = document.getElementById('hafalanChart').getContext('2d');
      const hafalanData = {
        labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
          label: 'Juz Hafalan',
          data: [1, 2, 3, 4, 5, 5],
          backgroundColor: 'rgba(74, 111, 165, 0.6)',
          borderColor: '#4a6fa5',
          borderWidth: 1
        }]
      };
      const hafalanChart = new Chart(hafalanCtx, {
        type: 'bar',
        data: hafalanData,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              labels: {
                color: () => getChartColors().tickColor
              }
            }
          },
          scales: {
            x: {
              ticks: { color: () => getChartColors().tickColor },
              grid: { color: () => getChartColors().gridColor }
            },
            y: {
              beginAtZero: true,
              max: 8,
              ticks: { color: () => getChartColors().tickColor },
              grid: { color: () => getChartColors().gridColor }
            }
          }
        }
      });

      // Optional: Watch for theme changes via storage (not needed here, but good practice)
    });
  </script>
</body>
</html>