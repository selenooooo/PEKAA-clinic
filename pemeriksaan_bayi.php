<style>

.section-content h2 {
  background: linear-gradient(135deg, #34495e, #2c3e50);
  color: white;
  padding: 25px 30px;
  margin: 0;
  font-size: 28px;
  font-weight: 600;
  text-align: center;
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.month-tabs {
  display: flex;
  overflow-x: auto;
  margin: 20px 30px;
  border-bottom: 3px solid #3498db;
  position: relative;
}

.month-tab {
  padding: 12px 25px;
  cursor: pointer;
  background: #ecf0f1;
  border: none;
  border-radius: 12px 12px 0 0;
  margin-right: 8px;
  font-weight: 600;
  font-size: 14px;
  text-transform: uppercase;
  color: #2c3e50;
  transition: all 0.3s ease;
}

.month-tab:hover {
  background: #dfe6e9;
  transform: translateY(-2px);
}

.month-tab.active {
  background: linear-gradient(135deg, #3498db, #2980b9);
  color: white;
  box-shadow: 0 3px 10px rgba(52, 152, 219, 0.3);
}

.form-section {
  background: white;
  padding: 30px;
  margin: 20px 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.section-title {
  font-size: 20px;
  font-weight: 600;
  color: #2c3e50;
  margin: 30px 0 20px;
  padding-bottom: 10px;
  border-bottom: 3px solid #3498db;
  position: relative;
}

.section-title::after {
  content: '';
  position: absolute;
  bottom: -3px;
  left: 0;
  width: 50px;
  height: 3px;
  background: #e74c3c;
}

.form-row {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  margin-bottom: 20px;
  align-items: flex-start;
}

.form-label {
  flex: 1 1 220px;
  font-weight: 600;
  font-size: 17px;
  color: #2c3e50;
  min-width: 200px;
}

.form-inputs {
  flex: 2;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.form-row input,
.form-row select,
.form-row textarea {
  padding: 10px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  background: white;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
  flex: 1;
  min-width: 150px;
}

.form-row input:focus,
.form-row select:focus,
.form-row textarea:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

.form-row input:disabled,
.form-row select:disabled,
.form-row textarea:disabled {
  background: #f8f9fa;
  cursor: not-allowed;
}

.full-width {
  width: 100%;
}

textarea.full-width {
  resize: vertical;
  min-height: 80px;
}

.month-dropdown {
  margin: 20px 30px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.month-dropdown label {
  font-weight: 600;
  font-size: 14px;
  color: #2c3e50;
}

#monthSelect {
  padding: 10px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  background: white;
  cursor: pointer;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

#monthSelect:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

.save-btn {
  background: linear-gradient(135deg, #27ae60, #2ecc71);
  color: white;
  padding: 10px 20px;
  font-size: 14px;
  font-weight: 600;
  border: none;
  border-radius: 25px;
  cursor: pointer;
  box-shadow: 0 3px 10px rgba(39, 174, 96, 0.3);
  transition: all 0.3s ease;
}

.save-btn:hover {
  background: linear-gradient(135deg, #2ecc71, #27ae60);
  box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
  transform: translateY(-2px);
}

.save-btn:active {
  transform: translateY(0);
  box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
}

.edit-btn {
  background: linear-gradient(135deg, #3498db, #2980b9);
  color: white;
  padding: 10px 20px;
  font-size: 14px;
  font-weight: 600;
  border: none;
  border-radius: 25px;
  cursor: pointer;
  box-shadow: 0 3px 10px rgba(52, 152, 219, 0.3);
  transition: all 0.3s ease;
}

.edit-btn:hover {
  background: linear-gradient(135deg, #2980b9, #3498db);
  box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
  transform: translateY(-2px);
}

.edit-btn:active {
  transform: translateY(0);
  box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
}

.cancel-btn {
  background: linear-gradient(135deg, #e74c3c, #c0392b);
  color: white;
  padding: 10px 20px;
  font-size: 14px;
  font-weight: 600;
  border: none;
  border-radius: 25px;
  cursor: pointer;
  box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3);
  transition: all 0.3s ease;
}

.cancel-btn:hover {
  background: linear-gradient(135deg, #c0392b, #e74c3c);
  box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
  transform: translateY(-2px);
}

.cancel-btn:active {
  transform: translateY(0);
  box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
}

.table-container {
  overflow-x: auto;
  margin: 20px 0;
}

.physical-check-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.physical-check-table td {
  padding: 15px;
  border-bottom: 1px solid #ecf0f1;
  vertical-align: top;
  font-size: 14px;
  color: #2c3e50;
  transition: background-color 0.3s ease;
}

.physical-check-table tr:hover td {
  background: #f8f9fa;
}

.physical-check-table tr:last-child td {
  border-bottom: none;
}

.physical-check-table label {
  font-weight: 600;
  margin-bottom: 8px;
  display: block;
  color: #2c3e50;
}

.physical-check-table select {
  width: 100%;
  padding: 10px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  background: white;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.physical-check-table select:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

.rujukan-section {
  margin-top: 20px;
}

ul {
  margin: 20px 0;
  padding-left: 30px;
  color: #2c3e50;
}

ul li {
  margin-bottom: 10px;
  font-size: 14px;
}

/* Responsive Design */
@media (max-width: 768px) {
  .section-content {
    margin: 10px;
    border-radius: 15px;
  }

  .section-content h2 {
    font-size: 24px;
    padding: 20px;
  }

  .month-tabs {
    margin: 15px;
  }

  .month-tab {
    padding: 10px 20px;
    font-size: 13px;
  }

  .form-section {
    margin: 15px;
    padding: 20px;
  }

  .form-row {
    flex-direction: column;
  }

  .form-label {
    width: 100%;
    min-width: auto;
  }

  .form-inputs {
    flex-direction: column;
  }

  .form-row input,
  .form-row select,
  .form-row textarea {
    min-width: auto;
  }

  .month-dropdown {
    margin: 15px;
  }

  .save-btn,
  .edit-btn,
  .cancel-btn {
    padding: 8px 16px;
    font-size: 13px;
  }

  .physical-check-table td {
    padding: 12px 10px;
    font-size: 13px;
  }
}

@media (max-width: 480px) {
  .section-content h2 {
    font-size: 20px;
  }

  .month-tab {
    padding: 8px 15px;
    font-size: 12px;
  }

  .section-title {
    font-size: 18px;
  }

  .form-row input,
  .form-row select,
  .form-row textarea {
    font-size: 12px;
    padding: 8px 12px;
  }

  .month-dropdown label {
    font-size: 13px;
  }

  .month-dropdown select {
    font-size: 13px;
    padding: 8px 12px;
  }

  .save-btn,
  .edit-btn,
  .cancel-btn {
    padding: 6px 12px;
    font-size: 12px;
  }

  .physical-check-table td {
    padding: 10px 6px;
    font-size: 12px;
  }
}
</style>

<div id="pemeriksaan" class="section-content">
  <h2>PEMERIKSAAN BAYI</h2>

    <div class="month-dropdown">
      <label for="monthSelect">Pilih Bulan:</label>
      <select id="monthSelect">
        <option value="">-- Pilih Bulan --</option>
        <option value="1">Bulan 1</option>
        <option value="2">Bulan 2</option>
        <option value="3">Bulan 3</option>
        <option value="5">Bulan 5</option>
        <option value="9">Bulan 9</option>
        <option value="12">Bulan 12</option>
        <option value="18">Bulan 18</option>
      </select>
    </div>


  <div class="form-section month-form" id="month-placeholder">
    <p>Sila pilih bulan untuk memulakan pemeriksaan bayi.</p>
  </div>

  <div class="form-section month-form" id="month-1">

  <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth1" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
  </div>

    <?php include 'borang_pemeriksaan_bayi.php' ?>

    <div class="section-title">Tanda Vital</div>

<div class="form-row">
  <div class="form-label">Suhu Badan (°C)</div>
  <input type="text" placeholder="Contoh: 36.5" name="suhu" maxlength="5">
</div>

<div class="form-row">
  <div class="form-label">Kadar Respiratori (nafas/min)</div>
  <input type="text" name="respiratori" maxlength="3">
</div>

<div class="form-row">
  <div class="form-label">Kadar Denyutan Jantung (degupan/min)</div>
  <input type="text" name="denyut" maxlength="3">
</div>

<div class="section-title">Pemeriksaan Fizikal Terperinci</div>
<div class="table-container">
  <table class="physical-check-table">
    <tbody>
      <tr>
        <td>
          <label>General Condition</label><br>
          <select name="general">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Ears</label><br>
          <select name="ears">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>
          <label>Eyes (including red reflex)</label><br>
          <select name="eyes">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Chest</label><br>
          <select name="chest">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>
          <label>Respiration</label><br>
          <select name="respiration">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Heart</label><br>
          <select name="heart">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>
          <label>Abdomen</label><br>
          <select name="abdomen">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Spine</label><br>
          <select name="spine">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>
          <label>Anus</label><br>
          <select name="anus">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Genitalia</label><br>
          <select name="genitalia">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>
          <label>Hips (incl femoral pulse)</label><br>
          <select name="hips">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Hands</label><br>
          <select name="hands">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>
          <label>Feet</label><br>
          <select name="feet">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
        <td>
          <label>Moro Reflex</label><br>
          <select name="moro_reflex">
            <option value="">-- Pilih --</option>
            <option value="Normal">Normal</option>
            <option value="Luar Biasa">Luar Biasa</option>
          </select>
        </td>
      </tr>
    </tbody>
  </table>
</div>
<br>
<button id="saveMonth1" class="save-btn">Simpan</button>
<button type="button" class="edit-btn" id="editMonth1" style="display: none;">Edit</button>
<button class="cancel-btn" id="cancelEditMonth1" style="display: none;">Batal</button>
</div>
  

    <!-- month 2------------------------------------------------------------------------------------------------------------------------------------- -->
    <div class="form-section month-form" id="month-2">

    <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth2" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
    </div>

    <?php include 'borang_pemeriksaan_bayi.php' ?>

      <div class="form-row">
        <button class="save-btn" id="saveMonth2">Simpan</button>
        <button type="button" class="edit-btn" id="editMonth2" style="display:none;">Edit</button>
        <button class="cancel-btn" id="cancelEditMonth2" style="display:none;">Batal</button>
      </div>
    </div>

     <!-- month 3&4------------------------------------------------------------------------------------------------------------------------------------ -->
  <div class="form-section month-form" id="month-3">
  <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth3" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
  </div>

    <?php include 'borang_pemeriksaan_bayi.php' ?>

        <div class="section-title">Perkembangan</div>

    <div class="form-row">
      <div class="form-label">1. Leher bayi tegak apabila didukung?</div>
      <div class="form-inputs">
        <select name="perkembangan1">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">2. Bayi menggerakkan semua anggota dengan baik?</div>
      <div class="form-inputs">
        <select name="perkembangan2">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">3. Bayi berkukur atau mengekek? <br><small>(cooing / squealing)</small></div>
      <div class="form-inputs">
        <select name="perkembangan3">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">4. Bayi terkejut pada bunyi kuat?</div>
      <div class="form-inputs">
        <select name="perkembangan4">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">5. Bayi membalas dengan senyuman?</div>
      <div class="form-inputs">
        <select name="perkembangan5">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">6. Bayi memandang muka anda?</div>
      <div class="form-inputs">
        <select name="perkembangan6">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="rujukan-section" style="display: none; margin-top: 20px;">
      <div class="section-title">Bimbingan Awal & Rujukan</div>

      <div class="form-row">
        <div class="form-label">Rujuk <em>Pegawai Perubatan / FMS / Pakar Pediatrik</em></div>
      </div>

      <div class="form-row">
        <div class="form-label">Tarikh Temujanji</div>
        <input name="temujanji" type="date">
      </div>

      <div class="form-row">
        <div class="form-label">Tempat Rujukan</div>
        <input name="tempat" type="text" placeholder="Contoh: Klinik Kesihatan XXX" class="full-width">
      </div>

      <div class="form-row">
        <div class="form-label">Tujuan Rujukan</div>
        <textarea name="tujuan" class="full-width" placeholder="Contoh: Penilaian perkembangan lewat"></textarea>
      </div>
    </div>

      <div class="form-row">
        <button class="save-btn" id="saveMonth3">Simpan</button>
        <button type="button" class="edit-btn" id="editMonth3" style="display:none;">Edit</button>
        <button class="cancel-btn" id="cancelEditMonth3" style="display:none;">Batal</button>
      </div>

  </div>

  <!-- month 5&6------------------------------------------------------------------------------------------------------------------------------------ -->
  <div class="form-section month-form" id="month-5">
  <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth5" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
  </div>
    <?php include 'borang_pemeriksaan_bayi.php' ?>

    
    <div class="section-title">Perkembangan</div>

    <div class="form-row">
      <div class="form-label">1. Bayi boleh mengawal kepalanya ketika ditarik dari keadaan baring ke duduk</div>
      <div class="form-inputs">
        <select name="perkembangan1">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">2. Bayi boleh meniarap dan menelentang</div>
      <div class="form-inputs">
        <select name="perkembangan2">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">3. Bayi boleh menggengam objek</small></div>
      <div class="form-inputs">
        <select name="perkembangan3">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">4. Mata bayi mengikut pergerakan objek</div>
      <div class="form-inputs">
        <select name="perkembangan4">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">5. Bayi bertindakbalas kepada bunyi</div>
      <div class="form-inputs">
        <select name="perkembangan5">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="rujukan-section" style="display: none; margin-top: 20px;">
      <div class="section-title">Bimbingan Awal & Rujukan</div>

      <div class="form-row">
        <div class="form-label">Rujuk <em>Pegawai Perubatan / FMS / Pakar Pediatrik</em></div>
      </div>

      <div class="form-row">
        <div class="form-label">Tarikh Temujanji</div>
        <input type="date">
      </div>

      <div class="form-row">
        <div class="form-label">Tempat Rujukan</div>
        <input type="text" placeholder="Contoh: Klinik Kesihatan XXX" class="full-width">
      </div>

      <div class="form-row">
        <div class="form-label">Tujuan Rujukan</div>
        <textarea class="full-width" placeholder="Contoh: Penilaian perkembangan lewat"></textarea>
      </div>
    </div>

      <div class="form-row">
        <button class="save-btn" id="saveMonth5">Simpan</button>
        <button type="button" class="edit-btn" id="editMonth5" style="display:none;">Edit</button>
        <button class="cancel-btn" id="cancelEditMonth5" style="display:none;">Batal</button>
      </div>
  </div>

    <!-- month 9&10------------------------------------------------------------------------------------------------------------------------------------ -->
  <div class="form-section month-form" id="month-9">
  <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth9" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
  </div>
    <?php include 'borang_pemeriksaan_bayi.php' ?>

            <div class="section-title">Perkembangan</div>

    <div class="form-row">
      <div class="form-label">1. Bayi duduk tanpa bantuan.</div>
      <div class="form-inputs">
        <select name="perkembangan1">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">2. Bayi memindahkan objek dari satu tangan ke tangan yang lain.</div>
      <div class="form-inputs">
        <select name="perkembangan2">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">3. Bayi meniru sebutan...ma-ma…ba-ba… da-da</small></div>
      <div class="form-inputs">
        <select name="perkembangan3">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">4. Menentukan arah datangnya bunyi dengan tepat?</div>
      <div class="form-inputs">
        <select name="perkembangan4">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="rujukan-section" style="display: none; margin-top: 20px;">
      <div class="section-title">Bimbingan Awal & Rujukan</div>

      <div class="form-row">
        <div class="form-label">Rujuk <em>Pegawai Perubatan / FMS / Pakar Pediatrik</em></div>
      </div>

      <div class="form-row">
        <div class="form-label">Tarikh Temujanji</div>
        <input type="date">
      </div>

      <div class="form-row">
        <div class="form-label">Tempat Rujukan</div>
        <input type="text" placeholder="Contoh: Klinik Kesihatan XXX" class="full-width">
      </div>

      <div class="form-row">
        <div class="form-label">Tujuan Rujukan</div>
        <textarea class="full-width" placeholder="Contoh: Penilaian perkembangan lewat"></textarea>
      </div>
    </div>

      <div class="form-row">
        <button class="save-btn" id="saveMonth9">Simpan</button>
        <button class="edit-btn" id="editMonth9" style="display:none;">Edit</button>
        <button class="cancel-btn" id="cancelEditMonth9" style="display:none;">Batal</button>
      </div>
  </div>

      <!-- month 12&15------------------------------------------------------------------------------------------------------------------------------------ -->
  <div class="form-section month-form" id="month-12">
  <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth12" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
  </div>
    <?php include 'borang_pemeriksaan_bayi.php' ?>

    <div class="section-title">Perkembangan</div>

    <div class="form-row">
      <div class="form-label">1. Bayi berdiri tanpa bantuan.</div>
      <div class="form-inputs">
        <select name="perkembangan1">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">2. Bayi mengambil benda kecil dengan menggunakan ibu jari dan telunjuk. (thumb & index finger grasp)</div>
      <div class="form-inputs">
        <select name="perkembangan2">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">3. Bayi mengetuk 2 objek satu sama lain.</div>
      <div class="form-inputs">
        <select name="perkembangan3">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">4. Bayi menyebut da-da/ma-ma tanpa makna.</div>
      <div class="form-inputs">
        <select name="perkembangan4">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">5. Bayi boleh bermain tepuk amai-amai atau melambai tangan.</div>
      <div class="form-inputs">
        <select name="perkembangan5">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="rujukan-section" style="display: none; margin-top: 20px;">
      <div class="section-title">Bimbingan Awal & Rujukan</div>

      <div class="form-row">
        <div class="form-label">Rujuk <em>Pegawai Perubatan / FMS / Pakar Pediatrik</em></div>
      </div>

      <div class="form-row">
        <div class="form-label">Tarikh Temujanji</div>
        <input type="date">
      </div>

      <div class="form-row">
        <div class="form-label">Tempat Rujukan</div>
        <input type="text" placeholder="Contoh: Klinik Kesihatan XXX" class="full-width">
      </div>

      <div class="form-row">
        <div class="form-label">Tujuan Rujukan</div>
        <textarea class="full-width" placeholder="Contoh: Penilaian perkembangan lewat"></textarea>
      </div>
    </div>

      <div class="form-row">
        <button class="save-btn" id="saveMonth12">Simpan</button>
        <button class="edit-btn" id="editMonth12" style="display:none;">Edit</button>
        <button class="cancel-btn" id="cancelEditMonth12" style="display:none;">Batal</button>
      </div>    
  </div>


    <!-- month 18&21------------------------------------------------------------------------------------------------------------------------------------ -->
  <div class="form-section month-form" id="month-18">
  <div class="form-row">
      <div class="form-label">Tarikh Lawatan</div>
      <input type="date" name="visit_date">
      <div id="lastEditedMonth18" style="font-size: 0.9em; color: gray; margin-top: 8px;"></div>
  </div>
    <?php include 'borang_pemeriksaan_bayi.php' ?>

    <div class="section-title">Perkembangan</div>

    <div class="form-row">
      <div class="form-label">1. Bayi berjalan sendiri.</div>
      <div class="form-inputs">
        <select name="perkembangan1">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">2. Bayi menconteng.</div>
      <div class="form-inputs">
        <select name="perkembangan2">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">3. Bayi menyebut sekurang-kurangnya tiga perkataan yang bermakna.</div>
      <div class="form-inputs">
        <select name="perkembangan3">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">4. Bayi mengikut arahan yang mudah.</div>
      <div class="form-inputs">
        <select name="perkembangan4">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="form-row">
      <div class="form-label">5. Lulus saringan M-CHAT (rujuk Jadual M-CHAT).</div>
      <div class="form-inputs">
        <select name="perkembangan5">
          <option value="">-- Pilih --</option>
          <option value="Ya">Ya</option>
          <option value="Tidak">Tidak</option>
        </select>
      </div>
    </div>

    <div class="rujukan-section" style="display: none; margin-top: 20px;">
      <div class="section-title">Bimbingan Awal & Rujukan</div>

      <div class="form-row">
        <div class="form-label">Rujuk <em>Pegawai Perubatan / FMS / Pakar Pediatrik</em></div>
      </div>

      <div class="form-row">
        <div class="form-label">Tarikh Temujanji</div>
        <input type="date">
      </div>

      <div class="form-row">
        <div class="form-label">Tempat Rujukan</div>
        <input type="text" placeholder="Contoh: Klinik Kesihatan XXX" class="full-width">
      </div>

      <div class="form-row">
        <div class="form-label">Tujuan Rujukan</div>
        <textarea class="full-width" placeholder="Contoh: Penilaian perkembangan lewat"></textarea>
      </div>
    </div>

    <div class="section-title">Perkara yang perlu diambil perhatian</div>
  <ul style="margin-left: 20px;">
    <li>Beri perhatian kepada perkara yang membimbangkan ibubapa jika ada</li>
    <li>Semak tumbesaran anak (normal/kurang berat badan/lebih berat badan)</li>
    <li>Pemeriksaan fizikal yang lengkap</li>
  </ul>

  <div class="section-title">Pemeriksaan Fizikal</div>
  <div class="table-container">
    <table class="physical-check-table">
      <tbody>
        <tr>
          <td>
            <label>General Condition</label>
            <select name="general">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Appearance</label>
            <select name="appear">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>
            <label>Skin</label>
            <select name="skin">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Ears (hearing/wax)</label>
            <select name="hearing">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>
            <label>Eyes (including red light reflex)</label>
            <select name="eyes">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Respiration</label>
            <select name="respi">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>
            <label>Heart</label>
            <select name="heart">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Abdomen</label>
            <select name="abdomen">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>
            <label>Spine</label>
            <select name="spine">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Upper limb</label>
            <select name="ulimb">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>
            <label>Lower limb</label>
            <select name="Llimb">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Gait</label>
            <select name="gait">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
        </tr>
        <tr>
          <td>
            <label>Genitalia</label>
            <select name="genitalia">
              <option value="">-- Pilih --</option>
              <option value="Normal">Normal</option>
              <option value="Abnormal">Abnormal</option>
            </select>
          </td>
          <td>
            <label>Development</label>
            <div style="margin-top: 5px;">
              <label>i. Gross motor</label>
              <select name="gmotor" style="margin-bottom: 6px;">
                <option value="">-- Pilih --</option>
                <option value="Normal">Normal</option>
                <option value="Abnormal">Abnormal</option>
              </select>
              <label>ii. Fine motor</label>
              <select name="fmotor" style="margin-bottom: 6px;">
                <option value="">-- Pilih --</option>
                <option value="Normal">Normal</option>
                <option value="Abnormal">Abnormal</option>
              </select>
              <label>iii. Speech</label>
              <select name="speech" style="margin-bottom: 6px;">
                <option value="">-- Pilih --</option>
                <option value="Normal">Normal</option>
                <option value="Abnormal">Abnormal</option>
              </select>
              <label>iv. Psychosocial</label>
              <select name="psycho" style="margin-bottom: 6px;">
                <option value="">-- Pilih --</option>
                <option value="Normal">Normal</option>
                <option value="Abnormal">Abnormal</option>
              </select>
              <label>v. Cognitive</label>
              <select name="cognitive" >
                <option value="">-- Pilih --</option>
                <option value="Normal">Normal</option>
                <option value="Abnormal">Abnormal</option>
              </select>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

    <div class="section-title" style="margin-top: 20px;"></div>

      <div class="form-row">
        <button class="save-btn" id="saveMonth18">Simpan</button>
        <button class="edit-btn" id="editMonth18" style="display:none;">Edit</button>
        <button class="cancel-btn" id="cancelEditMonth18" style="display:none;">Batal</button>
      </div>
  </div>

</div>



<script type="module">
import { db } from "./js/firebase-config.js";
import { getFirestore, collection, setDoc, doc, getDoc, addDoc, query, where, getDocs, updateDoc, serverTimestamp} from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

// Get mykid from URL params
const urlParams = new URLSearchParams(window.location.search);
const mykid = urlParams.get("mykid");
let currentMonth = null; // Declare it globally if you want to access it elsewhere

function toggleRujukan(show) {
    const details = document.querySelector('.rujukan_details');
    if (show) {
      details.style.display = 'block';
    } else {
      details.style.display = 'none';
    }
  }

  // Add this to your existing JavaScript module
document.addEventListener('DOMContentLoaded', () => {
  // Set up event delegation for rujukan radio buttons
  document.addEventListener('change', (e) => {
    if (e.target.name === 'rujukan') {
      const details = document.querySelector('.rujukan_details');
      if (details) {
        if (e.target.value === 'ya') {
          details.style.display = 'block';
        } else {
          details.style.display = 'none';
        }
      }
    }
  });
});


// Enhanced version with debugging
function initPemeriksaanBayi() {
  console.log("Initializing Pemeriksaan Bayi");
  
  // Hide all month forms and show the placeholder
  document.querySelectorAll('.month-form').forEach(section => {
    section.style.display = 'none';
    console.log("Hiding section:", section.id);
  });

  const placeholder = document.getElementById('month-placeholder');
  if (placeholder) {
    placeholder.style.display = 'block';
    console.log("Showing placeholder");
  }

  const monthSelect = document.getElementById('monthSelect');
  if (monthSelect) {
    // Reset dropdown to default
    monthSelect.value = "";
    console.log("Reset dropdown");

    // Set up change listener for the dropdown
    monthSelect.addEventListener('change', () => {
      currentMonth = monthSelect.value;
      console.log("Selected month:", currentMonth);

      // Hide all forms
      document.querySelectorAll('.month-form').forEach(section => {
        section.style.display = 'none';
      });

      // Hide placeholder
      if (placeholder) placeholder.style.display = 'none';

      // Show the selected form if a valid month is chosen
      if (currentMonth) {
        const selectedSection = document.getElementById('month-' + currentMonth);
        console.log("Looking for section:", 'month-' + currentMonth);
        console.log("Found section:", selectedSection);
        
        if (selectedSection) {
          selectedSection.style.display = 'block';
          console.log("Showing section for month:", currentMonth);
          // refreshMonthTab(currentMonth);
        } else {
          console.log("Section not found for month:", currentMonth);
          // If no valid month, re-show placeholder
          if (placeholder) placeholder.style.display = 'block';
        }
      } else {
        // If no month selected, show placeholder
        if (placeholder) placeholder.style.display = 'block';
      }
    });
  } else {
    console.log("monthSelect element not found");
  }
}

// Add this function to check what month sections exist
function debugMonthSections() {
  console.log("Available month sections:");
  document.querySelectorAll('.month-form').forEach(section => {
    console.log("- Section ID:", section.id);
  });
  
  console.log("Available dropdown options:");
  document.querySelectorAll('#monthSelect option').forEach(option => {
    if (option.value) {
      console.log("- Option value:", option.value, "Text:", option.textContent);
    }
  });
}

// Call this function to debug
document.addEventListener('DOMContentLoaded', () => {
  debugMonthSections();
  
  document.querySelectorAll('#menu-list li').forEach(menuItem => {
    menuItem.addEventListener('click', () => {
      const targetSection = menuItem.getAttribute('data-section');
      if (targetSection === 'pemeriksaan') {
        initPemeriksaanBayi();
      }
    });
  });
});


  // save data -------------------------------------------------------------------------------------------------------------------
function getValue(form, name) {
  const el = form.querySelector(`[name="${name}"]`);
  return el ? el.value.trim() || null : null;
}


function setupMonthForm(month) {
  const form = document.querySelector(`#month-${month}`);
  const saveBtn = document.getElementById(`saveMonth${month}`);
  const editBtn = document.getElementById(`editMonth${month}`);
  const cancelBtn = document.getElementById(`cancelEditMonth${month}`);
  const lastEditedEl = document.getElementById(`lastEditedMonth${month}`);

  let originalData = {};
  let currentDocId = null;
  let jantina = null;


  // Save -------------------------------------------------------------------------------------------------------------------
  saveBtn.addEventListener("click", async () => {
    const confirmSave = confirm("Anda pasti ingin menyimpan maklumat ini?");
    if (!confirmSave) return;

    const data = {
      mykid: mykid,
      month: month,
      visit_date: form.querySelector('[name="visit_date"]').value,
      berat: form.querySelector('[name="berat"]').value,
      // berat_status: form.querySelector('[name="berat_status"]').value,
      panjang: form.querySelector('[name="panjang"]').value,
      // panjang_status: form.querySelector('[name="panjang_status"]').value,
      bmi: form.querySelector('[name="bmi"]').value,
      // bmi_status: form.querySelector('[name="bmi_status"]').value,
      lilitan_kepala: form.querySelector('[name="lilitan_kepala"]').value,
      // lilitan_status: form.querySelector('[name="lilitan_status"]').value,
      tindakbalas: form.querySelector('[name="tindakbalas"]').value,
      pemeriksaan_fizikal: form.querySelector('[name="pemeriksaan_fizikal"]').value,
      penyusuan: form.querySelector('[name="penyusuan"]').value,
      imunisasi: form.querySelector('[name="imunisasi"]').value,
      bimbingan_awal: form.querySelector('[name="bimbingan_awal"]').value,
      tarikh_temujanji: form.querySelector('[name="tarikh_temujanji"]').value,
      rujuk_tarikh: form.querySelector('[name="rujuk_tarikh"]').value,
      kerisauan_ibubapa: form.querySelector('[name="kerisauan_ibubapa"]').value,
      pegawai_bertugas: form.querySelector('[name="pegawai_bertugas"]').value,
      last_edited: serverTimestamp()
    };

    // Optional: Add extra fields only for Month 1
    if (month === 1) {
      data.suhu = form.querySelector('[name="suhu"]').value;
      data.respiratori = form.querySelector('[name="respiratori"]').value;
      data.denyut = form.querySelector('[name="denyut"]').value;
      data.general = form.querySelector('[name="general"]').value;
      data.ears = form.querySelector('[name="ears"]').value;
      data.eyes = form.querySelector('[name="eyes"]').value;
      data.chest = form.querySelector('[name="chest"]').value;
      data.respiration = form.querySelector('[name="respiration"]').value;
      data.heart = form.querySelector('[name="heart"]').value;
      data.abdomen = form.querySelector('[name="abdomen"]').value;
      data.spine = form.querySelector('[name="spine"]').value;
      data.anus = form.querySelector('[name="anus"]').value;
      data.genitalia = form.querySelector('[name="genitalia"]').value;
      data.hips = form.querySelector('[name="hips"]').value;
      data.hands = form.querySelector('[name="hands"]').value;
      data.feet = form.querySelector('[name="feet"]').value;
      data.moro_reflex = form.querySelector('[name="moro_reflex"]').value;
    }
    if (month === 3){
      data.perkembangan1 = form.querySelector('[name="perkembangan1"]').value;
      data.perkembangan2 = form.querySelector('[name="perkembangan2"]').value;
      data.perkembangan3 = form.querySelector('[name="perkembangan3"]').value;
      data.perkembangan4 = form.querySelector('[name="perkembangan4"]').value;
      data.perkembangan5 = form.querySelector('[name="perkembangan5"]').value;
      data.perkembangan6 = form.querySelector('[name="perkembangan6"]').value;
      const temujanjiInput = form.querySelector('[name="temujanji"]');
      const tempatInput = form.querySelector('[name="tempat"]');
      const tujuanInput = form.querySelector('[name="tujuan"]');

      data.temujanji = temujanjiInput ? temujanjiInput.value.trim() || null : null;
      data.tempat = tempatInput ? tempatInput.value.trim() || null : null;
      data.tujuan = tujuanInput ? tujuanInput.value.trim() || null : null;
    }
    if (month === 5){
      data.perkembangan1 = form.querySelector('[name="perkembangan1"]').value;
      data.perkembangan2 = form.querySelector('[name="perkembangan2"]').value;
      data.perkembangan3 = form.querySelector('[name="perkembangan3"]').value;
      data.perkembangan4 = form.querySelector('[name="perkembangan4"]').value;
      data.perkembangan5 = form.querySelector('[name="perkembangan5"]').value;
      const temujanjiInput = form.querySelector('[name="temujanji"]');
      const tempatInput = form.querySelector('[name="tempat"]');
      const tujuanInput = form.querySelector('[name="tujuan"]');

      data.temujanji = temujanjiInput ? temujanjiInput.value.trim() || null : null;
      data.tempat = tempatInput ? tempatInput.value.trim() || null : null;
      data.tujuan = tujuanInput ? tujuanInput.value.trim() || null : null;

    }
    if (month === 9){
      data.perkembangan1 = form.querySelector('[name="perkembangan1"]').value;
      data.perkembangan2 = form.querySelector('[name="perkembangan2"]').value;
      data.perkembangan3 = form.querySelector('[name="perkembangan3"]').value;
      data.perkembangan4 = form.querySelector('[name="perkembangan4"]').value;
      const temujanjiInput = form.querySelector('[name="temujanji"]');
      const tempatInput = form.querySelector('[name="tempat"]');
      const tujuanInput = form.querySelector('[name="tujuan"]');

      data.temujanji = temujanjiInput ? temujanjiInput.value.trim() || null : null;
      data.tempat = tempatInput ? tempatInput.value.trim() || null : null;
      data.tujuan = tujuanInput ? tujuanInput.value.trim() || null : null;
    }
    if (month === 12){
      data.perkembangan1 = form.querySelector('[name="perkembangan1"]').value;
      data.perkembangan2 = form.querySelector('[name="perkembangan2"]').value;
      data.perkembangan3 = form.querySelector('[name="perkembangan3"]').value;
      data.perkembangan4 = form.querySelector('[name="perkembangan4"]').value;
      data.perkembangan5 = form.querySelector('[name="perkembangan5"]').value;
      const temujanjiInput = form.querySelector('[name="temujanji"]');
      const tempatInput = form.querySelector('[name="tempat"]');
      const tujuanInput = form.querySelector('[name="tujuan"]');

      data.temujanji = temujanjiInput ? temujanjiInput.value.trim() || null : null;
      data.tempat = tempatInput ? tempatInput.value.trim() || null : null;
      data.tujuan = tujuanInput ? tujuanInput.value.trim() || null : null;
    }
    if (month === 18){
      data.perkembangan1 = form.querySelector('[name="perkembangan1"]').value;
      data.perkembangan2 = form.querySelector('[name="perkembangan2"]').value;
      data.perkembangan3 = form.querySelector('[name="perkembangan3"]').value;
      data.perkembangan4 = form.querySelector('[name="perkembangan4"]').value;
      data.perkembangan5 = form.querySelector('[name="perkembangan5"]').value;
      const temujanjiInput = form.querySelector('[name="temujanji"]');
      const tempatInput = form.querySelector('[name="tempat"]');
      const tujuanInput = form.querySelector('[name="tujuan"]');

      data.temujanji = temujanjiInput ? temujanjiInput.value.trim() || null : null;
      data.tempat = tempatInput ? tempatInput.value.trim() || null : null;
      data.tujuan = tujuanInput ? tujuanInput.value.trim() || null : null;
      data.general = form.querySelector('[name="general"]').value;
      data.appear = form.querySelector('[name="appear"]').value;
      data.skin = form.querySelector('[name="skin"]').value;
      data.hearing = form.querySelector('[name="hearing"]').value;
      data.eyes = form.querySelector('[name="eyes"]').value;
      data.respi = form.querySelector('[name="respi"]').value;
      data.heart = form.querySelector('[name="heart"]').value;
      data.abdomen = form.querySelector('[name="abdomen"]').value;
      data.ulimb = form.querySelector('[name="ulimb"]').value;
      data.Llimb = form.querySelector('[name="Llimb"]').value;
      data.gait = form.querySelector('[name="gait"]').value;
      data.genitalia = form.querySelector('[name="genitalia"]').value;
      data.gmotor = form.querySelector('[name="gmotor"]').value;
      data.fmotor = form.querySelector('[name="fmotor"]').value;
      data.speech = form.querySelector('[name="speech"]').value;
      data.psycho = form.querySelector('[name="psycho"]').value;
      data.cognitive = form.querySelector('[name="cognitive"]').value;
      const rujukanInput = form.querySelector('[name="rujukan"]');
      const sebabInput = form.querySelector('[name="sebab_dirujuk"]');
      const tempatRujukanInput = form.querySelector('[name="tempat_rujukan"]');
      const tarikhTemujanjiInput = form.querySelector('[name="tarikh_temujanji"]');
      const pegawaiInput = form.querySelector('[name="pegawai_perubatan"]');
      const tarikhRujukanInput = form.querySelector('[name="tarikh_rujukan"]');

      data.rujukan = rujukanInput ? form.querySelector('[name="rujukan"]:checked')?.value || null : null;
      data.sebab_dirujuk = sebabInput ? sebabInput.value.trim() || null : null;
      data.tempat_rujukan = tempatRujukanInput ? tempatRujukanInput.value.trim() || null : null;
      data.tarikh_temujanji = tarikhTemujanjiInput ? tarikhTemujanjiInput.value || null : null;
      data.pegawai_perubatan = pegawaiInput ? pegawaiInput.value.trim() || null : null;
      data.tarikh_rujukan = tarikhRujukanInput ? tarikhRujukanInput.value || null : null;
    }


    try {
      if (currentDocId) {
        await updateDoc(doc(db, "checkup_month", currentDocId), data);
      } else {
        const docRef = await addDoc(collection(db, "checkup_month"), data);
        currentDocId = docRef.id;
      }

      alert("Data berjaya disimpan!");
      form.querySelectorAll("input, select, textarea").forEach(el => el.disabled = true);
      editBtn.style.display = "inline-block";
      cancelBtn.style.display = "none";
    } catch (error) {
      console.error("Ralat semasa menyimpan:", error);
      alert("Gagal menyimpan data.");
    }

    setupStatusCheckerForMonth(month);
  });

  // Load data -----------------------------------------------------------------------------------------------------------
    async function loadFormData() {
      const q = query(
        collection(db, "checkup_month"),
        where("mykid", "==", mykid),
        where("month", "==", month)
      );

      const querySnapshot = await getDocs(q);
      if (!querySnapshot.empty) {
        const docSnap = querySnapshot.docs[0];
        const docData = docSnap.data();
        currentDocId = docSnap.id;
        originalData = { ...docData };

        form.querySelectorAll("input, select, textarea").forEach((input) => {
          const name = input.name;
          if (name && docData[name] !== undefined) {
            input.value = docData[name];
            input.disabled = true;
          }
        });

        editBtn.style.display = "inline-block";

        if (docData.last_edited && lastEditedEl) {
          const editedDate = docData.last_edited.toDate();
          lastEditedEl.textContent = `Last edited: ${editedDate.toLocaleString()}`;
        }
      }
    }

  // Edit--------------------------------------------------------------------------------------------------------------------
      editBtn.addEventListener("click", () => {
        const confirmEdit = confirm("Anda pasti ingin mengedit? Segala perubahan akan direkod.");
        if (!confirmEdit) return;

        form.querySelectorAll("input, select, textarea").forEach(el => {
          // Keep date inputs disabled
          if (el.type !== "date") {
            el.disabled = false;
          }
        });

        editBtn.style.display = "none";
        cancelBtn.style.display = "inline-block";
      });


  // Cancel------------------------------------------------------------------------------------------------------------
      cancelBtn.addEventListener("click", () => {
        const confirmCancel = confirm("Adakah anda pasti ingin membatalkan perubahan?");
        if (!confirmCancel) return;

        form.querySelectorAll("input, select, textarea").forEach((input) => {
          const name = input.name;
          if (name && originalData[name] !== undefined) {
            input.value = originalData[name];
          }
          input.disabled = true;
        });

        cancelBtn.style.display = "none";
        editBtn.style.display = "inline-block";
      });

      window.addEventListener("DOMContentLoaded", loadFormData);
  }

    //status update----------------------------------------------------------------------------------------------------

    function calculateAndDisplayBMI(form) {
      const beratInput = form.querySelector('input[name="berat"]');
      const panjangInput = form.querySelector('input[name="panjang"]');
      const bmiInput = form.querySelector('input[name="bmi"]');

      if (!beratInput || !panjangInput || !bmiInput) return;

      function updateBMIandStatus() {
        const berat = parseFloat(beratInput.value);
        const panjang = parseFloat(panjangInput.value);

        if (!isNaN(berat) && !isNaN(panjang) && panjang > 0) {
          const tinggiMeter = panjang / 100;
          const bmi = berat / (tinggiMeter * tinggiMeter);
          bmiInput.value = bmi.toFixed(2);
        } else {
          bmiInput.value = '';
        }
      }

      // ✅ Call once initially if values already exist
      updateBMIandStatus();

      // ✅ Attach listeners to update BMI live
      beratInput.addEventListener('input', updateBMIandStatus);
      panjangInput.addEventListener('input', updateBMIandStatus);
    }



      document.addEventListener("DOMContentLoaded", async () => {
        // Dapatkan nilai MyKid (cth: dari input hidden atau URL)
        // Get mykid from URL params
        const urlParams = new URLSearchParams(window.location.search);
        const mykid = urlParams.get("mykid");
        if (!mykid) {
          console.warn("MyKid tidak dijumpai dalam borang.");
          return;
        }
        
        document.querySelectorAll('.month-form').forEach(form => {
          calculateAndDisplayBMI(form);
        });
      });

    // 🟢 Initialize both Month 1 and 2
    setupMonthForm(1);
    setupMonthForm(2);
    setupMonthForm(3);
    setupMonthForm(5);
    setupMonthForm(9);
    setupMonthForm(12);
    setupMonthForm(18);
</script>