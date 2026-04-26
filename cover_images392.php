<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/css/bootstrap.css">
<style>
.content {border:1px solid black;width:100%;height:100px}
.content img{height:98px;width:100%;}
</style>
<script>
function returnFileUrl(fileUrl){
	var funcNum = 392;
	window.opener.CKEDITOR.tools.callFunction( funcNum, fileUrl);
	window.close();
}
</script>
<div class="container">
	<div class="row">
		<?php
		$supported_image = array('gif','jpg','jpeg','png');
		$dirname = "assets/images/";
		$images = scandir($dirname);
		$ignore = Array(".", "..");
		foreach($images as $curimg){
			if(!in_array($curimg, $ignore)) {
				$ext = strtolower(pathinfo($curimg, PATHINFO_EXTENSION));
				if (in_array($ext, $supported_image)) {
					echo '<div class="col-sm-2 mt-4">
						<div class="content" onclick="returnFileUrl(\'https://www.godstonediamonds.jbetadev.com/assets/images/'.$curimg.'\')">
							<img src="assets/images/'.$curimg.'"/>
						</div>
					</div>';
				}
			}
		}
		?>
	</div>
</div>