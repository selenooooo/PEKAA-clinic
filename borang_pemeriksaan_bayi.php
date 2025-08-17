<!-- HIDDEN INPUT -->
<input type="hidden" id="jantina" name="jantina">

<div class="section-title">Ukuran Fizikal</div>

<div class="form-row">
  <div class="form-label">Berat (kg)<br><small>Normal / KBB / KBBT / MP</small></div>
  <div class="form-inputs">
    <input type="number" id="berat" name="berat" placeholder="Berat" step="0.01" min="0" max="99.99">
  </div>
</div>

<div class="form-row">
  <div class="form-label">Panjang (cm)<br><small>Normal / B / BT / ME</small></div>
  <div class="form-inputs">
    <input type="number" name="panjang" placeholder="Panjang" step="0.01" min="0" max="199.99">
  </div>
</div>

<div class="form-row">
  <div class="form-label">BMI (kg/m²)<br><small>S / ST / RLBB / LBB</small></div>
  <div class="form-inputs">
    <input type="number" name="bmi" placeholder="BMI" step="0.01" readonly>
  </div>
</div>

<div class="form-row">
  <div class="form-label">Lilitan Kepala (cm)</div>
  <div class="form-inputs">
    <input type="number" name="lilitan_kepala" placeholder="Lilitan Kepala" step="0.01" min="0" max="199.99">
  </div>
</div>

<div class="section-title">Perkembangan & Tindakbalas</div>

<div class="form-row">
  <div class="form-label">Tindakbalas</div>
  <select name="tindakbalas">
    <option value="">-- Pilih --</option>
    <option value="Aktif">Aktif</option>
    <option value="Tidak Aktif">Tidak Aktif</option>
  </select>
</div>

<div class="form-row">
  <div class="form-label">Pemeriksaan Fizikal</div>
  <input type="text" name="pemeriksaan_fizikal" maxlength="50">
</div>

<div class="section-title">Penyusuan & Imunisasi</div>

<div class="form-row">
  <div class="form-label">Penilaian Penyusuan</div>
  <input type="text" name="penyusuan" maxlength="50">
</div>

<div class="form-row">
  <div class="form-label">Imunisasi<br><small>Rujuk Jadual dan Rekod Imunisasi</small></div>
  <input type="text" name="imunisasi" maxlength="50">
</div>

<div class="form-row">
  <div class="form-label">Bimbingan awal diberikan<br><small>Rujuk Panduan Ibubapa / Penjaga</small></div>
  <input type="text" name="bimbingan_awal" class="full-width" maxlength="100">
</div>

<div class="form-row">
  <div class="form-label">Tarikh Temujanji</div>
  <input type="text" name="tarikh_temujanji" class="full-width" maxlength="50" placeholder="Sila bawa bayi anda untuk lawatan seterusnya...">
</div>

<div class="form-row">
  <div class="form-label">Rujuk pegawai perubatan untuk pemeriksaan rutin</div>
  <input type="text" name="rujuk_tarikh" placeholder="Tarikh" maxlength="20">
</div>

<div class="form-row">
  <div class="form-label">Perkara yang membimbangkan ibubapa/penjaga</div>
  <textarea name="kerisauan_ibubapa" class="full-width" maxlength="500"></textarea>
</div>

<div class="form-row">
  <div class="form-label">Pegawai Bertugas<br><small>Isikan nama pegawai yang mengisi borang</small></div>
  <input type="text" name="pegawai_bertugas" class="full-width" maxlength="50">
</div>
