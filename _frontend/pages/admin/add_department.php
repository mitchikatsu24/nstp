<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Preskool - Department</title>

    <link rel="shortcut icon" href="<?=assets()?>/img/favicon.png">

    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?=assets()?>/plugins/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?=assets()?>/plugins/feather/feather.css">

    <link rel="stylesheet" href="<?=assets()?>/plugins/icons/flags/flags.css">

    <link rel="stylesheet" href="<?=assets()?>/css/bootstrap-datetimepicker.min.css">

    <link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?=assets()?>/css/style.css">
    <link rel="stylesheet" href="<?=assets()?>/css/style.css">
<?php code_library() ?>
</head>

<body>

    <div class="main-wrapper">
    <?php include_page('topbarm')?>  
    <?php include_page('admin_sidebar/sidebar')?>

        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title">Add Department</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="departments.html">Department</a></li>
                                <li class="breadcrumb-item active">Add Campus</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card">
                            <div class="card-body">
                                <form id="add_departments">
                                    <div class="row">
                                        <div class="col-12">
                                            <h5 class="form-title"><span>Department Details</span></h5>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Component Name<span class="login-danger">*</span></label>
                                                <input name="section" type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Component Description<span class="login-danger">*</span></label>
                                                <input name="description" type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="student-submit">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    <script src="<?=assets()?>/js/jquery-3.6.0.min.js"></script>

    <script src="<?=assets()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?=assets()?>/js/feather.min.js"></script>

    <script src="<?=assets()?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <script src="<?=assets()?>/plugins/moment/moment.min.js"></script>
    <script src="<?=assets()?>/js/bootstrap-datetimepicker.min.js"></script>

    <script src="<?=assets()?>/js/script.js"></script>
</body>

</html>
<script>
    on_submit("#add_departments", async()=>{
        event.preventDefault(); // para nd mg reload ang page
        $postdata = get_form_data("#add_departments"); // kwaon tanan nga unod ng mga input kg select sa form
        $api = await mypost("super_admin/add_department", $postdata); // ma connect na sa backend
        $backend = $api.backend;
        if($backend.code == 200){
            Swal.fire({
                title: "Success",
                text: "Data inserted successfully",
                icon: "success"
            }).then(()=>{
                reload();
            });
        }else{
            Swal.fire({
                title: "Error",
                text: "Data not inserted",
                icon: "error"
            });
        }
    })
</script>