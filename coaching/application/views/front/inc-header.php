<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
	<meta charset="utf-8"/>
	<?php
	$home =$this->uri->segment(1);
	$pages =$this->uri->segment(2);
	?>
	<?php
	if ($home !=''|| $pages!=''){
	?>
		<?php
			if($home== 'view-course'){
			$Course=$this->db->query('select * from courseseo where couse_id="'.$pages.'"')->result_array(); 
		?>
			<!-- <?php echo $pages ; ?> for Course Seo -->
			<title><?php echo $Course[0]['title']; ?></title>
			<meta name="description" content="<?php echo $Course[0]['description']; ?>">
			<meta name="keywords" content="<?php echo $Course[0]['keywords']; ?>">
		<?php } ?>
		<?php 
			if($pages!=''){
				$newdata=$this->db->query('select * from seo where course="'.$pages.'"')->result_array(); 
		?>	
			<title><?php echo $newdata[0]['title']; ?></title>
			<meta name="description" content="<?php echo $newdata[0]['description']; ?>">
	    	<meta name="keywords" content="<?php echo $newdata[0]['keyword']; ?>">
	<?php }else{ ?>
	<?php $pagesData=$this->db->query('select * from seo where course="'.$home.'"')->result_array();?>
		<!-- <?php echo $pages ; ?>for third segement is empity -->
		<title><?php echo $pagesData[0]['title']; ?></title>
		<meta name="description" content="<?php echo $pagesData[0]['description']; ?>">
	    <meta name="keywords" content="<?php echo $pagesData[0]['keyword']; ?>">
	<?php } }else{ ?>
		
<!--<?php echo $home; ?> -->
		
		<?php $homePageData=$this->db->query('select * from seo ')->result_array(); ?>
    	<title><?php echo $homePageData[0]['title']; ?></title>
		<meta name="description" content="<?php echo $homePageData[0]['description']; ?>">
    	<meta name="keywords" content="<?php echo $homePageData[0]['keyword']; ?>">
	<?php } ?>

	<base href="<?php echo base_url(); ?>">
	<?php $logo= $this->db->query('select * from about_us')->result_array();  ?>
	<link href="<?php echo base_url(); ?><?php echo $logo[0]['favicon']?>" rel="icon">
	

	<meta name="viewport" content="width=device-width,initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="theme-color" content="#">
	
	<meta property="og:title" content="Find the best possible preparation for your NEET, JEE coaching">
<meta property="og:site_name" content="Henry Classes">
<meta property="og:url" content="">
<meta property="og:description" content="Join henry classe and learn from the best educators in India. Our curated batches for class 11, 12, and droppers are designed to give you the best possible preparation for your exams. With our live and recorded classes, you can learn at your own pace, and our digital and printed notes will help you stay organized and focused. Plus, we offer previous year questions to help you practice and prepare for the real thing." >
<meta property="og:type" content="profile">
<meta property="og:image" content="">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<link href="assets/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/css/plugin.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
	<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
	<link rel="stylesheet" href="//cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
	<link href="assets/css/style.css" rel="stylesheet">


	<!-- <link href="<?php echo base_url(); ?>assets/course/css/style.css" rel="stylesheet"> -->
	<link href="assets/css/responsive.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>assets/course/css/night-mode.css" rel="stylesheet">

	<!-- link for slick slider css file -->

	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>slick/slick/slick.css"/>
	<!-- // Add the new slick-theme.css if you want the default styling -->
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>slick/slick/slick-theme.css"/>
	<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/theme.min.css"> -->

	
    <!-- <link href="<?php echo base_url(); ?>assets/course/vendor/fontawesome-free/css/all.min.css" rel="stylesheet"> -->
    <link href="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/assets/owl.carousel.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/course/vendor/OwlCarousel/assets/owl.theme.default.min.css" rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
  	<!-- Link Swiper's CSS -->
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

 <!--<link href="css/bootstrap.min.css" rel="stylesheet">-->
 <!--     <link href="css/plugin.min.css" rel="stylesheet">-->
 <!--          <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">-->
      <!-- template-style-->
 <!--     <link href="css/style.css" rel="stylesheet">-->
 <!--     <link href="css/responsive.css" rel="stylesheet">-->
 <!--     <link href="css/darkmode.css" rel="stylesheet">-->
	<!-- install cdn mdb bootstrap -->
	<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.1.0/mdb.min.css" rel="stylesheet"/> -->
	<!--<script src="assets/js/jquery.min.js"></script>-->
	<!--<script src="//cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>-->
	<!--<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->
	<!--<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>-->
 
 <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ElementarySchool",
  "name": "henry classes",
  "url": "https://henryclasses.com/",
  "logo": "https://henryclasses.com/",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+91 70082 70704",
    "contactType": "customer service",
    "areaServed": "IN",
    "availableLanguage": ["en","Hindi"]
  },
  "sameAs": [
    "https://www.facebook.com/henry.classes.1/",
    "https://www.instagram.com/classeshenry/",
    "https://www.youtube.com/@henryclasses3031"
]
}
</script>

    <style>
    	.primary1 {
    --bs-bg-opacity: 1;
    background-color:#090761;!important;
	}
	.bg-image{position:relative;overflow:hidden;background-repeat:no-repeat;background-size:cover;background-position:50%}
	.hover-zoom
		{--mdb-image-hover-zoom-transition:all 0.3s linear;--mdb-image-hover-zoom-transform:scale(1.1)}
	.hover-zoom img,.hover-zoom video
		{transition:var(--mdb-image-hover-zoom-transition)}
	.hover-zoom:hover img,.hover-zoom:hover video
		{transform:var(--mdb-image-hover-zoom-transform)}	
		.breadcrumb-area {
    padding: 8% 22px 9px;
    position: relative;
    overflow: hidden;
    text-align: center;
}
@media only screen and (max-width: 991px)
{
    .breadcrumb-area {
    padding: 120px 0 60px 0 !important;
}
}
.p_1_22 {
    padding: 1px 22px !important;
}

    </style>
    
   
</head>