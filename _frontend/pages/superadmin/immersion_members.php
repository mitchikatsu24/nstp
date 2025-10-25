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
        <?php include_page('superadmin_sidebar/sidebar')?>
        <div class="page-wrapper">
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?=page("superadmin/immersion_list")?>" class="btn btn-primary" style="color: white;">Back</a></li>     
                            </ul>


            <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      padding: 40px;
      margin: 0;
    }

    .container {
      max-width: 600px;
      margin: auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    .section {
      margin-bottom: 20px;
    }

    .label {
      font-weight: bold;
      margin-bottom: 5px;
      display: block;
      color: #333;
    }

    .value {
      background-color: #f0f0f0;
      padding: 10px;
      border-radius: 4px;
    }

    .member-list {
      list-style: none;
      padding-left: 20px;
    }

    .member-list li {
      padding: 8px 0;
      border-bottom: 1px solid #e0e0e0;
    }

    .member-list li:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>Members</h2>
  <div class="section">
    <span class="label">Instructor:</span>
    <div class="value">Dr. Jane Smith</div>
  </div>
    <div class="section">
    <span class="label">Leader:</span>
    <div class="value">Dr. Jane Smith</div>
  </div>

  <div class="section">
    <span class="label">Member List:</span>
    <ul class="member-list">
      <li>John Doe</li>
      <li>Maria Gonzales</li>
      <li>Ali Khan</li>
      <li>Lisa Wong</li>
      <li>Daniel Kim</li>
    </ul>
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