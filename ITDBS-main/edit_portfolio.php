<?php
include('config.php');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid portfolio ID.");
}

$portfolio_id = $_GET['id'];
$portfolio = null;

$stmt = $conn->prepare("SELECT * FROM portfolios WHERE id = ?");
$stmt->bind_param("i", $portfolio_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Portfolio not found.");
}

$portfolio = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_title = $_POST['project_title'];
    $new_description = $_POST['project_description'];

    $update_stmt = $conn->prepare("UPDATE portfolios SET project_title = ?, project_description = ? WHERE id = ?");
    $update_stmt->bind_param("ssi", $new_title, $new_description, $portfolio_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Portfolio updated successfully!'); window.location='home.php';</script>";
    } else {
        echo "Error updating portfolio: " . $conn->error;
    }

    $update_stmt->close();
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Portfolio - Canva Inspired</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9fb;
        }
        .canvas-wrapper {
            display: flex;
            height: 100vh;
        }
        .side-tools {
            width: 260px;
            background-color: #0482afff;
            color: #fff;
            padding: 20px;
            box-shadow: 2px 0 6px rgba(7, 171, 236, 0.1);
        }
        .side-tools h3 {
            margin-top: 0;
            font-size: 20px;
            margin-bottom: 15px;
        }
        .side-tools ul {
            list-style: none;
            padding: 0;
        }
        .side-tools ul li {
            margin: 10px 0;
        }
        .side-tools ul li a {
            color: #ccc;
            text-decoration: none;
            font-size: 15px;
        }
        .side-tools ul li a:hover {
            color: #fff;
        }
        .editor-panel {
            flex: 1;
            padding: 40px;
            background: #fff;
            display: flex;
            flex-direction: column;
        }
        .editor-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .editor-header h2 {
            margin: 0;
            font-size: 24px;
        }
        .editor-header .back-button {
            background: #ccc;
            color: #333;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        .editor-header .back-button:hover {
            background: #bbb;
        }
        .editor-form label {
            font-weight: bold;
            margin-top: 15px;
            display: block;
        }
        .editor-form input,
        .editor-form textarea {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            margin-top: 6px;
            font-size: 15px;
        }
        .editor-form textarea {
            resize: vertical;
        }
        .editor-actions {
            margin-top: 20px;
        }
        .editor-actions button {
            background: #0182c3ff;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 15px;
            margin-right: 10px;
            cursor: pointer;
        }
        .editor-actions button:hover {
            background-color: #373757;
        }
        .toolbox {
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}
.toolbox select,
.toolbox button,
.toolbox input[type="range"] {
    padding: 6px;
    font-size: 14px;
    border-radius: 4px;
    border: 1px solid #ccc;
}
.toolbox button {
    cursor: pointer;
}
.slider-label {
    display: flex;
    align-items: center;
    gap: 5px;
}

.styled-block {
    min-height: 150px;
    margin-top: 10px;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background-color: #f4f7fc;
    font-size: 16px;
    line-height: 1.5;
    outline: none;
    transition: all 0.3s ease;
}

    </style>
</head>
<body>
<div class="canvas-wrapper">
    <aside class="side-tools">
        <h3>Editor Tools</h3>
        <ul>
            <li><a href="home.php">🏠 Back to Dashboard</a></li>
            <li><a href="manage_portfolio.php">📁 Manage Portfolios</a></li>
            <li><a href="create_portfolio.php">➕ Create New</a></li>
        </ul>
    </aside>
    <div class="editor-panel">
        <div class="editor-header">
            <h2>✏️ Edit Your Portfolio</h2>
            <button class="back-button" onclick="window.location.href='manage_portfolio.php'">Back</button>
        </div>
        <form class="editor-form" method="POST">
            <label for="project_title">Project Title</label>
            <input type="text" name="project_title" id="project_title" value="<?= htmlspecialchars($portfolio['project_title']) ?>" required>

            <label for="project_description">Project Description</label>

<!-- Tool Options -->
<div class="toolbox">
    <select id="font-size" onchange="updateStyle()">
        <option value="14px">Small</option>
        <option value="16px" selected>Medium</option>
        <option value="18px">Large</option>
        <option value="22px">Extra Large</option>
    </select>

    <div class="align-buttons">
        <button type="button" onclick="setAlignment('left')">⬅️</button>
        <button type="button" onclick="setAlignment('center')">⬅️➡️</button>
        <button type="button" onclick="setAlignment('right')">➡️</button>
    </div>

    <label class="slider-label">Top Margin
        <input type="range" id="top-margin" min="0" max="100" value="10" oninput="updateStyle()">
    </label>
    <label class="slider-label">Bottom Margin
        <input type="range" id="bottom-margin" min="0" max="100" value="10" oninput="updateStyle()">
    </label>
</div>

<!-- Styled Textarea -->


            <textarea name="project_description" id="project_description" rows="8" required><?= htmlspecialchars($portfolio['project_description']) ?></textarea>

            <div class="editor-actions">
                <button type="submit">💾 Save Changes</button>
                <button type="button" onclick="clearForm()">🧹 Clear</button>
                <button type="button" onclick="previewPortfolio()">🔍 Preview</button>
                <button type="button" onclick="showTips()">💡 Tips</button>
                <button type="button" onclick="printPortfolio()">🖨️ Print</button>
                <button type="button" onclick="saveAsWord()">📘 Save as Word</button>
            </div>
        </form>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('project_title').value = '';
        document.getElementById('project_description').value = '';
    }

    function previewPortfolio() {
        const title = document.getElementById('project_title').value.trim();
        const desc = document.getElementById('project_description').value.trim();

        if (!title || !desc) {
            alert('⚠️ Please fill in both fields before previewing.');
            return;
        }

        alert(`\n📄 Preview\n------------\nTitle: ${title}\n\nDescription:\n${desc}`);
    }

    function showTips() {
        alert(`💡 Tips for a Great Portfolio\n------------------------------------\n✔ Choose a clear, short title\n✔ Describe your goals and tools\n✔ Highlight what makes it special\n✔ Keep it structured and concise`);
    }

    function printPortfolio() {
        const title = document.getElementById('project_title').value.trim();
        const desc = document.getElementById('project_description').value.trim();

        if (!title || !desc) {
            alert('⚠️ Fill in both fields before printing.');
            return;
        }

        const printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write('<html><head><title>Portfolio Preview</title>');
        printWindow.document.write('<style>body{font-family:Segoe UI;padding:20px;}h2{color:#0182c3}</style>');
        printWindow.document.write('</head><body>');
        printWindow.document.write('<h2>' + title + '</h2>');
        printWindow.document.write('<p>' + desc.replace(/\n/g, '<br>') + '</p>');
        printWindow.document.write('</body></html>');
        printWindow.document.close();
        printWindow.print();
    }

    function saveAsWord() {
        const title = document.getElementById('project_title').value.trim();
        const desc = document.getElementById('project_description').value.trim();

        if (!title || !desc) {
            alert('⚠️ Fill in both fields before saving as Word.');
            return;
        }

        const header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' " +
                       "xmlns:w='urn:schemas-microsoft-com:office:word' " +
                       "xmlns='http://www.w3.org/TR/REC-html40'>" +
                       "<head><meta charset='utf-8'><title>Portfolio</title></head><body>";
        const footer = "</body></html>";
        const sourceHTML = header + `<h2>${title}</h2><p>${desc.replace(/\n/g, '<br>')}</p>` + footer;

        const blob = new Blob(['\ufeff', sourceHTML], {
            type: 'application/msword'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `${title.replace(/\s+/g, '_')}_portfolio.doc`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
    function updateStyle() {
    const block = document.getElementById('styled-description');
    const fontSize = document.getElementById('font-size').value;
    const top = document.getElementById('top-margin').value;
    const bottom = document.getElementById('bottom-margin').value;

    block.style.fontSize = fontSize;
    block.style.marginTop = top + 'px';
    block.style.marginBottom = bottom + 'px';
}

function setAlignment(direction) {
    const block = document.getElementById('styled-description');
    block.style.textAlign = direction;
}

// Sync contenteditable with hidden input before submitting
document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('project_description_hidden').value = document.getElementById('styled-description').innerText;
});

</script>
</body>
</html>
