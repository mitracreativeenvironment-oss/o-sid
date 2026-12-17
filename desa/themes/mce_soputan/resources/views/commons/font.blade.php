
<style>
    @font-face {
        font-family: 'Poppins-Regular';
        font-style: normal;
        font-weight: normal;
        src: local('Poppins-Regular'), url("{{ base_url(theme_path() . '/assets/fonts/Poppins-Regular.woff') }}") format('woff');
    }
	@font-face {
        font-family: 'Poppins-Medium';
        font-style: normal;
        font-weight: normal;
        src: local('Poppins-Medium'), url("{{ base_url(theme_path() . '/assets/fonts/Poppins-Medium.woff') }}") format('woff');
    }
	@font-face {
        font-family: 'Raleway-Regular';
        font-style: normal;
        font-weight: normal;
        src: local('Raleway-Regular'), url("{{ base_url(theme_path() . '/assets/fonts/Raleway-Regular.woff') }}") format('woff');
    }
	@font-face {
        font-family: 'Raleway-Bold';
        font-style: normal;
        font-weight: normal;
        src: local('Raleway-Bold'), url("{{ base_url(theme_path() . '/assets/fonts/Raleway-Bold.woff') }}") format('woff');
    }
</style>

@if (theme_config('fontcustom') == 'poppins')
	<style>
		body{font-family: 'Poppins-Regular', Arial !important;}
		.titleslide h2, .head-module h1, .headmodule h1, .content-title h1, .head-organisation h1, .pagehead-title h1, .headcontent h1, .head-module-small h1, .latest-title h2, .headline-title h2, .leader-title h2{font-family: 'Poppins-Medium', Arial !important;}
	</style>
@elseif (theme_config('fontcustom') == 'raleway')
	<style>
		body{font-family: 'Raleway-Regular', Arial !important;}
		.titleslide h2, .head-module h1, .headmodule h1, .content-title h1, .head-organisation h1, .pagehead-title h1, .headcontent h1, .head-module-small h1, .latest-title h2, .headline-title h2, .leader-title h2{font-family: 'Raleway-Bold', Arial !important;}
	</style>
@elseif (theme_config('fontcustom') == 'arial')
	<style>
		body, .titleslide h2, .head-module h1, .headmodule h1, .content-title h1, .head-organisation h1, .pagehead-title h1, .headcontent h1, .head-module-small h1, .latest-title h2, .headline-title h2, .leader-title h2{font-family: Arial, sans-serif !important;}
	</style>
@else
	<style>
		body, .titleslide h2, .head-module h1, .headmodule h1, .content-title h1, .head-organisation h1, .pagehead-title h1, .headcontent h1, .head-module-small h1, .latest-title h2, .headline-title h2, .leader-title h2{font-family: Arial, sans-serif !important;}
	</style>
@endif	