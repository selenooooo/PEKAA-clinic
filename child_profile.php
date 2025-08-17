<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <title>Maklumat Anak</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f4f9;
      margin: 0;
      padding: 0;
    }

    .oneColLiqCtrHdr {
      display: flex;
      width: 95%;
      margin: 0 auto;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .section-content {
      display: none; /* Hide all sections by default */
    }

    .section-content.active {
      display: block; /* Show active section */
    }

    h3  {
      font-family: 'Montserrat', sans-serif;
      font-weight: lighter;
      font-size: 25px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    h2 {
      font-family: 'Montserrat', sans-serif;
      font-weight: lighter;
      font-size: 35px;
      text-transform: uppercase;
    }

    .menu {
      width: 220px;
      background: #fff;
      padding: 20px;
      box-shadow: 4px 0 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
    }

    .menu h2 {
      text-align: center;
      color: #2d2d5f;
      font-size: 24px;
      margin-bottom: 20px;
    }

    .menu ul {
      list-style-type: none;
      padding: 0;
    }

    .menu ul li {
      margin: 10px 0;
      padding: 10px;
      background: #f1f1f1;
      border-radius: 8px;
      cursor: pointer;
      text-align: center;
    }

    .menu ul li:hover {
      background: #e0e0e0;
    }

    .mainContent {
      flex-grow: 1;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      margin-left: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      text-transform: uppercase;
    }

    h1 {
      color: #2d2d5f;
      margin-bottom: 20px;
    }

    .section-content {
      display: none;
    }

    .active {
      display: block;
    }

    table {
      width: 100%;
      margin-top: 20px;
      border-collapse: collapse;
    }

    table td {
      padding: 8px 12px;
      border: 1px solid #ddd;
      text-align: left;
    }

    table th {
      width: 18%;
      background-color:rgb(87, 142, 144);
      padding: 8px 12px;
      border: 1px solid #ddd;
      text-align: left;
      color: #ffff;
    }

    @media screen and (max-width: 800px) {
      .oneColLiqCtrHdr {
        flex-direction: column;
      }

      .menu {
        width: 100%;
        margin-bottom: 20px;
      }

      .mainContent {
        width: 100%;
      }
    }

    #postnatal-form input,
    #postnatal-form select,
    #postnatal-form textarea {
      width: 100%;
      padding: 8px;
      font-size: 14px;
      font-family: 'Arial', sans-serif;
      border: 1px solid #ccc;
      border-radius: 4px;
      background-color: #fefefe;
      box-sizing: border-box;
    }

    #postnatal-form textarea {
      resize: vertical;
    }

    #postnatal-form button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: rgb(76, 78, 113);
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      text-transform: uppercase;
      font-weight: bold;
      letter-spacing: 1px;
    }

    #postnatal-form button:hover {
      background-color: #5c5e87;
    }

    .imunisasi-table {
        width: 100%;
        border-collapse: collapse;
      }

      .imunisasi-table th,
      .imunisasi-table td {
        padding: 10px;
        text-align: left;
      }

      /* Ganjil (odd) row */
      .imunisasi-table tbody tr:nth-child(odd) {
        background-color: #f9f9f9;
      }

      /* Genap (even) row */
      .imunisasi-table tbody tr:nth-child(even) {
        background-color: #e0f7fa;
      }

      .vaksin-bcg {
        background-color:rgb(255, 232, 183);
      }
      .vaksin-dtap {
        background-color:rgb(255, 235, 85);
      }
      .vaksin-je {
        background-color:rgb(125, 190, 255);
      }
      .vaksin-mmr {
        background-color:rgb(255, 192, 128);
      }
      .vaksin-pneumo {
        background-color:rgb(66, 255, 148);
      }
      .vaksin-hepb {
        background-color:rgb(255, 159, 173);
      }
      .vaksin-measles {
        background-color:rgb(255, 144, 89);
      }


  </style>
</head>
<body>
  <div class="oneColLiqCtrHdr">
    <div class="menu">
      <h2>sila pilih</h2>
      <ul id="menu-list">
        <li data-section="birth-info">MAKLUMAT KELAHIRAN</li>
        <li data-section="imunisasi">IMUNISASI</li>
        <!-- <li data-section="jaundice-monitoring">PEMANTAUAN JAUNDIS</li>
        <li data-section="postnatal">POSTNATAL</li> -->
        <li data-section="pemeriksaan">PEMERIKSAAN BAYI</li>
        <!-- <li data-section="mchat">M-CHAT</li> -->
        <!-- <li data-section="4tahun"> >4 TAHUN </li> -->
        <li data-section="temujanji">TEMUJANJI</li>
        <li data-section="zskor">Z-SKOR</li>
        
      </ul>
    </div>

    <div class="mainContent">
      <!-- <h1>Maklumat Anak</h1> -->
      <?php include 'maklumat_anak.php'; ?>

      <!-- IMUNISASI ----------------------------------------------------------------------------------------------------------------------- -->
      <?php include 'imunisasi.php'; ?>

      <!-- PEMERIKSAAN BAYI ----------------------------------------------------------------------------------------------------------------------- -->
      <?php include 'pemeriksaan_bayi.php'; ?>

      <!-- M-CHAT BAYI php include 'mchat.php'; ----------------------------------------------------------------------------------------------------------------------- -->
      <?php include 'mchat.php'; ?>

      <!-- TEMUJANJI----------------------------------------------------------------------------------------------------------------------- -->
      <?php include 'temujanji.php'; ?>

      <!-- ZSKOR ----------------------------------------------------------------------------------------------------------------------- -->
        <?php include 'zskor.php'; ?>
    </div> 
    


  <script type="module">
    import { db } from "./js/firebase-config.js";
    import { collection, query, where, getDocs } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

    function showContent(sectionId) {
      const sections = document.querySelectorAll('.section-content');
      sections.forEach(section => {
        section.classList.remove('active');
      });

      const activeSection = document.getElementById(sectionId);
      if (activeSection) {
        activeSection.classList.add('active');
      }
    }


    document.querySelectorAll('#menu-list li').forEach(item => {
    item.addEventListener('click', () => {
      const sectionId = item.getAttribute('data-section');
      
      // Hide all section contents
      document.querySelectorAll('.section-content').forEach(section => {
        section.classList.remove('active');
      });

      // Show the selected section
      const selectedSection = document.getElementById(sectionId);
      if (selectedSection) {
        selectedSection.classList.add('active');
      }

    });
  });

</script>



