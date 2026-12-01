<div class="wrapper">
    <div class="sa4d25">
        <div class="container-fluid">
            <h2><b><?php echo $content[0]['title']; ?></b></h2>
            <div class="row">
                <?php 
                    if($content[0]['contentType'] == 1)
                    {
                ?>
                <div class="col-xl-6 col-lg-6">
                    <div class="section3125">
                        <div class="live1452">
                            <iframe src="<?php echo $embed; ?>" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="crse_content">
                        <!-- video section only in content -->
                        <h3 style="font-size:14px;">Course Content</h3>
                        <div class="_112456">
                            <ul class="accordion-expand-holder">
                                <?php 
                                $getLessons = $this->db->query('select * from lessons where subject ="'.$content[0]['subject'].'"')->result_array();

                                    $getLessonContent = $this->db->query('select * from content where subject ="'.$content[0]['subject'].'"')->result_array();
                                    $totalMinutes = 0;
                                    if(count($getLessonContent) > 0)
                                    {
                                        foreach($getLessonContent as $k=>$v)
                                        {
                                            $totalMinutes += $v['videoDuration'];
                                        }
                                    }
                                ?>
                                <li>
                                    <span class="_fgr123">
                                    <?php echo count($getLessonContent); ?> lecture
                                    </span>
                                </li>
                                <?php 
                                    if($totalMinutes > 0)
                                    {
                                ?>
                                <li><span class="_fgr123"><?php echo $totalMinutes; ?> Minutes</span></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div id="accordion" class="ui-accordion ui-widget ui-helper-reset">
                            <?php 
                                if(count($getLessons) > 0)
                                {
                                    foreach($getLessons as $k=>$v)
                                    {
                                        $getLessonContent = $this->db->query('select * from content where  class="'.$_SESSION['class'].'" and subject="'.$v['subject'].'"and lesson="'.$v['Id'].'"')->result_array();       
                            ?>
                            
                            <a href="javascript:void(0)" class="accordion-header ui-accordion-header ui-helper-reset ui-state-default ui-accordion-icons ui-corner-all">
                                <div class="section-header-left">
                                    <span class="section-title-wrapper">
                                    <i class='uil uil-presentation-play crse_icon'></i>
                                    <span class="section-title-text" style="font-size:14px;"><?php echo $v['lessonName']; ?></span>
                                    </span>
                                </div>
                                <div class="section-header-right">
                                    <span class="num-items-in-section" style="font-size:14px;"><?php echo count($getLessonContent); ?> lectures</span>
                                    <?php 
                                        if($getLessonContent[0]['videoDuration'] != '')
                                        {
                                    ?>
                                    <span class="section-header-length" style="font-size:14px;"><?php echo $getLessonContent[0]['videoDuration']; ?> Minutes</span>
                                    <?php } ?>
                                </div>
                            </a>
							<div class="ui-accordion-content ui-helper-reset ui-widget-content ui-corner-bottom">
                            <?php 
                                if(count($getLessonContent) > 0)
                                {
                                    foreach($getLessonContent as $k1=>$v1)
                                    {
                            ?>
                            <div class="lecture-container" style="cursor:pointer;" title="Watch Content" onclick="location.href='<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>'">
                                    <div class="left-content">
                                        <?php 
                                            if($v1['contentType'] == 2)
                                            {
                                        ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='uil uil-file icon_142'></i>
                                        </a>
                                        <?php 
                                            }else if($v1['contentType'] == 1)
                                            {
                                        ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='uil uil-video icon_142'></i>
                                        </a>
                                        <?php }else{ ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='fa fa-file-video'></i>
                                        </a>
                                        <?php } ?>
                                        <div class="top">
                                            <div class="title"><?php echo $v1['title']; ?></div>
                                        </div>
                                    </div>
                                    <div class="details">
                                        <?php 
                                                        if($v1['videoDuration'] == ''||$v1['videoDuration'] == '0')
                                                        {}else{
                                                    ?>
                                                    <span class="content-summary"><?php echo $v1['videoDuration']; ?> Minutes</span>
                                                    <?php } ?>
                                    </div>
                                </div>
                            <?php } } ?>
							</div>
                            <?php } } ?>
                        </div>
                    </div>
                </div>
                <?php }else if($content[0]['contentType'] == 2){ ?>
                <div class="col-xl-6 col-lg-6">
                    <div class="section3125">
                        <a href="<?php echo base_url();?><?php echo $content[0]['assignmentcontent']; ?>" class="btn btn-success mt-1 m-2" target="_blank">
                            hand Out <i class="fa fa-file"></i>
                        </a> 
                        <div class="live1452">

                            <iframe src="<?php echo base_url(); ?><?php echo $content[0]['content']; ?>" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="crse_content">
                        <h3 style="font-size:14px;">pdf Course content</h3>
                        <div class="_112456">
                            <ul class="accordion-expand-holder">
                                <?php 
                                $getLessons = $this->db->query('select * from lessons where subject ="'.$content[0]['subject'].'"')->result_array();

                                    $getLessonContent = $this->db->query('select * from content where subject ="'.$content[0]['subject'].'"')->result_array();
                                    $totalMinutes = 0;
                                    if(count($getLessonContent) > 0)
                                    {
                                        foreach($getLessonContent as $k=>$v)
                                        {
                                            $totalMinutes += $v['videoDuration'];
                                        }
                                    }
                                ?>
                                <li><span class="_fgr123"><?php echo count($getLessonContent); ?> lecture</span></li>
                                <?php 
                                    if($totalMinutes > 0)
                                    {
                                ?>
                                <li><span class="_fgr123"><?php echo $totalMinutes; ?> Minutes</span></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div id="accordion" class="ui-accordion ui-widget ui-helper-reset">
                            <?php 
                            //  echo count($getLessons) ;
                                if(count($getLessons) > 0)
                                {
                                    foreach($getLessons as $k=>$v)
                                    {
                                        $getLessonContent = $this->db->query('select * from content where  class="'.$_SESSION['class'].'" and subject="'.$v['subject'].'"and lesson="'.$v['Id'].'"')->result_array();      
                            
                                        ?>
                            <a href="javascript:void(0)" class="accordion-header ui-accordion-header ui-helper-reset ui-state-default ui-accordion-icons ui-corner-all">
                                <div class="section-header-left">
                                    <span class="section-title-wrapper">
                                    <i class='uil uil-presentation-play crse_icon'></i>
                                    <span class="section-title-text" style="font-size:14px;"><?php echo $v['title']; ?></span>
                                    </span>
                                </div>
                                <div class="section-header-right">
                                    <span class="num-items-in-section" style="font-size:14px;"><?php echo count($getLessonContent); ?> lectures</span>
                                    <?php 
                                        if($getLessonContent[0]['videoDuration'] != '')
                                        {
                                    ?>
                                    <span class="section-header-length" style="font-size:14px;"><?php echo $getLessonContent[0]['videoDuration']; ?> Minutes</span>
                                    <?php } ?>
                                </div>
                            </a>
							<div class="ui-accordion-content ui-helper-reset ui-widget-content ui-corner-bottom">
                            <?php 
                                if(count($getLessonContent) > 0)
                                {
                                    foreach($getLessonContent as $k1=>$v1)
                                    {
                            ?>
                            <div class="lecture-container" style="cursor:pointer;" title="Watch Content" onclick="location.href='<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>'">
                                    <div class="left-content">
                                        <?php 
                                            if($v1['contentType'] == 2)
                                            {
                                        ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='uil uil-file icon_142'></i>
                                        </a>
                                        <?php 
                                            }else if($v1['contentType'] == 1)
                                            {
                                        ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='uil uil-video icon_142'></i>
                                        </a>
                                        <?php }else{ ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='fa fa-file-video'></i>
                                        </a>
                                        <?php } ?>
                                        <div class="top">
                                            <div class="title"><?php echo $v1['title']; ?></div>
                                        </div>
                                    </div>
                                    <div class="details">
                                        <?php 
                                            if($v1['videoDuration'] == ''||$v1['videoDuration'] == 0 ){

                                            }else{
                                            ?>
                                            <span class="content-summary"><?php echo $v1['videoDuration']; ?> Minutes</span>
                                          <?php } ?>
                                    </div>
                                </div>
                            <?php } } ?>
							</div>
                            <?php } } ?>
                        </div>
                    </div>
                </div>
                <?php }else{ ?>
                <div class="col-xl-6 col-lg-6">
                    <div class="section3125">
                        <button type="button" class="btn btn-warning mr-1 mt-1" onclick="showAccordingly('video')">Watch Video <i class="fa fa-video"></i></button>
                        <button type="button" class="btn btn-success mr-1 mt-1" onclick="showAccordingly('document')">Watch Document <i class="fa fa-file"></i></button>
                        <a href="<?php echo base_url();?><?php echo $content[0]['assignmentcontent']; ?>" class="btn btn-success mt-1" target="_blank">
                            Assignment Document <i class="fa fa-file"></i>
                        </a>
                        <div class="live1452 mt-5 video" id="video" >
                            <iframe src="<?php echo $embed; ?>" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="live1452 mt-5 d-none document" id="document">
                            <iframe src="<?php echo base_url(); ?><?php echo $content[0]['documentContent']; ?>" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="crse_content">
                        <!-- content for video section -->
                        <h3 style="font-size:14px;"> Course content </h3>
                        <div class="_112456">
                            <ul class="accordion-expand-holder">
                                <?php 
                                $getLessons = $this->db->query('select * from lessons where subject ="'.$content[0]['subject'].'"')->result_array();

                                    $getLessonContent = $this->db->query('select * from content where subject ="'.$content[0]['subject'].'"')->result_array();
                                    $totalMinutes = 0;
                                    if(count($getLessonContent) > 0)
                                    {
                                        foreach($getLessonContent as $k=>$v)
                                        {
                                            $totalMinutes += $v['videoDuration'];
                                        }
                                    }
                                    
                                ?>
                                <li>
                                    <span class="_fgr123">
                                    <?php echo count($getLessonContent); ?> lecture
                                    </span>
                                </li>
                                <?php 
                                    if($totalMinutes > 0)
                                    {
                                ?>
                                <li><span class="_fgr123"><?php echo $totalMinutes; ?> Minutes</span></li>
                                <?php } ?>
                            </ul>
                        </div>
                        <div id="accordion" class="ui-accordion ui-widget ui-helper-reset">
                            <?php 
                                if(count($getLessons) > 0)
                                {
                                    foreach($getLessons as $k=>$v)
                                    {
                                        $getLessonContent = $this->db->query('select * from content where  class="'.$_SESSION['class'].'" and subject="'.$v['subject'].'"and lesson="'.$v['Id'].'"')->result_array();       
                            ?>
                            <a href="javascript:void(0)" class="accordion-header ui-accordion-header ui-helper-reset ui-state-default ui-accordion-icons ui-corner-all">
                                <div class="section-header-left">
                                    <span class="section-title-wrapper">
                                    <i class='uil uil-presentation-play crse_icon'></i>
                                    <span class="section-title-text" style="font-size:14px;"><?php echo $v['lessonName']; ?></span>
                                    </span>
                                </div>
                                <div class="section-header-right">
                                    <span class="num-items-in-section" style="font-size:14px;"><?php echo count($getLessonContent); ?> lectures</span>
                                    <?php 
                                        if($getLessonContent[0]['videoDuration'] != '')
                                        {
                                    ?>
                                    <span class="section-header-length" style="font-size:14px;"><?php echo $getLessonContent[0]['videoDuration']; ?> Minutes</span>
                                    <?php } ?>
                                </div>
                            </a>
                            <!-- <?php echo $book['Id'];?> -->
							<div class="ui-accordion-content ui-helper-reset ui-widget-content ui-corner-bottom">
                            <?php 
                            $getLessonContents = $this->db->query('select * from content where subject="'.$v['subject'].'" and lesson="'.$v['Id'].'"')->result_array();
                                                
                                if(count($getLessonContents) > 0)
                                {
                                    foreach($getLessonContents as $k1=>$v1)
                                    {
                            ?>
                            <div class="lecture-container" style="cursor:pointer;" title="Watch Content" onclick="location.href='<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>'">
                                    <div class="left-content">
                                        <?php 
                                            if($v1['contentType'] == 2)
                                            {
                                        ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='uil uil-file icon_142'></i>
                                        </a>
                                        <?php 
                                            }else if($v1['contentType'] == 1)
                                            {
                                        ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='uil uil-video icon_142'></i>
                                        </a>
                                        <?php }else{ ?>
                                        <a href="<?php echo base_url(); ?>watch-video/<?php echo $v1['slug']; ?>" title="Watch Content">
                                            <i class='fa fa-file-video'></i>
                                        </a>
                                        <?php } ?>
                                        <div class="top">
                                            <div class="title"><?php echo $v1['title']; ?></div>
                                        </div>
                                    </div>
                                    <div class="details">
                                        <?php 
                                                        if($v1['videoDuration'] == ''||$v1['videoDuration'] == '0')
                                                        {}else{
                                                    ?>
                                                    <span class="content-summary"><?php echo $v1['videoDuration']; ?> Minutes</span>
                                                    <?php } ?>
                                    </div>
                                </div>
                            <?php } } ?>
							</div>
                            <?php } } ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
                        </div>
                        <?php 
                        $class=$this->db->query('select * from live_class__link where course='.$content[0]['subject'])->result_array();
                        $date=$this->db->query('select time from live_class__link where course='.$content[0]['subject'])->result_array();
                        $newDate = date("Y-m-d", strtotime($date[0]['time']));      
                        $currentdate =date('Y-m-d'); 
                        ?>
                        <?php if($currentdate <= $newDate ){ ?>
                        <div class="row rounded p-2"style="border: 2px dashed red ;">
                        <div class="col-md-12" style="font-size:1.5rem;">
                            <marquee>
                                <b>Notification :</b>
                                <label style="font-size:1rem;">
                                    <!-- <?php echo $currentdate;?> -->
                                    <?php echo $class[0]['notification'];?>
                                </label>
                            </marquee>
                        </div>
                        <div class="col-md-12" style="font-size:1.5rem;">
                            <!-- <?php echo $class[0]['time'];?> -->
                            <?php echo $class[0]['description'];?>
                        </div>
                         <div class="col-md-3 mt-1">
                            <a href="<?php echo $class[0]['link'];?>" class="btn btn-danger" target="_blank">Live Class</a></div>
                        </div>
                    <?php }else{} ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function showAccordingly(type)
    {
        if(type == 'video')
        {
            $('.'+type).removeClass('d-none');
            $('.document').addClass('d-none');
        }else if(type =='document')
        {
            $('.'+type).removeClass('d-none');
            $('.video').addClass('d-none');
        }else{
            $('.document1').removeClass('d-none');
            $('.video').addClass('d-none');
            $('.document').addClass('d-none');
        
        }
    }
</script>