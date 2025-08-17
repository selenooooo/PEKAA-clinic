<div id="mchat" class="section-content">
  <h2>MAKLUMAT M-CHAT</h2>

  <!-- Info Display Section -->
  <div id="mchat-info-section">
    <label for="umurDropdownMchat"><strong>Pilih Umur:</strong></label>
    <select id="umurDropdownMchat" onchange="toggleMchatForm()">
      <option value="">-- Sila Pilih --</option>
      <option value="8bulan">8 bulan</option>
      <option value="2tahun">2 tahun</option>
      <option value="3tahun">3 tahun</option>
    </select>
  </div>

  <!-- M-CHAT Form Section -->
  <div id="mchat-form-section" style="display: none; margin-top: 20px;">
    <p><strong>Umur dipilih: <span id="selectedAgeLabel"></span></strong></p>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;text-transform: none;">
      <thead>
        <tr>
          <th style="width: 5%;">Bil.</th>
          <th style="width: 40%;">Soalan</th>
          <th style="width: 15%;">Jawapan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="2"><strong>Tarikh ujian dijalankan:</strong></td>
          <td><input type="date" style="width: 100%;" id="tarikhUjian"></td>
        </tr>
        <tr>
          <td colspan="2"><strong>Nama pegawai yang menjalankan ujian:</strong></td>
          <td><input type="text" style="width: 100%;" id="namaPegawai"></td>
        </tr>

        <!-- 23 Questions -->
<tr>
  <td>1</td>
  <td>Adakah anak anda seronok apabila ditimang, dibuai atau dihenjut atas kaki/paha dan sebagainya?</td>
  <td>
    <select id="question1" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>2</td>
  <td>Adakah anak anda menunjukkan minat terhadap kanak-kanak lain? (contohnya bergaul, bermain, berkawan)</td>
  <td>
    <select id="question2" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>3</td>
  <td>Adakah anak anda suka memanjat, contohnya tangga, kerusi, meja dan lain-lain?</td>
  <td>
    <select id="question3" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>4</td>
  <td>Adakah anak anda seronok bermain “cak-cak” atau main sorok-sorok?</td>
  <td>
    <select id="question4" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>5</td>
  <td>Adakah anak anda pernah bermain olok-olok/ berlakon, contohnya menelefon, bermain anak patung atau bermain masak-masak dan sebagainya?</td>
  <td>
    <select id="question5" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>6</td>
  <td>Adakah anak anda pernah menunjuk/ menggunakan jari telunjuk untuk meminta sesuatu?</td>
  <td>
    <select id="question6" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>7</td>
  <td>Adakah anak anda pernah menunjuk menggunakan jari telunjuk terhadap sesuatu yang menarik minatnya?</td>
  <td>
    <select id="question7" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>8</td>
  <td>Bolehkah anak anda bermain dengan alat permainan yang kecil dengan betul, selain dari memasukkannya ke dalam mulut, membelek-belek atau menjatuhkan permainan itu? (contohnya kiub, kereta kecil, dll)</td>
  <td>
    <select id="question8" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>9</td>
  <td>Pernahkah anak anda membawa objek/benda dan menunjukkannya kepada anda?</td>
  <td>
    <select id="question9" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>10</td>
  <td>Adakah anak anda bertentang mata dengan anda lebih daripada dua saat?</td>
  <td>
    <select id="question10" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>11</td>
  <td>Pernahkah anak anda kelihatan seperti tersangat sensitif/terganggu terhadap bunyi bising? (contohnya: menutup telinga)</td>
  <td>
    <select id="question11" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>12</td>
  <td>Adakah anak anda senyum bila melihat anda atau membalas senyuman anda?</td>
  <td>
    <select id="question12" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>13</td>
  <td>Adakah anak anda meniru perlakuan anda (contohnya meniru mimik muka anda dan sebagainya)?</td>
  <td>
    <select id="question13" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>14</td>
  <td>Adakah anak anda bertindak balas apabila namanya dipanggil?</td>
  <td>
    <select id="question14" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>15</td>
  <td>Sekiranya anda menunjuk pada alat permainan yang jauh dari anda, adakah anak anda akan melihat kepada alat permainan tersebut?</td>
  <td>
    <select id="question15" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>16</td>
  <td>Bolehkah anak anda berjalan?</td>
  <td>
    <select id="question16" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>17</td>
  <td>Adakah anak anda akan melihat pada benda yang sedang anda lihat?</td>
  <td>
    <select id="question17" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>18</td>
  <td>Adakah anak anda membuat pergerakan jari yang ganjil/pelik dekat mukanya?</td>
  <td>
    <select id="question18" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>19</td>
  <td>Adakah anak anda cuba menarik perhatian anda terhadap aktiviti yang dilakukannya?</td>
  <td>
    <select id="question19" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>20</td>
  <td>Pernahkah anda terfikir bahawa anak anda ada masalah pendengaran?</td>
  <td>
    <select id="question20" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>21</td>
  <td>Adakah anak anda dapat memahami percakapan orang?</td>
  <td>
    <select id="question21" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>22</td>
  <td>Adakah anak anda kadang-kala kelihatan termenung atau merayau/ berjalan tanpa tujuan?</td>
  <td>
    <select id="question22" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>
<tr>
  <td>23</td>
  <td>Adakah anak anda memandang ke muka anda untuk melihat reaksi/ tindakbalas anda apabila ia menghadapi sesuatu yang baru atau tidak biasa?</td>
  <td>
    <select id="question23" style="width: 100%;">
      <option value="">--</option>
      <option value="ya">Ya</option>
      <option value="tidak">Tidak</option>
    </select>
  </td>
</tr>


      </tbody>
    </table>
  </div>

  <script>
    function toggleMchatForm() {
      const selectedValue = document.getElementById("umurDropdownMchat").value;
      const formSection = document.getElementById("mchat-form-section");
      const label = document.getElementById("selectedAgeLabel");

      if (selectedValue) {
        formSection.style.display = "block";
        label.textContent = selectedValue === "8bulan" ? "8 bulan" :
                            selectedValue === "2tahun" ? "2 tahun" :
                            selectedValue === "3tahun" ? "3 tahun" : "";
      } else {
        formSection.style.display = "none";
        label.textContent = "";
      }
    }
  </script>
</div>
