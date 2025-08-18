</div><!-- row clearfix -->
</div><!-- container -->
</div><!-- mainContent -->




<div class="aboutArea">
    <div class="container">
        <div class="row clearfix">
            <div class="col-xs-12">
                <div class="aboutTitle">
                    <br>
                    <h2>Video Terbaru</h2>
                </div><!-- aboutTitle -->
            </div><!-- col-sm-3 col-xs-12 -->
        </div><!-- row clearfix -->

        <div class="about_inner clearfix">
            <div class="row">
                <?php
              echo getVideoTerbaru(); 
            ?>



            </div><!-- row -->
        </div><!-- about_inner -->



    </div><!-- container -->
</div><!-- aboutArea -->

<div class="contact_map">
    <div class="aboutTitle">
        <br>
        <h2 style='color:black'>Lokasi <?php echo getInstansi(); ?></h2>
    </div><!-- aboutTitle -->

    <?php
       echo html_entity_decode(getIdentity("map")); 
    ?>
  
    <!-- <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6996633.738164338!2d-104.57070294113542!3d31.10069597439005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x864070360b823249%3A0x16eb1c8f1808de3c!2sTexas%2C+USA!5e0!3m2!1sen!2sbd!4v1460121293489" width="100%" height="350" frameborder="0" style="border:0" allowfullscreen></iframe> -->
</div>
<!--end contact map-->
<div class="testimonial-section clearfix">
    <div class="container">
        <div class="row">
            <div class="aboutTitle">
                <br>

            </div><!-- aboutTitle -->
            <div class="col-xs-12 col-sm-6">
            <div class="courses_right_inner padding-border-right">
                <div class="courses">
                    <h2 style='color:black'>Hubungi Kami</h2> <br>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Nama Instansi</th>
                                <th>No Telp</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                              $hub = $this->db->query("select * from m_hubungikami where isdeleted=0 order by created asc")->result_array();
                              foreach($hub as $h){
                                $nama = $h["nama"];
                                $telp = $h["telp"];

                                echo "<tr>
                                        <td>$nama</td>
                                        <td>$telp</td>
                                     </tr>";
                              }
                            ?>
                            
                        </tbody>
                    </table>
                </div>
    </div>
                <!--End courses-->
            </div><!-- col-xs-12 -->
            <div class="col-xs-12 col-sm-6">
                <div class="features">

                    <ul>
                        <li><i class="fa fa-check-circle-o"></i>Kami memiliki komitmen untuk memberikan layanan terbaik
                            kepada Anda </li>
                        <li><i class="fa fa-check-circle-o"></i>Selalu berusaha untuk menyediakan layanan terbaik yang
                            Anda butuhkan</li>
                        <li><i class="fa fa-check-circle-o"></i>Apabila untuk alasan tertentu Anda merasa tidak puas
                            dengan pelayanan kami, Anda dapat menyampaikan kritik dan saran Anda kepada kami</li>
                        <li><i class="fa fa-check-circle-o"></i>Kami akan menidaklanjuti masukan yang Anda berikan dan
                            bila perlu mengambil tindakan untuk mencegah masalah yang sama terulang kembali</li>
                    </ul>
                </div>
            </div><!-- col-xs-12 -->
        </div><!-- row -->
    </div><!-- container -->
</div><!-- testimonial-section -->