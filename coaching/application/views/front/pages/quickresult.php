<style type="text/css">
    

@keyframes cursorBlink {

    0%,
    75% {
        opacity: 1;
    }

    76%,
    100% {
        opacity: 0;
    }
}

.typing {
    position: relative;
}

.typing h6 {
    position: relative;
    letter-spacing: 5px;
    overflow: hidden;
    margin-bottom: 0;
    animation: type 5s steps(11) infinite;
}

@keyframes type {

    0%,
    100% {
        width: 0px;
    }

    30%,
    60% {
        width: 394.09px;
    }
}

@media(max-width: 330px) {
    .typing h6 {
        animation: type 5s steps(10) infinite;
    }

    @keyframes type {

        0%,
        100% {
            width: 0px;
        }

        30%,
        60% {
            width: 305px;
        }
    }
}
.lds-roller {
  display: inline-block;
  position: absolute;
  width: 80px;
  height: 80px;
  left:50%;
  display: none;
}
.lds-roller div {
  animation: lds-roller 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
  transform-origin: 40px 40px;
}
.lds-roller div:after {
  content: " ";
  display: block;
  position: absolute;
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: black;
  margin: -4px 0 0 -4px;
}
.lds-roller div:nth-child(1) {
  animation-delay: -0.036s;
}
.lds-roller div:nth-child(1):after {
  top: 63px;
  left: 63px;
}
.lds-roller div:nth-child(2) {
  animation-delay: -0.072s;
}
.lds-roller div:nth-child(2):after {
  top: 68px;
  left: 56px;
}
.lds-roller div:nth-child(3) {
  animation-delay: -0.108s;
}
.lds-roller div:nth-child(3):after {
  top: 71px;
  left: 48px;
}
.lds-roller div:nth-child(4) {
  animation-delay: -0.144s;
}
.lds-roller div:nth-child(4):after {
  top: 72px;
  left: 40px;
}
.lds-roller div:nth-child(5) {
  animation-delay: -0.18s;
}
.lds-roller div:nth-child(5):after {
  top: 71px;
  left: 32px;
}
.lds-roller div:nth-child(6) {
  animation-delay: -0.216s;
}
.lds-roller div:nth-child(6):after {
  top: 68px;
  left: 24px;
}
.lds-roller div:nth-child(7) {
  animation-delay: -0.252s;
}
.lds-roller div:nth-child(7):after {
  top: 63px;
  left: 17px;
}
.lds-roller div:nth-child(8) {
  animation-delay: -0.288s;
}
.lds-roller div:nth-child(8):after {
  top: 56px;
  left: 12px;
}
@keyframes lds-roller {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

</style>
<section class="breadcrumb-area banner-1" data-background="images/banner/9.jpg">
    <div class="text-block">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 v-center mt-3">
            <div class="bread-inner">
              <div class="bread-menu">
                <ul>
                  <li><a href="<?php echo base_url(); ?>">Home</a></li>
                  <li><a href="#">Result of Quick Challenge</a></li>
                </ul>
              </div>
              <div class="bread-title">
                <h4><?= $exams[0]['ex_title']; ?></h4>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<div class="container-fluid sign_in_up_bg pb-5">
    <div class="row" style="justify-content:center;align-items:center;">
        <div class="col-lg-11 col-sm-12 col-md-11 " style="box-shadow:0px 4px 4px grey;padding:1rem; border-radius: 4px; margin-top: 2rem!important; background-color: ghostwhite;">
            <div class="lds-roller"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>
            <div class="row" style="justify-content:left;align-items:left; opacity:2rem;">
                <div class="col-12">
                    <?php 
                        if(isset($_SESSION['status']) && $_SESSION['status'] == 'error')
                        {
                    ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><?php echo $_SESSION['message']; ?></strong>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    
                    <?php }else if(isset($_SESSION['status']) && $_SESSION['status'] == 'success'){ ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong><?php echo $_SESSION['message']; ?></strong>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php } ?>
                    <?php 
                        unset($_SESSION['status']);
                        unset($_SESSION['message']);
                    ?>
                </div>
            </div>
            <div class="row" style="justify-content:center;align-items:center;">
                <div class="typing col-sm-12 col-xs-12 col-md-6 text-center">
                    <h6 class="text-uppercase text-info">Loading...</h6>
                </div>
                <div class="col-sm-12 col-xs-12 col-md-6 text-center"><h6 class="text-center text-primary">Total Participants:- <span id="participantcount"></span></h6></div>
                <div class="col-12">
                    <br>
                    <form class="w-100 text-center" action="<?php echo base_url(); ?>home/postChallenge" method="post" id="challengeform">
                        <div class="form-group row" id="participantdiv"></div>
                        <div class="row" style="justify-content:center;align-items:center;">
                            <div class="form-group col-sm-12 col-md-3 col-6">
                                <input type="hidden" id="examId">
								<input type="hidden" id="challengeId" value="<?php echo $challengeId; ?>">
                                <button class="btn btn-secondary btn-block d-none" onclick="Start()" id="resultBtn" type="button">View Leaderboard</button>
                                <button class="btn btn-secondary btn-block d-none" id="waitingBtn" type="button">Waiting For Completion</button>
                            </div>
                            <div class="form-group col-sm-12 col-md-3 col-6">
                                <button class="btn btn-warning btn-block" type="button" onclick="getLoadingParticipants()">Refresh <i class="fa fa-refresh"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style type="text/css">
    #toast-container > div { opacity:1!important; }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script type="text/javascript">
    function Start()
    {
        let id = $('#examId').val();
		let cid = $('#examId').val();
        location.href="<?php echo base_url(); ?>home/quickleaderboardbyall/"+id+'/'+cid;
    }

    setInterval(function()
    {
        getParticipants();
    },1000);

    function getLoadingParticipants()
    {
        $.ajax({
            url:'<?php echo base_url(); ?>home/getParticipantsForResult',
            type:'get',
            beforeSend: function() {
                $(".lds-roller").show();
              },
            success:function(res)
            {
                setTimeout(function() {
                    let parse = JSON.parse(res);
                    $('#examId').val(parse.examId);
                    $('#participantdiv').html(parse.html);
                    $('#participantcount').html(parse.count);
                    if(parse.isAllCompleted)
                    {
                        $('#resultBtn').removeClass('d-none');
                        $('#waitingBtn').addClass('d-none');
                    }else{
                        $('#resultBtn').addClass('d-none');
                        $('#waitingBtn').removeClass('d-none');
                    }
                    $('.lds-roller').hide();
                }, 1500);
            }
        })   
    }

    function getParticipants()
    {
        $.ajax({
            url:'<?php echo base_url(); ?>home/getParticipantsForResult',
            type:'get',
            success:function(res)
            {
                let parse = JSON.parse(res);
                $('#examId').val(parse.examId);
                $('#participantdiv').html(parse.html);
                $('#participantcount').html(parse.count);
                if(parse.isAllCompleted)
                {
                    $('#resultBtn').removeClass('d-none');
                    $('#waitingBtn').addClass('d-none');
                }else{
                    $('#resultBtn').addClass('d-none');
                    $('#waitingBtn').removeClass('d-none');
                }
            }
        })
    }
</script>