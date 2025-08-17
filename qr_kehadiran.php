<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>QR Kehadiran - MyPekaa</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">
  <!-- Fixed CDN link for QR code library -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode/1.5.3/qrcode.min.js"></script>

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
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .qr-container {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
      border: 1px solid rgba(255, 255, 255, 0.2);
      max-width: 600px;
      width: 100%;
      text-align: center;
      position: relative;
    }

    .back-button {
      position: absolute;
      top: 20px;
      left: 20px;
      padding: 8px 16px;
      background: #ef4444;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }

    .back-button:hover {
      background: #dc2626;
    }

    .page-title {
      font-family: 'Montserrat', sans-serif;
      font-size: 24px;
      font-weight: 700;
      color: #2d3748;
      margin-bottom: 20px;
      margin-top: 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .appointment-list {
      margin-bottom: 20px;
    }

    .appointment-card {
      background: white;
      border-radius: 12px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
      border: 1px solid #e2e8f0;
    }

    .appointment-card p {
      color: #64748b;
      font-size: 14px;
      margin: 5px 0;
    }

    .qr-code {
      margin: 15px 0;
      min-height: 300px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .button-group {
      display: flex;
      gap: 12px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-primary {
      background: #10b981;
      color: white;
    }

    .btn-primary:hover {
      background: #059669;
    }

    .print-area {
      background: white;
      padding: 20px;
      text-align: center;
      display: none;
    }

    .error-message {
      color: #ef4444;
      margin-bottom: 20px;
      font-size: 14px;
    }

    @media print {
      .no-print {
        display: none !important;
      }
      .qr-container {
        box-shadow: none;
        border: none;
        padding: 0;
      }
      .appointment-list {
        display: none;
      }
      .print-area {
        display: block !important;
        margin: 0;
        padding: 20px;
        width: 100%;
      }
      canvas {
        width: 300px !important;
        height: 300px !important;
      }
    }

    @media (max-width: 768px) {
      .qr-container {
        padding: 20px;
      }

      .page-title {
        font-size: 20px;
      }

      .back-button {
        top: 15px;
        left: 15px;
        padding: 6px 12px;
        font-size: 12px;
      }
    }

    @media (max-width: 480px) {
      .qr-container {
        padding: 15px;
      }

      .btn {
        padding: 8px 16px;
        font-size: 12px;
      }

      .back-button {
        top: 10px;
        left: 10px;
      }
    }

    .loading {
      color: #64748b;
      font-style: italic;
    }
  </style>
</head>
<body>
  <div class="qr-container">
    <a href="main.php" class="back-button no-print"><i class="fas fa-arrow-left"></i> Back</a>
    <h1 class="page-title">QR Kehadiran</h1>
    <div id="errorMessage" class="error-message no-print" style="display: none;"></div>
    <div class="appointment-list" id="appointmentList">
      <p class="loading">Loading appointments...</p>
    </div>
    <div class="print-area" id="printArea">
      <h2 id="childNamePrint" class="text-lg font-semibold text-gray-800 mb-2"></h2>
      <p id="dateTimePrint" class="text-gray-600 mb-2"></p>
      <p id="clinicPrint" class="text-gray-600 mb-4"></p>
      <div id="qrCodePrint" class="qr-code"></div>
      <p class="text-sm text-gray-500 mt-4">Scan this QR code to mark attendance</p>
    </div>
  </div>

  <script type="module">
    import { db } from "./js/firebase-config.js";
    import { collection, query, where, getDocs, orderBy } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

    const mykid = "<?php echo htmlspecialchars(isset($_GET['mykid']) ? $_GET['mykid'] : ''); ?>";

    function formatDateTime(date, time) {
      try {
        const dt = new Date(`${date} ${time}`);
        return dt.toLocaleString('ms-MY', {
          day: 'numeric',
          month: 'long',
          year: 'numeric',
          hour: 'numeric',
          minute: 'numeric',
          hour12: true
        });
      } catch (e) {
        return `${date} ${time}`;
      }
    }

    async function loadAppointments() {
      const errorMessage = document.getElementById('errorMessage');
      const appointmentList = document.getElementById('appointmentList');
      try {
        if (!mykid) {
          errorMessage.textContent = 'No MyKid provided.';
          errorMessage.style.display = 'block';
          appointmentList.innerHTML = '<p style="color: #ef4444;">No appointments available.</p>';
          return [];
        }

        const childSnapshot = await getDocs(query(
          collection(db, 'birth_child'),
          where('mykid', '==', mykid)
        ));

        if (childSnapshot.empty) {
          errorMessage.textContent = 'No child found for this MyKid.';
          errorMessage.style.display = 'block';
          appointmentList.innerHTML = '<p style="color: #ef4444;">No appointments available.</p>';
          return [];
        }

        const childName = childSnapshot.docs[0].data().namaAnak || 'Unknown Child';

        const now = new Date();
        const today = now.toISOString().split('T')[0];
        const snapshot = await getDocs(query(
          collection(db, 'appointment'),
          where('mykid', '==', mykid),
          where('kehadiran', '!=', 'hadir'),
          where('date', '>=', today),
          orderBy('date', 'asc'),
          orderBy('slot', 'asc')
        ));

        const appointments = snapshot.docs
          .map(doc => ({
            id: doc.data().autoId || doc.id,
            mykid: doc.data().mykid,
            date: doc.data().date,
            slot: doc.data().slot,
            clinicId: doc.data().clinicId || 'Unknown',
            sebab: doc.data().sebab || 'N/A',
            kehadiran: doc.data().kehadiran || 'Belum Hadir',
            childName
          }))
          .filter(appt => {
            const apptDateTime = new Date(`${appt.date} ${appt.slot}`);
            return apptDateTime >= now;
          });

        appointments.sort((a, b) => {
          const dtA = new Date(`${a.date} ${a.slot}`);
          const dtB = new Date(`${b.date} ${b.slot}`);
          return dtA - dtB;
        });

        return appointments;
      } catch (error) {
        console.error('Error loading appointments:', error);
        errorMessage.textContent = 'Error loading appointments: ' + error.message;
        errorMessage.style.display = 'block';
        appointmentList.innerHTML = '<p style="color: #ef4444;">Error loading appointments.</p>';
        return [];
      }
    }

    function generateQRCode(appt, qrCodeDiv) {
      qrCodeDiv.innerHTML = '';
      const canvas = document.createElement('canvas');
      qrCodeDiv.appendChild(canvas);

      try {
        const qrData = JSON.stringify({
          mykid: appt.mykid,
          date: appt.date,
          slot: appt.slot
        });

        QRCode.toCanvas(canvas, qrData, {
          width: 300,
          margin: 2,
          errorCorrectionLevel: 'H'
        }, (error) => {
          if (error) {
            console.error('QR Code generation error:', error);
            qrCodeDiv.innerHTML = '<p style="color: #ef4444;">Error generating QR code</p>';
          }
        });
      } catch (error) {
        console.error('QR Code generation error:', error);
        qrCodeDiv.innerHTML = '<p style="color: #ef4444;">Error generating QR code</p>';
      }
    }

    function displayAppointments(appointments) {
      const appointmentList = document.getElementById('appointmentList');
      appointmentList.innerHTML = '';

      if (appointments.length === 0) {
        appointmentList.innerHTML = '<p style="color: #64748b;">No upcoming appointments found.</p>';
        return;
      }

      appointments.forEach(appt => {
        const apptCard = document.createElement('div');
        apptCard.className = 'appointment-card';
        apptCard.innerHTML = `
          <p><strong>Nama Anak:</strong> ${appt.childName}</p>
          <p><strong>Tarikh & Masa:</strong> ${formatDateTime(appt.date, appt.slot)}</p>
          <p><strong>Klinik:</strong> ${appt.clinicId}</p>
          <p><strong>Sebab:</strong> ${appt.sebab}</p>
          <div class="qr-code" id="qrCode_${appt.id}"></div>
          <div class="button-group no-print">
            <button class="btn btn-primary" onclick="printQR('${appt.id}')">Print QR Code</button>
          </div>
        `;
        appointmentList.appendChild(apptCard);

        // Generate QR code after a short delay to ensure DOM is ready
        setTimeout(() => {
          const qrCodeDiv = document.getElementById(`qrCode_${appt.id}`);
          if (qrCodeDiv) {
            generateQRCode(appt, qrCodeDiv);
          }
        }, 100);
      });
    }

    window.printQR = function(apptId) {
      const appt = appointments.find(a => a.id === apptId);
      if (!appt) {
        console.error('Appointment not found:', apptId);
        return;
      }

      const printArea = document.getElementById('printArea');
      const qrCodePrint = document.getElementById('qrCodePrint');
      document.getElementById('childNamePrint').textContent = appt.childName;
      document.getElementById('dateTimePrint').textContent = formatDateTime(appt.date, appt.slot);
      document.getElementById('clinicPrint').textContent = `Klinik: ${appt.clinicId}`;
      
      qrCodePrint.innerHTML = '';
      generateQRCode(appt, qrCodePrint);
      
      // Wait for QR code to generate before printing
      setTimeout(() => {
        window.print();
      }, 500);
    };

    let appointments = [];

    // Check if QRCode library is loaded
    function checkQRCodeLibrary() {
      return new Promise((resolve) => {
        if (typeof QRCode !== 'undefined') {
          resolve(true);
        } else {
          // Wait a bit more and check again
          setTimeout(() => {
            resolve(typeof QRCode !== 'undefined');
          }, 1000);
        }
      });
    }

    document.addEventListener('DOMContentLoaded', async () => {
      const qrLibLoaded = await checkQRCodeLibrary();
      
      if (!qrLibLoaded) {
        console.error('QRCode library failed to load.');
        document.getElementById('errorMessage').textContent = 'Error: QRCode library not loaded. Please check your internet connection.';
        document.getElementById('errorMessage').style.display = 'block';
        document.getElementById('appointmentList').innerHTML = '<p style="color: #ef4444;">Cannot load QR code generator.</p>';
        return;
      }

      appointments = await loadAppointments();
      console.log('Appointments loaded:', appointments.length);
      displayAppointments(appointments);
    });
  </script>
</body>
</html>