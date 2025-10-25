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
        <?php include_page('topbarm.php')?>
        <?php include_page('admin_sidebar/sidebar')?>
        <div class="page-wrapper">
            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?=page("admin/cwts_immersion")?>" class="btn btn-primary" style="color: white;">Back</a></li>     
                            </ul>
    <style>
            body {
      font-family: Arial, sans-serif;
      background-color: #f0f0f0;
      margin: 0;
      padding: 40px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .button-container {
      text-align: center;
      margin-bottom: 30px;
    }

    .btns {
      padding: 10px 20px;
      background-color: #4CAF50;
      color: white;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btns:hover {
      background-color: #45a049;
      color: #ddd;
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .gallery-item {
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.2s ease-in-out;
    }

    .gallery-item:hover {
      transform: scale(1.03);
    }

    .gallery-item img {
      width: 100%;
      display: block;
    }

    .date-label {
      padding: 10px;
      background-color: #f9f9f9;
      font-size: 14px;
      text-align: center;
      color: #333;
      border-top: 1px solid #ddd;
    }
  </style>
</head>
<body>

<h2>Photo Gallery</h2>

<div class="button-container">
  <a href="<?=page("admin/instructor_members")?>" class="btns">Show Instructor and Students</a>
</div>

<div class="gallery">
  <div class="gallery-item">
    <img src="https://via.placeholder.com/300x200" alt="Sample Image 1">
    <div class="date-label">2025-05-20</div>
  </div>
  <div class="gallery-item">
    <img src="https://via.placeholder.com/300x200" alt="Sample Image 2">
    <div class="date-label">2025-05-22</div>
  </div>
  <div class="gallery-item">
    <img src="https://via.placeholder.com/300x200" alt="Sample Image 3">
    <div class="date-label">2025-05-25</div>
  </div>
</div>
            <footer>
                <p>Copyright © 2022 Dreamguys.</p>
            </footer>
        </div>
    </div>

    <script src="<?=assets()?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?=assets()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=assets()?>/js/feather.min.js"></script>
    <script src="<?=assets()?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?=assets()?>/plugins/apexchart/apexcharts.min.js"></script>
    <script src="<?=assets()?>/plugins/apexchart/chart-data.js"></script>
    <script src="<?=assets()?>/js/script.js"></script>
</body>

</html>