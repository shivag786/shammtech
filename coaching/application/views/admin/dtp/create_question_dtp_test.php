<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" integrity="sha512-5A8nwdMOWrSz20fDsjczgUidUBR8liPYU+WymTZP1lmY9G6Oc7HlZv156XqnsgNUzTyMefFTcsFH/tnJE/+xBg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    button:disabled{
    opacity: 0.65
    }
    .disabled-on-loading:disabled:before {
    opacity: 0.65;
    content: "\f110";
    font-weight: 900;
    margin-right:0.2rem;
    display: inline-block;
    font: normal normal normal 14px/1;
    font-family: "Font Awesome 5 Free";
    -webkit-font-smoothing: antialiased;
    display: inline-block;
    text-rendering: auto;
    line-height: 1;
    animation: fa-spin 1s infinite steps(9);
    }
    th
    {
        text-align: center !important;
    }
    td i.fa-eye
    {
        font-size: 20px;
    color: #0f08a5;
    }
    .prv
    {
        background: #dadada;
    border-radius: 3px;
    padding: 1px 12px;
    }
</style>
<?php 
$headings= $this->db->query('select *from dashboard')->result_array(); 
    if(isset($edit_material))
    {
        $headline="Edit Materials";
        $thide="d-none";
        $frmid="postForm_up";
        $link='edit_materials/'.$edit_material[0]['Id'];
    }
    else
    {
        $thide='';
        $headline="Add Materials";
        $frmid="postForm";
        $link='postMaterial';
    }
    $ccid=$_GET['ccid']??0;
    $cid=$_GET['cid'] ??0;
    $subid =$_GET['subid']??0;
    $chapid=$_GET['chapid'] ??0;
?>
<div class="container-fluid">
                
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light"> Create Question & Answer For DPT</sapn>
        </div>
    </div>
</div>
<div class="container-fluid p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/dtp" class="btn btn-danger">Reset</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="frm1" class="w-100 frm1" action="<?php echo current_url(); ?>/" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                  <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading1']?></label><br>
                        <select class="form-control" name="course_cat_id" required onchange="getSubjects(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                                        
                                        ?>
                                            <option value="<?php echo $v['Id']; ?>" <?=($ccid==$v['Id']) ?'selected' : 'll' ?> ><?php echo $v['className']; ?></option>
                                        <?php    
                                    }
                                }
                                else
                                {
                                    ?>
                                    <option value="">No <?php echo $headings[0]['heading1']?> Created</option>
                                    <?php 
                                }
                            ?>
                        </select>
                    </div>
                  <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading2']?></label><br>
                        <select class="form-control" name="course_id" id="subject" required onchange="getBooks(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                            <?php
                                
                                if(1==1)
                                {
                                    $getsub= $this->db->query("select * from subject where class=".$ccid)->result_array();
                                    if(count($getsub) > 0)
                                    {
                                        foreach($getsub as $k=>$v1)
                                        {
                                            
                                            ?>
                                                <option value="<?php echo $v1['Id']; ?>" <?=($cid==$v1['Id']) ?'selected' : 'll' ?> ><?php echo $v1['subjectName']; ?></option>
                                            <?php    
                                        }
                                    }
                                }
                            ?>
                        </select>
                    </div>
                  <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading3']?></label><br>
                        <select class="form-control" name="subject_id" id="book" required onchange="getChapters(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading3']?></option>
                            <?php
                                
                                if(1==1)
                                {
                                    $getbook= $this->db->query("select * from books where subject=".$cid)->result_array();
                                    if(count($getbook) > 0)
                                    {
                                        foreach($getbook as $k=>$v1)
                                        {
                                            
                                            ?>
                                                <option value="<?php echo $v1['Id']; ?>" <?=($subid==$v1['Id']) ?'selected' : 'll' ?> ><?php echo $v1['bookName']; ?></option>
                                            <?php    
                                        }
                                    }
                                }
                            ?>
                        </select>
                    </div>

                </div>
            
                <div class="form-group row">
                     
               
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3"><?php echo $headings[0]['heading4']?> Name</label><br>
                        <select class="form-control" name="chapter_id" id="lessonName" required >
                            <option value="">Select <?php echo $headings[0]['heading4']?></option>
                            <?php
                                
                                if(1==1)
                                {
                                    $getbook= $this->db->query("select * from lessons where subject=".$cid)->result_array();
                                    
                                    if(count($getbook) > 0)
                                    {
                                        foreach($getbook as $k=>$v1)
                                        {
                                            
                                            ?>
                                                <option value="<?php echo $v1['Id']; ?>" <?=($chapid==$v1['Id']) ?'selected' : 'll' ?> ><?php echo $v1['lessonName']; ?></option>
                                            <?php    
                                        }
                                    }
                                }
                            ?>
                        </select>
                        
                    </div>
                    
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Varient Type Name</label><br>
                        <select class="form-control" name="varient_type" id="varient_type" required >
                            <option value="">Select Varient Type</option>
                            <?php
                                $getV_type= $this->db->query("select * from dtp_varient_type where status=1")->result_array();
                                foreach($getV_type as $k=>$vt)
                                {
                                    
                                    ?>
                                        <option value="<?php echo $vt['id']; ?>" <?=($_GET['vtid']==$vt['id']) ?'selected' : 'll' ?> ><?php echo $vt['name']; ?></option>
                                    <?php    
                                }
                            ?>
                            
                            
                        </select>
                        
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Varient Value  Name</label><br>
                        <select class="form-control" name="varient_value" id="varient_value" required >
                            <option value="">Select Value Type</option>
                            <option value="options" <?=($_GET['vvt']=='options') ?'selected' : 'selected' ?>>Options</option>
                            <option value="text" <?=($_GET['vvt']=='text') ?'selected' : 'll' ?> >Text</option>
                            
                        </select>
                        
                    </div>
            
                    <div class="col-12" >
                        <a href="<?=base_url()?>henri_exam/dpt-upload-question">
                            
                            <label class="h5 mt-3" for="upload_type" style="cursor:pointer;"> Uploaded By Word File ( <b><u>Click Here</u></b> )</label>
                        </a>
                    </div>
                  
                </div>
                
                <div class="form-group row">
                    <div class="col-12 write_1ques">
                                <label class="h5 mt-3">Question 1</label><br>
                                <!-- <input type="text" class="form-control ques1" name="ques[]" placeholder="Ex:Neet ,SSC"> -->
                            </div>
                            <div id="presence-list-container" style="display:none;"></div>
                            <div id="editor-container1" class="col-12 write_1ques">
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls1 d-none"></div>
                                    
                                    <textarea class="form-control ques1 editortext1" name="ques[]" placeholder="Please  Enter the question"></textarea>
                                    
                                    <div class="sidebar sidebar-cls1 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            <div id="revision-viewer-container" class="d-none">
                                <div class="container">
                                    <div id="revision-viewer-editor"></div>
                                    <div class="sidebar sidebar-cls1" id="revision-viewer-sidebar"></div>
                                </div>
                            </div>
                            
                            <div id="editor-container2" class="col-12 options_show col-lg-6">
                                <label class="h5 mt-3">Option 1</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls2 d-none"></div>
                                    
                                    <textarea class="form-control editortext2" name="opt1[]" placeholder="Enter here"></textarea>
                                    
                                    <div class="sidebar sidebar-cls2 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            
                            <div id="editor-container3" class="col-12 options_show col-lg-6">
                                <label class="h5 mt-3">Option 2</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls3 d-none"></div>
                                    
                                    <textarea class="form-control editortext3" name="opt2[]" placeholder="Enter here"></textarea>
                                    
                                    <div class="sidebar sidebar-cls3 d-none" id="sidebar"></div>
                                </div>
                            </div>
                           
                            <div id="editor-container4" class="col-12 options_show col-lg-6">
                                <label class="h5 mt-3">Option 3</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls4 d-none"></div>
                                    
                                    <textarea class="form-control editortext4" name="opt3[]" placeholder="Enter here"></textarea>
                                    
                                    <div class="sidebar sidebar-cls3 d-none" id="sidebar"></div>
                                </div>
                            </div>
                           
                            <div id="editor-container5" class="col-12 options_show col-lg-6">
                                <label class="h5 mt-3">Option 4</label>
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls5 d-none"></div>
                                    
                                    <textarea class="form-control editortext5" name="opt4[]" placeholder="Enter here"></textarea>
                                    
                                    <div class="sidebar sidebar-cls5 d-none" id="sidebar"></div>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-3 col-lg-3 options_show">
                                <label class="h5 mt-3">Correct Answer</label><br>
                                <select  class="container form-control" name="ans[]" id="ans"  required>
                                    <option value="opt1">Option 1 </option>
                                    <option value="opt2">Option 2 </option>
                                    <option value="opt3">Option 3 </option>
                                    <option value="opt4">Option 4 </option>
                                </select>
                            </div>

                            <div class="col-12 options_show1">
                                <label class="h5 mt-3">Solution</label><br>
                                <!-- <input type="text" class="form-control solu1" name="solu[]" placeholder="2+2=4"> -->
                            </div>
                            <div id="editor-container6" class="col-12 options_show1">
                               
                                <div class="container">
                                    <div id="outline" class="document-outline-container outline-cls6 d-none"></div>
                                    
                                    <textarea class="form-control solu1 editortext6" name="solu[]" placeholder="You have multiple answers then enter with comma seperated Ex: ans1,ans2,ans3,ans4"></textarea>
                                    
                                    <div class="sidebar sidebar-cls6 d-none" id="sidebar"></div>
                                </div>
                            </div>
                </div>
                <div class="form-group row">
                    <div class="col-sm-12 col-md-12 col-lg-12 ">
                        <button type="submit" class="btn btn-primary disabled-on-loading" id="addBtn" name="dtp_ques_btn"> Add Now</button>
                        
                        <button type="reset" class="btn btn-danger">Cancel</button>
                    </div>
                </div>
            </div>
        </form>
        
    </div>
    
    
</div>

<script>

    function getBooks(val)
    {
        $('#book').empty();
        $('#lessonName').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getBooks',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
                    if(parse.length > 0)
                    {
                        $('#book').append('<option value="">Choose <?php echo $headings[0]['heading3']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#book').append('<option value="'+parse[i].Id+'">'+parse[i].bookName+'</option>');
                            
                        }
                    }else
                    {
                        $('#book').append('<option value="">No <?php echo $headings[0]['heading3']?> Found</option>');
                        
                    }
                }
            })
        }else
        {
            $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
            $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
            
        }
    }

    function getSubjects(val)
    {
        $('#subject').empty();
        $('#lessonName').empty();
        $('#book').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getSubjects',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
                    $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
                    if(parse.length > 0)
                    {
                        $('#subject').append('<option value="">Choose <?php echo $headings[0]['heading2']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#subject').append('<option value="'+parse[i].Id+'">'+parse[i].subjectName+'</option>');
                        }
                    }else
                    {
                        $('#subject').append('<option value="">No <?php echo $headings[0]['heading2']?> Found</option>');
                        $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
                    }
                }
            })
        }else
        {
            $('#subject').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
            $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
            $('#book').append('<option value="">Select <?php echo $headings[0]['heading3']?></option>');
        }
    }
    
     function getChapters(val)
    {
        $('#lessonName').empty();
        if(val != '')
        {
            $.ajax({
                url:'<?php echo base_url(); ?>Admin/getLesson',
                data:{id:val},
                type:'post',
                success:function(res)
                {
                    let parse = JSON.parse(res);
                    if(parse.length > 0)
                    {
                        $('#lessonName').append('<option value="">Choose <?php echo $headings[0]['heading4']?></option>');
                        for(let i=0;i<parse.length;i++)
                        {
                            $('#lessonName').append('<option value="'+parse[i].Id+'">'+parse[i].lessonName+'</option>');
                        }
                    }else
                    {
                        $('#lessonName').append('<option value="">No <?php echo $headings[0]['heading4']?> Found</option>');
                    }
                }
            })
        }else
        {
            $('#lessonName').append('<option value="">Select <?php echo $headings[0]['heading4']?></option>');
        }
    }
    
    $('#postForm').on('submit',function(e)
    {
        $('#addBtn').attr('disabled',true);
        e.preventDefault();
        let data = new FormData(this);
        $.ajax({
            url:$(this).attr('action'),
            data:data,
            contentType: false,
            cache: false,
            processData:false,
            type:$(this).attr('method'),
            success:function(res)
            {
                $('#addBtn').attr('disabled',false);
                let parse = JSON.parse(res);
                if(parse.status == 'success')
                {
                    toastr.success('Materials Saved Successfully');
                    $("#postForm")[0].reset();
                }else
                {
                    toastr.error(parse.message);
                }
            }
        })
        
    });
    
    $('#varient_value').change(function(){
        var type=$(this).val();
       $('.options_show').addClass('d-none');
       $('.'+type+'_show').removeClass('d-none');
    });
     function blockSpecialChar(e){
        var k;
        document.all ? k = e.keyCode : k = e.which;
        return ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));
    }
    
    function createSlug(val)
    {
        let slug = val.replaceAll(' ','-');
        $('#slug').val(slug);
    }
    <?php
        if($this->session->flashdata('success'))
        {
            ?>
            toastr.success("<?=$this->session->flashdata('success')?>");
            <?php
        }
        if(isset($_GET['vvt']))
        {
            ?>
                $('.options_show').addClass('d-none');
                $(".<?=$_GET['vvt']?>_show").removeClass('d-none');
            <?php
        }
    ?>
</script>
