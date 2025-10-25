<div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title">
                            <span>Main Menu</span>
                        </li>
                        <li class="">
                            <a href="<?=page("instructor/dashboard")?>" id="dash"><i class="feather-grid"></i> <span> Dashboard</span> <span
                                    class=""></span></a>
                        </li>
                        
                        <li class="submenu">
                            <a href="#"><i class="fas fa-graduation-cap"></i> <span>Grades</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("instructor/add_grades")?>" id="grades">Students List</a></li>
                                <li><a href="<?=page("instructor/select_department")?>" id="studentg">Student Grades</a></li>   
                            </ul>
                        </li>
                        <li class="">
                            <a href="<?=page("instructor/immersion")?>" id="immersions"><i class="fas fa-building"></i> <span> Immersion</span> <span
                                    class=""></span></a>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Reports</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="subjects.html">BSFI</a></li>
                                <li><a href="add-subject.html">BSIT</a></li>
                            </ul>
                        </li>
                        <li class="">
                            <a href="<?=page("instructor/importstudent")?>" id="stud"><i class="feather-grid"></i> <span> add student</span> <span
                                    class=""></span></a>
                        </li>
                        
                </div>
            </div>
        </div>
        <?php code_library()
        ?>
        <script>
            $currentpage = "<?=current_page()?>";
            if($currentpage == "instructor/add_grades"){
                js_selector("#grades").classList ="active";
            }
            if($currentpage == "instructor/select_department"){
                js_selector("#studentg").classList ="active";
            }
            if($currentpage == "instructor/department_bsit"){
                js_selector("#studentg").classList ="active";
            }
            if($currentpage == "instructor/dashboard_list"){
                js_selector("#studentg").classList ="active";
            }
            if($currentpage == "instructor/student_grades"){
                js_selector("#bsit1").classList ="active";
            }
            if($currentpage == "instructor/immersion"){
                js_selector("#immersions").classList ="active";
            }
            if($currentpage == "instructor/dashboard"){
                js_selector("#dash").classList ="active";
            }
            if($currentpage == "instructor/department_bsit"){
                js_selector("#dash").classList ="active";
            }
            if($currentpage == "instructor/dashboard_list"){
                js_selector("#dash").classList ="active";
            }
            if($currentpage == "instructor/gallery"){
                js_selector("#immersions").classList ="active";
            }
            if($currentpage == "instructor/members"){
                js_selector("#immersions").classList ="active";
            }
            if($currentpage == "instructor/importstudent"){
                js_selector("#stud").classList ="active";
            }
            
        </script>