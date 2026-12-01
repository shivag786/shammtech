<style>
    .faq-header {
            text-align: center;
            margin: 20px 0;
        }
        .card {
            margin-bottom: 15px;
        }
        .card-header {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .card-header button {
            text-align: left;
            width: 100%;
            font-size: 16px;
            color: #000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-header button .fas {
            transition: transform 0.3s ease;
        }
        .card-header button.collapsed .fas {
            transform: rotate(0);
        }
        .card-header button:not(.collapsed) .fas {
            transform: rotate(180deg);
        }
        .card-header button:focus {
            outline: none;
            box-shadow: none;
        }
        .card-header .btn-link1:hover {
            color: #0d0d0d;
            text-decoration: none;
            font-weight: 500;
        }
</style>
<div class="container">
    <h2 class="faq-header">Frequently Asked Questions</h2>
    <div class="row">
        <div class="col-md-6">
            <div id="faqAccordion_1">
                <?php
                    $faqs = $this->db->query('SELECT ROW_NUMBER() OVER (ORDER BY id) AS sn, id,question,answer,status FROM faq_home WHERE status = 1 ORDER BY id ASC')->result_array();
                    $kf=0;
                ?>
                <?php foreach ($faqs as $kf1=>$fq): ?>
                    <?php 
                    $kf=$fq['sn'];
                    if($kf%2 ==1)
                    {
                        continue;
                    }
                    $show='s';$fup='down';$fcl='collapsed';$ftr='flase';
                    
                    if($kf==2)
                    {
                        $show='show';
                        $fup='down';
                        $fcl='c1';$ftr='true';
                    }
                    
                    
                    ?>
                    <div class="card ">
                        <div class="card-header" id="heading_<?= $fq['id'] ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link1 <?=$fcl?>" type="button" data-toggle="collapse" data-target="#collaps_<?= $fq['id'] ?>" aria-expanded="<?=$ftr?>" aria-controls="collaps_<?= $fq['id'] ?>">
                                   <?= $fq['question'] ?> 
                                    <i class="fas fa-chevron-<?=$fup??'up'?>"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collaps_<?= $fq['id'] ?>" class="collapse <?=$show?>" aria-labelledby="heading_<?= $fq['id'] ?>" data-parent="#faqAccordion_1">
                            <div class="card-body">
                                <?= $fq['answer'] ?>
                            </div>
                        </div>
                    </div>
               <?php endforeach; ?>
        
            </div>
        </div>
        <div class="col-md-6">
            <div id="faqAccordion_2">
                
                <?php foreach ($faqs as $kf1=>$fq): ?>
                    <?php 
                    $kf=$fq['sn'];
                    if($kf%2 ==0)
                    {
                        continue;
                    }
                   $show='s';$fup='down';$fcl='collapsed';$ftr='flase';
                   
                    if($kf==2)
                    {
                        $show='show';
                        $fup='down';
                        $fcl='c1';$ftr='true';
                    }
                    
                    
                    ?>
                    <div class="card ">
                        <div class="card-header" id="heading_<?= $fq['id'] ?>">
                            <h5 class="mb-0">
                                <button class="btn btn-link1 <?=$fcl?>" type="button" data-toggle="collapse" data-target="#collaps_<?= $fq['id'] ?>" aria-expanded="<?=$ftr?>" aria-controls="collaps_<?= $fq['id'] ?>">
                                   <?= $fq['question'] ?>
                                    <i class="fas fa-chevron-<?=$fup??'up'?>"></i>
                                </button>
                            </h5>
                        </div>
                        <div id="collaps_<?= $fq['id'] ?>" class="collapse <?=$show?>" aria-labelledby="heading_<?= $fq['id'] ?>" data-parent="#faqAccordion_2">
                            <div class="card-body">
                                <?= $fq['answer'] ?>
                            </div>
                        </div>
                    </div>
               <?php endforeach; ?>
                
            </div>
        </div>
    </div>
</div>