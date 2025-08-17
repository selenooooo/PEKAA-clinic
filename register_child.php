<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Semakan Maklumat Anak</title>
  <link rel="icon" href="img/simbol.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
}

.form-section h2 {
  font-family: 'Montserrat', sans-serif;
  font-size: 20px;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 20px;
  padding-bottom: 10px;
  border-bottom: 3px solid #3498db;
  position: relative;
  text-transform: uppercase;
}

.form-section h2::after {
  content: '';
  position: absolute;
  bottom: -3px;
  left: 0;
  width: 50px;
  height: 3px;
  background: #e74c3c;
}

.form-grid {
  display: grid;
  grid-template-columns: auto 1fr auto 1fr;
  gap: 15px 30px;
  align-items: center;
}

.form-group {
  display: contents;
}

label {
  font-weight: 600;
  font-size: 14px;
  color: #2c3e50;
  white-space: nowrap;
  margin-right: 10px;
}

input,
select,
textarea {
  padding: 12px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  width: 100%;
  box-sizing: border-box;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

input:focus,
select:focus,
textarea:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

input::placeholder,
textarea::placeholder {
  color: #7f8c8d;
  font-style: italic;
}

input[readonly] {
  background: #f8f9fa;
  cursor: not-allowed;
}

textarea {
  resize: vertical;
  min-height: 80px;
  max-height: 200px;
}

input[type="text"],
input[type="tel"],
input[type="number"] {
  text-transform: uppercase;
}

/* Button Styles */
button {
  background: linear-gradient(135deg, #27ae60, #2ecc71);
  color: white;
  padding: 12px 30px;
  border: none;
  border-radius: 25px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 3px 10px rgba(39, 174, 96, 0.3);
  transition: all 0.3s ease;
  margin: 5px;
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

button[type="reset"] {
  background: linear-gradient(135deg, #e74c3c, #c0392b);
  box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3);
}

button[type="reset"]:hover {
  background: linear-gradient(135deg, #c0392b, #e74c3c);
  box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
}

/* Modal Styles */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  overflow: auto;
  padding-top: 100px;
}

.modal-content {
  background: white;
  margin: 0 auto;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
  width: 90%;
  max-width: 400px;
  position: relative;
}

.modal-content h2 {
  font-size: 18px;
  margin-bottom: 15px;
  text-align: center;
}

#search-mykid {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  margin-bottom: 15px;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

#search-mykid:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

.modal-content button {
  padding: 10px 20px;
  font-size: 14px;
  width: 48%;
  margin: 0 1%;
}

#searchButton {
  background: linear-gradient(135deg, #3498db, #2980b9);
}

#searchButton:hover {
  background: linear-gradient(135deg, #2980b9, #3498db);
  box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

#closeButton {
  background: linear-gradient(135deg, #7f8c8d, #95a5a6);
}

#closeButton:hover {
  background: linear-gradient(135deg, #95a5a6, #7f8c8d);
  box-shadow: 0 5px 15px rgba(149, 165, 166, 0.4);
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

  .form-grid {
    grid-template-columns: auto 1fr;
    gap: 10px 20px;
  }

  label,
  input,
  select,
  textarea {
    font-size: 13px;
  }

  button {
    padding: 10px 25px;
    font-size: 14px;
  }

  .modal-content {
    padding: 20px;
    width: 95%;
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

  label,
  input,
  select,
  textarea {
    font-size: 12px;
  }

  button {
    padding: 8px 20px;
    font-size: 12px;
    width: 100%;
    margin: 5px 0;
  }

  .modal-content button {
    width: 100%;
    margin: 5px 0;
  }
}
  </style>
</head>
<body>

    <div id="navbar-container"></div>
    <?php include 'navbar/navbar.php'; ?>

    <main class="main-content">
        <div class="header-container">
          <h1>DAFTAR ANAK</h1>
        </div>

        <!-- <button type="button" id="editButton">Edit</button> -->
          <!-- Modal for MyKid Search -->
          <!-- <div id="search-mykid-container" style="display: none;" class="modal">
            <div class="modal-content">
              <h2>Search MyKid</h2>
              <input type="text" id="search-mykid" placeholder="Enter MyKid..." />
              <button type="button" id="searchButton">Search</button>
              <button type="button" id="closeButton">Close</button>
            </div>
          </div> -->


        <form id="registerForm">
          <!-- SosioDemografi Section -->
          <div class="form-section" id="sosio-demografi">
            <h2>SosioDemografi</h2>
            <div class="form-grid">
              
              <div class="form-group">
                <label for="mykid">MyKid</label>
                <input type="text" id="mykid" name="mykid" inputmode="numeric" pattern="\d{12}" maxlength="12" placeholder="12 digit tanpa '-'" required />
              </div>

              <div class="form-group">
                <label for="nama-anak">Nama Anak</label>
                <input type="text" id="nama-anak" name="nama-anak" placeholder="nama penuh anak"  maxlength="100" required />
              </div>

              <div class="form-group">
                <label for="jantina">Jantina</label>
                <select id="jantina" name="jantina" required>
                  <option value="" disabled selected>Sila Pilih</option>
                  <option value="lelaki">Lelaki</option>
                  <option value="perempuan">Perempuan</option>
                </select>
              </div>

              <div class="form-group">
                <label for="etnik">Etnik</label>
                <select id="etnik" name="etnik" required>
                  <option value="" disabled selected>Sila Pilih</option>
                  <option value="melayu">Melayu</option>
                  <option value="cina">Cina</option>
                  <option value="india">India</option>
                  <option value="orang asli">Orang Asli</option>
                  <option value="sabahan">Sabah</option>
                  <option value="sarawakian">Sarawak</option>
                  <option value="lain-lain">Lain-lain</option>
                </select>
              </div>

              <div class="form-group">
                <label for="nama-ibu">Nama Ibu</label>
                <input type="text" id="nama-ibu" name="nama-ibu" placeholder="nama penuh ibu"  maxlength="100" required />
              </div>

              <div class="form-group">
                <label for="ic-ibu">IC Ibu</label>
                <input type="text" id="ic-ibu" name="ic-ibu" inputmode="numeric" pattern="\d{12}" maxlength="12" placeholder="12 digit tanpa '-'" required />
              </div>

              <div class="form-group">
                <label for="nama-bapa">Nama Bapa</label>
                <input type="text" id="nama-bapa" name="nama-bapa" placeholder="nama penuh bapa"  maxlength="100" />
              </div>

              <div class="form-group">
                <label for="ic-bapa">IC Bapa</label>
                <input type="text" id="ic-bapa" name="ic-bapa" inputmode="numeric" pattern="\d{12}" maxlength="12" placeholder="12 digit tanpa '-'" />
              </div>

              <div class="form-group">
                <label for="alamat">Alamat Rumah</label>
                <textarea id="alamat" name="alamat" rows="3" maxlength="255" required></textarea>
              </div>

              <div class="form-group">
                <label for="no-telefon">No Telefon</label>
                <input type="tel" id="no-telefon" name="no-telefon" inputmode="tel" pattern="\d{10,11}" maxlength="11" placeholder="Contoh: 0123456789" required />
              </div>

            </div>
          </div>


          <!-- Rekod Antenatal Ibu Section -->
          <div class="form-section" id="rekod-antenatal">
            <h2>Rekod Antenatal Ibu</h2>
            <div class="form-grid">
              <div class="form-group">
                <label for="kumpulan-darah">Kumpulan Darah Ibu</label>
                <select id="kumpulan-darah">
                  <option value="" disabled selected>Sila Pilih</option>
                  <option value="A">A</option>
                  <option value="B">B</option>
                  <option value="AB">AB</option>
                  <option value="O">O</option>
                </select>
              </div>
              <div class="form-group">
                <label for="rhesus">Rhesus</label>
                <input type="text" id="rhesus" maxlength="20"/>
              </div>
              <div class="form-group">
                <label for="vdrltpha">VDRL/TPHA</label>
                <select id="vdrltpha">
                    <option value="" disabled selected>Sila Pilih</option>
                    <option value="positif">Positif</option>
                    <option value="negatif">Negatif</option>
                    <option value="tiada-maklumat">Tiada Maklumat</option>
                </select>
                </div>

                <div class="form-group">
                <label for="retroviral">Retroviral</label>
                <select id="retroviral">
                    <option value="" disabled selected>Sila Pilih</option>
                    <option value="positif">Positif</option>
                    <option value="negatif">Negatif</option>
                    <option value="tiada-maklumat">Tiada Maklumat</option>
                </select>
                </div>

                <div class="form-group">
                <label for="hepatitisb">Hepatitis B</label>
                <select id="hepatitisb">
                    <option value="" disabled selected>Sila Pilih</option>
                    <option value="positif">Positif</option>
                    <option value="negatif">Negatif</option>
                    <option value="tiada-maklumat">Tiada Maklumat</option>
                </select>
                </div>

                <div class="form-group">
                <label for="diabetes">Diabetes/GDM</label>
                <select id="diabetes">
                    <option value="" disabled selected>Sila Pilih</option>
                    <option value="positif">Positif</option>
                    <option value="negatif">Negatif</option>
                    <option value="tiada-maklumat">Tiada Maklumat</option>
                </select>
                </div>

                <div class="form-group">
                <label for="hypertension">Hypertension/PIH</label>
                <select id="hypertension">
                <option value="" disabled selected>Sila Pilih</option>
                    <option value="positif">Positif</option>
                    <option value="negatif">Negatif</option>
                    <option value="tiada-maklumat">Tiada Maklumat</option>
                </select>
                </div>

                <div class="form-group">
                <label for="thalassemia">Thalassemia</label>
                <select id="thalassemia">
                <option value="" disabled selected>Sila Pilih</option>
                    <option value="positif">Positif</option>
                    <option value="negatif">Negatif</option>
                    <option value="tiada-maklumat">Tiada Maklumat</option>
                </select>
                </div>

            </div>
          </div>

          <!-- Rekod Kelahiran Section -->
          <div class="form-section" id="rekod-kelahiran">
            <h2>Rekod Kelahiran</h2>
            <div class="form-grid">

              <div class="form-group">
                <label for="tarikh-lahir">Tarikh Lahir</label>
                <input type="date" id="tarikh-lahir" readonly required />
              </div>

              <div class="form-group">
                <label for="waktu-lahir">Waktu Lahir</label>
                <input type="time" id="waktu-lahir" required />
              </div>

              <div class="form-group">
                <label for="jangka-masa-kandungan">Jangka Masa Kandungan (minggu)</label>
                <input type="number" id="jangka-masa-kandungan" min="20" max="45" step="1" placeholder="Contoh: 39" required />
              </div>

              <div class="form-group">
                <label for="tempat-lahir">Tempat Lahir</label>
                <input type="text" id="tempat-lahir" maxlength="100" placeholder="Contoh: Hospital Kuala Lumpur" required />
              </div>

              <div class="form-group">
                <label for="jenis-kelahiran">Jenis Kelahiran</label>
                <select id="jenis-kelahiran" required>
                  <option value="" disabled selected>Sila Pilih</option>
                  <option value="normal">Normal</option>
                  <option value="breech">Breech</option>
                  <option value="forceps">Forceps</option>
                  <option value="vacuum">Vacuum</option>
                  <option value="lscs">LSCS</option>
                </select>
              </div>

              <div class="form-group">
                <label for="komplikasi">Komplikasi</label>
                <textarea id="komplikasi" maxlength="255" placeholder="Jika tiada, biarkan kosong"></textarea>
              </div>

              <div class="form-group">
                <label for="bil-bayi">Bilangan Bayi</label>
                <select id="bil-bayi" required>
                  <option value="" disabled selected>Sila Pilih</option>
                  <option value="singleton">Singleton</option>
                  <option value="kembar">Kembar</option>
                  <option value="kembar-3">Kembar > 2</option>
                </select>
              </div>

              <div class="form-group">
                <label for="skor-apgar">Skor Apgar (min)</label>
                <input type="number" id="skor-apgar" min="0" max="10" step="1" placeholder="0 - 10" required />
              </div>

              <div class="form-group">
                <label for="berat-lahir">Berat Lahir (kg)</label>
                <input type="number" id="berat-lahir" min="0.5" max="7.0" step="0.01" placeholder="Contoh: 3.25" required />
              </div>

              <div class="form-group">
                <label for="panjang">Panjang (cm)</label>
                <input type="number" id="panjang" min="30" max="60" step="0.1" placeholder="Contoh: 50.0" required />
              </div>

              <div class="form-group">
                <label for="liltan-kepala">Lilitan Kepala (cm)</label>
                <input type="number" id="liltan-kepala" min="25" max="45" step="0.1" placeholder="Contoh: 34.5" required />
              </div>

              <div class="form-group">
                <label for="vitamin-k">IM Vitamin K Diberi</label>
                <select id="vitamin-k" required>
                  <option value="" disabled selected>Sila Pilih</option>
                  <option value="ya">Ya</option>
                  <option value="tidak">Tidak</option>
                </select>
              </div>

            </div>

          </div>

          <button type="submit" id="submitChildData">DAFTAR</button>
          <button type="reset">RESET</button>
        </form>
      </main>


<script type="module">
  // Import the Firestore instance and required functions
  import { db } from './js/firebase-config.js'; 
  import { 
    query, 
    collection, 
    where, 
    getDocs, 
    addDoc,
    doc,
    getDoc,
    setDoc,
    serverTimestamp 
  } from 'https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js';

  // Check MyKid existence in Firestore
  async function checkMyKidExists(mykid) {
    if (!mykid || mykid.length !== 12) return false;
    const q = query(collection(db, "birth_child"), where("mykid", "==", mykid));
    const querySnapshot = await getDocs(q);
    return !querySnapshot.empty;
  }

  // Real-time MyKid validation on input
  document.getElementById('mykid').addEventListener('input', async function () {
    const mykid = this.value.trim();
    const mykidStatus = document.createElement('span');
    mykidStatus.id = 'mykid-status';
    mykidStatus.style.marginLeft = '10px';
    mykidStatus.style.fontSize = '14px';

    // Remove any existing status message
    const existingStatus = document.getElementById('mykid-status');
    if (existingStatus) existingStatus.remove();

    // Validate MyKid length and format
    if (mykid.length === 12) {
      try {
        const exists = await checkMyKidExists(mykid);
        if (exists) {
          mykidStatus.textContent = '⚠ MyKid sudah wujud dalam sistem';
          mykidStatus.style.color = '#e53e3e';
          document.getElementById('registerForm').querySelector('button[type="submit"]').disabled = true;
        } else {
          mykidStatus.textContent = '✓ MyKid tersedia';
          mykidStatus.style.color = '#28a745';
          document.getElementById('registerForm').querySelector('button[type="submit"]').disabled = false;
        }
        document.getElementById('mykid').after(mykidStatus);
      } catch (error) {
        console.error("Error checking MyKid:", error);
        mykidStatus.textContent = '❌ Ralat semasa menyemak MyKid';
        mykidStatus.style.color = '#e53e3e';
        document.getElementById('mykid').after(mykidStatus);
      }
    } else if (mykid.length > 12) {
      mykidStatus.textContent = '❌ MyKid mestilah 12 digit';
      mykidStatus.style.color = '#e53e3e';
      document.getElementById('mykid').after(mykidStatus);
      document.getElementById('registerForm').querySelector('button[type="submit"]').disabled = true;
    }

    // Derive date of birth from MyKid (first 6 digits: YYMMDD)
    if (mykid.length >= 6) {
      const yy = mykid.substring(0, 2);
      const mm = mykid.substring(2, 4);
      const dd = mykid.substring(4, 6);

      const currentYear = new Date().getFullYear() % 100;
      const fullYear = parseInt(yy, 10) > currentYear ? 1900 + parseInt(yy, 10) : 2000 + parseInt(yy, 10);

      const dob = `${fullYear}-${mm}-${dd}`;
      const dateInput = document.getElementById('tarikh-lahir');

      // Validate month and day
      const dateValid = !isNaN(Date.parse(dob));
      if (dateValid) {
        dateInput.value = dob;
      } else {
        dateInput.value = '';
        mykidStatus.textContent = '❌ Format MyKid tidak sah';
        mykidStatus.style.color = '#e53e3e';
        if (!document.getElementById('mykid-status')) {
          document.getElementById('mykid').after(mykidStatus);
        }
      }
    }
  });

  // Show the modal when the Edit button is clicked
  document.getElementById('editButton')?.addEventListener('click', function() {
    document.getElementById('search-mykid-container').style.display = 'block';
  });

  // Close the modal when the Close button is clicked
  document.getElementById('closeButton')?.addEventListener('click', function() {
    document.getElementById('search-mykid-container').style.display = 'none';
  });

  // Handle the search functionality
  document.getElementById('searchButton')?.addEventListener('click', async function() {
    const mykid = document.getElementById('search-mykid').value.trim();

    // Validate MyKid length and format
    if (!mykid || mykid.length !== 12) {
      alert("❗ Sila masukkan MyKid 12 digit yang sah.");
      return;
    }

    // Fetch the child profile data
    await fetchChildProfile(mykid);
  });

  async function fetchChildProfile(childId) {
    try {
      const q = query(collection(db, "birth_child"), where("mykid", "==", childId));
      const querySnapshot = await getDocs(q);

      if (!querySnapshot.empty) {
        const docSnap = querySnapshot.docs[0];
        const data = docSnap.data();

        // Populate form fields with fetched data
        document.getElementById("nama-anak").value = data.namaAnak || "N/A";
        document.getElementById("mykid").value = data.mykid || "N/A";
        document.getElementById("jantina").value = data.jantina || "N/A";
        document.getElementById("etnik").value = data.etnik || "N/A";
        document.getElementById("alamat").value = data.alamat || "N/A";
        document.getElementById("no-telefon").value = data.noTelefon || "N/A";
        document.getElementById("nama-ibu").value = data.namaIbu || "N/A";
        document.getElementById("ic-ibu").value = data.icIbu || "N/A";
        document.getElementById("nama-bapa").value = data.namaBapa || "N/A";
        document.getElementById("ic-bapa").value = data.icBapa || "N/A";
        document.getElementById("kumpulan-darah").value = data.kumpulanDarah || "N/A";
        document.getElementById("rhesus").value = data.rhesus || "N/A";
        document.getElementById("vdrltpha").value = data.vdrltpha || "N/A";
        document.getElementById("retroviral").value = data.retroviral || "N/A";
        document.getElementById("hepatitisb").value = data.hepatitisB || "N/A";
        document.getElementById("diabetes").value = data.diabetes || "N/A";
        document.getElementById("hypertension").value = data.hypertension || "N/A";
        document.getElementById("thalassemia").value = data.thalassemia || "N/A";
        document.getElementById("tarikh-lahir").value = data.tarikhLahir || "N/A";
        document.getElementById("waktu-lahir").value = data.waktuLahir || "N/A";
        document.getElementById("jangka-masa-kandungan").value = data.jangkaMasaKandungan || "N/A";
        document.getElementById("tempat-lahir").value = data.tempatLahir || "N/A";
        document.getElementById("jenis-kelahiran").value = data.jenisKelahiran || "N/A";
        document.getElementById("komplikasi").value = data.komplikasi || "N/A";
        document.getElementById("bil-bayi").value = data.bilBayi || "N/A";
        document.getElementById("skor-apgar").value = data.skorApgar || "N/A";
        document.getElementById("berat-lahir").value = data.beratLahir || "N/A";
        document.getElementById("panjang").value = data.panjang || "N/A";
        document.getElementById("liltan-kepala").value = data.liltanKepala || "N/A";
        document.getElementById("vitamin-k").value = data.vitaminK || "N/A";

        // Disable submit button since MyKid exists
        document.getElementById('registerForm').querySelector('button[type="submit"]').disabled = true;
        const mykidStatus = document.createElement('span');
        mykidStatus.id = 'mykid-status';
        mykidStatus.textContent = '⚠ MyKid sudah wujud dalam sistem';
        mykidStatus.style.color = '#e53e3e';
        mykidStatus.style.marginLeft = '10px';
        mykidStatus.style.fontSize = '14px';
        document.getElementById('mykid').after(mykidStatus);

        // Hide the modal after data is loaded
        document.getElementById("search-mykid-container").style.display = "none";
      } else {
        alert("❌ Maklumat tidak dijumpai. Sila semak MyKid.");
      }
    } catch (error) {
      console.error("Error fetching child profile:", error);
      alert("❌ Ralat semasa mendapatkan maklumat: " + error.message);
    }
  }

  // 🔒 Save parent details if not already in Firestore
  async function saveParentIfNotExists(icIbu, namaIbu) {
    if (!icIbu || !namaIbu) return null;

    const parentRef = doc(db, "user_parent", icIbu);
    const parentSnap = await getDoc(parentRef);

    if (!parentSnap.exists()) {
      await setDoc(parentRef, {
        nama: namaIbu,
        ic: icIbu,
        timestamp: serverTimestamp()
      });
      return `Maklumat ibu (${namaIbu}) berjaya disimpan.`;
    } else {
      return `Maklumat ibu dengan IC ${icIbu} sudah wujud dalam sistem.`;
    }
  }

  // 🎯 Register Form Submission
  document.getElementById('registerForm').addEventListener('submit', async (event) => {
    event.preventDefault(); // Prevent form submission

    // Validate required fields
    const requiredFields = [
      'mykid', 'nama-anak', 'jantina', 'etnik', 'nama-ibu', 'ic-ibu',
      'alamat', 'no-telefon', 'tarikh-lahir', 'waktu-lahir',
      'jangka-masa-kandungan', 'tempat-lahir', 'jenis-kelahiran',
      'bil-bayi', 'skor-apgar', 'berat-lahir', 'panjang', 'liltan-kepala', 'vitamin-k'
    ];

    for (const fieldId of requiredFields) {
      const field = document.getElementById(fieldId);
      if (!field.value) {
        alert(`Sila isi semua maklumat yang diperlukan (${fieldId})`);
        field.focus();
        return;
      }
    }

    const mykid = document.getElementById('mykid').value.trim();
    const icIbu = document.getElementById('ic-ibu').value;
    const namaIbu = document.getElementById('nama-ibu').value;

    // Check if MyKid exists before proceeding
    const mykidExists = await checkMyKidExists(mykid);
    if (mykidExists) {
      alert("Maklumat anak dengan MyKid ini sudah wujud dalam sistem.");
      return;
    }

    // ✨ Save parent if not exists & get prompt
    try {
      const parentStatusMessage = await saveParentIfNotExists(icIbu, namaIbu);
      if (parentStatusMessage) {
        console.log(parentStatusMessage); // Log the status message
      }
    } catch (error) {
      console.error("Error saving parent:", error);
      alert("Ralat semasa menyimpan maklumat ibu.");
      return;
    }

    // Collect form data
    const formData = {
      mykid: mykid,
      namaAnak: document.getElementById('nama-anak').value,
      jantina: document.getElementById('jantina').value,
      etnik: document.getElementById('etnik').value,
      namaIbu: namaIbu,
      icIbu: icIbu,
      namaBapa: document.getElementById('nama-bapa').value || null,
      icBapa: document.getElementById('ic-bapa').value || null,
      alamat: document.getElementById('alamat').value,
      noTelefon: document.getElementById('no-telefon').value,
      kumpulanDarah: document.getElementById('kumpulan-darah').value || null,
      rhesus: document.getElementById('rhesus').value || null,
      vdrltpha: document.getElementById('vdrltpha').value || null,
      retroviral: document.getElementById('retroviral').value || null,
      hepatitisB: document.getElementById('hepatitisb').value || null,
      diabetes: document.getElementById('diabetes').value || null,
      hypertension: document.getElementById('hypertension').value || null,
      thalassemia: document.getElementById('thalassemia').value || null,
      tarikhLahir: document.getElementById('tarikh-lahir').value,
      waktuLahir: document.getElementById('waktu-lahir').value,
      jangkaMasaKandungan: document.getElementById('jangka-masa-kandungan').value,
      tempatLahir: document.getElementById('tempat-lahir').value,
      jenisKelahiran: document.getElementById('jenis-kelahiran').value,
      komplikasi: document.getElementById('komplikasi').value || null,
      bilBayi: document.getElementById('bil-bayi').value,
      skorApgar: document.getElementById('skor-apgar').value,
      beratLahir: parseFloat(document.getElementById('berat-lahir').value),
      panjang: parseFloat(document.getElementById('panjang').value),
      liltanKepala: parseFloat(document.getElementById('liltan-kepala').value),
      vitaminK: document.getElementById('vitamin-k').value,
      timestamp: serverTimestamp()
    };

    try {
      // Save child data
      await addDoc(collection(db, "birth_child"), formData);
      alert("Maklumat anak berjaya didaftarkan.");
      document.getElementById('registerForm').reset();
      // Reset MyKid status and submit button
      const mykidStatus = document.getElementById('mykid-status');
      if (mykidStatus) mykidStatus.remove();
      document.getElementById('registerForm').querySelector('button[type="submit"]').disabled = false;
    } catch (error) {
      console.error("Error adding document: ", error);
      alert("Ralat semasa mendaftar maklumat: " + error.message);
    }
  });

  document.getElementById('tarikh-lahir').readOnly = true;
</script>
  
</body>
</html>
