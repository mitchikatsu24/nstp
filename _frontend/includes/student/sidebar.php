<div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title">
                            <span>Main Menu</span>
                        </li>
                        <li class="">
                            <a href="<?=page("student/student_main")?>" id="anounce"><i class="feather-grid" ></i> <span> Announcement</span> </a>
                        </li>
                        
                        <li>
                            <a href="<?=page("student/studentform")?>" id="student"><i class="feather-grid"></i> <span> Student Profile</span> </a>
                        </li>

                        <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Grades</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("student/first_grades")?>" id="first">First Semester</a></li>
                                <li><a href="<?=page("student/second_grades")?>" id="second">Second Semester</a></li>
                            </ul>
                        </li>

                         <li>
                            <a href="<?=page("student/Immersion")?>" id="immersion"><i class="feather-grid"></i> <span>Immersion</span> </a>
                        </li>
                        
                        <li class="">
                            <a href="<?=page("student/enrollmentform")?>" id="en"><i class="feather-grid" ></i> <span> Enrolment</span> </a>
                        </li>
                        <li class="">
                            <a href="<?=page("student/student_qr")?>" id="qr"><i class="feather-grid" ></i> <span> qr code</span> </a>
                        </li>
                        
                        
                       
                        
                </div>
            </div>
        </div>
        <?php code_library() ?>

        <script>
            $currentpage = "<?=current_page()?>";
            console.log($currentpage);
             if($currentpage == "student/Immersion"){
                js_selector("#immersion").classList ="active";
            }
            if($currentpage == "student/first_grades"){
                js_selector("#first").classList ="active";
            }
            if($currentpage == "student/second_grades"){
                js_selector("#second").classList ="active";
            }
            if($currentpage == "student/studentform"){
                js_selector("#student").classList ="active";
            } 
            if($currentpage == "student/student_main"){
                js_selector("#anounce").classList ="active";
            }
            if($currentpage == "student/gallery"){
                js_selector("#immersion").classList ="active";
            }
            if($currentpage == "student/immersion_upload"){
                js_selector("#immersion").classList ="active";
            }
            if($currentpage == "student/enrollmentform"){
                js_selector("#en").classList ="active";
            } 
            if($currentpage == "student/student_qr"){
                js_selector("#qr").classList ="active";
            } 
        </script>