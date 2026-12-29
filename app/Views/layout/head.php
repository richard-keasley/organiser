<meta charset="UTF-8">
<meta name="description" content="Event and date organiser">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="apple-mobile-web-app-title" content="Organiser" />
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
$favicon = "app/favicon";

$links = [
[
	'href' => "app/style.css",
	'rel' => "stylesheet",
	'type' => "text/css",
],
[
	'href' => "{$favicon}/favicon-96x96.png",
	'rel' => "icon",
	'type' => "image/png",
	'sizes' => "96x96",
],
[
	'href' => "{$favicon}/favicon.svg",
	'rel' => "icon",
	'type' => "image/svg+xml",
],
[
	'href' => "{$favicon}/favicon.ico",
	'rel' => "shortcut icon",
],
[
	'href' => "{$favicon}/apple-touch-icon.png",
	'rel' => "apple-touch-icon",
	'sizes' => "180x180",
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
<style><?php
include __DIR__ . '/custom.css';
?></style>
