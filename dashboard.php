<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Housekeeping Control</title>
    <style>
        :root {
            --primary-color: #2563eb;
            --bg-color: #f1f5f9;
            --text-main: #1e293b;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            background-color: var(--bg-color);
            margin: 0;
            color: var(--text-main);
        }

        /* Top Navigation Bar */
        .nav { 
            background: #ffffff; 
            padding: 0 40px; 
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border-bottom: 1px solid #e2e8f0;
        }

        .nav .user-info { font-weight: 500; }
        .nav .user-info strong { color: var(--primary-color); }

        .logout-btn { 
            color: #ef4444; 
            text-decoration: none; 
            font-size: 14px;
            font-weight: 600;
            padding: 8px 16px;
            border: 1px solid #fee2e2;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .logout-btn:hover { background: #fee2e2; }

        /* Main Container */
        .container { 
            max-width: 1000px; 
            margin: 40px auto; 
            padding: 0 20px;
        }

        header h2 { margin: 0; font-size: 24px; color: #0f172a; }
        header p { color: #64748b; margin-top: 5px; }

        /* Grid Layout for Cards */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card { 
            background: white; 
            padding: 24px; 
            border-radius: 12px; 
            box-shadow: var(--card-shadow);
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
            border: 1px solid transparent;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: #dbeafe;
        }

        .card h3 { 
            margin: 0 0 10px 0; 
            font-size: 18px; 
            color: var(--primary-color); 
        }

        .card p { 
            margin: 0; 
            font-size: 14px; 
            color: #64748b; 
            line-height: 1.5;
        }

        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<nav class="nav">
    <div class="user-info">
        Welcome, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>
    </div>
    <a href="logout.php" class="logout-btn">Logout</a>
</nav>

<div class="container">
    <header>
        <h2>Housekeeping Control Center</h2>
        <p>Select a module to manage your daily operations.</p>
    </header>

    <div class="grid">
        <a href="housekeeping.php" class="card">
            <span class="badge">Active</span>
            <h3>Manage Daily Tasks</h3>
            <p>Assign room cleanings, update status, and track completion times.</p>
        </a>

        <a href="#" class="card">
            <span class="badge" style="background:#fef9c3; color:#854d0e;">View Only</span>
            <h3>Staff Schedule</h3>
            <p>Check shift rotations and employee assignments for the week.</p>
        </a>

        <a href="#" class="card">
            <span class="badge" style="background:#f1f5f9; color:#475569;">Internal</span>
            <h3>Inventory Check</h3>
            <p>Monitor cleaning supplies, linens, and restocking requirements.</p>
        </a>
    </div>
</div>

</body>
</html>