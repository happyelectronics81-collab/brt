<?php
/** @var array<int,array{type:string,message:string}> $_flashes */
$_flashes = $_flashes ?? [];
if (empty($_flashes)) {
    return;
}
$map = [
    'success' => ['bg-success-soft', 'fa-circle-check'],
    'danger'  => ['bg-danger-soft',  'fa-circle-exclamation'],
    'warning' => ['bg-warning-soft', 'fa-triangle-exclamation'],
    'info'    => ['bg-info-soft',    'fa-circle-info'],
];
?>
<div class="oh-flash-stack">
  <?php foreach ($_flashes as $f): ?>
    <?php $cfg = $map[$f['type']] ?? $map['info']; ?>
    <div class="oh-flash oh-card p-3 d-flex align-items-start gap-2 oh-fade">
      <span class="oh-pill <?= $cfg[0] ?>"><i class="fas <?= $cfg[1] ?>"></i></span>
      <div class="small flex-grow-1"><?= e($f['message']) ?></div>
      <button type="button" class="btn-close ms-1" onclick="this.parentElement.remove()"></button>
    </div>
  <?php endforeach; ?>
</div>
