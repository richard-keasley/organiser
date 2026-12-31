<?php

namespace App\Cells;

class reload implements \stringable {

function __tostring() : string  {
	ob_start();
	$label = '<i class="bi bi-arrow-clockwise"></i>';
	$attrs = [
		'class' => "btn btn-outline-primary",
		'title' => "reload",
		'onClick' => "window.location.href = window.location.href;",
	];
	echo form_button($attrs, $label);
	return ob_get_clean();
}

}
