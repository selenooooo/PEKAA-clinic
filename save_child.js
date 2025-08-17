import { db } from "./js/firebase-config.js";
import {
  collection,
  doc,
  getDoc,
  setDoc,
  addDoc,
  serverTimestamp
} from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

// 🔒 Save parent details if not already in Firestore
async function saveParentIfNotExists(icIbu, namaIbu) {
  if (!icIbu || !namaIbu) return null;

  const parentRef = doc(db, "user_parent", docId);
  const parentSnap = await getDoc(parentRef);

  if (!parentSnap.exists()) {
    await setDoc(parentRef, {
      nama: namaIbu,
      ic: icIbu,
      timestamp: serverTimestamp()
    });
    return `Maklumat ibu (${namaIbu}) berjaya disimpan.`;
  } else {
    return `Maklumat ibu dengan IC ${icIbu} sudah wujud dalam sistem.`;
  }
}

// 🎯 Register Form Submission
document.getElementById('registerForm').addEventListener('submit', async (event) => {
  event.preventDefault(); // Prevent form submission

  const icIbu = document.getElementById('ic-ibu').value || null;
  const namaIbu = document.getElementById('nama-ibu').value || null;

  // ✨ Save parent if not exists & get prompt
  const parentStatusMessage = await saveParentIfNotExists(icIbu, namaIbu);
  if (parentStatusMessage) {
    alert(parentStatusMessage); // ✅ Display the prompt to user
  }

  // Collect form data
  const formData = {
    mykid: document.getElementById('mykid').value || null,
    namaAnak: document.getElementById('nama-anak').value || null,
    jantina: document.getElementById('jantina').value || null,
    etnik: document.getElementById('etnik').value || null,
    namaIbu,
    icIbu,
    namaBapa: document.getElementById('nama-bapa').value || null,
    icBapa: document.getElementById('ic-bapa').value || null,
    alamat: document.getElementById('alamat').value || null,
    noTelefon: document.getElementById('no-telefon').value || null,
    kumpulanDarah: document.getElementById('kumpulan-darah').value || null,
    rhesus: document.getElementById('rhesus').value || null,
    vdrltpha: document.getElementById('vdrltpha').value || null,
    retroviral: document.getElementById('retroviral').value || null,
    hepatitisB: document.getElementById('hepatitisb').value || null,
    diabetes: document.getElementById('diabetes').value || null,
    hypertension: document.getElementById('hypertension').value || null,
    thalassemia: document.getElementById('thalassemia').value || null,
    tarikhLahir: document.getElementById('tarikh-lahir').value || null,
    waktuLahir: document.getElementById('waktu-lahir').value || null,
    jangkaMasaKandungan: document.getElementById('jangka-masa-kandungan').value || null,
    tempatLahir: document.getElementById('tempat-lahir').value || null,
    jenisKelahiran: document.getElementById('jenis-kelahiran').value || null,
    komplikasi: document.getElementById('komplikasi').value || null,
    bilBayi: document.getElementById('bil-bayi').value || null,
    skorApgar: document.getElementById('skor-apgar').value || null,
    beratLahir: document.getElementById('berat-lahir').value || null,
    panjang: document.getElementById('panjang').value || null,
    liltanKepala: document.getElementById('liltan-kepala').value || null,
    vitaminK: document.getElementById('vitamin-k').value || null,
    timestamp: serverTimestamp()
  };

  try {
    await addDoc(collection(db, "birth_child"), formData);
    alert("Maklumat anak berjaya didaftarkan.");
    document.getElementById('registerForm').reset();
  } catch (error) {
    console.error("Error adding document: ", error);
    alert("Ralat semasa mendaftar maklumat.");
  }
});
