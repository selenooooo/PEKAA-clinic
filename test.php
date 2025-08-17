<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Toggle Rujukan</title>
  <style>
    .form-row {
      margin-top: 10px;
    }
    .form-label {
      margin-bottom: 5px;
    }
    .full-width {
      width: 100%;
    }
  </style>
</head>
<body>

  <div class="section-title" style="margin-top: 20px;">Rujukan FMS/Pakar Pediatrik</div>

  <div class="form-row" style="margin-top: 15px;">
    <label><input type="radio" name="rujukan" value="ya" onclick="toggleRujukan(true)"> Ya</label>
    <label style="margin-left: 15px;"><input type="radio" name="rujukan" value="tidak" onclick="toggleRujukan(false)"> Tidak</label>
  </div>

  <div id="rujukan_details" style="display:none; border: 1px solid #ccc; padding: 10px; margin-top: 10px;">
    <div class="form-row">
      <div class="form-label">Sebab Dirujuk</div>
      <textarea class="full-width" placeholder="Nyatakan sebab dirujuk..."></textarea>
    </div>

    <div class="form-row">
      <div class="form-label">Tempat Rujukan</div>
      <input type="text" placeholder="Contoh: Klinik Kesihatan XXX" />
    </div>

    <div class="form-row">
      <div class="form-label">Tarikh Temujanji</div>
      <input type="date" />
    </div>
  </div>

  <script>
    function toggleRujukan(show) {
      var details = document.getElementById('rujukan_details');
      if (details) {
        details.style.display = show ? 'block' : 'none';

        // Optional: clear fields if hiding
        if (!show) {
          details.querySelectorAll('input, textarea').forEach(el => el.value = '');
        }
      }
    }
  </script>

</body>
</html>
