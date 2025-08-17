<style>
  /* Button Styles */
  .vaksin-terkini-btn {
    background:rgb(53, 162, 78);
    color: white;
    padding: 10px 30px;
    font-size: 17px;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 3px 10px rgba(52, 152, 219, 0.3);
    transition: all 0.3s ease;
    margin-left:50px;
  }

  .vaksin-terkini-btn:hover,
  .vaksin-terkini-btn:focus {
    background: rgb(92, 218, 122);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    transform: translateY(-2px);
    outline: none;
  }

  .vaksin-terkini-btn:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
  }

  .vaksin-terkini-btn .plus-icon {
    font-size: 21px;
  }

  /* Modal Overlay */
  .modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.45);
    display: flex;
    justify-content: center;
    align-items: center;
    animation: fadeIn 0.3s ease forwards;
  }

  /* Modal Content */
  .modal-content {
    background: white;
    padding: 25px 30px;
    border-radius: 12px;
    width: 400px;
    max-width: 95%;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    position: relative;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #2c3e50;
    animation: slideIn 0.3s ease forwards;
  }

  .modal-content h3 {
    color: #2c3e50;
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 20px 0;
    padding-bottom: 10px;
    border-bottom: 3px solid #3498db;
    position: relative;
  }

  .modal-content h3::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 50px;
    height: 3px;
    background: #e74c3c;
  }

  /* Close Button */
  .close-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 24px;
    font-weight: 700;
    color: #7f8c8d;
    cursor: pointer;
    transition: color 0.3s ease;
  }

  .close-btn:hover {
    color: #e74c3c;
  }

  /* Form Group */
  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 14px;
    color: #2c3e50;
  }

  /* Inputs & Select */
  .form-group input[type="text"],
  .form-group input[type="date"],
  .form-group input[type="datetime-local"],
  .form-group select {
    width: 80%;
    padding: 10px 15px;
    border: 2px solid #bdc3c7;
    border-radius: 8px;
    font-size: 14px;
    color: #2c3e50;
    background: white;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
  }

  .form-group input[type="text"]:focus,
  .form-group input[type="date"]:focus,
  .form-group input[type="datetime-local"]:focus,
  .form-group select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    outline: none;
  }

  /* Submit Button */
  .btn-submit {
    background:rgb(56, 102, 155);
    color: white;
    border: none;
    padding: 10px;
    width: 100%;
    border-radius: 25px;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 5px 5px rgb(56, 102, 155);
  }

  .btn-submit:hover {
    background: rgb(134, 165, 201);
    box-shadow: 0 5px 15px rgb(56, 102, 155);
    transform: translateY(-2px);
  }

  .btn-submit:active {
    transform: translateY(0);
  }

  /* Table Styles */
  .imunisasi-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  }

  .imunisasi-table thead th {
    background: rgb(70, 123, 127);
    color: white;
    padding: 15px;
    text-align: center;
    font-weight: 600;
    font-size: 17px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .imunisasi-table tbody td {
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ecf0f1;
    font-size: 14px;
    color: #2c3e50;
    transition: background-color 0.3s ease;
  }

  .imunisasi-table tbody tr:hover td {
    background: #f8f9fa;
  }

  .imunisasi-table tbody tr:last-child td {
    border-bottom: none;
  }

  /* Animations */
  @keyframes fadeIn {
    from { background: rgba(0, 0, 0, 0); }
    to { background: rgba(0, 0, 0, 0.45); }
  }

  @keyframes slideIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Responsive Design */
  @media (max-width: 768px) {
    .vaksin-terkini-btn {
      padding: 8px 16px;
      font-size: 13px;
    }

    .modal-content {
      padding: 20px;
      width: 90%;
    }

    .imunisasi-table th,
    .imunisasi-table td {
      padding: 12px 10px;
      font-size: 13px;
    }
  }

  @media (max-width: 480px) {
    .vaksin-terkini-btn {
      padding: 6px 12px;
      font-size: 12px;
    }

    .modal-content h3 {
      font-size: 18px;
    }

    .imunisasi-table th,
    .imunisasi-table td {
      padding: 10px 6px;
      font-size: 12px;
    }
  }
</style>

<div id="imunisasi" class="section-content">
  <h2>Imunisasi</h2>

  <!-- Info Display Section -->
  <div id="imunisasi-info-section">
<br>
<button class="vaksin-terkini-btn" onclick="toggleVaccineForm()"><span class="plus-icon">+</span> Vaksin </button>


  <!-- Modal Overlay and Container -->
<div id="vaccine-modal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close-btn" onclick="toggleVaccineForm()">&times;</span>
    <h3>Tambah Rekod Vaksin</h3>
    <form id="vaccine-form" onsubmit="submitVaccineForm(event)">
      <div class="form-group">
      <label for="vaccine-type">Jenis Vaksin:</label>
      <select id="vaccine-type" name="vaccine-type" required>
        <option value="">--Pilih Vaksin--</option>
        <option value="BCG">BCG</option> <!-- 0 bulan -->
        <option value="Hepatitis B (Dos 1)">Hepatitis B (Dos 1)</option><!-- 0 bulan -->
        <option value="Hepatitis B (Dos 2)">Hepatitis B (Dos 2)</option><!-- 1 bulan -->
        <option value="DTaP-DT (Dos 1)">DTaP-DT (Dos 1)</option><!-- 2 bulan -->
        <option value="Hib (Dos 1)">Hib (Dos 1)</option><!-- 2 bulan -->
        <option value="IPV (Dos 1)">IPV (Dos 1)</option><!-- 2 bulan -->
        <option value="DTaP-DT (Dos 2)">DTaP-DT (Dos 2)</option><!-- 3 bulan -->
        <option value="Hib (Dos 2)">Hib (Dos 2)</option><!-- 3 bulan -->
        <option value="IPV (Dos 2)">IPV (Dos 2)</option><!-- 3 bulan -->
        <option value="DTaP-DT (Dos 3)">DTaP-DT (Dos 3)</option><!-- 5 bulan -->
        <option value="Hib (Dos 3)">Hib (Dos 3)</option><!-- 5 bulan -->
        <option value="IPV (Dos 3)">IPV (Dos 3)</option><!-- 5 bulan -->
        <option value="Hepatitis B (Dos 3)">Hepatitis B (Dos 3)</option><!-- 6 bulan -->
        <option value="MMR">MMR</option><!-- 12 bulan -->
        <option value="DTaP-DT (Booster)">DTaP-DT (Booster)</option><!-- 18 bulan -->
        <option value="Hib (Booster)">Hib (Booster)</option><!-- 18 bulan -->
        <option value="IPV (Booster)">IPV (Booster)</option><!-- 18 bulan -->
      </select>
      <br><br>
      <label for="vaccine-age">Umur (bulan):</label>
      <input type="text" id="vaccine-age" name="vaccine-age" readonly disabled>
      <br><br>
      <label for="vaccine-date">Tarikh:</label>
      <input type="date" id="vaccine-date" name="vaccine-date" required>
      <br><br>
      <label for="batch-no">No. Batch:</label>
      <input type="text" id="batch-no" name="batch-no" required>
      <br><br>
      <label for="pegawai">Nama Pegawai:</label>
      <input type="text" id="pegawai" name="pegawai" required>
      <br><br>
      <input class="btn-submit" type="submit" value="Simpan" style="cursor:pointer;">
</div>
    </form>
  </div>
</div>

<table class="imunisasi-table" border="1" cellpadding="5" style="margin-top:20px; width: 100%; border-collapse: collapse;">
  <thead>
    <tr>
      <th>Umur (bulan)</th>
      <th>Vaksin</th>
      <th>Tarikh & Masa</th>
      <th>No. Batch</th>
      <th>Nama Pegawai</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

  </div>
</div>


<script type="module">
  import { db } from "./js/firebase-config.js";
  import {
    collection,
    addDoc,
    serverTimestamp,
    query,
    where,
    getDocs
  } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

  // Modal toggle
  const vaccineModal = document.getElementById('vaccine-modal');
  window.toggleVaccineForm = function () {
    vaccineModal.style.display = (vaccineModal.style.display === 'flex') ? 'none' : 'flex';
  };

  // Close modal when clicking outside
  vaccineModal.addEventListener('click', function (event) {
    if (event.target === vaccineModal) toggleVaccineForm();
  });

  const params = new URLSearchParams(window.location.search);
  const mykid = params.get("mykid");

  // Submit form handler
  window.submitVaccineForm = async function (event) {
    event.preventDefault();

    const vaccineType = document.getElementById('vaccine-type').value;
    const vaccineDate = document.getElementById('vaccine-date').value;
    const batchNo = document.getElementById('batch-no').value;
    const pegawai = document.getElementById('pegawai').value;
    const umur = document.getElementById('vaccine-age').value;

    const vaccineData = {
      mykid,
      type: vaccineType,
      date: vaccineDate,
      batch: batchNo,
      pegawai,
      umur,
      timestamp: serverTimestamp()
    };

    try {
      await addDoc(collection(db, "imunisasi"), vaccineData);
      console.log("Vaccine data added successfully");
      event.target.reset();
      toggleVaccineForm();
      displayImmunizationData(); // refresh table after adding
    } catch (error) {
      console.error("Error adding vaccine record:", error);
      alert("Gagal menyimpan rekod vaksin. Sila cuba lagi.");
    }
  };

  async function displayImmunizationData() {
    const childId = mykid;
    const tbody = document.querySelector(".imunisasi-table tbody");
    if (!tbody) return;

    tbody.innerHTML = "";

    const imunisasiQuery = query(collection(db, "imunisasi"), where("mykid", "==", childId));
    const snapshot = await getDocs(imunisasiQuery);

    if (snapshot.empty) {
      tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;">Tiada rekod vaksin ditemui.</td></tr>`;
      return;
    }

    const dobStr = localStorage.getItem('childDOB');
    const dob = dobStr ? new Date(dobStr) : null;

    const records = [];
    snapshot.forEach(doc => {
      const data = doc.data();
      const dateObj = data.date ? new Date(data.date) : null;
      records.push({ ...data, dateObj });
    });

    records.sort((a, b) => (a.dateObj && b.dateObj) ? a.dateObj - b.dateObj : 0);

    const vaccineColorMap = {
      "BCG": "#fff8c4",
      "Hepatitis B (Dos 1)": "#e6f7ff",
      "Hepatitis B (Dos 2)": "#e6f7ff",
      "Hepatitis B (Dos 3)": "#e6f7ff",
      "DTaP-DT (Dos 1)": "#e8ffe8",
      "DTaP-DT (Dos 2)": "#e8ffe8",
      "DTaP-DT (Dos 3)": "#e8ffe8",
      "DTaP-DT (Booster)": "#e8ffe8",
      "Hib (Dos 1)": "#fdf2e9",
      "Hib (Dos 2)": "#fdf2e9",
      "Hib (Dos 3)": "#fdf2e9",
      "Hib (Booster)": "#fdf2e9",
      "IPV (Dos 1)": "#e0f7fa",
      "IPV (Dos 2)": "#e0f7fa",
      "IPV (Dos 3)": "#e0f7fa",
      "IPV (Booster)": "#e0f7fa",
      "MMR": "#fff0f5"
    };


    for (const rec of records) {
      let umur = rec.umur || "-";
      if (umur === "-" && dob && rec.dateObj) {
        let months = (rec.dateObj.getFullYear() - dob.getFullYear()) * 12 + (rec.dateObj.getMonth() - dob.getMonth());
        umur = months >= 0 ? `${months} bulan` : "-";
      }

      const tr = document.createElement("tr");
      tr.style.backgroundColor = vaccineColorMap[rec.type] || "white";
      tr.innerHTML = `
        <td style="text-align:center;">${umur}</td>
        <td>${rec.type || "-"}</td>
        <td>${rec.dateObj ? rec.dateObj.toLocaleDateString() : "-"}</td>
        <td>${rec.batch || "-"}</td>
        <td>${rec.pegawai || "-"}</td>
      `;
      tbody.appendChild(tr);
    }
  }

  // Auto set umur based on selected vaccine
  const vaccineAgeMap = {
    "BCG": "0 bulan",
    "Hepatitis B (Dos 1)": "0 bulan",
    "Hepatitis B (Dos 2)": "1 bulan",
    "DTaP-DT (Dos 1)": "2 bulan",
    "Hib (Dos 1)": "2 bulan",
    "IPV (Dos 1)": "2 bulan",
    "DTaP-DT (Dos 2)": "3 bulan",
    "Hib (Dos 2)": "3 bulan",
    "IPV (Dos 2)": "3 bulan",
    "DTaP-DT (Dos 3)": "5 bulan",
    "Hib (Dos 3)": "5 bulan",
    "IPV (Dos 3)": "5 bulan",
    "Hepatitis B (Dos 3)": "6 bulan",
    "MMR": "12 bulan",
    "DTaP-DT (Booster)": "18 bulan",
    "Hib (Booster)": "18 bulan",
    "IPV (Booster)": "18 bulan",
  };

  document.getElementById("vaccine-type").addEventListener("change", function () {
    const selected = this.value;
    const umurInput = document.getElementById("vaccine-age");
    umurInput.value = vaccineAgeMap[selected] || "";
  });

  window.addEventListener("DOMContentLoaded", () => {
    displayImmunizationData();
  });
</script>
