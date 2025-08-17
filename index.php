<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyPekaa Login</title>
  <link rel="stylesheet" href="css/styles.css" />
  <link rel="icon" href="img/simbol.png" type="image/png">
</head>
<style>
  .logo {
    display: block;
    margin: 0 auto 20px;
    max-width: 300px;
  }

  .logoKkm {
    display: block;
    margin: 0 auto 0px;
    max-width:150px;
  }

  .login-container {
    background-color: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    width: 350px;
  }
  
  .login-container h2 {
    text-align: center;
    color: #7b4f2d;
    margin-bottom: 20px;
  }
  
  .login-container label {
    display: block;
    margin-top: 10px;
    color: #333;
  }
  
  .login-container input[type="text"],
  .login-container input[type="password"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 8px;
  }
  
  .login-container button {
    width: 100%;
    padding: 10px;
    background-color: #5987f4;
    color: #fff;
    border: none;
    border-radius: 8px;
    margin-top: 20px;
    cursor: pointer;
    font-weight: bold;
  }
  
  .login-container button:hover {
    background-color: #e68e6e;
  }
  
  .login-container .footer {
    text-align: center;
    margin-top: 15px;
    font-size: 0.9em;
    color: #666;
  }


</style>
<body>

  <div class="login-container">
  <!-- <img src="img/KKM.png" alt="kkm Logo" class="logoKkm" /> -->
    <img src="img/logo.png" alt="MyPekaa Logo" class="logo" />
    <h2>Clinic Login</h2>
    <form id="loginForm">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required />

      <label for="password">Password</label>
      <input type="password" id="password" name="password" required />

      <button type="submit">Login</button>
    </form>
    <!-- <div class="footer">
      <p>Don't have an account? <a href="register.html">Register</a></p>
    </div> -->
  </div>

</body>
</html>

<script type="module">
  import { db } from "./js/firebase-config.js";
  import { collection, query, where, getDocs } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

  const form = document.getElementById("loginForm");
  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    const clinicRef = collection(db, "clinic");
    const q = query(clinicRef, where("id", "==", username), where("password", "==", password));
    const querySnapshot = await getDocs(q);

    if (!querySnapshot.empty) {
      // Login success
      const doc = querySnapshot.docs[0];
      const clinicData = doc.data();

      // Store clinic ID (or any other info)
      localStorage.setItem("id", clinicData.id);  // Assuming "id" holds the clinic ID

      alert("Login successful!");
      window.location.href = "main.php";
    } else {
      alert("Invalid username or password");
    }
  });


</script>