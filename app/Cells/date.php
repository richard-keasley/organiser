<?php

namespace App\Cells;

class date implements \stringable {
	
private $date = null;
private $class = null;
private $colour = null;

function __construct($date, $class=null, $colour=null) {
	$this->date = $date;
	$this->class = $class;
	$this->colour = $colour;
}

function __tostring() : string  {
	$date = $this->date->format('d-M-y');
	
	$style = ["width:6em"];
	if($this->colour) {
		$style[] = "border-left:.4em solid {$this->colour}";
		$style[] = 'padding-left:.2em';
	}
	$attrs = [
		'style' => implode(';', $style)
	];
	if($this->class) $attrs['class'] = $this->class;
	
	return sprintf('<div %s>%s</div>', \stringify_attributes($attrs), $date);
}

}
