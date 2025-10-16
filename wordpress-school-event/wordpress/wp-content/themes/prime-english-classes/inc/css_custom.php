<?php

$prime_english_classes_custom_css = "";

$prime_english_classes_primary_color = get_theme_mod('prime_english_classes_primary_color');
$prime_english_classes_second_color = get_theme_mod('prime_english_classes_second_color');

/*------------------ Primary Global Color -----------*/

if ($prime_english_classes_primary_color) {
  $prime_english_classes_custom_css .= ':root {';
  $prime_english_classes_custom_css .= '--primary-color: ' . esc_attr($prime_english_classes_primary_color) . ' !important;';
  $prime_english_classes_custom_css .= '} ';
}

/*------------------ Secondary Global Color -----------*/

if ($prime_english_classes_second_color) {
  $prime_english_classes_custom_css .= ':root {';
  $prime_english_classes_custom_css .= '--secondary-color: ' . esc_attr($prime_english_classes_second_color) . ' !important;';
  $prime_english_classes_custom_css .= '} ';
}

/*-------------------- Scroll Top Alignment-------------------*/

$prime_english_classes_scroll_top_alignment = get_theme_mod( 'prime_english_classes_scroll_top_alignment','right-align');

if($prime_english_classes_scroll_top_alignment == 'right-align'){
$prime_english_classes_custom_css .='#button{';
	$prime_english_classes_custom_css .='right: 5%;';
$prime_english_classes_custom_css .='}';
}else if($prime_english_classes_scroll_top_alignment == 'center-align'){
$prime_english_classes_custom_css .='#button{';
	$prime_english_classes_custom_css .='right:0; left:0; margin: 0 auto;';
$prime_english_classes_custom_css .='}';
}else if($prime_english_classes_scroll_top_alignment == 'left-align'){
$prime_english_classes_custom_css .='#button{';
	$prime_english_classes_custom_css .='left: 5%;';
$prime_english_classes_custom_css .='}';
}

/*-------------------- Archive Page Pagination Alignment-------------------*/

$prime_english_classes_archive_pagination_alignment = get_theme_mod( 'prime_english_classes_archive_pagination_alignment','left-align');

if($prime_english_classes_archive_pagination_alignment == 'right-align'){
$prime_english_classes_custom_css .='.pagination{';
	$prime_english_classes_custom_css .='justify-content: end;';
$prime_english_classes_custom_css .='}';
}else if($prime_english_classes_archive_pagination_alignment == 'center-align'){
$prime_english_classes_custom_css .='.pagination{';
	$prime_english_classes_custom_css .='justify-content: center;';
$prime_english_classes_custom_css .='}';
}else if($prime_english_classes_archive_pagination_alignment == 'left-align'){
$prime_english_classes_custom_css .='.pagination{';
	$prime_english_classes_custom_css .='justify-content: start;';
$prime_english_classes_custom_css .='}';
}

/*-------------------- Scroll Top Responsive-------------------*/

$prime_english_classes_resp_scroll_top = get_theme_mod( 'prime_english_classes_resp_scroll_top',true);
if($prime_english_classes_resp_scroll_top == true && get_theme_mod( 'prime_english_classes_scroll_to_top',true) != true){
	$prime_english_classes_custom_css .='#button.show{';
		$prime_english_classes_custom_css .='visibility:hidden !important;';
	$prime_english_classes_custom_css .='} ';
}
if($prime_english_classes_resp_scroll_top == true){
	$prime_english_classes_custom_css .='@media screen and (max-width:575px) {';
	$prime_english_classes_custom_css .='#button.show{';
		$prime_english_classes_custom_css .='visibility:visible !important;';
	$prime_english_classes_custom_css .='} }';
}else if($prime_english_classes_resp_scroll_top == false){
	$prime_english_classes_custom_css .='@media screen and (max-width:575px){';
	$prime_english_classes_custom_css .='#button.show{';
		$prime_english_classes_custom_css .='visibility:hidden !important;';
	$prime_english_classes_custom_css .='} }';
}

/*-------------------- Preloader Responsive-------------------*/

	$prime_english_classes_resp_loader = get_theme_mod('prime_english_classes_resp_loader',false);
	if($prime_english_classes_resp_loader == true && get_theme_mod('prime_english_classes_header_preloader',false) == false){
		$prime_english_classes_custom_css .='@media screen and (min-width:575px){
			.preloader{';
			$prime_english_classes_custom_css .='display:none !important;';
		$prime_english_classes_custom_css .='} }';
	}

	if($prime_english_classes_resp_loader == false){
		$prime_english_classes_custom_css .='@media screen and (max-width:575px){
			.preloader{';
			$prime_english_classes_custom_css .='display:none !important;';
		$prime_english_classes_custom_css .='} }';
	}

// Scroll to top button shape 

$prime_english_classes_scroll_border_radius = get_theme_mod( 'prime_english_classes_scroll_to_top_radius','curved-box');
if($prime_english_classes_scroll_border_radius == 'box'){
	$prime_english_classes_custom_css .='#button{';
		$prime_english_classes_custom_css .='border-radius: 0px;';
	$prime_english_classes_custom_css .='}';
}else if($prime_english_classes_scroll_border_radius == 'curved-box'){
	$prime_english_classes_custom_css .='#button{';
		$prime_english_classes_custom_css .='border-radius: 4px;';
	$prime_english_classes_custom_css .='}';
}
else if($prime_english_classes_scroll_border_radius == 'circle'){
	$prime_english_classes_custom_css .='#button{';
		$prime_english_classes_custom_css .='border-radius: 50%;';
	$prime_english_classes_custom_css .='}';
}

// Footer Background Image Attachment 

$prime_english_classes_footer_attachment = get_theme_mod( 'prime_english_classes_background_attachment','scroll');
if($prime_english_classes_footer_attachment == 'fixed'){
	$prime_english_classes_custom_css .='.site-footer{';
		$prime_english_classes_custom_css .='background-attachment: fixed;';
	$prime_english_classes_custom_css .='}';
}elseif ($prime_english_classes_footer_attachment == 'scroll'){
	$prime_english_classes_custom_css .='.site-footer{';
		$prime_english_classes_custom_css .='background-attachment: scroll;';
	$prime_english_classes_custom_css .='}';
}

// Menu Hover Style	

$prime_english_classes_menus_item = get_theme_mod( 'prime_english_classes_menus_style','None');
if($prime_english_classes_menus_item == 'None'){
	$prime_english_classes_custom_css .='#site-navigation .menu ul li a:hover, .main-navigation .menu li a:hover{';
		$prime_english_classes_custom_css .='';
	$prime_english_classes_custom_css .='}';
}else if($prime_english_classes_menus_item == 'Zoom In'){
	$prime_english_classes_custom_css .='#site-navigation .menu ul li a:hover, .main-navigation .menu li a:hover{';
	$prime_english_classes_custom_css .= 'transition: all 0.3s ease-in-out !important; transform: scale(1.2) !important;';
	$prime_english_classes_custom_css .= '}';
	
	$prime_english_classes_custom_css .= '.main-navigation ul ul li a:hover {';
	$prime_english_classes_custom_css .= 'margin-left: 20px;';
	$prime_english_classes_custom_css .= '}';
}	