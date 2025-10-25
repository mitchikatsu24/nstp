<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <title><?= $_SESSION['campus'] ?></title>
  <link rel="shortcut icon" href="<?= assets() ?>/img/favicon.png">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= assets() ?>/plugins/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= assets() ?>/plugins/feather/feather.css">
  <link rel="stylesheet" href="<?= assets() ?>/plugins/icons/flags/flags.css">
  <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/fontawesome.min.css">
  <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/all.min.css">
  <link rel="stylesheet" href="<?= assets() ?>/css/style.css">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }

    .page-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 40px 15px;
    }

    .upload-box {
      background-color: #ffffff;
      padding: 40px 35px;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 400px;
      width: 100%;
      text-align: center;
    }

    .upload-box h2 {
      margin-bottom: 25px;
      color: #333;
      font-weight: 600;
    }

    input[type="file"] {
      margin-bottom: 20px;
      width: 100%;
    }

    .preview {
      margin: 15px 0;
      width: 100%;
      max-height: 300px;
      object-fit: contain;
      border: 1px solid #ddd;
      border-radius: 8px;
      display: none;
    }

    .upload-btn {
      background-color: #007bff;
      color: #fff;
      border: none;
      padding: 12px 25px;
      font-size: 15px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .upload-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>

<body>

  <div class="main-wrapper">
    <?php include_page('topbar.php') ?>
    <?php include_page('student/sidebar') ?>

    <div class="page-wrapper">
      <div class="upload-box">
        <h2>Upload Your Picture</h2>
        <form id="uploadForm">
          <input type="file" id="imageInput" accept="image/*" required class="form-control" />
          <img id="preview" class="preview" alt="Image Preview" />
          <button type="submit" class="upload-btn mt-3">Upload</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    const imageInput = document.getElementById("imageInput");
    const preview = document.getElementById("preview");

    imageInput.addEventListener("change", function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          preview.src = e.target.result;
          preview.style.display = "block";
        };
        reader.readAsDataURL(file);
      } else {
        preview.src = "";
        preview.style.display = "none";
      }
    });

    document.getElementById("uploadForm").addEventListener("submit", function (e) {
      e.preventDefault();
      alert("Picture uploaded (simulated)!");
    });
  </script>

  <script src="<?= assets() ?>/js/jquery-3.6.0.min.js"></script>
  <script src="<?= assets() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= assets() ?>/js/feather.min.js"></script>
  <script src="<?= assets() ?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>
  <script src="<?= assets() ?>/plugins/apexchart/apexcharts.min.js"></script>
  <script src="<?= assets() ?>/plugins/apexchart/chart-data.js"></script>
  <script src="<?= assets() ?>/js/script.js"></script>
</body>

</html>
