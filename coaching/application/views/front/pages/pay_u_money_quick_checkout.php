<div class="container-fluid">
    <div class="row" style="height:100vh">
        <div class="col-md-6 m-auto col-sm-12 col-lg-6 border border-dark p-5">
            <ul type="disc">
                <li>This is a Secured Transaction</li>
                <li>Please do not close the tab or do not press the back button</li>
                <li>It will be processed shortly</li>
            </ul>
            <form method="post" name="payuForm" action="https://secure.payu.in/_payment">
                <input name="key" type="hidden" value="<?php echo $merchant_key ?>" />
                <input name="txnid" type="hidden"  value="<?php echo $txnid ?>" />
                <input type="hidden" name="hash" value="<?php echo $hash ?>"/>
        
                <input name="amount" type="hidden" value="<?php echo $total_price; ?>" />
        
                <input name="productinfo" type="hidden" value="<?php echo $exams[0]['ex_title'];?>">
        
                <input type="hidden" name="service_provider" value="payu_paisa" size="64" />
                <input name="udf1" type="hidden" value="<?php echo $udf1; ?>">
                <input name="udf2" type="hidden" value="">
                <input name="udf3" type="hidden" value="">
                <input name="udf4" type="hidden" value="">
                <input name="udf5" type="hidden" value="">
        
                <input name="firstname" id="firstname" type="hidden" value="<?php echo $firstName; ?>"/>
        
                <input name="email" id="email"  type="hidden"  value='<?php echo $_SESSION['email'];?>'>
        
                <input name="phone"   type="hidden"  value="<?php echo $userDetails; ?>">
                <input name="surl" type="hidden" value="<?php echo base_url('home/quicksuccess/'.$exams[0]['ex_id'].'/'.$_SESSION['userId']); ?>" size="64" />
                <input name="furl" type="hidden" value="<?php echo base_url('home/quickfail/'.$exams[0]['ex_id'].'/'.$_SESSION['userId']); ?>" size="64" />
                <input name="curl" type="hidden" value="<?php echo base_url('home/quickcancel/'.$exams[0]['ex_id'].'/'.$_SESSION['userId']); ?>" />
                <div class="form-group text-center">
                    <input type="submit" name="submit_form" value="Proceed for Transaction" class="btn btn-info" >
                </div>
            </form>      
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
