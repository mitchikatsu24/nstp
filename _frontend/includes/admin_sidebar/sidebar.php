<div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title">
                            <span>Main Menu</span>
                        </li>
                        <li class="">
                            <a href="<?=page("admin/dashboard")?>" id="dashs"><i class="feather-grid"></i> <span> Dashboard</span> <span
                                    class=""></span></a>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-graduation-cap"></i> <span> Students</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("admin/pending_student")?>" id="pending">Pending List</a></li>
                                <li><a href="<?=page("admin/registered_list")?>" id="registered">Registered Student</a></li>
                                <li><a href="<?=page("admin/student_list")?>" id="studentlist">Student Master List</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-chalkboard-teacher"></i> <span>Instructors</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("admin/instructor_list")?>" id="inslist">Instructor List</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-building"></i> <span> Immersion</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="departments.html">LTS</a></li>
                                <li><a href="<?=page("admin/cwts_immersion")?>" id="cwts">CWTS</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Grades</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("admin/bscrim_g")?>" id="bscrim">BSCRIM</a></li>
                                <li><a href="<?=page("admin/bsit_g")?>" id="bsit">BSIT</a></li>
                                <li><a href="<?=page("admin/beed_g")?>" id="beed">BEED</a></li>
                                <li><a href="edit-subject.html">BTLED</a></li>
                                <li><a href="edit-subject.html">BSED</a></li>
                                <li><a href="edit-subject.html">BSBA</a></li>
                                <li><a href="edit-subject.html">BSFI</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Enrollment</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("admin/pending_enroll")?>" id="pendingenroll">Pending</a></li>
                                <li><a href="<?=page("admin/enrolled_list")?>" id="enrolled">Enrolled</a></li>
                            </ul>
                        </li>
                         <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Department</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("admin/add_department")?>" id="adddepartment">Add Department</a></li>
                                <li><a href="<?=page("admin/department_list")?>" id="departmentlist">Department List</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Announcement</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("admin/upload_announcement")?>" id="upload">Upload</a></li>
                                
                            </ul>
                        </li>
                </div>
            </div>
        </div>
             <?php code_library()
        ?>
        <script>
            $currentpage = "<?=current_page()?>";
            if($currentpage == "admin/pending_student"){
                js_selector("#pending").classList ="active";
            }
            if($currentpage == "admin/student_list"){
                js_selector("#studentlist").classList ="active";
            }
            if($currentpage == "admin/registered_list"){
                js_selector("#registered").classList ="active";
            }
            if($currentpage == "admin/dashboard"){
                js_selector("#dashs").classList ="active";
            }
            if($currentpage == "admin/instructor_list"){
                js_selector("#inslist").classList ="active";
            }
            if($currentpage == "admin/addfaculty"){
                js_selector("#inslist").classList ="active";
            }
            if($currentpage == "admin/pending_enroll"){
                js_selector("#pendingenroll").classList ="active";
            }
            if($currentpage == "admin/enrolled_list"){
                js_selector("#enrolled").classList ="active";
            }
            if($currentpage == "admin/bsit_g"){
                js_selector("#bsit").classList ="active";
            }
            if($currentpage == "admin/bscrim_g"){
                js_selector("#bscrim").classList ="active";
            }
            if($currentpage == "admin/beed_g"){
                js_selector("#beed").classList ="active";
            }
            if($currentpage == "admin/cwts_immersion"){
                js_selector("#cwts").classList ="active";
            }
            if($currentpage == "admin/gallery"){
                js_selector("#cwts").classList ="active";
            }
            if($currentpage == "admin/instructor_members"){
                js_selector("#cwts").classList ="active";
            }
            if($currentpage == "admin/add_department"){
                js_selector("#adddepartment").classList ="active";
            }
            if($currentpage == "admin/department_list"){
                js_selector("#departmentlist").classList ="active";
            }
             if($currentpage == "admin/upload_announcement"){
                js_selector("#upload").classList ="active";
            }
            
        </script>