<!-- 
  <style>
.chart-controls {
  padding: 20px 30px;
  display: flex;
  align-items: center;
  gap: 15px;
  flex-wrap: wrap;
}

.chart-controls label {
  font-weight: 600;
  font-size: 14px;
  color: #2c3e50;
}

.chart-controls select {
  padding: 10px 15px;
  border: 2px solid #bdc3c7;
  border-radius: 8px;
  font-size: 14px;
  color: #2c3e50;
  background: white;
  cursor: pointer;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.chart-controls select:focus {
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
  outline: none;
}

.chart-controls select:disabled {
  background: #f8f9fa;
  cursor: not-allowed;
}

#gender {
  display: none; /* Keep hidden as per original code */
}

canvas {
  max-width: 100%;
  margin: 0 30px 30px;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  background: white;
}

/* Responsive Design */
@media (max-width: 768px) {
  .section-content {
    margin: 10px;
    border-radius: 15px;
  }

  .section-content h2 {
    font-size: 20px;
    padding: 20px;
  }

  .chart-controls {
    padding: 15px;
    flex-direction: column;
    align-items: flex-start;
  }

  .chart-controls select {
    width: 100%;
    padding: 8px 12px;
    font-size: 13px;
  }

  canvas {
    margin: 0 15px 20px;
  }
}

@media (max-width: 480px) {
  .section-content h2 {
    font-size: 18px;
  }

  .chart-controls label {
    font-size: 13px;
  }

  .chart-controls select {
    font-size: 12px;
  }
}
  </style>

<div id="zskor" class="section-content">
  <h2>Graf Z-Score Berat (0-24 Bulan): <span id="genderLabel"></span></h2>
  <div class="chart-controls">
    <label for="chartType">Jenis Graf: </label>
    <select id="chartType">
      <option value="berat">Berat</option>    
      <option value="panjang">Panjang</option>    
      <option value="bmi">BMI</option>
      <option value="lilitan">Lilitan Kepala</option>
    </select>
    <select id="gender">
      <option value="lelaki">Lelaki</option>
      <option value="perempuan">Perempuan</option>
    </select>
  </div>
  <canvas id="growthChart" width="800" height="400"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="module">
import { db } from "./js/firebase-config.js";
import {
  collection,
  query,
  where,
  getDocs,
  doc,
  getDoc
} from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";

const zScoreBerat = {
  lelaki: {
    label: "Berat (kg)",
    minus3SD: [2.1,2.9,3.8,4.4,4.9,5.3,5.7,5.9,6.2,6.4,6.6,6.8,6.9,7.1,7.2,7.4,7.5,7.7,7.8,8.0,8.1,8.2,8.4,8.5,8.6],
    minus2SD: [2.5,3.4,4.3,5.0,5.6,6.0,6.4,6.7,6.9,7.1,7.4,7.6,7.7,7.9,8.1,8.3,8.4,8.6,8.8,8.9,9.1,9.2,9.4,9.5,9.7],
    median:   [3.3,4.5,5.6,6.4,7.0,7.5,7.9,8.3,8.6,8.9,9.2,9.4,9.6,9.9,10.1,10.3,10.5,10.7,10.9,11.1,11.3,11.5,11.8,12.0,12.2],
    plus2SD:  [4.4,5.8,7.1,8.0,8.7,9.3,9.8,10.3,10.7,11.0,11.4,11.7,12.0,12.3,12.6,12.8,13.1,13.4,13.7,13.9,14.2,14.5,14.7,15.0,15.3]
  },
  perempuan: {
    label: "Berat (kg)",
    minus3SD: [2.0,2.7,3.4,4.0,4.4,4.8,5.1,5.3,5.6,5.8,5.9,6.1,6.3,6.4,6.6,6.7,6.9,7.0,7.2,7.3,7.5,7.6,7.8,7.9,8.1],
    minus2SD: [2.4,3.2,3.9,4.5,5.0,5.4,5.7,6.0,6.3,6.5,6.7,6.9,7.0,7.2,7.4,7.6,7.7,7.9,8.1,8.2,8.4,8.6,8.7,8.9,9.0],
    median:   [3.2,4.2,5.1,5.8,6.4,6.9,7.3,7.6,7.9,8.2,8.5,8.7,8.9,9.2,9.4,9.6,9.8,10.0,10.2,10.4,10.6,10.9,11.1,11.3,11.5],
    plus2SD:  [4.2,5.5,6.6,7.5,8.2,8.8,9.3,9.8,10.2,10.5,10.9,11.2,11.5,11.8,12.1,12.4,12.6,12.9,13.2,13.5,13.7,14.0,14.3,14.6,14.8]
  }
};

const zScorePanjang = {
  lelaki: {
    label: "Panjang (cm)",
    minus3SD: [44.2, 48.9, 52.4, 55.3, 57.6, 59.6, 61.2, 62.7, 64.0, 65.2, 66.4, 67.6, 68.6, 69.6, 70.6, 71.6, 72.5, 73.3, 74.2, 75.0, 75.8, 76.5, 77.2, 78.0, 78.7],
    minus2SD: [46.1, 50.8, 54.4, 57.3, 59.7, 61.7, 63.3, 64.8, 66.2, 67.5, 68.7, 69.9, 71.0, 72.1, 73.1, 74.1, 75.0, 76.0, 76.9, 77.7, 78.6, 79.4, 80.2, 81.0, 81.7],
    median:   [49.9, 54.7, 58.4, 61.4, 63.9, 65.9, 67.6, 69.2, 70.6, 72.0, 73.3, 74.5, 75.7, 76.9, 78.0, 79.1, 80.2, 81.2, 82.3, 83.2, 84.2, 85.1, 86.0, 86.9, 87.8],
    plus2SD:  [53.7, 58.6, 62.4, 65.5, 68.0, 70.1, 71.9, 73.5, 75.0, 76.5, 77.9, 79.2, 80.5, 81.8, 83.0, 84.2, 85.4, 86.5, 87.7, 88.8, 89.8, 90.9, 91.9, 92.9, 93.9]
  },
  perempuan: {
    label: "Panjang (cm)",
    minus3SD: [43.6, 47.8, 51.0, 53.5, 55.6, 57.4, 58.9, 60.3, 61.7, 62.9, 64.1, 65.2, 66.3, 67.3, 68.3, 69.3, 70.2, 71.1, 72.0, 72.8, 73.7, 74.5, 75.2, 76.0, 76.7],
    minus2SD: [45.4, 49.8, 53.0, 55.6, 57.8, 59.6, 61.2, 62.7, 64.0, 65.3, 66.5, 67.7, 68.9, 70.0, 71.0, 72.0, 73.0, 74.0, 74.9, 75.8, 76.7, 77.5, 78.4, 79.2, 80.0],
    median:   [49.1, 53.7, 57.1, 59.8, 62.1, 64.0, 65.7, 67.3, 68.7, 70.1, 71.5, 72.8, 74.0, 75.2, 76.4, 77.5, 78.6, 79.7, 80.7, 81.7, 82.7, 83.7, 84.6, 85.5, 86.4],
    plus2SD:  [52.9, 57.6, 61.1, 64.0, 66.4, 68.5, 70.3, 71.9, 73.5, 75.0, 76.4, 77.8, 79.2, 80.5, 81.7, 83.0, 84.2, 85.4, 86.5, 87.6, 88.7, 89.8, 90.8, 91.9, 92.9]
  }
};

const zScoreBMI = {
  perempuan: {
    label: "BMI-for-age (Perempuan)",
    minus3SD: [10.1, 10.8, 11.8, 12.4, 12.7, 12.9, 13.0, 13.0, 13.0, 12.9, 12.9, 12.8, 12.7, 12.6, 12.6, 12.5, 12.4, 12.4, 12.3, 12.3, 12.2, 12.2, 12.2, 12.2, 12.1],
    minus2SD: [11.1, 12.0, 13.0, 13.6, 13.9, 14.1, 14.1, 14.2, 14.1, 14.1, 14.0, 13.9, 13.8, 13.7, 13.6, 13.5, 13.5, 13.4, 13.3, 13.3, 13.2, 13.2, 13.1, 13.1, 13.1],
    median:   [13.3, 14.6, 15.8, 16.4, 16.7, 16.8, 16.9, 16.9, 16.8, 16.7, 16.6, 16.5, 16.4, 16.2, 16.1, 16.0, 15.9, 15.8, 15.7, 15.7, 15.6, 15.5, 15.5, 15.4, 15.4],
    plus2SD:  [16.1, 17.5, 19.0, 19.7, 20.0, 20.2, 20.3, 20.3, 20.2, 20.1, 19.9, 19.8, 19.6, 19.5, 19.3, 19.2, 19.1, 18.9, 18.8, 18.8, 18.7, 18.6, 18.5, 18.5, 18.4]
  },
  lelaki: {
    label: "BMI-for-age (Lelaki)",
    minus3SD: [10.2, 11.3, 12.5, 13.1, 13.4, 13.5, 13.6, 13.7, 13.6, 13.6, 13.5, 13.4, 13.4, 13.3, 13.2, 13.1, 13.1, 13.0, 12.9, 12.9, 12.8, 12.8, 12.7, 12.7, 12.7],
    minus2SD: [11.1, 12.4, 13.7, 14.3, 14.5, 14.7, 14.7, 14.8, 14.7, 14.7, 14.6, 14.5, 14.4, 14.3, 14.2, 14.1, 14.0, 13.9, 13.9, 13.8, 13.7, 13.7, 13.6, 13.6, 13.6],
    median:   [13.4, 14.9, 16.3, 16.9, 17.2, 17.3, 17.3, 17.3, 17.3, 17.2, 17.0, 16.9, 16.8, 16.7, 16.6, 16.4, 16.3, 16.2, 16.1, 16.1, 16.0, 15.9, 15.8, 15.8, 15.7],
    plus2SD:  [16.3, 17.8, 19.4, 20.0, 20.3, 20.5, 20.5, 20.5, 20.4, 20.3, 20.1, 20.0, 19.8, 19.7, 19.5, 19.4, 19.3, 19.1, 19.0, 18.9, 18.8, 18.7, 18.7, 18.6, 18.5]
  }
};

const zScoreHC = {
  perempuan: {
    label: "Head circumference-for-age (Perempuan)",
    minus3SD: [30.3, 33.0, 34.6, 35.8, 36.8, 37.6, 38.3, 38.9, 39.4, 39.8, 40.2, 40.5, 40.8, 41.1, 41.3, 41.5, 41.7, 41.9, 42.1, 42.3, 42.4, 42.6, 42.7, 42.9, 43.0],
    minus2SD: [31.5, 34.2, 35.8, 37.1, 38.1, 38.9, 39.6, 40.2, 40.7, 41.2, 41.5, 41.9, 42.2, 42.4, 42.7, 42.9, 43.1, 43.3, 43.5, 43.6, 43.8, 44.0, 44.1, 44.3, 44.4],
    median:   [33.9, 36.5, 38.3, 39.5, 40.6, 41.5, 42.2, 42.8, 43.4, 43.8, 44.2, 44.6, 44.9, 45.2, 45.4, 45.7, 45.9, 46.1, 46.2, 46.4, 46.6, 46.7, 46.9, 47.0, 47.2],
    plus2SD:  [36.2, 38.9, 40.7, 42.0, 43.1, 44.0, 44.8, 45.5, 46.0, 46.5, 46.9, 47.3, 47.6, 47.9, 48.2, 48.4, 48.6, 48.8, 49.0, 49.2, 49.4, 49.5, 49.7, 49.8, 50.0]
  },
  lelaki: {
    label: "Head circumference-for-age (Lelaki)",
    minus3SD: [30.7, 33.8, 35.6, 37.0, 38.0, 38.9, 39.7, 40.3, 40.8, 41.2, 41.6, 41.9, 42.2, 42.5, 42.7, 42.9, 43.1, 43.2, 43.4, 43.5, 43.7, 43.8, 43.9, 44.1, 44.2],
    minus2SD: [31.9, 34.9, 36.8, 38.1, 39.2, 40.1, 40.9, 41.5, 42.0, 42.5, 42.9, 43.2, 43.5, 43.8, 44.0, 44.2, 44.4, 44.6, 44.7, 44.9, 45.0, 45.2, 45.3, 45.4, 45.5],
    median:   [34.5, 37.3, 39.1, 40.5, 41.6, 42.6, 43.3, 44.0, 44.5, 45.0, 45.4, 45.8, 46.1, 46.3, 46.6, 46.8, 47.0, 47.2, 47.4, 47.5, 47.7, 47.8, 48.0, 48.1, 48.3],
    plus2SD:  [37.0, 39.6, 41.5, 42.9, 44.0, 45.0, 45.8, 46.4, 47.0, 47.5, 47.9, 48.3, 48.6, 48.9, 49.2, 49.4, 49.6, 49.8, 50.0, 50.2, 50.4, 50.5, 50.7, 50.8, 51.0]
  }
};

const months = Array.from({ length: 25 }, (_, i) => i);
const mykid = new URLSearchParams(window.location.search).get("mykid");
let chart = null;

// Load birth_child data
async function getGender() {
  const q = query(collection(db, "birth_child"), where("mykid", "==", mykid));
  const snapshot = await getDocs(q);
  if (!snapshot.empty) {
    const data = snapshot.docs[0].data();
    return data.jantina?.toLowerCase() === "perempuan" ? "perempuan" : "lelaki";
  }
  return "lelaki"; // fallback default
}

// Draw chart
async function loadChart(gender) {
  const type = document.getElementById("chartType").value;
  const q = query(collection(db, "checkup_month"), where("mykid", "==", mykid));
  const querySnapshot = await getDocs(q);
  const userData = [];

  querySnapshot.forEach(doc => {
    const data = doc.data();
    if (data.month !== undefined && (
        (type === "berat" && data.berat !== undefined) ||
        (type === "panjang" && data.panjang !== undefined) ||
        (type === "bmi" && data.bmi !== undefined) ||
        (type === "lilitan" && data.lilitan_kepala !== undefined)
    )) {
        userData.push({
            x: data.month,
            y: type === "berat" ? data.berat :
               type === "panjang" ? data.panjang :
               type === "bmi" ? data.bmi :
               data.lilitan_kepala
        });
    }
  });

  // Sort userData by month (x value) to ensure proper line connections
  userData.sort((a, b) => a.x - b.x);

  const set =
    type === "berat" ? zScoreBerat[gender] :
    type === "panjang" ? zScorePanjang[gender] :
    type === "bmi" ? zScoreBMI[gender] :
    zScoreHC[gender];
    
  const datasets = [
    {
      label: "-3 SD", data: set.minus3SD, borderColor: "red", fill: false, borderDash: [5, 5]
    },
    {
      label: "-2 SD", data: set.minus2SD, borderColor: "orange", fill: false, borderDash: [5, 5]
    },
    {
      label: "Median", data: set.median, borderColor: "green", fill: false, borderWidth: 2
    },
    {
      label: "+2 SD", data: set.plus2SD, borderColor: "blue", fill: false, borderDash: [5, 5]
    },
    {
      label: `Data Anak (${set.label})`,
      data: userData,
      borderColor: "black",
      backgroundColor: "black",
      pointRadius: 5,
      fill: false,
      type: "line"
    }
  ];

  const config = {
    type: "line",
    data: {
      labels: months,
      datasets: datasets
    },
    options: {
      responsive: true,
      scales: {
        x: {
          title: { display: true, text: "Umur (bulan)" }
        },
        y: {
          title: { display: true, text: set.label },
          suggestedMin: Math.min(...set.minus3SD),
          suggestedMax: Math.max(...set.plus2SD)
        }
      }
    }
  };

  config.data.datasets[0].data = set.minus3SD;
  config.data.datasets[1].data = set.minus2SD;
  config.data.datasets[2].data = set.median;
  config.data.datasets[3].data = set.plus2SD;
  config.data.datasets[4].data = userData;
  config.options.scales.y.title.text = set.label;
  config.options.scales.y.suggestedMin = Math.min(...set.minus3SD);
  config.options.scales.y.suggestedMax = Math.max(...set.plus2SD);
  config.data.datasets[4].label = `Data Anak (${set.label})`;

  if (chart) chart.destroy();
  chart = new Chart(document.getElementById("growthChart").getContext("2d"), config);
}

// Init
getGender().then(gender => {
  document.getElementById("gender").value = gender;
  document.getElementById("gender").disabled = true;
  document.getElementById("genderLabel").textContent =
  gender === "lelaki" ? "Lelaki" : "Perempuan";

  loadChart(gender);
});

document.getElementById("chartType").addEventListener("change", () => {
  const gender = document.getElementById("gender").value;
  loadChart(gender);
});

</script> -->

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Graf Pertumbuhan dengan AI Diagnosis</title>
    <style>
        .chart-controls {
            padding: 20px 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .chart-controls label {
            font-weight: 600;
            font-size: 14px;
            color: #2c3e50;
        }

        .chart-controls select {
            padding: 10px 15px;
            border: 2px solid #bdc3c7;
            border-radius: 8px;
            font-size: 14px;
            color: #2c3e50;
            background: white;
            cursor: pointer;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .chart-controls select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            outline: none;
        }

        .chart-controls select:disabled {
            background: #f8f9fa;
            cursor: not-allowed;
        }

        #gender {
            display: none;
        }

        canvas {
            max-width: 100%;
            margin: 0 30px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            background: white;
        }

        /* AI Diagnosis Section */
        .ai-diagnosis {
            margin: 20px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            color: white;
        }

        .ai-diagnosis h3 {
            margin: 0 0 20px 0;
            font-size: 24px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ai-icon {
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .diagnosis-content {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .loading {
            display: flex;
            align-items: center;
            gap: 10px;
            font-style: italic;
            opacity: 0.8;
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .diagnosis-text {
            line-height: 1.6;
            font-size: 16px;
        }

        .diagnosis-text h4 {
            color: #ffd700;
            margin: 20px 0 10px 0;
            font-size: 18px;
        }

        .diagnosis-text ul {
            margin: 10px 0;
            padding-left: 20px;
        }

        .diagnosis-text li {
            margin: 8px 0;
        }

        .status-indicator {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            margin-right: 10px;
        }

        .status-normal {
            background: rgba(46, 204, 113, 0.8);
        }

        .status-warning {
            background: rgba(241, 196, 15, 0.8);
        }

        .status-danger {
            background: rgba(113, 39, 31, 0.8);
        }

        .error-message {
            color:rgb(110, 37, 37);
            background: rgba(255, 107, 107, 0.1);
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #ff6b6b;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .section-content {
                margin: 10px;
                border-radius: 15px;
            }

            .section-content h2 {
                font-size: 20px;
                padding: 20px;
            }

            .chart-controls {
                padding: 15px;
                flex-direction: column;
                align-items: flex-start;
            }

            .chart-controls select {
                width: 100%;
                padding: 8px 12px;
                font-size: 13px;
            }

            canvas {
                margin: 0 15px 20px;
            }

            .ai-diagnosis {
                margin: 15px;
                padding: 20px;
            }

            .ai-diagnosis h3 {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .section-content h2 {
                font-size: 18px;
            }

            .chart-controls label {
                font-size: 13px;
            }

            .chart-controls select {
                font-size: 12px;
            }

            .diagnosis-text {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div id="zskor" class="section-content">
        <h2>Graf Z-Score Berat (0-24 Bulan): <span id="genderLabel"></span></h2>
        <div class="chart-controls">
            <label for="chartType">Jenis Graf: </label>
            <select id="chartType">
                <option value="berat">Berat</option>    
                <option value="panjang">Panjang</option>    
                <option value="bmi">BMI</option>
                <option value="lilitan">Lilitan Kepala</option>
            </select>
            <select id="gender">
                <option value="lelaki">Lelaki</option>
                <option value="perempuan">Perempuan</option>
            </select>
        </div>
        <canvas id="growthChart" width="800" height="400"></canvas>
        
        <!-- AI Diagnosis Section -->
        <div class="ai-diagnosis">
            <h3>
                <span class="ai-icon">🤖</span>
                AI Diagnosis & Cadangan Rawatan
            </h3>
            <div class="diagnosis-content">
                <div id="diagnosisLoading" class="loading">
                    <div class="spinner"></div>
                    Menganalisis data pertumbuhan...
                </div>
                <div id="diagnosisResult" class="diagnosis-text" style="display: none;"></div>
                <div id="diagnosisError" class="error-message" style="display: none;"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script type="module">
        import { db } from "./js/firebase-config.js";
        import {
          collection,
          query,
          where,
          getDocs,
          doc,
          getDoc
        } from "https://www.gstatic.com/firebasejs/9.17.2/firebase-firestore.js";
        
        const zScoreBerat = {
            lelaki: {
                label: "Berat (kg)",
                minus3SD: [2.1,2.9,3.8,4.4,4.9,5.3,5.7,5.9,6.2,6.4,6.6,6.8,6.9,7.1,7.2,7.4,7.5,7.7,7.8,8.0,8.1,8.2,8.4,8.5,8.6],
                minus2SD: [2.5,3.4,4.3,5.0,5.6,6.0,6.4,6.7,6.9,7.1,7.4,7.6,7.7,7.9,8.1,8.3,8.4,8.6,8.8,8.9,9.1,9.2,9.4,9.5,9.7],
                median:   [3.3,4.5,5.6,6.4,7.0,7.5,7.9,8.3,8.6,8.9,9.2,9.4,9.6,9.9,10.1,10.3,10.5,10.7,10.9,11.1,11.3,11.5,11.8,12.0,12.2],
                plus2SD:  [4.4,5.8,7.1,8.0,8.7,9.3,9.8,10.3,10.7,11.0,11.4,11.7,12.0,12.3,12.6,12.8,13.1,13.4,13.7,13.9,14.2,14.5,14.7,15.0,15.3]
            },
            perempuan: {
                label: "Berat (kg)",
                minus3SD: [2.0,2.7,3.4,4.0,4.4,4.8,5.1,5.3,5.6,5.8,5.9,6.1,6.3,6.4,6.6,6.7,6.9,7.0,7.2,7.3,7.5,7.6,7.8,7.9,8.1],
                minus2SD: [2.4,3.2,3.9,4.5,5.0,5.4,5.7,6.0,6.3,6.5,6.7,6.9,7.0,7.2,7.4,7.6,7.7,7.9,8.1,8.2,8.4,8.6,8.7,8.9,9.0],
                median:   [3.2,4.2,5.1,5.8,6.4,6.9,7.3,7.6,7.9,8.2,8.5,8.7,8.9,9.2,9.4,9.6,9.8,10.0,10.2,10.4,10.6,10.9,11.1,11.3,11.5],
                plus2SD:  [4.2,5.5,6.6,7.5,8.2,8.8,9.3,9.8,10.2,10.5,10.9,11.2,11.5,11.8,12.1,12.4,12.6,12.9,13.2,13.5,13.7,14.0,14.3,14.6,14.8]
            }
        };

        const zScorePanjang = {
            lelaki: {
                label: "Panjang (cm)",
                minus3SD: [44.2, 48.9, 52.4, 55.3, 57.6, 59.6, 61.2, 62.7, 64.0, 65.2, 66.4, 67.6, 68.6, 69.6, 70.6, 71.6, 72.5, 73.3, 74.2, 75.0, 75.8, 76.5, 77.2, 78.0, 78.7],
                minus2SD: [46.1, 50.8, 54.4, 57.3, 59.7, 61.7, 63.3, 64.8, 66.2, 67.5, 68.7, 69.9, 71.0, 72.1, 73.1, 74.1, 75.0, 76.0, 76.9, 77.7, 78.6, 79.4, 80.2, 81.0, 81.7],
                median:   [49.9, 54.7, 58.4, 61.4, 63.9, 65.9, 67.6, 69.2, 70.6, 72.0, 73.3, 74.5, 75.7, 76.9, 78.0, 79.1, 80.2, 81.2, 82.3, 83.2, 84.2, 85.1, 86.0, 86.9, 87.8],
                plus2SD:  [53.7, 58.6, 62.4, 65.5, 68.0, 70.1, 71.9, 73.5, 75.0, 76.5, 77.9, 79.2, 80.5, 81.8, 83.0, 84.2, 85.4, 86.5, 87.7, 88.8, 89.8, 90.9, 91.9, 92.9, 93.9]
            },
            perempuan: {
                label: "Panjang (cm)",
                minus3SD: [43.6, 47.8, 51.0, 53.5, 55.6, 57.4, 58.9, 60.3, 61.7, 62.9, 64.1, 65.2, 66.3, 67.3, 68.3, 69.3, 70.2, 71.1, 72.0, 72.8, 73.7, 74.5, 75.2, 76.0, 76.7],
                minus2SD: [45.4, 49.8, 53.0, 55.6, 57.8, 59.6, 61.2, 62.7, 64.0, 65.3, 66.5, 67.7, 68.9, 70.0, 71.0, 72.0, 73.0, 74.0, 74.9, 75.8, 76.7, 77.5, 78.4, 79.2, 80.0],
                median:   [49.1, 53.7, 57.1, 59.8, 62.1, 64.0, 65.7, 67.3, 68.7, 70.1, 71.5, 72.8, 74.0, 75.2, 76.4, 77.5, 78.6, 79.7, 80.7, 81.7, 82.7, 83.7, 84.6, 85.5, 86.4],
                plus2SD:  [52.9, 57.6, 61.1, 64.0, 66.4, 68.5, 70.3, 71.9, 73.5, 75.0, 76.4, 77.8, 79.2, 80.5, 81.7, 83.0, 84.2, 85.4, 86.5, 87.6, 88.7, 89.8, 90.8, 91.9, 92.9]
            }
        };

        const zScoreBMI = {
            perempuan: {
                label: "BMI-for-age (Perempuan)",
                minus3SD: [10.1, 10.8, 11.8, 12.4, 12.7, 12.9, 13.0, 13.0, 13.0, 12.9, 12.9, 12.8, 12.7, 12.6, 12.6, 12.5, 12.4, 12.4, 12.3, 12.3, 12.2, 12.2, 12.2, 12.2, 12.1],
                minus2SD: [11.1, 12.0, 13.0, 13.6, 13.9, 14.1, 14.1, 14.2, 14.1, 14.1, 14.0, 13.9, 13.8, 13.7, 13.6, 13.5, 13.5, 13.4, 13.3, 13.3, 13.2, 13.2, 13.1, 13.1, 13.1],
                median:   [13.3, 14.6, 15.8, 16.4, 16.7, 16.8, 16.9, 16.9, 16.8, 16.7, 16.6, 16.5, 16.4, 16.2, 16.1, 16.0, 15.9, 15.8, 15.7, 15.7, 15.6, 15.5, 15.5, 15.4, 15.4],
                plus2SD:  [16.1, 17.5, 19.0, 19.7, 20.0, 20.2, 20.3, 20.3, 20.2, 20.1, 19.9, 19.8, 19.6, 19.5, 19.3, 19.2, 19.1, 18.9, 18.8, 18.8, 18.7, 18.6, 18.5, 18.5, 18.4]
            },
            lelaki: {
                label: "BMI-for-age (Lelaki)",
                minus3SD: [10.2, 11.3, 12.5, 13.1, 13.4, 13.5, 13.6, 13.7, 13.6, 13.6, 13.5, 13.4, 13.4, 13.3, 13.2, 13.1, 13.1, 13.0, 12.9, 12.9, 12.8, 12.8, 12.7, 12.7, 12.7],
                minus2SD: [11.1, 12.4, 13.7, 14.3, 14.5, 14.7, 14.7, 14.8, 14.7, 14.7, 14.6, 14.5, 14.4, 14.3, 14.2, 14.1, 14.0, 13.9, 13.9, 13.8, 13.7, 13.7, 13.6, 13.6, 13.6],
                median:   [13.4, 14.9, 16.3, 16.9, 17.2, 17.3, 17.3, 17.3, 17.3, 17.2, 17.0, 16.9, 16.8, 16.7, 16.6, 16.4, 16.3, 16.2, 16.1, 16.1, 16.0, 15.9, 15.8, 15.8, 15.7],
                plus2SD:  [16.3, 17.8, 19.4, 20.0, 20.3, 20.5, 20.5, 20.5, 20.4, 20.3, 20.1, 20.0, 19.8, 19.7, 19.5, 19.4, 19.3, 19.1, 19.0, 18.9, 18.8, 18.7, 18.7, 18.6, 18.5]
            }
        };

        const zScoreHC = {
            perempuan: {
                label: "Head circumference-for-age (Perempuan)",
                minus3SD: [30.3, 33.0, 34.6, 35.8, 36.8, 37.6, 38.3, 38.9, 39.4, 39.8, 40.2, 40.5, 40.8, 41.1, 41.3, 41.5, 41.7, 41.9, 42.1, 42.3, 42.4, 42.6, 42.7, 42.9, 43.0],
                minus2SD: [31.5, 34.2, 35.8, 37.1, 38.1, 38.9, 39.6, 40.2, 40.7, 41.2, 41.5, 41.9, 42.2, 42.4, 42.7, 42.9, 43.1, 43.3, 43.5, 43.6, 43.8, 44.0, 44.1, 44.3, 44.4],
                median:   [33.9, 36.5, 38.3, 39.5, 40.6, 41.5, 42.2, 42.8, 43.4, 43.8, 44.2, 44.6, 44.9, 45.2, 45.4, 45.7, 45.9, 46.1, 46.2, 46.4, 46.6, 46.7, 46.9, 47.0, 47.2],
                plus2SD:  [36.2, 38.9, 40.7, 42.0, 43.1, 44.0, 44.8, 45.5, 46.0, 46.5, 46.9, 47.3, 47.6, 47.9, 48.2, 48.4, 48.6, 48.8, 49.0, 49.2, 49.4, 49.5, 49.7, 49.8, 50.0]
            },
            lelaki: {
                label: "Head circumference-for-age (Lelaki)",
                minus3SD: [30.7, 33.8, 35.6, 37.0, 38.0, 38.9, 39.7, 40.3, 40.8, 41.2, 41.6, 41.9, 42.2, 42.5, 42.7, 42.9, 43.1, 43.2, 43.4, 43.5, 43.7, 43.8, 43.9, 44.1, 44.2],
                minus2SD: [31.9, 34.9, 36.8, 38.1, 39.2, 40.1, 40.9, 41.5, 42.0, 42.5, 42.9, 43.2, 43.5, 43.8, 44.0, 44.2, 44.4, 44.6, 44.7, 44.9, 45.0, 45.2, 45.3, 45.4, 45.5],
                median:   [34.5, 37.3, 39.1, 40.5, 41.6, 42.6, 43.3, 44.0, 44.5, 45.0, 45.4, 45.8, 46.1, 46.3, 46.6, 46.8, 47.0, 47.2, 47.4, 47.5, 47.7, 47.8, 48.0, 48.1, 48.3],
                plus2SD:  [37.0, 39.6, 41.5, 42.9, 44.0, 45.0, 45.8, 46.4, 47.0, 47.5, 47.9, 48.3, 48.6, 48.9, 49.2, 49.4, 49.6, 49.8, 50.0, 50.2, 50.4, 50.5, 50.7, 50.8, 51.0]
            }
        };

        const months = Array.from({ length: 25 }, (_, i) => i);
        const mykid = new URLSearchParams(window.location.search).get("mykid");
        let chart = null;
        let currentGender = 'lelaki';

        // Load birth_child data
        async function getGender() {
            const q = query(collection(db, "birth_child"), where("mykid", "==", mykid));
            const snapshot = await getDocs(q);
            if (!snapshot.empty) {
                const data = snapshot.docs[0].data();
                return data.jantina?.toLowerCase() === "perempuan" ? "perempuan" : "lelaki";
            }
            return "lelaki"; // fallback default
        }

        // AI Analysis function
        async function analyzeGrowthData(childData, zScoreData, chartType, gender, childAge) {
            const loadingEl = document.getElementById('diagnosisLoading');
            const resultEl = document.getElementById('diagnosisResult');
            const errorEl = document.getElementById('diagnosisError');
            
            loadingEl.style.display = 'flex';
            resultEl.style.display = 'none';
            errorEl.style.display = 'none';

            try {
                // Prepare data for AI analysis
                const analysisData = prepareAnalysisData(childData, zScoreData, chartType, gender, childAge);
                
                const response = await fetch('https://api.openai.com/v1/chat/completions', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': ''
                    },
                    body: JSON.stringify({
                        model: "gpt-3.5-turbo",
                        messages: [
                            {
                                role: "system",
                                content: `Anda adalah pakar pediatrik dan ahli pemakanan kanak-kanak yang berpengalaman. Sila berikan analisis dan cadangan berdasarkan data pertumbuhan Z-score yang diberikan. Berikan respons dalam Bahasa Melayu yang mudah difahami untuk jururawat dan doktor bagi menasihati ibu bapa.

Berikan respons dalam format berikut:
1. Status Pertumbuhan (gunakan emoji dan warna untuk menunjukkan status)
2. Analisis Mendalam 
3. Cadangan Rawatan/Tindakan
4. Nasihat untuk Ibu Bapa
5. Tanda Bahaya (jika ada)

Gunakan panduan Z-score ini:
- Z-score > +2SD: Berlebihan berat/tinggi (perlu perhatian)
- Z-score antara -2SD hingga +2SD: Normal
- Z-score < -2SD: Kurang berat/tinggi (perlu tindakan)
- Z-score < -3SD: Sangat kurang berat/tinggi (perlu tindakan segera)`
                            },
                            {
                                role: "user",
                                content: `Sila analisis data pertumbuhan kanak-kanak ini:

**Maklumat Asas:**
- Jantina: ${gender === 'lelaki' ? 'Lelaki' : 'Perempuan'}
- Jenis Pengukuran: ${chartType === 'berat' ? 'Berat Badan' : chartType === 'panjang' ? 'Panjang/Tinggi' : chartType === 'bmi' ? 'BMI' : 'Lilitan Kepala'}
- Umur Terkini: ${childAge} bulan

**Data Pertumbuhan Kanak-kanak:**
${analysisData}

Sila berikan analisis komprehensif dan cadangan yang praktikal untuk profesional kesihatan dan ibu bapa.`
                            }
                        ],
                        max_tokens: 1000,
                        temperature: 0.7
                    })
                });

                if (!response.ok) {
                    throw new Error(`API Error: ${response.status} ${response.statusText}`);
                }

                const data = await response.json();
                const diagnosis = data.choices[0].message.content;

                loadingEl.style.display = 'none';
                resultEl.innerHTML = formatDiagnosisResponse(diagnosis);
                resultEl.style.display = 'block';

            } catch (error) {
                console.error('AI Analysis Error:', error);
                loadingEl.style.display = 'none';
                errorEl.innerHTML = `
                    <strong>Ralat dalam analisis AI:</strong><br>
                    ${error.message || 'Tidak dapat menghubungi perkhidmatan AI. Sila cuba lagi atau hubungi pentadbir sistem.'}
                    <br><br>
                    <em>Sementara itu, sila rujuk kepada pakar pediatrik untuk analisis manual berdasarkan graf Z-score di atas.</em>
                `;
                errorEl.style.display = 'block';
            }
        }

        // Prepare data for AI analysis
        function prepareAnalysisData(childData, zScoreData, chartType, gender, childAge) {
            let analysisText = "";
            
            childData.forEach(point => {
                const month = point.x;
                const value = point.y;
                
                // Calculate Z-score position
                const minus3 = zScoreData.minus3SD[month] || 0;
                const minus2 = zScoreData.minus2SD[month] || 0;
                const median = zScoreData.median[month] || 0;
                const plus2 = zScoreData.plus2SD[month] || 0;
                
                let zScoreCategory = "";
                if (value < minus3) zScoreCategory = "< -3SD (Sangat Rendah)";
                else if (value < minus2) zScoreCategory = "-3SD hingga -2SD (Rendah)";
                else if (value < plus2) zScoreCategory = "-2SD hingga +2SD (Normal)";
                else zScoreCategory = "> +2SD (Tinggi)";
                
                analysisText += `Umur ${month} bulan: ${value} ${zScoreData.label.match(/\((.*?)\)/)?.[1] || 'unit'} (${zScoreCategory})\n`;
            });
            
            return analysisText;
        }

        // Format the AI response with better styling
        function formatDiagnosisResponse(response) {
            // Add status indicators and improve formatting
            let formattedResponse = response
                .replace(/\*\*(.*?)\*\*/g, '<h4>$1</h4>')
                .replace(/\n- /g, '\n• ')
                .replace(/\n/g, '<br>')
                .replace(/Normal/g, '<span class="status-indicator status-normal">Normal</span>')
                .replace(/Rendah|Kurang/g, '<span class="status-indicator status-warning">Perhatian</span>')
                .replace(/Sangat Rendah|Sangat Kurang/g, '<span class="status-indicator status-danger">Kritikal</span>')
                .replace(/Tinggi|Berlebihan/g, '<span class="status-indicator status-warning">Berlebihan</span>');
            
            return formattedResponse;
        }

        // Draw chart (keeping your existing functionality)
        async function loadChart(gender) {
            const type = document.getElementById("chartType").value;
            const q = query(collection(db, "checkup_month"), where("mykid", "==", mykid));
            const querySnapshot = await getDocs(q);
            const userData = [];

            querySnapshot.forEach(doc => {
                const data = doc.data();
                if (data.month !== undefined && (
                    (type === "berat" && data.berat !== undefined) ||
                    (type === "panjang" && data.panjang !== undefined) ||
                    (type === "bmi" && data.bmi !== undefined) ||
                    (type === "lilitan" && data.lilitan_kepala !== undefined)
                )) {
                    userData.push({
                        x: data.month,
                        y: type === "berat" ? data.berat :
                           type === "panjang" ? data.panjang :
                           type === "bmi" ? data.bmi :
                           data.lilitan_kepala
                    });
                }
            });

            // Sort userData by month (x value) to ensure proper line connections
            userData.sort((a, b) => a.x - b.x);

            const set =
                type === "berat" ? zScoreBerat[gender] :
                type === "panjang" ? zScorePanjang[gender] :
                type === "bmi" ? zScoreBMI[gender] :
                zScoreHC[gender];
                
            const datasets = [
                {
                    label: "-3 SD", data: set.minus3SD, borderColor: "red", fill: false, borderDash: [5, 5]
                },
                {
                    label: "-2 SD", data: set.minus2SD, borderColor: "orange", fill: false, borderDash: [5, 5]
                },
                {
                    label: "Median", data: set.median, borderColor: "green", fill: false, borderWidth: 2
                },
                {
                    label: "+2 SD", data: set.plus2SD, borderColor: "blue", fill: false, borderDash: [5, 5]
                },
                {
                    label: `Data Anak (${set.label})`,
                    data: userData,
                    borderColor: "black",
                    backgroundColor: "black",
                    pointRadius: 5,
                    fill: false,
                    type: "line"
                }
            ];

            const config = {
                type: "line",
                data: {
                    labels: months,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    scales: {
                        x: {
                            title: { display: true, text: "Umur (bulan)" }
                        },
                        y: {
                            title: { display: true, text: set.label },
                            suggestedMin: Math.min(...set.minus3SD),
                            suggestedMax: Math.max(...set.plus2SD)
                        }
                    }
                }
            };

            if (chart) chart.destroy();
            chart = new Chart(document.getElementById("growthChart").getContext("2d"), config);
            
            // Trigger AI analysis after chart is loaded with real data
            if (userData.length > 0) {
                const childAge = Math.max(...userData.map(d => d.x));
                analyzeGrowthData(userData, set, type, gender, childAge);
            } else {
                // Show message if no data available
                document.getElementById('diagnosisLoading').style.display = 'none';
                document.getElementById('diagnosisResult').innerHTML = `
                    <div style="text-align: center; opacity: 0.8;">
                        <h4>🔍 Tiada Data Untuk Analisis</h4>
                        <p>Sila masukkan data pemeriksaan bulanan terlebih dahulu untuk mendapatkan analisis AI yang komprehensif.</p>
                        <p><em>Setelah data dimasukkan, AI akan memberikan analisis dan cadangan rawatan secara automatik.</em></p>
                    </div>
                `;
                document.getElementById('diagnosisResult').style.display = 'block';
            }
        }

        // Initialize the application
        async function initApp() {
            const gender = await getGender();
            currentGender = gender;
            
            document.getElementById("gender").value = gender;
            document.getElementById("gender").disabled = true;
            document.getElementById("genderLabel").textContent = gender === "lelaki" ? "Lelaki" : "Perempuan";

            await loadChart(gender);
        }

        // Event listeners
        document.getElementById("chartType").addEventListener("change", () => {
            loadChart(currentGender);
        });

        // Start the application
        initApp();
    </script>
</body>
</html>