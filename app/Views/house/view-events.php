<?php

$f_dot = '<i title="%s" class="bi bi-circle-fill" style="color:%s"></i>';
$f_date = '<div title="%s" class="%s">%s</div>';
$f_description = '<div title="%s" class="%s overflow-hidden" style="max-height:3em">%s</div>';
$f_dt = 'd-M-y';

$tbody = [];
foreach($house->events as $event) {
	$title = $event->type['EvTypeDes'];
	
	$description = $event->EvDes;
	$annual = $event->type['EvTypeFreq']===\App\Models\EventTypes::YEAR;
	if($annual) $description .= " ({$event->EvDate0->age})";
		
	$class = '';
	$btn = '';
	if($event->EvDate) {
		$date = $event->EvDate->format($f_dt); 
		if($event->due) {
			$btn = $event->getRembtn('house');
			$class = 'fw-bold';
		}
	}
	else {
		$class = 'text-muted';
		$date = $event->EvDate0->format($f_dt);
	}
	$description = sprintf($f_description, $title, $class, $description);
	
	if($btn) {
		$description = sprintf('<div class="d-flex gap-1 align-items-start">%s%s</div>', $description, $btn);
	}
		
	$tbody[] = [
		[
			'style' => "width:2em",
			'data' => sprintf($f_dot, $title, $event->colour),
		],
		[
			'style' => "width:6em",
			'data' => sprintf($f_date, $title, $class, $date),
		],
		$description,
	];
}

if($tbody) {
	$table = new \App\Cells\Table('list');
	$table->autoHeading = false;
	echo $table->generate($tbody);
}
