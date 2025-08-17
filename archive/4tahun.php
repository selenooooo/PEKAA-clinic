<style>
  .month-tabs {
    display: flex;
    overflow-x: auto;
    margin: 10px 0;
    border-bottom: 2px solid #ccc;
  }

  .month-tab {
    padding: 10px 20px;
    cursor: pointer;
    background-color: #e0e0e0;
    border: none;
    border-radius: 8px 8px 0 0;
    margin-right: 5px;
    font-weight: bold;
    text-transform: uppercase;
    color: #333;
    transition: 0.3s;
  }

  .month-tab.active {
    background-color: rgb(87, 142, 144);
    color: #fff;
  }

  .form-section {
    background: #f9f9f9;
    padding: 20px;
    margin-top: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  .section-title {
    font-size: 1.1em;
    margin: 20px 0 10px;
    font-weight: bold;
    color: #333;
    border-bottom: 1px solid #ccc;
    padding-bottom: 5px;
  }

  .form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
    align-items: flex-start;
  }

  .form-label {
    flex: 1 1 220px;
    font-weight: bold;
    min-width: 200px;
    color: #444;
  }

  .form-inputs {
    flex: 2;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
  }

  .form-row input, 
  .form-row select, 
  .form-row textarea {
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    flex: 1;
    min-width: 150px;
  }

  .full-width {
    width: 100%;
  }

  textarea.full-width {
    resize: vertical;
    min-height: 60px;
  }

  @media (max-width: 768px) {
    .form-row {
      flex-direction: column;
    }
    .form-label {
      width: 100%;
    }
    .form-inputs {
      flex-direction: column;
    }
  }

  .section-title {
    font-size: 1.25rem;
    font-weight: bold;
    margin-bottom: 10px;
    }

    .table-container {
    overflow-x: auto;
    }

    .physical-check-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* Ensures equal-width columns */
    max-width: 700px;     /* Optional: shorten total width */
    margin: left;         /* Center the table */
    }

    .physical-check-table td {
    width: 50%;            /* Each column takes half the table */
    padding: 8px 10px;
    vertical-align: top;
    box-sizing: border-box;
    }

    .physical-check-table label {
    display: block;
    font-weight: bold;
    margin-bottom: 4px;
    }

    .physical-check-table select {
    width: 100%;
    padding: 6px;
    border-radius: 4px;
    border: 1px solid #ccc;
    }

    .month-form{
      display:none;
    }
    

</style>

<div id="4tahun" class="section-content">
  <h2>PEMERIKSAAN BAYI</h2>

  <div class="month-tabs" id="monthTabs">
    <button class="month-tab" data-month="1">4 Tahun</button>
    <button class="month-tab" data-month="2">Mata 4 Tahun</button>
    <button class="month-tab" data-month="3">5 Tahun</button>
    <button class="month-tab" data-month="4">6 Tahun</button>

  </div>

  <div class="form-section month-form" id="month-placeholder">
    <p>Sila pilih bulan untuk memulakan pemeriksaan bayi.</p>
  </div>



</div>


<script type="module">


</script>