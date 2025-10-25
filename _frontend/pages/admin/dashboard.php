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
        <?php include_page('admin_sidebar/sidebar.php')?>


        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-sub-header">
                                <h3 class="page-title">Welcome Coordinator!</h3>
                                <ul class="breadcrumb">
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-xl-3 col-sm-6 col-12 d-flex">
                        <div class="card bg-comman w-100">
                            <div class="card-body">
                                <div class="db-widgets d-flex justify-content-between align-items-center">
                                    <div class="db-info">
                                        <h6>ROTC</h6>
                                        <h3 id="ROTC">50055</h3>
                                    </div>
                                    <div class="db-icon">
                                        <img src="<?=assets()?>/img/icons/dash-icon-03.svg" alt="Dashboard Icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12 d-flex">
                        <div class="card bg-comman w-100">
                            <div class="card-body">
                                <div class="db-widgets d-flex justify-content-between align-items-center">
                                    <div class="db-info">
                                        <h6>LTS</h6>
                                        <h3 id="lts">50+</h3>
                                    </div>
                                    <div class="db-icon">
                                        <img src="<?=assets()?>/img/icons/dash-icon-03.svg" alt="Dashboard Icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12 d-flex">
                        <div class="card bg-comman w-100">
                            <div class="card-body">
                                <div class="db-widgets d-flex justify-content-between align-items-center">
                                    <div class="db-info">
                                        <h6>CWTS</h6>
                                        <h3 id="CWTS">58</h3>
                                    </div>
                                    <div class="db-icon">
                                        <img src="<?=assets()?>/img/icons/dash-icon-03.svg" alt="Dashboard Icon">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <div class="row">
                    <div class="col-md-12 col-lg-6">

                        <div class="card card-chart">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h5 class="card-title">Overview</h5>
                                    </div>
                                    <div class="col-6">
                                        <ul class="chart-list-out">
                                            <li><span class="circle-blue"></span>Teacher</li>
                                            <li><span class="circle-green"></span>Student</li>
                                            <li class="star-menus"><a href="javascript:;"><i
                                                        class="fas fa-ellipsis-v"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="apexcharts-area"></div>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-12 col-lg-6">

                        <div class="card card-chart">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <h5 class="card-title">Number of Students</h5>
                                    </div>
                                    <div class="col-6">
                                        <ul class="chart-list-out">
                                            <li><span class="circle-blue"></span>Girls</li>
                                            <li><span class="circle-green"></span>Boys</li>
                                            <li class="star-menus"><a href="javascript:;"><i
                                                        class="fas fa-ellipsis-v"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="bar"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <?=import_packages("tyrux", "twal", "ctr")?>

    <script src="<?=assets()?>/js/jquery-3.6.0.min.js"></script>
    <script src="<?=assets()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?=assets()?>/js/feather.min.js"></script>
    <script src="<?=assets()?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <script src="<?=assets()?>/plugins/apexchart/apexcharts.min.js"></script>
    <script src="<?=assets()?>/plugins/apexchart/chart-data.js"></script>
    <script src="<?=assets()?>/js/script.js"></script>
</body>

</html> 

<script>
    addEventListener("DOMContentLoaded", ()=>{

        tyrax.get({
            url: "graph/count_lts",
            response: (send)=>{
                let count = send.count;
                CTR.set_html("#lts", count);
            }
        });
         tyrax.get({
            url: "graph/count_cwts",
            response: (send)=>{
                console.log(send);
                let count = send.count;
                CTR.set_html("#CWTS", count);
            }
        });
        tyrax.get({
            url: "graph/count_rotc",
            response: (send)=>{
                console.log(send);
                let count = send.count;
                CTR.set_html("#ROTC", count);
            }
        });



    });
</script>