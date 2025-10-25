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
    <?php include_page('faculty_sidebar/sidebar.php') ?>

    <div class="page-wrapper">
      <div class="content container-fluid">

        <div class="page-header">
          <div class="row">
            <div class="col-sm-12">
              <div class="page-sub-header">
                <h3 class="page-title">Instructor</h3>
                <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="<?= page("instructor/department_bsit") ?>" class="btn btn-primary" style="color: white;">Back</a></li>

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
                    </div>
                    <div class="col-auto text-end float-end ms-auto download-grp">
                      <a href="#" class="btn btn-outline-primary me-2"><i class="fas fa-download"></i> Download</a>
                      <a href="<?= page("instructor/add_grades") ?>" class="btn btn-primary"><i class="fas fa-plus"></i></a>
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
                        <th>Course</th>
                        <th>Section</th>
                        <th>First Semester</th>
                        <th>First Semester</th>
                        <th>Components</th>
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
                        <td>89</td>
                        <td>90</td>
                        <td>CWTS</td>
                        <td class="text-end">
                          <div class="actions ">
                            <a href="javascript:;" onclick="openModal('Jane Smith')" class="btn btn-sm bg-success-light me-2 ">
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


      <footer>
        <p>Copyright © 2022 Dreamguys.</p>
      </footer>

    </div>

  </div>
  <!-- Modal -->
  <div id="gradeModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3>Add Grade for <span id="studentName"></span></h3>

      <input type="text" placeholder="Enter grade" id="gradeInput" />
      <select id="semesterSelect" style="width: 100%; padding: 8px; margin-top: 10px;">
        <option value="">Select Term</option>
        <option value="1st Semester">Mid Term</option>
        <option value="2nd Semester">End Term</option>
      </select>
      <select id="semesterSelect" style="width: 100%; padding: 8px; margin-top: 10px;">
        <option value="">Select Semester</option>
        <option value="1st Semester">1st Semester</option>
        <option value="2nd Semester">2nd Semester</option>
      </select>

      <input type="date" id="yearInput" style="width: 100%; padding: 8px; margin-top: 10px;" />

      <button onclick="submitGrade()" class="btn btn-primary">Submit</button>
    </div>
  </div>
  <?= import_packages("ctr", "tyrux", "twal") ?>


  <script>
    addEventListener("DOMContentLoaded", () => {
      tyrax.get({
        url: "grades/get",
        response: (send) => {
          $data = send.data;
          $table = $("#studenttable").DataTable();
          $table.clear().draw();
          $data.forEach(column => {
            $table.row.add([
              column.firstname,
              column.lastname,
              column.course,
              column.section,
              column.campus,
              column.name,
              column.grades,
              column.term,
              column.semester,
              `<button class="btn btn-danger" onclick=""><i class="fa fa-trash"></i></button>`,
              `<button class="btn btn-primary " onclick="openModal('${column.firstname}', '${column.id}')"><i class="fa-solid fa-address-card"></i></button>`
            ]).draw();
          });
        }
      })
    })
  </script>

  <script>
    function openModal(name) {
      document.getElementById('studentName').innerText = name;
      document.getElementById('gradeModal').style.display = 'block';
    }

    function closeModal() {
      document.getElementById('gradeModal').style.display = 'none';
      document.getElementById('gradeInput').value = '';
    }

    function submitGrade() {
      const name = document.getElementById('studentName').innerText;
      const grade = document.getElementById('gradeInput').value;
      alert(`Grade "${grade}" added for ${name}`);
      closeModal();
    }

    // Close modal if user clicks outside of it
    window.onclick = function(event) {
      const modal = document.getElementById('gradeModal');
      if (event.target == modal) {
        closeModal();
      }
    }
  </script>
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    .student-list {
      max-width: 400px;
      margin: 50px auto;
    }

    .student {
      display: flex;
      justify-content: space-between;
      padding: 10px;
      border: 1px solid #ccc;
      margin-bottom: 5px;
      border-radius: 4px;
    }

    .plus-icon {
      cursor: pointer;
      color: green;
      font-weight: bold;
      font-size: 20px;
    }

    /* Modal styling */
    .modal {
      display: none;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
      background-color: #fff;
      margin: 15% auto;
      padding: 20px;
      width: 300px;
      border-radius: 5px;
    }

    .close {
      float: right;
      cursor: pointer;
      font-size: 18px;
      color: red;
    }

    input[type="text"] {
      width: 100%;
      padding: 8px;
      margin-top: 10px;
    }

    button {
      margin-top: 10px;
    }
  </style>




  <script src="<?= assets() ?>/js/jquery-3.6.0.min.js"></script>

  <script src="<?= assets() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

  <script src="<?= assets() ?>/js/feather.min.js"></script>

  <script src="<?= assets() ?>/plugins/slimscroll/jquery.slimscroll.min.js"></script>

  <script src="<?= assets() ?>/plugins/datatables/datatables.min.js"></script>

  <script src="<?= assets() ?>/js/script.js"></script>