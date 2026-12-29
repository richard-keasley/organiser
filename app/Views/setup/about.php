<?php $this->extend('layout');

$this->section('main'); ?>
<ul class="list list-unstyled"><?php

$db = db_connect();
$sysinfo = [
    'CI version'   => \CodeIgniter\CodeIgniter::CI_VERSION,
    'environment'  => ENVIRONMENT,
    'PHP version'  => PHP_VERSION,
    'DB platform'  => $db->getPlatform(),
    'DB version'   => $db->getVersion(),
    'Server OS'    => PHP_OS_FAMILY,
    'Server software'  => filter_input(INPUT_SERVER, 'SERVER_SOFTWARE') ?? 'Unknown',
    'Memory usage' => round(memory_get_usage(true) / 1048576, 2) . ' MB',
];

$format = '<li><strong>%s:</strong> %s</li>';
foreach($sysinfo as $label => $value) {
    printf($format, $label, $value);
}

?></ul>

<div class="border bg-body-tertiary p-1 mt-2"> 
<div>Written by <a href="https://base-camp.uk/richard">Richard Keasley</a>.</div>
<div>Updated: 28 December 2026</div>
</div>
<?php 
$this->endSection();
