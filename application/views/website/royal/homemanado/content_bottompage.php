</div><!-- row clearfix -->
</div><!-- container -->
</div><!-- mainContent -->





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