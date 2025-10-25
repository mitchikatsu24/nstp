<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>QR Scanner with Table</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- QR Code Scanner Library -->
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

  <style>
    body {
      background: #f8f9fa;
      font-family: "Segoe UI", sans-serif;
    }
    .scanner-container {
      max-width: 400px;
      margin: 40px auto;
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    #reader {
      width: 100%;
      border-radius: 10px;
      overflow: hidden;
    }
    table {
      background: white;
      border-radius: 10px;
      overflow: hidden;
    }
  </style>
</head>
<body>
  <div class="container text-center mt-4">
    <h2 class="mb-4">📷 QR Code Scanner</h2>

    <div class="scanner-container">
      <div id="reader"></div>
    </div>

    <h4 class="mt-5 mb-3">Scanned Data</h4>
    <div class="table-responsive">
      <table class="table table-bordered table-striped text-center align-middle" id="attendance">
        <thead class="table-dark">
          <tr>
            <th>FIrstname</th>
            <th>Lastname</th>
            <th>Course</th>
            <th>Section</th>
          </tr>
        </thead>
        <tbody id="result-table">
          <tr>
            <td colspan="3" class="text-muted">No data yet</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
<?=import_script("scanner")?>
  <script>
    
  </script>
</body>
</html>
