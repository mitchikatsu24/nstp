<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Preskool - Students</title>

    <link rel="shortcut icon" href="<?= assets() ?>/img/favicon.png">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/feather/feather.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/icons/flags/flags.css">

    <link rel="stylesheet" href="<?= assets() ?>/css/bootstrap-datetimepicker.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/select2/css/select2.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/css/style.css">
    <?php code_library() ?>
</head>

<body>

    <div class="main-wrapper">

        <?php include_page("topbarm") ?>
        <?php include_page("admin_sidebar/sidebar") ?>




        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-sm-12">
                            <div class="page-sub-header">
                                <h3 class="page-title">Add Students</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?= page("admin/instructor_list") ?>" class="btn btn-primary" style="color:white;">back</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card comman-shadow">
                            <div class="card-body">
                                <form id="addfaculty">
                                    <div class="row">
                                        <div class="col-12">
                                            <h5 class="form-title student-info">Student Information <span><a href="javascript:;"><i class="feather-more-vertical"></i></a></span></h5>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>First Name <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Enter First Name" name="faculty_Fname">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>middle Name <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Enter First Name" name="faculty_Mname">
                                            </div>
                                        </div>
                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Last Name <span class="login-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="Enter First Name" name="faculty_Lname">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>username or email</label>
                                                <input name="username" class="form-control" type="text" placeholder="Enter username or email">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>pasword </label>
                                                <input name="password" class="form-control" type="password" placeholder="Enter Password">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Campus </label>
                                                <select name="campus" id="campus" class="form-control">

                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Department </label>
                                                <select name="section" id="department" class="form-control">

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-4">
                                            <div class="form-group local-forms">
                                                <label>Component </label>
                                                <select name="component" id="component" class="form-control">

                                                </select>
                                            </div>
                                        </div>

                                    </div>


                                    </select>
                            </div>
                        </div>

                    </div>


                    <div class="col-12 col-sm-4">
                        <div class="form-group students-up-files">
                            <label>Upload Student Photo (150px X 150px)</label>
                            <div class="uplod">
                                <label class="file-upload image-upbtn mb-0">
                                    Choose File <input type="file">
                                </label>
                            </div>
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


    <script src="<?= assets() ?>/js/jquery-3.6.0.min.js"></script>

    <script src="<?= assets() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?= assets() ?>/js/feather.min.js"></script>

    <script src="<?= assets() ?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <script src="<?= assets() ?>/plugins/select2/js/select2.min.js"></script>

    <script src="<?= assets() ?>/plugins/moment/moment.min.js"></script>
    <script src="<?= assets() ?>/js/bootstrap-datetimepicker.min.js"></script>

    <script src="<?= assets() ?>/js/script.js"></script>
</body>

</html>

<?= import_packages("ctr", "tyrux", "twal") ?>

<script>
    CTR.submit("#addfaculty", (alldata) => {

        tyrax.post({
            url: "faculty/add",
            request: alldata,
            response: (send) => {
                if (send.code == 404) {
                    twal.err(send.message);
                }
                if (send.code == 200) {
                    twal.ok(send.message).then(()=>location.reload());
                }
            }
        });


    });
</script>

<script>
    function showComponent(){
        tyrax.get({
            url: "get/component",
            response: (send)=>{
                $components = send.components;
                $components.forEach(column => {
                    CTR.add_html("#component", `<option value="${column.component_id}">${column.name}</option>`);
                });
            }
        })
    }
</script>

<script>
    // campus
    async function showCampuses() {
        $api = await mypost("Get/campus");
        $backend = $api.backend;

        $data = $backend.data ?? [];

        $data.forEach(column => {
            $campus_id = column.campus_id;
            $name = column.name;
            add_html("#campus", `<option value="${$campus_id}">${$name}</option>`);
        });
    }




    async function showDeparments() {
        $api = await mypost("Get/department");
        $backend = $api.backend;

        $data = $backend.data ?? [];

        $data.forEach(column => {
            $department_id = column.$department_id;
            $section = column.section;
            add_html("#department", `<option value="${$department_id}">${$section}</option>`);
        });
    }
</script>


<script>
    addEventListener("DOMContentLoaded", async()=>{
        await showCampuses();
        await showDeparments();
        showComponent();
    });

</script>