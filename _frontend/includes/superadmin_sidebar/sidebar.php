<div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title">
                            <span>Main Menu</span>
                        </li>
                        <li class="">
                            <a href="<?=page("superadmin/dashboard")?>" id="admibdashboard"><i class="feather-grid"></i> <span> Dashboard</span> <span
                                    class=""></span></a>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-graduation-cap"></i> <span> Students</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("superadmin/binalbagan_student")?>" id="binalbaganstudent">CHMSU-Binalbagan</a></li>
                                <li><a href="<?=page("superadmin/alijis_student")?>" id="alijisstudent">CHMSU-Alijis</a></li>
                                <li><a href="<?=page("superadmin/fortunetown_student")?>" id="fortunetownstudent">CHMSU-Fortune Town</a></li>
                                <li><a href="<?=page("superadmin/talisay_student")?>" id="talisaystudent">CHMSU-Talisay</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#" id=""><i class="fas fa-chalkboard-teacher"></i> <span>Coordinator</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("superadmin/coordinator_list")?>" id="list_coordinator">Coordinator List</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-building"></i> <span> Campuses</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("superadmin/campuslist")?>" id="campuslist">Campus List</a></li>
                                <li><a href="<?=page("superadmin/addcampus")?>" id="campusadd">Campus Add</a></li>
                                
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-clipboard"></i> <span>Component</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("superadmin/component_list")?>" id="componentlist">Component List</a></li>
                                <li><a href="<?=page("superadmin/addcomponent")?>" id="componentadd">Add Component</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-clipboard-list"></i> <span>Instructor</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("superadmin/instructor_list.php")?>" id="instructorlist">Instructor List</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="#"><i class="fas fa-book-reader"></i> <span>Immersion</span> <span
                                    class="menu-arrow"></span></a>
                            <ul>
                                <li><a href="<?=page("superadmin/immersion_components")?>" id="immersionc">CHMSU-Binalbagan</a></li>
                                <li><a href="subjects.html">CHMSU-Alijis</a></li>
                                <li><a href="subjects.html">CHMSU-Fortune Town</a></li>
                                <li><a href="subjects.html">CHMSU-Talisay</a></li>          
                            </ul>
                        </li>
                </div>
            </div>
        </div>
             <?php code_library()
        ?>
        <script>
            $currentpage = "<?=current_page()?>";
            if($currentpage == "superadmin/campuslist"){
                js_selector("#campuslist").classList ="active";
            }
            if($currentpage=="superadmin/addcampus"){
                js_selector("#campusadd").classList ="active";
            }
            if($currentpage == "superadmin/addcomponent"){
                js_selector("#componentadd").classList ="active";   
            }
            if($currentpage == "superadmin/add_department"){
                js_selector("#departmentadd").classList ="active";   
            }
            if($currentpage == "superadmin/dashboard"){
                js_selector("#admibdashboard").classList ="active";   
            }
            if($currentpage == "superadmin/campus_edit"){
                js_selector("#edit_campus").classList ="active";   
            }
            if($currentpage == "superadmin/component_list"){
                js_selector("#componentlist").classList ="active";   
            }
            if($currentpage == "superadmin/component_edit"){
                js_selector("#componentedit").classList ="active";   
            }
            if($currentpage == "superadmin/instructor_list"){
                js_selector("#instructorlist").classList ="active";   
            }
            if($currentpage == "superadmin/coordinator_edit"){
                js_selector("#editcoordinator").classList ="active";   
            }
            if($currentpage == "superadmin/coordinator_list"){
                js_selector("#list_coordinator").classList ="active";   
            }
            if($currentpage == "superadmin/binalbagan_student"){
                js_selector("#binalbaganstudent").classList ="active";   
            }
            if($currentpage == "superadmin/alijis_student"){
                js_selector("#alijisstudent").classList ="active";   
            }
            if($currentpage == "superadmin/fortunetown_student"){
                js_selector("#fortunetownstudent").classList ="active";   
            }
            if($currentpage == "superadmin/talisay_student"){
                js_selector("#talisaystudent").classList ="active";   
            }
            if($currentpage == "superadmin/immersion_components"){
                js_selector("#immersionc").classList ="active";   
            }
            if($currentpage == "superadmin/immersion_page"){
                js_selector("#immersionc").classList ="active";   
            }
            if($currentpage == "superadmin/immersion_list"){
                js_selector("#immersionc").classList ="active";   
            }
            if($currentpage == "superadmin/immersion_members"){
                js_selector("#immersionc").classList ="active";   
            }
            if($currentpage == "superadmin/addcoordinator"){
                js_selector("#list_coordinator").classList ="active";   
            }

        </script>