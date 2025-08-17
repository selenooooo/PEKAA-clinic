<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maklumat Kelahiran</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>

        .section-content {
            max-width: 1800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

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

        .profile-details {
            padding: 30px;
        }

        .profile-details h3 {
            color: #2c3e50;
            font-size: 20px;
            font-weight: 600;
            margin: 30px 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 3px solid #3498db;
            position: relative;
        }

        .profile-details h3::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 50px;
            height: 3px;
            background: #e74c3c;
        }

        .profile-details h3:first-of-type {
            margin-top: 0;
        }

        /* Main Info Tables */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .info-table th {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            width: 200px;
            min-width: 200px;
        }

        .info-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #ecf0f1;
            background: white;
            font-size: 15px;
            color: #2c3e50;
            transition: background-color 0.3s ease;
        }

        .info-table tr:hover td {
            background: #f8f9fa;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        /* Siblings Table */
        .siblings-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .siblings-table thead th {
            background: linear-gradient(135deg, #8e44ad, #9b59b6);
            color: white;
            padding: 15px 12px;
            text-align: center;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .siblings-table tbody td {
            padding: 15px 12px;
            text-align: center;
            border-bottom: 1px solid #ecf0f1;
            font-size: 14px;
            color: #2c3e50;
            transition: background-color 0.3s ease;
        }

        .siblings-table tbody tr:hover td {
            background: #f8f9fa;
        }

        .siblings-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Edit Button Styles */
        .edit-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-left: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
        }

        .edit-btn:hover {
            background: linear-gradient(135deg, #2980b9, #3498db);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
        }

        .edit-btn.save-mode {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
        }

        .edit-btn.save-mode:hover {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        }

        .edit-btn i {
            font-size: 11px;
        }

        /* Input Fields */
        input[type="text"] {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #bdc3c7;
            border-radius: 8px;
            font-size: 14px;
            margin-top: 8px;
            transition: border-color 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        /* Special styling for address and phone rows */
        .editable-row td {
            position: relative;
        }

        .editable-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        /* Loading state */
        .loading {
            color: #95a5a6;
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .section-content {
                border-radius: 15px;
            }

            .section-content h2 {
                font-size: 24px;
                padding: 20px;
            }

            .profile-details {
                padding: 20px;
            }

            .info-table,
            .siblings-table {
                font-size: 13px;
            }

            .info-table th,
            .info-table td {
                padding: 12px 15px;
            }

            .siblings-table th,
            .siblings-table td {
                padding: 12px 8px;
            }

            .info-table th {
                width: 140px;
                min-width: 140px;
            }

            .edit-btn {
                padding: 6px 12px;
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            .siblings-table {
                font-size: 12px;
            }
            
            .siblings-table th,
            .siblings-table td {
                padding: 10px 6px;
            }

            .profile-details h3 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div id="birth-info" class="section-content">
        <h2>Maklumat Kelahiran</h2>
        <div class="profile-details">
            <!-- Sosiodemografi Section -->
            <h3>SOSIODEMOGRAFI</h3>
            <table class="info-table">
                <tr><th>Nama Anak</th><td id="nama-anak" class="loading">Loading...</td></tr>
                <tr><th>MyKid</th><td id="ic-anak" class="loading">Loading...</td></tr>
                <tr><th>Jantina</th><td id="jantina" class="loading">Loading...</td></tr>
                <tr><th>Etnik</th><td id="etnik" class="loading">Loading...</td></tr>
                <tr><th>Nama Ibu</th><td id="nama-ibu" class="loading">Loading...</td></tr>
                <tr><th>IC Ibu</th><td id="ic-ibu" class="loading">Loading...</td></tr>
                <tr><th>Nama Bapa</th><td id="nama-bapa" class="loading">Loading...</td></tr>
                <tr><th>IC Bapa</th><td id="ic-bapa" class="loading">Loading...</td></tr>
                <tr class="editable-row">
                    <th>Alamat Rumah</th>
                    <td>
                        <div class="editable-content">
                            <span id="alamat-rumah" class="loading">Loading...</span>
                            <button id="edit-alamat-btn" class="edit-btn">
                                <i class="fas fa-pencil-alt"></i> <span>Edit</span>
                            </button>
                        </div>
                        <input type="text" id="input-alamat" style="display:none;">
                    </td>
                </tr>
                <tr class="editable-row">
                    <th>No Telefon</th>
                    <td>
                        <div class="editable-content">
                            <span id="no-telefon" class="loading">Loading...</span>
                            <button id="edit-telefon-btn" class="edit-btn">
                                <i class="fas fa-pencil-alt"></i> <span>Edit</span>
                            </button>
                        </div>
                        <input type="text" id="input-telefon" style="display:none;">
                    </td>
                </tr>
            </table>

            <!-- Maklumat Adik Beradik Section -->
            <h3>Maklumat Adik Beradik</h3>
            <table id="adik-beradik" class="siblings-table">
                <thead>
                    <tr>
                        <th>Tahun Lahir</th>
                        <th>Nama</th>
                        <th>Jantina</th>
                        <th>Masalah Kesihatan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="loading">Loading...</td>
                    </tr>
                </tbody>
            </table>

            <!-- Rekod Antenatal Ibu Section -->
            <h3>Rekod Antenatal Ibu</h3>
            <table class="info-table">
                <tr><th>Kumpulan Darah Ibu</th><td id="darah-ibu" class="loading">Loading...</td></tr>
                <tr><th>Rhesus</th><td id="rhesus" class="loading">Loading...</td></tr>
                <tr><th>VDRL/TPHA</th><td id="vdrl" class="loading">Loading...</td></tr>
                <tr><th>Retroviral</th><td id="retroviral" class="loading">Loading...</td></tr>
                <tr><th>Hepatitis B</th><td id="hepatitis-b" class="loading">Loading...</td></tr>
                <tr><th>Diabetes/GDM</th><td id="diabetes" class="loading">Loading...</td></tr>
                <tr><th>Hypertension/PIH</th><td id="hypertension" class="loading">Loading...</td></tr>
                <tr><th>Thalassemia</th><td id="thalassemia" class="loading">Loading...</td></tr>
            </table>

            <!-- Rekod Kelahiran Section -->
            <h3>Rekod Kelahiran</h3>
            <table class="info-table">
                <tr><th>Tarikh Lahir</th><td id="tarikh-lahir" class="loading">Loading...</td></tr>
                <tr><th>Waktu Lahir</th><td id="waktu-lahir" class="loading">Loading...</td></tr>
                <tr><th>Jangka Masa Kandungan</th><td id="jangka-masa" class="loading">Loading...</td></tr>
                <tr><th>Tempat Lahir</th><td id="tempat-lahir" class="loading">Loading...</td></tr>
                <tr><th>Jenis Kelahiran</th><td id="jenis-kelahiran" class="loading">Loading...</td></tr>
                <tr><th>Komplikasi</th><td id="komplikasi" class="loading">Loading...</td></tr>
                <tr><th>Bilangan Bayi</th><td id="bilangan-bayi" class="loading">Loading...</td></tr>
                <tr><th>Skor Apgar</th><td id="skor-apgar" class="loading">Loading...</td></tr>
                <tr><th>Berat Lahir</th><td id="berat-lahir" class="loading">Loading...</td></tr>
                <tr><th>Panjang Lahir</th><td id="panjang-lahir" class="loading">Loading...</td></tr>
                <tr><th>Lilitan Kepala</th><td id="lilitan-kepala" class="loading">Loading...</td></tr>
                <tr><th>IM Vitamin K Diberi</th><td id="vitamin-k" class="loading">Loading...</td></tr>
            </table>
        </div>
    </div>

    <script type="module">
        import { db } from "./js/firebase-config.js";
        import {
            collection, query, where, getDocs
        } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

        async function fetchChildProfile(childId) {
            try {
                const q = query(collection(db, "birth_child"), where("mykid", "==", childId));
                const querySnapshot = await getDocs(q);

                if (!querySnapshot.empty) {
                    const docSnap = querySnapshot.docs[0];
                    const data = docSnap.data();
                    const currentMyKid = data.mykid;
                    const icIbu = data.icIbu;

                    // Remove loading class and populate data
                    const removeLoading = (id, value) => {
                        const element = document.getElementById(id);
                        if (element) {
                            element.classList.remove('loading');
                            element.textContent = value || "N/A";
                        }
                    };

                    // Display child's personal data
                    removeLoading("nama-anak", data.namaAnak);
                    removeLoading("ic-anak", currentMyKid);
                    removeLoading("jantina", data.jantina);
                    removeLoading("etnik", data.etnik);
                    removeLoading("nama-ibu", data.namaIbu);
                    removeLoading("ic-ibu", icIbu);
                    removeLoading("nama-bapa", data.namaBapa);
                    removeLoading("ic-bapa", data.icBapa);
                    removeLoading("alamat-rumah", data.alamat);
                    removeLoading("no-telefon", data.noTelefon);

                    // Rekod Antenatal Ibu
                    removeLoading("darah-ibu", data.kumpulanDarah);
                    removeLoading("rhesus", data.rhesus);
                    removeLoading("vdrl", data.vdrltpha);
                    removeLoading("retroviral", data.retroviral);
                    removeLoading("hepatitis-b", data.hepatitisB);
                    removeLoading("diabetes", data.diabetes);
                    removeLoading("hypertension", data.hypertension);
                    removeLoading("thalassemia", data.thalassemia);

                    // Rekod Kelahiran
                    if (data.tarikhLahir) {
                        const date = new Date(data.tarikhLahir);
                        removeLoading("tarikh-lahir", date.toLocaleDateString('ms-MY'));
                    } else {
                        removeLoading("tarikh-lahir", "N/A");
                    }
                    
                    removeLoading("waktu-lahir", data.waktuLahir);
                    removeLoading("jangka-masa", data.jangkaMasaKandungan);
                    removeLoading("tempat-lahir", data.tempatLahir);
                    removeLoading("jenis-kelahiran", data.jenisKelahiran);
                    removeLoading("komplikasi", data.komplikasi);
                    removeLoading("bilangan-bayi", data.bilBayi);
                    removeLoading("skor-apgar", data.skorApgar);
                    removeLoading("berat-lahir", data.beratLahir);
                    removeLoading("panjang-lahir", data.panjang);
                    removeLoading("lilitan-kepala", data.liltanKepala);
                    removeLoading("vitamin-k", data.vitaminK);

                    // Fetch siblings with same icIbu
                    const siblingsQuery = query(collection(db, "birth_child"), where("icIbu", "==", icIbu));
                    const siblingSnap = await getDocs(siblingsQuery);
                    const siblingTable = document.getElementById("adik-beradik").querySelector("tbody");
                    siblingTable.innerHTML = "";

                    let hasSibling = false;
                    siblingSnap.forEach(doc => {
                        const sibling = doc.data();
                        if (sibling.mykid !== currentMyKid) {
                            hasSibling = true;

                            // Get the year from the string "YYYY-MM-DD"
                            let tahunLahir = "Tidak Diketahui";
                            if (sibling.tarikhLahir) {
                                tahunLahir = sibling.tarikhLahir.split("-")[0]; // "2021"
                            }

                            siblingTable.innerHTML += `
                                <tr>
                                    <td>${tahunLahir}</td>
                                    <td>${sibling.namaAnak || ""}</td>
                                    <td>${sibling.jantina || ""}</td>
                                    <td>${sibling.masalahKesihatan || "Tiada"}</td>
                                </tr>
                            `;
                        }
                    });

                    if (!hasSibling) {
                        siblingTable.innerHTML = "<tr><td colspan='4'>Tiada maklumat adik beradik</td></tr>";
                    }

                } else {
                    alert("❌ Maklumat tidak dijumpai. Sila semak MyKid.");
                }

            } catch (error) {
                console.error("Error fetching data:", error);
                alert("❌ Ralat semasa memuat data. Sila cuba lagi.");
            }
        }

        // Edit functionality
        function setupEditButtons() {
            const editButtons = [
                { btn: 'edit-alamat-btn', span: 'alamat-rumah', input: 'input-alamat' },
                { btn: 'edit-telefon-btn', span: 'no-telefon', input: 'input-telefon' }
            ];

            editButtons.forEach(({ btn, span, input }) => {
                const button = document.getElementById(btn);
                const spanElement = document.getElementById(span);
                const inputElement = document.getElementById(input);

                button.addEventListener('click', () => {
                    if (button.classList.contains('save-mode')) {
                        // Save mode
                        const newValue = inputElement.value.trim();
                        if (newValue) {
                            spanElement.textContent = newValue;
                            spanElement.style.display = 'inline';
                            inputElement.style.display = 'none';
                            button.classList.remove('save-mode');
                            button.innerHTML = '<i class="fas fa-pencil-alt"></i> <span>Edit</span>';
                        }
                    } else {
                        // Edit mode
                        inputElement.value = spanElement.textContent;
                        spanElement.style.display = 'none';
                        inputElement.style.display = 'block';
                        inputElement.focus();
                        button.classList.add('save-mode');
                        button.innerHTML = '<i class="fas fa-save"></i> <span>Save</span>';
                    }
                });
            });
        }

        // Initialize
        const params = new URLSearchParams(window.location.search);
        const childId = params.get("mykid");
        
        if (childId) {
            fetchChildProfile(childId);
        } else {
            alert("❌ MyKid tidak dijumpai dalam URL. Sila semak pautan.");
        }
        
        setupEditButtons();
    </script>
</body>
</html>