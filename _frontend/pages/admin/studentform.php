<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NSTP Student Information Sheet</title>
  <?php code_library() ?>
  <style>/* (same style block unchanged) */</style>
</head>
<body>
<form id="studentform">
    <div class="form-container">
        <!-- Header -->
        <div class="header">
            <div class="logo">Logo</div>
            <h1>NSTP STUDENT INFORMATION SHEET</h1>
            <div class="metadata">
                <p>Document Code: P-01-NSTP-CHMSU</p>
                <p>Revision No.: 4</p>
                <p>Effective Date: August 26, 2024</p>
                <p>Page: 1 of 1</p>
            </div>
        </div>
    <td colspan="8" class="checkbox-group">
      NSTP COMPONENT:
      <div id="comp">

      </div>
    </td>
  </tr>
  <div class="section-title">Personal Information</div>
  <div class="field-row">
      <label>Last Name:</label><input type="text" name="last_name" required>
      <label>First Name:</label><input type="text" name="first_name" required>
      <label>Middle Name:</label><input type="text" name="middle_name" required>
  </div>
  <div class="field-row">
  <label>Course:</label>
  <select name="course" id="department" class="form-control" required></select>

  <label>Campus:</label>
  <select name="campus" id="campus_list" class="form-control" required></select>

  <label>Year:</label>
  <input type="text" name="year_level" required>

  <label>Section:</label>
  <input type="text" name="section" required>
  </div>
  <div class="field-row">
      <label>Date of Birth:</label><input type="date" name="date_of_birth" required>
      <label>Place of Birth:</label><input type="text" name="place_of_birth" required>
      <label>Sex:</label>
      <label><input type="radio" name="sex" value="Male" required>M</label>
      <label><input type="radio" name="sex" value="Female" required>F</label>
  </div>
  <div class="field-row">
      <label>Citizenship:</label>
      <label><input type="radio" name="citizenship" value="Filipino" required>Filipino</label>
      <label><input type="radio" name="citizenship" value="Dual" required>Dual Citizenship</label>
      <label><input type="radio" name="citizenship_type" value="By birth" required> By birth</label>
      <label><input type="radio" name="citizenship_type" value="By naturalization" required> By naturalization</label>
  </div>
  <div class="field-row">
      <label>Civil Status:</label>
      <label><input type="radio" name="civil_status" value="Single" required> Single</label>
      <label><input type="radio" name="civil_status" value="Married" required> Married</label>
      <label><input type="radio" name="civil_status" value="Widowed" required> Widowed</label>
      <label><input type="radio" name="civil_status" value="Separated" required> Separated</label>
      <label><input type="radio" name="civil_status" value="Others" required> Others</label>
  </div>
  <div class="field-row">                   
      <label>Age:</label><input type="text" name="age" required>
      <label>Email Address:</label><input type="text" name="email" required>
      <label>Contact No.:</label><input type="text" name="contact_number" required>
  </div>
  <div class="field-row">
      <label>Height (m):</label><input type="text" name="height" required>
      <label>Weight (kg):</label><input type="text" name="weight" required>
      <label>Blood Type:</label><input type="text" name="blood_type" required>
  </div>
  <td colspan="2">Religion: <input type="text" name="religion" required></td>
  

  <!-- Monthly Family Income -->
  <div class="section-title">Family Income (Monthly)</div>
  <div class="checkbox-group">
      <label><input type="radio" name="income" value="below_5000" required> below ₱5,000.00</label>
      <label><input type="radio" name="income" value="5001_10000" required> ₱5,001-10,000</label>
      <label><input type="radio" name="income" value="10001_20000" required> ₱10,001-20,000</label>
  </div>
  <div class="checkbox-group">
      <label><input type="radio" name="income" value="20001_30000" required> ₱20,001-30,000</label>
      <label><input type="radio" name="income" value="30001_40000" required> ₱30,001-40,000</label>
      <label><input type="radio" name="income" value="40001_50000" required> ₱40,001-50,000</label>
  </div>
  <div class="checkbox-group">
      <label><input type="radio" name="income" value="50001_100000" required> ₱50,001-100,000</label>
      <label><input type="radio" name="income" value="100001_200000" required> ₱100,001-200,000</label>
      <label><input type="radio" name="income" value="200001_300000" required> ₱200,001-300,000</label>
      <label><input type="radio" name="income" value="300001_above" required> ₱301,000 & above</label>
  </div>

  <tr>
    <td colspan="2">Residential Address: <input type="text" name="residential_address" required></td>
    <td colspan="2">ZIP Code: <input type="text" name="residential_zip" required></td>
  </tr>
  <tr>
    <td colspan="2">Boarding House Address: <input type="text" name="boarding_address" required></td>
    <td colspan="2">ZIP Code: <input type="text" name="boarding_zip" required></td>
  </tr>

<div class="section-title">II. FAMILY BACKGROUND</div>
<table>
  <tr><td colspan="4">Spouse's Surname: <input type="text" name="spouse_surname" required></td></tr>
  <tr><td colspan="4">First Name: <input type="text" name="spouse_first_name" required></td></tr>
  <tr><td colspan="4">Middle Name: <input type="text" name="spouse_middle_name" required></td></tr>
  <tr><td colspan="4">Occupation: <input type="text" name="spouse_occupation" required></td></tr>
  <tr><td colspan="4">Employer/Business Name: <input type="text" name="spouse_employer" required></td></tr>
  <tr><td colspan="4">Business Address: <input type="text" name="spouse_business_address" required></td></tr>
  <tr><td colspan="4">Telephone No.: <input type="text" name="spouse_telephone" required></td></tr>

  <tr><td colspan="4">Father's Surname: <input type="text" name="father_surname" required></td></tr>
  <tr><td colspan="4">First Name: <input type="text" name="father_first_name" required></td></tr>
  <tr><td colspan="4">Middle Name: <input type="text" name="father_middle_name" required></td></tr>
  <tr><td colspan="2">Age: <input type="text" name="father_age" required></td><td colspan="2">Educational Attainment: <input type="text" name="father_education" required></td></tr>

  <tr><td colspan="4">Mother's Maiden Name: <input type="text" name="mother_maiden" required></td></tr>
  <tr><td colspan="4">First Name: <input type="text" name="mother_first_name" required></td></tr>
  <tr><td colspan="4">Middle Name: <input type="text" name="mother_middle_name" required></td></tr>
  <tr><td colspan="2">Age: <input type="text" name="mother_age" required></td><td colspan="2">Educational Attainment: <input type="text" name="mother_education" required></td></tr>

  <tr><td colspan="4">Name of Siblings: <input type="text" name="sibling_names"></td><td colspan="4">Date of birth: <input type="text" name="sibling_birthdates" required></td></tr>
</table>

<div class="section-title">III. EDUCATIONAL BACKGROUND</div>
<table>
  <tr>
    <th>LEVEL</th>
    <th>NAME OF SCHOOL</th>
    <th>SCHOOL ADDRESS</th>
    <th>YEAR GRADUATED</th>
    <th>SCHOOL HONORS RECEIVED</th>
  </tr>
  <tr>
    <td>Elementary</td><td><input type="text" name="elementary_school" required></td><td><input type="text" name="elementary_address" required></td><td><input type="text" name="elementary_year" required></td><td><input type="text" name="elementary_honors" required></td>
  </tr>
  <tr>
    <td>Secondary</td><td><input type="text" name="secondary_school"></td><td><input type="text" name="secondary_address"></td><td><input type="text" name="secondary_year"></td><td><input type="text" name="secondary_honors"></td>
  </tr>
  <tr>
    <td>Vocational</td><td><input type="text" name="vocational_school"></td><td><input type="text" name="vocational_address"></td><td><input type="text" name="vocational_year"></td><td><input type="text" name="vocational_honors"></td>
  </tr>
  <tr>
    <td>College</td><td><input type="text" name="college_school"></td><td><input type="text" name="college_address"></td><td><input type="text" name="college_year"></td><td><input type="text" name="college_honors"></td>
  </tr>
</table>

<button type="submit">Submit</button>

<div class="center">[STATUS BOX & OFFICIAL STAMP]</div>
</form>
</body>
</html>

<script>
    on_submit("#studentform", async function(){
        event.preventDefault();
        $data = get_form_data("#studentform");
        $result = await mypost("faculty/student_profile", $data);
        $backend = $result.backend;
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
    window.addEventListener("load", async function(){
        $result = await mypost("action/getcomponents");
        $backend = $result.backend;
        if($backend.code == 200){
            $data = $backend.data;
            $data.forEach(element => {
                add_html("#comp", `<label><input required type="radio" name="nstp_component" value="${element.name}"> ${element.name}</label>`);
            });
        }
    });
</script>
<style>
  * {
    box-sizing: border-box;
  }

  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 40px;
    background: white;
  }

  .form-container {
    max-width: 1000px;
    margin: auto;
    padding: 30px;
    border: 1px solid #000;
    background-color: #fff;
    page-break-inside: avoid;
  }

  .header {
    text-align: center;
    border-bottom: 2px solid black;
    margin-bottom: 20px;
    padding-bottom: 10px;
  }

  .logo {
    float: left;
    width: 100px;
    height: 100px;
    background: #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    font-weight: bold;
    font-size: 14px;
  }

  .metadata {
    font-size: 12px;
    text-align: right;
    line-height: 1.4;
  }

  .section-title {
    font-weight: bold;
    font-size: 16px;
    margin-top: 30px;
    border-top: 1px solid #000;
    padding-top: 10px;
  }

  .field-row {
    display: flex;
    flex-wrap: wrap;
    margin-bottom: 10px;
  }

  .field-row label {
    margin-right: 5px;
    font-size: 14px;
    width: auto;
  }

  .field-row input[type="text"],
  .field-row input[type="date"] {
    width: 180px;
    margin-right: 20px;
    padding: 4px;
    font-size: 14px;
    border: 1px solid #000;
  }

  input[type="radio"] {
    margin-left: 10px;
    margin-right: 5px;
  }

  .checkbox-group {
    margin: 10px 0;
    font-size: 14px;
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

  .center {
    text-align: center;
    font-weight: bold;
    margin-top: 30px;
    padding: 20px;
    border-top: 2px solid black;
  }

  button[type="submit"] {
    display: block;
    margin: 20px auto;
    padding: 10px 30px;
    font-size: 16px;
    cursor: pointer;
  }
</style>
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
            add_html("#campus_list", `<option value="${$campus_id}">${$name}</option>`);
        });
    }
</script>
<script>
    on_load(async function(){
        await showDeparments();
    }); on_load(async function(){
        await showCampuses();
    });
</script>


