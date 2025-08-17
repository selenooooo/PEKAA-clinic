<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Senarai Ibu - PEKAA</title>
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

    /* MAIN CONTENT STYLES */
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

    /* Back Button */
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

    .status-registered {
      background-color: #4caf50;
      color: white;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: bold;
    }

    .status-not-registered {
      background-color: #f44336;
      color: white;
      padding: 4px 8px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: bold;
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

    /* Table Styles */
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

    /* Pagination Styles */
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

    /* Responsive */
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
    <!-- Back Button -->
    <button class="back-button" onclick="goBack()">KEMBALI</button>

    <main class="main-content">
        <div class="header-container">
          <h1>senarai ibu</h1>
        </div>

        <div class="form-section">
          <div class="search-container">
            <input type="text" id="searchInput" placeholder="Cari nama ibu, IC, atau no. telefon..." />
            <button type="button" onclick="filterTable()">CARI</button>
            <button type="button" onclick="clearSearch()">RESET</button>
          </div>
          
          <div class="filter-container">
            <div class="filter-group">
              <label for="statusFilter">Status:</label>
              <select id="statusFilter" onchange="filterTable()">
                <option value="all">Semua</option>
                <option value="registered">Sudah Mendaftar</option>
                <option value="not-registered">Belum Mendaftar</option>
              </select>
            </div>
            
            <div class="filter-group">
              <label for="limitSelect">list:</label>
              <select id="limitSelect" onchange="changeLimit()">
                <option value="20">20</option>
                <option value="30">30</option>
                <option value="50">50</option>
                <option value="100">100</option>
              </select>
            </div>
          </div>
        </div>

        <div class="stats-container">
          <div class="stats-item">
            <div class="stats-number" id="totalMothers">0</div>
            <div class="stats-label">Jumlah Ibu</div>
          </div>
          <div class="stats-item">
            <div class="stats-number" id="totalChildren">0</div>
            <div class="stats-label">Jumlah Anak</div>
          </div>
          <div class="stats-item">
            <div class="stats-number" id="visibleMothers">0</div>
            <div class="stats-label">Dipaparkan</div>
          </div>
        </div>

        <div class="form-section">
          <div class="table-container">
            <div id="loadingMessage" class="loading">Memuatkan data...</div>
            <div id="noDataMessage" class="no-data" style="display: none;">Tiada data dijumpai.</div>
            
            <table id="mothersTable" style="display: none;">
              <thead>
                <tr>
                  <th>No.</th>
                  <th>Nama Ibu</th>
                  <th>IC Ibu</th>
                  <th>Bilangan Anak</th>
                  <th>No. Telefon</th>
                  <th>Status App</th>
                  <!-- <th>Tindakan</th> -->
                </tr>
              </thead>
              <tbody id="mothersTableBody">
              </tbody>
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
import { collection, getDocs } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

let allMothersData = [];
let filteredData = [];
let currentPage = 1;
let itemsPerPage = 20;

// Load all mothers data when page loads
window.addEventListener('DOMContentLoaded', function() {
  loadAllMothers();
});

async function loadAllMothers() {
  const loadingDiv = document.getElementById('loadingMessage');
  const noDataDiv = document.getElementById('noDataMessage');
  const table = document.getElementById('mothersTable');
  
  try {
    loadingDiv.style.display = 'block';
    noDataDiv.style.display = 'none';
    table.style.display = 'none';

    // Get all documents from birth_child collection
    const querySnapshot = await getDocs(collection(db, "birth_child"));
    
    if (querySnapshot.empty) {
      loadingDiv.style.display = 'none';
      noDataDiv.style.display = 'block';
      return;
    }

    // Get all registered users from user_parent collection
    const userParentSnapshot = await getDocs(collection(db, "user_parent"));
    const registeredUsers = new Set();
    
    userParentSnapshot.forEach((doc) => {
      const userData = doc.data();
      if (userData.status === "registered") {
        registeredUsers.add(userData.ic);
      }
    });

    // Group children by mother's IC to avoid duplicates
    const mothersMap = new Map();
    let totalChildren = 0;

    querySnapshot.forEach((doc) => {
      const data = doc.data();
      const icIbu = data.icIbu;
      totalChildren++;
      
      if (icIbu && icIbu.trim() !== '') {
        if (mothersMap.has(icIbu)) {
          // Mother already exists, increment child count
          mothersMap.get(icIbu).childrenCount++;
          // Add child data to the children array
          mothersMap.get(icIbu).children.push({
            namaAnak: data.namaAnak || '-',
            mykid: data.mykid || '-',
            jantina: data.jantina || '-'
          });
        } else {
          // New mother, create entry
          mothersMap.set(icIbu, {
            namaIbu: data.namaIbu || 'Tidak Diketahui',
            icIbu: icIbu,
            noTelefon: data.noTelefon || 'Tidak Diketahui',
            isRegistered: registeredUsers.has(icIbu),
            childrenCount: 1,
            children: [{
              namaAnak: data.namaAnak || '-',
              mykid: data.mykid || '-',
              jantina: data.jantina || '-'
            }]
          });
        }
      }
    });

    // Convert map to array and sort by name
    allMothersData = Array.from(mothersMap.values()).sort((a, b) => 
      a.namaIbu.localeCompare(b.namaIbu)
    );
    filteredData = [...allMothersData];

    // Update statistics
    document.getElementById('totalMothers').textContent = allMothersData.length;
    document.getElementById('totalChildren').textContent = totalChildren;

    // Display the data with pagination
    displayMothersData();
    
    loadingDiv.style.display = 'none';
    table.style.display = 'table';
    document.getElementById('paginationContainer').style.display = 'flex';

  } catch (error) {
    console.error("Error loading mothers data:", error);
    loadingDiv.innerHTML = "<p style='color:red;'>Ralat semasa mendapatkan data.</p>";
  }
}

function displayMothersData() {
  const tbody = document.getElementById('mothersTableBody');
  tbody.innerHTML = '';

  if (filteredData.length === 0) {
    tbody.innerHTML = '<tr><td colspan="7">Tiada data dijumpai untuk carian ini.</td></tr>';
    document.getElementById('paginationContainer').style.display = 'none';
    document.getElementById('visibleMothers').textContent = '0';
    return;
  }

  // Calculate pagination
  const totalPages = Math.ceil(filteredData.length / itemsPerPage);
  const startIndex = (currentPage - 1) * itemsPerPage;
  const endIndex = Math.min(startIndex + itemsPerPage, filteredData.length);
  const currentPageData = filteredData.slice(startIndex, endIndex);

  // Display current page data
  currentPageData.forEach((mother, index) => {
    const statusBadge = mother.isRegistered 
      ? '<span class="status-registered">BERDAFTAR</span>'
      : '<span class="status-not-registered">BELUM DAFTAR</span>';
    
    const row = document.createElement('tr');
    row.innerHTML = `
      <td>${startIndex + index + 1}</td>
      <td style="text-align: left; font-weight: 500;">${mother.namaIbu.toUpperCase()}</td>
      <td>${mother.icIbu}</td>
      <td><span style="background: #e3f2fd; padding: 4px 8px; border-radius: 12px; font-weight: bold; color: #1976d2;">${mother.childrenCount}</span></td>
      <td>${mother.noTelefon}</td>
      <td>${statusBadge}</td>

    `;
    tbody.appendChild(row);
  });

  // Update pagination controls
  updatePaginationControls(totalPages, startIndex + 1, endIndex);
  
  // Update visible count
  document.getElementById('visibleMothers').textContent = filteredData.length;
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

// Pagination functions
window.goToPage = function(page) {
  currentPage = page;
  displayMothersData();
};

window.goToPreviousPage = function() {
  if (currentPage > 1) {
    currentPage--;
    displayMothersData();
  }
};

window.goToNextPage = function() {
  const totalPages = Math.ceil(filteredData.length / itemsPerPage);
  if (currentPage < totalPages) {
    currentPage++;
    displayMothersData();
  }
};

window.changeLimit = function() {
  itemsPerPage = parseInt(document.getElementById('limitSelect').value);
  currentPage = 1; // Reset to first page
  displayMothersData();
};

// Search and filter function
window.filterTable = function() {
  const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
  const statusFilter = document.getElementById('statusFilter').value;
  
  // Start with all data
  let filtered = [...allMothersData];
  
  // Apply search filter
  if (searchTerm !== '') {
    filtered = filtered.filter(mother => 
      mother.namaIbu.toLowerCase().includes(searchTerm) ||
      mother.icIbu.includes(searchTerm) ||
      mother.noTelefon.includes(searchTerm)
    );
  }
  
  // Apply status filter
  if (statusFilter !== 'all') {
    filtered = filtered.filter(mother => {
      if (statusFilter === 'registered') {
        return mother.isRegistered;
      } else if (statusFilter === 'not-registered') {
        return !mother.isRegistered;
      }
      return true;
    });
  }
  
  filteredData = filtered;
  currentPage = 1; // Reset to first page
  displayMothersData();
};

// Clear search function
window.clearSearch = function() {
  document.getElementById('searchInput').value = '';
  document.getElementById('statusFilter').value = 'all';
  filteredData = [...allMothersData];
  currentPage = 1;
  displayMothersData();
};

// Allow Enter key to trigger search
document.getElementById('searchInput').addEventListener('keypress', function(e) {
  if (e.key === 'Enter') {
    filterTable();
  }
});

// View mother details function
window.viewMotherDetails = function(icIbu) {
  // Open the search page with pre-filled IC
  const url = `search_child.php?ic_ibu=${icIbu}`;
  window.open(url, 'motherDetailsPopup', 'width=1200,height=800,scrollbars=yes,resizable=yes');
};

// Back button function
window.goBack = function() {
  window.location.href = 'main.php';
};
</script>

</body>
</html>