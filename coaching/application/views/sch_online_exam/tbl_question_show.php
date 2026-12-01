<?php 
    // $get_Sch = $this->db->query('select * from scholarship_tests_ques where id=12')->result_array();
    if(count($get_Sch) > 0)
    {
        foreach($get_Sch as $k=>$v)
        {
            // $getSubjectName = $this->db->query('select * from subject where Id='.$v['subject'])->result_array();
            // $getClassName = $this->db->query('select * from class where Id='.$v['class'])->result_array();
            $opts=json_decode($v['options_name']);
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
            <?php
        }
}
    else
    { 
        ?>
            <tr>
                <td colspan="8">No Questions Found !</td>
            </tr>
        <?php 
    } 
?>