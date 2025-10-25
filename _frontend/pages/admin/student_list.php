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
                                <h3 class="page-title">Students</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="students.html">Student</a></li>
                                    <li class="breadcrumb-item active">All Students</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="student-group-form">
                    <div class="row">
                        <div class="col-lg-3 col-md-6">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Search by name ...">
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
                                            <h3 class="page-title">Students</h3>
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

                                                <th>ID</th>
                                                <th>first name</th>
                                                <th>middle name</th>
                                                <th>last name</th>
                                                <th>campus</th>
                                                <th>department</th>
                                                <th>nstp component</th>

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

<div class="modal fade" id="studentModal" tabindex="-1" aria-labelledby="studentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="studentModalLabel">Student Information Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Begin Form -->
                <form id="studentForm">
                    <form id="studentForm">
                        <!-- Basic Student Info -->
                        <input type="hidden" id="id" name="id">
                        <div class="row mb-3">
                            <div class="col">
                                <label for="nstp_component" class="form-label">NSTP Component</label>
                                <input type="text" class="form-control" id="nstp_component" name="nstp_component">
                            </div>
                            <div class="col">
                                <label for="campus" class="form-label">Campus</label>
                                <input type="text" class="form-control" id="campusname" name="campus">
                            </div>
                        </div>

                        <!-- Name and Course -->
                        <div class="row mb-3">
                            <div class="col">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name">
                            </div>
                            <div class="col">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name">
                            </div>
                            <div class="col">
                                <label for="middle_name" class="form-label">Middle Name</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label for="course" class="form-label">Course</label>
                                <input type="text" class="form-control" id="course" name="course">
                            </div>
                            <div class="col">
                                <label for="year_level" class="form-label">Year Level</label>
                                <input type="text" class="form-control" id="year_level" name="year_level">
                            </div>
                            <div class="col">
                                <label for="section" class="form-label">Section</label>
                                <input type="text" class="form-control" id="section" name="section">
                            </div>
                        </div>

                        <!-- Personal Details -->
                        <div class="row mb-3">
                            <div class="col">
                                <label for="date_of_birth" class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                            </div>
                            <div class="col">
                                <label for="place_of_birth" class="form-label">Place of Birth</label>
                                <input type="text" class="form-control" id="place_of_birth" name="place_of_birth">
                            </div>
                            <div class="col">
                                <label for="sex" class="form-label">Sex</label>
                                <input type="text" class="form-control" id="sex" name="sex">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label for="citizenship" class="form-label">Citizenship</label>
                                <input type="text" class="form-control" id="citizenship" name="citizenship">
                            </div>
                            <div class="col">
                                <label for="citizenship_type" class="form-label">Citizenship Type</label>
                                <input type="text" class="form-control" id="citizenship_type" name="citizenship_type">
                            </div>
                            <div class="col">
                                <label for="civil_status" class="form-label">Civil Status</label>
                                <input type="text" class="form-control" id="civil_status" name="civil_status">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label for="age" class="form-label">Age</label>
                                <input type="number" class="form-control" id="age" name="age">
                            </div>
                            <div class="col">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email">
                            </div>
                            <div class="col">
                                <label for="contact_number" class="form-label">Contact Number</label>
                                <input type="text" class="form-control" id="contact_number" name="contact_number">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label for="height" class="form-label">Height</label>
                                <input type="text" class="form-control" id="height" name="height">
                            </div>
                            <div class="col">
                                <label for="weight" class="form-label">Weight</label>
                                <input type="text" class="form-control" id="weight" name="weight">
                            </div>
                            <div class="col">
                                <label for="blood_type" class="form-label">Blood Type</label>
                                <input type="text" class="form-control" id="blood_type" name="blood_type">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label for="religion" class="form-label">Religion</label>
                                <input type="text" class="form-control" id="religion" name="religion">
                            </div>
                            <div class="col">
                                <label for="income" class="form-label">Income</label>
                                <input type="text" class="form-control" id="income" name="income">
                            </div>
                        </div>

                        <!-- Address Info -->
                        <div class="mb-3">
                            <label for="residential_address" class="form-label">Residential Address</label>
                            <input type="text" class="form-control" id="residential_address" name="residential_address">
                        </div>
                        <div class="mb-3">
                            <label for="residential_zip" class="form-label">Residential Zip</label>
                            <input type="text" class="form-control" id="residential_zip" name="residential_zip">
                        </div>
                        <div class="mb-3">
                            <label for="boarding_address" class="form-label">Boarding Address</label>
                            <input type="text" class="form-control" id="boarding_address" name="boarding_address">
                        </div>
                        <div class="mb-3">
                            <label for="boarding_zip" class="form-label">Boarding Zip</label>
                            <input type="text" class="form-control" id="boarding_zip" name="boarding_zip">
                        </div>

                        <!-- Spouse Info -->
                        <hr>
                        <h5>Spouse Information</h5>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="spouse_surname" class="form-label">Spouse Surname</label>
                                <input type="text" class="form-control" id="spouse_surname" name="spouse_surname">
                            </div>
                            <div class="col">
                                <label for="spouse_first_name" class="form-label">Spouse First Name</label>
                                <input type="text" class="form-control" id="spouse_first_name" name="spouse_first_name">
                            </div>
                            <div class="col">
                                <label for="spouse_middle_name" class="form-label">Spouse Middle Name</label>
                                <input type="text" class="form-control" id="spouse_middle_name" name="spouse_middle_name">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="spouse_occupation" class="form-label">Spouse Occupation</label>
                            <input type="text" class="form-control" id="spouse_occupation" name="spouse_occupation">
                        </div>
                        <div class="mb-3">
                            <label for="spouse_employer" class="form-label">Spouse Employer</label>
                            <input type="text" class="form-control" id="spouse_employer" name="spouse_employer">
                        </div>
                        <div class="mb-3">
                            <label for="spouse_business_address" class="form-label">Spouse Business Address</label>
                            <input type="text" class="form-control" id="spouse_business_address" name="spouse_business_address">
                        </div>
                        <div class="mb-3">
                            <label for="spouse_telephone" class="form-label">Spouse Telephone</label>
                            <input type="text" class="form-control" id="spouse_telephone" name="spouse_telephone">
                        </div>

                        <!-- Parent Info -->
                        <hr>
                        <h5>Parents Information</h5>
                        <div class="row mb-3">
                            <div class="col">
                                <label for="father_surname" class="form-label">Father Surname</label>
                                <input type="text" class="form-control" id="father_surname" name="father_surname">
                            </div>
                            <div class="col">
                                <label for="father_first_name" class="form-label">Father First Name</label>
                                <input type="text" class="form-control" id="father_first_name" name="father_first_name">
                            </div>
                            <div class="col">
                                <label for="father_middle_name" class="form-label">Father Middle Name</label>
                                <input type="text" class="form-control" id="father_middle_name" name="father_middle_name">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="father_age" class="form-label">Father Age</label>
                            <input type="number" class="form-control" id="father_age" name="father_age">
                        </div>
                        <div class="mb-3">
                            <label for="father_education" class="form-label">Father Education</label>
                            <input type="text" class="form-control" id="father_education" name="father_education">
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label for="mother_maiden" class="form-label">Mother Maiden Name</label>
                                <input type="text" class="form-control" id="mother_maiden" name="mother_maiden">
                            </div>
                            <div class="col">
                                <label for="mother_first_name" class="form-label">Mother First Name</label>
                                <input type="text" class="form-control" id="mother_first_name" name="mother_first_name">
                            </div>
                            <div class="col">
                                <label for="mother_middle_name" class="form-label">Mother Middle Name</label>
                                <input type="text" class="form-control" id="mother_middle_name" name="mother_middle_name">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="mother_age" class="form-label">Mother Age</label>
                            <input type="number" class="form-control" id="mother_age" name="mother_age">
                        </div>
                        <div class="mb-3">
                            <label for="mother_education" class="form-label">Mother Education</label>
                            <input type="text" class="form-control" id="mother_education" name="mother_education">
                        </div>

                        <!-- Siblings -->
                        <hr>
                        <div class="mb-3">
                            <label for="sibling_names" class="form-label">Sibling Names</label>
                            <textarea class="form-control" id="sibling_names" name="sibling_names" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="sibling_birthdates" class="form-label">Sibling Birthdates</label>
                            <textarea class="form-control" id="sibling_birthdates" name="sibling_birthdates" rows="2"></textarea>
                        </div>

                        <!-- Education Background (Elementary, Secondary, Vocational, College) -->
                        <hr>
                        <h5>Educational Background</h5>
                        <!-- Repeat this row group for each level, like elementary, secondary, etc. -->

                        <!-- Example: Elementary -->
                        <div class="mb-3">
                            <label for="elementary_school" class="form-label">Elementary School</label>
                            <input type="text" class="form-control" id="elementary_school" name="elementary_school">
                        </div>
                        <div class="mb-3">
                            <label for="elementary_address" class="form-label">Elementary Address</label>
                            <input type="text" class="form-control" id="elementary_address" name="elementary_address">
                        </div>
                        <div class="mb-3">
                            <label for="elementary_year" class="form-label">Year Graduated</label>
                            <input type="text" class="form-control" id="elementary_year" name="elementary_year">
                        </div>
                        <div class="mb-3">
                            <label for="elementary_honors" class="form-label">Honors/Awards</label>
                            <input type="text" class="form-control" id="elementary_honors" name="elementary_honors">
                        </div>

                        <!-- Add similar sections for: secondary, vocational, and college -->

                    </form>

                </form>
                <!-- End Form -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="studentForm" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
</div>


<script>
    on_load(async function() {
        $api = await mypost("faculty/student_list");
        $backend = $api.backend;

        $data = $backend.data;
        $table = $("#studenttable").DataTable();

        $data.forEach(column => {
            $delete = `<button class="btn btn-danger" onclick="deleteUser(${column.id})"><i class='fe fe-delete'></i></button>`;
            $view = `<button class="btn btn-warning" onclick="showUSer(${column.id})"><i class='feather-eye'></i></button>`;
            $table.row.add([
                column.user_id ?? "-",
                column.first_name ?? "-",
                column.last_name ?? "-",
                column.middle_name ?? "-",
                column.name ?? "-",
                column.section ?? "-",
                column.nstp_component ?? "-",
                $delete + $view


            ]).draw();
        });
    });


    async function deleteUser(id) {
        $id = {
            id: id
        };
        $api = await mypost("student_info/student_delete", $id);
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

    async function showUSer($id) {
        $("#studentModal").modal("show");
        $param = {id : $id};
        $api = await mypost("faculty/studentbyid",$param);
        $backend = $api.backend;

        $data = $backend.data;
        $first_row = $backend.first_row;
        document.querySelector("#campusname").value = $first_row.name;
        for($i in $first_row){
            document.querySelector("#"+$i).value = $first_row[$i];
        }
        
    }
</script>