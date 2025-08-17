<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Corporate Dashboard</title>

  <!-- Link to Google Fonts for Roboto and Montserrat -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Montserrat:wght@500;700&display=swap" rel="stylesheet">

  <!-- CSS for styling -->
  <style>
    body {
      font-family: 'Roboto', sans-serif; /* Default font for body text */
      background-color: #f4f4f4;
      color: #333;
      margin: 0;
      padding: 0;
    }

    /* Header styling with Montserrat font */
    header {
      background-color: #4a4aff;
      color: white;
      padding: 20px;
      text-align: center;
      font-family: 'Montserrat', sans-serif; /* Montserrat for headings */
    }

    /* Main content section */
    main {
      padding: 20px;
    }

    h1, h2 {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700; /* Bold headings */
    }

    h2 {
      font-size: 24px;
      margin-top: 40px;
    }

    p {
      font-weight: 400; /* Regular weight for paragraphs */
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 20px;
    }

    .card {
      background-color: white;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
    }

    .card h3 {
      font-family: 'Montserrat', sans-serif;
      font-weight: 500;
    }

    footer {
      background-color: #333;
      color: white;
      text-align: center;
      padding: 10px;
    }
  </style>
</head>

<body>

  <!-- Header Section -->
  <header>
    <h1>Corporate Dashboard</h1>
    <p>Your one-stop solution for managing projects and clients</p>
  </header>

  <!-- Main Content Section -->
  <main>
    <h2>Welcome to the Corporate Dashboard</h2>
    <p>
      Our platform allows you to manage your clients, track project progress, and collaborate with your team seamlessly. 
      Get started by navigating through the sections below.
    </p>

    <div class="card">
      <h3>Project Management</h3>
      <p>Manage all your projects from start to finish. Track deadlines, assign tasks, and monitor progress.</p>
    </div>

    <div class="card">
      <h3>Client Management</h3>
      <p>Keep all your client information in one place. Manage client profiles and interactions easily.</p>
    </div>

    <div class="card">
      <h3>Team Collaboration</h3>
      <p>Collaborate with your team in real-time. Share documents, hold meetings, and track team performance.</p>
    </div>
  </main>

  <!-- Footer Section -->
  <footer>
    <p>&copy; 2025 Corporate Solutions Inc.</p>
  </footer>

</body>
</html>
