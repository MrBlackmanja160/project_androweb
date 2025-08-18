<footer class="footer-v1">
    <div class="menuFooter clearfix">
        <div class="container">
            <div class="row clearfix">

                <div class="col-sm-3 col-xs-6 borderLeft">
                <div class="footer-address">
                    <h5>JAM KERJA</h5>
                    <ul class="contact_info">
                        <li><strong>Senin - Jumat:</strong> 10am to 8pm</li>
                        <li><strong>Sabtu:</strong> 11am to 3pm</li>
                        <li><strong>Minggu:</strong> Closed</li>
                    </ul>
                </div>
                </div>
                <!--end sidebar item-->
          

  <?php
    ini_set('date.timezone', 'Asia/Jakarta');
    $date = new DateTime();
        $visitorCookie = $this->input->cookie('visitor');
        $data = [
            'ipaddress' => $this->input->ip_address(),
            'created_at' => $date->format('Y-m-d H:i:s'),
        ];
        $this->db->insert("visitor_online",$data);
        $this->db->insert("visitor",$data);

  ?>

            <div class="col-sm-3 col-xs-6 borderLeft">

            <div class="footer-address">
            <h5>PENGUNJUNG:</h5>
                <ul class="contact_info">
                    <dd><a style="color:green" href="javascript:void(0)">
                            <span class="catTitle">Online</span>
                            <span class="catCounter">(<?php echo getOnlineVisitor(); ?>)</span>
                        </a>
                    </dd>
                    <dd><a style="color:green" href="javascript:void(0)">
                            <span class="catTitle">Hari Ini</span>
                            <span class="catCounter">(<?php echo getTodayVisitor(); ?>)</span>
                        </a>
                    </dd>
                    <dd><a style="color:green" href="javascript:void(0)">
                            <span class="catTitle">Kemarin</span>
                            <span class="catCounter">(<?php echo getYesterdayVisitor(); ?>)</span>
                        </a>
                    </dd>

                    <dd><a style="color:green" href="javascript:void(0)">
                            <span class="catTitle">Bulan Ini</span>
                            <span class="catCounter">(<?php echo getMonthVisitor(); ?>)</span>
                        </a>
                    </dd>

                    <dd><a style="color:green" href="javascript:void(0)">
                            <span class="catTitle">Semua</span>
                            <span class="catCounter">(<?php echo getAllVisitor(); ?>)</span>
                        </a>
                    </dd>
                </ul>

            </div><!-- col-sm-3 col-xs-6 -->
            </div>

            <div class="col-sm-3 col-xs-6 borderLeft">
                <div class="footer-address">
                    <h5>Alamat:</h5>
                    <address>
                        <?php echo getAlamat(); ?><br>
                        <?php echo getIdentity("kab"); ?><br>
                        <?php echo getIdentity("prov"); ?><br>

                    </address>
                </div>
            </div><!-- col-sm-3 col-xs-6 -->

            <div class="col-sm-3 col-xs-6 borderLeft">
                <div class="socialArea">
                    <h5>Temukan Kami Di:</h5>
                    <ul class="list-inline ">
                        <li><a target="_blank" href="<?php echo getIdentity("twitter"); ?>"><i class="fa fa-twitter"></i></a></li>
                        <li><a target="_blank" href="<?php echo getIdentity("facebook"); ?>"><i class="fa fa-facebook"></i></a></li>
                        <li><a target="_blank" href="<?php echo getIdentity("google"); ?>"><i class="fa fa-google-plus"></i></a></li>
                        <li><a target="_blank" href="<?php echo getIdentity("youtube"); ?>"><i class="fa fa-youtube-play"></i></a></li>
                    </ul>
                </div><!-- social -->
                <div class="contactNo">
                    <h5>Kontak Kami di:</h5>
                    <h3><?php echo getIdentity("notelp"); ?></h3>
                </div><!-- contactNo -->
            </div><!-- col-sm-3 col-xs-6 -->

        </div><!-- row -->
    </div><!-- container -->
    </div><!-- menuFooter -->

    <div class="footer clearfix">
        <div class="container">
            <div class="row clearfix">
                <div class="col-sm-6 col-xs-12 copyRight">
                    <p>© Copyright 2020 Kanim Kelas I Manado, All Rights Reserved<a href="#"></a></p>
                </div><!-- col-sm-6 col-xs-12 -->
                <div class="col-sm-6 col-xs-12 privacy_policy">
                    <a target="_blank" href="https://www.imigrasi.go.id/">www.imigrasi.go.id</a>
                    <a target="_blank" href="https://www.kemenkumham.go.id/">www.kemenkumham.go.id</a>
                </div><!-- col-sm-6 col-xs-12 -->
            </div><!-- row clearfix -->
        </div><!-- container -->
    </div><!-- footer -->
</footer>

</div>

<?php
  //update halaman dikunjungi 
  $this->db->query("update $tabel set jmldilihat=ifnull(jmldilihat,0)+1 where id='$idhalaman'"); 
?>

<!-- JQUERY SCRIPTS -->
<script src="<?php echo $master["folder_assets"]; ?>plugins/jquery/jquery-1.11.1.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/flexslider/jquery.flexslider.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/rs-plugin/js/jquery.themepunch.tools.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/rs-plugin/js/jquery.themepunch.revolution.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/selectbox/jquery.selectbox-0.1.3.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/pop-up/jquery.magnific-popup.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/animation/waypoints.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/count-up/jquery.counterup.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/animation/wow.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/animation/moment.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/calender/fullcalendar.min.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/owl-carousel/owl.carousel.js"></script>
<script src="<?php echo $master["folder_assets"]; ?>plugins/timer/jquery.syotimer.js"></script>
<!-- <script src="<?php //echo $master["folder_assets"]; ?>plugins/smoothscroll/SmoothScroll.js"></script> -->
<script src="<?php echo $master["folder_assets"]; ?>js/custom.js"></script>

<script id="dsq-count-scr" src="//imigrasimanado.disqus.com/count.js" async></script>
</body>

</html>