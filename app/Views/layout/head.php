<meta charset="UTF-8">
<meta name="description" content="Event and date organiser">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title><?php
echo (empty($this->sections['title'])) ? 
	esc($title ?? 'organiser') : 
	$this->renderSection('title') ;
?></title>
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Didact+Gothic&amp;display=swap" type="text/css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" type="text/css">
<?php
$links = [
[
	'href' => "app/style.css",
	'rel' => "stylesheet",
	'type' => "text/css",
],
[
	'href' => "favicon.ico",
	'rel' => "shortcut icon",
	'type' => "image/x-icon",
],
[
	'href' => "app/manifest.json",
	'rel' => "manifest",
]
];
foreach($links as $attrs) echo link_tag($attrs);

$links = [
[
	'src' => "app/lib/jquery-4.1.0.min.js",
],
];
foreach($links as $attrs) echo script_tag($attrs);
?>
<style>
@media screen {
	
body#body-app {
	display: grid;
	grid-template-rows: auto 1fr;
	grid-template-columns: 1fr;
	height: 100dvh;
	width: 100dvw;
	min-width: 23em;
	max-width: 75em;
	margin: 0 auto;
	overflow: hidden;
}

}
</style>
