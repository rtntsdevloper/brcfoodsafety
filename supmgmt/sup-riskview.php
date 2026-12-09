<?php
$sid = $_GET['sid'];
$sp = $_GET['sp'];

if($sp = 'rm'){
    $spx ='sup-risk';
}else{
     $spx ='sup-risk1';
}
$riskdet = mysqli_query($scon, "SELECT `name`,`suptype`, `risk` FROM `suppliers` WHERE id='$sid';");
$riskdet1 = mysqli_fetch_array($riskdet);
$rscore = $riskdet1['risk'];

if ($rscore == 'High')        $ccl = 'danger';
else if ($rscore == 'Medium') $ccl = 'warn';
else if ($rscore == 'Low')    $ccl = 'ok';
else                          $ccl = 'neutral';
?>
<style>
    /* ========== Page shell ========== */
    .main-content {
        padding: 28px;
        background: #f7f5fb;
        min-height: 100vh;
        
    }

    /* ========== Page head ========== */
    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 14px;
    }

    .page-head h1 {
        font-size: 1.55rem;
        font-weight: 700;
        color: #2a1a4a;
        margin: 0 0 4px;
        letter-spacing: -0.4px;
    }

    .page-head p {
        color: #7a6a95;
        margin: 0;
        font-size: .9rem;
    }

    .page-head .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 50px;
        background: #fff;
        color: #663399;
        border: 2px solid #663399;
        font-weight: 600;
        font-size: .88rem;
        text-decoration: none;
        transition: all .25s ease;
    }

    .page-head .btn:hover {
        background: #663399;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 51, 153, .3);
    }

    /* ========== Summary card ========== */
    .summary-card {
        background: linear-gradient(135deg, #ffffff 0%, #faf7ff 100%);
        border-radius: 18px;
        padding: 26px 30px;
        box-shadow: 0 6px 24px rgba(60, 40, 100, .07);
        margin-bottom: 24px;
        border: 1px solid #f0eaf9;
        position: relative;
        overflow: hidden;
    }

    .summary-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(180deg, #663399, #8e5bd0);
    }

    .summary-card h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #2a1a4a;
        margin: 0 0 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .summary-card h2 i {
        color: #663399;
        font-size: 1.2rem;
    }

    .risk-summary {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
    }

    .risk-stat {
        padding: 16px 20px;
        background: #fff;
        border-radius: 12px;
        border: 1px solid #efe6fa;
        transition: all .2s;
    }

    .risk-stat:hover {
        border-color: #c9aae8;
        box-shadow: 0 4px 14px rgba(102, 51, 153, .1);
    }

    .risk-stat strong {
        display: block;
        font-size: .76rem;
        text-transform: uppercase;
        letter-spacing: .8px;
        color: #8a7aad;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .risk-stat-label {
        font-size: 1.02rem;
        font-weight: 600;
        color: #2a1a4a;
    }

    /* ========== Pills ========== */
    .pill {
        display: inline-block;
        padding: 5px 16px;
        border-radius: 50px;
        font-size: .82rem;
        font-weight: 600;
        letter-spacing: .3px;
    }

    .pill.ok      { background: #d9f6e4; color: #0e7a44; }
    .pill.warn    { background: #fff2d6; color: #9a6700; }
    .pill.danger  { background: #ffe0e4; color: #b00020; }
    .pill.neutral { background: #ece6f5; color: #663399; }

    /* ========== Section card ========== */
    .section-card {
        background: #fff;
        border-radius: 18px;
        padding: 28px 30px;
        box-shadow: 0 6px 24px rgba(60, 40, 100, .07);
        border: 1px solid #f0eaf9;
    }

    .section-card .section-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #2a1a4a;
        margin: 0 0 6px;
        padding-bottom: 14px;
        border-bottom: 2px solid #f0eaf9;
    }

    /* ========== Q&A cards ========== */
    .qa-card {
        display: flex;
        gap: 18px;
        align-items: flex-start;
        padding: 20px 22px;
        background: #faf9fd;
        border-radius: 14px;
        border-left: 4px solid #663399;
        margin-top: 16px;
        transition: all .2s;
    }

    .qa-card:hover {
        background: #fff;
        box-shadow: 0 6px 20px rgba(102, 51, 153, .08);
    }

    .qa-card.score-1 { border-left-color: #0e7a44; }
    .qa-card.score-2 { border-left-color: #e5a500; }
    .qa-card.score-3 { border-left-color: #b00020; }

    .qa-num {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #663399;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: .95rem;
        box-shadow: 0 4px 10px rgba(102, 51, 153, .25);
    }

    .qa-num.score-1 { background: #0e7a44; box-shadow: 0 4px 10px rgba(14, 122, 68, .25); }
    .qa-num.score-2 { background: #e5a500; box-shadow: 0 4px 10px rgba(229, 165, 0, .25); }
    .qa-num.score-3 { background: #b00020; box-shadow: 0 4px 10px rgba(176, 0, 32, .25); }

    .qa-body {
        flex: 1;
        min-width: 0;
    }

    .qa-question {
        font-weight: 600;
        color: #2a1a4a;
        font-size: .97rem;
        margin-bottom: 8px;
        line-height: 1.45;
    }

    .qa-answer {
        color: #5a4a7a;
        font-size: .9rem;
        line-height: 1.55;
    }

    .qa-answer strong {
        color: #663399;
        font-weight: 600;
        margin-right: 4px;
    }

    .qa-score-col {
        flex-shrink: 0;
        align-self: center;
    }

    /* ========== Summary block ========== */
    .summary-block {
        margin-top: 26px;
        padding: 22px 24px;
        background: linear-gradient(135deg, #faf7ff, #f0e8fb);
        border-radius: 14px;
        border: 1px solid #e6dcf3;
    }

    .summary-block h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #2a1a4a;
        margin: 0 0 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .summary-block h4 i {
        color: #663399;
    }

    .summary-block p {
        color: #4a3a6a;
        font-size: .92rem;
        line-height: 1.65;
        margin: 0;
    }

    /* ========== Empty state ========== */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #8a7aad;
        font-size: .92rem;
    }

    /* ========== Mobile ========== */
    @media (max-width: 767px) {
        .main-content { padding: 16px; }
        .summary-card, .section-card { padding: 20px; border-radius: 14px; }
        .qa-card { padding: 16px; gap: 12px; }
        .page-head h1 { font-size: 1.3rem; }
        .risk-summary { grid-template-columns: 1fr; }
    }
</style>

<main class="main-content">

    <!-- Page head -->
    <div class="page-head">
        <div>
            <h1>Assessment Detail</h1>
            <p>Every question with its selected answer</p>
        </div>
        <a class="btn" href="admin.php?id=<?= $spx ?>">
            <i class="bi bi-arrow-left"></i> Back to Risk Assessment
        </a>
    </div>

    <!-- Summary strip -->
    <section class="summary-card">
        <h2><i class="bi bi-exclamation-triangle-fill"></i> Risk Assessment Summary</h2>
        <div class="risk-summary">
            <div class="risk-stat">
                <strong>Supplier Name</strong>
                <span class="risk-stat-label"><?= $riskdet1['name'] ?></span>
            </div>
            <div class="risk-stat">
                <strong>Supplier Type</strong>
                <span class="risk-stat-label"><?= $riskdet1['suptype'] ?></span>
            </div>
            <div class="risk-stat">
                <strong>Risk Level</strong>
                <span class="pill <?= $ccl ?>"><?= $rscore ?></span>
            </div>
        </div>
    </section>

    <!-- Q&A Section -->
    <?php
    $rkqueryx = mysqli_query($scon, "SELECT * FROM `suprisk_record` WHERE supid='$sid' AND status='Active'");
    $rkdata = mysqli_fetch_array($rkqueryx);
    ?>

    <section class="section-card">
        <h3 class="section-title">Supplier Risk Assessment</h3>

        <?php if (!empty($rkdata['question'])): ?>
            <?php
            $delimeter = '|#|';
            $question  = explode($delimeter, $rkdata['question']);
            $optionr   = explode($delimeter, $rkdata['optionx']);
            $ansr      = explode(';', $rkdata['riskans']);

            foreach ($question as $qkey => $value) {
                $ans1    = $ansr[$qkey]    ?? '';
                $option1 = $optionr[$qkey] ?? '';

                if ($ans1 == '1')       { $ccl = 'ok';      $cvalue = 'Low';    $score = 1; }
                else if ($ans1 == '2')  { $ccl = 'warn';    $cvalue = 'Medium'; $score = 2; }
                else if ($ans1 == '3')  { $ccl = 'danger';  $cvalue = 'High';   $score = 3; }
                else                    { $ccl = 'neutral'; $cvalue = '—';      $score = 0; }
            ?>
                <div class="qa-card score-<?= $score ?>">
                    <span class="qa-num score-<?= $score ?>"><?= $qkey + 1 ?></span>
                    <div class="qa-body">
                        <div class="qa-question"><?= $value ?></div>
                        <div class="qa-answer"><strong>Selected:</strong> <?= $option1 ?></div>
                    </div>
                    <div class="qa-score-col">
                        <div class="pill <?= $ccl ?>"><?= $cvalue ?></div>
                    </div>
                </div>
            <?php } ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.5"></i>
                No assessment data found for this supplier.
            </div>
        <?php endif; ?>

        <?php if (!empty($rkdata['summary'])): ?>
            <div class="summary-block">
                <h4><i class="bi bi-clipboard-check"></i> Risk Summary</h4>
                <p><?= $rkdata['summary'] ?></p>
            </div>
        <?php endif; ?>
    </section>

</main>