<div class="row">
    <div class="col-md-12">
        <div class="panel panel-<?php echo getPanelColorTheme(); ?>">
            <!-- begin panel-heading -->
            <div class="panel-heading">
                <div class="panel-heading-btn">
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-default"
                        data-click="panel-expand"><i class="fa fa-expand"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-success"
                        data-click="panel-reload"><i class="fa fa-redo"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-warning"
                        data-click="panel-collapse"><i class="fa fa-minus"></i></a>
                    <a href="javascript:;" class="btn btn-xs btn-icon btn-circle btn-danger"
                        data-click="panel-remove"><i class="fa fa-times"></i></a>
                </div>
                <h4 class="panel-title">Data</h4>
            </div>
            <!-- end panel-heading -->
            <!-- begin panel-body -->
            <div class="panel-body">
               <!-- begin wizard-form -->
				<!-- begin wizard -->
				<?php
				$id_formwizard = $master["id_formwizard"];

				?>

                <form autocomplete='off' id="<?php echo $id_formwizard; ?>" class='form-control-with-bg' />
				<div id="wizard">
                    <!-- begin wizard-step -->
                    <!-- Bagi Array dulu -->

					<?php 
					$temp_id_tabel = $master["temp_id_tabel"];

                    $sub = array(
                                  array("label"=>"Data Umum","smalltext"=>"Nama, Alamat, dst","limit"=>"29","offset"=>"","jns"=>"input"),
                                  array("label"=>"Pengupahan","smalltext"=>"Upah, THR, dst","limit"=>"29","offset"=>"17","jns"=>"input"),
                                  array("label"=>"Fasilitas Kesejahteraan Pekerja","smalltext"=>"BPJS, Layanan, dst","limit"=>"47","offset"=>"32","jns"=>"input"),
                                  array("label"=>"Simpan Data","smalltext"=>"Simpan","limit"=>"47","offset"=>"32","jns"=>"simpan"),
                                );
						$urut = 0;        
						
					$wizard = "<ul>";
					
                        foreach($sub as $s){

                            $urut++;
                            $label     = $s["label"];
							$smalltext = $s["smalltext"];

							$wizard .= "
							             <li class='col-md-3 col-sm-3'>
											<a href='#step-$urut'>
												<span class='number'>$urut</span> 
												<span class='info text-ellipsis'>
													$label
													<small class='text-ellipsis'>$smalltext</small>
												</span>
											</a>
										</li>
									
										";


						}
					
						$wizard .= "</ul>";
						$wizard .= "<div>";

						// $id_formwizard = $master["id_formwizard"];
						// $wizard .= "<form autocomplete='off' id='$id_formwizard' class='form-control-with-bg' />";

						$urut = 0; 
						foreach($sub as $s){
							$urut++;

							$limit = $s["limit"];
							$offset = $s["offset"];
							$jns = $s["jns"];

							if($jns=="input"){
								$tampilform =  tampilForm($master,$temp_id_tabel,"t_buatform","t_buatformdet","t_buatformdetrow","input",$limit,$offset,$id_formwizard,$temp_id_rekap);
							}else{
								$idperusahaan = $this->session->userdata("idperusahaan");
								$namaperusahaan = getNamaPerusahaan($idperusahaan);
								$namaweb = getNamaWeb();
								$tampilform = "<div class='jumbotron m-b-0 text-center'>
												<h2 class='text-inverse'>Terima Kasih Admin $namaperusahaan </h2>
												<p class='m-b-30 f-s-16'>Telah melengkapi data perusahaan Anda <br /> di Website Resmi <b>$namaweb</b>. </p>
												<p><button type='submit' class='btn btn-primary btn-lg'>Simpan Data </button></p>
											</div>";
							}

							
							$wizard .= "<div id='step-$urut'>
											<!-- begin fieldset -->
											<fieldset>
												<!-- begin row -->
												<div class='row'>
													<!-- begin col-8 -->
													<div class='col-md-12 '>
														$tampilform
													</div>
													<!-- end col-8 -->
												</div>
												<!-- end row -->
											</fieldset>
											<!-- end fieldset -->
						               </div>";

						}
                        

						
						$wizard .= "</div>";

						echo $wizard;
						
					?>
					
					
				
					<!-- end wizard-step -->
					
				</div>
				<!-- end wizard -->
			<!-- end wizard-form -->
					</form>

               
            </div>
            <!-- end panel-body -->
        </div>
    </div>
</div>

<script>
function isNumber(evt) {
    evt = (evt) ? evt : window.event;
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    var allow = "ya";
    console.log(charCode);
    if (charCode > 31 && (charCode < 48 || charCode > 57)) {
        allow = "tidak";
    }

    if(charCode==44){
        allow = "ya";
    }

    if(allow=="tidak"){
      return false;
    }
    return true;
}
</script>