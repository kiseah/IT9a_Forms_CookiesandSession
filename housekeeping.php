<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$taskName = $staffName = $priority = $dueDate = "";
$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $taskName = trim($_POST["taskName"]);
    $staffName = trim($_POST["staffName"]);
    $priority = $_POST["priority"];
    $dueDate = $_POST["dueDate"];

    if (empty($taskName) || empty($staffName) || empty($priority) || empty($dueDate)) {
        $errors[] = "All fields are required.";
    }
    if (!empty($staffName) && !preg_match("/^[a-zA-Z ]*$/", $staffName)) {
        $errors[] = "Staff name must contain only letters and spaces.";
    }
    if (!empty($dueDate) && $dueDate < date("Y-m-d")) {
        $errors[] = "Due date cannot be in the past.";
    }

    if (empty($errors)) { $success = true; }
}

$search = isset($_GET["search"]) ? htmlspecialchars($_GET["search"]) : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Management - Housekeeping</title>
    <style>
        *{ box-sizing: border-box; }
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --bg: #f8fafc;
            --text: #1e293b;
            --border: #e2e8f0;
        }

        body { 
            font-family: 'Segoe UI', system-ui, sans-serif; 
            background-color: var(--bg); 
            color: var(--text);
            margin: 0;
            padding-bottom: 50px;
        }

        /* Header & Nav */
        .top-bar {
            background: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }

        .back-link { text-decoration: none; color: var(--primary); font-weight: 600; font-size: 14px; }

        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }

        /* Card Styling */
        .card { 
            background: white; 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            border: 1px solid var(--border);
        }

        h2, h3 { margin-top: 0; color: #0f172a; }

        /* Form Elements */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #475569; }
        
        input, select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #cbd5e1; 
            border-radius: 6px; 
            font-size: 15px;
            margin-bottom: 15px;
        }

        input:focus { outline: none; border-color: var(--primary); ring: 2px solid #dbeafe; }

        .full-width { grid-column: span 2; }

        button { 
            background: var(--primary); 
            color: white; 
            border: none; 
            padding: 12px 24px; 
            border-radius: 6px; 
            font-weight: 600; 
            cursor: pointer;
            transition: background 0.2s;
        }

        button:hover { background: var(--primary-dark); }

        /* Feedback Messages */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }

        ul { margin: 5px 0 0 20px; padding: 0; }

        /* Search Section */
        .search-box { display: flex; gap: 10px; }
        .search-box input { margin-bottom: 0; }

        @media (max-width: 600px) { .form-grid { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }
    </style>
</head>
<body>

<div class="top-bar">
    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    <span>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong></span>
</div>

<div class="container">
    <h2>Task Management</h2>

    <div class="card">
        <h3>Search Task</h3>
        <form method="GET" class="search-box">
            <input type="text" name="search" placeholder="Search by task name..." value="<?php echo $search; ?>">
            <button type="submit">Search</button>
        </form>
        <?php if (!empty($search)): ?>
            <p style="margin-top: 15px; font-size: 14px;">Showing results for: <strong><?php echo $search; ?></strong></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>Please fix the following:</strong>
            <ul><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <strong>✓ Success!</strong> Task has been assigned to <?php echo htmlspecialchars($staffName); ?>.
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>Add New Task</h3>
        <form method="POST">
            <div class="form-grid">
                <div class="full-width">
                    <label>Task Name</label>
                    <input type="text" name="taskName" placeholder="e.g. Room 302 Deep Clean" value="<?php echo htmlspecialchars($taskName); ?>">
                </div>
                
                <div>
                    <label>Assigned Staff</label>
                    <input type="text" name="staffName" placeholder="Staff member name" value="<?php echo htmlspecialchars($staffName); ?>">
                </div>

                <div>
                    <label>Priority Level</label>
                    <select name="priority">
                        <option value="">Select...</option>
                        <option value="Low" <?php if($priority=="Low") echo "selected"; ?>>Low</option>
                        <option value="Medium" <?php if($priority=="Medium") echo "selected"; ?>>Medium</option>
                        <option value="High" <?php if($priority=="High") echo "selected"; ?>>High</option>
                    </select>
                </div>

                <div class="full-width">
                    <label>Due Date</label>
                    <input type="date" name="dueDate" value="<?php echo htmlspecialchars($dueDate); ?>">
                </div>
            </div>
            <button type="submit" style="width: 100%;">Create Task</button>
        </form>
    </div>
</div>

</body>
</html>