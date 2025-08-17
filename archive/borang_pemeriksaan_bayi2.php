<div class="section-title">Ukuran Fizikal</div>

    <div class="form-row">
      <div class="form-label">Berat (kg)<br><small>Normal / KBB / KBBT / MP</small></div>
      <div class="form-inputs">
        <input type="text" placeholder="Berat">
        <select>
          <option value="">-- Status --</option>
          <option value="Normal">Normal</option>
          <option value="KBB">KBB (Kurang Berat Badan)</option>
          <option value="KBBT">KBBT (Kurang Berat Badan Teruk)</option>
          <option value="MP">MP (Masalah Pertumbuhan)</option>
        </select>
      </div>
      <input type="text" placeholder="Catatan">
    </div>

    <div class="form-row">
      <div class="form-label">Panjang (cm)<br><small>Normal / B / BT / ME</small></div>
      <div class="form-inputs">
        <input type="text" placeholder="Panjang">
        <select>
          <option value="">-- Status --</option>
          <option value="Normal">Normal</option>
          <option value="B">B (Bantut)</option>
          <option value="BT">BT (Bantut Teruk)</option>
          <option value="ME">ME (Masalah Endokrin)</option>
        </select>
      </div>
      <input type="text" placeholder="Catatan">
    </div>

    <div class="form-row">
      <div class="form-label">BMI (kg/m²)<br><small>S / ST / RLBB / LBB</small></div>
      <div class="form-inputs">
        <input type="text" placeholder="BMI">
        <select>
          <option value="">-- Status --</option>
          <option value="S">S (Sesuai)</option>
          <option value="ST">ST (Sangat Teruk)</option>
          <option value="RLBB">RLBB (Risiko Lebih Berat Badan)</option>
          <option value="LBB">LBB (Lebih Berat Badan)</option>
        </select>
      </div>
      <input type="text" placeholder="Catatan">
    </div>

    <div class="form-row lilitan-kepala-row">
      <div class="form-label">Lilitan Kepala (cm)</div>
      <input type="text">
      <input type="text" placeholder="Catatan">
    </div>

    <div class="section-title">Pemeriksaan </div>

    <div class="form-row">
      <div class="form-label">Pemeriksaan Fizikal (termasuk mulut)</div>
      <input type="text">
      <input type="text" placeholder="Catatan">
    </div>

    <div class="form-row">
      <div class="form-label">Perkara yang membimbangkan ibubapa/penjaga</div>
      <input type="text">
      <input type="text" placeholder="Catatan">
    </div>

    <div class="form-row">
      <div class="form-label">Imunisasi<br><small>Rujuk Jadual dan Rekod Imunisasi</small></div>
      <input type="text">
      <input type="text" placeholder="Catatan">
    </div>

    <div class="form-row">
      <div class="form-label">Bimbingan awal </div>
      <input type="text" class="full-width">
    </div>

    <div class="form-row mchat-row">
      <div class="form-label">Lulus ujian M-Chat<br><small>(rujuk carta M-Chat)</small></div>
      <textarea class="full-width"></textarea>
    </div>

    <div class="form-row">
      <div class="form-label">Pegawai Bertugas<br><small>Isikan nama pegawai yang mengisi borang</small></div>
      <input type="text" class="full-width">
    </div>

<script type="module">
const monthTabs = document.querySelectorAll('.month-tab');

  monthTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const month = tab.getAttribute('data-month');

      // Show only the selected month form
      document.querySelectorAll('.month-form').forEach(form => {
        form.style.display = 'none';
      });
      const activeForm = document.getElementById(`month-${month}`);
      activeForm.style.display = 'block';

      // Reset all fields in current form
      const lilitanKepalaRow = activeForm.querySelector('.lilitan-kepala-row');
      const mchatRow = activeForm.querySelector('.mchat-row');

      lilitanKepalaRow.style.display = '';
      mchatRow.style.display = '';

      // Apply hiding logic based on month
      const numericMonth = parseInt(month);
      if (numericMonth === 30 || numericMonth === 42) {
        lilitanKepalaRow.style.display = 'none';
        mchatRow.style.display = 'none';
      } else if (numericMonth === 36) {
        lilitanKepalaRow.style.display = 'none';
      }
    });
  });

  // Optional: Trigger default tab on load
  document.addEventListener('DOMContentLoaded', () => {
    const defaultTab = document.querySelector('.month-tab[data-month="24"]');
    if (defaultTab) {
      defaultTab.click(); // simulate a click
    }
  });
</script>
