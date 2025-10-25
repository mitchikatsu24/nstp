<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Preskool - Subjects</title>

    <link rel="shortcut icon" href="<?= assets() ?>/img/favicon.png">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,500;0,600;0,700;1,400&display=swap">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/bootstrap/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/feather/feather.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/icons/flags/flags.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?= assets() ?>/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/plugins/datatables/datatables.min.css">

    <link rel="stylesheet" href="<?= assets() ?>/css/style.css">
    <link rel="stylesheet" href="<?= assets() ?>/css/style.css">
    <?php code_library() ?>
</head>

<body>

    <div class="main-wrapper">
        <?php include_page('topbarm') ?>
        <?php include_page('superadmin_sidebar/sidebar') ?>




        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <ul class="breadcrumb">
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="student-group-form">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" id="searchfield" placeholder="Search">
                            </div>
                        </div>
                        <div class="col-lg-2">
                            <div class="search-student-btn">
                                <button type="btn" id="btnsearch" class="btn btn-primary">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card card-table">
                            <div class="card-body">

                                <div class="page-header">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <h3 class="page-title">Campus</h3>
                                        </div>
                                        <div class="col-auto text-end float-end ms-auto download-grp">
                                            <a href="#" class="btn btn-outline-primary me-2"><i class="fas fa-download"></i> Download</a>
                                            <a href="<?=page('superadmin/addcampus')?>" class="btn btn-primary"><i class="fas fa-plus"></i></a>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table border-0 star-student table-hover table-center mb-0 datatable table-striped" id="campuslisttbl">
                                        <thead class="student-thread">
                                            <tr>
                                                <th>Campus ID</th>
                                                <th>Name</th>
                                                <th>Address</th>
                                                <th class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <footer>
                <p>Copyright © 2022 Dreamguys.</p>
            </footer>

        </div>

    </div>


    <script src="<?= assets() ?>/js/jquery-3.6.0.min.js"></script>

    <script src="<?= assets() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?= assets() ?>/js/feather.min.js"></script>

    <script src="<?= assets() ?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <script src="<?= assets() ?>/plugins/datatables/datatables.min.js"></script>

    <script src="<?= assets() ?>/js/script.js"></script>
</body>

</html>
<script>
    on_load(async function() {
       searchCampus("");
    });

    js_selector("#btnsearch").onclick = async function(){
        $search = document.querySelector("#searchfield").value ?? "";
        searchCampus($search);
    }

    async function searchCampus($name){
        $param = {search: $name};
        $api = await mypost("super_admin/selectcampus", $param);
        $backend = $api.backend;

        $data = $backend.data;
        $table = $("#campuslisttbl").DataTable();
        $table.clear().draw();
        $data.forEach(column => {
            $table.row.add([
                column.campus_id,
                column.name,
                column.address,
                `<button class="btn btn-danger fa fa-trash" onclick="deleteUser(${column.user_id})"></button>`
            ]).draw();
        });
    }


    async function deleteUser(id) {
        $id = {
            id: id
        };
        $api = await mypost("student/delete", $id);
        $backend = $api.backend;

        if ($backend.code == 200) {
            Swal.fire({
                title: "Succes",
                text: "User deleted successfully",
                icon: "success"
            }).then(() => {
                reload();
            });
        } else {
            Swal.fire({
                title: "Error",
                text: "User not deleted",
                icon: "error"
            });
        }
    }
</script>