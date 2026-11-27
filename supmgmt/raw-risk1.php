<?php
$pid = $_GET['pid'];
$riskdet = mysqli_query($scon, "SELECT DISTINCT r.id, r.pname, r.category, s.name AS supplier_name ,a.id as riskid ,a.completedon,a.score as ovscore
                        FROM rawmaterial AS r
                        JOIN suppliers AS s ON s.id = r.supid
                        JOIN `raw-assesment` AS a
                            ON a.pid = r.id
                            AND a.cstatus = 'done'
                            AND a.type = 'risk'where r.id='$pid'
                        ORDER BY r.pname ASC;");
$riskdet1 = mysqli_fetch_array($riskdet);

$rkid = $riskdet1['riskid'];
$rscore = $riskdet1['ovscore'];


if ($rscore == 'High') {
    $ccl = 'danger';
} else if ($rscore == 'Medium') {
    $ccl = 'warn';
} else if ($rscore == 'Low') {
    $ccl = 'ok';
} else {
    $ccl = 'neutral';
}


?>
<style>
    /* ===== Theme variables ===== */
.main-content {
  --ink: #0f2237;
  --muted: #6b7c93;
  --line: rgba(15, 34, 55, .10);
  --blue: #2b6cb8;
  --blue-d: #1f5fa6;
  --ok: #1c9c93;
  --warn: #e09a45;
  --danger: #d64545;

  background: linear-gradient(160deg, #eaf2fb 0%, #f6f8fc 55%, #eef3fa 100%);
  padding: 24px;
  min-height: 100vh;
  font-family: "Segoe UI", system-ui, sans-serif;
  color: var(--ink);
}

/* ===== Page head ===== */
.main-content .page-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 20px;
}
.main-content .page-head h1 {
  font-size: 1.6rem;
  font-weight: 800;
  color: var(--ink);
  margin: 0;
}
.main-content .page-head p {
  margin: 2px 0 0;
  color: var(--muted);
  font-size: .9rem;
}
.main-content .head-actions .btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #fff;
  color: var(--blue-d);
  border: 2px solid var(--blue-d);
  border-radius: 50px;
  padding: 8px 22px;
  font-weight: 600;
  transition: all .25s ease;
}
.main-content .head-actions .btn:hover {
  background: var(--blue-d);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 6px 16px rgba(31, 95, 166, .3);
  text-decoration: none;
}

/* ===== Glass panels ===== */
.main-content .panel {
  border-radius: 20px;
  padding: 22px 24px;
}
.main-content .glass {
  background: rgba(255, 255, 255, .72);
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  border: 1px solid rgba(255, 255, 255, .9);
  box-shadow: 0 10px 30px rgba(15, 34, 55, .08);
}
.main-content .s12 { width: 100%; }
.main-content .panel.card { display: block; }
.main-content .panel hr {
  border: 0;
  border-top: 1px solid var(--line);
  margin: 12px 0 0;
}

.main-content .panel-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
}
.main-content .panel-head h2 {
  font-size: 1.15rem;
  font-weight: 800;
  color: var(--ink);
  margin: 0;
}
.main-content .panel-head .sub {
  margin: 2px 0 0;
  font-size: .82rem;
  color: var(--muted);
}

/* KPI icon */
.main-content .kpi-ico {
  flex: none;
  width: 44px;
  height: 44px;
  border-radius: 14px;
  display: grid;
  place-items: center;
  font-size: 1.2rem;
}
.main-content .kpi-ico.red {
  background: rgba(214, 69, 69, .12);
  color: var(--danger);
}

/* ===== Summary strip ===== */
.main-content .risk-summary {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
  margin-top: 16px;
}
.main-content .risk-stat {
  display: flex;
  flex-direction: column;
  gap: 6px;
  padding: 14px 18px;
  border-radius: 14px;
  background: rgba(15, 34, 55, .04);
  border: 1px solid var(--line);
}
.main-content .risk-stat strong {
  font-size: .75rem;
  text-transform: uppercase;
  letter-spacing: .05em;
}
.main-content .risk-stat-label {
  font-size: 1.05rem;
  font-weight: 700;
  color: var(--ink);
}
/* stat used inside panel-head (just holds a pill) */
.main-content .panel-head .risk-stat {
  background: none;
  border: none;
  padding: 0;
}

/* ===== Pills ===== */
.main-content .pill {
  display: inline-block;
  align-self: flex-start;
  padding: 5px 14px;
  border-radius: 50px;
  font-size: .78rem;
  font-weight: 800;
  letter-spacing: .03em;
  text-transform: uppercase;
  line-height: 1.2;
}
.main-content .pill.ok      { background: rgba(28, 156, 147, .15); color: #0f6d66; }
.main-content .pill.warn    { background: rgba(224, 154, 69, .18); color: #9a5c12; }
.main-content .pill.danger  { background: rgba(214, 69, 69, .15);  color: #a32424; }
.main-content .pill.neutral { background: rgba(15, 34, 55, .08);   color: var(--muted); }

/* qa-card pill sits centered in its column */
.qa-score-col .pill { align-self: auto; min-width: 82px; text-align: center; }

/* ===== Mobile ===== */
@media (max-width: 767px) {
  .main-content { padding: 12px; }
  .main-content .risk-summary { grid-template-columns: 1fr; }
  .qa-card { grid-template-columns: 36px 1fr; }
  .qa-card .qa-score-col { grid-column: 2; text-align: left; }
}
    /* ---------- Material info header ---------- */
    .mat-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        border-radius: 18px;
        background: rgba(15, 34, 55, .04);
        border: 1px solid var(--line);
        margin-bottom: 1.5rem;
    }

    .mat-header .mat-ico {
        flex: none;
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        font-size: 1.5rem;
        color: #fff;
        background: linear-gradient(145deg, #4a9ae0, #1f5fa6);
    }

    .mat-header .mat-name {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--ink);
        line-height: 1.2;
    }

    .mat-header .mat-meta {
        font-size: .85rem;
        color: var(--muted);
        margin-top: .2rem;
    }

    .mat-header .mat-score {
        margin-left: auto;
        text-align: right;
    }

    .mat-header .mat-score strong {
        display: block;
        font-size: 2rem;
        font-weight: 800;
        line-height: 1;
    }

    .mat-header .mat-score span {
        font-size: .78rem;
        color: var(--muted);
    }

    /* ---------- QA card (question + answer) ---------- */
    .qa-card {
        display: grid;
        grid-template-columns: 44px 1fr auto;
        gap: 1rem;
        align-items: start;
        padding: 1.1rem 1.25rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, .55);
        border: 1px solid var(--line);
        transition: background .15s, border-color .15s;
        margin-bottom: .75rem;
    }

    .qa-card:hover {
        background: rgba(255, 255, 255, .85);
        border-color: rgba(43, 108, 184, .25);
    }

    .qa-card.score-1 {
        border-left: 4px solid #1c9c93;
    }

    .qa-card.score-2 {
        border-left: 4px solid #e09a45;
    }

    .qa-card.score-3 {
        border-left: 4px solid #d64545;
    }

    .qa-num {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: .85rem;
        color: #fff;
    }

    .qa-num.score-1 {
        background: #1c9c93;
    }

    .qa-num.score-2 {
        background: #e09a45;
    }

    .qa-num.score-3 {
        background: #d64545;
    }

    .qa-body {
        min-width: 0;
    }

    .qa-category {
        font-size: .72rem;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .qa-question {
        font-size: .95rem;
        font-weight: 600;
        color: var(--ink);
        line-height: 1.4;
        margin-top: .2rem;
    }

    .qa-answer {
        font-size: .88rem;
        color: var(--ink);
        margin-top: .5rem;
        padding: .5rem .75rem;
        background: rgba(15, 34, 55, .04);
        border-radius: 10px;
        line-height: 1.45;
    }

    .qa-answer strong {
        color: var(--blue-d);
    }

    .qa-score-col {
        text-align: center;
        flex: none;
    }

    .qa-score-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 32px;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 800;
        color: #fff;
    }

    .qa-score-badge.score-1 {
        background: #1c9c93;
    }

    .qa-score-badge.score-2 {
        background: #e09a45;
    }

    .qa-score-badge.score-3 {
        background: #d64545;
    }

    .qa-score-label {
        font-size: .68rem;
        color: var(--muted);
        font-weight: 700;
        margin-top: .3rem;
        text-transform: uppercase;
    }

    /* ---------- Critical badge ---------- */
    .crit-badge {
        display: inline-block;
        padding: .1rem .45rem;
        border-radius: 6px;
        font-size: .65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .03em;
        background: rgba(214, 69, 69, .15);
        color: #a32424;
        margin-left: .4rem;
    }
</style>


<main class="main-content">

    <!-- Page head -->
    <div class="page-head">
        <div>
            <h1>Assessment detail</h1>
            <p>Every question with its selected answer</p>
        </div>
        <div class="head-actions">
            <a class="btn" href="admin.php?id=raw-risk"><i class="bi bi-arrow-left"></i>Back to risk assesment</a>

        </div>
    </div>



    <!-- Summary strip -->
    <section class="panel glass s12" style="margin-bottom:18px">
        <div class="panel-head">
            <div>
                <h2>Risk Assesment </h2>

            </div>
            <span class="kpi-ico red"><i class="bi bi-exclamation-triangle"></i></span>
        </div>

        <div class="risk-summary">

            <div class="risk-stat">
                <strong style="color:#003153">Product Name</strong>
                <span class="risk-stat-label"><?= $riskdet1['pname'] ?></span>

            </div>
            <div class="risk-stat">
                <strong style="color:#003153">Supplier Name</strong>
                <span class="risk-stat-label"><?= $riskdet1['supplier_name'] ?></span>

            </div>
            <div class="risk-stat">
                <strong style="color:#003153">Risk level</strong>
                <span class="pill <?= $ccl ?>"><?= $rscore ?></span>
            </div>

        </div>
    </section>

    <!-- Q&A cards -->



    <?php
    $rkqueryx = mysqli_query($scon, "SELECT * FROM `raw-assesment1` WHERE main='$rkid'");

    foreach ($rkqueryx as $rkdata) {
        $ansm = $rkdata['riskscore'];

        if ($ansm == 'Low') {
            $cclm = 'ok';
        } else if ($ansm == 'Medium') {
            $cclm = 'warn';;
        } else if ($ansm == 'High') {
            $cclm = 'danger';
        } else {
            $cclm = 'neutral';
        }


    ?>
        <section class="panel glass s12 card" style="margin-bottom:18px">



            <div class="panel-head">
                <div>
                    <h2><?= $rkdata['partname'] ?></h2>
                    <p class="sub">How each section contributed to the overall verdict</p>

                </div>
                <div class="risk-stat">

                    <span class="pill <?= $cclm ?>"><?= $ansm ?></span>
                </div>

            </div>
            <hr>
            <br><br>

            <!-- S1 -->

            <?php
            $quesr = explode('#', $rkdata['ques']);
            $optionr  = explode('#', $rkdata['ansoption']);
            $ansr = explode('#', $rkdata['ans']);




            foreach ($quesr as $qkey => $value) {
                $ans1 = $ansr[$qkey];
                $option1 = $optionr[$qkey];

                if ($ans1 == '1') {
                    $ccl = 'ok';
                    $cvalue = 'Low';
                } else if ($ans1 == '2') {
                    $ccl = 'warn';
                    $cvalue = 'Medium';
                } else if ($ans1 == '3') {
                    $ccl = 'danger';
                    $cvalue = 'High';
                } else {
                    $ccl = 'neutral';
                    $cvalue = '-';
                }
            ?>




                <div class="qa-card score-3">
                    <span class="qa-num score-3"><?= $qkey + 1; ?></span>
                    <div class="qa-body">

                        <div class="qa-question"><?= $value ?></div>
                        <div class="qa-answer"><strong>Selected:</strong> <?= $option1 ?></div>
                    </div>
                    <div class="qa-score-col">

                        <div class="pill <?= $ccl ?>"><?= $cvalue ?></div>
                    </div>
                </div>


            <?php
            }





            ?>
        </section>
    <?php
    }




    $qsd = mysqli_query($scon, "SELECT r1.* FROM `raw-assesment` as r join `raw-assesment1` as r1 on r.id = r1.main WHERE r.pid = '6' AND r.status = 'Active'AND r.type = 'Vulner' ORDER BY r.id DESC");
    $qsd1 = mysqli_fetch_array($qsd);

    $quesrv = explode('#', $qsd1['ques']);
    $optionrv  = explode('#', $qsd1['ansoption']);
    $ansrv = explode('#', $qsd1['ans']);


    $ansm = $qsd1['riskscore'];

    if ($ansm == 'Low') {
        $cclm = 'ok';
    } else if ($ansm == 'Medium') {
        $cclm = 'warn';;
    } else if ($ansm == 'High') {
        $cclm = 'danger';
    } else {
        $cclm = 'neutral';
    }



    ?>


    <section class="panel glass s12 card" style="margin-bottom:18px">



        <div class="panel-head">
            <div>
                <h2><?= $qsd1['partname'] ?></h2>
                <p class="sub">How each section contributed to the overall verdict</p>

            </div>
            <div class="risk-stat">

                <span class="pill <?= $cclm ?>"><?= $ansm ?></span>
            </div>

        </div>
        <hr>
        <br><br>

        <?php




        foreach ($quesrv as $vkey => $vvalue) {


            $ans1 = $ansrv[$vkey];
            $option1 = $optionrv[$vkey];

            if ($ans1 == '1') {
                $ccl = 'ok';
                $cvalue = 'Low';
            } else if ($ans1 == '2') {
                $ccl = 'warn';
                $cvalue = 'Medium';
            } else if ($ans1 == '3') {
                $ccl = 'danger';
                $cvalue = 'High';
            } else {
                $ccl = 'neutral';
                $cvalue = '-';
            }
        ?>




            <div class="qa-card score-3">
                <span class="qa-num score-3"><?= $vkey + 1; ?></span>
                <div class="qa-body">

                    <div class="qa-question"><?= $vvalue ?></div>
                    <div class="qa-answer"><strong>Selected:</strong> <?= $option1 ?></div>
                </div>
                <div class="qa-score-col">

                    <div class="pill <?= $ccl ?>"><?= $cvalue ?></div>
                </div>
            </div>



        <?php
        }
        ?>




</main>