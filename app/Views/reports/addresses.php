<?php $this->extend('layout');

$this->section('main');

$houses = []; $orderby = [];
foreach($groups as $group) {
	$grp_houses = model('Houses')->ingroup($group['GroupID']);
	foreach($grp_houses as $house) {
		$id = $house->HouseID;
		$houses[$id] = $house;
		$orderby[$id] = $house->HouseTitle;
	}
}
array_multisort($orderby, $houses);

$ico_format = '<i class="bi bi-%s"></i>';
foreach($houses as $house) { 
	$tbody = [];
	foreach($house->contacts as $contact) {
		$tbody[] = [
			sprintf($ico_format, $contact->type['icon']),
			$contact->ConDes ? $contact->ConDes : '<em>home</em>',
			$contact->link,
		];
	}
	
	if($tbody) {
		echo '<section class="my-3">';
		echo "<h4>{$house->HouseTitle}</h4>";
		
		echo '<div class="d-grid gap-2" style="grid-template-columns:auto auto auto;justify-content: start;">';
		$format = '<div>%s</div>';
		foreach($tbody as $row) {
			foreach($row as $cell) printf($format, $cell);
		}
		echo '</div>';
		
		echo '</section>';
	}
}

$this->endSection();
