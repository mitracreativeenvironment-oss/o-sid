

<textarea id="printing-css" style="display:none;">
body{font-family:Arial;color:#000;font-size:16px;width:100%; !important;}.toprint{display:block !important;}.no-print{display:none !important;line-height:1.2;}
.cflex{display:flex !important;justify-content: center;align-items: center;}
.lflex{display:flex !important;justify-content: left;align-items: center;}
.rflex{display:flex !important;justify-content:right;align-items: center;}
.no-print{display:none!important;}
h1, h2, h3, h4, h5, h6, p{margin:5px 0;padding:0;line-height:1.3;color:#000;}
li, ul{line-height:1.3;}
h1{font-size:24px;}h2{font-size:20px;}h3{font-size:18px;}h4{font-size:17px;}h5{font-size:14px;}h6{font-size:14px;}
p, li, ul, .content-category p{font-size:16px;color:#000;}
.printonly{display:block}
.pageprint {width: 210mm;min-height: 297mm;padding: 0;margin: 0 auto;border-radius: 5px;background: white;}
table{width:100%;border-collapse: collapse;margin:15px 0 !important;}
.pagination, .dataTables_length, .dataTables_filter, div.dataTables_wrapper div.dataTables_info{display:none;}
th, td {border:1px solid;padding:5px;height:auto;line-height:1.2;font-size:16px;}
th{padding:10px 5px;}
.print-header h1{font-size:22px;margin:0;padding:0;line-height:1.2;font-weight:bold;}
.print-header h1{font-size:24px;line-height:1;margin:0;padding:0;font-weight:bold;text-transform:uppercase;letter-spacing:-1px;}
.print-header p{font-size:16px;line-height:1.1;margin:5px 0 0;padding:0;}
.print-header {position:relative;overflow:hidden;width:100%;min-width:100%;max-width:100%;padding:0 0 10px;margin:0 0 30px;border-bottom:1px solid;}
.print-header img{width:auto;height:80px;margin:0 10px 0 0;}
.imglist{float:right;vertical-align:text-top;width:45%;min-width:45%;margin:5px 0 0 15px;}
.imglist img{width:100%;height:auto;margin:0 0 10px;}
.headcontent{position:relative;overflow:hidden;width:100%;min-width:100%;max-width:100%;text-align:center;margin:0 0 20px;}
.headcontent h1{font-size:24px;font-weight:bold;}
.headpage-sub img{display:none;}
.container-sticky {display: block;position:relative;overflow:hidden;width:100%;min-width:100%;max-width:100%;margin: 0 auto;}
.stickymain {flex: 0 0 100%;position:relative;overflow:hidden;width:100%;min-width:100%;max-width:100%;}
.content-info{margin:0 15px 0 0;}
.content-info span{font-size:16px;margin:0;padding:0;line-height:1.1;font-weight:normal;}
.content-info i.fa{font-size:16px;margin:0 3px 0 0;opacity:0.6;}
.content-info svg{width:24px;height:auto;margin:0 5px 0 0;opacity:0.6;}
.meta-container{width:100%;min-width:100%;max-width:100%;margin:0 0 15px;}
.meta-container .mobile-only{display:flex !important;justify-content: left;align-items: center;}
.grid-section{display: flex;flex-flow: row wrap;justify-content: space-between center;margin:0 -5px;}
.column2{position:relative;width:calc(50% - 25px);margin:5px;text-align:center;border:1px solid;padding:5px;}
.imageprint img{display:block;width:100%;height:auto;margin:0 0 10px;}
.head-module-small h1{font-size:14px;font-weight:bold;margin:15px 0 5px;}
#container, .box-body, .highcharts-root, .highcharts-background{width:100%;min-width:100%;max-width:100%;}
.agenda-box{width:calc(33.33333333% - 12px);margin:5px;border-radius:10px;border:#919191 1px solid;text-align:center;padding:15px 0;float:left;}
.agenda-box svg{width:auto;height:60px;margin:0 auto 5px;opacity:0.4;}
.agenda-box:nth-child(4){width:calc(100% - 10px);margin:5px 5px;}
.agenda-box:nth-child(1){margin-top:10px;}

@pageprint {size: A4;margin: 0;}
@media print {
html, body {width: 210mm;height: 297mm;}
.pageprint {margin: 0;border: initial;border-radius: initial;width: initial;min-height: initial;box-shadow: initial;background: initial;page-break-after: always;}
}
</textarea>

<iframe id="printing-frame" name="print_frame" src="about:blank" style="display:none;"></iframe>
<script type="text/javascript">
	function printDiv(elementId) {
	var a = document.getElementById('printing-css').value;
	var b = document.getElementById(elementId).innerHTML;
	window.frames["print_frame"].document.title = document.title;
	window.frames["print_frame"].document.body.innerHTML = '<style>' + a + '</style>' + b;
	window.frames["print_frame"].window.focus();
	window.frames["print_frame"].window.print();
	}
</script>
	
	