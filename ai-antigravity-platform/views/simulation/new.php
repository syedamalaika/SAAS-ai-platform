<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Simulation | AI Anti-Gravity</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; }
        body { display: flex; background: #0b0f1a; }
        .sidebar { width: var(--sidebar-width); height: 100vh; background: var(--bg-card); border-right: 1px solid rgba(255, 255, 255, 0.05); padding: 30px 20px; position: fixed; }
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; min-height: 100vh; }
        .side-link { display: flex; align-items: center; padding: 12px 16px; color: var(--text-muted); text-decoration: none; border-radius: 8px; margin-bottom: 10px; transition: all 0.3s; }
        .side-link i { margin-right: 12px; width: 20px; text-align: center; }
        .side-link.active, .side-link:hover { background: rgba(99, 102, 241, 0.1); color: var(--primary); }
        
        .form-container {
            background: var(--bg-card);
            padding: 40px;
            border-radius: 20px;
            max-width: 800px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .input-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .input-field label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            font-size: 0.9rem;
        }
        .input-field input, .input-field select, .input-field textarea {
            width: 100%;
            padding: 12px;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: white;
            outline: none;
        }
        .ai-status {
            padding: 20px;
            border-radius: 12px;
            background: rgba(99, 102, 241, 0.05);
            border: 1px dashed var(--primary);
            margin-top: 30px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo" style="margin-bottom: 40px;">ANTI-GRAVITY <span style="font-weight: 400">AI</span></div>
        <a href="../dashboard/index.php" class="side-link"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="new.php" class="side-link active"><i class="fas fa-plus-circle"></i> New Simulation</a>
        <a href="history.php" class="side-link"><i class="fas fa-history"></i> Simulation History</a>
    </div>

    <div class="main-content">
        <header style="margin-bottom: 40px;">
            <h1 style="font-size: 1.8rem; margin-bottom: 5px;">Configure New Simulation</h1>
            <p style="color: var(--text-muted);">Define your environment variables and let the AI calculate optimization vectors.</p>
        </header>

        <div class="form-container">
            <form id="simForm">
                <div class="input-field" style="margin-bottom: 20px;">
                    <label>Simulation Title</label>
                    <input type="text" id="title" placeholder="e.g. Lunar Module Structure Test" required>
                </div>

                <div class="input-grid">
                    <div class="input-field">
                        <label>Base Gravity (m/s²)</label>
                        <input type="number" id="gravity" value="9.807" step="0.001">
                    </div>
                    <div class="input-field">
                        <label>Target Load (kg)</label>
                        <input type="number" id="load" value="1000">
                    </div>
                    <div class="input-field">
                        <label>Force Reduction Target (%)</label>
                        <select id="target">
                            <option value="10">10% - Standard</option>
                            <option value="25">25% - Intermediate</option>
                            <option value="50">50% - Advanced (Pro Plan)</option>
                        </select>
                    </div>
                    <div class="input-field">
                        <label>Energy Source</label>
                        <select id="energy">
                            <option>Fusion Core</option>
                            <option>Solar Array</option>
                            <option>Hydro-Electric</option>
                        </select>
                    </div>
                </div>

                <div class="input-field">
                    <label>Additional Parameters (JSON or Description)</label>
                    <textarea id="params" rows="4" placeholder="Describe the structural geometry or specific constraints..."></textarea>
                </div>

                <button type="submit" class="btn-primary" style="width: 100%; border: none; margin-top: 20px; padding: 16px; cursor: pointer;">
                    <i class="fas fa-brain"></i> Initialize AI Simulation
                </button>
            </form>

            <div class="ai-status" id="statusBox">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h4 style="color: var(--primary);"><i class="fas fa-spinner fa-spin"></i> Processing Neural Vectors</h4>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 5px;">Analyzing structural load points for optimal force distribution...</p>
                    </div>
                    <div class="progress-percent" id="perc">0%</div>
                </div>
                <div style="width: 100%; height: 6px; background: rgba(255,255,255,0.05); border-radius: 3px; margin-top: 15px; overflow: hidden;">
                    <div id="bar" style="width: 0%; height: 100%; background: var(--primary); transition: width 0.3s;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('simForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const box = document.getElementById('statusBox');
            const bar = document.getElementById('bar');
            const perc = document.getElementById('perc');
            
            box.style.display = 'block';
            let progress = 0;
            
            const interval = setInterval(() => {
                progress += Math.random() * 15;
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(interval);
                    setTimeout(() => {
                        window.location.href = '../dashboard/index.php?toast=success';
                    }, 1000);
                }
                bar.style.width = progress + '%';
                perc.innerText = Math.round(progress) + '%';
            }, 400);
        });
    </script>
</body>
</html>
