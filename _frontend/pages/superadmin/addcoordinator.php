<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<title>Preskool - Students</title>

<link rel="shortcut icon" href="<?=assets()?>/img/favicon.png">

<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?=assets()?>/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/feather/feather.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/icons/flags/flags.css">

<link rel="stylesheet" href="<?=assets()?>/css/bootstrap-datetimepicker.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/select2/css/select2.min.css">

<link rel="stylesheet" href="<?=assets()?>/css/style.css">
<?php code_library() ?>
</head>
<body>

<div class="main-wrapper">

<?php include_page("topbarm")?>
<?php include_page("superadmin_sidebar/sidebar")?>




<div class="page-wrapper">
<div class="content container-fluid">

<div class="page-header">
<div class="row align-items-center">
<div class="col-sm-12">
<div class="page-sub-header">
<h3 class="page-title">Add Coordinator</h3>
<ul class="breadcrumb">
<li class="breadcrumb-item"><a href="<?=page("superadmin/coordinator_list")?>" class="btn btn-primary" style="color: white;">back</a></li>
</ul>
</div>
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="card comman-shadow">
<div class="card-body">
<form id="addcoordinator">
<div class="row">
<div class="col-12">
<h5 class="form-title student-info">Coordinator Information <span><a href="javascript:;"><i class="feather-more-vertical"></i></a></span></h5>
</div>
<div class="col-12 col-sm-4">
<div class="form-group local-forms">
<label>First Name <span class="login-danger">*</span></label>
<input class="form-control" type="text" placeholder="Enter First Name" name="first_name">
</div>
</div>
<div class="col-12 col-sm-4">
<div class="form-group local-forms">
<label>Last Name <span class="login-danger">*</span></label>
<input class="form-control" type="text" placeholder="Enter First Name" name="last_name">
</div>
</div>

<div class="col-12 col-sm-4">
<div class="form-group local-forms">
<label>campus<span class="login-danger">*</span></label>
<select name="campus" id="campus" class="form-control select">
</select>
</div>
</div>


<div class="col-12 col-sm-4">
<div class="form-group local-forms">
<label>username or email</label>
<input name="email" class="form-control" type="text" placeholder="Enter username or email">
</div>
</div>

<div class="col-12 col-sm-4">
<div class="form-group local-forms">
<label>pasword </label>
<input name="password" class="form-control" type="text" placeholder="Enter Password">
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


<script src="<?=assets()?>/js/jquery-3.6.0.min.js"></script>

<script src="<?=assets()?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="<?=assets()?>/js/feather.min.js"></script>

<script src="<?=assets()?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

<script src="<?=assets()?>/plugins/select2/js/select2.min.js"></script>

<script src="<?=assets()?>/plugins/moment/moment.min.js"></script>
<script src="<?=assets()?>/js/bootstrap-datetimepicker.min.js"></script>

<script src="<?=assets()?>/js/script.js"></script>
</body>
</html>

<script>
    on_submit("#addcoordinator", async()=>{
        event.preventDefault(); // para nd mg reload ang page
        $postdata = get_form_data("#addcoordinator"); // kwaon tanan nga unod ng mga input kg select sa form
        $api = await mypost("super_admin/add", $postdata); // ma connect na sa backend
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
<script>
    // campus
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


    //

   /** async function showDeparments(){
        $api =  await mypost("Get/department");
        $backend = $api.backend;

        $data = $backend.data ?? [];
    
        $data.forEach(column => {
            $campus_id = column.campus_id;
            $name = column.name;
            add_html("#department", `<option value="${}">${}</option>`);
        });
    } **/



</script>


<script>
    on_load(async function(){
        await showCampuses();
    });
</script>