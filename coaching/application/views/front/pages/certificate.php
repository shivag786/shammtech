<style type="text/css">
            .cert {
            margin-right: 500px;
            margin-top: 1   00px;
         border: 15px solid #0072c6;
         border-right: 15px solid #0894fb;
          border-left: 15px solid #0894fb;
         width:90%;
         height:60%;
        font-family: arial;
        align-items: center;
     color: #383737;
    background-image: url('<?php echo base_url(); ?>assets/certificate/new_certificate2.png');
    background-repeat:no-repeat;
    background-size:contain;

    }

    .crt_title {
    margin-top: 30px;
    font-family: "Satisfy", cursive;
    font-size: 40px;
    letter-spacing: 1px;
    color: #0060a9;
    }
    .crt_logo img {
    width: 130px;
    height: auto;
    margin: auto;
    padding: 30px;
    }
    .colorGreen {
    color: #27ae60;
    }
    .crt_user {
  display: inline-block;
  width: 30%;
  padding: 5px 25px;
  margin-bottom: 0px;
  padding-bottom: 0px;
  font-family: "Satisfy", cursive;
  font-size: 30px;
  border-bottom: px dashed #cecece;
    }

    .afterName {
    font-weight: 100;
    color: #383737;
    }
    .colorGrey {
    color: grey;
    }
    .certSign {
    width: 200px;
    }

    @media (max-width: 700px) {
    .cert {
    width: 100%;
    }
    }
    .bg-night-fade{background-image:linear-gradient(to top, #a18cd1 0%, #fbc2eb 100%) !important}
    .bg-happy-green {
        background-image: linear-gradient(to bottom, #00b09b, #96c93d) !important;
    }
    .widget-content .widget-content-wrapper {
        display: flex;
        flex: 1;
        position: relative;
        align-items: center;
    }
    .widget-content {
        padding: 1rem;
        flex-direction: row;
        align-items: center;
    }
    
    .card.mb-3 {
        margin-bottom: 30px !important;
    }
    
    .widget-content .widget-content-right {
    margin-left: auto;
    }
    .widget-content .widget-content-left .widget-heading {
    opacity: .8;
    font-weight: bold;
    }

    .widget-content .widget-content-left .widget-subheading {
    opacity: .5;
    }

    .widget-content .widget-numbers {
    font-weight: bold;
    font-size: 1.8rem;
    display: block;
    }
</style>
<!-- certifivate start -->
<div class="m-4"></div>
<div class="container">
    <div class="row" >
        <!-- <link href="https://fonts.googleapis.com/css?family=Satisfy" rel="stylesheet"> -->
        <div class=" col-xl-7 col-md-7 col-sm-7 col-lg-7 border border-primary cert " align="center" id="downloaddiv">
            <!-- website logo row -->
            <div class="row mt-3 pb-5">
                <div class="col-lg-2 col-md-2 col-sm-2 col-lg-2 mt-2 d-flex justify-content-center"> 
                     <img src="<?php echo base_url(); ?>assets/logo.png" alt="logo" style="height:auto;width:3rem;margin: auto;ś">
                </div>
            </div>
            <!-- website logo row end -->
            <!-- certificate of appreciation -->
            <div class="row pb-3">
                <div class="col-lg-12 pt-2 d-flex justify-content-center align-items-center">
                    <label style="font-weight:bolder;font-size:3rem;font-family:arial; color:blueviolet;letter-spacing:4px;">
                    CERTIFCATE<br><p style="word-spacing:6px; letter-spacing:6px; color:black;">OF APPRECIATION</p></label><hr>
                </div> 
            </div>
            <div class="row mt-2">
                <div class="col-md-12 d-flex justify-content-center">
                    <p style="letter-spacing: 4px;">THIS CERTIFICATE PRESENTED TO</p>
                </div>
            </div>
            <div class="row ">
                <!-- student name -->
                <div class="col-md-12 d-flex justify-content-center mt-3">
                    <label style="font-size: 30px;font-family:Lucida Handwriting;"><?php echo $_SESSION['name']; ?></label>
                    <hr>
                </div>
            </div>
            <div class="row mb-5 pb-4">
                <div class="col-md-12 d-flex justify-content-center">
                    <p>lorem ipsum dolor sit,consector adipising elit, sed do tempor
                    lorem ipsum dolor sit,<?php echo $exams[0]['ex_title']; ?>consector adipising elit, sed do tempor
                    lorem ipsum dolor sit,consector adipising elit, sed do tempor</p>
                </div>
            </div>
            <div class="row pb-5">
                 <div class="col-md-6 d-flex justify-content-center">
                    <p>
                    <b><?php echo date('d-m-y');?></b><br>
                    DATE</p>
                </div>
                 <div class="col-md-6 d-flex justify-content-center ">
                    <p>SIGNATURE</p>
                </div>
            </div>
        </div>
    </div>
    <!-- certificate end                -->
    <!-- download button -->
    <div class="row my-3">
        <div class="col-sm-12">
            <a href="javascript:Void(0)" onclick="downloadCertificate()" class="btn btn-info">Download Certificate</a>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?php echo base_url()?>assets/js/html.min.js"></script>
<script type="text/javascript">
    function downloadCertificate()
    {
        html2canvas(document.querySelector("#downloaddiv")).then(canvas => {
            var anchorTag = document.createElement("a");
            document.body.appendChild(anchorTag);
            anchorTag.download = "certificate.jpg";
            anchorTag.href = canvas.toDataURL();
            anchorTag.target = '_blank';
            anchorTag.click();
        });
    }
</script>
