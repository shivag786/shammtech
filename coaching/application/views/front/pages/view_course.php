<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/theme.min.css">
<!-- start hero -->
<style>
.color2 {
    color: white !important;
}
    .list-style-v1 li,.list-style-v2 li{margin-bottom:20px;display:-webkit-box;display:flex;position:relative}.list-style-v1 li{-webkit-box-align:center;align-items:center}.list-style-v1 li::after{content:" ";border-radius:50%;background-color:#4a8f9f;height:18px;width:18px;-webkit-box-ordinal-group:0;order:-1;margin-right:-12px}.list-style-v1 li::before{content:"\f00c";font-weight:900;font-size:8px;font-family:'Font Awesome 5 Free';color:#fff;margin-right:16px}.list-style-v2 li::before{content:" ";border-radius:50%;background-color:#4a8f9f;height:6px;width:6px;margin-right:12px;flex-shrink:0;margin-top:8px}
    .f-s-12
    {
        font-size: 12px !important;
        
        line-height: 18px;

    }
    .n_btn
    {
        padding: 3px 11px;
        line-height: 30px;
        border-radius: 6px;
        margin-top: 3px;
        background: #1c0aa8;
    }
    .n_btn2{
        
        background: #2196F3 !important;
    }
    .n_btn1{
        
        background: #FF5722 !important;
    }
    .cppp
        {
            cursor: pointer;
    color: cyan;
    font-weight: 700;
        }
    .ms-3{
        margin-left:0.75rem!important;
    }
    .me-auto{
            margin-right: auto!important;
    }
    .btn-shape{
        width: 9rem;
        height:2.5rem;
    }
    .font2{
        font-weight:;
        font-size: 19px;
    }
    .rupee-size{

        font-size: 2rem;
    }
    .line-height-one{line-height:1}
    s.cut,i.cut
    {
        color: #ffffff8a;
    font-size: 1.5rem;
    }
    .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(1px);z-index: 8888; }
     .popup_co { display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);
 width: 22rem; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.3);z-index:9999}
        .popup_co h2 { margin-top: 0; }
        .coupon-list { list-style: none; padding: 0; }
        .coupon-item { display: flex; justify-content: space-between; margin: 5px 0; padding: 8px; background: #f1f1f1; border-radius: 4px;border: 2px dashed; }
        .close-btn_co, .apply-btn_co { background: red; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .apply-btn_co { background: green; }
        .cppp
        {
            cursor: pointer;
    color: cyan;
    font-weight: 700;
        }
        .v-none {
    visibility: hidden !important;
}
</style>
<?php 
    $course_price=$this->db->query('select * from subject where slug="'.$course[0]['slug'].'"')->result_array();
    $cop_del=$cop_del1=$this->db->query('select * from coupons where   course_id='.$course_price[0]['Id'].' and course_cat_id='.$course_price[0]['class'])->result_array();
?>
<section class=" bg-white">
    <div class="row p-5 bg-white"></div>
    <div class="container-fluid primary1 pb-4">
        <div class="container  text-white" >
            <!-- <div class="row pt-5"> -->
            <!-- </div> -->
            <div class="row pt-4 ">
                <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
                    <h1 class="me-8 text-white color2">
                        <?php $course=$this->db->query('select * from class where Id="'.$course_price[0]['class'].'"')->result_array();?>
                        <?php echo $course[0]['className']?> | <?php echo $course_price[0]['subjectName']?> 
                        
                    </h1>
                    <p class="me-xl-8 mb-5  line-height-md mt-3 d-none"><?php echo substr(strip_tags($course_price[0]['description']),0,300).'...' ?> </p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex align-items-center py-3  bg-transparent border-white-10">
                            <div class=" d-flex icon-uxs color2">
                                <!-- Icon -->
                                <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.3164 4.20996C13.985 4.37028 13.8464 4.76904 14.0067 5.10026C14.4447 6.00505 14.6667 6.98031 14.6667 8C14.6667 11.6759 11.6759 14.6667 8 14.6667C4.32406 14.6667 1.33333 11.6759 1.33333 8C1.33333 4.32406 4.32406 1.33333 8 1.33333C9.52328 1.33333 10.9543 1.83073 12.1387 2.77165C12.4259 3.00098 12.846 2.95296 13.0754 2.66471C13.3047 2.37663 13.2567 1.95703 12.9683 1.72803C11.5661 0.613607 9.8016 0 8 0C3.58903 0 0 3.58903 0 8C0 12.411 3.58903 16 8 16C12.411 16 16 12.411 16 8C16 6.77767 15.7331 5.60628 15.2067 4.51969C15.0467 4.18766 14.6466 4.04932 14.3164 4.20996Z" fill="currentColor"/>
                                    <path d="M7.99967 2.66663C7.63167 2.66663 7.33301 2.96529 7.33301 3.33329V7.99996C7.33301 8.36796 7.63167 8.66663 7.99967 8.66663H11.333C11.701 8.66663 11.9997 8.36796 11.9997 7.99996C11.9997 7.63196 11.701 7.33329 11.333 7.33329H8.66634V3.33329C8.66634 2.96529 8.36768 2.66663 7.99967 2.66663Z" fill="currentColor"/>
                                </svg>

                            </div>
                            <h6 class="mb-0 ms-3 me-auto color2">Duration</h6>
                            <span class="color2">
                                <?php if ($course_price[0]['couseDuration']!="") {
                                    echo $course_price[0]['couseDuration'];
                                    echo ' ';
                                    echo $course_price[0]['durationOptions'];
                                }else{
                                 ?>
                                 0 Weeks
                                <?php }?>

                                    
                            </span>
                        </li>
                        <li class="list-group-item d-flex align-items-center py-3   bg-transparent border-white-10">
                            <div class="  d-flex icon-uxs color2">
                                <!-- Icon -->
                                <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M15.7262 1.94825C13.4059 0.396725 10.401 0.315126 8.00002 1.73839C5.59897 0.315126 2.59406 0.396725 0.273859 1.94825C0.102729 2.06241 -3.54271e-05 2.25456 6.30651e-07 2.46027V14.6553C-0.000323889 14.8826 0.124616 15.0914 0.324917 15.1987C0.525109 15.3058 0.768066 15.294 0.9569 15.168C2.98471 13.8111 5.63063 13.8111 7.65844 15.168C7.66645 15.1735 7.67568 15.1747 7.68368 15.1796C7.69169 15.1846 7.7003 15.1932 7.70953 15.1987C7.73102 15.2079 7.75302 15.2159 7.77538 15.2227C7.79773 15.2329 7.82077 15.2415 7.84428 15.2486C7.87828 15.2564 7.91286 15.2616 7.94766 15.264C7.96551 15.264 7.98213 15.2714 7.99998 15.2714C8.00492 15.2714 8.00982 15.2714 8.01538 15.2714C8.03604 15.2699 8.05655 15.2672 8.07693 15.2634C8.10808 15.2602 8.13895 15.2547 8.16923 15.2467C8.19018 15.2399 8.21074 15.2319 8.23078 15.2227C8.24986 15.2147 8.27016 15.2104 8.28862 15.2006C8.29724 15.1956 8.30402 15.1883 8.31264 15.1827C8.32125 15.1772 8.3311 15.1753 8.33971 15.1698C10.3675 13.8129 13.0134 13.8129 15.0413 15.1698C15.3233 15.3595 15.7057 15.2846 15.8953 15.0026C15.9643 14.9 16.0008 14.779 16 14.6554V2.46027C16 2.25456 15.8973 2.06241 15.7262 1.94825ZM7.38462 13.6036C5.43516 12.6896 3.18022 12.6896 1.23076 13.6036V2.79993C3.12732 1.67313 5.48806 1.67313 7.38462 2.79993V13.6036ZM14.7692 13.6036C12.8198 12.6896 10.5648 12.6896 8.61538 13.6036V2.79993C10.5119 1.67313 12.8727 1.67313 14.7692 2.79993V13.6036Z" fill="currentColor"/>
                                </svg>

                            </div>
                            <h6 class="mb-0 ms-3 me-auto color2">Lectures</h6>
                            <span class="color2">
                                <?php if ($course_price[0]['lectures']=='') {
                                    echo "0 lectures";
                                } else {
                                    echo $course_price[0]['lectures'];
                                     echo " lectures";
                                }
                                 ?>
                                
                            </span>
                        </li>
                        <li class="list-group-item d-flex align-items-center py-3  color2  bg-transparent border-white-10">
                            <div class="  d-flex icon-uxs color2">
                                <!-- Icon -->
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.1947 7.06802L14.6315 7.9985C14.2476 7.31186 13.712 6.71921 13.0544 6.25992C12.8525 6.11877 12.6421 5.99365 12.4252 5.88303C13.0586 5.25955 13.452 4.39255 13.452 3.43521C13.452 1.54098 11.9124 -1.90735e-06 10.0197 -1.90735e-06C8.12714 -1.90735e-06 6.58738 1.54098 6.58738 3.43521C6.58738 4.39255 6.98075 5.25955 7.61414 5.88303C7.39731 5.99365 7.1869 6.11877 6.98502 6.25992C6.32752 6.71921 5.79178 7.31186 5.40787 7.9985L2.8447 7.06802C2.33612 6.88339 1.79688 7.26044 1.79688 7.80243V16.5178C1.79688 16.8465 2.00256 17.14 2.31155 17.2522L9.75312 19.9536C9.93073 20.018 10.1227 20.0128 10.2863 19.9536L17.7278 17.2522C18.0368 17.14 18.2425 16.8465 18.2425 16.5178V7.80243C18.2425 7.26135 17.704 6.88309 17.1947 7.06802ZM10.0197 1.5625C11.0507 1.5625 11.8895 2.40265 11.8895 3.43521C11.8895 4.46777 11.0507 5.30792 10.0197 5.30792C8.98866 5.30792 8.14988 4.46777 8.14988 3.43521C8.14988 2.40265 8.98866 1.5625 10.0197 1.5625ZM9.23844 18.1044L3.35938 15.9703V8.91724L9.23844 11.0513V18.1044ZM10.0197 9.67255L6.90644 8.54248C7.58164 7.51892 8.75184 6.87042 10.0197 6.87042C11.2875 6.87042 12.4577 7.51892 13.1329 8.54248L10.0197 9.67255ZM16.68 15.9703L10.8009 18.1044V11.0513L16.68 8.91724V15.9703Z" fill="currentColor"/>
                                </svg>

                            </div>
                            <h6 class="mb-0 ms-3 me-auto color2">Enrolled</h6>
                            <span>
                                <?php 
                                    if($course_price[0]['enrollStundent']=='') {
                                       echo " 1982 students";
                                    }else{
                                        echo $course_price[0]['enrollStundent'];
                                         echo "  students";
                                        }
                                 ?>
                            </span>
                        </li>
                        <li class="list-group-item d-flex align-items-center py-3 color2  bg-transparent border-white-10">
                            <div class="  d-flex icon-uxs">
                                <!-- Icon -->
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.5936 3.78122H7.72003L6.56976 0.320872C6.50607 0.12928 6.32686 0 6.12495 0H1.40624C0.630839 0 0 0.630839 0 1.40624V10.8124C0 11.5878 0.630839 12.2187 1.40624 12.2187H6.57173L7.71263 15.6698C7.77566 15.8719 7.96259 16 8.1604 16C8.1615 16 8.16259 15.9999 8.16369 15.9999H14.5937C15.3691 15.9999 15.9999 15.369 15.9999 14.5936V5.18746C15.9999 4.41206 15.369 3.78122 14.5936 3.78122ZM1.40624 11.2812C1.14777 11.2812 0.937493 11.0709 0.937493 10.8124V1.40624C0.937493 1.14777 1.14777 0.937493 1.40624 0.937493H5.7868L9.22511 11.2812C7.46913 11.2812 3.14004 11.2812 1.40624 11.2812ZM9.14771 12.2187L8.22897 14.2449L7.55913 12.2187H9.14771ZM15.0624 14.5936C15.0624 14.8521 14.8521 15.0624 14.5936 15.0624H8.88768L10.3018 11.9435C10.3525 11.8316 10.3549 11.7077 10.3197 11.6018L8.03166 4.71871H14.5936C14.8521 4.71871 15.0624 4.92899 15.0624 5.18746V14.5936Z" fill="currentColor"/>
                                    <path d="M6.12497 5.65623H4.71873C4.45986 5.65623 4.24998 5.8661 4.24998 6.12497C4.24998 6.38385 4.45986 6.59372 4.71873 6.59372H5.5756C5.3821 7.13931 4.86107 7.53121 4.24998 7.53121C3.47458 7.53121 2.84374 6.90037 2.84374 6.12497C2.84374 5.34958 3.47458 4.71874 4.24998 4.71874C4.6256 4.71874 4.97873 4.86502 5.24435 5.13061C5.42738 5.31367 5.72419 5.31367 5.90725 5.13061C6.09028 4.94755 6.09028 4.65077 5.90725 4.46771C5.46457 4.02503 4.87601 3.78125 4.24998 3.78125C2.95765 3.78125 1.90625 4.83264 1.90625 6.12497C1.90625 7.4173 2.95765 8.4687 4.24998 8.4687C5.54232 8.4687 6.59371 7.4173 6.59371 6.12497C6.59371 5.8661 6.38384 5.65623 6.12497 5.65623Z" fill="currentColor"/>
                                    <path d="M13.625 7.53124H12.2187V7.0625C12.2187 6.80362 12.0089 6.59375 11.75 6.59375C11.4911 6.59375 11.2812 6.80362 11.2812 7.0625V7.53124H9.875C9.61612 7.53124 9.40625 7.74112 9.40625 7.99999C9.40625 8.25886 9.61612 8.46874 9.875 8.46874H12.5981C12.449 8.91201 12.1287 9.43735 11.7563 9.94291C11.6761 9.8346 11.5968 9.72376 11.5204 9.61138C11.3748 9.39729 11.0833 9.34176 10.8692 9.48735C10.6551 9.63291 10.5997 9.92447 10.7452 10.1386C10.8767 10.332 11.0146 10.5202 11.152 10.6985C10.9177 10.9702 10.6868 11.2163 10.4842 11.4154C10.2994 11.5967 10.2966 11.8935 10.4779 12.0783C10.6585 12.2623 10.9552 12.2666 11.1408 12.0846C11.157 12.0687 11.4126 11.8169 11.7541 11.4303C12.0873 11.8115 12.3367 12.0621 12.356 12.0814C12.539 12.2644 12.8357 12.2645 13.0188 12.0815C13.2019 11.8985 13.202 11.6017 13.019 11.4186C13.0141 11.4137 12.7271 11.1251 12.3609 10.698C13.0245 9.84029 13.429 9.09314 13.5691 8.46874H13.6249C13.8838 8.46874 14.0937 8.25886 14.0937 7.99999C14.0937 7.74112 13.8839 7.53124 13.625 7.53124Z" fill="currentColor"/>
                                </svg>

                            </div>
                            <h6 class="mb-0 ms-3 me-auto color2">Language</h6>
                            <span>
                                <?php 
                                    if($course_price[0]['language']=='') {
                                       echo "English";
                                    }else{
                                        echo $course_price[0]['language'];
                                        
                                        }
                                 ?>
                            </span>
                        </li>
                       
                    </ul>
                </div>

                <div class="col-lg-6 pt-2 ">
                    <div class="row">
                        <div class="col-md-12 col-sm-12" >
                                <img class="rounded shadow-light-lg" src="<?php echo base_url()?><?php echo $course_price[0]['image']; ?>" alt="..."width="100%" class="img-fluid">
                           </div>
                    </div>
                    <div class="d-flex align-items-center mb-2 mt-2">
                                <!-- paid and free ssection of  price -->
                                    <?php if ($course_price[0]['type']=='Paid')
                                    { ?>
                                        <label class="mb-0 rupee-size color2"><i class="fa fa-rupee cut"></i> 
                                        <s class="cut"> <?php echo  $course_price[0]['price']+2000; ?>  </s>   &nbsp; <i class="fa fa-rupee"></i> 
                                         <span class="c_price"><?php echo  $course_price[0]['price']; ?></span>  
                                         <p class="cppp <?=(count($cop_del)>0) ? 'ppp' : 'd-none'?>" onclick="showPopup()"><?=count($cop_del)?> Coupon Available</p>
                                         <p class="cop_del_p"></p>
                                         </label> 
                                        
                                    <?php } else { ?>
                                    <?php } ?>
                        
                    </div>

                    <div class="d-flex align-items-center mt-4 mb-6">

                        <span class="ms-2"></span>
                    </div>
                        <div class="row">
                            
                                <?php if ($course_price[0]['type']=='Paid'){
                                ?>
                                <div class="col-md-4 col-lg-4">
                                    <?php 
                                        if(isset($_SESSION['userId']))
                                        {
                                            $getIfAlready = $this->db->query('select * from transactions where courseId='.$course_price[0]['Id'].' and categoryId='.$course_price[0]['class'].' and userId='.$_SESSION['userId'].' and paymentStatus="Success"')->result_array();
                                            if(count($getIfAlready) == 0)
                                            {
                                    ?>
                                    <!--<a href="javascript:void(0)" onclick="showPopup()" class="btn btn-primary btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1 btn-shape by1" type="button" name="button">BUY NOW</a>-->
                                    <a href="javascript:void(0)" onclick="buyNow()" class="btn btn-primary btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1 btn-shape by2 d-non1e" type="button" name="button">BUY NOW</a>
                                    <?php }else{ ?>
                                    <a href="javascript:void(0)" class="col-auto btn btn-success btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1" type="button" name="button">Already Purchased</a>
                                    <?php } ?>
                                    <?php }else{ ?>
                                    <a href="<?php echo base_url(); ?>home/login" class="btn btn-primary btn-wide mb-4 mb-md-0 me-md-3  flex-grow-1 btn-shape" type="button" name="button">BUY NOW</a>
                                    <?php } ?>
                                </div>
                                <?php } else { ?>
                                <div class="col-md-4 col-lg-4">
                                    <a href="<?php echo base_url()?>course"  class="btn btn-success color2 btn-wide mb-4 mb-md-0 me-md-3 flex-grow-1 btn-shape" type="button" name="button">ENROLL NOW</a>
                                </div>
                                <?php } ?>
                                <div class="col-md-4 col-lg-4 d-none">
                                    <a href="<?php echo base_url()?>home/CourseExams/<?php echo $course_price[0]['slug'];?>"  class="btn btn-success color2 btn-wide mb-4 mb-md-0 me-md-3 flex-grow-1 btn-shape" type="button" name="button">Course Exams</a>
                                </div>
                                

                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container ">
        <div class="row pt-8">
            <div class="col-lg-8 p-5 v-center">
                <div class="mb-8">
                    <h3 class="">Course Description</h3>
                    <p class="mb-6 line-height-md"><?php echo $course_price[0]['description']??'ll'?></p>
                    <?php $subjectContent=$this->db->query('select * from what_we_learn where subject_id="'.$course_price[0]['Id'].'"')->result_array();
                     if (count($subjectContent)>0) { 
                      ?>
                            
                    <h3 class="mb-5 mt-3">What you'll learn in This Course</h3>
                    <div class="row row-cols-lg-2 mb-8">
                        <div class="col-md">
                            <?php 
                                foreach ($subjectContent as $key => $tilteValue) {
                            ?>
                                <ul class="list-style-v1 list-unstyled">
                                <li><?php echo $tilteValue['text']; ?>.</li>
                            <?php } }else{  ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <!-- <?php echo  $course_price[0]['Id']; ?> -->
                <div class="mb-8">
                     <?php $getcontent= $this->db->query('select *from content  where subject= "'.$course_price[0]['Id']. '"')->result_array();  
                    if (count($getcontent)>0) {
                    ?>
                   
                    <h3 class="mb-4 mt-2">Curriculum</h3>
                    <div id="accordionCurriculum ">
                        <div class="border rounded shadow mb-6 overflow-hidden mb-4">
                            <div class="d-flex align-items-center bg-white" id="curriculumheadingOne">
                                <h5 class="mb-0 w-100">
                                    <button class="d-flex align-items-center p-5 min-height-80 text-dark fw-medium collapse-accordion-toggle line-height-one" type="button" data-bs-toggle="collapse" data-bs-target="#CurriculumcollapseOne" aria-expanded="true" aria-controls="CurriculumcollapseOne">
                                        <span class="me-4 text-dark d-flex">
                                            <!-- Icon -->
                                            <svg width="15" height="2" viewBox="0 0 15 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <rect width="15" height="2" fill="currentColor"/>
                                            </svg>
                                            <svg width="15" class="" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0 7H15V9H0V7Z" fill="currentColor"/>
                                                <path d="M6 16L6 8.74228e-08L8 0L8 16H6Z" fill="currentColor"/>
                                            </svg>

                                        </span>
                                         <?php echo $course_price[0]['subjectName'];?>
                                    </button>
                                </h5>
                            </div>
                             <?php foreach ($getcontent as $key => $topics) { ?>
                            
                            <div id="CurriculumcollapseOne" class="collapse show bg-white" aria-labelledby="curriculumheadingOne" data-parent="#accordionCurriculum">
                                <div class="border-top px-5 py-4 min-height-70 d-md-flex align-items-center">
                                    <div class="d-flex align-items-center me-auto mb-4 mb-md-0">
                                       
                                        <div class="text-secondary d-flex">
                                            <svg width="14" height="18" viewBox="0 0 14 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.5717 0H4.16956C4.05379 0.00594643 3.94322 0.0496071 3.85456 0.124286L0.413131 3.57857C0.328167 3.65957 0.280113 3.77191 0.280274 3.88929V16.8514C0.281452 17.4853 0.794988 17.9988 1.42885 18H12.5717C13.1981 17.9989 13.7086 17.497 13.7203 16.8707V1.14857C13.7191 0.514714 13.2056 0.00117857 12.5717 0ZM8.18099 0.857143H10.6988V4.87714L9.80527 3.45214C9.76906 3.39182 9.71859 3.3413 9.65827 3.30514C9.45529 3.18337 9.19204 3.24916 9.07027 3.45214L8.18099 4.87071V0.857143ZM3.7367 1.46786V2.66143C3.73552 3.10002 3.38029 3.45525 2.9417 3.45643H1.74813L3.7367 1.46786ZM12.8546 16.86C12.8534 17.0157 12.7274 17.1417 12.5717 17.1429H1.42885C1.42665 17.1429 1.42445 17.143 1.42226 17.143C1.26486 17.1441 1.13635 17.0174 1.13527 16.86V4.32214H2.9417C3.85793 4.31979 4.60006 3.57766 4.60242 2.66143V0.857143H7.31527V5.23286C7.31345 5.42593 7.37688 5.61391 7.49527 5.76643C7.67533 5.99539 7.98036 6.08561 8.25599 5.99143L8.28813 5.98071C8.49272 5.89484 8.66356 5.7443 8.77456 5.55214L9.44099 4.48071L10.1074 5.55214C10.2184 5.7443 10.3893 5.89484 10.5938 5.98071C10.8764 6.0922 11.1987 6.00509 11.3867 5.76643C11.5051 5.61391 11.5685 5.42593 11.5667 5.23286V0.857143H12.5717C12.7266 0.858268 12.8523 0.982982 12.8546 1.13786V16.86Z" fill="currentColor"/>
                                                <path d="M10.7761 14.3143H3.22252C2.98584 14.3143 2.79395 14.5062 2.79395 14.7429C2.79395 14.9796 2.98584 15.1715 3.22252 15.1715H10.7761C11.0128 15.1715 11.2047 14.9796 11.2047 14.7429C11.2047 14.5062 11.0128 14.3143 10.7761 14.3143Z" fill="currentColor"/>
                                                <path d="M10.7761 12.2035H3.22252C2.98584 12.2035 2.79395 12.3954 2.79395 12.6321C2.79395 12.8687 2.98584 13.0606 3.22252 13.0606H10.7761C11.0128 13.0606 11.2047 12.8687 11.2047 12.6321C11.2047 12.3954 11.0128 12.2035 10.7761 12.2035Z" fill="currentColor"/>
                                                <path d="M10.7761 10.0928H3.22252C2.98584 10.0928 2.79395 10.2847 2.79395 10.5213C2.79395 10.758 2.98584 10.9499 3.22252 10.9499H10.7761C11.0128 10.9499 11.2047 10.758 11.2047 10.5213C11.2047 10.2847 11.0128 10.0928 10.7761 10.0928Z" fill="currentColor"/>
                                                <path d="M10.7761 7.98218H3.22252C2.98584 7.98218 2.79395 8.17407 2.79395 8.41075C2.79395 8.64743 2.98584 8.83932 3.22252 8.83932H10.7761C11.0128 8.83932 11.2047 8.64743 11.2047 8.41075C11.2047 8.17407 11.0128 7.98218 10.7761 7.98218Z" fill="currentColor"/>
                                            </svg>

                                        </div>

                                        <div class="ms-4 ml-2">
                                            <?php echo $topics['title'];?>
                                        </div>
                                    </div>

                                    <div class="d-flex align-items-center overflow-auto overflow-md-visible flex-shrink-all">
                                        <!-- <div class="badge text-dark-70 bg-orange-40 me-5 font-size-sm fw-normal py-2">3 question</div> -->
                                        <div class="badge btn-blue-soft me-5 font-size-sm fw-normal py-2"></div>
                                            <a href="javascript:void(0);" class="text-secondary d-flex">
                                            <!-- Icon -->
                                            <svg width="14" height="16" viewBox="0 0 14 16" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.8704 6.15374L3.42038 0.328572C2.73669 -0.0923355 1.9101 -0.109836 1.20919 0.281759C0.508282 0.673291 0.0898438 1.38645 0.0898438 2.18929V13.7866C0.0898438 15.0005 1.06797 15.9934 2.27016 16C2.27344 16 2.27672 16 2.27994 16C2.65563 16 3.04713 15.8822 3.41279 15.6591C3.70694 15.4796 3.79991 15.0957 3.62044 14.8016C3.44098 14.5074 3.05697 14.4144 2.76291 14.5939C2.59188 14.6982 2.42485 14.7522 2.27688 14.7522C1.82328 14.7497 1.33763 14.3611 1.33763 13.7866V2.18933C1.33763 1.84492 1.51713 1.53907 1.81775 1.3711C2.11841 1.20314 2.47294 1.21064 2.76585 1.39098L12.2159 7.21615C12.4999 7.39102 12.6625 7.68262 12.6618 8.01618C12.6611 8.34971 12.4974 8.64065 12.2118 8.81493L5.37935 12.9983C5.08548 13.1783 4.9931 13.5623 5.17304 13.8562C5.35295 14.1501 5.73704 14.2424 6.03092 14.0625L12.8625 9.87962C13.5166 9.48059 13.9081 8.78496 13.9096 8.01868C13.9112 7.25249 13.5226 6.55524 12.8704 6.15374Z" fill="currentColor"/>
                                            </svg>

                                        </a>
                                    </div>
                                </div>
                                <?php }  } ?>
                            </div>
                        </div>

                </div>

                
            </div>
    </div>
</ul>
</div>
</div>
</div>
<!-- start hero -->
<section>
        <div class="container pb-5">
            <div class="row d-flex align-items-center justify-content-center mt-3">
                <div class="">
                    <h3>Related Courses</h3>
                    <span></span>
                </div>
            </div>
            <div class="row mt-5 d-flex align-items-center justify-content-center ">
                <div class="owl-carousel  owl-theme ">
                    <?php $course=$this->db->query('select * from subject')->result_array(); ?>
                    <?php if (count($course)>0) 
                    { foreach ($course as $key => $value) {  ?>
                    <div class="item p-4 col-md-12">
                        <div class="card shadow" style=" hei1ghqt:25rem;">
                            <img class="card-img-top p-1 thumbnill-img" src="<?php echo base_url()?><?php echo $value['image']?>" alt="Card image cap" style="width:100%;height:40%;">
                            <div class="card-body">
                                <h6 class="card-title d-flex align-items-left" style="height:20%;">
                                    <?php echo $value['subjectName'] ?>
                                </h6>
                                <p class="card-text d-flex align-items-left v-none" style="heigh`t: 50%;">
                                    <?php //echo substr(strip_tags($value['description']),0,40)  ?>...
                                </p>
                                <p>
                                <?php 
                                    $cop_del=$this->db->query('select * from coupons where   course_id='.$value['Id'].' and course_cat_id='.$value['class'])->result_array();
                                    if ($value['type']=='Paid')
                                    { 
                                ?>
                                    <label class="mb-0 color2"><i class="fa fa-rupee cut1" style=" color: gray;"></i> 
                                    <s class="cut1" style=" color: gray;"> <?php echo  $value['price']+2000; ?>  </s>   &nbsp; <i class="fa fa-rupee" style="color:#ff3030;font-weight:bold;"></i> 
                                     <span class="c_price" style="color:#ff3030;font-weight:bold;"><?php echo  $value['price']; ?></span>  
                                     <p class="cppp <?=(count($cop_del)>0) ? 'ppp' : 'd-none'?>" style="color:cornflowerblue;"><u><?=count($cop_del)?> Coupon Available</u></p>
                                     <p class="cop_del_p"></p>
                                     </label> 
                                    
                                <?php } else { ?>
                                <?php } ?>
                            </p>
                                <a href="<?php echo base_url()?>home/view_course/<?php echo $value['slug']?>" class="btn btn-primary mb-2">
                                    View More
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php }} ?>
                </div>
            </div>
        </div>
</section>
<div class="overlay" id="overlay" ></div>
<div class="popup_co" id="couponPopup">
        <h4 class="mb-3"> Available Coupons</h4>
        <ul class="coupon-list" id="couponList"></ul>
        <input type="text" id="couponInput" placeholder="Enter coupon code" class=" d-none">
        <button class="apply-btn_co d-none" onclick="addAndApplyCoupon()">Add & Apply</button>
        <button class="close-btn_co mt-3" onclick="closePopup()">Close</button>
    </div>
 </section>
 <script>
// ---- ---- Const ---- ---- //
const stars = document.querySelectorAll('.stars i');
const starsNone = document.querySelector('.rating-box');

// ---- ---- Stars ---- ---- //
stars.forEach((star, index1) => {
  star.addEventListener('click', () => {
    stars.forEach((star, index2) => {
      // ---- ---- Active Star ---- ---- //
      index1 >= index2
        ? star.classList.add('active')
        : star.classList.remove('active');
    });
  });
});
    
</script>

    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function buyNow()
    {
        var options = {
            "key": "rzp_live_ZM0ZZfnHyK0Xy1", // Enter the Key ID generated from the Dashboard
            "amount": curr_pr*100,
            "handler": function (response){
                $.ajax({
                    url:'<?php echo base_url(); ?>home/paymentSuccess',
                    data:{'paymentId' : response.razorpay_payment_id,'courseId' : '<?php echo $course_price[0]['Id']; ?>','categoryId':'<?php echo $course_price[0]['class']; ?>'},
                    type:'post',
                    success:function(res)
                    {
                        swal.fire({
                            title: '<strong>Payment Success</strong>',
                            icon: 'success',
                            html:'<p class="text-success"><b>Course Payment Successful</b></p>',
                            showCloseButton: true,
                            showCancelButton: false,
                            focusConfirm: false,
                            confirmButtonText:'Ok'
                        }).then(() => {
                            location.reload();  
                        })
                    }
                })    
            },
            "currency": "INR",
            "name": "Henry Classes",
            "description": "<?php echo $course[0]['className']?> | <?php echo $course_price[0]['subjectName']?>",
            "image": "<?php echo base_url(); ?>upload/logo/1.png",
            "theme": {
                "color": "#393185"
            }
        };
        var rzp1 = new Razorpay(options);
        rzp1.on('payment.failed', function (response){
            $.ajax({
                url:'<?php echo base_url(); ?>home/paymentFailed',
                data:{'description': response.error.description,'reason' : response.error.reason,'paymentId' : response.error.metadata.payment_id,'courseId' : '<?php echo $course_price[0]['Id']; ?>','categoryId':'<?php echo $course_price[0]['class']; ?>'},
                type:'post',
                success:function(res)
                {
                    $('.razorpay-container').hide();
                    swal.fire({
                        title: '<strong>Payment Failed</strong>',
                        icon: 'error',
                        html:'<p class="text-danger"><b>'+response.error.description+'</b></p>',
                        showCloseButton: true,
                        showCancelButton: false,
                        focusConfirm: false,
                        confirmButtonText:'Ok'
                    }).then(() => {
                        location.reload();  
                    })
                }
            })
        });
        rzp1.open();
    }
</script>
<script>
    var availableCoupons=[];
    var old_course_pr=<?=$course_price[0]['price'];?>;
    var curr_pr=old_course_pr;
</script>
<?php
    foreach ($cop_del1 as $cl)
    {
        ?>
        <script>
            
            availableCoupons.push("<?=ucwords($cl['name'])?> &#8377 <?=$cl['amount']?>");
        </script>
        <?php
    }
?>
<script>
        // let availableCoupons = ["DISCOUNT10", "SAVE20", "OFFER30"];
        //console.log(availableCoupons);
        let appliedCoupons = [];
        
        function showPopup() {
            document.getElementById("couponPopup").style.display = "block";
            document.getElementById("overlay").style.display = "block";
            renderCoupons();
        }
        
        function closePopup() {
            document.getElementById("couponPopup").style.display = "none";
            document.getElementById("overlay").style.display = "none";
            // if(appliedCoupons.length > 0)
            // {
            //     $('.by1').addClass('d-none');
            //     $('.by2').removeClass('d-none');
            // }
            // else
            // {
            //     $('.by1').removeClass('d-none');
            //     $('.by2').addClass('d-none');
            // }
        }
        
        function addAndApplyCoupon() {
            let couponCode = document.getElementById("couponInput").value.trim();
            if (couponCode) {
                if (!availableCoupons.includes(couponCode)) {
                    availableCoupons.push(couponCode);
                }
                if (!appliedCoupons.includes(couponCode)) {
                    appliedCoupons.push(couponCode);
                }
            }
            document.getElementById("couponInput").value = "";
            renderCoupons();
        }
        
        function applyCoupon(index,ele) {
            let coupon = availableCoupons[index];
            if (!appliedCoupons.includes(coupon)) {
                appliedCoupons.push(coupon);
            }
            let camt = $(ele).attr('data-amt')??0;
            curr_pr=curr_pr-camt;
            $('.c_price').html(curr_pr);
            //alert(index);
            renderCoupons();
        }
        
        function removeCoupon(index,ele) {
            
            let camt = $(ele).attr('data-amt')??0;
            //alert(camt)
            curr_pr=curr_pr+parseInt(camt);
            $('.c_price').html(curr_pr);
            appliedCoupons.splice(index, 1);
            renderCoupons();
        }
        
        function renderCoupons() {
            let couponList = document.getElementById("couponList");
            couponList.innerHTML = "";
            
            availableCoupons.forEach((coupon, index) => {
                let li = document.createElement("li");
                li.className = "coupon-item";
                let camt = coupon.split("&#8377")[1];
                
                if (appliedCoupons.includes(coupon)) {
                    li.innerHTML = `${coupon} <button class='close-btn_co' onclick='removeCoupon(${appliedCoupons.indexOf(coupon)},this)' data-amt='${camt}'>Remove</button>`;
                } else {
                    
                    li.innerHTML = `${coupon} <button class='apply-btn_co' onclick='applyCoupon(${index},this)' data-amt='${camt}'>Apply</button>`;
                }
                couponList.appendChild(li);
            });
            $('.cop_del_p').html('');
            if(appliedCoupons.length > 0)
            {
                $('.cop_del_p').html(appliedCoupons.length+ ' Coupon Applied');
            }
            
        }
    </script>
 