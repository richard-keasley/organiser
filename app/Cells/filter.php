<?php

namespace App\Cells;

class filter implements \stringable {
	
private $target = 'search';
	
function __construct($target='search') {
	$this->target = $target;
}

function __tostring() : string  {
ob_start(); ?>
<div class="input-group my-1" style="max-width:18em"><?php
$attrs = [
	'type' => "text",
	'class' => "form-control",
	'placeholder' => "search",
	'onKeyup' => "apilib.showfilter(this, '{$this->target}');",
];
echo form_input($attrs);
?><span class="input-group-text"><i class="bi bi-search"></i></span>
</div>
<?php return ob_get_clean();
}

}
