<div id="postnatal" class="section-content ">
        <h2>Postnatal</h2>

        <!-- Info Display Section -->
        <div id="postnatal-info-section">
          <label for="tarikhDropdown"><strong>Pilih Tarikh Lawatan:</strong></label>
          <select id="tarikhDropdown">
            <option value="">-- Sila Pilih --</option>
            <!-- Populate dynamically if needed -->
          </select>
          <button onclick="showPostnatalForm()" style="margin-top: 20px;">Tambah Maklumat Baru</button>

          <table>
            <tr><th>Tarikh Lawatan</th><td id="tarikh-lawatan"></td></tr>
            <tr><th>PENEMUAN</th><td id="penemuan"></td></tr>
            <tr><th>Umur Semasa Lawatan (hari)</th><td id="umur-lawatan"></td></tr>
            <tr><th>Berat Badan</th><td id="berat-badan"></td></tr>
            <tr><th>Panjang</th><td id="panjang-lahir"></td></tr>
            <tr><th>Lilitan Kepala</th><td id="lilitan-kepala"></td></tr>
            <tr><th>Suhu</th><td id="suhu"></td></tr>
            <tr><th>Tindakbalas</th><td id="tindakbalas"></td></tr>
            <tr><th>Keadaan Kulit</th><td id="kulit"></td></tr>
            <tr><th>Penilaian Penyusuan</th><td id="penyusuan"></td></tr>
            <tr><th>Buang Air Kecil</th><td id="buang-air-kecil"></td></tr>
            <tr><th>Buang Air Besar</th><td id="buang-air-besar"></td></tr>
            <tr><th>Sistem Kardiovaskular</th><td id="kardiovaskular"></td></tr>
            <tr><th>Sistem Pernafasan</th><td id="pernafasan"></td></tr>
            <tr><th>Pemeriksaan Fizikal Lain</th><td id="pemeriksaan-fizikal"></td></tr>
            <tr><th>Alat Kelamin</th><td id="alat-kelamin"></td></tr>
            <tr><th>Sistem Neurologi</th><td id="neurologi"></td></tr>
            <tr><th>Bimbingan Awal Ibu Bapa</th><td id="bimbingan"></td></tr>
            <tr><th>Catatan</th><td id="catatan"></td></tr>
            <tr><th>Nama Pemeriksa</th><td id="pemeriksa"></td></tr>
          </table>
          
        </div>

        <!-- Form Section -->
        <div id="postnatal-form-section" style="display:none;">
          <button onclick="hidePostnatalForm()" style="margin-bottom: 20px;">← Kembali</button>
          <h2>BORANG POSTNATAL</h2>
        <form id="postnatal-form">
          <table>
            <tr>
              <th>Tarikh Lawatan</th>
              <td><input type="date" name="tarikhLawatan" required></td>
              <th>PENEMUAN</th>
              <td><input type="text" name="penemuan" placeholder="Contoh: Pemerhatian klinikal" required></td>
            </tr>
            
            <tr>
              <th>Umur Semasa Lawatan (hari)</th>
              <td><input type="number" name="umurLawatan" min="0" required></td>
              <th>Berat Badan (kg)</th>
              <td><input type="number" step="0.01" name="beratBadan" required></td>
            </tr>

            <tr>
              <th>Panjang (cm)</th>
              <td><input type="number" step="0.1" name="panjang" required></td>
              <th>Lilitan Kepala (cm)</th>
              <td><input type="number" step="0.1" name="lilitanKepala" required></td>
            </tr>

            <tr>
              <th>Suhu (°C)</th>
              <td><input type="number" step="0.1" name="suhu" placeholder="Contoh: 36.8" required></td>
              <th>Tindakbalas</th>
              <td>
                <select name="tindakbalas" required>
                  <option value="">-- Pilih --</option>
                  <option value="Aktif">Aktif</option>
                  <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
              </td>
            </tr>
            <tr>
              <th>Keadaan Kulit</th>
              <td><input type="text" name="kulit" placeholder="Contoh: Normal, Hidrasi baik" required></td>
              <th>Penilaian Penyusuan</th>
              <td><input type="text" name="penyusuan" placeholder="Contoh: Lancar, Masih belajar" required></td>
            </tr>
            <tr>
              <th>Buang Air Kecil</th>
              <td><input type="text" name="buangAirKecil" placeholder="Contoh: Kerap, Normal" required></td>
              <th>Buang Air Besar</th>
              <td><input type="text" name="buangAirBesar" placeholder="Contoh: Setiap hari, Normal" required></td>
            </tr>
            <tr>
              <th>Sistem Kardiovaskular</th>
              <td><input type="text" name="kardiovaskular" placeholder="Contoh: 140 bpm, Normal" required></td>
              <th>Sistem Pernafasan</th>
              <td><input type="text" name="pernafasan" placeholder="Contoh: 45/min, Normal" required></td>
            </tr>
            <tr>
              <th >Pemeriksaan Fizikal Lain</th>
              <td  colspan="3" ><textarea name="pemeriksaanFizikal" placeholder="Kepala, mata, mulut, dsb..." rows="3"></textarea></td>
            </tr>
            <tr>
              <th>Alat Kelamin</th>
              <td  colspan="3"><input type="text" name="alatKelamin" placeholder="Contoh: Normal, Tidak bengkak" required></td>
            </tr>
            <tr>
              <th>Sistem Neurologi</th>
              <td  colspan="3"><input type="text" name="neurologi" placeholder="Contoh: Reflex baik, Muscle tone normal" required></td>
            </tr>
            <tr>
              <th>Bimbingan Awal Ibu Bapa</th>
              <td  colspan="3"> <textarea name="bimbingan" placeholder="Contoh: Penjagaan bayi, penyusuan" rows="3"></textarea></td>
            </tr>
            <tr>
              <th>Catatan</th>
              <td  colspan="3"><textarea name="catatan" placeholder="Catatan tambahan..." rows="3"></textarea></td>
            </tr>
            <tr>
              <th>Tandatangan & Nama Pemeriksa</th>
              <td  colspan="3"><input type="text" name="pemeriksa" required></td>
            </tr>
          </table>
          <button type="submit">Simpan</button>
        </form>
        </div>
      </div>

<script type="module">
import { collection, addDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";
import { db } from "./js/firebase-config.js";

document.getElementById('postnatal-form').addEventListener('submit', async (e) => {
  e.preventDefault();

  const form = e.target;

  const postnatalData = {
    tarikhLawatan: form.tarikhLawatan.value,
    penemuan: form.penemuan.value,
    umurLawatan: Number(form.umurLawatan.value),
    beratBadan: Number(form.beratBadan.value),
    panjang: Number(form.panjang.value),
    lilitanKepala: Number(form.lilitanKepala.value),
    suhu: Number(form.suhu.value),
    tindakbalas: form.tindakbalas.value,
    kulit: form.kulit.value,
    penyusuan: form.penyusuan.value,
    buangAirKecil: form.buangAirKecil.value,
    buangAirBesar: form.buangAirBesar.value,
    kardiovaskular: form.kardiovaskular.value,
    pernafasan: form.pernafasan.value,
    pemeriksaanFizikal: form.pemeriksaanFizikal.value,
    alatKelamin: form.alatKelamin.value,
    neurologi: form.neurologi.value,
    bimbingan: form.bimbingan.value,
    catatan: form.catatan.value,
    pemeriksa: form.pemeriksa.value,
    createdAt: serverTimestamp()
  };

  try {
    await addDoc(collection(db, "postnatal"), postnatalData);

    alert("Data postnatal berjaya disimpan!");
    form.reset();

    // Hide form, show info section (assuming you have these functions)
    hidePostnatalForm();

  } catch (error) {
    console.error("Ralat menyimpan data:", error);
    alert("Gagal menyimpan data. Sila cuba lagi.");
  }
});
</script>