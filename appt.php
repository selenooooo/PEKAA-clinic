<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Scheduler</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="icon" href="img/simbol.png" type="image/png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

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
      margin-left: 100px;
      margin-top: 35px;
      padding: 40px;
      transition: margin-left 0.3s ease;
      flex-grow: 1;
    }

    .main-content.collapsed {
      margin-left: 80px;
    }

    .header-container {
      margin-bottom: 20px;
      position: relative;
      padding: 10px 0;
      margin-top: 10px;
      text-transform: uppercase;
      text-align: center;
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
      color: #2c3e50;
      font-size: 36px;
      letter-spacing: 1px;
    }

    /* Enhanced Date Form Styles */
    .date-form-container {
      background: linear-gradient(145deg, #ffffff, #f8f9fa);
      border: 1px solid #e9ecef;
      border-radius: 16px;
      padding: 32px;
      margin-bottom: 32px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
      position: relative;
      overflow: hidden;
    }

    .date-form-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .date-form-header {
      display: flex;
      align-items: center;
      margin-bottom: 24px;
    }

    .date-form-header h3 {
      font-size: 20px;
      font-weight: 600;
      color: #2d3748;
      margin: 0 0 0 12px;
    }

    .date-form-header i {
      font-size: 24px;
      color: #667eea;
    }

    #pick-date-message {
      color: #6c757d;
      font-size: 14px;
      font-style: italic;
      margin-bottom: 16px;
      padding: 8px 12px;
      background: #f8f9fa;
      border-left: 4px solid #667eea;
      border-radius: 4px;
    }

    .form-group {
      display: flex;
      align-items: end;
      gap: 16px;
      flex-wrap: wrap;
    }

    .input-group {
      flex: 1;
      min-width: 200px;
    }

    label {
      font-weight: 600;
      font-size: 14px;
      color: #4a5568;
      display: block;
      margin-bottom: 8px;
    }

    input, select, textarea {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: #ffffff;
      font-family: inherit;
    }

    input:focus, select:focus, textarea:focus {
      border-color: #667eea;
      outline: none;
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
      transform: translateY(-1px);
    }

    input:hover, select:hover {
      border-color: #cbd5e0;
    }

    textarea {
      resize: vertical;
      min-height: 80px;
    }

    #history-appointment-btn {
      background: rgb(255, 255, 255);
      color: black;
      border: 1px solid;
      padding: 12px 24px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
      display: flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }

    #history-appointment-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    #history-appointment-btn:active {
      transform: translateY(0);
    }

    /* Enhanced Table Styles */
    .table-wrapper {
      background: #ffffff;
      border-radius: 20px;
      padding: 24px;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      position: relative;
    }

    .table-wrapper::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .table-title {
      font-size: 18px;
      font-weight: 600;
      color: #2d3748;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .table-title i {
      color: #667eea;
      font-size: 20px;
    }

    .table-container {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .table-header {
      display: grid;
      grid-template-columns: 1.2fr 1fr 1.5fr 1.2fr 1.5fr 2fr 0.8fr;
      background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
      color: #ffffff;
      padding: 16px 20px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 13px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 12px rgba(45, 55, 72, 0.3);
    }

    .table-row {
      display: grid;
      grid-template-columns: 1.2fr 1fr 1.5fr 1.2fr 1.5fr 2fr 0.8fr;
      background: #ffffff;
      padding: 18px 20px;
      border-radius: 12px;
      border: 1px solid #f7fafc;
      transition: all 0.3s ease;
      font-size: 14px;
      align-items: center;
      position: relative;
      overflow: hidden;
    }

    .table-row:nth-child(even) {
      background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    }

    .table-row:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
      border-color: #667eea;
      background: linear-gradient(135deg, #f0f4ff 0%, #e6f3ff 100%);
    }

    .table-row:hover::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 4px;
      background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
    }

    .slot-time {
      font-weight: 600;
      color: #2d3748;
      font-family: 'Monaco', monospace;
      background: #f7fafc;
      padding: 6px 12px;
      border-radius: 8px;
      display: inline-block;
      font-size: 13px;
    }

    .available-slot {
      text-align: center;
      color: #38a169;
      font-style: italic;
      font-weight: 500;
      grid-column: 2 / -2;
      padding: 8px;
      background: linear-gradient(135deg, #f0fff4 0%, #e6fffa 100%);
      border-radius: 8px;
      border: 1px dashed #38a169;
    }

    /* Action buttons */
    .action-buttons {
      display: flex;
      gap: 2px;
      justify-content: center;
      align-items: center;
    }

    .action-btn {
      background: none;
      border: none;
      padding: 8px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 16px;
      width: 36px;
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .delete-btn {
      color: #e53e3e;
      background: rgba(229, 62, 62, 0.1);
    }

    .delete-btn:hover {
      background: #e53e3e;
      color: white;
      transform: scale(1.1);
    }

    .change-date-btn {
      color: #3182ce;
      background: rgba(49, 130, 206, 0.1);
    }

    .change-date-btn:hover {
      background: #3182ce;
      color: white;
      transform: scale(1.1);
    }

    /* Modal Styles */
    #modal {
      display: none;
      position: fixed;
      top: 0; left: 0; width: 100%; height: 100%;
      background: rgba(45, 55, 72, 0.6);
      backdrop-filter: blur(4px);
      z-index: 9999;
      justify-content: center;
      align-items: center;
    }

    #modal > div {
      background: #ffffff;
      border-radius: 20px;
      max-width: 500px;
      width: 90%;
      padding: 32px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideIn 0.3s ease-out;
      position: relative;
      overflow: hidden;
    }

    #modal > div::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    #modal h2 {
      margin-top: 0;
      margin-bottom: 24px;
      color: #2d3748;
      font-weight: 600;
      font-size: 24px;
    }

    #appointment-form .form-group {
      margin-bottom: 16px;
    }

    #appointment-form .actions {
      text-align: right;
      margin-top: 24px;
      display: flex;
      gap: 12px;
      justify-content: flex-end;
    }

    #appointment-form button {
      padding: 12px 24px;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    #appointment-form button[type="submit"] {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    #appointment-form button[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    #appointment-form #close-modal-btn {
      background: #e2e8f0;
      color: #4a5568;
    }

    #appointment-form #close-modal-btn:hover {
      background: #cbd5e0;
      transform: translateY(-1px);
    }

    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: scale(0.9) translateY(-20px);
      }
      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    .date-modal-container {
      position: fixed;
      z-index: 1000;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(45, 55, 72, 0.6);
      backdrop-filter: blur(4px);
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .date-modal-content {
      background: #ffffff;
      padding: 32px;
      border-radius: 20px;
      min-width: 400px;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .date-modal-content::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .date-modal-input {
      width: 100%;
      margin-bottom: 16px;
    }

    .slot-modal-input {
      width: 100%;
      margin-bottom: 16px;
      padding: 12px 16px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .table-header, .table-row {
        grid-template-columns: 1fr;
        gap: 15px;
      }

      .table-header > div, .table-row > div {
        padding: 4px 0;
      }

      .form-group {
        flex-direction: column;
      }

      .date-form-container {
        padding: 20px;
      }
    }

    .clickable-slot {
      cursor: pointer;
      transition: background 0.3s;
    }

    .clickable-slot:hover {
      background-color: #e0f2f1;
    }
</style>
</head>
<body>
  <div class="container">
    <div id="navbar-container"></div>
    <?php include 'navbar/navbar.php'; ?>

    <main class="main-content">
      <div class="header-container">
        <h1>TEMUJANJI</h1>
      </div>

      <!-- Date Form -->
      <div class="date-form-container">
        <div class="date-form-header">
          <i class="fas fa-calendar-check"></i>
          <h3>Pilih Tarikh Temujanji</h3>
        </div>
        
        <div id="pick-date-message">
          <i class="fas fa-info-circle"></i>
          Sila pilih tarikh untuk melihat temujanji
        </div>
        
        <div class="form-group">
          <div class="input-group">
            <label for="appointment-date">
              <i class="fas fa-calendar-alt"></i>
              Tarikh Temujanji
            </label>
            <input type="text" id="appointment-date" placeholder="Pilih tarikh" />
          </div>
          
          <a id="history-appointment-btn" href="appt_history.php">
            <i class="fas fa-history"></i>
            Sejarah
          </a>
          
        </div>
      </div>

      <!-- Table -->
      <div class="table-wrapper">
        <div class="table-title">
          <i class="fas fa-list-ul"></i>
          Senarai Temujanji
        </div>
        
        <div class="table-container">
          <div class="table-header">
            <div>SLOT MASA</div>
            <div>MYKID</div>
            <div>NAMA ANAK</div>
            <div>IC IBU</div>
            <div>IBU</div>
            <div>SEBAB</div>
            <div>TINDAKAN</div>
          </div>

          <div id="appointments-tbody">
            <!-- JS will dynamically insert -->
          </div>
        </div>
      </div>

      <!-- Modal -->
      <div id="modal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6);">
        <div>
          <h2>Temu Janji Baru</h2>
          <form id="appointment-form">
            <div class="form-group">
              <label>Tarikh:</label>
              <input type="text" id="form-date" readonly />
            </div>
            <div class="form-group">
              <label>Slot Masa:</label>
              <input type="text" id="form-slot" readonly />
            </div>
            <div class="form-group">
              <label>MyKid:</label>
              <input type="text" id="form-mykid" required />
            </div>
            <div class="form-group">
              <label>Tujuan:</label>
              <input type="text" id="form-sebab" required />
            </div>
            <div class="actions">
              <button type="button" id="close-modal-btn">Batal</button>
              <button type="submit">Simpan</button>
            </div>
          </form>
        </div>
      </div>

      <div id="change-date-modal" class="date-modal-container" style="display: none;">
        <div class="date-modal-content">
          <span class="close-date-modal" style="float: right; cursor: pointer; font-size: 24px; color: #666;">×</span>
          <h3 style="color: #2d3748; margin-bottom: 20px;">Tukar Tarikh Temujanji</h3>
          <label for="new-date-picker">Pilih Tarikh Baru:</label>
          <input type="text" class="date-modal-input" id="new-date-picker" placeholder="yyyy-mm-dd" />
          <label for="new-slot-picker">Slot Masa Baru:</label>
          <select class="slot-modal-input" id="new-slot-picker" disabled>
            <option selected disabled>Sila pilih tarikh dahulu</option>
          </select>
          <div style="margin-top: 20px; text-align: right; gap: 12px; display: flex; justify-content: flex-end;">
            <button id="cancel-change-date-btn" style="background: #e2e8f0; color: #4a5568; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer;">Batal</button>
            <button id="confirm-change-date-btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer;">Sahkan</button>
          </div>
        </div>
      </div>
    </main>

<script type="module">
  import { db } from "./js/firebase-config.js";
  import {
    collection,
    query,
    where,
    getDocs,
    setDoc,
    deleteDoc,
    doc,
    getDoc,
    serverTimestamp
  } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

  // DOM Elements
  const appointmentTable = document.getElementById("appointments-tbody");
  const modal = document.getElementById("modal");
  const changeDateModal = document.getElementById("change-date-modal");
  const form = document.getElementById("appointment-form");

  // State variables
  let selectedDate = null;
  let currentChangeDocId = null;
  let currentChangeSlot = null;
  let currentChangeMykid = null;

  // Time slots configuration
  const allSlots = [
    "08:00", "08:30", "09:00", "09:30", "10:00", "10:30",
    "11:00", "11:30", "12:00", "12:30", "13:00", "13:30", "14:00", "14:30",
    "15:00", "15:30", "16:00", "16:30"
  ];

  // Helper function to find the next available slot after the current time
  function getNextAvailableSlot(currentTime) {
    const [hours, minutes] = currentTime.split(':').map(Number);
    const currentMinutes = hours * 60 + minutes;

    for (const slot of allSlots) {
      const [slotHours, slotMinutes] = slot.split(':').map(Number);
      const slotMinutesTotal = slotHours * 60 + slotMinutes;
      if (slotMinutesTotal > currentMinutes) {
        return slot;
      }
    }
    return null; // No slots available today
  }

  // Initialize date picker
  flatpickr("#appointment-date", {
    dateFormat: "Y-m-d",
    minDate: "today",
    disable: [
      function(date) {
        return date.getDay() === 0 || date.getDay() === 6;
      }
    ],
    onChange: function(selectedDates, dateStr) {
      selectedDate = dateStr;
      const msgEl = document.getElementById("pick-date-message");
      msgEl.style.display = dateStr ? "none" : "block";
      loadAppointments(dateStr);
    }
  });

  // Initialize change date picker
  flatpickr("#new-date-picker", {
    dateFormat: "Y-m-d",
    minDate: "today",
    disable: [
      function(date) {
        return date.getDay() === 0 || date.getDay() === 6;
      }
    ]
  });

  // Helper function to fetch child details from birth_child collection
  async function getChildDetails(mykid) {
    try {
      console.log("Fetching child details for mykid:", mykid);
      const q = query(
        collection(db, "birth_child"),
        where("mykid", "==", mykid)
      );
      const querySnapshot = await getDocs(q);
      if (!querySnapshot.empty) {
        const doc = querySnapshot.docs[0];
        const data = doc.data();
        console.log("Child details:", data);
        return data;
      } else {
        console.log("No child found with mykid:", mykid);
        return null;
      }
    } catch (error) {
      console.error("Error fetching child details:", error);
      return null;
    }
  }

  // Load appointments for selected date
  async function loadAppointments(date) {
    if (!date) return;
    
    appointmentTable.innerHTML = "";
    const clinicId = localStorage.getItem("id");
    if (!clinicId) {
      alert("Clinic ID not found. Please log in again.");
      return;
    }

    // Get real-time current date and time
    const now = new Date();
    const today = now.toISOString().split('T')[0]; // e.g., "2025-06-23"
    const currentTime = now.toTimeString().split(' ')[0].slice(0, 5); // e.g., "14:37"

    // Determine the earliest slot to show for today
    const earliestSlotToday = today === date ? getNextAvailableSlot(currentTime) : "08:00";

    const q = query(
      collection(db, "appointment"),
      where("date", "==", date),
      where("clinicId", "==", clinicId)
    );

    const querySnapshot = await getDocs(q);
    const appointments = {};
    
    // Get all appointments
    querySnapshot.forEach((doc) => {
      const data = doc.data();
      console.log("Appointment data:", data);
      appointments[data.slot] = { ...data, docId: doc.id };
    });

    // Process each slot
    for (const slot of allSlots) {
      // Skip slots before the earliest slot for today
      if (date === today && earliestSlotToday && slot < earliestSlotToday) {
        continue;
      }

      const appt = appointments[slot];
      const row = document.createElement('div');
      row.classList.add('table-row');

      if (appt) {
        // Fetch child details
        const childDetails = await getChildDetails(appt.mykid.trim());
        
        row.innerHTML = `
          <div>${slot}</div>
          <div>${appt.mykid}</div>
          <div>${childDetails?.namaAnak || 'N/A'}</div>
          <div>${childDetails?.icIbu || 'N/A'}</div>
          <div>${childDetails?.namaIbu || 'N/A'}</div>
          <div>${appt.sebab}</div>
          <div>
            <button class="action-btn delete-btn" data-id="${appt.docId}" title="Buang Temujanji">
              <i class="fas fa-trash-alt"></i>
            </button>
            <button class="action-btn change-date-btn" 
                    data-id="${appt.docId}" 
                    data-slot="${slot}" 
                    data-mykid="${appt.mykid}" 
                    title="Tukar Tarikh">
              <i class="fas fa-calendar-alt"></i>
            </button>
          </div>
        `;
      } else {
        row.classList.add("clickable-slot");
        row.dataset.slot = slot;
        row.innerHTML = `
          <div>${slot}</div>
          <div class="available-slot">Klik untuk tambah temujanji</div>
        `;
        row.addEventListener("click", () => openNewAppointmentModal(selectedDate, slot));
      }

      appointmentTable.appendChild(row);
    }

    // Bind delete buttons
    document.querySelectorAll(".delete-btn").forEach((btn) => {
      btn.onclick = async () => {
        const docId = btn.dataset.id;
        if (confirm("Adakah anda pasti mahu membuang temujanji ini?")) {
          try {
            await deleteDoc(doc(db, "appointment", docId));
            alert("Temujanji telah dibuang.");
            loadAppointments(date);
          } catch (error) {
            console.error("Ralat semasa membuang temujanji:", error);
            alert("Ralat semasa membuang temujanji.");
          }
        }
      };
    });

    // Bind change date buttons
    document.querySelectorAll(".change-date-btn").forEach((btn) => {
      btn.onclick = () => {
        currentChangeDocId = btn.dataset.id;
        currentChangeSlot = btn.dataset.slot;
        currentChangeMykid = btn.dataset.mykid;
        changeDateModal.style.display = "flex";
      };
    });
  }

  // Modal functions
  function openNewAppointmentModal(date, slot) {
    form.reset();
    document.getElementById("form-date").value = date;
    document.getElementById("form-slot").value = slot;
    modal.style.display = "block";
  }

  // Event Listeners
  document.getElementById("close-modal-btn").onclick = () => {
    modal.style.display = "none";
  };

  document.querySelector(".close-date-modal").onclick = () => {
    changeDateModal.style.display = "none";
  };

  document.getElementById("cancel-change-date-btn").onclick = () => {
    changeDateModal.style.display = "none";
  };

  // Change date slot picker
  document.getElementById("new-date-picker").addEventListener("change", async (e) => {
    const selectedDate = e.target.value;
    const clinicId = localStorage.getItem("id");
    const slotSelect = document.getElementById("new-slot-picker");

    if (!selectedDate || !clinicId) return;

    slotSelect.disabled = true;
    slotSelect.innerHTML = `<option selected disabled>Muatkan slot...</option>`;

    try {
      const q = query(
        collection(db, "appointment"),
        where("date", "==", selectedDate),
        where("clinicId", "==", clinicId)
      );

      const querySnapshot = await getDocs(q);
      const bookedSlots = querySnapshot.docs.map(doc => doc.data().slot);
      const availableSlots = allSlots.filter(slot => !bookedSlots.includes(slot));

      slotSelect.innerHTML = availableSlots.length === 0
        ? `<option disabled selected>Tiada slot tersedia</option>`
        : `<option disabled selected>Pilih slot masa</option>`;

      availableSlots.forEach(slot => {
        const opt = document.createElement("option");
        opt.value = slot;
        opt.textContent = slot;
        slotSelect.appendChild(opt);
      });

      slotSelect.disabled = availableSlots.length === 0;
    } catch (err) {
      console.error("Ralat muat slot:", err);
      alert("Ralat semasa memuat slot masa.");
      slotSelect.disabled = true;
      slotSelect.innerHTML = `<option disabled selected>Ralat memuat slot</option>`;
    }
  });

  // Confirm change date
  document.getElementById("confirm-change-date-btn").onclick = async () => {
    const newDate = document.getElementById("new-date-picker").value;
    const newSlot = document.getElementById("new-slot-picker").value;
    const clinicId = localStorage.getItem("id");

    if (!newDate || !newSlot || !currentChangeDocId || !clinicId) {
      alert("Sila pilih tarikh dan slot masa.");
      return;
    }

    try {
      const oldDocRef = doc(db, "appointment", currentChangeDocId);
      const oldSnap = await getDoc(oldDocRef);

      if (!oldSnap.exists()) throw new Error("Temujanji tidak dijumpai.");

      const newDocId = `${newDate}_${newSlot}_${currentChangeMykid}_${clinicId}`;
      const newData = { ...oldSnap.data(), date: newDate, slot: newSlot };

      await setDoc(doc(db, "appointment", newDocId), newData);
      await deleteDoc(oldDocRef);

      alert("Tarikh dan masa berjaya dikemaskini!");
      changeDateModal.style.display = "none";
      document.getElementById("new-date-picker").value = "";
      document.getElementById("new-slot-picker").innerHTML = '<option disabled selected>Pilih slot masa</option>';
      document.getElementById("new-slot-picker").disabled = true;
      loadAppointments(newDate);
      selectedDate = newDate;
    } catch (err) {
      console.error(err);
      alert("Ralat semasa menukar tarikh.");
    }
  };

  // Form submission
  form.onsubmit = async (e) => {
    e.preventDefault();

    const date = document.getElementById("form-date").value;
    const slot = document.getElementById("form-slot").value;
    const mykid = document.getElementById("form-mykid").value.trim();
    const sebab = document.getElementById("form-sebab").value.trim();
    const clinicId = localStorage.getItem("id");

    if (!clinicId) {
      alert("Clinic ID not found. Please log in again.");
      return;
    }

    if (!slot) {
      alert("Sila pilih slot masa yang sah.");
      return;
    }

    const docId = `${date}_${slot}_${mykid}_${clinicId}`;
    const appointmentData = {
      date,
      slot,
      mykid,
      sebab,
      clinicId,
      createdAt: serverTimestamp()
    };

    try {
      await setDoc(doc(db, "appointment", docId), appointmentData);
      alert("Temujanji berjaya disimpan!");
      modal.style.display = "none";
      loadAppointments(date);
    } catch (error) {
      console.error("Error saving appointment:", error);
      alert("Ralat semasa menyimpan temujanji.");
    }
  };

  // Close modals when clicking outside
  window.onclick = (e) => {
    if (e.target === modal) modal.style.display = "none";
    if (e.target === changeDateModal) changeDateModal.style.display = "none";
  };
</script>
</body>
</html>