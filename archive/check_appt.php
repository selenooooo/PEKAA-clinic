<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Semak Temu Janji</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="icon" href="img/simbol.png" type="image/png">

  <style>
    body {
      background: rgb(236, 232, 255);
      margin: 0;
      display: unset;
      justify-content: unset;
      align-items: unset;
    }

    .main-content {
      padding: 40px;
    }

    .header-container {
      margin-bottom: 20px;
      position: relative;
      padding: 10px 0;
    }

    .header-container::after {
      content: "";
      display: block;
      height: 2px;
      background: linear-gradient(to right, #c1c1ff, #5c5cff, #c1c1ff);
      width: 100%;
      position: absolute;
      left: 0;
    }

    .header-container h1 {
      display: inline-block;
      padding: 10px 30px;
      background-color: #f3f3ff;
      border-radius: 20px;
      box-shadow: 0 4px 17px rgba(0, 0, 50, 0.1);
      color: #2d2d5f;
      font-size: 36px;
      font-weight: bold;
      letter-spacing: 1px;
    }

    .filter-section {
      margin-bottom: 30px;
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      align-items: center;
    }

    .filter-section input {
      padding: 10px;
      border: 1px solid #999;
      border-radius: 5px;
      font-size: 16px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
    }

    table th, table td {
      padding: 12px 15px;
      border-bottom: 1px solid #ccc;
      text-align: left;
    }

    table th {
      background-color: #374294;
      color: white;
    }

    table tr:hover {
      background-color: #f5f5ff;
    }
  </style>
</head>
<body>
  <div class="container">
    <?php include 'topbar.php'; ?>
    <div id="navbar-container"></div>
    <?php include 'navbar/navbar.php'; ?>

    <main class="main-content">
      <div class="header-container">
        <h1>Semak Temu Janji</h1>
      </div>

      <div class="filter-section">
        <input type="date" id="filter-date" placeholder="Pilih Tarikh">
        <input type="text" id="filter-ic" placeholder="Cari IC Ibu">
        <button onclick="filterAppointments()">Cari</button>
        <button onclick="resetFilters()">Reset</button>
      </div>

      <table id="apptTable">
        <thead>
          <tr>
            <th>Tarikh & Masa</th>
            <th>Nama Ibu</th>
            <th>IC Ibu</th>
            <th>MyKid Anak</th>
            <th>Nama Anak</th>
            <th>Tujuan Lawatan</th>
          </tr>
        </thead>
        <tbody id="apptBody">
          <!-- Appointment rows will be inserted here dynamically -->
        </tbody>
      </table>
    </main>
  </div>

  <script type="module">
    import { db } from "./js/firebase-config.js";
    import { collection, getDocs } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

    const apptBody = document.getElementById("apptBody");
    let appointments = [];

    async function loadAppointments() {
      const querySnapshot = await getDocs(collection(db, "appointments"));
      appointments = querySnapshot.docs.map(doc => doc.data());
      displayAppointments(appointments);
    }

    function displayAppointments(data) {
      apptBody.innerHTML = "";
      data.forEach(item => {
        apptBody.innerHTML += `
          <tr>
            <td>${item.tarikhMasa}</td>
            <td>${item.namaIbu}</td>
            <td>${item.icIbu}</td>
            <td>${item.mykid}</td>
            <td>${item.namaAnak}</td>
            <td>${item.tujuan}</td>
          </tr>
        `;
      });
    }

    function filterAppointments() {
      const date = document.getElementById("filter-date").value;
      const ic = document.getElementById("filter-ic").value.trim();

      const filtered = appointments.filter(appt => {
        const matchDate = date ? appt.tarikhMasa.startsWith(date) : true;
        const matchIC = ic ? appt.icIbu.includes(ic) : true;
        return matchDate && matchIC;
      });

      displayAppointments(filtered);
    }

    function resetFilters() {
      document.getElementById("filter-date").value = "";
      document.getElementById("filter-ic").value = "";
      displayAppointments(appointments);
    }

    loadAppointments();
  </script>
</body>
</html>
