<style>
/* Appointment Section Styles */
.appointment-section {
  margin: 30px;
}

.appointment-section h2 {
  font-size: 20px;
  font-weight: 600;
  margin: 0 0 20px;
  padding-bottom: 10px;
  border-bottom: 3px solid #3498db;
  position: relative;
}

.appointment-section h2::after {
  content: '';
  position: absolute;
  bottom: -3px;
  left: 0;
  width: 50px;
  height: 3px;
  background: #e74c3c;
}

/* Upcoming Appointments */
.appointment-section:first-of-type h2 {
  color:rgb(255, 255, 255);
  border-bottom-color: #27ae60;
}

#upcomingTable {
  width: 100%;
  border-collapse: collapse;
  background: #f9fcfb;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(39, 174, 96, 0.1);
  margin-top: 15px;
}

#upcomingTable th {
  background: linear-gradient(135deg, #27ae60, #2ecc71);
  color: white;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 15px;
}

#upcomingTable td {
  padding: 15px;
  text-align: left;
  font-size: 14px;
  color: #2c3e50;
  border-bottom: 1px solid #e8f5e9;
  transition: background-color 0.3s ease;
}

#upcomingTable tr:hover td {
  background: #e8f5e9;
}

#upcomingTable tr:last-child td {
  border-bottom: none;
}

/* Past Appointments */
.appointment-section:last-of-type h2 {
  color:rgb(255, 255, 255);
  border-bottom-color: #8e44ad;
}

#pastTable {
  width: 100%;
  border-collapse: collapse;
  background: #f9f8fc;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(142, 68, 173, 0.1);
  margin-top: 15px;
}

#pastTable th {
  background: linear-gradient(135deg, #8e44ad, #9b59b6);
  color: white;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  padding: 15px;
}

#pastTable td {
  padding: 15px;
  text-align: left;
  font-size: 14px;
  color: #2c3e50;
  border-bottom: 1px solid #f3e5f5;
  transition: background-color 0.3s ease;
}

#pastTable tr:hover td {
  background: #f3e5f5;
}

#pastTable tr:last-child td {
  border-bottom: none;
}

.no-appointments {
  color: #7f8c8d;
  font-style: italic;
  font-size: 14px;
  margin: 15px 0;
  text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
  .section-content {
    margin: 10px;
    border-radius: 15px;
  }

  .section-content h1 {
    font-size: 24px;
    padding: 20px;
  }

  .appointment-section {
    margin: 15px;
  }

  .appointment-section h2 {
    font-size: 18px;
  }

  #upcomingTable th, #upcomingTable td,
  #pastTable th, #pastTable td {
    padding: 12px 10px;
    font-size: 13px;
  }
}

@media (max-width: 480px) {
  .section-content h1 {
    font-size: 20px;
  }

  .appointment-section h2 {
    font-size: 16px;
  }

  #upcomingTable th, #upcomingTable td,
  #pastTable th, #pastTable td {
    padding: 10px 6px;
    font-size: 12px;
  }

  #upcomingTable, #pastTable {
    display: block;
    overflow-x: auto;
    white-space: nowrap;
  }
}
  </style>

<div id="temujanji" class="section-content">
  <?php if (isset($_GET['mykid'])): ?>
    <h1>Senarai Temujanji untuk MyKid: <?= htmlspecialchars($_GET['mykid']) ?></h1>
  <?php else: ?>
    <h1>MyKid tidak diberikan.</h1>
  <?php endif; ?>

  <div class="appointment-section">
    <h2>Temujanji Akan Datang</h2>
    <table id="upcomingTable">
      <thead>
        <tr>
          <th>Tarikh</th>
          <th>Masa</th>
          <th>Sebab</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <p id="noUpcoming" class="no-appointments" style="display:none;">Tiada temujanji akan datang.</p>
  </div>

  <div class="appointment-section">
    <h2>Temujanji Lama</h2>
    <table id="pastTable">
      <thead>
        <tr>
          <th><i class="fas fa-calendar"></i> Tarikh</th>
          <th><i class="fas fa-clock"></i> Masa</th>
          <th><i class="fas fa-note-sticky"></i> Sebab</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
    <p id="noPast" class="no-appointments" style="display:none;">Tiada temujanji lama.</p>
  </div>
</div>

<script type="module">

import { db } from "./js/firebase-config.js";
import {
  collection,
  query,
  where,
  getDocs,
} from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

// Get mykid from URL
const urlParams = new URLSearchParams(window.location.search);
const mykid = urlParams.get("mykid");

if (mykid) {
  loadAppointments(mykid);
} else {
  alert("MyKid tidak dijumpai dalam URL.");
}

async function loadAppointments(mykid) {
  const temujanjiRef = collection(db, "appointment");
  const q = query(temujanjiRef, where("mykid", "==", mykid));
  const querySnapshot = await getDocs(q);

  const now = new Date();
  let hasUpcoming = false;
  let hasPast = false;

  querySnapshot.forEach((doc) => {
    const data = doc.data();
    const dateStr = data.date;
    const timeStr = data.slot;
    const reason = data.sebab;

    const dateTime = new Date(`${dateStr} ${timeStr}`);

    const row = `
      <tr>
        <td>${dateStr}</td>
        <td>${timeStr}</td>
        <td>${reason}</td>
      </tr>
    `;

    if (dateTime >= now) {
      document.querySelector("#upcomingTable tbody").innerHTML += row;
      hasUpcoming = true;
    } else {
      document.querySelector("#pastTable tbody").innerHTML += row;
      hasPast = true;
    }
  });

  if (!hasUpcoming) {
    document.getElementById("noUpcoming").style.display = "block";
  }

  if (!hasPast) {
    document.getElementById("noPast").style.display = "block";
  }
}

</script>