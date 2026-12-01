<?php
$id= $this->uri->segment(2);
$course=$this->db->query('select * from frenchise_details where slug="'.$id.'"')->result_array();

?>
<section class="hero-bg-bg1 bg-gradient dark-bg1 pb-3 " id="home" style="padding-top:150px ;">
<div class="position-absolute top-0 right-2 ">
    <!-- <img src="assets/img/illustration-7.svg" class="img-fluid" alt="..."><?php echo $getheading[0]['paragraph1'];?>. -->
</div>
    <?php $getheading=$this->db->query('select * from home_page')->result_array(); ?>
<div class="text-block">
<div class="container">
<div class="row">
<div class="col-lg-8">
<div class="header-heading">
    <div class="row">
        <div class="col-md-6">
            <?php if ($course[0]['image']=='') { ?>
            <img src="assets/logo-1.png" class="bg-image hover-zoom" alt="..." height="100">
            <?php }else{ ?>
            <img src="<?php echo base_url()?><?php echo $course[0]['image']; ?>" class=" bg-image hover-zoom" alt="..." height="400" width="100%">
            <?php } ?>
            </div>
            </div>
  <h3 class="wow fadeInUp text-left mt-5" data-wow-delay=".2s">
    <?php echo $course[0]['title']; ?>
  </h3>
  <p class="wow fadeInUp text-left mt-2" data-wow-delay=".4s">
   <?php echo $course[0]['paragraph']; ?>
  </p>
  </div>
</div>
<div class="col-lg-4">
<div class="single-image wow fadeIn" data-wow-delay=".5s">
    <div class="card shadow" style="border-top: 4px solid red; ">
        <div class="card-body">
          
    <h5 class="card-title d-flex justify-content-center">Summary</h5>
    <h6 class="card-subtitle mb-2 text-muted">
      <!-- ?<img src="assets/logo-1.png" class=" v-center" alt="..." height="100"> -->
    </h6>
    <p class="card-text">
      <ul class="list-group list-group-flush">
    <li class="list-group-item">
        <div class="row">
        <div class="col-md-6 col-lg-6 col-sm-6 mt-1">
            <B>Course Name :</B>
        </div>
        <div class="col-md-6 col-lg-6 col-sm-1 mt-1">
            <?php echo $course[0]['name']; ?>
        </div>
        </div>
    </li>
    <li class="list-group-item">
        <div class="row"><div class="col-md-6 col-lg-6 col-sm-6 mt-1"><B>Course Fees :</B></div><div class="col-md-6 col-lg-6 col-sm-6 mt-1">  <?php echo $course[0]['phone']; ?></div>
    </div>
    </li>
    <li class="list-group-item">
        <div class="row"><div class="col-md-6 col-lg-6 col-sm-6 mt-1"><B>Class :</B></div><div class="col-md-6 col-lg-6 col-sm-6 mt-1"> <?php echo $course[0]['email']; ?></div>
    </div>
       </li>
        
    <li class="list-group-item">
        <div class="row"><div class="col-md-6 col-lg-6 col-sm-6 mt-1"><B>Starting :</B></div><div class="col-md-6 col-lg-6 col-sm-6 mt-1"> <?php echo $course[0]['address']; ?></div>
    </div>
     </li>
  </ul>
    </p>
    </div>
</div>

<div class="single-image wow fadeIn mt-5"  data-wow-delay=".5s">
    <div class="card shadow"style="border-top: 4px solid red; background-color: ghostwhite;">
        <div class="card-body">
          
    <h5 class="card-title d-flex align-items-center justify-content-center">Enquiry Form</h5><hr>
    <form id="postForm" class="w-100" action="<?php echo base_url(); ?>home/postQueries" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <input class="d-none"  type="text" name="id" class="form-control" value="<?php echo $course[0]['id']; ?>">
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3"><b>Name</b></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3"><b>Moblie Number</b></label>
                        <input type="number" name="number" class="form-control" required >
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3"><b>Email Address</b></label>
                        <input type="text" name="email" class="form-control" required >
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label class="h5 mt-3"><b>Any Queries </b></label>
                        <textarea type="text" name="queries" class="form-control"></textarea>
                        <!-- <input  placeholder="" > -->
                    </div>
                </div>
                <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 ">
                    <button type="submit" class="btn btn-primary">Submit Now</button>
                    <!-- <button  type="button" onclick="deletesubject(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">Delete</button> -->
                    <!-- <button type="reset" class="btn btn-danger">Cancel</button> -->
                </div>
            </div>
            </div>
            
        </form>

    </div>
</div>



</div>
</div>
</div>
</div>
</div>
</section>
<!--End Hero-->


<section class="work-category pad-tb" id="services">
<div class="container">
    <?php $offlineCourse=$this->uri->segment(3);?>
     <?php $galleryPhoto=$this->db->query('select * from gallery where company_id="'.$offlineCourse.'"')->result_array();  ?>
           <?php if (count($galleryPhoto)>0) {?>
    <div class="row upset link-hover shape-num justify-content-center">
        <h3 style="word-spacing:4px;">
          <b>Gallery</b>
        </h3>
        <p></p>
    </div>
        <div class="row upset link-hover shape-num justify-content-center center "> 
            <?php 
                foreach ($galleryPhoto as $key => $photo) {       
            ?>
            <div class="col-lg-3 col-sm-6 mt30 shape-loc wow fadeInUp   " data-wow-delay="0.2s" >
                <img src="<?php echo base_url()?><?php echo $photo['image'];?>" alt="Gallery Photo" class="img-fluid rounded" style="height:20rem!important;"/>
            </div>
            <?php }?>
        
    </div>
<?php } ?>
   <div class=" row  mt-5  shape-num justify-content-center">
    <?php $video=$this->db->query('select * from course_video  where course_id="'.$course[0]['id'].'"limit 4   
    ')->result_array();  ?>
           <?php if (count($video)>0) {
            foreach ($video as $key => $videolink) {
 
            ?>
<?php $split = explode('/watch?v=',$videolink['link']);
                        if(count($split) >= 1)
                        {
                            $finalLink = $split[0].'/embed/'.$split[1];
                        }else{
                            $finalLink = $videolink['link'];
                        }?>
        <h2 style="word-spacing:4px;">
            Videos
        </h2>
    </div>
    <div class=" row">
        <div class="col-md-4 col-lg-4 col-sm-4 ">
            <div class="card" style="width: ;">
               <iframe src="<?php echo $finalLink; ?>" height="240px" allowfullscreen></iframe>
            </div>
        </div>
    <?php } ?> 
    </div>  
    <div class="row  shape-num justify-content-center">
        <a href="<?php echo base_url()?>home/offline/<?php echo $course[0]['id']; ?>" class="btn-main bg-btn5 lnk mt40 mb-4 v-center">Explore More Video<i class="fas fa-chevron-right fa-icon"></i><span class="circle"></span></a>
                
    </div> 
    <?php } ?>  
</div>
</div>
</div>
</section>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function deletesubject(id)
    {
        if(confirm('Are you sure you want to delete this content ?'))
        {
            let data = new FormData();
            data.append('id',id);
            $.ajax({
                type : "post",
                processData: false,
                contentType:false,
                url : "<?php echo base_url(); ?>admin/deletecontent",
                data : data,
                success : function(data){
                    let parse = JSON.parse(data);
                    if(parse.res == "success")
                    {
                      Swal.fire(
                        'Success',
                        'Selected  content successfully deleted',
                        'success'
                      ).then(() => {
                            window.location.reload();  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
                },
            });
        }
    }

    $('#postForm').on('submit',function(e)
    {
        e.preventDefault();
        let data = $(this).serialize();
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            type:$(this).attr('method'),
            success:function(res)
            {
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                // {
                //     toastr.success('<?php echo $headings[0]['heading1']?> Created Successfully');
                //     $("#postForm")[0].reset()
                //     window.location.reload('admin/manage_class');
                // }else
                // {
                //     toastr.error(parse.message);
                //     $("#postForm")[0].reset();
                // }
                {
                      Swal.fire(
                        'Success',
                        'Thank You For Your Queries ',
                        'success'
                      ).then(() => {
                            window.location.reload();  
                      })
                      
                    }else{
                      Swal.fire(
                        'Error',
                        'Something Went Wrong',
                        'error'
                      );  
                    }
            }
        })
    })

$('.center').slick({
  centerMode: true,
  centerPadding: '60px',
  slidesToShow: 3,
  responsive: [
    {
      breakpoint: 768,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '40px',
        slidesToShow: 3
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        centerMode: true,
        centerPadding: '40px',
        slidesToShow: 1
      }
    }
  ]
});

</script>
