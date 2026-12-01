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
?>
<div class="container-fluid">
                
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light">  <?php echo $headline?></sapn>
        </div>
    </div>
</div>
<div class="container-fluid p-3 my-5 col-lg-10" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="row">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/create_materials" class="btn btn-dark">Back To List</a>
        </div>
    </div>
    <div class="row justify-content-center">
        <form id="<?=$frmid?>" class="w-100 <?=$frmid?>" action="<?php echo base_url(); ?>admin/<?=$link?>" method="post" enctype="multipart/form-data">
            <div class="col-md-12">
                <div class="form-group row">
                  <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading1']?></label><br>
                        <select class="form-control" name="class" required onchange="getSubjects(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading1']?></option>
                            <?php 
                                $getClasses= $this->db->query('select * from class')->result_array();
                                if(count($getClasses) > 0)
                                {
                                    foreach($getClasses as $k=>$v)
                                    {
                                        $selcat='';
                                        if(isset($edit_material))
                                        {
                                            if($edit_material[0]['class']==$v['Id'])
                                            {
                                                $selcat="selected";
                                            }
                                        }
                                        ?>
                                            <option value="<?php echo $v['Id']; ?>" <?=$selcat??''?> ><?php echo $v['className']; ?></option>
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
                        <select class="form-control" name="subject" id="subject" required onchange="getBooks(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading2']?></option>
                            <?php
                                
                                if(isset($edit_material))
                                {
                                    $getsub= $this->db->query("select * from subject where class=".$edit_material[0]['class'])->result_array();
                                    if(count($getsub) > 0)
                                    {
                                        foreach($getsub as $k=>$v1)
                                        {
                                            $selcor='';
                                            if($edit_material[0]['subject']==$v1['Id'])
                                            {
                                                $selcor="selected";
                                            }
                                            ?>
                                                <option value="<?php echo $v1['Id']; ?>" <?=$selcor??''?> ><?php echo $v1['subjectName']; ?></option>
                                            <?php    
                                        }
                                    }
                                }
                            ?>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label class="h5 mt-3">Select <?php echo $headings[0]['heading3']?></label><br>
                        <select class="form-control" name="book" id="book" required onchange="getChapters(this.value)">
                            <option value="">Select <?php echo $headings[0]['heading3']?></option>
                            <?php
                                
                                if(isset($edit_material))
                                {
                                    $getbook= $this->db->query("select * from books where subject=".$edit_material[0]['subject'])->result_array();
                                    if(count($getbook) > 0)
                                    {
                                        foreach($getbook as $k=>$v1)
                                        {
                                            $selbook='';
                                            if($edit_material[0]['book']==$v1['Id'])
                                            {
                                                $selbook="selected";
                                            }
                                            ?>
                                                <option value="<?php echo $v1['Id']; ?>" <?=$selbook??''?> ><?php echo $v1['bookName']; ?></option>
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
                        <select class="form-control" name="lessonName" id="lessonName" required >
                            <option value="">Select <?php echo $headings[0]['heading4']?></option>
                            <?php
                                
                                if(isset($edit_material))
                                {
                                    $getbook= $this->db->query("select * from lessons where subject=".$edit_material[0]['subject'])->result_array();
                                    if(count($getbook) > 0)
                                    {
                                        foreach($getbook as $k=>$v1)
                                        {
                                            $selbook='';
                                            if($edit_material[0]['lessonName']==$v1['Id'])
                                            {
                                                $selbook="selected";
                                            }
                                            ?>
                                                <option value="<?php echo $v1['Id']; ?>" <?=$selbook??''?> ><?php echo $v1['lessonName']; ?></option>
                                            <?php    
                                        }
                                    }
                                }
                            ?>
                        </select>
                        
                    </div>
            
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">PYQ</label><br>
                        <input type="file" name="pyq" class="form-control" accept="application/pdf" >
                        <?php
                            if(isset($edit_material))
                            {
                                ?>
                                    <a href="<?=base_url()?><?=$edit_material[0]['pyq']?>" target="blank" class="prv">Preview <i class="fa fa-eye"></i></a>
                                <?php
                            }
                        ?>
                        
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">THEORY</label><br>
                        <input type="file" name="theory" class="form-control" accept="application/pdf" >
                        <?php
                            if(isset($edit_material))
                            {
                                ?>
                                    <a href="<?=base_url()?><?=$edit_material[0]['theory']?>" target="blank" class="prv">Preview <i class="fa fa-eye"></i></a>
                                <?php
                            }
                        ?>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label class="h5 mt-3">Excercise</label><br>
                        <input type="file" name="execercise" class="form-control" accept="application/pdf" >
                        <?php
                            if(isset($edit_material))
                            {
                                ?>
                                    <a href="<?=base_url()?><?=$edit_material[0]['execercise']?>" target="blank" class="prv">Preview <i class="fa fa-eye"></i></a>
                                <?php
                            }
                        ?>
                    </div>

                  
                </div>
                <div class="form-group row">
                <div class="col-sm-12 col-md-12 col-lg-12 ">
                    <?php
                        if(isset($edit_material))
                        {
                            
                            ?>
                                <button type="submit" class="btn btn-primary disabled-on-loading" id="addBtn1" name="update_btn"> Update Now</button>
                            <?php
                        }
                        else
                        {
                            
                            ?>
                                <button type="submit" class="btn btn-primary disabled-on-loading" id="addBtn"> Add Now</button>
                            <?php
                        }
                    ?>
                    
                    <button type="reset" class="btn btn-danger">Cancel</button>
                </div>
                </div>
            </div>
        </form>
    </div>
    
    
</div>
<div class="container-fluid p-3 <?=$thide?>">
    <div class="row justify-content-center">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center" id="datatable">
                <thead>
                    <tr>
                    <th>Sno </th>
                    <th>Course Category</th>
                    <th>Course Name</th>
                    <th>Subject</th>
                    <!-- <th>Status  </th> -->
                    <th>Chapter Name</th>
                    <th>PYQ</th>
                    <th>Theory</th>
                    <th>Excercise</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $getClasses = $this->db->query('select * from materials_pyq')->result_array();
                        if(count($getClasses) > 0)
                        {
                            foreach($getClasses as $k=>$v)
                            {
                                $catname = $this->db->query("select * from class where Id=".$v['class'])->result_array();
                                $subname = $this->db->query("select * from books where Id=".$v['book'])->result_array();
                                $subname1 = $this->db->query("select * from subject where Id=".$v['subject'])->result_array();
                                $chapname = $this->db->query("select * from lessons where Id=".$v['lessonName'])->result_array();
                                ?>
                                    <tr>
                                       
                                        <td><?= ++$k; ?></td>
                                        <td><?= $catname[0]['className']??''; ?></td>
                                            
                                        <td><?= $subname1[0]['subjectName']??''; ?></td>
                                        <td><?= $subname[0]['bookName']??''; ?></td>
                                        <td><?= $chapname[0]['lessonName']??'';?></td>
                                        
                                        <td title="PYQ Link"><a href="<?=base_url()?><?=$v['pyq']?>" target="blank"><i class="fa fa-eye"></i></a></td>
                                        <td title="Theory Link"><a href="<?=base_url()?><?=$v['theory']?>" target="blank"><i class="fa fa-eye"></i></a></td>
                                        <td title="Excercise Link"><a href="<?=base_url()?><?=$v['execercise']?>" target="blank"><i class="fa fa-eye"></i></a></td>
                                        
                                        <td>
                                            <button type="button"  class="btn btn-outline-primary btn-sm">
                                                   <a href="<?php echo base_url()?>admin/edit_materials/<?php echo $v['Id']; ?>"><i class="fa fa-pencil"></i> Edit</a>
                                                </button>
                                                
                                             <button  type="button" onclick="deleteClass(<?php echo $v['Id']; ?>)" class="btn btn-danger btn-sm">
                                                 
                                                 <a href="<?php echo base_url()?>admin/create_materials?delid=<?php echo $v['Id']; ?>"><i class="fa fa-trash"></i> Delete</a>
                                             </button>
                                        </td>
                                        
                                    </tr>
                                <?php 
                            } 
                        }
                        else
                        { 
                            ?>
                                <tr>
                                    <td colspan="6">No Material Available</td>
                                </tr>
                            <?php 
                        } 
                    ?>
                </tbody>
            </table>
        </div>
        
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
        
    })
    $('.postForm_up').submit(function(){
        //$('#addBtn1').attr('disabled',true);
        setTimeout(function() {
            $('#addBtn1').attr('disabled',true);
        }, 100);
    })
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
    ?>
</script>
