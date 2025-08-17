<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Semakan Maklumat Anak</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="icon" href="img/simbol.png" type="image/png">
  <script type="module" src="fetchChild.js"></script>

  <style>
    body {
      background: #ffffff81;
      margin: 0;
      display: unset;
      justify-content: unset;
      align-items: unset;
    }


    .main-content {
      flex-grow: 1;
      padding: 40px;
      
      overflow-y: auto;
    }

    h1, h2, h3 {
  color: #2d2d5f;
  margin-bottom: 20px;
}

.form-section {
  background: rgb(236, 232, 255);
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  margin-bottom: 30px;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
}

input, select, textarea {
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ccc;
  transition: border 0.3s;
}

input:focus, select:focus, textarea:focus {
  border-color: #4c4cff;
  outline: none;
}

textarea {
  resize: vertical;
  min-height: 60px;
}

.button-nav {
  margin-top: 30px;
  display: flex;
  justify-content: space-between;
}

button {
  background-color: #374294;
  color: white;
  padding: 10px 25px;
  border: none;
  border-radius: 8px;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.2s;
}

button:hover {
  background-color: #2d3480;
}

table {
  width: 100%;
  margin-top: 20px;
  border-collapse: collapse;
}

table th, table td {
  padding: 10px;
  text-align: left;
}

table input {
  width: 100%;
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
}

.form-table {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Two columns */
    gap: 20px;
    max-width: 800px;
    margin: auto;
  }

  .form-group {
    display: flex;
    flex-direction: column;
  }

  .form-group label {
    font-weight: bold;
    margin-bottom: 5px;
  }

  .form-group select,
  .form-group textarea {
    padding: 8px;
    font-size: 1em;
  }

  .form-group.full-width {
    grid-column: span 2; /* Makes the text area span both columns */
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
  }

  th, td {
    border: 1px solid #ccc;
    padding: 0px;
    text-align: left;
  }

  .add-row-btn {
    padding: 6px 12px;
    background-color: #4CAF50;
    color: white;
    font-size: 16px;
    border: none;
    cursor: pointer;
    margin-bottom: 10px;
    border-radius: 4px;
  }

  .add-row-btn:hover {
    background-color: #45a049;
  }

  .radio-row {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.radio-row label {
  display: flex;
  align-items: center;
  gap: 5px;
}

select {
  width: 15ch; /* Adjust depending on expected character count */
}

/* .tahun-table {
  width: 15ch;
} */

#siblingTable {
  width: 70%;
  table-layout: fixed;
  border-collapse: collapse;
}

th.tahun-table, td.tahun-table {
  width: 150px;
}
th.nama-table, td.nama-table {
  width: 350px;
}
th.masalah-table, td.masalah-table {
  width: 350px;
}

#siblingTable input[type="text"], input[type="number"] {
  width: 100%;
  box-sizing: border-box;
  padding: 5px;
  font-size: 14px;
}

#siblingTable button {
  background-color:rgb(211, 68, 68);
}

.form-group input[type="number"] {
  padding: 5px;
  font-size: 20px;
  width: 50%;
}

.mykid-search {
  width: 20%;
}

<style>
  /* Style for disabled form elements */
  #registerForm input:disabled,
  #registerForm select:disabled,
  #registerForm textarea:disabled {
    background-color: #e0e0e0;
    color: #888;
    cursor: not-allowed;
  }

  /* Style for enabled form elements */
  #registerForm input:enabled,
  #registerForm select:enabled,
  #registerForm textarea:enabled {
    background-color: #fff;
    color: #000;
    cursor: auto;
  }


  </style>
</head>
<body>
  <div class="container">
    <div id="navbar-container"></div>
    <script src="navbar/navbar.js"></script>

    <main class="main-content">
      <h1>Semakan Maklumat Anak</h1>
      <form id="registerForm">
        <!-- Inside <form id="registerForm"> -->

    <div class="form-section">
      <h2>Carian Maklumat Anak</h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="search-mykid">Masukkan MyKid Anak (12 digit)</label>
          <input class="mykid-search" type="text" id="search-mykid" maxlength="50" />
        </div>
        </div>
        <div class="form-grid">
          <div class="button-nav">
          <button type="button" onclick="fetchChildProfile(document.getElementById('search-mykid').value)">Cari</button>
          </div>
        </div>
    </div>


<!-- Section 1 -->
<div class="form-section active" id="section1">
    <h2>1. SOSIODEMOGRAFI</h2>
    <div class="form-grid">

    <div class="form-group">
        <label for="nama-anak">Nama Anak</label>
        <input type="text" id="nama-anak">
      </div>
  
      <div class="form-group">
        <label for="ic-anak">Mykid Anak(12 digit)</label>
        <input type="text" maxlength="12" id="ic-anak">
      </div>
  

      <div class="form-group">
        <label for="jantina">Jantina</label>
        <select id="jantina"><option value="" disabled selected>Sila Pilih</option>
        <option>Lelaki</option><option>Perempuan</option></select>
    </div>
    <div class="form-group">
        <label for="etnik">Etnik</label>
        <select id="etnik"><option value="" disabled selected>Sila Pilih</option>
        <option>Melayu</option><option>Cina</option><option>India</option><option>Lain-lain</option></select>
      </div>
  
      <div class="form-group">
      </div>
      <div class="form-group">
      </div>
      <div class="form-group">
      </div>
    </div>
    <br>
      <div class="form-grid"> 
      <div class="form-group">
        <label for="nama-ibu">Nama IBU/Penjaga</label>
        <input type="text" id="nama-ibu">
      </div>
  
      <div class="form-group">
        <label for="ic-ibu">Kad Pengenalan IBU (12 digit)</label>
        <input type="text" maxlength="12" id="ic-ibu">
      </div>
  
      <div class="form-group">
        <label for="nama-bapa">Nama BAPA/Penjaga</label>
        <input type="text" id="nama-bapa">
      </div>
  
      <div class="form-group">
        <label for="ic-bapa">Kad Pengenalan BAPA (12 digit)</label>
        <input type="text" maxlength="12" id="ic-bapa">
      </div>
    </div>
  <br>
    <div class="form-grid">
      <div class="form-group">
        <label for="alamat">Alamat Rumah</label>
        <textarea id="alamat"></textarea>
      </div>
  
      <div class="form-group">
        <label for="poskod">Poskod</label>
        <input type="text" id="poskod">
      </div>
  
      <div class="form-group">
        <label for="bandar">Bandar</label>
        <input type="text" id="bandar">
      </div>
  
      <div class="form-group">
        <label for="telefon">No Telefon</label>
        <input type="text" id="telefon">
      </div>
    </div>
  
    <h3>Maklumat Adik-Beradik</h3>

      <table id="siblingTable">
        <thead>
          <tr>
            <th class="tahun-table">Tahun Lahir</th>
            <th class="nama-table">Nama</th>
            <th class="masalah-table">Masalah Kesihatan</th>
            <!-- <th></th> -->
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="number" name="tahun[]" /></td>
            <td><input type="text" name="nama[]" /></td>
            <td><input type="text" name="masalah[]" /></td>
            <!-- <td><button type="button" onclick="removeRow(this)">Padam</button></td> -->
          </tr>
        </tbody>
      </table>
      <!-- <button type="button" class="add-row-btn" onclick="addSiblingRow()">+ Tambah Baris</button> -->
  </div>
  
  <!-- Section 2 -->
  <div class="form-section" id="section2">
    <h2>2. ANTENATAL IBU</h2>
    <div class="form-grid">
      <div class="form-table">
        <div class="form-group">
          <label for="vdrl">VDRL/TPHA</label>
          <select id="vdrl">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Positif</option>
            <option>Negatif</option>
            <option>Tiada Maklumat</option>
          </select>
        </div>

        <div class="form-group">
          <label for="retroviral">Retroviral</label>
          <select id="retroviral">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Positif</option>
            <option>Negatif</option>
            <option>Tiada Maklumat</option>
          </select>
        </div>

        <div class="form-group">
          <label for="hepatitis">Hepatitis B</label>
          <select id="hepatitis">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Positif</option>
            <option>Negatif</option>
            <option>Tiada Maklumat</option>
          </select>
        </div>

        <div class="form-group">
          <label for="diabetes">Diabetes/GDM</label>
          <select id="diabetes">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Positif</option>
            <option>Negatif</option>
            <option>Tiada Maklumat</option>
          </select>
        </div>

        <div class="form-group">
          <label for="hypertension">Hypertension/PIH</label>
          <select id="hypertension">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Positif</option>
            <option>Negatif</option>
            <option>Tiada Maklumat</option>
          </select>
        </div>

        <div class="form-group">
          <label for="thalassemia">Thalassemia</label>
          <select id="thalassemia">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Positif</option>
            <option>Negatif</option>
            <option>Tiada Maklumat</option>
          </select>
        </div>

        <div class="form-group full-width">
          <label for="lainLain">Lain-lain</label>
          <textarea id="lainLain" rows="3"></textarea>
        </div>
      </div>

      <div class="form-group">
        <label for="kumpulanDarah">Kumpulan Darah Ibu</label>
        <select id="kumpulanDarah">
          <option>A</option>
          <option>B</option>
          <option>AB</option>
          <option>O</option>
        </select>
      </div>

      <div class="form-group">
        <label for="rhesus">Rhesus</label>
        <input type="text" id="rhesus">
      </div>

      <div class="form-group"></div>
    </div>
  </div>

  
    <!-- Section 3 -->
    <div class="form-section" id="section3">
      <h2>3. REKOD KELAHIRAN</h2>
      <div class="form-grid">
        <div class="form-group">
          <label for="tarikhLahir">Tarikh Lahir</label>
          <input type="date" id="tarikhLahir">
        </div>

        <div class="form-group">
          <label for="waktuLahir">Waktu Lahir</label>
          <input type="time" id="waktuLahir">
        </div>

        <div class="form-group">
          <label for="jangkamasaKandungan">Jangkamasa Kandungan (minggu)</label>
          <input type="text" id="jangkamasaKandungan">
        </div>

        <div class="form-group">
          <label for="tempatLahir">Tempat Lahir</label>
          <input type="text" id="tempatLahir">
        </div>
      </div>
      <br>
      <div class="form-grid">
        <div class="form-group">
          <label>Jenis Kelahiran</label>
          <div class="radio-row">
            <label><input type="radio" name="jenisKelahiran" value="normal" id="kelahiranNormal"> Normal</label>
            <label><input type="radio" name="jenisKelahiran" value="breech" id="kelahiranBreech"> Breech</label>
            <label><input type="radio" name="jenisKelahiran" value="forceps" id="kelahiranForceps"> Forceps</label>
            <label><input type="radio" name="jenisKelahiran" value="vacuum" id="kelahiranVacuum"> Vacuum</label>
            <label><input type="radio" name="jenisKelahiran" value="lscs" id="kelahiranLscs"> LSCS</label>
          </div>
        </div>
      </div>
      <br>

      <div class="form-grid">
        <div class="form-group">
          <label for="bilBayi">Bil Bayi</label>
          <select id="bilBayi">
            <option value="" disabled selected>Sila Pilih</option>
            <option>Singleton</option>
            <option>Kembar</option>
            <option>Kembar > 2</option>
          </select>
        </div>

        <div class="form-group">
          <label for="skorApgar">Skor Apgar</label>
          <select id="skorApgar">
            <option value="" disabled selected>Sila Pilih</option>
            <option>1 min</option>
            <option>5 min</option>
            <option>10 min</option>
            <option>20 min</option>
          </select>
        </div>

        <div class="form-group">
          <label>IM Vitamin K diberi</label>
          <div class="radio-row">
            <label><input type="radio" name="vitaminK" value="ya" id="vitaminKYes"> Ya</label>
            <label><input type="radio" name="vitaminK" value="tidak" id="vitaminKNo"> Tidak</label>
          </div>
        </div>

        <div class="form-group"></div>
      </div>

      <br>

      <div class="form-grid">
        <div class="form-group">
          <label for="beratLahir">Berat lahir (kg)</label>
          <input type="number" id="beratLahir">
        </div>

        <div class="form-group">
          <label for="panjangLahir">Panjang (cm)</label>
          <input type="number" id="panjangLahir">
        </div>

        <div class="form-group">
          <label for="lilitanKepala">Lilitan kepala (cm)</label>
          <input type="number" id="lilitanKepala">
        </div>

        <!-- Empty form groups for layout -->
        <div class="form-group"></div>
        <div class="form-group"></div>
        <div class="form-group"></div>
        <div class="form-group"></div>
      </div>

      <div class="form-grid">
        <div class="form-group">
          <label for="komplikasi">Komplikasi (jika ada)</label>
          <textarea id="komplikasi"></textarea>
        </div>
        <div class="form-group"></div>
      </div>

      <div class="form-grid">
        <!-- <div class="button-nav">
          <button type="submit" id="submitChildData">Submit</button>
        </div> -->
      </div>
    </div>

  
      </form>
    </main>
  </div>

  <script>
  // Disable all inputs except the search field on page load
  window.onload = () => {
    toggleFormInputs(true);
  };

  function toggleFormInputs(disabled) {
    const formElements = document.querySelectorAll('#registerForm input, #registerForm select, #registerForm textarea');
    formElements.forEach(el => {
      // Keep search-mykid enabled always
      if (el.id !== 'search-mykid') {
        el.disabled = disabled;
      }
    });
  }

  // This should be called in your fetchChildProfile function after a successful fetch
  function handleSearchSuccess() {
    toggleFormInputs(false); // Enable form inputs
  }

  // Example: modify fetchChildProfile to call handleSearchSuccess on successful search
  function fetchChildProfile(mykid) {
    // simulate fetch
    console.log('Fetching child data for MyKid:', mykid);

    // Simulate a delay for fetch
    setTimeout(() => {
      // Assume fetch is successful here
      alert('Maklumat berjaya dijumpai');
      handleSearchSuccess(); // Enable form
    }, 1000);
  }

  // Make the function global if using inline onclick
  window.fetchChildProfile = fetchChildProfile;
</script>


  
</body>
</html>
