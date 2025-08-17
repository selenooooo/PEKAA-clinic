<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Appointment Scheduler</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="icon" href="img/simbol.png" type="image/png">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

  <style>
    body {
      margin: 0;
      display: unset;
      justify-content: unset;
      align-items: unset;
      font-family: 'Montserrat', sans-serif;
      background: #f5f5ff;
    }

    .main-content {
      display: unset;
      justify-content: center;
      align-items: center;
      height: 100vh; /* Take up full viewport height */
      padding: 0;
      overflow:auto;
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


    input{
      padding: 10px;
      width: 100%;               /* Makes it responsive inside its container */
      max-width: 400px;
      padding: 10px;
      border: 1px solid #ccc;
      transition: border 0.5s;
      text-align: center;
      font-size:15px;
    }

    input:focus, select:focus, textarea:focus {
      border-color:rgb(87, 87, 87);
      outline: none;
    }

    textarea {
      resize: vertical;
      min-height: 60px;
    }

    button {
      background-color:rgb(55, 148, 70);
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button:hover {
      background-color:rgb(33, 88, 42);
    }

        table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 10px rgb(0 0 0 / 0.05);
      border-radius: 8px;
      overflow: hidden;
    }

    thead tr {
      background:rgb(79, 79, 106);
      color: white;
      text-transform: uppercase;
      font-weight: 700;
    }

    th,
    td {
      padding: 14px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
      font-size: 14px;
      vertical-align: middle;
    }

    tbody tr:hover {
      background: #f0f0ff;
    }

        /* Action buttons */
    .delete-btn {
      background: #ff5757;
      border: none;
      color: white;
      padding: 6px 14px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 13px;
      transition: background-color 0.3s;
    }

    .delete-btn:hover {
      background: #e04343;
    }

    /* Modal styles */
    #modal {
      display: none;
      position: fixed;
      top: 0; left: 0; right:0; bottom: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: 9999;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 10px;
    }

    #modal > div {
      background: white;
      border-radius: 8px;
      max-width: 350px;
      width: 100%;
      padding: 25px 30px;
      box-shadow: 0 6px 16px rgb(0 0 0 / 0.15);
      position: relative;
    }

    #modal h2 {
      margin-top: 0;
      margin-bottom: 20px;
      color: #4a4af1;
      font-weight: 600;
      font-size: 22px;
    }

    #appointment-form label {
      font-weight: 600;
      font-size: 14px;
      display: block;
      margin-bottom: 6px;
      color: #555;
    }

    #appointment-form input[type="text"],
    #appointment-form textarea {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 16px;
      border: 1.8px solid #ccc;
      border-radius: 6px;
      font-size: 15px;
      resize: vertical;
      transition: border-color 0.3s;
    }
    #appointment-form input[type="text"]:focus,
    #appointment-form textarea:focus {
      border-color: #6f6fff;
      outline: none;
    }

    #appointment-form textarea {
      padding: 8px 14px;
      border: 2px solid #ccc;
      border-radius: 5px;
      font-size: 15px;
      max-width: 350px;
      transition: border-color 0.3s;
      text-transform: uppercase;
    }

    #appointment-form .actions {
      text-align: right;
    }

    #appointment-form .actions button {
      margin-left: 12px;
      padding: 10px 22px;
      font-weight: 600;
      font-size: 15px;
      border-radius: 6px;
      border: none;
      cursor: pointer;
      user-select: none;
      box-shadow: 0 3px 8px rgb(111 111 255 / 0.6);
      transition: background-color 0.3s;
    }

    #appointment-form .actions button[type="submit"] {
      background-color: #6f6fff;
      color: white;
    }
    #appointment-form .actions button[type="submit"]:hover {
      background-color: #5858e6;
    }

    #appointment-form .actions button#close-modal-btn {
      background-color: #ccc;
      color: #444;
      box-shadow: none;
    }
    #appointment-form .actions button#close-modal-btn:hover {
      background-color: #b3b3b3;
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
          <h1>TEMUJANJI</h1>
        </div>

        <div style="margin-bottom: 20px;">
      <label for="appointment-date">Pilih Tarikh:</label>
      <input type="text" id="appointment-date" placeholder="Pilih tarikh" />
      <button id="new-appointment-btn" disabled>Janji Baru</button>
    </div>

    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse; background:#fff;">
      <thead style="background:#6f6fff; color:#fff;">
        <tr>
          <th>Slot Time</th>
          <th>MyKid</th>
          <th>Nama Anak</th>
          <th>Penjaga</th>
          <th>Sebab</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody id="appointments-tbody">
        <!-- Appointments rows go here -->
      </tbody>
    </table>

    <!-- Modal -->
    <div id="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5);">
      <div style="background:#fff; max-width:700px; margin:100px auto; padding:20px; border-radius:6px; position:relative;">
        <h2>Janji Baru</h2>
        <form id="appointment-form">
          <div style="margin-bottom: 10px;">
            <label>MyKid:</label><br />
            <input type="text" id="form-mykid" required />
          </div>
          <div style="margin-bottom: 10px;">
            <label>Nama Anak:</label><br />
            <input type="text" id="form-nama-anak" required />
          </div>
          <div style="margin-bottom: 10px;">
            <label>Penjaga:</label><br />
            <input type="text" id="form-penjaga" required />
          </div>
          <div style="margin-bottom: 10px;">
            <label>Sebab:</label><br />
            <textarea id="form-sebab" rows="3" required></textarea>
          </div>
          <div style="text-align:right;">
            <button type="button" id="close-modal-btn">Batal</button>
            <button type="submit">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    
    </main>

      <!-- Popup tab frame
      <div id="child-info-popup" style="display:none;">
        <div class="popup-frame">
          <span class="close-btn" onclick="closePopup()">&times;</span>
          <h3>Maklumat Anak</h3>
          <p id="popup-child-name">Nama: (akan dipaparkan)</p>
          <p id="popup-child-mykid">MyKid: (akan dipaparkan)</p>
        </div>
      </div> -->


<script type="module">
    import { db } from "./js/firebase-config.js";
    import { 
      collection, 
      query, 
      where, 
      getDocs, 
      setDoc, 
      doc 
    } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

    // Setup flatpickr date picker for only weekdays
flatpickr("#appointment-date", {
  dateFormat: "Y-m-d",
  minDate: "today",
  "disable": [
    function(date) {
      // disable weekends
      return (date.getDay() === 0 || date.getDay() === 6);
    }
  ],
  onChange: function(selectedDates, dateStr) {
    loadAppointments(dateStr);
    document.getElementById('new-appointment-btn').disabled = !dateStr;
  }
});

// Time slots from 8:00 to 16:30, 30-min intervals
function generateTimeSlots() {
  const slots = [];
  for(let hour = 8; hour <= 16; hour++) {
    for(let min of [0,30]) {
      if(hour === 16 && min > 30) continue;
      let h = hour.toString().padStart(2, '0');
      let m = min.toString().padStart(2, '0');
      slots.push(`${h}:${m}`);
    }
  }
  return slots;
}

// Dummy data store for appointments
let appointmentsData = {};

// Load appointments for the chosen date
function loadAppointments(date) {
  // For demo, load from appointmentsData or empty if none
  const tbody = document.getElementById('appointments-tbody');
  tbody.innerHTML = '';

  const slots = generateTimeSlots();

  slots.forEach(slot => {
    const appt = appointmentsData[date]?.find(a => a.slot === slot);
    const tr = document.createElement('tr');

    tr.innerHTML = `
      <td>${slot}</td>
      <td>${appt ? appt.mykid : ''}</td>
      <td>${appt ? appt.namaAnak : ''}</td>
      <td>${appt ? appt.penjaga : ''}</td>
      <td>${appt ? appt.sebab : ''}</td>
      <td>
        ${appt ? `<button data-date="${date}" data-slot="${slot}" class="delete-btn">Hapus</button>` : ''}
      </td>
    `;
    tbody.appendChild(tr);
  });

  // Add delete event listeners
  document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.onclick = function() {
      const date = this.dataset.date;
      const slot = this.dataset.slot;
      deleteAppointment(date, slot);
    }
  });
}

function deleteAppointment(date, slot) {
  if(!appointmentsData[date]) return;
  appointmentsData[date] = appointmentsData[date].filter(a => a.slot !== slot);
  loadAppointments(date);
}

// Modal control
const modal = document.getElementById('modal');
const newBtn = document.getElementById('new-appointment-btn');
const closeModalBtn = document.getElementById('close-modal-btn');
const form = document.getElementById('appointment-form');

newBtn.onclick = () => {
  modal.style.display = 'block';
  form.reset();
};

closeModalBtn.onclick = () => {
  modal.style.display = 'none';
};

window.onclick = (event) => {
  if(event.target === modal) {
    modal.style.display = 'none';
  }
};

// Handle form submit
form.onsubmit = (e) => {
  e.preventDefault();
  const date = document.getElementById('appointment-date').value;
  if(!date) {
    alert('Sila pilih tarikh dahulu');
    return;
  }
  const mykid = document.getElementById('form-mykid').value.trim();
  const namaAnak = document.getElementById('form-nama-anak').value.trim();
  const penjaga = document.getElementById('form-penjaga').value.trim();
  const sebab = document.getElementById('form-sebab').value.trim();

  // Pick a free slot
  // For simplicity, prompt nurse to select from available slots:
  const slots = generateTimeSlots();
  const takenSlots = (appointmentsData[date] || []).map(a => a.slot);
  const availableSlots = slots.filter(s => !takenSlots.includes(s));

  if(availableSlots.length === 0) {
    alert('Tiada slot kosong untuk tarikh ini.');
    return;
  }

  let slot = prompt(`Pilih slot masa dari:\n${availableSlots.join(', ')}`, availableSlots[0]);
  if(!slot || !availableSlots.includes(slot)) {
    alert('Slot masa tidak sah atau sudah diambil.');
    return;
  }

  if(!appointmentsData[date]) appointmentsData[date] = [];
  appointmentsData[date].push({ slot, mykid, namaAnak, penjaga, sebab });

  modal.style.display = 'none';
  loadAppointments(date);
};

// Initialize - disable new appointment button initially
document.getElementById('new-appointment-btn').disabled = true;

    
</script>


</body>
</html>