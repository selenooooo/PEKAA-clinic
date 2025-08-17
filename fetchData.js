// import { db } from "./js/firebase-config.js";
// import { collection, query, where, getDocs } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

// async function fetchChildProfile(childId) {
//   if (!childId || childId.length !== 12) {
//     alert("❗ Sila masukkan MyKid 12 digit yang sah.");
//     return;
//   }

//   const q = query(collection(db, "birth_child"), where("mykid", "==", childId));
//   const querySnapshot = await getDocs(q);

//   if (!querySnapshot.empty) {
//     const data = querySnapshot.docs[0].data();

//     // ✅ Open popup
//     const popup = window.open(
//       `child_profile.php?mykid=${childId}`,
//       "childProfilePopup",
//       "width=1200,height=800,scrollbars=yes,resizable=yes"
//     );

//     if (popup) {
//       popup.focus();

//       // ✅ Clear input and result table after popup is opened
//       document.getElementById("search-ic-ibu").value = "";
//       document.getElementById("ibu-child-result").innerHTML = "";

//     } else {
//       alert("⚠️ Popup disekat oleh pelayar. Sila benarkan popup untuk laman ini.");
//     }

//   } else {
//     alert("❌ Maklumat tidak dijumpai. Sila semak MyKid.");
//   }
// }

// window.fetchChildProfile = fetchChildProfile;
