<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Preskool - Students</title>

    <link rel="shortcut icon" href="<?= assets() ?>/img/avicon.png">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/feather/feather.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/icons/flags/flags.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/datatables/datatables.min.css">
    <link rel="stylesheet" href="<?= assets() ?>/plugins/icons/feather/feather.css">

    <link rel="stylesheet" href="<?= assets() ?>/css/style.css">
    <?php code_library() ?>
</head>

<body>

    <div class="main-wrapper">
        <?php include_page("topbarm.php") ?>
        <?php include_page('admin_sidebar/sidebar.php') ?>

        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-sub-header">
                               
                                <ul class="breadcrumb">
                                   
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="student-group-form">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Search ">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="search-student-btn">
                                <button type="btn" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card card-table comman-shadow">
                            <div class="card-body">

                                <div class="page-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="page-title">Instructor</h3>
                                        </div>
                                        <div class="col-auto text-end float-end ms-auto download-grp">
                                            <a href="#" class="btn btn-outline-primary me-2"><i class="fas fa-download"></i> Download</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped" id="studenttable">
                                        <thead class="student-thread">
                                            <tr>
                                                <th>First Name</th>
                                                <th>Middle Name</th>
                                                <th>last Name</th>
                                                <th>Campus</th>
                                                <th>Department</th>
                                                <th>Section</th>
                                                <th>Component</th>
                                                <th>Status</th>
                                                <th class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
<td>
<h2 class="table-avatar">   
<a href="student-details.html">Ryan</a>
</h2>
</td>
<td>Bornales</td>
<td>Cagalitan</td>
<td>CHMSU-Binalbagan</td>
<td>BSIT</td>
<td>2-1</td>
<td>CWTS</td>
<td>Accepted</td>
<td class="text-end">
<div class="actions ">
<a href="javascript:;" class="btn btn-sm bg-success-light me-2 ">
<i class="fa fa-user-plus"></i>
</a>
<a href="edit-student.html" class="btn btn-sm bg-danger-light">
<i class="fa fa-user-times"></i>
</a>
</div>
</td>
</tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                



        </div>

    </div>

    

    <script src="<?= assets() ?>/js/jquery-3.6.0.min.js"></script>

    <script src="<?= assets() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?= assets() ?>/js/feather.min.js"></script>

    <script src="<?= assets() ?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <script src="<?= assets() ?>/plugins/datatables/datatables.min.js"></script>

    <script src="<?= assets() ?>/js/script.js"></script>