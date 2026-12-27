<div class="d-grid gap-1" style="grid-template-columns: auto 1fr 2em;"><?php

$now = (new \datetime)->format('Y-m-d');
$events = model('Events')
	->where('`RemDate` IS NOT NULl')
	->where("`RemDate` < '{$now}'")
	->orderBy('RemDate')
	->limit(20)
	->findAll();

$evtype_opts = [];
foreach(model('EventTypes')->options() as $val=>$label) {
	$evtype_opts[$val] = "[{$label}]";
}

$des_format = '<div class="text-truncate">%s</div>';

foreach($events as $event) {
	
	$date = $event->EvDate ? $event->EvDate : $event->RemDate;
	$class = $event->EvDate ? '' : 'fst-italic';
	echo new \App\Cells\date($date, $class, $event->colour);

	$href = "/view/{$event->person->HouseID}";
	$label = $event->EvDes ? 
		$event->EvDes : 
		$evtype_opts[$event->EvTypeID] ?? "??";
	echo sprintf($des_format, anchor($href, $label));

	echo $event->getRembtn('reminders');
	
}
?></div>
