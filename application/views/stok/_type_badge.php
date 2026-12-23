<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$map = array(
  'masuk'   => array('Masuk', 'bg-gradient-success'),
  'keluar'  => array('Keluar', 'bg-gradient-danger'),
  'koreksi' => array('Koreksi', 'bg-gradient-secondary'),
);
$b = isset($map[$type]) ? $map[$type] : array(ucfirst($type), 'bg-gradient-secondary');
?>
<span class="badge badge-sm <?= $b[1] ?>"><?= $b[0] ?></span>
