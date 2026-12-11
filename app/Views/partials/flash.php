<?php if ($msg = session()->getFlashdata('message')): ?>
    <div class="alert alert-ok" role="status"><?= esc($msg) ?></div>
<?php endif ?>
<?php if ($err = session()->getFlashdata('error')): ?>
    <div class="alert alert-err" role="alert"><?= esc($err) ?></div>
<?php endif ?>
<?php if ($errs = session()->getFlashdata('errors')): ?>
    <div class="alert alert-err" role="alert"><ul><?php foreach ((array) $errs as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div>
<?php endif ?>
