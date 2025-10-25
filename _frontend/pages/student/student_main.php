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
        <?php include_page('student/sidebar')?>
        <div class="page-wrapper">
            <div class="wall-container" id="uploadsWall">
    <!-- Example upload cards -->
    <div class="upload-card">
      <div class="upload-info">
        <div class="upload-date">Uploaded on: May 29, 2025</div>
        <div class="upload-date">Time:11minutes ago</div>
        <div class="upload-caption">Reminder: NSTP orientation will be held on June 3, 2025, at 10:00 AM in the campus auditorium.</div>
      </div>
    </div>
    <div class="upload-card">
      <div class="upload-info">
        <div class="upload-date">Uploaded on: May 29, 2025</div>
        <div class="upload-date">Time:9minutes ago</div>
        <div class="upload-caption">Reminder: NSTP orientation will be held on June 3, 2025, at 10:00 AM in the campus auditorium.</div>
      </div>
    </div>
    <div class="upload-card">
      <div class="upload-info">
        <div class="upload-date">Uploaded on: May 29, 2025</div>
        <div class="upload-date">Time:7minutes ago</div>
        <div class="upload-caption">Reminder: NSTP orientation will be held on June 3, 2025, at 10:00 AM in the campus auditorium.</div>
      </div>
    </div>

    <div class="upload-card">
      <div class="upload-info">
        <div class="upload-date">Uploaded on: May 29, 2025</div>
        <div class="upload-date">Time:5minutes ago</div>
        <div class="upload-caption">Midterm exam schedule for NSTP has been posted. Please check your email or LMS dashboard.</div>
      </div>
    </div>
    <div class="upload-card">
      <div class="upload-info">
        <div class="upload-date">Uploaded on: May 29, 2025</div>
        <div class="upload-date">Time:4minutes ago</div>
        <div class="upload-caption">Midterm exam schedule for NSTP has been posted. Please check your email or LMS dashboard.</div>
      </div>
    </div>
  </div>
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
 <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      margin: 0;
      padding: 30px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    .upload-section {
      text-align: center;
      margin-bottom: 30px;
    }

    input[type="file"] {
      padding: 10px;
      font-size: 16px;
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
      gap: 20px;
    }

    .gallery-item {
      background: white;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .gallery-item:hover {
      transform: scale(1.03);
    }

    .gallery-item img {
      width: 100%;
      display: block;
      object-fit: cover;
      height: 180px;
    }

    .gallery-item p {
      padding: 10px;
      text-align: center;
      font-size: 14px;
      color: #555;
      margin: 0;
    }
  </style>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .wall-container {
      max-width: 800px;
      margin: 0 auto;
    }

    .upload-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
      margin-bottom: 25px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .upload-card img {
      width: 100%;
      height: auto;
      object-fit: cover;
    }

    .upload-info {
      padding: 15px 20px;
    }

    .upload-date {
      font-size: 12px;
      color: #888;
      margin-bottom: 8px;
    }

    .upload-caption {
      font-size: 16px;
      color: #333;
      line-height: 1.4;
    }
  </style>