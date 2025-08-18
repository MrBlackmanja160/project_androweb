<div class="custom_content clearfix">
			<div class="container">
			<div class="row">
					<div class="col-xs-12">
						<div class="custom_title">
							<h1><?php echo $judul; ?></h1>
							<p><?php echo html_entity_decode($textcontent) ?></p>
						</div><!--end custom_title-->
					</div><!--end col-xs-12-->
				</div><!--end row-->

				<div class="photo_gallery custom">
					<?php 
					//    echo getGaleriPage($content);
					   echo getIsiGaleri($content);
					?>
				</div>

			</div>
		</div>