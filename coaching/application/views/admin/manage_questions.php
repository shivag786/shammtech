<?php $headings= $this->db->query('select *from dashboard')->result_array(); ?>
<style>
    .table td, .table th
    {
        font-size:15px;
        text-align:center;
    }
    table img.image_resized {
        width: 100px !important;
        height: 100px;
    }
</style>
<style>
        
</style>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12 col-sm-12 col-md-12" style="    height: 40px;
    background: #094e84b8;display:flex;justify-content:center;align-items:center;">
            <sapn class="text-light lblheader">Manage Test Questions</span>
        </div>
    </div>
</div>
<div class="container-fluid p-2 my-5 col-lg-12" style="box-shadow:0px 2px 3px 0px grey;background: white;">
    <div class="col-12">
        <?php
            if($this->session->flashdata('success'))
            {
                ?>
                    <p class="alert alert-success pl-2 text-white">
                        <?php 
                            echo $this->session->flashdata('success')??'ddd';
                        ?>
                    </p>
                <?php
            }
            if($this->session->flashdata('error'))
            {
                ?>
                    <p class="alert alert-danger pl-2 text-white">
                        <?php 
                            echo $this->session->flashdata('error')??'ddd';
                        ?>
                    </p>
                <?php
            }
        ?>
    </div>
    <div class="form-group row rt1">
        <div class="col-md-12 col-sm-12 col-lg-12 text-right">
            <a href="<?php echo base_url(); ?>admin/scholarship-question" class="btn btn-dark">Create Questions</a>
        </div>
    </div>
    <div class="form-group row rt1">
        <div class="col-md-4">
            <label class="h5 mt-3">Subject Name </label><br>
            <select  class="container form-control sch_id" name="sch_subject_id"  autofocus required >
                <option value="">Select Subject Name</option>
                <?php
                $sch_name= $this->db->query('select * from sch_subject where status =1')->result_array();
                foreach ($sch_name as $key => $cn) 
                { 
                    ?>
                        <option value="<?php echo $cn['id'].'$$'.$cn['name']?>"><?php echo $cn['name']?></option>   
                    <?php 
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <label class="h5 mt-3">Chapter Name </label><br>
            <select  class="container form-control sch_chap_id" name="sch_chapter_id"  autofocus required >
                <option value="">Select Chapter Name</option>
                
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn mt-5 h5 btn-success btn-show">Show</button>
        </div>
    </div>
    <div class="row justify-content-center rt1">
        <div class="col-md-12 table-responsive">
            <table class="table table-bordered text-center datatable1" >
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>S No</th>
                        <th>Subject / Chapter Name</th>
                        <th>Questions</th>
                        <th>Answer</th>
                        <th>Option 1</th>
                        <th>Option 2</th>
                        <th>Option 3</th>
                        <th>Option 4</th>
                        <th>Solution</th>
                        
                        
                    </tr>
                </thead>
            <tbody class="ques_area_tbl">
                <?php 
                    $get_Sch = $this->db->query('select * from scholarship_tests_ques')->result_array();
                    if(count($get_Sch) > 0)
                    {
                        foreach($get_Sch as $k=>$v)
                        {
                            // $getSubjectName = $this->db->query('select * from subject where Id='.$v['subject'])->result_array();
                            // $getClassName = $this->db->query('select * from class where Id='.$v['class'])->result_array();
                            $opts=$row=json_decode($v['options_name']);
                            $ans=$v['answer'];
                            print_r($row->answer);
                            //die();
                            if($row->answer=='$opt1')
                            {
                                $ans='Ans: A';
                            }
                            if($row->answer=='$opt2')
                            {
                                $ans='Ans: B';
                            }
                            if($row->answer=='$opt3')
                            {
                                $ans='Ans: C';
                            }
                            if($row->answer=='$opt4')
                            {
                                $ans='Ans: D';
                            }
                ?>
                <tr>
                    <td>
                        <button type="button"  class="btn btn-outline-primary btn-sm">
                          <a href="<?php echo base_url(); ?>admin/edit-question/<?=$v['id']?>">edit</a>
                        </button>
                    </td>
                    <td><?= ++$k; ?></td>
                    <td><?= ucwords($v['subject_name']); ?> / <?= ucwords($v['chapter_name']); ?></td>
                   
                    <td><?= strip_tags(ucwords($v['question_name'])); ?></td>
                    <td><?= strip_tags($ans); ?></td>
                    <td><?=strip_tags($opts->opt1??'');?></td>
                    <td><?=strip_tags($opts->opt2??'');?></td>
                    <td><?=strip_tags($opts->opt3??'');?></td>
                    <td><?=strip_tags($opts->opt4??'');?></td>
                    <td><?=strip_tags($v['solutions']??'none')?></td>
                    
                    
                </tr>
                <?php } }else{ ?>
                <tr>
                    <td colspan="8">No Questions Found !</td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
    </div>
    <?php 
        if($this->uri->segment(2)=='edit-question')
        {
            $qid=$this->uri->segment(3);
            $edit_ques= $this->db->query("select * from scholarship_tests_ques where id ='$qid'")->result_array();
            $opt=json_decode($edit_ques[0]['options_name']);
            ?>
                <form action="<?=current_url()?>" method="post" class="rt2">
                    <div class="form-group row pl-3 pr-3">
                        
                        <div class="col-md-6">
                            <label class="h5 mt-3">Subject Name </label><br>
                            <select  class="container form-control sch_id_edit" name="sch_subject_id" >
                                <option value=""><?=$edit_ques[0]['subject_name']?></option>
                                
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="h5 mt-3">Chapter Name </label><br>
                            <select  class="container form-control sch_chap_id_edit" name="sch_chapter_id" >
                                <option value=""><?=$edit_ques[0]['chapter_name']?></option>
                                
                            </select>
                        </div>

                        <div class="col-12 write_ques">
                            <label class="h5 mt-3">Question <?=$qid?></label><br>
                            
                            
                        </div>
                        <div id="presence-list-container" style="display:none;"></div>
                        <div id="editor-container1" class="col-12">
                            <div class="container">
                                <div id="outline" class="document-outline-container outline-cls d-none"></div>
                                <!-- <div id="editor"></div> -->
                                <textarea class="form-control ques1 editortext" name="ques[]"><?=$edit_ques[0]['question_name']?></textarea>
                                
                                <div class="sidebar sidebar-cls d-none" id="sidebar"></div>
                            </div>
                        </div>
                        <div id="revision-viewer-container" class="d-none">
                            <div class="container">
                                <div id="revision-viewer-editor"></div>
                                <div class="sidebar" id="revision-viewer-sidebar"></div>
                            </div>
                        </div>
                        
                        
                        <div id="editor-container1" class="col-6 write_ques">
                            <label class="h5 mt-3">Option 1</label>
                            <div class="container">
                                <div id="outline1" class="document-outline-container d-none"></div>
                                <!-- <div id="editor"></div> -->
                                <textarea class="form-control editortext1" name="opt1[]"><?=$opt->opt1?></textarea>
                                
                                <div class="sidebar d-none" id="sidebar1"></div>
                            </div>
                        </div>
                        
                        <div id="editor-container2" class="col-6 write_ques">
                            <label class="h5 mt-3">Option 2</label>
                            <div class="container">
                                <div id="outline2" class="document-outline-container d-none"></div>
                                <!-- <div id="editor"></div> -->
                                <textarea class="form-control editortext2" name="opt2[]"><?=$opt->opt2?></textarea>
                                
                                <div class="sidebar d-none" id="sidebar2"></div>
                            </div>
                        </div>
                        
                        <div id="editor-container3" class="col-6 write_ques">
                            <label class="h5 mt-3">Option 3</label>
                            <div class="container">
                                <div id="outline3" class="document-outline-container d-none"></div>
                                <!-- <div id="editor"></div> -->
                                <textarea class="form-control editortext3" name="opt3[]"><?=$opt->opt3?></textarea>
                                
                                <div class="sidebar d-none" id="sidebar3"></div>
                            </div>
                        </div>
                         
                        <div id="editor-container4" class="col-6 write_ques">
                            <label class="h5 mt-3">Option 4</label>
                            <div class="container">
                                <div id="outline4" class="document-outline-container d-none"></div>
                                <!-- <div id="editor"></div> -->
                                <textarea class="form-control editortext4" name="opt4[]"><?=$opt->opt4?></textarea>
                                
                                <div class="sidebar d-none" id="sidebar4"></div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3 write_ques">
                            <label class="h5 mt-3">Correct Answer </label><br>
                            <select  class="container form-control" name="ans[]" id="ans"  required>
                                <?php
                                    if(rtrim(str_replace('Ans: ','',$edit_ques[0]['answer']),' ')=='A' || $edit_ques[0]['answer']=='opt1')
                                    {
                                        ?>
                                            <option value="opt1" selected>Option 1 </option>
                                            <option value="opt2">Option 2 </option>
                                            <option value="opt3">Option 3 </option>
                                            <option value="opt4">Option 4 </option>
                                        <?php
                                    }
                                    else if(rtrim(str_replace('Ans: ','',$edit_ques[0]['answer']),' ')=='B' || $edit_ques[0]['answer']=='opt2')
                                    {
                                       ?>
                                            <option value="opt1">Option 1 </option>
                                            <option value="opt2" selected>Option 2 </option>
                                            <option value="opt3">Option 3 </option>
                                            <option value="opt4">Option 4 </option>
                                       <?php
                                    }
                                    else if(rtrim(str_replace('Ans: ','',$edit_ques[0]['answer']),' ')=='C' || $edit_ques[0]['answer']=='opt2')
                                    {
                                       ?>
                                            <option value="opt1">Option 1 </option>
                                            <option value="opt2">Option 2 </option>
                                            <option value="opt3" selected>Option 3 </option>
                                            <option value="opt4">Option 4 </option>
                                       <?php
                                    }
                                    else
                                    {
                                        ?>
                                            <option value="opt1">Option 1 </option>
                                            <option value="opt2">Option 2 </option>
                                            <option value="opt3">Option 3 </option>                                            
                                            <option value="opt4" selected>Option 4 </option>
                                        <?php
                                    }
                                ?>
                                
                                
                            </select>
                        </div>

                        <div class="col-12 write_ques">
                            <label class="h5 mt-3">Solution</label><br>
                            
                        </div>
                        <div id="editor-container5" class="col-12 write_ques">
                            <div class="container">
                                <div id="outline5" class="document-outline-container d-none"></div>
                                <!-- <div id="editor"></div> -->
                                <textarea class="form-control editortext5" name="solu[]"><?=$edit_ques[0]['solutions']?></textarea>
                                
                                <div class="sidebar d-none" id="sidebar5"></div>
                            </div>
                        </div>
                        <div class="col-auto mb-3 write_ques">
                            <button type="submit" class="btn btn-primary mt-2 ml-1" name="ques_btn_edit">Update</button>
                            <a href="<?=base_url()?>admin/manage_questions" class="btn btn-danger mt-2 ml-1 reset">Cancel</a>
                        </div>
                        
                    </div>
                </form>
            <?php
        }
    ?>
    
</div>

<script>
    $(".sch_id").change(function(){
        var id=$(this).val();
        getsubcat(id);
       
   
    });
    $(".btn-show").click(function(){
        var sid=$('.sch_id').val();
        var cid=$('.sch_chap_id').val();
        if(sid=='')
        {
            $('.sch_id').focus();
            Swal.fire('Information','Please Select Subject !','error');
            return false;
        }
        if(cid=='')
        {
            $('.sch_chap_id').focus();
            Swal.fire('Information','Please Select Chapter !','error');
            return false;
        }
        getques(sid,cid);
       
   
    });
    
    var url="<?php echo base_url() ?>";
    function getsubcat(id)
    {
       
        $.ajax({
            url:url+'scholarship/ajax_getsubject_chapter',
            type:'GET',
            data:'subject_id='+id,
            success:function(output)
            {
                $(".sch_chap_id").html(output);
                
            }
        
        });
    }
    $('.datatable1').DataTable();
    function getques(sid,cid)
    {
       
        $.ajax({
            url:url+'scholarship/ajax_tbl_question_show',
            type:'GET',
            data:'sid='+sid+'&cid='+cid,
            success:function(output)
            {
                $('.datatable1').DataTable().clear();
                $(".datatable1").DataTable().destroy();
                        
                $(".ques_area_tbl").html(output);
                $('.datatable1').DataTable();
                
            }
        
        });
        
       
    }
</script>
<script src="https://cdn.ckbox.io/CKBox/2.2.0/ckbox.js"></script>

<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/super-build/ckeditor.js"></script>

<script>
   var editor1;
    CKEDITOR.ClassicEditor.create( document.querySelector( '.editortext' ), {
        // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
        toolbar: {
            items: [
		        'MathType','ChemType',
                
                'ckbox', 'uploadImage', '|',
                'exportPDF','exportWord', '|',
                
                'findAndReplace', 'selectAll', 'formatPainter', '|',
                'undo', 'redo', '|',
                
                'bold', 'italic', 'strikethrough', 'underline', 'removeFormat', '|',
                'bulletedList', 'numberedList', 'todoList', '|',
                'outdent', 'indent', '|',
                'alignment', '|',
                
                'heading', '|','-',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                'link', 'blockQuote', 'insertTable', 'mediaEmbed',  '|',
                'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                
            ],
            shouldNotGroupWhenFull: true
        },
        
        // Changing the language of the interface requires loading the language file using the <script> tag.
        // language: 'es',
        list: {
            properties: {
                styles: true,
                startIndex: true,
                reversed: true
            }
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
            ]
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
        fontFamily: {
            options: [
                'default',
                'Arial, Helvetica, sans-serif',
                'Courier New, Courier, monospace',
                'Georgia, serif',
                'Lucida Sans Unicode, Lucida Grande, sans-serif',
                'Tahoma, Geneva, sans-serif',
                'Times New Roman, Times, serif',
                'Trebuchet MS, Helvetica, sans-serif',
                'Verdana, Geneva, sans-serif'
            ],
            supportAllValues: true
        },
        language: {
            ui: 'en',
            content: 'en'
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
        fontSize: {
            options: [ 10, 12, 14, 'default', 18, 20, 22 ],
            supportAllValues: true
        },
        
        htmlEmbed: {
            showPreviews: true
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
        mention: {
            feeds: [
                {
                    marker: '@',
                    feed: [
                        '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                        '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                        '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                        '@sugar', '@sweet', '@topping', '@wafer'
                    ],
                    minimumCharacters: 1
                }
            ]
        },
       
        
        placeholder: 'Enter Contents',
       
        // Used by real-time collaboration
        cloudServices: {
            // Be careful - do not use the development token endpoint on production systems!
            tokenUrl: 'https://106270.cke-cs.com/token/dev/bn2omKE1K9jy9xpasu9nj4etQPnaV6dJ6bep?limit=10',
            webSocketUrl: 'wss://106270.cke-cs.com/ws',
            uploadUrl: 'https://106270.cke-cs.com/easyimage/upload/'
        },
        collaboration: {
            // Modify the channelId to simulate editing different documents
            // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/real-time-collaboration/real-time-collaboration-integration.html#the-channelid-configuration-property
            channelId: 'document-id-<?=time().rand(1000,99999)?>'
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/annotations/annotations-custom-configuration.html#sidebar-configuration
        sidebar: {
            container: document.querySelector( '.sidebar-cls' )
        },
        documentOutline: {
            container: document.querySelector( '.outline-cls')
        },
        // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/real-time-collaboration/users-in-real-time-collaboration.html#users-presence-list
        presenceList: {
            container: document.querySelector( '#presence-list-container' )
        },
        // Add configuration for the comments editor if the Comments plugin is added.
        // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/annotations/annotations-custom-configuration.html#comment-editor-configuration
        comments: {
            editorConfig: {
                extraPlugins: CKEDITOR.ClassicEditor.builtinPlugins.filter( plugin => {
                    // Use e.g. Ctrl+B in the comments editor to bold text.
                    return [ 'Bold', 'Italic', 'Underline', 'List', 'Autoformat', 'Mention' ].includes( plugin.pluginName );
                } ),
                // Combine mentions + Webhooks to notify users about new comments
                // https://ckeditor.com/docs/cs/latest/guides/webhooks/events.html
                mention: {
                    feeds: [
                        {
                            marker: '@',
                            feed: [
                                '@Baby Doe', '@Joe Doe', '@Jane Doe', '@Jane Roe', '@Richard Roe'
                            ],
                            minimumCharacters: 1
                        }
                    ]
                },
            }
        },
        
        // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/ckbox.html
        ckbox: {
            // Be careful - do not use the development token endpoint on production systems!
            tokenUrl: 'https://106270.cke-cs.com/token/dev/bn2omKE1K9jy9xpasu9nj4etQPnaV6dJ6bep?limit=10'
        },
        
        style: {
            definitions: [
                {
                    name: 'Article category',
                    element: 'h3',
                    classes: [ 'category' ]
                },
                {
                    name: 'Info box',
                    element: 'p',
                    classes: [ 'info-box' ]
                },
            ]
        },
        // License key is required only by the Pagination plugin and non-realtime Comments/Track changes.
        licenseKey: 'SklXdXFFL2Zpb0xqUGVTdzFEc2s2T3ZmMGRUcUVJaFZ6eFVmcVpYNTdxSjNIZTZCbEhGL1FZMk5TQk1ULU1qQXlOREF6TWprPQ==',
        removePlugins: [
            // Before enabling Pagination plugin, make sure to provide proper configuration and add relevant buttons to the toolbar
            // https://ckeditor.com/docs/ckeditor5/latest/features/pagination/pagination.html
            'Pagination',
            // Intentionally disabled, file uploads are handled by CKBox
            'Base64UploadAdapter',
            // Intentionally disabled, file uploads are handled by CKBox
            'CKFinder',
            // Intentionally disabled, file uploads are handled by CKBox
            'EasyImage',
            // Requires additional license key
            'WProofreader',
            // Incompatible with real-time collaboration
            'SourceEditing',
            
        ]
    } )
        .then( editor => {
            window.editor = editor;
            

            return editor;
        } )
        .catch( error => {
            console.error( 'There was a problem initializing the editor.', error );
        } );
</script>
<?php

for ($et=1; $et <= 5 ; $et++) 
{ 
   ?>
        <script>
            var editor1;
            CKEDITOR.ClassicEditor.create( document.querySelector( '.editortext<?=$et?>' ), {
                // https://ckeditor.com/docs/ckeditor5/latest/features/toolbar/toolbar.html#extended-toolbar-configuration-format
                toolbar: {
                    items: [
                        'MathType','ChemType',
                        
                        'ckbox', 'uploadImage', '|',
                        'exportPDF','exportWord', '|',
                        
                        'findAndReplace', 'selectAll', 'formatPainter', '|',
                        'undo', 'redo', '|',
                        
                        'bold', 'italic', 'strikethrough', 'underline', 'removeFormat', '|',
                        'bulletedList', 'numberedList', 'todoList', '|',
                        'outdent', 'indent', '|',
                        'alignment', '|',
                        
                        'heading', '|','-',
                        'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                        'link', 'blockQuote', 'insertTable', 'mediaEmbed',  '|',
                        'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                        
                    ],
                    shouldNotGroupWhenFull: true
                },
                
                // Changing the language of the interface requires loading the language file using the <script> tag.
                // language: 'es',
                list: {
                    properties: {
                        styles: true,
                        startIndex: true,
                        reversed: true
                    }
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
                    ]
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
                fontFamily: {
                    options: [
                        'default',
                        'Arial, Helvetica, sans-serif',
                        'Courier New, Courier, monospace',
                        'Georgia, serif',
                        'Lucida Sans Unicode, Lucida Grande, sans-serif',
                        'Tahoma, Geneva, sans-serif',
                        'Times New Roman, Times, serif',
                        'Trebuchet MS, Helvetica, sans-serif',
                        'Verdana, Geneva, sans-serif'
                    ],
                    supportAllValues: true
                },
                language: {
                    ui: 'en',
                    content: 'en'
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
                fontSize: {
                    options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                    supportAllValues: true
                },
                
                htmlEmbed: {
                    showPreviews: true
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
                mention: {
                    feeds: [
                        {
                            marker: '@',
                            feed: [
                                '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                                '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                                '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                '@sugar', '@sweet', '@topping', '@wafer'
                            ],
                            minimumCharacters: 1
                        }
                    ]
                },
            
                
                placeholder: 'Enter Contents!',
            
                // Used by real-time collaboration
                cloudServices: {
                    // Be careful - do not use the development token endpoint on production systems!
                    tokenUrl: 'https://106270.cke-cs.com/token/dev/bn2omKE1K9jy9xpasu9nj4etQPnaV6dJ6bep?limit=10',
                    webSocketUrl: 'wss://106270.cke-cs.com/ws',
                    uploadUrl: 'https://106270.cke-cs.com/easyimage/upload/'
                },
                collaboration: {
                    // Modify the channelId to simulate editing different documents
                    // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/real-time-collaboration/real-time-collaboration-integration.html#the-channelid-configuration-property
                    channelId: 'document-id-<?=time().rand(1000,99999)?><?=$et?>'
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/annotations/annotations-custom-configuration.html#sidebar-configuration
                sidebar: {
                    container: document.querySelector( '#sidebar<?=$et?>' )
                },
                documentOutline: {
                    container: document.querySelector( '#outline<?=$et?>')
                },
                // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/real-time-collaboration/users-in-real-time-collaboration.html#users-presence-list
                presenceList: {
                    container: document.querySelector( '#presence-list-container' )
                },
                // Add configuration for the comments editor if the Comments plugin is added.
                // https://ckeditor.com/docs/ckeditor5/latest/features/collaboration/annotations/annotations-custom-configuration.html#comment-editor-configuration
                comments: {
                    editorConfig: {
                        extraPlugins: CKEDITOR.ClassicEditor.builtinPlugins.filter( plugin => {
                            // Use e.g. Ctrl+B in the comments editor to bold text.
                            return [ 'Bold', 'Italic', 'Underline', 'List', 'Autoformat', 'Mention' ].includes( plugin.pluginName );
                        } ),
                        // Combine mentions + Webhooks to notify users about new comments
                        // https://ckeditor.com/docs/cs/latest/guides/webhooks/events.html
                        mention: {
                            feeds: [
                                {
                                    marker: '@',
                                    feed: [
                                        '@Baby Doe', '@Joe Doe', '@Jane Doe', '@Jane Roe', '@Richard Roe'
                                    ],
                                    minimumCharacters: 1
                                }
                            ]
                        },
                    }
                },
                
                // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/ckbox.html
                ckbox: {
                    // Be careful - do not use the development token endpoint on production systems!
                    tokenUrl: 'https://106270.cke-cs.com/token/dev/bn2omKE1K9jy9xpasu9nj4etQPnaV6dJ6bep?limit=10'
                },
                
                style: {
                    definitions: [
                        {
                            name: 'Article category',
                            element: 'h3',
                            classes: [ 'category' ]
                        },
                        {
                            name: 'Info box',
                            element: 'p',
                            classes: [ 'info-box' ]
                        },
                    ]
                },
                // License key is required only by the Pagination plugin and non-realtime Comments/Track changes.
                licenseKey: 'SklXdXFFL2Zpb0xqUGVTdzFEc2s2T3ZmMGRUcUVJaFZ6eFVmcVpYNTdxSjNIZTZCbEhGL1FZMk5TQk1ULU1qQXlOREF6TWprPQ==',
                removePlugins: [
                    // Before enabling Pagination plugin, make sure to provide proper configuration and add relevant buttons to the toolbar
                    // https://ckeditor.com/docs/ckeditor5/latest/features/pagination/pagination.html
                    'Pagination',
                    // Intentionally disabled, file uploads are handled by CKBox
                    'Base64UploadAdapter',
                    // Intentionally disabled, file uploads are handled by CKBox
                    'CKFinder',
                    // Intentionally disabled, file uploads are handled by CKBox
                    'EasyImage',
                    // Requires additional license key
                    'WProofreader',
                    // Incompatible with real-time collaboration
                    'SourceEditing',
                    
                ]
            } )
            .then( editor => {
                window.editor = editor;
                

                return editor;
            } )
            .catch( error => {
                console.error( 'There was a problem initializing the editor.', error );
            } );
        </script>
   <?php
}

?>

<?php 
    if($this->uri->segment(2)=='edit-question')
    {
        ?>
            <script>
                $('.rt1').addClass('d-none');
                $('.lblheader').html('Update Scholarship Test Questions & Answers ');
            </script>
        <?php
    }
    else
    {
        ?>
            <script>
                $('.rt2').addClass('d-none');
                
            </script>
        <?php
    }
?>