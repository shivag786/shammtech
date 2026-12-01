
<style>
    hr{
        border:1px solid lightgrey!important;
        width:100%;
    }
    .carousel-control-next, .carousel-control-prev {
    position: absolute;
    top: 0;
    bottom: 0;
    z-index: 1;
    display: -ms-flexbox;
    display: flex;
    -ms-flex-align: center;
    align-items: center;
    -ms-flex-pack: center;
    justify-content: center;
    width: 15%;
    color: black;
    text-align: center;
    opacity: .5;
    transition: opacity .15s ease;
    background: transparent;
    border: 0;
}
div ol
{
    padding-left: 30px;
}
.footer-row2 {
    background: #f2e3e3;
    padding: 50px 0 80px 0;
    margin-top: 39px;
}
.v-center-stk
{
    position: sticky;
    top: 17%;
    align-self: flex-start;
}
.v-center {
    align-self: flex-start;
   
}
</style>
<section class="contact-page pad-tb">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8 v-center">
                <div class="col-lg-12 col-sm-12 single-card-item home mb-3">
                    <h2 class="text-center"><?=$join_henry_d[0]['title']??''?></h4>
                <h4 class="text-center">Facilities</h4>
                <div class="row">
                    <div class="col-lg-12 col-sm-12 text-center">
                       <?=$join_henry_d[0]['facility']??''?>
                    </div>
                </div>
            </div>
            </div>
            <div class="col-lg-4 v-center-stk">
                <div class="common-heading text-l">
                    <span>Get a flavour of LIVE classes here at Henry Class </span>
                    <h4 class="mt0 mb0">Fill the few details we will contact soon</h4>
                </div>
                <div class="form-block">
                    <form id="postForm12" class="w-100" action="<?php echo current_url(); ?>" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <input type="text" name="name" placeholder="Enter name" required data-error="Please fill Out">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12">
                                <input type="email" name="email" placeholder="Enter email" required>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <input type="text" name="mobile" placeholder="Enter mobile"  data-error="Please fill Out">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-12">
                                <input type="text" name="subject" placeholder="Enter Subject" required data-error="Please fill Out">
                                <div class="help-block with-errors"></div>
                            </div>
                            <div class="form-group col-sm-12">
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                        <div class="form-group">
                            <textarea name="s_des"  rows="6" placeholder="Enter your message" ></textarea>
                            <div class="help-block with-errors"></div>
                        </div>
                        <button type="submit"  class="btn lnk btn-main bg-btn">Send Enquiry <span class="circle"></span></button>
                        <div id="msgSubmit" class="h3 text-center hidden"></div>
                        <div class="clearfix"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
