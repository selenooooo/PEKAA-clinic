<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pendaftaran Pengguna PeKAA</title>
  <link rel="icon" href="img/simbol.png" type="image/png">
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
      margin: 20px;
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
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      font-size: 14px;
      font-weight: 600;
      color: #2c3e50;
      margin-bottom: 8px;
    }

    .form-group input {
      padding: 12px 15px;
      border: 2px solid #bdc3c7;
      border-radius: 8px;
      font-size: 14px;
      color: #2c3e50;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-group input:focus {
      border-color: #3498db;
      box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
      outline: none;
    }

    .form-group input::placeholder {
      color: #7f8c8d;
      font-style: italic;
    }

    .form-group .error {
      color: #e74c3c;
      font-size: 12px;
      margin-top: 5px;
      display: none;
    }

    .button-nav {
      text-align: center;
      margin-top: 20px;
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

    /* Responsive Design */
    @media (max-width: 768px) {
      .main-content {
        margin: 15px;
        padding: 20px;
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

      .form-group input {
        padding: 10px 12px;
        font-size: 13px;
      }

      button {
        padding: 10px 25px;
        font-size: 13px;
      }
    }

    @media (max-width: 480px) {
      .main-content {
        margin: 10px;
        padding: 15px;
      }

      .header-container h1 {
        font-size: 24px;
      }

      .form-section h2 {
        font-size: 16px;
      }

      .form-group input {
        padding: 8px 10px;
        font-size: 12px;
      }

      button {
        padding: 8px 20px;
        font-size: 12px;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <button class="back-button" onclick="goBack()">KEMBALI</button>

    <main class="main-content">
      <div class="header-container">
        <h1>Pendaftaran Pengguna PeKAA</h1>
      </div>

      <div class="form-section">
        <h2>Maklumat Pengguna</h2>
        <form id="pekaaRegisterForm">
          <div class="form-grid">
            <div class="form-group">
              <label for="ic">No. Kad Pengenalan (IC)</label>
              <input type="text" id="ic" name="ic" maxlength="12" placeholder="Masukkan IC 12 digit tanpa '-' atau ruang" required />
              <span class="error" id="ic-error"></span>
            </div>
            <div class="form-group">
              <label for="nama">Nama Penuh</label>
              <input type="text" id="nama" name="nama" placeholder="Masukkan nama penuh" required />
              <span class="error" id="nama-error"></span>
            </div>
          </div>
          <div class="button-nav">
            <button type="submit">Daftar</button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script type="module">
    import { db } from "./js/firebase-config.js";
    import { collection, query, where, getDocs, addDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

    // Navigate back to main.php
    window.goBack = function() {
      window.location.href = 'main.php';
    };

    // Check if IC exists in Firestore
    async function checkICExists(ic) {
      if (!ic || ic.length !== 12) return false;
      const q = query(collection(db, "user_parent"), where("ic", "==", ic));
      const querySnapshot = await getDocs(q);
      return !querySnapshot.empty;
    }

    // Validate form inputs
    function validateForm(data) {
      const errors = {};
      if (!data.ic || data.ic.length !== 12 || isNaN(data.ic)) {
        errors.ic = "Sila masukkan IC 12 digit nombor yang sah.";
      }
      if (!data.nama || data.nama.trim().length < 3) {
        errors.nama = "Sila masukkan nama penuh (min 3 aksara).";
      }
      return errors;
    }

    // Display errors
    function displayErrors(errors) {
      const errorFields = ['ic', 'nama'];
      errorFields.forEach(field => {
        const errorElement = document.getElementById(`${field}-error`);
        if (errors[field]) {
          errorElement.textContent = errors[field];
          errorElement.style.display = 'block';
        } else {
          errorElement.textContent = '';
          errorElement.style.display = 'none';
        }
      });
    }

    // Real-time IC validation
    document.getElementById('ic').addEventListener('input', async function() {
      const ic = this.value.trim();
      const icError = document.getElementById('ic-error');
      if (ic.length === 12) {
        try {
          const exists = await checkICExists(ic);
          if (exists) {
            icError.textContent = "IC ini sudah didaftarkan.";
            icError.style.display = 'block';
            document.querySelector('button[type="submit"]').disabled = true;
          } else {
            icError.textContent = '';
            icError.style.display = 'none';
            document.querySelector('button[type="submit"]').disabled = false;
          }
        } catch (error) {
          console.error("Error checking IC:", error);
          icError.textContent = "Ralat semasa menyemak IC.";
          icError.style.display = 'block';
        }
      } else {
        icError.textContent = '';
        icError.style.display = 'none';
        document.querySelector('button[type="submit"]').disabled = false;
      }
    });

    // Form submission handler
    document.getElementById('pekaaRegisterForm').addEventListener('submit', async (event) => {
      event.preventDefault();

      const formData = {
        ic: document.getElementById('ic').value.trim(),
        nama: document.getElementById('nama').value.trim().toUpperCase()
      };

      // Validate form inputs
      const errors = validateForm(formData);
      if (Object.keys(errors).length > 0) {
        displayErrors(errors);
        return;
      }

      try {
        // Check if IC exists
        const icExists = await checkICExists(formData.ic);
        if (icExists) {
          alert("IC ini sudah didaftarkan dalam sistem.");
          return;
        }

        // Save to Firestore
        await addDoc(collection(db, "user_parent"), {
          ic: formData.ic,
          nama: formData.nama,
          timestamp: serverTimestamp()
        });

        alert("Pengguna PeKAA berjaya didaftarkan!");
        document.getElementById('pekaaRegisterForm').reset();
        displayErrors({}); // Clear errors
        document.querySelector('button[type="submit"]').disabled = false;
      } catch (error) {
        console.error("Error registering user:", error);
        alert("Ralat semasa mendaftar pengguna: " + error.message);
      }
    });
  </script>
</body>
</html>