<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>Preskool - Students</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
        }

        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .page-wrapper {
            width: 100%;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .content {
            padding: 20px;
        }

        .page-header {
            margin-bottom: 20px;
        }

        .page-sub-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-weight: 700;
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: #fff;
            background-color: #3d5ee1;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
        }

        .card {
            border: none;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .card-body {
            padding: 30px;
        }

        .form-title {
            font-size: 18px;
            font-weight: 600;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-title span a i {
            font-size: 16px;
            color: #6c757d;
        }

        .local-forms .form-control,
        .local-forms .form-select {
            border-radius: 4px;
            border: 1px solid #ced4da;
            padding: 10px 12px;
            height: auto;
        }

        .local-forms label {
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
        }

        .login-danger {
            color: #dc3545;
        }

        .students-up-files {
            text-align: center;
            margin-bottom: 20px;
        }

        .students-up-files .uplod {
            border: 2px dashed #ced4da;
            padding: 20px;
            border-radius: 8px;
        }

        .file-upload {
            cursor: pointer;
            font-weight: 600;
        }

        .student-submit {
            text-align: center;
        }

        .student-submit .btn-primary {
            background-color: #3d5ee1;
            border-color: #3d5ee1;
            padding: 12px 40px;
            font-size: 16px;
            border-radius: 4px;
        }

        /* NSTP form table and field-row styles */
        .field-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .field-row label {
            margin-right: 5px;
            font-size: 14px;
            width: auto;
            align-self: center;
        }

        .field-row input[type="text"],
        .field-row input[type="date"],
        .field-row select {
            flex: 1;
            margin-right: 20px;
            padding: 4px;
            font-size: 14px;
            border: 1px solid #000;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table tr,
        table td,
        table th {
            border: 1px solid #000;
            padding: 6px;
            font-size: 14px;
            vertical-align: top;
        }

        table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }

        .checkbox-group {
            margin: 10px 0;
            font-size: 14px;
        }

        .table-responsive {
            margin-bottom: 20px;
        }

        /* Step Form Styles */
        .step-form-container {
            position: relative;
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
        }

        .step-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="main-wrapper">

        <div class="header">
        </div>

        <div class="sidebar">
        </div>

        <div class="page-wrapper">
            <div class="content container-fluid">

                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-sm-12">
                            <div class="page-sub-header">
                                <h3 class="page-title">Add Students</h3>
                                <ul class="breadcrumb">
                                    <li class="breadcrumb-item">
                                        <a href="<?= page("student/student_main") ?>"  class="btn btn-primary" style="color:white;">back</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <div class="card comman-shadow">
                            <div class="card-body">
                                <div class="step-form-container">
                                    <form id="studentform">
                                        <div class="step-content active" id="step-1">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">
                                                        NSTP STUDENT INFORMATION SHEET
                                                        <span><a href="javascript:;"><i class="feather-more-vertical"></i></a></span>
                                                    </h5>
                                                </div>

                                                <div class="col-12">
                                                    <h5 class="form-title student-info">
                                                        Personal Information
                                                    </h5>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group local-forms">
                                                        <label>NSTP COMPONENT:</label>
                                                        <div class="checkbox-group" id="comp">
                                                            <label><input required type="radio" name="nstp_component" value="CWTS"> CWTS</label>
                                                            <label><input required type="radio" name="nstp_component" value="LTS"> LTS</label>
                                                            <label><input required type="radio" name="nstp_component" value="ROTC"> ROTC</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Last Name <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" placeholder="Enter Last Name" name="last_name" required>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>First Name <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" placeholder="Enter First Name" name="first_name" required>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Middle Name <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" placeholder="Enter Middle Name" name="middle_name" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="step-navigation">
                                                <button type="button" class="btn btn-primary next-step">Next</button>
                                            </div>
                                        </div>

                                        <div class="step-content" id="step-2">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">
                                                        Personal Information (continued)
                                                    </h5>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Course <span class="login-danger">*</span></label>
                                                        <select name="course" id="department" class="form-control" required>
                                                            <option>Select Department</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Campus <span class="login-danger">*</span></label>
                                                        <select name="campus" id="campus" class="form-control" required>
                                                            <option>Select Campus</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Year <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" placeholder="Enter Year" name="year_level" required>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Section <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" placeholder="Enter Section" name="section" required>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Date of Birth <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="date" name="date_of_birth" required>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Place of Birth <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" placeholder="Enter Place of Birth" name="place_of_birth" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="step-navigation">
                                                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                                                <button type="button" class="btn btn-primary next-step">Next</button>
                                            </div>
                                        </div>

                                        <div class="step-content" id="step-3">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">
                                                        Citizenship & Family Background
                                                    </h5>
                                                </div>
                                                <div class="col-12 col-sm-4">
                                                    <div class="form-group local-forms">
                                                        <label>Sex <span class="login-danger">*</span></label>
                                                        <div class="checkbox-group">
                                                            <label><input type="radio" name="sex" value="Male" > Male</label>
                                                            <label><input type="radio" name="sex" value="Female" > Female</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="form-group local-forms">
                                                        <label>Citizenship <span class="login-danger">*</span></label>
                                                        <div class="checkbox-group">
                                                            <label><input type="radio" name="citizenship" value="Filipino"> Filipino</label>
                                                            <label><input type="radio" name="citizenship" value="Dual" > Dual Citizenship</label>
                                                            <label><input type="radio" name="citizenship_type" value="By birth" > By birth</label>
                                                            <label><input type="radio" name="citizenship_type" value="By naturalization" > By naturalization</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-12">
                                                    <h5 class="form-title student-info">
                                                        Family Background
                                                    </h5>
                                                </div>

                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Father's Surname <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" name="father_surname">
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6">
                                                    <div class="form-group local-forms">
                                                        <label>Mother's Maiden Name <span class="login-danger">*</span></label>
                                                        <input class="form-control" type="text" name="mother_maiden" >
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="step-navigation">
                                                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                                                <button type="button" class="btn btn-primary next-step">Next</button>
                                            </div>
                                        </div>

                                        <div class="step-content" id="step-4">
                                            <div class="row">
                                                <div class="col-12">
                                                    <h5 class="form-title student-info">
                                                        Educational Background
                                                    </h5>
                                                </div>
                                                <div class="col-12">
                                                    <div class="table-responsive">
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>LEVEL</th>
                                                                    <th>NAME OF SCHOOL</th>
                                                                    <th>SCHOOL ADDRESS</th>
                                                                    <th>YEAR GRADUATED</th>
                                                                    <th>SCHOOL HONORS RECEIVED</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>Elementary</td>
                                                                    <td><input type="text" name="elementary_school" ></td>
                                                                    <td><input type="text" name="elementary_address"></td>
                                                                    <td><input type="text" name="elementary_year" ></td>
                                                                    <td><input type="text" name="elementary_honors"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Secondary</td>
                                                                    <td><input type="text" name="secondary_school" ></td>
                                                                    <td><input type="text" name="secondary_address" ></td>
                                                                    <td><input type="text" name="secondary_year" ></td>
                                                                    <td><input type="text" name="secondary_honors"></td>
                                                                </tr>
                                                                <tr>
                                                                    <td>College</td>
                                                                    <td><input type="text" name="college_school"></td>
                                                                    <td><input type="text" name="college_address" ></td>
                                                                    <td><input type="text" name="college_year" ></td>
                                                                    <td><input type="text" name="college_honors" ></td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="step-navigation">
                                                <button type="button" class="btn btn-secondary prev-step">Previous</button>
                                                <button type="submit" class="btn btn-primary">Submit</button>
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
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-slimScroll/1.3.8/jquery.slimscroll.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>

    <script>
        // Initialize Feather icons
        feather.replace();

        $(document).ready(function () {
            let currentStep = 1;

            // Show initial step
            $(`#step-${currentStep}`).addClass('active');

            // Handle "Next" button click
            $('.next-step').on('click', function () {
                const currentStepForm = $(`#step-${currentStep}`);
                const inputs = currentStepForm.find('input[required], select[required]');
                let allInputsFilled = true;

                inputs.each(function () {
                    const input = $(this);
                    if (input.attr('type') === 'radio') {
                        const radioName = input.attr('name');
                        if (!$(`input[name='${radioName}']:checked`).length) {
                            allInputsFilled = false;
                            input.closest('.form-group').addClass('has-validation');
                            // You might want to add a visible message here
                        }
                    } else if (!input.val()) {
                        allInputsFilled = false;
                        input.addClass('is-invalid');
                    } else {
                        input.removeClass('is-invalid');
                    }
                });

                if (allInputsFilled) {
                    currentStepForm.removeClass('active');
                    currentStep++;
                    $(`#step-${currentStep}`).addClass('active');
                } else {
                    alert('Please fill out all required fields before proceeding.');
                }
            });

            // Handle "Previous" button click
            $('.prev-step').on('click', function () {
                $(`#step-${currentStep}`).removeClass('active');
                currentStep--;
                $(`#step-${currentStep}`).addClass('active');
            });
        });
    </script>
</body>

</html>
<?=import_packages("ctr", "tyrux", "twal")?>
<?=import_jspost()?>
<?=import_swal()?>

<script>
    on_submit("#studentform", async function(){
        event.preventDefault();
        $data = get_form_data("#studentform");
        $result = await mypost("faculty/student_profile", $data);
        $backend = $result.backend;
        if(backend.code == 202){
          twal.err(backend.message);
        }
        if($backend.code == 200){
            Swal.fire({
                title: "Success",
                text: $backend.message,
                icon: "success"
            }).then(()=>{
                reload();
            });
        }else{
            log($backend);
           Swal.fire({
                title: "Error",
                text: $backend.message,
                icon: "error"
            }).then(()=>{
               
            }); 
        }
    });
</script>

<script>
    async function showDeparments(){
        $api =  await mypost("Get/department");
        $backend = $api.backend;

        $data = $backend.data ?? [];
    
        $data.forEach(column => {
            $department_id = column.department_id;
            $section = column.section;
            add_html("#department", `<option value="${$department_id}">${$section}</option>`);
        });
    } 
    async function showCampuses(){
        $api =  await mypost("Get/campus");
        $backend = $api.backend;

        $data = $backend.data ?? [];
    
        $data.forEach(column => {
            $campus_id = column.campus_id;
            $name = column.name;
            add_html("#campus", `<option value="${$campus_id}">${$name}</option>`);
        });
    }
</script>
<script>
  addEventListener("DOMContentLoaded", async()=>{
    await showDeparments();
    await showCampuses();
  });

</script>

