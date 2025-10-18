<style>
.wrapperpage{width:99%; height:99%; margin:0px auto;}
.table-browser{ margin:0 auto; width:50%; background:#fff; }
.table-browser td{padding:10px;}
</style>
<div class="wrapper">
<center><div style="color:#FFF; padding:20px 0px;">
<h3>Trình duyệt không hỗ trợ, các bạn vui lòng chọn trình duyệt sau để truy cập.</h3>
</div>
</center>
<?php 
$themeUrl =  At::themeUrl().'/assets'; 
?>
<table class="table-browser">
	<tr>
    	<td>
        <img src="<?php echo $themeUrl.'/browser-icon-chrome.png'; ?>" width="150" />
        </td>
        <td>
        <h2><a href="http://www.google.com/intl/vi/chrome/browser/" target="_blank">Download</a></h2>
        <div>
        Google Chrome
        </div>
        </td>
  
    	<td>
        <img src="<?php echo $themeUrl.'/browser-icon-firefox.png'; ?>" width="150" />
        </td>
        <td>
        <h2><a href="http://www.mozilla.org/vi/firefox/new/" target="_blank">Download</a></h2>
        <div>
        Firefox 
        </div>
        </td>
    </tr>
    <tr>
    	<td>
        <img src="<?php echo $themeUrl.'/browser-icon-safari.png'; ?>" width="150" />
        </td>
        <td>
        <h2><a href="http://www.apple.com/safari/" target="_blank">Download</a></h2>
        <div>
        Safari
        </div>
        </td>
   
    	<td>
        <img src="<?php echo $themeUrl.'/browser-icon-opera.png'; ?>" width="150" />
        </td>
        <td>
        <h2><a href="http://www.opera.com/download/" target="_blank">Download</a></h2>
        <div>
        Opera 
        </div>
        </td>
    </tr>
</table>
</div>