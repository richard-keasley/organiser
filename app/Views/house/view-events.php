<div class="d-grid gap-1" style="grid-template-columns:auto 1fr"><?php

$f_description = '<div title="%s" class="%s overflow-hidden" style="max-height:3em">%s</div>';

$tbody = [];
foreach($house->events as $event) {
	$title = $event->type['EvTypeDes'];
	
	$description = esc($event->EvDes);
	if($event->EvDate0) {
		$annual = $event->type['EvTypeFreq']===\App\Models\EventTypes::YEAR;
		if($annual) $description .= " ({$event->EvDate0->age})";
	}
		
	$class = '';
	$btn = '';
	if($event->EvDate) {
		$date = $event->EvDate; 
		if($event->due) {
			$btn = $event->getRembtn('house');
			$class = 'fw-bold';
		}
	}
	else {
		$class = 'text-muted';
		$date = $event->EvDate0;
	}
	$description = sprintf($f_description, $title, $class, $description);
	
	if($btn) {
		$description = sprintf('<div class="d-flex gap-1 align-items-start">%s%s</div>', $description, $btn);
	}
	
	echo new \App\Cells\date($date, $class, $event->colour);
	echo $description;
	
}

?></div>
