<?php

$f_dot = '<i title="%s" class="bi bi-circle-fill" style="color:%s"></i>';
$f_date = '<div title="%s" class="%s" style="width:5em;text-align:center;">%s</div>';
$f_description = '<span title="%s" class="%s">%s</span>';
$f_dt = 'd-M-y';

$tbody = [];
foreach($house->events as $event) {
	$title = $event->type['EvTypeDes'];
	
	$description = $event->EvDes;
	$annual = $event->type['EvTypeFreq']===\App\Models\EventTypes::YEAR;
	if($annual) $description .= " ({$event->EvDate0->age})";
	
	$class = '';
	if($event->EvDate) {
		$date = $event->EvDate->format($f_dt); 
		if($event->due) {
			$description .= '&nbsp;&nbsp;&nbsp;' . $event->getRembtn('house');
			$class = 'fw-bold';
		}
	}
	else {
		$class = 'text-muted';
		$date = $event->EvDate0->format($f_dt);
	}
	
	$tbody[] = [
		sprintf($f_dot, $title, $event->colour),
		sprintf($f_date, $title, $class, $date),
		sprintf($f_description, $title, $class, $description),
	];
}

if($tbody) {
	$table = new \App\Cells\Table('list');
	$table->autoHeading = false;
	echo $table->generate($tbody);
}
