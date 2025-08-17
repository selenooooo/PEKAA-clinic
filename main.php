<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MyPekaa Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      min-height: 100vh;
    }

    .container {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .main-content {
      margin-left: 100px;
      margin-top: 80px;
      padding: 40px;
      transition: margin-left 0.3s ease;
      flex-grow: 1;
    }

    .main-content.collapsed {
      margin-left: 80px;
    }

    .page-header {
      margin-bottom: 30px;
    }

    .page-title {
      font-family: 'Montserrat', sans-serif;
      font-size: 32px;
      font-weight: 700;
      color: #2d3748;
      margin-bottom: 8px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .page-subtitle {
      font-size: 16px;
      color: #64748b;
      font-weight: 400;
    }

    .dashboard {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .dashboard-tile {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 16px;
      padding: 30px 20px;
      text-align: center;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      text-decoration: none;
      color: #333;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      border: 1px solid rgba(255, 255, 255, 0.2);
      position: relative;
      overflow: hidden;
    }

    .dashboard-tile::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .dashboard-tile:hover::before {
      left: 100%;
    }

    .dashboard-tile:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
      border-color: rgba(102, 126, 234, 0.3);
    }

    .dashboard-icon {
      width: 80px;
      height: 80px;
      border-radius: 4px;
      background: linear-gradient(135deg,rgb(109, 182, 182) 0%,rgb(59, 208, 219) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 32px;
      color: white;
      margin-bottom: 16px;
      box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
      transition: all 0.3s ease;
    }

    .dashboard-tile:hover .dashboard-icon {
      transform: scale(1.1) rotate(-5deg);
      box-shadow: 0 12px 30px rgba(102, 126, 234, 0.4);
    }

    .dashboard-icon img {
      width: 50px;
      height: 50px;
      object-fit: contain;
      filter: brightness(0) invert(1);
    }

    .dashboard-label {
      font-family: 'Montserrat', sans-serif;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      color: #4a5568;
    }

    .chart-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      margin-bottom: 30px;
    }

    .chart-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .chart-full-row {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      margin-top: 30px;
    }

    .chart-box {
      background: #fff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }

    .chart-box:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    .chart-title {
      font-size: 1.2rem;
      margin-bottom: 10px;
      text-align: center;
      font-weight: 600;
      color: #2d3748;
    }

    .chart-wrapper {
      width: 100%;
      height: 300px;
      position: relative;
    }

    .chart-wrapper.imunisasi {
      height: 400px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 5px;
      padding: 20px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s ease;
    }

    .stat-card:hover {
      transform: translateY(-2px);
    }

    .stat-number {
      font-size: 28px;
      font-weight: 700;
      color: #2d3748;
      font-family: 'Montserrat', sans-serif;
    }

    .stat-label {
      font-size: 14px;
      color: #64748b;
      margin-top: 4px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .stat-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
      font-size: 18px;
    }

    .stat-appointments .stat-icon {
      background: rgba(59, 131, 246, 0.74);
      color: rgb(255, 255, 255);
    }

    .stat-registrations .stat-icon {
      background: rgba(59, 131, 246, 0.74);
      color: rgb(255, 255, 255);
    }

    .stat-users .stat-icon {
      background: rgba(59, 131, 246, 0.74);
      color: rgb(255, 255, 255);
    }

    .stat-total-kids .stat-icon {
      background: rgba(59, 131, 246, 0.74);
      color: rgb(255, 255, 255);
    }

    @media (max-width: 1200px) {
      .chart-row {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      }
    }

    @media (max-width: 768px) {
      .main-content {
        margin-left: 0;
        margin-top: 70px;
        padding: 20px;
      }

      .page-title {
        font-size: 24px;
      }

      .dashboard {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
      }

      .dashboard-tile {
        padding: 20px 15px;
      }

      .dashboard-icon {
        width: 60px;
        height: 60px;
        font-size: 24px;
      }

      .stats-grid {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .chart-row {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .chart-wrapper {
        height: 250px;
      }

      .chart-wrapper.imunisasi {
        height: 350px;
      }
    }

    @media (max-width: 480px) {
      .main-content {
        padding: 15px;
      }

      .page-title {
        font-size: 20px;
      }

      .dashboard {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
      }

      .dashboard-tile {
        padding: 15px 10px;
      }

      .dashboard-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
      }

      .dashboard-label {
        font-size: 11px;
      }

      .chart-wrapper {
        height: 200px;
      }

      .chart-wrapper.imunisasi {
        height: 300px;
      }
    }
  </style>
</head>
<body>
  <?php include 'navbar/navbar.php'; ?>

  <div class="container">
    <main class="main-content" id="mainContent">
      <div class="page-header">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Selamat datang ke sistem pengurusan MyPekaa</p>
      </div>

      <div class="stats-grid">
        <div class="stat-card stat-appointments">
          <div class="stat-icon">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="stat-number" id="today-appointments">0</div>
          <div class="stat-label">Temujanji Hari Ini</div>
        </div>
        <div class="stat-card stat-registrations">
          <div class="stat-icon">
            <i class="fas fa-user-plus"></i>
          </div>
          <div class="stat-number" id="last-month-registrations">0</div>
          <div class="stat-label">Jumlah Anak Bulan Lepas</div>
        </div>
        <div class="stat-card stat-total-kids">
          <div class="stat-icon">
            <i class="fas fa-child"></i>
          </div>
          <div class="stat-number" id="total-kids">0</div>
          <div class="stat-label">Jumlah Anak Keseluruhan</div>
        </div>
        <div class="stat-card stat-users">
          <div class="stat-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="stat-number" id="total-users">0</div>
          <div class="stat-label">Jumlah Pengguna PEKAA</div>
        </div>
      </div>

      <div class="dashboard">
        <a href="appt.php" class="dashboard-tile">
          <div class="dashboard-icon"><i class="fas fa-calendar-check"></i></div>
          <div class="dashboard-label">Temu Janji</div>
        </a>
        <a href="check_child.php" class="dashboard-tile">
          <div class="dashboard-icon"><i class="fas fa-child"></i></div>
          <div class="dashboard-label">Maklumat Anak</div>
        </a>
        <a href="register_child.php" class="dashboard-tile">
          <div class="dashboard-icon"><i class="fas fa-file-medical"></i></div>
          <div class="dashboard-label">Daftar Anak</div>
        </a>
        </a>
        <a href="qr_kehadiran.php" class="dashboard-tile">
          <div class="dashboard-icon"><i class="fas fa-qrcode"></i></div>
          <div class="dashboard-label">QR Kehadiran</div>
        </a>
        <a href="register_pekaa.php" class="dashboard-tile">
          <div class="dashboard-icon"><i class="fas fa-people-arrows"></i></div>
          <div class="dashboard-label">Daftar PeKAA</div>
        </a>
        <a href="pekaa_user.php" class="dashboard-tile">
          <div class="dashboard-icon"><i class="fas fa-user"></i></div>
          <div class="dashboard-label">PeKAA Apps</div>
        </a>
      </div>

      <div class="chart-container">
        <div class="chart-row">
          <div class="chart-box">
            <h3 class="chart-title">Analitik Kelahiran Anak</h3>
            <div class="chart-wrapper">
              <canvas id="anakChart"></canvas>
            </div>
          </div>
          <div class="chart-box">
            <h3 class="chart-title">Analitik Temujanji</h3>
            <div class="chart-wrapper">
              <canvas id="temujanjiChart"></canvas>
            </div>
          </div>
          <div class="chart-box">
            <h3 class="chart-title">Analitik Tumbesaran Anak</h3>
            <div class="chart-wrapper">
              <canvas id="anakBermasalahChart"></canvas>
            </div>
          </div>
        </div>
        <div class="chart-full-row">
          <div class="chart-box">
            <h3 class="chart-title">Analitik Imunisasi</h3>
            <div class="chart-wrapper imunisasi">
              <canvas id="immunizationChart"></canvas>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="module">
import { db } from "./js/firebase-config.js";
import {
  collection,
  query,
  where,
  onSnapshot,
  getDocs
} from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

// BMI Z-Score Reference Data
const zScoreBMI = {
  perempuan: {
    label: "BMI-for-age (Perempuan)",
    minus3SD: [10.1, 10.8, 11.8, 12.4, 12.7, 12.9, 13.0, 13.0, 13.0, 12.9, 12.9, 12.8, 12.7, 12.6, 12.6, 12.5, 12.4, 12.4, 12.3, 12.3, 12.2, 12.2, 12.2, 12.2, 12.1],
    minus2SD: [11.1, 12.0, 13.0, 13.6, 13.9, 14.1, 14.1, 14.2, 14.1, 14.1, 14.0, 13.9, 13.8, 13.7, 13.6, 13.5, 13.5, 13.4, 13.3, 13.3, 13.2, 13.2, 13.1, 13.1, 13.1],
    median: [13.3, 14.6, 15.8, 16.4, 16.7, 16.8, 16.9, 16.9, 16.8, 16.7, 16.6, 16.5, 16.4, 16.2, 16.1, 16.0, 15.9, 15.8, 15.7, 15.7, 15.6, 15.5, 15.5, 15.4, 15.4],
    plus2SD: [16.1, 17.5, 19.0, 19.7, 20.0, 20.2, 20.3, 20.3, 20.2, 20.1, 19.9, 19.8, 19.6, 19.5, 19.3, 19.2, 19.1, 18.9, 18.8, 18.8, 18.7, 18.6, 18.5, 18.5, 18.4]
  },
  lelaki: {
    label: "BMI-for-age (Lelaki)",
    minus3SD: [10.2, 11.3, 12.5, 13.1, 13.4, 13.5, 13.6, 13.7, 13.6, 13.6, 13.5, 13.4, 13.4, 13.3, 13.2, 13.1, 13.1, 13.0, 12.9, 12.9, 12.8, 12.8, 12.7, 12.7, 12.7],
    minus2SD: [11.1, 12.4, 13.7, 14.3, 14.5, 14.7, 14.7, 14.8, 14.7, 14.7, 14.6, 14.5, 14.4, 14.3, 14.2, 14.1, 14.0, 13.9, 13.9, 13.8, 13.7, 13.7, 13.6, 13.6, 13.6],
    median: [13.4, 14.9, 16.3, 16.9, 17.2, 17.3, 17.3, 17.3, 17.3, 17.2, 17.0, 16.9, 16.8, 16.7, 16.6, 16.4, 16.3, 16.2, 16.1, 16.1, 16.0, 15.9, 15.8, 15.8, 15.7],
    plus2SD: [16.3, 17.8, 19.4, 20.0, 20.3, 20.5, 20.5, 20.5, 20.4, 20.3, 20.1, 20.0, 19.8, 19.7, 19.5, 19.4, 19.3, 19.1, 19.0, 18.9, 18.8, 18.7, 18.7, 18.6, 18.5]
  }
};

// Vaccine Schedule
const vaccineSchedule = {
  "BCG": 0,
  "Hepatitis B (Dos 1)": 0,
  "Hepatitis B (Dos 2)": 1,
  "DTaP-DT (Dos 1)": 2,
  "Hib (Dos 1)": 2,
  "IPV (Dos 1)": 2,
  "DTaP-DT (Dos 2)": 3,
  "Hib (Dos 2)": 3,
  "IPV (Dos 2)": 3,
  "DTaP-DT (Dos 3)": 5,
  "Hib (Dos 3)": 5,
  "IPV (Dos 3)": 5,
  "Hepatitis B (Dos 3)": 6,
  "MMR": 12,
  "DTaP-DT (Booster)": 18,
  "Hib (Booster)": 18,
  "IPV (Booster)": 18
};
const vaccineTypes = Object.keys(vaccineSchedule);

// State Variables
let monthlyBirthCounts = {};
let weeklyAppointmentData = [];
let todayAppointments = 0;
let lastMonthRegistrations = 0;
let totalRegisteredUsers = 0;
let totalKids = 0;
let bmiProblematicCounts = [0, 0];
let vaccinatedCounts = new Array(vaccineTypes.length).fill(0);
let unvaccinatedCounts = new Array(vaccineTypes.length).fill(0);

// Utility Functions
function formatDate(date) {
  return date.toISOString().split("T")[0];
}

function formatDateLabel(date) {
  return `${date.getDate()}/${date.getMonth() + 1}`;
}

function calculateAgeInMonths(dob, today = new Date()) {
  let birth = dob.toDate ? dob.toDate() : new Date(dob);
  if (isNaN(birth)) {
    console.error(`Invalid date of birth: ${dob}`);
    return 0;
  }
  let months = (today.getFullYear() - birth.getFullYear()) * 12 + (today.getMonth() - birth.getMonth());
  if (today.getDate() < birth.getDate()) months--;
  return Math.max(0, months);
}

function isBMINormal(bmi, gender, month) {
  if (month < 1 || month > 24) return true;
  const index = month - 1;
  const genderData = zScoreBMI[gender];
  if (!genderData) return true;
  const minus2SD = genderData.minus2SD[index];
  const plus2SD = genderData.plus2SD[index];
  return bmi >= minus2SD && bmi <= plus2SD;
}

function getTwoMonthPeriod() {
  const today = new Date();
  const currentMonth = today.getMonth() + 1;
  const currentYear = today.getFullYear();
  const periods = [];
  for (let i = 1; i >= 0; i--) {
    let month = currentMonth - i;
    let year = currentYear;
    if (month <= 0) {
      month += 12;
      year--;
    }
    periods.push({
      month: month,
      year: year,
      label: new Date(year, month - 1).toLocaleString('ms-MY', { month: 'long', year: 'numeric' })
    });
  }
  return periods;
}

function getLastMonthRange() {
  const today = new Date();
  const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
  const firstDay = new Date(lastMonth.getFullYear(), lastMonth.getMonth(), 1);
  const lastDay = new Date(lastMonth.getFullYear(), lastMonth.getMonth() + 1, 0);
  return {
    start: formatDate(firstDay),
    end: formatDate(lastDay)
  };
}

function getWeeklyRanges() {
  const today = new Date();
  const currentYear = today.getFullYear();
  const currentMonth = today.getMonth();
  const firstDayOfMonth = new Date(currentYear, currentMonth, 1);
  const monthName = firstDayOfMonth.toLocaleString('ms-MY', { month: 'long' });

  const weeks = [];
  let currentDate = new Date(firstDayOfMonth);
  
  while (currentDate.getDay() !== 1) {
    currentDate.setDate(currentDate.getDate() + 1);
  }

  for (let i = 0; i < 4; i++) {
    const weekStart = new Date(currentDate);
    if (weekStart.getMonth() !== currentMonth) break;
    
    const weekEnd = new Date(weekStart);
    weekEnd.setDate(weekStart.getDate() + 4);
    weekEnd.setHours(23, 59, 59, 999);

    if (weekEnd.getMonth() !== currentMonth) {
      weekEnd.setDate(0);
      weekEnd.setHours(23, 59, 59, 999);
    }

    weeks.push({
      start: weekStart,
      end: weekEnd,
      startStr: formatDate(weekStart),
      endStr: formatDate(weekEnd),
      label: `${formatDateLabel(weekStart)}-${formatDateLabel(weekEnd)}`
    });

    currentDate.setDate(currentDate.getDate() + 7);
  }

  console.log("Weekly Ranges:", weeks.map(w => ({
    label: w.label,
    start: w.startStr,
    end: w.endStr
  })));
  return { weeks, monthName, currentYear };
}

function initializeWeeklyData(weeks) {
  const data = weeks.map(() => ({
    totalAppointments: 0,
    attendances: 0,
    attendancePercentage: 0
  }));
  console.log("Initialized weeklyAppointmentData:", data);
  return data;
}

function createAnakChart() {
  return new Chart(document.getElementById("anakChart").getContext("2d"), {
    type: "bar",
    data: {
      labels: [],
      datasets: [{
        label: "Jumlah Anak",
        data: [],
        backgroundColor: "#4a90e2",
        borderRadius: 6,
        borderWidth: 1,
        borderColor: "#3a7bd5",
        maxBarThickness: 50
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: "Kelahiran Anak Bulanan",
          font: { size: 14, weight: 'bold' },
          color: '#2d3748'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 },
          grid: { color: 'rgba(0,0,0,0.1)' },
          title: { display: true, text: 'Bilangan Kelahiran' }
        },
        x: {
          grid: { display: false },
          title: { display: true, text: 'Bulan' },
          ticks: { autoSkip: false, maxRotation: 45, minRotation: 45 }
        }
      }
    }
  });
}

function createTemujanjiChart(weeks, monthName, currentYear) {
  return new Chart(document.getElementById("temujanjiChart").getContext("2d"), {
    type: 'line',
    data: {
      labels: weeks.map(w => w.label),
      datasets: [{
        label: 'Kadar Kehadiran (%)',
        data: [],
        borderColor: '#10b981',
        backgroundColor: '#10b981',
        fill: false,
        pointRadius: 5,
        pointHoverRadius: 8,
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: true,
          position: 'top',
          labels: { padding: 20, usePointStyle: true }
        },
        title: {
          display: true,
          text: `Kadar Kehadiran Temujanji Bulanan (${monthName} ${currentYear})`,
          font: { size: 14, weight: 'bold' },
          color: '#2d3748'
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              const value = context.parsed.y;
              return value === 0 ? 'Tiada temujanji' : `${value}% Kehadiran`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          max: 100,
          ticks: {
            stepSize: 10,
            callback: value => `${value}%`
          },
          grid: { color: 'rgba(0,0,0,0.1)' },
          title: { display: true, text: 'Kadar Kehadiran (%)' }
        },
        x: {
          grid: { display: false },
          title: { display: true, text: 'Minggu' }
        }
      }
    }
  });
}

function createAnakBermasalahChart(twoMonthsPeriod) {
  return new Chart(document.getElementById("anakBermasalahChart").getContext("2d"), {
    type: 'bar',
    data: {
      labels: twoMonthsPeriod.map(p => p.label),
      datasets: [{
        label: 'Anak dengan BMI Tidak Normal',
        data: [0, 0],
        backgroundColor: ['#f87171', '#fca5a5'],
        borderRadius: 6,
        borderWidth: 1,
        borderColor: ['#ef4444', '#f87171'],
        maxBarThickness: 60
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: true, position: 'top' },
        title: {
          display: true,
          text: 'Perbandingan Anak dengan BMI Tidak Normal (2 Bulan)',
          font: { size: 14, weight: 'bold' },
          color: '#2d3748'
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return `${context.dataset.label}: ${context.parsed.y} anak`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 },
          grid: { color: 'rgba(0,0,0,0.1)' },
          title: { display: true, text: 'Bilangan Anak' }
        },
        x: {
          grid: { display: false },
          title: { display: true, text: 'Bulan' }
        }
      }
    }
  });
}

function createImunisasiChart() {
  return new Chart(document.getElementById("immunizationChart").getContext("2d"), {
    type: 'bar',
    data: {
      labels: vaccineTypes,
      datasets: [
        {
          label: 'Vaccinated',
          data: vaccinatedCounts,
          backgroundColor: '#10b981',
          borderColor: '#0d9f73',
          borderWidth: 1
        },
        {
          label: 'Unvaccinated',
          data: unvaccinatedCounts,
          backgroundColor: '#ef4444',
          borderColor: '#dc2626',
          borderWidth: 1
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: true, position: 'top', labels: { padding: 20, usePointStyle: true } },
        title: {
          display: true,
          text: 'Type 1 Immunization Coverage',
          font: { size: 14, weight: 'bold' },
          color: '#2d3748'
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1 },
          grid: { color: 'rgba(0,0,0,0.1)' },
          title: { display: true, text: 'Number of Babies' }
        },
        x: {
          grid: { display: false },
          title: { display: true, text: 'Type of Immunization' },
          ticks: { autoSkip: false, maxRotation: 45, minRotation: 45 }
        }
      }
    }
  });
}

function updateCharts(anakChart, temujanjiChart, anakBermasalahChart, imunisasiChart) {
  const currentMonth = new Date().getFullYear() + '-' + (new Date().getMonth() + 1).toString().padStart(2, '0');
  const monthsToShow = [];
  for (let i = 2; i >= 0; i--) {
    const month = new Date();
    month.setMonth(month.getMonth() - i);
    const monthKey = `${month.getFullYear()}-${(month.getMonth() + 1).toString().padStart(2, "0")}`;
    monthsToShow.push(monthKey);
  }

  anakChart.data.labels = monthsToShow.map(month => {
    const [year, monthNum] = month.split("-");
    return new Date(year, monthNum - 1).toLocaleString("ms-MY", { month: "short", year: "numeric" });
  });
  anakChart.data.datasets[0].data = monthsToShow.map(month => monthlyBirthCounts[month] || 0);
  anakChart.update();

  temujanjiChart.data.datasets[0].data = weeklyAppointmentData.map(w => w.attendancePercentage.toFixed(1));
  temujanjiChart.update();

  anakBermasalahChart.data.datasets[0].data = bmiProblematicCounts;
  anakBermasalahChart.update();

  imunisasiChart.data.datasets[0].data = vaccinatedCounts;
  imunisasiChart.data.datasets[1].data = unvaccinatedCounts;
  imunisasiChart.update();
}

function updateStats() {
  document.getElementById("today-appointments").textContent = todayAppointments;
  document.getElementById("last-month-registrations").textContent = lastMonthRegistrations;
  document.getElementById("total-users").textContent = totalRegisteredUsers;
  document.getElementById("total-kids").textContent = totalKids;
}

async function queryWeeklyAppointments(weeks, temujanjiChart) {
  weeks.forEach((week, index) => {
    console.log(`Querying Week ${index + 1}: ${week.startStr} to ${week.endStr} (${week.label})`);
    const q = query(
      collection(db, "appointment"),
      where("clinicId", "==", "KK_AyerKeroh"),
      where("date", ">=", week.startStr),
      where("date", "<=", week.endStr)
    );

    onSnapshot(q, (snapshot) => {
      let total = snapshot.size;
      let attendances = 0;
      const appointmentData = [];

      snapshot.forEach(doc => {
        const data = doc.data();
        appointmentData.push(data);
        if (data.kehadiran === "hadir") {
          attendances++;
        }
      });

      weeklyAppointmentData[index] = {
        totalAppointments: total,
        attendances: attendances,
        attendancePercentage: total > 0 ? (attendances / total) * 100 : 0
      };

      updateCharts(anakChart, temujanjiChart, anakBermasalahChart, imunisasiChart);
    }, (error) => {
      console.error(`Error in Week ${index + 1} appointments snapshot:`, error.message);
    });
  });
}

async function analyzeBMIProblems(twoMonthsPeriod, anakBermasalahChart) {
  try {
    console.log("Analyzing BMI problems for periods:", twoMonthsPeriod);
    
    onSnapshot(collection(db, "checkup_month"), (snapshot) => {
      bmiProblematicCounts = [0, 0];
      const uniqueChildrenByMonth = [new Set(), new Set()];
      
      snapshot.forEach(doc => {
        const data = doc.data();
        
        if (!data.mykid || !data.status_bmi || !data.timestamp) {
          return;
        }
        
        if (data.status_bmi.toLowerCase() !== "not normal") {
          return;
        }
        
        let checkupDate;
        if (data.timestamp.toDate) {
          checkupDate = data.timestamp.toDate();
        } else if (data.timestamp instanceof Date) {
          checkupDate = data.timestamp;
        } else {
          checkupDate = new Date(data.timestamp);
        }
        
        if (isNaN(checkupDate.getTime())) {
          console.warn("Invalid timestamp for document:", doc.id, data.timestamp);
          return;
        }
        
        const checkupMonth = checkupDate.getMonth() + 1;
        const checkupYear = checkupDate.getFullYear();
        
        twoMonthsPeriod.forEach((period, index) => {
          if (checkupMonth === period.month && checkupYear === period.year) {
            uniqueChildrenByMonth[index].add(data.mykid);
          }
        });
      });
      
      bmiProblematicCounts[0] = uniqueChildrenByMonth[0].size;
      bmiProblematicCounts[1] = uniqueChildrenByMonth[1].size;
      
      updateCharts(anakChart, temujanjiChart, anakBermasalahChart, imunisasiChart);
    }, (error) => {
      console.error("Error in BMI analysis:", error.message);
    });
  } catch (error) {
    console.error("Error in analyzeBMIProblems:", error.message);
  }
}

async function updateImmunizationGraph(imunisasiChart) {
  try {
    const birthChildSnap = await getDocs(collection(db, "birth_child"));
    const birthDates = {};
    birthChildSnap.forEach(doc => {
      const data = doc.data();
      if (data.mykid && data.tarikhLahir) {
        birthDates[data.mykid] = data.tarikhLahir;
      }
    });

    const eligibleCounts = {}, vaccinatedSets = {};
    Object.keys(vaccineSchedule).forEach(v => {
      eligibleCounts[v] = 0;
      vaccinatedSets[v] = new Set();
    });

    for (const [mykid, dob] of Object.entries(birthDates)) {
      const age = calculateAgeInMonths(dob, new Date());
      for (const [vaccine, ageReq] of Object.entries(vaccineSchedule)) {
        if (age >= ageReq) {
          eligibleCounts[vaccine]++;
        }
      }
    }

    onSnapshot(collection(db, "imunisasi"), (snap) => {
      snap.forEach(doc => {
        const d = doc.data();
        if (vaccinatedSets[d.type] && d.mykid) {
          vaccinatedSets[d.type].add(d.mykid);
        }
      });

      Object.keys(vaccineSchedule).forEach((v, index) => {
        vaccinatedCounts[index] = vaccinatedSets[v].size;
        unvaccinatedCounts[index] = eligibleCounts[v] - vaccinatedSets[v].size;
      });

      updateCharts(anakChart, temujanjiChart, anakBermasalahChart, imunisasiChart);
    }, (error) => {
      console.error("Error in imunisasi snapshot:", error.message);
    });
  } catch (error) {
    console.error("Error updating immunization graph:", error.message);
  }
}

function queryMonthlyBirths(anakChart) {
  onSnapshot(query(collection(db, "birth_child")), (snapshot) => {
    monthlyBirthCounts = {};
    snapshot.forEach(doc => {
      const data = doc.data();
      const tarikhLahir = data.tarikhLahir;
      if (tarikhLahir) {
        let date = tarikhLahir.toDate ? tarikhLahir.toDate() : new Date(tarikhLahir);
        if (date && !isNaN(date)) {
          const year = date.getFullYear();
          const month = date.getMonth() + 1;
          const monthKey = `${year}-${month.toString().padStart(2, "0")}`;
          monthlyBirthCounts[monthKey] = (monthlyBirthCounts[monthKey] || 0) + 1;
        }
      }
    });
    updateCharts(anakChart, temujanjiChart, anakBermasalahChart, imunisasiChart);
  }, (error) => {
    console.error("Error in monthly births:", error.message);
  });
}

function queryLastMonthRegistrations() {
  const { start, end } = getLastMonthRange();
  onSnapshot(
    query(
      collection(db, "birth_child"),
      where("tarikhLahir", ">=", start),
      where("tarikhLahir", "<=", end)
    ),
    (snapshot) => {
      lastMonthRegistrations = snapshot.size;
      console.log("Last month registrations:", lastMonthRegistrations);
      updateStats();
    },
    (error) => {
      console.error("Error fetching last month registrations:", error.message);
    }
  );
}

function queryTotalRegisteredUsers() {
  onSnapshot(
    query(collection(db, "user_parent"), where("status", "==", "registered")),
    (snapshot) => {
      totalRegisteredUsers = snapshot.size;
      console.log("Total registered PEKAA users:", totalRegisteredUsers);
      updateStats();
    },
    (error) => {
      console.error("Error fetching registered users:", error.message);
    }
  );
}

function queryTodayAppointments() {
  const todayStr = formatDate(new Date());
  onSnapshot(
    query(collection(db, "appointment"), where("date", "==", todayStr)),
    (snapshot) => {
      todayAppointments = snapshot.size;
      updateStats();
    },
    (error) => {
      console.error("Error in today appointments snapshot:", error.message);
    }
  );
}

function queryTotalKids() {
  onSnapshot(collection(db, "birth_child"), (snapshot) => {
    totalKids = snapshot.size;
    console.log("Total kids in birth_child:", totalKids);
    updateStats();
  }, (error) => {
    console.error("Error fetching total kids:", error.message);
  });
}

let anakChart, temujanjiChart, anakBermasalahChart, imunisasiChart;

function initialize() {
  console.log("Initializing dashboard... Date:", new Date().toLocaleString('ms-MY'));
  const twoMonthsPeriod = getTwoMonthPeriod();
  const { weeks, monthName, currentYear } = getWeeklyRanges();
  weeklyAppointmentData = initializeWeeklyData(weeks);
  anakChart = createAnakChart();
  temujanjiChart = createTemujanjiChart(weeks, monthName, currentYear);
  anakBermasalahChart = createAnakBermasalahChart(twoMonthsPeriod);
  imunisasiChart = createImunisasiChart();
  queryWeeklyAppointments(weeks, temujanjiChart);
  analyzeBMIProblems(twoMonthsPeriod, anakBermasalahChart);
  updateImmunizationGraph(imunisasiChart);
  queryMonthlyBirths(anakChart);
  queryTodayAppointments();
  queryLastMonthRegistrations();
  queryTotalRegisteredUsers();
  queryTotalKids();
}

document.addEventListener("DOMContentLoaded", () => {
  initialize();
});
</script>
</body>
</html>