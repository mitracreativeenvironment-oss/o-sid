
<div id="navbar">
	<ul class="nav navbar-nav">
		<li class="desktop-only">
		<a class="forhome lflex" href="{{ site_url() }}" style="border-color:transparent!important;">
			<div class="iconhome cflex"><svg viewBox="0 0 24 24"><path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg></div>Home
		</a>
		</li>
		{!! createDropdownMenu(menu_tema()) !!}
	</ul>
</div>