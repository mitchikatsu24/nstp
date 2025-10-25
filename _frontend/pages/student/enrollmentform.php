<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>NSPT Enrollment Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 40px;
    }

    .form-container {
      width: 900px;
      margin: 0 auto;
      border: 2px solid #000;
      padding: 20px;
      position: relative;
    }

    .top-section {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
    }

    .logo-box {
      width: 100px;
      height: 100px;
      border: 1px solid #000;
      text-align: center;
      font-size: 10px;
    }

    .header-title {
      text-align: center;
      margin-top: 10px;
    }

    .document-meta {
      font-size: 12px;
      border: 1px solid #000;
      padding: 5px;
      line-height: 1.3;
    }

    .student-copy {
      font-size: 12px;
      border: 1px solid #000;
      display: inline-block;
      padding: 2px 5px;
      margin-top: 5px;
    }

    .title-section {
      text-align: center;
      margin-top: 10px;
    }

    .form-row {
      display: flex;
      flex-wrap: wrap;
      margin-top: 8px;
    }

    .form-row label {
      font-weight: normal;
      margin-right: 5px;
    }

    .underline {
      border-bottom: 1px solid #000;
      flex: 1;
      margin-right: 10px;
    }

    .short-line {
      width: 100px;
      border-bottom: 1px solid #000;
      display: inline-block;
    }

    .form-section {
      margin-top: 20px;
    }

    .signature-section {
      display: flex;
      justify-content: space-between;
      margin-top: 40px;
    }

    .signature-box {
      text-align: center;
      width: 40%;
    }

    .signature-line {
      border-bottom: 1px solid #000;
      margin-bottom: 5px;
      height: 30px;
    }

    .stamp {
      border: 1px solid #000;
      width: 100px;
      height: 60px;
      text-align: center;
      font-size: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 20px;
    }

    .checkbox-group {
      border: 1px solid #000;
      padding: 10px 20px;
      font-size: 14px;
      line-height: 1.8;
    }

    .submit-button {
  text-align: right;
  margin-top: 40px;
}

.submit-button button {
  padding: 10px 30px;
  font-size: 16px;
  cursor: pointer;
  border: none;
  border-radius: 3px;
  background-color: #28a745; /* Green */
  color: white;
  transition: background-color 0.3s ease;
}

.submit-button button:hover {
  background-color: #218838;
}


  </style>
</head>
<body>
    <button style="background-color:#3d5ee1;height:40px;width:60px;border-radius:3px;border:solid 1px #3d5ee1; "><a href="<?=page("student/student_main")?>" class="btn btn-primary" style ="text-decoration:none;color:white;">Back</a></button>

  <div class="form-container">
    <div class="top-section">
      <div>
        <div class="logo-box">LOGO</div>
        <div class="student-copy">Student's Copy</div>
      </div>

      <div class="document-meta">
        Document Code: F.02-NSTP-CHMSU<br>
        Revision No.: 0<br>
        Effective Date: August 26, 2024<br>
        Page: 1 of 1
      </div>
    </div>

    <div class="title-section">
      <h3 style="margin: 5px 0;">NSTP ENROLMENT FORM</h3>
      <strong>NATIONAL SERVICE TRAINING PROGRAM (NSTP)</strong><br>
      A.Y. <span class="short-line"></span> Semester: <span class="short-line"></span>
      <div style="margin-top: 10px;">Date: <span class="short-line"></span></div>
    </div>

    <div class="form-section">
      <div class="form-row">
        <label>Name:</label><div class="underline"></div>
        <label>Sex:</label><div class="underline" style="width: 100px;"></div>
        <label>Contact Nr.:</label><div class="underline" style="width: 150px;"></div>
      </div>

      <div class="form-row">
        <label>Course:</label><div class="underline"></div>
        <label>Year & Section:</label><div class="underline" style="width: 150px;"></div>
        <label>Major/Specialization:</label><div class="underline" style="width: 150px;"></div>
      </div>

      <div class="form-row">
        <label>Age:</label><div class="underline" style="width: 50px;"></div>
        <label>Date of Birth:</label><div class="underline" style="width: 200px;"></div>
        <label>Place of Birth:</label><div class="underline" style="width: 200px;"></div>
      </div>

      <div class="form-row">
        <label>Town/City Address:</label><div class="underline"></div>
        <label>Province:</label><div class="underline" style="width: 200px;"></div>
      </div>

      <div class="form-row">
        <label>Civil Status:</label><div class="underline" style="width: 150px;"></div>
        <label>Religion:</label><div class="underline" style="width: 200px;"></div>
        <label>Email Add:</label><div class="underline" style="width: 200px;"></div>
      </div>

      <div class="form-row">
        <label>Contact Person in case of emergency:</label><div class="underline"></div>
      </div>

      <div class="form-row">
        <label>Relation:</label><div class="underline" style="width: 200px;"></div>
        <label>Contact No.:</label><div class="underline" style="width: 200px;"></div>
      </div>

      <div class="form-row">
        <label>Address:</label><div class="underline"></div>
      </div>
    </div>

    <div class="signature-section">
      <div class="signature-box">
        <div class="signature-line"></div>
        Student's Signature
      </div>
      <div class="signature-box">
        <div class="signature-line"></div>
        NSTP Instructor
      </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 30px;">
      <div class="checkbox-group">
        <label style="display: flex; align-items: center;">
          <input type="checkbox" style="margin-right: 10px;"> CWTS
        </label>
        <label style="display: flex; align-items: center;">
          <input type="checkbox" style="margin-right: 10px;"> LTS
        </label>
        <label style="display: flex; align-items: center;">
          <input type="checkbox" style="margin-right: 10px;"> ROTC
        </label>
      </div>
      <div class="stamp">STAMP<br>AREA</div>
    </div>

    <div class="submit-button">
      <button type="submit">Submit</button>
    </div>
  </div>

</body>
</html>