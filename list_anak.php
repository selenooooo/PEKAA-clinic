<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Senarai Anak - PEKAA</title>
  <link rel="icon" href="img/simbol.png" type="image/png">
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

    h1, h2, h3 {
      color: #2d2d5f;
      margin-bottom: 20px;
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

    select {
      padding: 8px 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      background-color: white;
      cursor: pointer;
      transition: border-color 0.3s;
    }

    select:focus {
      border-color: rgb(87, 87, 87);
      outline: none;
    }

    input {
      padding: 10px;
      max-width: 300px;
      border: 1px solid #ccc;
      border-radius: 8px;
      transition: border 0.5s;
      text-align: center;
      font-size: 15px;
    }

    input:focus {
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

    .view-btn {
      background-color: rgb(52, 152, 219);
      padding: 8px 15px;
      font-size: 12px;
    }

    .view-btn:hover {
      background-color: rgb(41, 128, 185);
    }

    .loading {
      text-align: center;
      padding: 20px;
      color: #666;
      font-style: italic;
    }

    .no-data {
      text-align: center;
      padding: 20px;
      color: #999;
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
      background-color: #ececec;
      color: #333;
      padding: 15px;
      text-align: center;
      font-weight: bold;
      border-bottom: 2px solid #ddd;
    }

    td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #eee;
      vertical-align: middle;
    }

    tr:hover {
      background-color: #f8f9fa;
    }

    tr:last-child td {
      border-bottom: none;
    }

    .stats-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding: 15px;
      background: rgba(255, 255, 255, 0.8);
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stats-item {
      text-align: center;
    }

    .stats-number {
      font-size: 24px;
      font-weight: bold;
      color: rgb(105, 105, 165);
    }

    .stats-label {
      font-size: 14px;
      color: #666;
      margin-top: 5px;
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

    @media (max-width: 768px) {
      .main-content {
        margin: 20px;
        padding: 20px;
      }

      .header-container h1 {
        font-size: 28px;
      }

      .search-container {
        flex-direction: column;
      }

      .filter-container {
        flex-direction: column;
      }

      .stats-container {
        flex-direction: column;
        gap: 15px;
      }

      .pagination-container {
        flex-direction: column;
        text-align: center;
      }

      table {
        font-size: 14px;
      }

      th, td {
        padding: 10px 8px;
      }
    }
  </style>
</head>
<body>
<div class="container">
  <button class="back-button" onclick="goBack()">KEMBALI</button>

  <main class="main-content">
    <div class="header-container">
      <h1>Senarai Anak</h1>
    </div>

    <div class="form-section">
      <div class="search-container">
        <input type="text" id="searchInput" placeholder="Cari MyKid, nama anak, atau nama ibu..." />
        <button type="button" onclick="filterTable()">CARI</button>
        <button type="button" onclick="clearSearch()">RESET</button>
      </div>
      
      <div class="filter-container">
        <div class="filter-group">
          <label for="jantinaFilter">Jantina:</label>
          <select id="jantinaFilter" onchange="filterTable()">
            <option value="all">Semua</option>
            <option value="Lelaki">Lelaki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>
        
        <div class="filter-group">
          <label for="limitSelect">List:</label>
          <select id="limitSelect" onchange="changeLimit()">
            <option value="10">10</option>
            <option value="20" selected>20</option>
            <option value="50">50</option>
            <option value="100">100</option>
          </select>
        </div>
      </div>
    </div>

    <div class="stats-container">
      <div class="stats-item">
        <div class="stats-number" id="totalChildren">0</div>
        <div class="stats-label">Jumlah Anak</div>
      </div>
      <div class="stats-item">
        <div class="stats-number" id="visibleChildren">0</div>
        <div class="stats-label">Dipaparkan</div>
      </div>
    </div>

    <div class="form-section">
      <div class="table-container">
        <div id="loadingMessage" class="loading">Memuatkan data...</div>
        <div id="noDataMessage" class="no-data" style="display: none;">Tiada data dijumpai.</div>
        
        <table id="childrenTable" style="display: none;">
          <thead>
            <tr>
              <th>No.</th>
              <th>MyKid</th>
              <th>Nama Anak</th>
              <th>Jantina</th>
              <th>Nama Ibu</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody id="childrenTableBody"></tbody>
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
import { collection, getDocs, query, where } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

let allChildrenData = [];
let filteredData = [];
let currentPage = 1;
let itemsPerPage = 20;

window.addEventListener('DOMContentLoaded', function() {
  loadAllChildren();
});

async function loadAllChildren() {
  const loadingDiv = document.getElementById('loadingMessage');
  const noDataDiv = document.getElementById('noDataMessage');
  const table = document.getElementById('childrenTable');
  
  try {
    loadingDiv.style.display = 'block';
    noDataDiv.style.display = 'none';
    table.style.display = 'none';

    // Fetch all documents from birth_child collection
    const childSnapshot = await getDocs(collection(db, "birth_child"));
    
    if (childSnapshot.empty) {
      loadingDiv.style.display = 'none';
      noDataDiv.style.display = 'block';
      return;
    }

    // Fetch all user_parent documents to map icIbu to namaIbu
    const parentSnapshot = await getDocs(collection(db, "user_parent"));
    const parentMap = new Map();
    parentSnapshot.forEach(doc => {
      const data = doc.data();
      parentMap.set(data.ic, data.nama || 'Tidak Diketahui');
    });

    // Process child data
    allChildrenData = [];
    childSnapshot.forEach(doc => {
      const data = doc.data();
      allChildrenData.push({
        mykid: data.mykid || '-',
        namaAnak: data.namaAnak || '-',
        jantina: data.jantina || '-',
        icIbu: data.icIbu || '-',
        namaIbu: data.namaIbu || 'Tidak Diketahui'
      });
    });

    // Sort by namaAnak
    allChildrenData.sort((a, b) => a.namaAnak.localeCompare(b.namaAnak));
    filteredData = [...allChildrenData];

    // Update statistics
    document.getElementById('totalChildren').textContent = allChildrenData.length;
    document.getElementById('visibleChildren').textContent = filteredData.length;

    // Display data with pagination
    displayChildrenData();
    
    loadingDiv.style.display = 'none';
    table.style.display = 'table';
    document.getElementById('paginationContainer').style.display = 'flex';

  } catch (error) {
    console.error("Error loading children data:", error);
    loadingDiv.innerHTML = "<p style='color:red;'>Ralat semasa mendapatkan data.</p>";
  }
}

function displayChildrenData() {
  const tbody = document.getElementById('childrenTableBody');
  tbody.innerHTML = '';

  if (filteredData.length === 0) {
    tbody.innerHTML = '<tr><td colspan="6">Tiada data dijumpai untuk carian ini.</td></tr>';
    document.getElementById('paginationContainer').style.display = 'none';
    document.getElementById('visibleChildren').textContent = '0';
    return;
  }

  // Calculate pagination
  const totalPages = Math.ceil(filteredData.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = Math.min(startIndex + itemsPerPage, filteredData.length);
  const currentPageData = filteredData.slice(startIndex, endIndex);

  // Display current page data
  currentPageData.forEach((child, index) => {
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${startIndex + index + 1}</td>
      <td>${child.mykid}</td>
      <td style=" font-weight: 500;">${child.namaAnak.toUpperCase()}</td>
      <td>${child.jantina}</td>
      <td>${child.namaIbu.toUpperCase()} (${child.icIbu})</td>
      <td><button class="view-btn" onclick="fetchChildProfile('${child.mykid}')">LIHAT</button></td>
    `;
    tbody.appendChild(row);
  });

  // Update pagination controls
  updatePaginationControls(totalPages, startIndex + 1, endIndex);
  
  // Update visible count
  document.getElementById('visibleChildren').textContent = filteredData.length;
  document.getElementById('paginationContainer').style.display = 'flex';
}

function updatePaginationControls(totalPages, startIndex, endIndex) {
  const paginationInfo = document.getElementById('paginationInfo');
  const pageNumbers = document.getElementById('pageNumbers');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  // Update pagination info
  paginationInfo.textContent = `Menunjukkan ${startIndex} hingga ${endIndex} daripada ${filteredData.length} rekod`;

  // Update navigation buttons
  prevBtn.disabled = currentPage === 1;
  nextBtn.disabled = currentPage === totalPages;

  // Update page numbers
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

window.goToPage = function(page) {
  currentPage = page;
  displayChildrenData();
};

window.goToPreviousPage = function() {
  if (currentPage > 1) {
    currentPage--;
    displayChildrenData();
  }
};

window.goToNextPage = function() {
  const totalPages = Math.ceil(filteredData.length / itemsPerPage);
  if (currentPage < totalPages) {
    currentPage++;
    displayChildrenData();
  }
};

window.changeLimit = function() {
  itemsPerPage = parseInt(document.getElementById('limitSelect').value);
  currentPage = 1;
  displayChildrenData();
};

window.filterTable = function() {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
  const jantinaFilter = document.getElementById('jantinaFilter').value;
  
  let filtered = [...allChildrenData];
  
  if (searchTerm !== '') {
    filtered = filtered.filter(child => 
      child.mykid.toLowerCase().includes(searchTerm) ||
      child.namaAnak.toLowerCase().includes(searchTerm) ||
      child.namaIbu.toLowerCase().includes(searchTerm)
    );
  }
  
  if (jantinaFilter !== 'all') {
    filtered = filtered.filter(child => child.jantina === jantinaFilter);
  }
  
  filteredData = filtered;
  currentPage = 1;
  displayChildrenData();
};

window.clearSearch = function() {
  document.getElementById('searchInput').value = '';
  document.getElementById('jantinaFilter').value = 'all';
  filteredData = [...allChildrenData];
  currentPage = 1;
  displayChildrenData();
};

document.getElementById('searchInput').addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    filterTable();
  }
});

window.fetchChildProfile = function(childId) {
  window.open(
    `child_profile.php?mykid=${childId}`,
    "childProfilePopup",
    "width=1200,height=800,scrollbars=yes,resizable=yes"
  );
};

window.goBack = function() {
  window.location.href = 'check_child.php';
};
</script>
</body>
</html>