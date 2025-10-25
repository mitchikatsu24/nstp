<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<title>Preskool - Login</title>

<link rel="shortcut icon" href="assets/img/favicon.png">

<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="<?=assets()?>/plugins/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/feather/feather.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/icons/flags/flags.css">

<link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="<?=assets()?>/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="<?=assets()?>/css/style.css">

<link rel="stylesheet" href="<?=assets('code/datatable.css')?>" />
<script src="<?=assets('code/swal.js')?>"></script>
<script src="<?=assets('code/jquery.js')?>"></script>
<script src="<?=assets('code/datatable.js')?>"></script>
<script src="<?=assets('code/jspost.js')?>"></script>
</head>
<body>

<div class="main-wrapper login-body">
<div class="login-wrapper">
<div class="container">
<div class="loginbox">
<div class="login-right">
<div class="login-right-wrap">
<h1>Welcome Admin!</h1>
<p class="account-subtitle">Need an account? <a href="<?=page('registerpage.php')?>">Sign Up</a></p>
<h2>Sign in</h2>

<form id="loginform">
<div class="form-group">
<label>og in as<span class="login-danger">*</span></label>
<select name="" id="as">
    <option value="action/login">admin</option>
    <option value="faculty/login">faculty</option>
</select>
<span class="profile-views"><i class="fas fa-user-circle"></i></span>
</div>
<div class="form-group">
<label>Username <span class="login-danger">*</span></label>
<input class="form-control" name="email" type="text">
<span class="profile-views"><i class="fas fa-user-circle"></i></span>
</div>
<div class="form-group">
<label>Password <span class="login-danger">*</span></label>
<input class="form-control pass-input" name="password" type="password" id="password">
<a onclick="togglePassword()"><span class="profile-views feather-eye toggle-password"></span></a>
</div>
<div class="forgotpass">
<div class="remember-me">
<label class="custom_check mr-2 mb-0 d-inline-flex remember-me"> Remember me
<input type="checkbox" name="radio">
<span class="checkmark"></span>
</label>
</div>
<a href="forgot-password.html">Forgot Password?</a>
</div>
<div class="form-group">
<button class="btn btn-primary btn-block" type="submit">Login</button>
</div>
</form>

    
</div>
</div>
</div>
</div>
</div>
</div>


<script src="assets/js/jquery-3.6.0.min.js"></script>

<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/feather.min.js"></script>

<script src="assets/js/script.js"></script>
</body>
</html>
<script>
  function togglePassword() {
    const passwordField = document.getElementById("password");
    if (passwordField.type === "password") {
      passwordField.type = "text"; // Show password
    } else {
      passwordField.type = "password"; // Hide password
    }
  }
</script>

<?=import_twal()?>

<script>
   addEventListener("DOMContentLoaded", ()=>{
     on_submit("#loginform", async()=>{
        event.preventDefault();
        $form_data = get_form_data("#loginform");
        $connect = await mypost(as.value,$form_data );
        log($connect);
        let backend = $connect.backend;
        $rowcount = backend.rowcount;
        
        
        if($rowcount == 0){
            twal.err({
                title: "Failed",
                text: "Wrong pass",
            });
        }
        else{
            twal.ok({
                text: "Login Success", 
            }).then(()=>{
                $users_info = backend.first_row;
                $type = $users_info?.type ?? "faculty";
                if($type == "superadmin"){
                    js_href("<?=page('superadmin/dashboard')?>");
                }
                if($type == "coordinator"){
                    js_href("<?=page('admin/dashboard')?>");
                }
                if($type == "faculty"){
                    localStorage.setItem("id", $users_info.id);
                    js_href("<?=page('instructor/dashboard')?>");
                }
                if($type == "student"){
                    localStorage.setItem("id", $users_info.id);
                    js_href("<?=page('student/student_main')?>");
                }
                
            });
        }
        
    });
   })
</script>