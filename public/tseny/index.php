<?php
require __DIR__ . '/../../app/bootstrap.php';
$page = 'price';
$current = 'price';
include __DIR__ . '/../../app/partials/head.php';

$packs = packs();
?>
<main id="top">
<section class="sec">
  <div class="wrap">
    <div class="shead">
      <h1 class="disp h2"><?= t('price.t1') ?></h1>
      <p class="lb"><?= t('price.t2') ?></p>
    </div>
    <p class="sub"><?= t('price.t3') ?></p>

    <div class="plist" style="margin-top:clamp(30px,4vw,54px)">
      <?php foreach ($packs as $p): ?>
      <div class="pr">
        <?php /* h2: пакеты стоят сразу под h1 — h3 давал пропуск уровня */ ?>
        <h2><?= e($p[1]) ?></h2>
        <p><?= e($p[4]) ?></p>
        <span class="amt"><?= e($p[2]) ?><small><?= e($p[3]) ?></small></span>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="steps" style="margin-top:clamp(40px,5vw,68px)">
      <?php foreach ($packs as $p): ?>
      <div class="st">
        <h3><?= e($p[1]) ?></h3>
        <p><?= e($p[5]) ?></p>
        <?php if ($p[6]): ?><p style="margin-top:10px;color:var(--dim)"><?= t('price.missing') ?> <?= e($p[6]) ?></p><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="about" style="margin-top:clamp(44px,5vw,72px)">
      <div>
        <h2 class="disp" style="font-size:clamp(1.4rem,2.6vw,1.9rem);margin-bottom:16px"><?= t('price.t4') ?></h2>
        <ul class="plain">
          <li><?= t('price.t5') ?></li>
          <li><?= t('price.t6') ?></li>
          <li><?= t('price.t7') ?></li>
          <li><?= t('price.t8') ?></li>
        </ul>
      </div>
      <div>
        <h2 class="disp" style="font-size:clamp(1.4rem,2.6vw,1.9rem);margin-bottom:16px"><?= t('price.t9') ?></h2>
        <ul class="plain">
          <li><?= t('price.t10') ?><?php if (s('price_renewal') !== ''): ?> <span class="note"><?= e(s('price_renewal')) ?></span><?php endif; ?></li>
          <li><?= t('price.t11') ?><?php if (s('price_support') !== ''): ?> <span class="note"><?= e(s('price_support')) ?></span><?php endif; ?></li>
          <li><?= t('price.t12') ?><?php if (s('price_promo') !== ''): ?> <span class="note"><?= e(s('price_promo')) ?></span><?php endif; ?></li>
          <li><?= t('price.t13') ?></li>
          <li><?= t('price.t14') ?><?php if (s('price_design') !== ''): ?> <span class="note"><?= e(s('price_design')) ?></span><?php endif; ?></li>
        </ul>
      </div>
    </div>

    <div style="margin-top:clamp(40px,5vw,68px)">
      <h2 class="disp" style="font-size:clamp(1.4rem,2.6vw,1.9rem);margin-bottom:16px"><?= t('price.t15') ?></h2>
      <p class="sub"><?= t('price.t16') ?></p>
      <p class="sub" style="margin-top:12px"><?= t('price.usd') ?></p>
      <?php if (s('payment_methods') !== ''): ?>
      <p class="note" style="margin-top:14px"><?= e(s('payment_methods')) ?></p>
      <?php endif; ?>
    </div>

    <div class="faq" style="margin-top:clamp(40px,5vw,68px)">
      <details open><summary><?= t('price.t17') ?></summary>
        <p><?= t('price.t18') ?></p></details>
      <details><summary><?= t('price.t19') ?></summary>
        <p><?= t('price.t20') ?></p></details>
      <details><summary><?= t('price.t21') ?></summary>
        <p><?= t('price.t22') ?></p></details>
      <details><summary><?= t('price.t23') ?></summary>
        <p><?= t('price.t24') ?></p></details>
    </div>

    <div style="margin-top:clamp(44px,5vw,72px);padding-top:clamp(24px,3vw,36px);border-top:1px solid var(--line)">
      <h2 class="disp h2"><?= t('price.t25') ?></h2>
      <p class="sub" style="margin-top:16px"><?= t('price.t26') ?></p>
      <p style="margin-top:22px"><a class="btn" href="<?= u('/kontakty/') . '#zayavka' ?>"><?= t('price.t27') ?></a></p>
    </div>
  </div>
</section>
</main>
<?php include __DIR__ . '/../../app/partials/foot.php'; ?>
