<div class="sidebar d-flex flex-column align-items-start px-3" style="line-height: 2.9;">
    <img src="<?=assets()?>/img/nstplogo.png" height="100" width="100"><i class="">NSTP Portal</i></img>
    <a href="#" class="nav-link"><i class="fas fa-book me-2"></i>Coursework</a>
    <a href="#" class="nav-link active"><i class="fas fa-clipboard-list me-2"></i>Grades</a>
    <a href="#" class="nav-link"><i class="fas fa-calendar-check me-2"></i>Attendance</a>
    <a href="#" class="nav-link"><i class="fas fa-book-open me-2"></i>Courses</a>
  </div>
  <style>
    .sidebar {
      width: 240px;
      height: 100vh;
      background-color: #e7efff;
      padding-top: 20px;
      position: fixed;
    }
    .sidebar .nav-link {
      color: green;
      font-weight: 500;
    }
    .sidebar .nav-link.active {
      background-color: #fff;
      border-radius: 8px;
      font-weight: bold;
    }
  </style>