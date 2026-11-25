<?php $this->extend('layout');

$this->section('main'); ?>
<div class="row">

<section class="col-md-auto"><div class="sticky-top">

<div id="reminders-container" class="my-1"><?php
echo $this->include('events/reminders');
?></div>

<?php 
echo new \App\Cells\filter('#house-list li');
?>

<?php echo form_open(); ?>
<div class="row my-1">
<div class="col-auto"><?php
$attrs = [
	'class' => "form-control",
	'placeholder' => "new house",
];
echo new \App\Cells\input('newhouse', '', $attrs);
?></div>
<div class="col-auto"><?php
$attrs = [
	'class' => "btn btn-sm btn-success",
	'title' => "add new house",
	'type' => "submit"
];
$label = '<i class="bi bi-plus"></i>';
echo form_button($attrs, $label);
?></div>
</div>
<?php echo form_close(); ?>

</div></section>

<section class="col-md-auto">

<div>
<ul id="house-list" class="nav flex-column overflow-hidden"><?php
$format = '<li class="nav-item text-nowrap">%s</li>';
$attrs = ['class' => "nav-link"];
foreach($houses as $house) {
	$href = "view/{$house->HouseID}";
	$label = (string) ($house->HouseTitle ?? $house->HouseID);
	printf($format, anchor($href, $label, $attrs));
}
?></ul>
</div>
</section>

</div>
<?php $this->endSection();
