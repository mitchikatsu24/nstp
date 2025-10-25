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
        <?php include_page('faculty_sidebar/sidebar')?>
        <div class="page-wrapper">
             <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?=page("instructor/immersion")?>" class="btn btn-primary" style="color: white;">Back</a></li>     
                            </ul>
            
            <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      padding: 40px;
    }

    .form-container {
      max-width: 500px;
      background: #fff;
      padding: 25px 30px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      border-radius: 8px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    select {
      width: 100%;
      padding: 8px 10px;
      margin-bottom: 20px;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }

    button {
      width: 100%;
      padding: 10px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background-color: #45a049;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Proposal Submission</h2>
  <form action="#" method="post">
    <label for="title">Title Proposal:</label>
    <input type="text" id="title" name="title" required>

    <label for="year">Year:</label>
    <input type="number" id="year" name="year" min="1900" max="2099" required>

    <label for="department">Department:</label>
    <select id="department" name="department" required>
      <option value="">-- Select Department --</option>
      <option value="Computer Science">Computer Science</option>
      <option value="Engineering">Engineering</option>
      <option value="Business">Business</option>
      <option value="Education">Education</option>
      <option value="Other">Other</option>
    </select>

    <button type="submit">Submit</button>
  </form>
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