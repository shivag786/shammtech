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
        .section-title {
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 30px;
        }
        .teacher-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .teacher-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 12px rgba(0, 0, 0, 0.2);
        }
        .teacher-card img {
            width: 100%;
            max-height: 200px;
            min-height: 200px;
        }
        .teacher-card-body {
            padding: 5px 0px;
            text-align: center;
        }
        .teacher-card-body h5 {
            font-size: 18px;
            font-weight: bold;
            line-height: inherit;
        }
        .teacher-card-body p {
           margin: 0;
            font-size: 14px;
            color: black;
            font-weight: 700;
           
        }
    </style>
<div class="container">
    <h2 class="section-title">Meet Our Expert Teachers</h2>
    <div class="row mb-4">
             <?php
                $teachers = $this->db->query('SELECT * FROM teachers WHERE status = 1 ORDER BY id ASC')->result_array();
               
            ?>
             <?php foreach ($teachers as $kt1=>$th): ?>
                <div class="col-md-3">
                    <div class="card teacher-card">
                        <img src="<?=base_url().$th['img']?>" alt="<?=$th['name']?>">
                        <div class="card-body teacher-card-body">
                            <h5><?=$th['name']?></h5>
                            <p class="text-dark"><b>( <?=$th['subject']?> Faculty )</b></p>
                            <p><b><?=$th['qualification']?></b></p>
                            <p><?=$th['des']?></p>
                        </div>
                    </div>
                </div>
                 <?php endforeach; ?>
           
        </div>
</div>