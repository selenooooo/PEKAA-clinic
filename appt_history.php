<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sejarah Temujanji - PEKAA</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="icon" href="img/simbol.png" type="image/png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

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
      margin: 35px 40px;
      padding: 40px;
      flex-grow: 1;
    }

    .back-button {
      position: fixed;
      top: 20px;
      left: 20px;
      background-color: rgb(108, 117, 125);
      color: white;
      border: none;
      border-radius: 50px;
      padding: 12px 20px;
      font-size: 14px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .back-button:hover {
      background-color: rgb(73, 80, 87);
      transform: translateY(-2px);
      box-shadow: 0 6px 16px rgba(0,0,0,0.2);
    }

    .back-button::before {
      content: "← ";
      margin-right: 5px;
    }

    .header-container {
      margin-bottom: 20px;
      position: relative;
      padding: 10px 0;
      margin-top: 20px;
      text-transform: uppercase;
    }

    .header-container::after {
      content: "";
      display: block;
      height: 2px;
      background: linear-gradient(to right, rgb(185, 185, 185), rgb(110, 110, 110), rgb(242, 242, 242));
      width: 100%;
      position: absolute;
      left: 0;
    }

    .header-container h1 {
      font-family: 'Montserrat', sans-serif;
      font-weight: bold;
      padding: 10px 10px;
      color: rgb(105, 105, 165);
      font-size: 36px;
      letter-spacing: 1px;
    }

    .form-section {
      background: rgb(255, 255, 255);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 20px;
    }

    .search-container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 15px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .filter-container {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 15px;
      margin-bottom: 15px;
      flex-wrap: wrap;
    }

    .filter-group {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .filter-group label {
      font-weight: 500;
      color: #555;
    }

    input, select {
      padding: 10px;
      max-width: 300px;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: border 0.5s;
      font-size: 14px;
      background-color: white;
      cursor: pointer;
    }

    input:focus, select:focus {
      border-color: rgb(87, 87, 87);
      outline: none;
    }

    button {
      background-color: rgb(55, 148, 70);
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button:hover {
      background-color: rgb(33, 88, 42);
    }

    .table-container {
      overflow-x: auto;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
    }

    th {
      background-color: #dfe6e9;
      color: #2d2d5f;
      padding: 15px;
      text-align: center;
      font-weight: bold;
      border-bottom: 2px solid #b2bec3;
      text-transform: uppercase;
      font-size: 13px;
    }

    td {
      padding: 12px 10px;
      text-align: center;
      border-bottom: 1px solid #eee;
      vertical-align: middle;
      font-size: 14px;
      color: #333;
    }

    tr:nth-child(even) {
      background-color: #f9fbfc;
    }

    tr:hover {
      background-color: #f1f5f9;
    }

    tr:last-child td {
      border-bottom: none;
    }

    th:nth-child(1), td:nth-child(1) { width: 15%; } /* Tarikh */
    th:nth-child(2), td:nth-child(2) { width: 12%; } /* Slot Masa */
    th:nth-child(3), td:nth-child(3) { width: 15%; } /* MyKid */
    th:nth-child(4), td:nth-child(4) { width: 18%; text-align: left; } /* Nama Anak */
    th:nth-child(5), td:nth-child(5) { width: 15%; } /* IC Ibu */
    th:nth-child(6), td:nth-child(6) { width: 15%; text-align: left; } /* Ibu */
    th:nth-child(7), td:nth-child(7) { width: 10%; } /* Sebab */

    .slot-time {
      font-weight: 500;
      color: #1976d2;
      background: #e3f2fd;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 12px;
      display: inline-block;
    }

    .no-data {
      text-align: center;
      padding: 20px;
      color: #999;
    }

    .loading {
      text-align: center;
      padding: 20px;
      color: #666;
      font-style: italic;
    }

    .pagination-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 20px;
      padding: 15px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
      flex-wrap: wrap;
      gap: 15px;
    }

    .pagination-info {
      color: #666;
      font-size: 14px;
    }

    .pagination-controls {
      display: flex;
      gap: 10px;
      align-items: center;
    }

    .pagination-btn {
      background-color: rgb(108, 117, 125);
      color: white;
      border: none;
      border-radius: 6px;
      padding: 8px 12px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .pagination-btn:hover:not(:disabled) {
      background-color: rgb(73, 80, 87);
    }

    .pagination-btn:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }

    .pagination-btn.active {
      background-color: rgb(55, 148, 70);
    }

    .page-numbers {
      display: flex;
      gap: 5px;
    }

    .filter-group select {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background-color: white;
      cursor: pointer;
      transition: border-color 0.3s;
    }

    .filter-group select:focus {
      border-color: rgb(87, 87, 87);
      outline: none;
    }

    @media (max-width: 768px) {
      .main-content {
        margin: 20px;
        padding: 20px;
      }

      .header-container h1 {
        font-size: 28px;
      }

      .search-container, .filter-container {
        flex-direction: column;
      }

      .pagination-container {
        flex-direction: column;
        text-align: center;
      }

      th, td {
        padding: 10px 6px;
        font-size: 12px;
      }

      table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
      }
    }

    .kehadiran-hadir {
  color: #ffffff;
  background-color: #28a745;
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 13px;
  display: inline-block;
  text-align: center;
}
.kehadiran-tidak-hadir {
  color: #ffffff;
  background-color: #e53e3e;
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: 600;
  font-size: 13px;
  display: inline-block;
  text-align: center;
}
  </style>
</head>
<body>
  <div class="container">
    <button class="back-button" onclick="goBack()">KEMBALI</button>

    <main class="main-content">
      <div class="header-container">
        <h1>SEJARAH TEMUJANJI</h1>
      </div>

      <div class="form-section">
        <div class="search-container">
          <div class="filter-group">
            <label for="date-range"><i class="fas fa-calendar-alt"></i> Julat Tarikh</label>
            <input type="text" id="date-range" placeholder="Pilih julat tarikh" />
          </div>
          <button type="button" onclick="resetFilter()"><i class="fas wen fa-undo"></i> RESET</button>
        </div>
        <div class="filter-container">
          <div class="filter-group">
            <label for="limitSelect">List:</label>
            <select id="limitSelect" onchange="changeLimit()">
              <option value="20">20</option>
              <option value="30" selected>30</option>
              <option value="50">50</option>
              <option value="100">100</option>
            </select>
          </div>
        </div>
      </div>

      <div class="form-section">
        <div class="table-container">
          <div id="loadingMessage" class="loading">Memuatkan data...</div>
          <div id="noDataMessage" class="no-data" style="display: none;">Tiada temujanji untuk julat tarikh yang dipilih.</div>
          
          <table id="appointmentsTable" style="display: none;">
            <thead>
              <tr>
                <th>Tarikh</th>
                <th>Slot Masa</th>
                <th>MyKid</th>
                <th>Nama Anak</th>
                <th>IC Ibu</th>
                <th>Ibu</th>
                <th>Tujuan</th>
                <th>Kehadiran</th>
              </tr>
            </thead>
            <tbody id="appointments-tbody"></tbody>
          </table>
        </div>

        <div class="pagination-container" id="paginationContainer" style="display: none;">
          <div class="pagination-info" id="paginationInfo"></div>
          <div class="pagination-controls">
            <button class="pagination-btn" id="prevBtn" onclick="goToPreviousPage()">Sebelum</button>
            <div class="page-numbers" id="pageNumbers"></div>
            <button class="pagination-btn" id="nextBtn" onclick="goToNextPage()">Seterusnya</button>
          </div>
        </div>
      </div>
    </main>
  </div>

<script type="module">
  import { db } from "./js/firebase-config.js";
  import { query, collection, getDocs, where } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

  let allAppointmentsData = [];
  let filteredData = [];
  let currentPage = 1;
  let itemsPerPage = 30;
  let startDate = null;
  let endDate = null;
  let childDataMap = new Map();

  // Time slots configuration
  const allSlots = [
    "08:00", "08:30", "09:00", "09:30", "10:00", "10:30",
    "11:00", "11:30", "12:00", "12:30", "13:00", "13:30", "14:00", "14:30",
    "15:00", "15:30", "16:00", "16:30"
  ];

  // Helper function to find the latest slot at or before the current time
  function getLatestSlot(currentTime) {
    const [hours, minutes] = currentTime.split(':').map(Number);
    const currentMinutes = hours * 60 + minutes;

    let latestSlot = null;
    for (const slot of allSlots) {
      const [slotHours, slotMinutes] = slot.split(':').map(Number);
      const slotMinutesTotal = slotHours * 60 + slotMinutes;
      if (slotMinutesTotal <= currentMinutes) {
        latestSlot = slot;
      } else {
        break;
      }
    }
    return latestSlot;
  }

  // Initialize Flatpickr
  const datePicker = flatpickr("#date-range", {
    mode: "range",
    dateFormat: "Y-m-d",
    maxDate: "today",
    onChange: function(selectedDates) {
      if (selectedDates.length === 2) {
        startDate = new Date(selectedDates[0]);
        endDate = new Date(selectedDates[1]);
        const startDateStr = formatDateForFirestore(startDate);
        const queryEndDate = new Date(endDate);
        queryEndDate.setDate(queryEndDate.getDate() + 1);
        const queryEndDateStr = formatDateForFirestore(queryEndDate);
        startDate = startDateStr;
        endDate = queryEndDateStr;
        currentPage = 1;
        filterAppointments();
      } else if (selectedDates.length === 1) {
        const singleDate = new Date(selectedDates[0]);
        const singleDateStr = formatDateForFirestore(singleDate);
        const nextDay = new Date(singleDate);
        nextDay.setDate(nextDay.getDate() + 1);
        const nextDayStr = formatDateForFirestore(nextDay);
        startDate = singleDateStr;
        endDate = nextDayStr;
        currentPage = 1;
        filterAppointments();
      }
    }
  });

  // Format date for Firestore
  function formatDateForFirestore(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
  }

  // Format date for display
  function formatDate(dateStr) {
    if (!dateStr) return "N/A";
    const date = new Date(dateStr);
    return isNaN(date) ? "N/A" : date.toLocaleDateString('ms-MY');
  }

  // Load child data into a map for quick lookup
  async function loadChildData() {
    try {
      const childSnapshot = await getDocs(collection(db, "birth_child"));
      childDataMap.clear();
      childSnapshot.forEach(doc => {
        const data = doc.data();
        if (data.mykid) {
          childDataMap.set(data.mykid, {
            namaAnak: data.namaAnak?.toUpperCase() || "N/A",
            icIbu: data.icIbu || "N/A",
            namaIbu: data.namaIbu?.toUpperCase() || "N/A"
          });
        }
      });
    } catch (error) {
      console.error("Error loading birth_child data:", error.message);
    }
  }

  // Load all appointments and use child data map
  async function loadAllAppointments() {
    const loadingDiv = document.getElementById('loadingMessage');
    const noDataDiv = document.getElementById('noDataMessage');
    const table = document.getElementById('appointmentsTable');
    
    try {
      loadingDiv.style.display = 'block';
      noDataDiv.style.display = 'none';
      table.style.display = 'none';

      // Load child data first
      await loadChildData();

      // Load appointments
      const clinicId = localStorage.getItem("id");
      const querySnapshot = await getDocs(query(
        collection(db, "appointment"),
        where("clinicId", "==", clinicId)
      ));
      allAppointmentsData = [];
      
      for (const doc of querySnapshot.docs) {
        const data = doc.data();
        // Use child data from map
        const anakInfo = childDataMap.get(data.mykid) || {
          namaAnak: "N/A",
          icIbu: "N/A",
          namaIbu: "N/A"
        };

        allAppointmentsData.push({
          date: data.date || "N/A",
          slot: data.slot || "N/A",
          mykid: data.mykid || "N/A",
          namaAnak: anakInfo.namaAnak,
          icIbu: anakInfo.icIbu,
          namaIbu: anakInfo.namaIbu,
          sebab: data.sebab || "N/A",
          kehadiran: data.kehadiran || "N/A"
        });
      }

      allAppointmentsData.sort((a, b) => new Date(b.date) - new Date(a.date));
      filteredData = [...allAppointmentsData];
      filterAppointments();
      
      loadingDiv.style.display = 'none';
      table.style.display = 'table';
      document.getElementById('paginationContainer').style.display = 'flex';
    } catch (error) {
      console.error("Error loading appointments:", error);
      loadingDiv.innerHTML = "<p style='color:red;'>Ralat semasa mendapatkan data.</p>";
    }
  }

  // Filter appointments based on date range and current time
  function filterAppointments() {
    // Get real-time current date and time
    const now = new Date();
    const today = now.toISOString().split('T')[0]; // e.g., "2025-06-23"
    const currentTime = now.toTimeString().split(' ')[0].slice(0, 5); // e.g., "14:46"
    const latestSlot = getLatestSlot(currentTime);

    filteredData = allAppointmentsData.filter(appointment => {
      // Apply date range filter if set
      if (startDate && endDate) {
        if (!(appointment.date >= startDate && appointment.date < endDate)) {
          return false;
        }
      }

      // Filter by current date and time
      if (appointment.date === today) {
        return latestSlot && appointment.slot <= latestSlot;
      }
      return appointment.date < today;
    });

    currentPage = 1;
    displayAppointmentsData();
  }

  // Display appointments data
  function displayAppointmentsData() {
    const tbody = document.getElementById('appointments-tbody');
    tbody.innerHTML = '';

    if (filteredData.length === 0) {
      tbody.innerHTML = '<tr><td colspan="8">Tiada temujanji untuk julat tarikh yang dipilih.</td></tr>';
      document.getElementById('paginationContainer').style.display = 'none';
      return;
    }

    const totalPages = Math.ceil(filteredData.length / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = Math.min(startIndex + itemsPerPage, filteredData.length);
    const currentPageData = filteredData.slice(startIndex, endIndex);

    currentPageData.forEach((appointment, index) => {
      const kehadiranClass = appointment.kehadiran === 'Hadir' ? 'kehadiran-hadir' :
                             appointment.kehadiran === 'Tidak Hadir' ? 'kehadiran-tidak-hadir' : '';
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${formatDate(appointment.date)}</td>
        <td><span class="slot-time">${appointment.slot}</span></td>
        <td>${appointment.mykid}</td>
        <td>${appointment.namaAnak}</td>
        <td>${appointment.icIbu}</td>
        <td>${appointment.namaIbu}</td>
        <td>${appointment.sebab}</td>
        <td><span class="${kehadiranClass}">${appointment.kehadiran}</span></td>
      `;
      tbody.appendChild(row);
    });

    updatePaginationControls(totalPages, startIndex + 1, endIndex);
    document.getElementById('paginationContainer').style.display = 'flex';
  }

  // Update pagination controls
  function updatePaginationControls(totalPages, startIndex, endIndex) {
    const paginationInfo = document.getElementById('paginationInfo');
    const pageNumbers = document.getElementById('pageNumbers');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    paginationInfo.textContent = `Menunjukkan ${startIndex} hingga ${endIndex} dari ${filteredData.length} rekod`;
    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage === totalPages;

    pageNumbers.innerHTML = '';
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);

    if (endPage - startPage + 1 < maxVisiblePages) {
      startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }

    for (let i = startPage; i <= endPage; i++) {
      const pageBtn = document.createElement('button');
      pageBtn.className = `pagination-btn ${i === currentPage ? 'active' : ''}`;
      pageBtn.textContent = i;
      pageBtn.onclick = () => goToPage(i);
      pageNumbers.appendChild(pageBtn);
    }
  }

  // Pagination functions
  window.goToPage = function(page) {
    currentPage = page;
    displayAppointmentsData();
  };

  window.goToPreviousPage = function() {
    if (currentPage > 1) {
      currentPage--;
      displayAppointmentsData();
    }
  };

  window.goToNextPage = function() {
    const totalPages = Math.ceil(filteredData.length / itemsPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      displayAppointmentsData();
    }
  };

  window.changeLimit = function() {
    itemsPerPage = parseInt(document.getElementById('limitSelect').value);
    currentPage = 1;
    displayAppointmentsData();
  };

  window.resetFilter = function() {
    datePicker.clear();
    startDate = null;
    endDate = null;
    filterAppointments();
  };

  window.goBack = function() {
    window.location.href = 'main.php';
  };

  // Initialize
  document.addEventListener("DOMContentLoaded", () => {
    loadAllAppointments();
  });
</script>
</body>
</html>