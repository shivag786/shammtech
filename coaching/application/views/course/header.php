<?php $logo= $this->db->query('select * from about_us')->result_array();  ?>
<header class="header clearfix">
    <button type="button" id="toggleMenu" class="toggle_menu">
    <i class='uil uil-bars'></i>
    </button>
    <button id="collapse_menu" class="collapse_menu">
    <i class="uil uil-bars collapse_menu--icon "></i>
    <span class="collapse_menu--label"></span>
    </button>
    <div class="main_logo" id="logo">
        <a href="<?php echo base_url(); ?>course"><img src="<?php echo base_url(); ?><?php echo $logo[0]['logo']?>" alt="" style="height:auto;width:100%;"></a>
        <a href="<?php echo base_url(); ?>course"><img class="logo-inverse" src="<?php echo base_url(); ?><?php echo $logo[0]['logo']?>" alt="" style="height:auto;width:100%;"></a>
    </div>
    <!-- <div class="top-category">
        <div class="ui compact menu cate-dpdwn">

            <div class="ui simple dropdown item">
                <a href="#" class="option_links p-0" title="categories">EXAMS ></a>
                <div class="menu dropdown_category5">
                     <?php 
                        $getsub= $this->db->query('select * from subject where class='.$_SESSION['class'])->result_array();
                        if(count($getsub) >0)
                        {
                            foreach($getsub as $k=>$v)
                                {
                    ?>  
                    <a href="#" class="item channel_item option_links" id=""><?php echo $v['subjectName'];?>
                      <div class="menu dropdown_category5">
                            <li class=" item channel_item">
                                do
                            </li>
                       </div>
                    </a>
                    <?php
                        }
                    ?>
                     <?php
                        }
                    ?>
                    
                </div>
            </div>
        </div> -->
    </div>
    <div class="header_right">
        <ul>
            <li>
                <a href="<?php echo base_url(); ?>home/student_notification" class="llss" title="Notifications" style="color: blue !important;">
                    <i class="fa fa-bell"></i><span class="live_noti_span">0</span>
                </a>
            </li>
            <li class="ui dropdown">
                <a href="#" class="opts_account" title="Account">
                    <?php  if ($_SESSION['image'] == null) {  ?>
                    <img src="<?php echo base_url(); ?>assets/course/images/hd_dp.jpg" alt="">
                     <?php }else{ ?>
                    <img src="<?php echo base_url(); ?><?php echo $_SESSION['image'] ;?>" alt="">
                    <?php }?>        
                </a>
                <div class="menu dropdown_account">
                    <div class="channel_my">
                        <div class="profile_link">
                            <?php

                                    if ($_SESSION['image'] == null) {
                                
                                ?>
                                <img src="<?php echo base_url(); ?>assets/course/images/hd_dp.jpg" alt="">
                            
                                <?php }else{ ?>
                                <a href="javascript:void(0)">
                                    <img src="<?php echo base_url(); ?><?php echo $_SESSION['image'] ;?>" alt="">
                                </a>
                                <?php }?>
                            <div class="pd_content">
                                <div class="rhte85">
                                    <h6><?php echo $_SESSION['name']; ?></h6>
                                    <div class="mef78" title="Verify">
                                        <i class='uil uil-check-circle'></i>
                                    </div>
                                </div>
                                <span><a href="javascript:void(0)"><?php echo $_SESSION['email']; ?></a></span>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="night_mode_switch__btn">
                        <a href="#" id="night-mode" class="btn-night-mode">
                        <i class="uil uil-moon"></i> Night mode
                        <span class="btn-night-mode-switch">
                        <span class="uk-switch-button"></span>
                        </span>
                        </a>
                    </div> -->
                    <a href="<?php echo base_url(); ?>course/logout" class="item channel_item">logout</a>
                </div>
            </li>
        </ul>
    </div>
</header>
<nav class="vertical_nav">
    <div class="left_section menu_left" id="js-menu">
        <div class="left_section  compact menu cate-dpdwn">
            <ul>
                <li class="menu--item">
                    <a href="<?php echo base_url()?>" class="menu--link" title="go to exams">
                    <i class='uil uil-filter menu--icon'></i>
                    <span class="menu--label">Go To Website</span>
                    </a>
                </li>
                <li class="menu--item">
                    <a href="<?php echo base_url(); ?>course" class="menu--link nn book viewBooks" title="Home">
                    <i class='uil uil-home-alt menu--icon'></i>
                    <span class="menu--label">Course</span>
                    </a>
                </li>
                
                <li class="menu--item">
                    <a href="<?php echo base_url()?>course/refferal" class="menu--link refferal" title="exams">
                    <i class="uil uil-user menu--icon" aria-hidden="true"></i>
                    
                    <span class="menu--label"> My Profile</span>
                    </a>
                </li>
                
                  <li class="menu--item">
                    <a href="<?php echo base_url()?>home/my_activity" class="menu--link my_activity student_assignments student_notification
                    student_assignments_view student_offline_exam_result student_attendance  student_dpp student_dpp_list student_dpp_exam_list student_live_class_list" title="My Activity">
                    <i class="uil uil-user menu--icon" aria-hidden="true"></i>
                    
                    <span class="menu--label"> My Activity</span>
                    </a>
                </li>
                
                  <li class="menu--item">
                    <a href="javascript:void(0)" class="menu--link " title="Fees/Payment">
                    <i class="uil uil-bolt menu--icon" aria-hidden="true"></i>
                    
                    <span class="menu--label"> Fee/Payment</span>
                    </a>
                </li>
                <li class="menu--item">
                    <a href="<?php echo base_url()?>home/student_documents" 
                    class="menu--link student_documents my_photos_sign high_school inter  " title="My Documents Management">
                    <i class="uil uil-book menu--icon" aria-hidden="true"></i>
                    
                    <span class="menu--label"> My Documents</span>
                    </a>
                </li>
                
                <li class="menu--item">
                    <a href="<?php echo base_url()?>course/purchases" class="menu--link purchases userCourses" title="exams">
                    <i class="uil uil-bolt menu--icon" aria-hidden="true"></i>
                    
                    <span class="menu--label"> Purchased Course</span>
                    </a>
                </li>
                <li class="menu--item">
                    <a href="<?php echo base_url()?>apply/scholarship-test-apply-list" class="menu--link scholarship-test-apply-list" title="exams">
                    <i class="uil uil-table menu--icon" aria-hidden="true"></i>
                    
                    <span class="menu--label"> Scholarship</span>
                    </a>
                </li>
                
                <li class="menu--item">
                    <a href="<?php echo base_url()?>course/logout" class="menu--link" title="exams">
                    <i class=" menu--icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M15.325 16.275q-.275-.325-.275-.738q0-.412.275-.687l1.85-1.85H10q-.425 0-.712-.288Q9 12.425 9 12t.288-.713Q9.575 11 10 11h7.175l-1.85-1.85q-.3-.3-.3-.712q0-.413.3-.713q.275-.3.688-.3q.412 0 .687.275l3.6 3.6q.15.15.213.325q.062.175.062.375t-.062.375q-.063.175-.213.325l-3.6 3.6q-.325.325-.712.287q-.388-.037-.663-.312ZM5 21q-.825 0-1.413-.587Q3 19.825 3 19V5q0-.825.587-1.413Q4.175 3 5 3h6q.425 0 .713.287Q12 3.575 12 4t-.287.712Q11.425 5 11 5H5v14h6q.425 0 .713.288q.287.287.287.712t-.287.712Q11.425 21 11 21Z"/></svg></i>
                    
                    <span class="menu--label">logout</span>
                    </a>
                </li>
                <div class="ui compact menu cate-dpdwn">

            <!-- <div class="ui simple dropdown item">
                <a href="#" class="option_links p-0" title="categories">EXAMS ></a>
                <div class="menu dropdown_category5">
                     <?php 
                        $getsub= $this->db->query('select * from subject where class='.$_SESSION['class'])->result_array();
                        if(count($getsub) >0)
                        {
                            foreach($getsub as $k=>$v)
                                {
                    ?>  
                    <a href="#" class="item channel_item option_links" id=""><?php echo $v['subjectName'];?>
                        
                    </a>
                    <?php
                        }
                    ?>
                     <?php
                        }
                    ?>
                    
                </div>
            </div> -->
        </div>
            </ul>
        </div>
        <div class="left_footer">
            <div class="left_footer_content">
                <p>© <?=date("Y")?> <strong> <?php echo $logo[0]['value']?></strong>. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</nav>