<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Semakan Maklumat Anak</title>
  <link rel="icon" href="img/simbol.png" type="image/png">
  <!-- <script type="module" src="fetchData.js"></script> -->

  <style>
    /* General and Container Styles */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f4f6f8;
  min-height: 100vh;
}

.container {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.main-content {
  margin-left: 100px;
  margin-top: 50px;
  padding: 40px;
  transition: margin-left 0.3s ease;
  flex-grow: 1;
}

.main-content.collapsed {
  margin-left: 80px;
}

/* Header Styles */
.header-container {
  margin-bottom: 20px;
  position: relative;
  padding: 10px 0;
  text-align: center;
}

.header-container::after {
  content: "";
  display: block;
  height: 3px;
  width: 100px;
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  bottom: 0;
}

.header-container h1 {
  font-family: 'Montserrat', sans-serif;
  font-weight: 700;
  color: #2c3e50;
  font-size: 32px;
  letter-spacing: 0.5px;
  text-transform: uppercase;
}

/* Form Section Styles */
.form-section {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  margin-bottom: 40px;
  display: none;
}

#search-section,
#search-ic-ibu-section,
#child-list-section {
  display: block;
}

.form-section h2 {
  font-size: 20px;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 20px;
  text-align: center;
  padding-bottom: 10px;
  border-bottom: 3px solid #3498db;
  position: relative;
}

.form-section h2::after {
  content: '';
  position: absolute;
  bottom: -3px;
  left: 50%;
  transform: translateX(-50%);
  width: 50px;
  height: 3px;
}

.form-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 20px;
}

.center-input-wrapper {
  display: flex;
  justify-content: center;
}

.center-input-wrapper input {
  width: 100%;
  max-width: 400px;
  padding: 12px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  text-align: center;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.center-input-wrapper input:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

.center-input-wrapper input::placeholder {
  color: #7f8c8d;
  font-style: italic;
}

.button-nav {
  text-align: center;
}

button {
  background: linear-gradient(135deg, #27ae60, #2ecc71);
  color: white;
  padding: 12px 30px;
  border: none;
  border-radius: 25px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 3px 10px rgba(39, 174, 96, 0.3);
  transition: all 0.3s ease;
}

button:hover {
  background: linear-gradient(135deg, #2ecc71, #27ae60);
  box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
  transform: translateY(-2px);
}

button:active {
  transform: translateY(0);
  box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
}

/* Result Table Styles */
#ibu-child-result {
  margin-top: 20px;
}

#ibu-child-result h3 {
  font-size: 18px;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 15px;
  text-align: center;
}

#ibu-child-result h3 span {
  color: #3498db;
}

#ibu-child-result table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

#ibu-child-result th,
#ibu-child-result td {
  padding: 15px;
  text-align: center;
  font-size: 14px;
  color: #2c3e50;
  border-bottom: 1px solid #ecf0f1;
  transition: background-color 0.3s ease;
}

#ibu-child-result th {
  background: linear-gradient(135deg, #34495e, #2c3e50);
  color: white;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

#ibu-child-result tr:hover td {
  background: #f8f9fa;
}

#ibu-child-result tr:last-child td {
  border-bottom: none;
}

#ibu-child-result button {
  background: linear-gradient(135deg, #3498db, #2980b9);
  padding: 8px 20px;
  font-size: 13px;
}

#ibu-child-result button:hover {
  background: linear-gradient(135deg, #2980b9, #3498db);
  box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

#ibu-child-result p {
  text-align: center;
  font-size: 14px;
  color: #7f8c8d;
  margin: 15px 0;
}

#ibu-child-result p[style*="color:red"] {
  color: #e74c3c !important;
}

/* Responsive Design */
@media (max-width: 768px) {
  .main-content {
    margin-left: 80px;
    padding: 20px;
  }

  .main-content.collapsed {
    margin-left: 60px;
  }

  .header-container h1 {
    font-size: 28px;
  }

  .form-section {
    padding: 20px;
    margin-bottom: 20px;
  }

  .form-section h2 {
    font-size: 18px;
  }

  .center-input-wrapper input {
    padding: 10px 12px;
    font-size: 13px;
  }

  button {
    padding: 10px 25px;
    font-size: 13px;
  }

  #ibu-child-result th,
  #ibu-child-result td {
    padding: 12px 10px;
    font-size: 13px;
  }
}

@media (max-width: 480px) {
  .main-content {
    margin-left: 0;
    padding: 15px;
  }

  .main-content.collapsed {
    margin-left: 0;
  }

  .header-container h1 {
    font-size: 24px;
  }

  .form-section h2 {
    font-size: 16px;
  }

  .center-input-wrapper input {
    padding: 8px 10px;
    font-size: 12px;
  }

  button {
    padding: 8px 20px;
    font-size: 12px;
  }

  #ibu-child-result table {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
  }

  #ibu-child-result th,
  #ibu-child-result td {
    padding: 10px 8px;
    font-size: 12px;
  }
}
  </style>
</head>
<body>
<div class="container">
    <div id="navbar-container"></div>
    <?php include 'navbar/navbar.php'; ?>

    <main class="main-content">
        <div class="header-container">
          <h1>senarai anak</h1>
        </div>
    <!-- Child List Section -->
        <div class="form-section" id="child-list-section">
          <h2>Senarai Maklumat Anak</h2>
          <div class="form-grid">
            <div class="button-nav">
              <button type="button" onclick="window.location.href='list_anak.php'">LIHAT SENARAI ANAK</button>
            </div>
          </div>
        </div>

        <div class="header-container">
          <h1>semakan maklumat anak</h1>
        </div>

      <form id="registerForm">
        <!-- Search Section -->
        <div class="form-section" id="search-section">
          <h2>Carian Maklumat Anak</h2>
          <div class="center-input-wrapper">
            <input class="mykid-search" type="text" id="search-mykid" maxlength="12" placeholder="Masukkan MyKid 12 digit tanpa '-' atau ruang" />
          </div>

          <br>
          <div class="form-grid">
            <div class="button-nav">
              <button type="button" onclick="searchChildByMyKid()">CARI</button>
            </div>
          </div>
        </div>

        <div class="header-container">
          <h1>semakan maklumat ibu</h1>
        </div>

        <!-- Search by IC Ibu Section -->
        <div class="form-section" id="search-ic-ibu-section">
          <h2>Semakan IC Ibu</h2>
          <div class="center-input-wrapper">
            <input type="text" id="search-ic-ibu" maxlength="12" placeholder="Masukkan IC Ibu tanpa '-' atau ruang" />
          </div>

          <br />
          <div class="form-grid">
            <div class="button-nav">
              <button type="button" onclick="searchChildrenByIbuIC()">CARI</button>
            </div>
          </div>

          <div id="ibu-child-result" style="margin-top: 20px;"></div>
        </div>

      </form>
    </main>
</div>

<script type="module">
import { db } from "./js/firebase-config.js";
import { collection, query, where, getDocs } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

// Function to search child by MyKid and open profile
window.searchChildByMyKid = async function() {
  const mykid = document.getElementById("search-mykid").value.trim();
  
  if (!mykid || mykid.length !== 12 || isNaN(mykid)) {
    alert("Sila masukkan MyKid yang sah (12 digit nombor).");
    return;
  }
  try {
    const q = query(collection(db, "birth_child"), where("mykid", "==", mykid));
    const querySnapshot = await getDocs(q);

    if (querySnapshot.empty) {
      alert("Tiada maklumat anak dijumpai untuk MyKid ini.");
      return;
    }

    // Get the first matching child (assuming MyKid is unique)
    const childData = querySnapshot.docs[0].data();
    const foundMykid = childData.mykid;
    fetchChildProfile(foundMykid);

  } catch (error) {
    console.error("Ralat semasa mengakses Firestore:", error);
    alert("Ralat semasa mendapatkan data.");
  }

};

// Function to open child profile in popup
window.fetchChildProfile = function(childId) {
  window.open(
    `child_profile.php?mykid=${childId}`,
    "childProfilePopup",
    "width=1200,height=800,scrollbars=yes,resizable=yes"
  );
};

window.searchChildrenByIbuIC = async function () {
  const icIbu = document.getElementById("search-ic-ibu").value.trim();
  const resultContainer = document.getElementById("ibu-child-result");
  resultContainer.innerHTML = "";

  if (!icIbu || icIbu.length !== 12 || isNaN(icIbu)) {
    resultContainer.innerHTML = "<p style='color:red;'>Sila masukkan IC Ibu yang sah (12 digit nombor).</p>";
    return;
  }

  try {
    const q = query(collection(db, "birth_child"), where("icIbu", "==", icIbu));
    const querySnapshot = await getDocs(q);

    if (querySnapshot.empty) {
      resultContainer.innerHTML = "<p>Tiada maklumat anak dijumpai untuk IC Ibu ini.</p>";
      return;
    }

    const firstData = querySnapshot.docs[0].data();
    const namaIbu = (firstData.namaIbu || "(Nama ibu tidak tersedia)").toUpperCase();

    let html = `
      <h3>Nama Ibu: <span style="color:#2d2d5f;">${namaIbu}</span></h3>
      <table border="1" cellpadding="8" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th>Nama Anak</th>
            <th>MyKid</th>
            <th>Jantina</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
    `;

    querySnapshot.forEach((doc) => {
      const data = doc.data();
      html += `
        <tr>
          <td>${data.namaAnak || "-"}</td>
          <td>${data.mykid || "-"}</td>
          <td>${data.jantina || "-"}</td>
          <td><button type="button" onclick="fetchChildProfile('${data.mykid}')">Lihat</button></td>
        </tr>
      `;
    });

    html += "</tbody></table>";
    resultContainer.innerHTML = html;

  } catch (error) {
    console.error("Ralat semasa mengakses Firestore:", error);
    resultContainer.innerHTML = "<p style='color:red;'>Ralat semasa mendapatkan data.</p>";
  }
};
</script>
</body>
</html>