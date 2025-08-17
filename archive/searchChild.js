    import { db } from "../js/firebase-config.js";
    import { getDoc, doc } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

    export async function searchByMyKid() {
      const mykid = document.getElementById("mykid").value.trim();
      if (!mykid) {
        alert("Sila masukkan nombor MyKid.");
        return;
      }

      const docRef = doc(db, "child", mykid);
      const docSnap = await getDoc(docRef);

      if (docSnap.exists()) {
        const data = docSnap.data();
        
        // Fill the form fields with Firestore data
        document.getElementById("jantina").value = data.jantina || "";
        document.getElementById("etnik").value = data.etnik || "";
        document.getElementById("nama-ibu").value = data.nama_ibu || "";
        document.getElementById("ic-ibu").value = data.ic_ibu || "";
        document.getElementById("nama-bapa").value = data.nama_bapa || "";
        document.getElementById("ic-bapa").value = data.ic_bapa || "";
        document.getElementById("alamat").value = data.alamat || "";
        document.getElementById("poskod").value = data.poskod || "";
        document.getElementById("bandar").value = data.bandar || "";
        document.getElementById("telefon").value = data.telefon || "";
        
        document.getElementById("form-section").style.display = "block";
      } else {
        alert("Maklumat tidak dijumpai untuk MyKid: " + mykid);
        document.getElementById("form-section").style.display = "none";
      }
    }
    window.searchByMyKid = searchByMyKid;