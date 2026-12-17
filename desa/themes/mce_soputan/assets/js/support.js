
$(window).bind('scroll', function () {
	if ($(window).scrollTop() > 150) {
		$('.mainmenu').addClass('fixed');
	} else {
		$('.mainmenu').removeClass('fixed');
	}
});
$(window).bind('scroll', function () {
	if ($(window).scrollTop() > 150) {
		$('.header-top').addClass('noborder');
	} else {
		$('.header-top').removeClass('noborder');
	}
});

jQuery( document ).ready(function( $ ) {
});
$(function(){
'use strict';
$('html').removeClass('no-js').addClass('js');
function setActiveStyleSheet(title) {
var i, a;
for(i=0; (a = document.getElementsByTagName('link')[i]); i++) {
if(a.getAttribute('rel').indexOf('style') != -1
&& a.getAttribute('title')
&& a.getAttribute('rel').indexOf('alt') != -1 ){
a.disabled = true;
if(a.getAttribute('title') == title) a.disabled = false;
}
}
}
if( typeof Storage != 'undefined' ){
	var dashboardColor = window.__MCE_DASHBOARD_COLOR || '';
	var savedDashboard = window.localStorage.getItem('mce_dashboard_color');
	if (dashboardColor && savedDashboard !== dashboardColor) {
		window.localStorage.setItem('mce_dashboard_color', dashboardColor);
		window.localStorage.removeItem('color');
	}
	if (dashboardColor.indexOf('custom:') !== 0) {
		var color = window.localStorage.getItem('color');
		if(color != null ){
			setActiveStyleSheet( color );
			$('.colors > a[data-val='+color+']').addClass('active');
		}
	}
}
$('.colors > a').on('click', function(e){
	e.preventDefault();
	if ((window.__MCE_DASHBOARD_COLOR || '').indexOf('custom:') === 0) return;
	var color = $(this).data('val');
	setActiveStyleSheet(color);
	$('.colors > a.active').removeClass('active');
	$(this).addClass('active');
	if( typeof Storage != 'undefined' ){
		window.localStorage.setItem('color', color);
	}
});
});