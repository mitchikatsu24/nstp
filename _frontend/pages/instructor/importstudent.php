<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?=$_SESSION['campus']?></title>
    <link rel="shortcut icon" href="<?=assets()?>/img/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap"rel="stylesheet">
    <link rel="stylesheet" href="<?=assets()?>/plugins/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?=assets()?>/plugins/feather/feather.css">
    <link rel="stylesheet" href="<?=assets()?>/plugins/icons/flags/flags.css">
    <link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?=assets()?>/css/style.css">
</head>

<body>
    <div class="main-wrapper">
        <?php include_page('topbar.php')?>
        <?php include_page('faculty_sidebar/sidebar')?>
        <div class="page-wrapper">
            <form id="importform">
        <div class="import-container">
            <h1>Import Student Data</h1>
            <p class="description">Upload a CSV file to import multiple student records at once. Please ensure your file is formatted correctly.</p>

            <div class="upload-section">
                <div class="upload-box">
                    <p>Drag and drop your file here, or</p>
                    <input name="file" type="file" id="file-upload" accept=".xlsx" style="display: none;">
                    <label for="file-upload" class="upload-button">Choose File</label>
                    <span id="file-name" class="file-name">No file chosen</span>
                </div>
                <p class="file-info">Accepted file format: **.CSV** | Max size: 5MB</p>
                <a href="#" class="template-link" download>Download sample CSV template</a>
            </div>

            <div class="action-buttons">
                <button class="import-button">Start Import</button>
                <button class="cancel-button">Cancel</button>
            </div>

            <div class="status-section">
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <p id="status-message">Ready to import.</p>
            </div>
        </div>
    </form>
            
        </div>
    </div>

    

</body>

</html>

<style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f4f7f9;
        color: #333;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }

    .import-container {
        background-color: #ffffff;
        padding: 40px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 700px;
        box-sizing: border-box;
    }

    h1 {
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        margin-bottom: 10px;
    }

    .description {
        text-align: center;
        color: #7f8c8d;
        margin-bottom: 30px;
    }

    .upload-section {
        border: 2px dashed #bdc3c7;
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        margin-bottom: 25px;
    }

    .upload-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .upload-button {
        background-color: #3498db;
        color: white;
        padding: 12px 25px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 500;
        transition: background-color 0.3s;
    }

    .upload-button:hover {
        background-color: #2980b9;
    }

    .file-name {
        color: #95a5a6;
        font-style: italic;
    }

    .file-info {
        color: #7f8c8d;
        font-size: 0.9em;
        margin-top: 15px;
    }

    .template-link {
        display: block;
        margin-top: 10px;
        color: #3498db;
        text-decoration: none;
        font-weight: 500;
    }

    .template-link:hover {
        text-decoration: underline;
    }

    .mapping-section {
        margin-bottom: 30px;
    }

    .mapping-section h2 {
        font-size: 1.5em;
        color: #2c3e50;
        border-bottom: 2px solid #ecf0f1;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }

    .mapping-table-container {
        max-height: 250px;
        overflow-y: auto;
        border: 1px solid #dfe6e9;
        border-radius: 5px;
    }

    .mapping-table {
        width: 100%;
        border-collapse: collapse;
    }

    .mapping-table th,
    .mapping-table td {
        padding: 12px;
        border-bottom: 1px solid #ecf0f1;
        text-align: left;
    }

    .mapping-table th {
        background-color: #f8f9fa;
        font-weight: 500;
        color: #555;
        position: sticky;
        top: 0;
    }

    .system-field-select {
        width: 100%;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .options-section {
        margin-bottom: 25px;
    }

    .option-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .action-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
    }

    .import-button,
    .cancel-button {
        padding: 12px 25px;
        border: none;
        border-radius: 5px;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .import-button {
        background-color: #2ecc71;
        color: white;
    }

    .import-button:hover {
        background-color: #27ae60;
    }

    .cancel-button {
        background-color: #bdc3c7;
        color: #444;
    }

    .cancel-button:hover {
        background-color: #95a5a6;
    }

    .status-section {
        margin-top: 25px;
    }

    .progress-bar {
        width: 100%;
        height: 10px;
        background-color: #e0e0e0;
        border-radius: 5px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        /* This width will be updated by JavaScript to show progress */
        background-color: #3498db;
        transition: width 0.4s ease;
    }

    #status-message {
        text-align: center;
        margin-top: 10px;
        color: #555;
        font-size: 0.9em;
    }
</style>


<?= import_twal() ?>
<?= import_tyrux() ?>

<script>
    addEventListener("DOMContentLoaded", function() {

        importform.addEventListener("submit", function(){
            event.preventDefault();
            $file = DOM.form_object("#importform");

            tyrax.post({
                url: "faculty/import",
                request: $file,
                response: (send)=>{
                    if(send.code == 200){
                        twal.ok({
                            text: "data imported"
                        }).then(()=>location.reload());
                    }
                }

            })
        });


    });
</script>
    <script src="<?=assets()?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?=assets()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=assets()?>/js/feather.min.js"></script>
    <script src="<?=assets()?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?=assets()?>/plugins/apexchart/apexcharts.min.js"></script>
    <script src="<?=assets()?>/plugins/apexchart/chart-data.js"></script>
    <script src="<?=assets()?>/js/script.js"></script>