 <?php $headings= $this->db->query('select *from dashboard')->result_array();
            $logo= $this->db->query('select *from about_us')->result_array();?>
<!doctype html>
<html lang="en">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <head>
    <base href="<?php echo base_url(); ?>">
    <!--<link href="assets/css/bootstrap.min.css" rel="stylesheet">-->
    <link href="<?=base_url()?><?=$logo[0]['logo'];?>" rel="icon">
    <link href="assets/css/plugin.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">
    <script src="assets/js/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

  
    <!-- ckeditors -->
        
        
        
    <link rel="stylesheet" href="<?php echo base_url()?>assets/css/dropzone.css">
    <script type="text/javascript" src="<?php echo base_url();?>assets/js/dropzone.js"></script>   
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
    <!-- <link rel="stylesheet" href="<?php echo base_url()?>assets/ckeditor/content.css"/> -->


        
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" >
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
        <link href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <title>Admin Panel</title>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        
      
        <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" ></script>
        
          <!--cdn for summer note-->


  <!--      <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">-->
  <!--<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>-->
  <!--<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
  <!--<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">-->
  <!--<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>-->

        <script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
         <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

  <!-- Required for Excel & PDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script>
            $(document).ready( function () {
                //$('#datatable').DataTable();
                $('#datatable').DataTable({
                    dom: 'Blfrtip', // B=buttons, l=length, f=filter, r=processing, t=table, i=info, p=pagination
    buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
    lengthMenu: [ [10, 25, 50, -1], [10, 25, 50, "All"] ] // Customize dropdown options
                  });
                $('.datatable').DataTable();
            } );
        </script>
        <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
        <style>
            @import "https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700";
            button:disabled{
                opacity: 0.65
              }
            
               .disabled-on-loading:disabled:before {
                    opacity: 0.65;
                    content: "\f110";
                    font-weight: 900;
                    display: inline-block;
                    font: normal normal normal 14px/1;
                    font-family: "Font Awesome 5 Free";
                    -webkit-font-smoothing: antialiased;
                    display: inline-block;
                    text-rendering: auto;
                    line-height: 1;
                    animation: fa-spin 1s infinite steps(9);
                }
            body {
                font-family:  sans-serif;
                background: white;
                font-size:14px;
            }
            
            p {
                font-family: 'Poppins', sans-serif;
                font-size: 1.1em;
                font-weight: 300;
                line-height: 1.7em;
                color: #999;
            }
            
            a,
            a:hover,
            a:focus {
                color: inherit;
                text-decoration: none;
                transition: all 0.3s;
            }
            
            .navbar {
                padding: 15px 10px;
                background: #fff;
                border: none;
                border-radius: 0;
                margin-bottom: 40px;
                box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
            }
            
            .navbar-btn {
                box-shadow: none;
                outline: none !important;
                border: none;
            }
            
            .line {
                width: 100%;
                height: 1px;
                border-bottom: 1px dashed #ddd;
                margin: 40px 0;
            }
            
            /* ---------------------------------------------------
                SIDEBAR STYLE
            ----------------------------------------------------- */
            
            .wrapper {
                display: flex;
                width: 100%;
                align-items: stretch;
            }
            
            #sidebar {
                min-width: 220px;
                max-width: 220px;
                background: #504d8f;
                color: #fff;
                transition: all 0.3s;
                
            }
            
            #sidebar.active {
                margin-left: -220px;
            }
            
            #sidebar .sidebar-header {
                padding: 20px;
                background: #504d8f;
            }
            
            #sidebar ul.components {
                padding: 20px 0;
                border-bottom: 1px solid #22aae5;
                
             }
            
            #toast-container > div { opacity:1; }
            
            #sidebar ul p {
                color: #fff;
                padding: 10px;
            }
            
            #sidebar ul li a {
                padding: 10px;
                font-size: 0.9em;
                display: block;
            }
            
            #sidebar ul li a:hover {
                color: #7386D5;
                background: #fff;
            }
            
            #sidebar ul li.active>a,
            a[aria-expanded="true"] {
                color: #fff;
                background: #6d7fcc;
            }
            
            a[data-toggle="collapse"] {
                position: relative;
            }
            
            .dropdown-toggle::after {
                display: block;
                position: absolute;
                top: 50%;
                right: 20px;
                transform: translateY(-50%);
            }
            
            ul ul a {
                font-size: 0.9em !important;
                padding-left: 30px !important;
                background: #6d7fcc;
            }
            
            ul.CTAs {
                padding: 20px;
            }
            
            ul.CTAs a {
                text-align: center;
                font-size: 0.9em !important;
                display: block;
                border-radius: 5px;
                margin-bottom: 5px;
            }
            
            a.download {
                background: #fff;
                color: #7386D5;
            }
            
            a.article,
            a.article:hover {
                background: #6d7fcc !important;
                color: #fff !important;
            }
            
            /* ---------------------------------------------------
                CONTENT STYLE
            ----------------------------------------------------- */
            
            #content {
                width: 100%;
                min-height: 100vh;
                transition: all 0.3s;
            }
            
            /* ---------------------------------------------------
                MEDIAQUERIES
            ----------------------------------------------------- */
            
            @media (max-width: 768px) {
                #sidebar {
                    margin-left: -220px;
                }
                #sidebar.active {
                    margin-left: 0;
                }
                #sidebarCollapse span {
                    display: none;
                }
            }
            .btn-style-four:hover{
                background-color: #2bc437;
                color:white;
                text-decoration:none;
            }
            .btn-style-four{
                position:relative;
                color:#fff;
                font-size:16px;
                line-height:26px;
                font-weight:600;
                padding:12px 18px;
                border-radius:3px;
                background-color:#403ab4;
                box-shadow:0 11px 21.25px 3.75px rgb(194 191 255/65%);
            }
            label{
                font-size:1rem!important;
                font-weight:inherit!important;
            }
            tr{
                font-size:11px!important;
            }
            #sidebar ul li a.active {
                color: #7386D5;
                background: #fff;
            }
            .alert-danger 
            {
                color: #721c24;
                background-color: #fb0017;
                border-color: #cc081d;
            }
            .alert-success 
            {
                color: #155724;
                background-color: #09992b;
                border-color: #09671e;
            }
            .lbl_noti
            {
                position: relative;
                left: -6px;
                top: -7px;
            }
            .modal-backdrop.show {
                opacity: .5 !important;
            }
            .row
            {
                width:100% ;
            }
            .row1
            {
               width: initial;
            }
            .btn_std
            {
                cursor:pointer;
            }
            tbody tr.odd:nth-child(odd) {
    background-color: #f8f9fa;
}
tr {
    font-size: 14px!important;
}
  tbody tr:hover {
    background-color: #e9ecef !important; /* Slightly darker on hover */
    cursor: pointer;
  }
        </style>
        <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <div class="wrapper ">
            <?php
                if($_SESSION['adminname'] != '')
                {
            ?>
            <?php $headings= $this->db->query('select *from dashboard')->result_array();
            $logo= $this->db->query('select *from about_us')->result_array();?>
            <nav id="sidebar">
                <div class="sidebar-header text-center" style="padding:12px;background: #f4f3ff;">
                    <img src="<?=base_url()?><?=$logo[0]['logo']?>" style="height:55px;">
                </div>

    
                <ul class="list-unstyled components">
                    <li class="nn">
                        <a href="<?php echo base_url(); ?>admin">Dashboard</a>
                    </li>
                    <li class="create_class manage_class editclass course_detail">
                        <a href="#classSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                            <!-- for dashboard heaings -->
                            <?php echo $headings[0]['heading1']?>
                        </a>
                        <ul class="collapse list-unstyled" id="classSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_class" class="create_class">
                                    Create <?php echo $headings[0]['heading1']?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_class" class="manage_class editclass">
                                    Manage <?php echo $headings[0]['heading1']?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/course_detail" class="course_detail">Detail Description</a>
                            </li>
                        </ul>
                    </li>
                    <li class="subject_wise_material manage_subject_wise_material create_materials edit_materials banner_slider editBannerSlider d-none">
                        <a href="#contentCourseWise" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Course Informative Details</a>
                        <ul class="collapse list-unstyled" id="contentCourseWise">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/banner_slider" class="banner_slider editBannerSlider">Banner Slider</a>
                            </li>
                           <li>
                                <a href="<?php echo base_url(); ?>admin/subject_wise_material" class="subject_wise_material">
                                    Create  description
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_subject_wise_material" class="manage_subject_wise_material ">
                                    Manage description
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_materials" class="create_materials edit_materials">Create Materials</a>
                            </li>
                        </ul>
                    </li>
                    <li class="create_subject editsubject manage_subject what_we_learn create_coupon">
                        <a href="#subjectSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                            <?php echo $headings[0]['heading2']?>
                        </a>
                        <ul class="collapse list-unstyled" id="subjectSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_subject" class="create_subject">
                                    Create <?php echo $headings[0]['heading2']?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_subject" class="manage_subject editsubject">
                                    Manage <?php echo $headings[0]['heading2']?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_coupon" class="create_coupon">
                                    Create / Manage Coupons
                                </a>
                            </li>
                            
                            
                        </ul>
                    </li>
                     <li class="create_book manage_books">
                        <a href="#bookSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                            <?php echo $headings[0]['heading3']?>
                        </a>
                        <ul class="collapse list-unstyled" id="bookSubmenu">
                            <li> 
                                <a href="<?php echo base_url(); ?>admin/create_book" class="create_book ">
                                    Create <?php echo $headings[0]['heading3']?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_books" class="manage_books">
                                    Manage <?php echo $headings[0]['heading3']?> 
                                </a>
                            </li>
                        </ul>
                    </li> 
                    <li class="create_lesson manage_lessons">
                        <a href="#chapterSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                                <?php echo $headings[0]['heading4']?>
                        </a>
                        <ul class="collapse list-unstyled" id="chapterSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_lesson" class="create_lesson">
                                    Create <?php echo $headings[0]['heading4']?>
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_lessons" class="manage_lessons">
                                    Manage <?php echo $headings[0]['heading4']?>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="create_content manage_contents">
                        <a href="#contentSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Chapter Content</a>
                        <ul class="collapse list-unstyled" id="contentSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_content" class="create_content">Create Content</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_contents" class="manage_contents">Manage Content</a>
                            </li>
                        </ul>
                    </li>
                    <!-- for add exams and manage exams column -->
                    <li class="d-none">
                        <a href="#examSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Exams</a>
                        <ul class="collapse list-unstyled" id="examSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/addExams">Create Exams</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_exam">Add Section or Sets</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_exam">Manage Exams</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_candedate">
                                    Candidate Table
                                </a>
                            </li>


                            <!-- <li>
                                <a href="<?php echo base_url(); ?>admin/setexam">
                                    <i class="fa fa-cog" aria-hidden="true"></i>
                                    Exams Options Setting
                                </a>
                            </li> -->
                            
                        </ul>
                    </li>

                    <!-- end of add exams and manage exams -->
                    <!-- question col -->
                    <li class="d-none">
                        <a href="#questionSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Questions
                        </a>
                        <ul class="collapse list-unstyled" id="questionSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/addQuestions">Create Questions</a>
                            </li>
                           <!--  <li>
                                <a href="<?php echo base_url(); ?>admin/qiuzquestion">Create quiz question</a>
                            </li> -->
                            <li>
                                <a href="<?php echo base_url(); ?>admin/addImageQuestions">Create Image Questions</a>
                            </li>
                            
                              <li>
                                <a href="<?php echo base_url(); ?>admin/class_exam_question">Manage Images Questions</a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/questions">Manage Questions</a>
                            </li>
                        </ul>
                    </li>
                    
                    <li class="Candedate_details manage_candedate d-none">
                        <a href="<?php echo base_url(); ?>admin/manage_candedate">
                            Candidate Table
                        </a>
                    </li>
                    <li class="blog manage_blog editblog view_details">
                        <a href="#blogSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Blogs
                        </a>
                        <ul class="collapse list-unstyled" id="blogSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/blog" class="blog">
                                   Create Blog
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_blog" class="manage_blog editblog view_details">
                                    Manage Blogs
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    <li class="batches_create batch_student_list assign_student_in_batch">
                        <a href="#batchSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Create Batch
                        </a>
                        <ul class="collapse list-unstyled" id="batchSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/batches_create" class="batches_create">
                                   Create Batch & Assign Students
                                </a>
                            </li>
                            
                            <li>
                                <a href="<?php echo base_url(); ?>admin/assign_student_in_batch" class="assign_student_in_batch">
                                    Assign Students In Batch
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/batch_student_list" class="batch_student_list">
                                    Batch Assign Students List
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    
                    <li class="create_batch_assignment assignment_submit_student_list assignment_submit_student_list_complete">
                        <a href="#batchAssignmentSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Create Assignment
                        </a>
                        <ul class="collapse list-unstyled" id="batchAssignmentSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/create_batch_assignment" class="create_batch_assignment">
                                   Create Assignment
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/assignment_submit_student_list" class="assignment_submit_student_list">
                                   Submit Assignment  Students List
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    <li class="offline_exam_create upload_mark_student result_student_list">
                        <a href="#offline_examSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Manage Offline Exam
                        </a>
                        <ul class="collapse list-unstyled" id="offline_examSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/offline_exam_create" class="offline_exam_create">
                                   Create Offine Exam
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/upload_mark_student" class="upload_mark_student">
                                   Upload Mark in Offine Exam
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    <li class="upload_student_attendance upload_student_attendance_history upload_student_attendance_date">
                        <a href="#stdAttSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Student Attendance
                        </a>
                        <ul class="collapse list-unstyled" id="stdAttSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/upload_student_attendance" class="upload_student_attendance">
                                  Today Batch Attendance
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/upload_student_attendance_date" class="upload_student_attendance_date">
                                   Batch Wise Attendance
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/upload_student_attendance_history" class="upload_student_attendance_history">
                                   Student Attendance History
                                </a>
                            </li>
                            
                        </ul>
                    </li>
                    <li class="manage_join_shammtech_page student_enqury_list today_student_enqury_list">
                        <a href="#joinHenrySubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Join Shammtech
                        </a>
                        <ul class="collapse list-unstyled" id="joinHenrySubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_join_shammtech_page" class="manage_join_shammtech_page">
                                   Manage Join Shammtech Page
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/today_student_enqury_list" class="today_student_enqury_list">
                                    Student Today Admission Enquiry List
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/student_enqury_list" class="student_enqury_list">
                                    Student Admission Enquiry List
                                </a>
                            </li>
                            
                        </ul> 
                    </li>
                    <li class="create-meeting">
                        <a href="#createmeetingSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Online Class
                        </a>
                        <ul class="collapse list-unstyled" id="createmeetingSubmenu">
                            <li>
                                <a href="<?=$logo[0]['meetdomain'];?>/meeting-list" class="create-meeting">
                                  Create Meeting 
                                </a>
                            </li>
                            
                            
                        </ul> 
                    </li>
                    <li class="dtp dtp_varient_type dtp_create_exam manage_dpp_list student_all_dpp_list edit-dpp-exam">
                        <a href="#dtpSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Manage DPP
                        </a>
                        <ul class="collapse list-unstyled" id="dtpSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/dtp_varient_type" class="dtp_varient_type">
                                   Create Varient Type
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/dtp" class="dtp">
                                   Create DPP Question & Answer
                                </a>
                            </li>
                             <li>
                                <a href="<?=base_url()?>henri_exam/dpt-upload-question-list" class="hexam">
                                   Question List
                                </a>
                            </li>
                            
                            <li>
                                <a href="<?php echo base_url(); ?>admin/dtp_create_exam" class="dtp_create_exam ">
                                   Create DPP Exam
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_dpp_list" class="manage_dpp_list edit-dpp-exam">
                                   DPP Exam List
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/student_all_dpp_list" class="student_all_dpp_list">
                                   Student DPP List
                                </a>
                            </li>
                            
                            
                            
                        </ul>
                    </li>
                    
                    <li class="scholarship scholarship_subject_chapter scholarship-question
                         manage_scholarship manage_questions edit-question edit-scholarship add_instruction_exam">
                        <a href="#scholarshipSubmenu" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Scholarship Tests
                        </a>
                        <ul class="collapse list-unstyled" id="scholarshipSubmenu">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/scholarship_subject_chapter" class="scholarship_subject_chapter">
                                   Create Subject & Chapter
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/scholarship-question" class="scholarship-question">
                                   Create Questions
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/scholarship" class="scholarship">
                                   Create scholarship
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/add_instruction_exam" class="add_instruction_exam">
                                   Add Instruction
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/manage_scholarship" class="manage_scholarship edit-scholarship">
                                    Manage scholarships
                                </a>
                            </li>
                            <!--<li>-->
                            <!--    <a href="<?php echo base_url(); ?>admin/manage_questions" class="manage_questions edit-question">-->
                            <!--        Manage Questions-->
                            <!--    </a>-->
                            <!--</li>-->
                            <li>
                                <a href="<?=base_url()?>henri_exam/upload-question-list" class="hexam">
                                    Manage Questions
                                </a>
                            </li>
                            
                            
                        </ul>
                    </li>
                    <li class="about advertisement password createfrenchise filter approve syllabus 
                        payment_gateways logo_change refferal manage_front home_page_slider admin_edit testimonial copyWrite seo coureSeo faqs_manage teachers_manage new_enquiries">

                        <a href="#setting" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle">Settings</a>
                        <ul class="collapse list-unstyled" id="setting">
                            <li>
                                <a href="<?php echo base_url(); ?>admin/about" class="about">
                                    <i class="fa fa-cog" aria-hidden="true"></i>
                                    General Setting
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/advertisement" class="advertisement">
                                    <i class="fas fa-ad" aria-hidden="true"></i>
                                    Advertisement
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/password" class="password">
                                    <i class="fa fa-user-plus" aria-hidden="true"></i>
                                    Change Password
                                </a>
                            </li>
                            
                            <li>
                                <a href="<?php echo base_url(); ?>admin/createfrenchise" class="createfrenchise">
                                    <i class="fa fa-briefcase"aria-hidden="true"></i>
                                    <!-- <i class="fa fa-credit-card" aria-hidden="true"></i> -->
                                    Offline Courses Settings
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/filter" class="filter">
                                   <i class="fa fa-filter" aria-hidden="true"></i>
                                   Create Filters
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/approve" class="approve">
                                    <i class="fa fa-comments"></i>
                                    <i class="fa-regular fa-book-open-cover"></i>
                                    review Section
                                </a>
                            </li>

                            <li>
                                <a href="<?php echo base_url(); ?>admin/syllabus" class="syllabus">
                                    <i class="fa fa-book"></i>
                                Syllabus, instruction
                            </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/payment_gateways" class="payment_gateways">
                                    <i class="fa fa-credit-card" aria-hidden="true"></i>
                                    payment Settings
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/logo_change" class="logo_change">
                                    <i class="fa fa-cog" aria-hidden="true"></i>
                                    logo Settings
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/refferal" class="refferal">
                                    <i class="fa fa-user-plus" aria-hidden="true"></i>
                                    Refferal  Settings
                                </a>
                            </li>
                            
                            <!--<li>-->
                            <!--    <a href="<?php echo base_url(); ?>admin/manage_front" class="manage_front">-->
                            <!--        <i class="fa fa-tasks" aria-hidden="true"></i>-->
                            <!--        Home Page Settings-->
                            <!--    </a>-->
                            <!--</li>-->
                             
                            <li>
                                <a href="<?php echo base_url(); ?>admin/home_page_slider" class="home_page_slider">
                                    <i class="fa fa-tasks" aria-hidden="true"></i>
                                    Home Page Slider Settings
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/faqs_manage" class="faqs_manage">
                                    <i class="fa fa-question-circle " aria-hidden="true"></i>
                                   Faqs Management
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/teachers_manage" class="teachers_manage">
                                    <i class="fa fa-user-plus " aria-hidden="true"></i>
                                   Teachers Management
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/admin_edit" class="admin_edit">
                                    <i class="fas fa-edit"></i>
                                    Admin  Settings
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/testimonial" class="testimonial">
                                    <i class="fa fa-tasks" aria-hidden="true"></i>
                                    testimonial management
                                </a>
                            </li>
                            <!-- 
                            <li>
                                <a href="<?php echo base_url(); ?>admin/syllabus">
                                    <i class="fa fa-book" aria-hidden="true"></i>
                                    Syllabus & Instruction
                                </a>
                            </li> -->
                            <li>
                                <a href="<?php echo base_url(); ?>admin/copyWrite" class="copyWrite">
                                    <i class="fa fa-book" aria-hidden="true"></i>
                                    Terms & Conditons Or CopyRights
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/seo" class="seo">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                    Home SEO
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>admin/coureSeo" class="coureSeo">
                                    <i class="fa fa-user" aria-hidden="true"></i>
                                    Course SEO
                                </a>
                            </li>
                            <li>
                                <a class="new_enquiries" href="<?php echo base_url(); ?>admin/new_enquiries"><i class="fa fa-user" aria-hidden="true"></i> New Enquiries</a>
                            </li>
                        </ul>
                    </li>
                    <!-- question end -->
                </ul>
            </nav>
            <?php } ?>
            <div id="content">
                <nav class="navbar navbar-expand-lg mb-0 navbar-dark bg-dark">
                    <div class="container-fluid">
                        <?php
                            if($_SESSION['adminname'] != '')
                            {
                        ?>
                        <button type="button" id="sidebarCollapse" class="btn btn-info">
                            <i class="fas fa-align-left"></i>
                        </button>
                        <?php 
                            } 
                        ?>
                        <button class="btn btn-dark d-inline-block d-lg-none ml-auto" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fas fa-align-justify"></i>
                        </button>
                
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ml-auto">
                                <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin">Home <span class="sr-only">(current)</span></a>
                                </li>

                                <?php
                                if($_SESSION['adminname'] != '')
                                    {
                                ?>
                                <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/contact_us">
                                        <!-- <i class="fa fa-question-circle" aria-hidden="true"></i><br> -->
                                        <!-- <i class="far fa-comment-alt"style="sfont-size:29px"aria-hidden="true"></i> -->
                                         Stundent Queries
                                        <span class="sr-only">(current)</span></a>
                                </li>
                                
                                <li class="nav-item active d-none">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/enquiry">
                                        <!-- <i class="fa fa-question-circle" aria-hidden="true"></i><br> -->
                                        Offline Course Enquiry
                                        <span class="sr-only">(current)</span></a>
                                </li>
                                
                                <li class="nav-item active d-none">
                                    <a class="nav-link text-danger"style="font-size:15px;" href="<?php echo base_url(); ?>admin/liveClasses"><b>Live Classes</b></a>
                                </li>
                                <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/courseOrder">Course Transactions</a>
                                </li>
                                

                                <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/transactions">Transactions</a>
                                </li>
                                <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/students">Students</a>
                                </li>
                                <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/new_enquiries">New Enquiries</a>
                                </li>
                                 <li class="nav-item active">
                                    <a class="nav-link" href="<?php echo base_url(); ?>admin/student_enqury_list">
                                        <i class="fa fa-bell" aria-hidden="true"></i> 
                                        <span class="lbl_noti live_noti_span">0</span>
                                    </a>
                                </li>
<!--                                  <li class="nav-item active dropdown">
                                    <a class="nav-link bg-dark" href="javascript:void(0)" id="navbarDropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Sections</a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink1" style="right:0;left:unset;">
                                      <a class="dropdown-item" href="<?php echo base_url(); ?>admin/category">Add Category</a>
                                      <a class="dropdown-item" href="<?php echo base_url(); ?>admin/subcategory">Add Sub Category</a>
                                      <a class="dropdown-item" href="<?php echo base_url(); ?>admin/testseries">Add Test Series</a>
                                    </div>
                                </li> -->
                                <?php } ?>
                            </ul>
                            <?php
                                if($_SESSION['adminname'] != '')
                                {
                            ?>
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown">
                                    <a class="nav-link" href="javascript:void(0)" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img src="<?php echo base_url(); ?><?php echo $_SESSION['image']; ?>" style="border-radius:50%;border:1px solid black;width:50px;height:50px;">
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink" style="right:0;left:unset;">
                                      <!-- <a class="dropdown-item" href="#">Profile</a> -->
                                      <a class="dropdown-item" href="<?php echo base_url(); ?>admin/logout">Logout</a>
                                    </div>
                                </li>
                            </ul>
                            <?php } ?>
                        </div>
                    </div>
                </nav>