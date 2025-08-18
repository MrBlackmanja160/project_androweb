<?php 


function getDetslider_a($dtalbum){
  $show = "";
  $ada = $dtalbum->num_rows();
  if($ada==0){
    $linkgbr = base_url().'assets/images/lampiran/3.jpg';
    $show .= "
              <div class='single-hero-slide' style='background-image: url($linkgbr)'>
              <div class='slide-content h-100 d-flex align-items-center'>
                <div class='slide-text'>
                </div>
              </div>
            </div>
             ";
  }else{
    $ada = $dtalbum->result_array();
          foreach($ada as $a){
            $gbr = $a['gambar'];
            $linkgbr = base_url().'assets/images/lampiran/'.$gbr; 
            $show .="
                      <div class='single-hero-slide' style='background-image: url($linkgbr)'>
                      <div class='slide-content h-100 d-flex align-items-center'>
                        <div class='slide-text'>
                        </div>
                      </div>
                    </div>
                    ";
          }
}
  
  return $show;
}


function getSliderPromo_a(){
  $CI = &get_instance();
  $data = $CI->db->query("select contentgambar,keterangan from m_fotoslider where isdeleted=0 order by num asc")->result_array();
  $show = "";
  foreach($data as $dt){
    $gambar = $dt["contentgambar"];
    $keterangan = $dt["keterangan"];
    
    
      $link = base_url()."assets/images/lampiran/".$gambar;
      $show .= "
                <div class='single-hero-slide' style='background-image: url($link)'></div>
               ";
      
  }
  return $show;
}

function getAllProduk_a(){
  $CI = & get_instance();
  $dtlog = $CI->db->query("SELECT * FROM m_barang WHERE isdeleted=0 ORDER BY modified DESC")->result_array();
  $show ="";
  foreach($dtlog as $dt){
      $nama = $dt["nama"];
      $idbrng = $dt["id"];
      $harga = getHargaJualEcommerce($idbrng);
      $gambar = $dt["contentgambar"];
     
      if($gambar == ""){
        $gambar = "2.jpg";
      }else{
        
        $gambar = $gambar;
      }
      
      $linkgbr = base_url()."assets/images/lampiran/".$gambar;
    
      $linksub = base_url()."detailsub/".$idbrng;
      $show .="
              <div class='col-6 col-md-4 col-lg-3'>
                <div class='card top-product-card'>
                  <div class='card-body'>
                    <span class='badge badge-success'>Sale</span>
                      <a class='wishlist-btn' href='#'>
                        </a>
                      <a class='product-thumbnail d-block' href='$linksub'>
                        <img class='mb-2' src='$linkgbr' alt=''></a>
                      <a class='product-title d-block' href='$linksub'>$nama</a>
                    <p class='sale-price'>Rp. $harga</p>
                    <a class='btn btn-success btn-sm' href='#'><i class='lni lni-plus'></i></a>
                  </div>
                </div>
              </div>
             ";
  }

  return $show;
}

function getAllBrand_a(){
  $CI = &get_instance();
  $data = $CI->db->query("select * from m_merkbarang where isdeleted=0 order by merk asc")->result_array();
  $tampil="";
  foreach($data as $d){
    $idmerk = $d["id"];
    $gambar = $d["contentgambar"];
    $merk = $d["merk"];
    $linkgbr = base_url()."assets/images/lampiran/".$gambar;
    $link = base_url()."subbrand/".$idmerk;
    $tampil .="
                <div class='col-6 col-md-4 col-lg-3'>
                <div class='card flash-sale-card'>
                  <div class='card-body'><a href='$link'><img src='$linkgbr' alt=''>
                  <span class='product-title' style='text-align:center'>$merk</span></a></div>
                </div>
              </div>
            ";
  }
  return $tampil;
}

function getBrandPilihan_a(){
  $CI = &get_instance();
  $data = $CI->db->query("select * from m_merkbarang where isdeleted=0 order by merk asc limit 10")->result_array();
  $tampil="";
  foreach($data as $d){
    $idmerk = $d["id"];
    $gambar = $d["contentgambar"];
    $merk = $d["merk"];
    $linkgbr = base_url()."assets/images/lampiran/".$gambar;
    $link = base_url()."subbrand/".$idmerk;
    $tampil .="
            <div class='card flash-sale-card'>
            <div class='card-body'><a href='$link'><img src='$linkgbr' alt=''>
              <span class='product-title' style='text-align:center'>$merk</span></a></div>
          </div>
            ";

  }
  return $tampil;
}

function getLinkJDEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select linkjdid from m_barang where length(linkjdid)>10 and id='$idbarang'")->row_array();
	return $f['linkjdid'];
}

function getLinkBlibliEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select linkblibli from m_barang where length(linkblibli)>10 and id='$idbarang'")->row_array();
	return $f['linkblibli'];
}

function getLinkTokopediaEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select linktokopedia from m_barang where length(linktokopedia)>10 and id='$idbarang'")->row_array();
	return $f['linktokopedia'];
}

function getLinkBukalapakEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select linkbukalapak from m_barang where length(linkbukalapak)>10 and id='$idbarang'")->row_array();
	return $f['linkbukalapak'];
}

function getLinkLazadaEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select linklazada from m_barang where length(linklazada)>10 and id='$idbarang'")->row_array();
	return $f['linklazada'];
}

function getLinkShopeeEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select linkshopee from m_barang where length(linkshopee)>10 and id='$idbarang'")->row_array();
	return $f['linkshopee'];
}

function getNoWaIdentitas(){
	$CI     = & get_instance();
	$f      = $CI->db->query("select nowa from identitas where idaplikasi='".getIdAplikasi(COMPANY_ID)."'")->row_array();
	return $f['nowa'];
}

function getNoWaEcommerce($idbarang){
	$CI     = & get_instance();
	$f      = $CI->db->query("select nowa from m_barang where id='$idbarang' ")->row_array();
	return $f['nowa'];
}

function getLinkEcommerce($idbarang){
  $CI = & get_instance();
   $link = $CI->db->query("select * from hargajualbarang where idbarang='$idbarang'")->row_array();
}

function getHargaJualEcommerce($idbarang){
  $CI = & get_instance();
    $y = $CI->db->query("select harga from hargajualbarang where idbarang='$idbarang'")->row_array();
    $harga = convMoneyCustom($y["harga"],0);

    return $harga;
}

function getProduct_aOld(){
  $CI = & get_instance();
  $dtlog = $CI->db->query("SELECT b.nama,a.idbarang,COUNT(a.idbarang) AS jml,a.harga FROM log_stok a
                          LEFT JOIN m_barang b ON b.id=a.`idbarang` WHERE a.jenis='jual' AND b.isdeleted=0
                          GROUP BY idbarang ORDER BY jml DESC LIMIT 12")->result_array();
  $show ="";
  // <p class='sale-price'>Rp. $harga<span>$42</span></p>
  foreach($dtlog as $dt){
      $nama = $dt["nama"];
      $jumlah = $dt["jml"];
      $idbrng = $dt["idbarang"];
      $harga = getHargaJualEcommerce($idbrng);
      $dtgambar = $CI->db->query("select gambar from t_albumbarangdet where idbarang='$idbrng' and isdeleted=0 limit 1");
      $ada = $dtgambar->num_rows();
      if($ada == 0){
        $gambar = "2.jpg";
      }else{
        $ada = $dtgambar->row_array();
        $gambar = $ada["gambar"];
      }
      
      $linkgbr = base_url()."assets/images/lampiran/".$gambar;
      $bintang = getBintang( $jumlah);
      $linksub = base_url()."detailsub/".$idbrng;
      $show .="
      <div class='col-6 col-md-4 col-lg-3'>
      <div class='card top-product-card'>
        <div class='card-body'>
          <span class='badge badge-success'>Sale</span>
              <a class='wishlist-btn' href='#'><i class='lni lni-heart'></i></a>
              <a class='product-thumbnail d-block' href=''><img class='mb-2' src=' $linkgbr'alt=''></a>
              <a class='product-title d-block' href=' $linksub'>$nama</a>
                  <p class='sale-price'>Rp. $harga</p>
          <div class='product-rating'>
              $bintang
          </div>
           <a class='btn btn-success btn-sm' href='#'><i class='lni lni-plus'></i></a>
        </div>
      </div>
    </div>
             ";
  }

  return $show;
}

function getProduct_a(){
  $CI = & get_instance();
  $dtlog = $CI->db->query("SELECT * FROM m_barang WHERE isdeleted=0 ORDER BY modified DESC LIMIT 10")->result_array();
  $show ="";
  // <p class='sale-price'>Rp. $harga<span>$42</span></p>
  foreach($dtlog as $dt){
      $nama = $dt["nama"];
    
      $idbrng = $dt["id"];
      $harga = getHargaJualEcommerce($idbrng);
      $gambar = $dt["contentgambar"];
      // $dtgambar = $CI->db->query("select gambar from t_albumbarangdet where idbarang='$idbrng' and isdeleted=0 limit 1");
      // $ada = $dtgambar->num_rows();
      if($gambar == ""){
        $gambar = "2.jpg";
      }else{
        
        $gambar = $gambar;
      }
      
      $linkgbr = base_url()."assets/images/lampiran/".$gambar;
    
      $linksub = base_url()."detailsub/".$idbrng;
      $show .="
      <div class='col-6 col-md-4 col-lg-3'>
      <div class='card top-product-card'>
        <div class='card-body'>
          <span class='badge badge-success'>Sale</span>
              <a class='wishlist-btn' href='#'></a>
              <a class='product-thumbnail d-block' href='$linksub'><img class='mb-2' src=' $linkgbr'alt=''></a>
              <a class='product-title d-block' href=' $linksub'>$nama</a>
                  <p class='sale-price'>Rp. $harga</p>
          <div class='product-rating'>
            
          </div>
           <a class='btn btn-success btn-sm' href='#'><i class='lni lni-plus'></i></a>
        </div>
      </div>
    </div>
             ";
  }

  return $show;
}

function getBintang($jumlah){
  if($jumlah >80){
    $bintang = "
                <i class='lni lni-star-filled'></i>
                <i class='lni lni-star-filled'></i>
                <i class='lni lni-star-filled'></i>
                <i class='lni lni-star-filled'></i>
                <i class='lni lni-star-filled'></i>
                ";
  }elseif($jumlah > 50 ){
    $bintang = "
              <i class='lni lni-star-filled'></i>
              <i class='lni lni-star-filled'></i>
              <i class='lni lni-star-filled'></i>
              <i class='lni lni-star-filled'></i>
              ";
  }elseif($jumlah >=30){
    $bintang = "
              <i class='lni lni-star-filled'></i>
              <i class='lni lni-star-filled'></i>
              <i class='lni lni-star-filled'></i>
              ";
  }elseif($jumlah < 30){
    $bintang = "
              <i class='lni lni-star-filled'></i>
              <i class='lni lni-star-filled'></i>
              ";
  }
    
  return $bintang;
}

function getRatingEcommerce($idbarang){
  $CI = &get_instance();
  $dtrating = $CI->db->query("SELECT b.nama,a.idbarang,COUNT(a.idbarang) AS jml,a.harga FROM log_stok a
                          LEFT JOIN m_barang b ON b.id=a.`idbarang` WHERE a.idbarang='$idbarang' AND a.jenis='jual' AND b.isdeleted=0
                          GROUP BY idbarang ORDER BY jml DESC ");
  $getjumlah = "";
  
  $ada = $dtrating->num_rows();
  if($ada == 0){
    $getjumlah .= "<i class='lni lni-star-filled'></i>";
  }else {
    $ada = $dtrating->result_array();
    foreach($ada as $r){
      $jml = $r["jml"];
      $getjumlah .= getBintang($jml);
    }
  }
 

  return $getjumlah;
}

function getSubbrand($idmerk){
  $CI = &get_instance();
  $data = $CI->db->query("select * from m_barang where idmerk = '$idmerk' and isdeleted=0")->result_array();
  $show = "<div class='row g-3'>
  ";
  foreach($data as $d){
    $id = $d["id"];
    $harga = getHargaJualEcommerce($id);
    $idtype = $d["idtype"];
    $idsatuan = $d["idsatuan"];
    $nama = $d["nama"];
    $gambar = $d["contentgambar"];
     
    if($gambar == ""){
      $gambar = "2.jpg";
    }else{
      
      $gambar = $gambar;
    }
    
    $linkgbr = base_url()."assets/images/lampiran/".$gambar;
    $linksub = base_url()."detailsub/".$id;
    $rating = getRatingEcommerce($id);

    $show .= "
    <div class='col-6 col-md-4 col-lg-3'>
         <div class='card top-product-card'>
           <div class='card-body'>
            <span class='badge badge-success'>Sale</span>
              <a class='wishlist-btn' href='#'></a>
              <a class='product-thumbnail d-block' href='$linksub'>
                 <img class='mb-2' src='$linkgbr' alt=''></a>
              <a class='product-title d-block' href='$linksub'>$nama</a>
             <p class='sale-price'>Rp. $harga</p>
             <div class='product-rating'>
                $rating
            </div>
              <a class='btn btn-success btn-sm' href='#'><i class='lni lni-plus'></i></a>
           </div>
         </div>
       </div>
     ";
  }

  $show .="</div>";
 
  return $show;
}

function getSliderProduk(){
  $CI = &get_instance();
  $data = $CI->db->query("select contentgambar,nama from m_barang where isdeleted=0 order by num asc")->result_array();
  $show = "";
  foreach($data as $dt){
    $gambar = $dt["contentgambar"];
    $nama = $dt["nama"];
    
    if($nama =="" || $gambar == ""){
      $show .="";
    }else{
      $link = base_url()."assets/images/lampiran/".$gambar;
      $show .= "
      <div class='single-hero-slide' style='background-image: url($link)'>
                <div class='slide-content h-100 d-flex align-items-center'>
                  <div class='slide-text'>
                    <h4 class='text-white mb-0' data-animation='fadeInUp' data-delay='100ms' data-duration='1000ms'>$nama</h4>
                    <p class='text-white' data-animation='fadeInUp' data-delay='400ms' data-duration='1000ms'>3rd Generation, Charcoal</p>
                  </div>
                </div>
              </div>
         ";
    }
    
  }
  return $show;
}

function getKategoriProduk(){

  $CI = &get_instance();
  $data = $CI->db->query("select * from m_kategoribarang where isdeleted=0")->result_array();
  $show = "";
  foreach($data as $d){
    $id = $d["id"];
    $idsvg = $d["idiconsvg"];
    $kategori = $d["kategori"];
    $link = base_url()."subcategory/".$id;
    $svg = $CI->db->query("select path from m_iconsvg where id='$idsvg' and isdeleted=0")->row_array();
    // echo $CI->db->last_query();
    $path = html_entity_decode($svg["path"]);
    $show .= "
          <div class='col-4'>
          <div class='card catagory-card'>
            <div class='card-body'><a class='text-success' href='$link'>
           
         <span>$kategori</span></a></div>
          </div>
        </div>
    
            ";

  }
  return $show;
}


function sendemail($token, $email)
{
    $CI = &get_instance();
    $CI->load->library("phpmailer");
    $mail = $CI->phpmailer->load();

    // $alldata = $CI->db->query("select * from registerbrand where email='$email'")->row_array();

    $subject = "Registrasi 7smarts E-Commerce";

    $pj = strlen($token);
    $newtoken = "";
    for ($i=0; $i < $pj-1; $i++) { 
        $newtoken .= $token[$i]." ";
    } 
        
    $email_vars = array(
        "namauser" => $email,
        "token" => $token,
        );
   
    try {
        //Server settings
        $mail->SMTPDebug = 0;//2; // Enable verbose debug output
        $mail->isSMTP(); // Set mailer to use SMTP
        $mail->Host = 'smtp.gmail.com'; // Specify main and backup SMTP servers
        $mail->SMTPAuth = true; // Enable SMTP authentication
        $mail->Username = '7smarts.ecomers@gmail.com'; // SMTP username
        $mail->Password = 'bahagiaselalu'; // SMTP password
        // $mail->Username = 'neviavia.citra@gmail.com'; // SMTP username
        // $mail->Password = 'delviavia'; // SMTP password
        $mail->SMTPSecure = 'tls'; // Enable TLS encryption, `ssl` also accepted
        $mail->Port = 587; // TCP port to connect to

        //Recipients
        $mail->setFrom('7smarts.ecomers@gmail.com', '7smarts E-commerce');
        // $mail->setFrom('neviavia.citra@gmail.com', 'Blenuten Blemil Kids');
        $mail->addAddress($email, "Brand Member"); // Add a recipient

        $mail->isHTML(true); // Set email format to HTML
        $mail->Subject = $subject;
      
        $body = file_get_contents('emailtemplate/registrasi.html');
        if (isset($email_vars)) {
            foreach ($email_vars as $k => $v) {
                $body = str_replace('{' . strtoupper($k) . '}', $v, $body);
            }
        }

        $mail->Body = $body;

        $mail->send();
        return "berhasil";
    } catch (Exception $e) {
        return "error " . $mail->ErrorInfo;
    }

}

function getIsiGaleri($content){
  $CI = & get_instance();
  $show = "<ul class='gallery popup-gallery gallery-3col'>";

  foreach($content as $c){
    $gambar  = $c["gambar"];
    $ket     = $c["ket"];
    
    $linkgb  = base_url()."assets/images/lampiran/" . $gambar;
   
    $show .= "<li>
                <a href='$linkgb' title='$ket'>
                  <img src='$linkgb' alt=''/>
                  <div class='overlay'>
                    <span class='zoom'>
                      <i class='fa fa-search'></i>
                    </span>
                  </div>
                </a>
              </li>";
  }

  $show .= "</ul>";

  return $show;
  /*
  <div class='post'>
								<div class='post_thumb'>
									<img src='img/news/news-post-01.jpg' alt='' />
								</div><!--end post thumb-->
								<div class='meta'>
									<span class='author'>By: <a href='single-post-right-sidebar.html'>Alexandra Jenmi</a></span>
									<span class='category'> <a href='single-post-right-sidebar.html'>Indesign</a></span>
									<span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
								</div><!--end meta-->
								<h1><a href='single-post-right-sidebar.html'>Incredible standard post Image</a></h1>
								<div class='post_desc'>
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse...</p>
								</div><!--end post desc-->
								<div class='post_bottom'>
									<ul>
										<li class='like'>
											<a href='#'>
												<img src='img/news/like_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='share'>
											<a href='#'>
												<img src='img/news/share_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='favorite'>
											<a href='#'>
												<img src='img/news/favorite_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
									</ul>
								</div><!--end post bottom-->
							</div><!--end post-->

  */
}

function getRekapAlbum($content){
  $CI = & get_instance();
  $show = "<ul class='list'>";

  foreach($content as $c){
    $contentgambar  = $c["contentgambar"];
    $judul          = $c["judul"];
    $slug           = $c["slug"];
    $tglinvoice     = hariIndonesia($c["tglinvoice"]);
    $href = base_url()."foto-foto/".$slug;
    
    $linkgb  = base_url()."assets/images/lampiran/" . $contentgambar;
   
    $show .= "<li>
                  <a href='$href'>
                  <div class='thumb'>
                    <img src='$linkgb' alt='' />
                  </div>
                  <h3>$judul</h3>
                  <h5>$tglinvoice</h5>
                </a>
              </li>";
  }

  $show .= "</ul>";

  return $show;
  /*
 <ul class='list'>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/1.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/2.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/3.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/4.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/1.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/2.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/3.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
							<li>
								<a href='#'>
									<div class='thumb'>
										<img src='img/stuff/member/4.png' alt='' />
									</div>
									<h3>John Doe</h3>
									<h5>Teacher</h5>
								</a>
							</li>
						</ul>
  */
}
function getAlbumGaleriPage($content){
  $CI = & get_instance();
  $show = "<ul class='gallery popup-gallery gallery-3col'>";

  foreach($content as $c){
    $gambar  = $c["gambar"];
    $ket     = $c["ket"];
    
    $linkgb  = base_url()."assets/images/lampiran/" . $gambar;
   
    $show .= "<li>
                <a href='$linkgb' title='$ket'>
                  <img src='$linkgb' alt=''/>
                  <div class='overlay'>
                    <span class='zoom'>
                      <i class='fa fa-search'></i>
                    </span>
                  </div>
                </a>
              </li>";
  }

  $show .= "</ul>";

  return $show;
  /*
  <div class='post'>
								<div class='post_thumb'>
									<img src='img/news/news-post-01.jpg' alt='' />
								</div><!--end post thumb-->
								<div class='meta'>
									<span class='author'>By: <a href='single-post-right-sidebar.html'>Alexandra Jenmi</a></span>
									<span class='category'> <a href='single-post-right-sidebar.html'>Indesign</a></span>
									<span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
								</div><!--end meta-->
								<h1><a href='single-post-right-sidebar.html'>Incredible standard post Image</a></h1>
								<div class='post_desc'>
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse...</p>
								</div><!--end post desc-->
								<div class='post_bottom'>
									<ul>
										<li class='like'>
											<a href='#'>
												<img src='img/news/like_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='share'>
											<a href='#'>
												<img src='img/news/share_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='favorite'>
											<a href='#'>
												<img src='img/news/favorite_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
									</ul>
								</div><!--end post bottom-->
							</div><!--end post-->

  */
}
function getGaleriPage($content){
  $CI = & get_instance();
  $show = "<ul class='gallery popup-gallery gallery-3col'>";

  foreach($content as $c){
    $gambar  = $c["gambar"];
    $ket     = $c["ket"];
    
    $linkgb  = base_url()."assets/images/lampiran/" . $gambar;
   
    $show .= "<li>
                <a href='$linkgb' title='$ket'>
                  <img src='$linkgb' alt=''/>
                  <div class='overlay'>
                    <span class='zoom'>
                      <i class='fa fa-search'></i>
                    </span>
                  </div>
                </a>
              </li>";
  }

  $show .= "</ul>";

  return $show;
  /*
  <div class='post'>
								<div class='post_thumb'>
									<img src='img/news/news-post-01.jpg' alt='' />
								</div><!--end post thumb-->
								<div class='meta'>
									<span class='author'>By: <a href='single-post-right-sidebar.html'>Alexandra Jenmi</a></span>
									<span class='category'> <a href='single-post-right-sidebar.html'>Indesign</a></span>
									<span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
								</div><!--end meta-->
								<h1><a href='single-post-right-sidebar.html'>Incredible standard post Image</a></h1>
								<div class='post_desc'>
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse...</p>
								</div><!--end post desc-->
								<div class='post_bottom'>
									<ul>
										<li class='like'>
											<a href='#'>
												<img src='img/news/like_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='share'>
											<a href='#'>
												<img src='img/news/share_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='favorite'>
											<a href='#'>
												<img src='img/news/favorite_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
									</ul>
								</div><!--end post bottom-->
							</div><!--end post-->

  */
}
function getOnlineVisitor()
{
  $CI = & get_instance();
    ini_set('date.timezone', 'Asia/Jakarta');
    $date = new DateTime();
    $date->modify('-1 minute');


    $query = "SELECT COUNT(count) as count FROM (SELECT ipaddress as count FROM visitor_online WHERE created_at > timestamp(DATE_SUB(NOW(), INTERVAL 30 MINUTE)) group by ipaddress) as online";
    $data = $CI->db->query($query);
    $ada = $data->num_rows();
    if($ada==0){
        $hasil = 0;
    }else{
        $y = $data->row_array();
        $hasil = $y['count'];
        $CI->db->where('created_at < ', date("Y-m-d"));
        $CI->db->delete('visitor_online');
    }
    
    return $hasil;

    
}

function getTodayVisitor()
    {
        $CI = & get_instance();
        ini_set('date.timezone', 'Asia/Jakarta');
        $hariini = date("Y-m-d");

        $query = "SELECT id as count FROM visitor WHERE DATE(created_at) = '$hariini' group by id ";
        $data = $CI->db->query($query);
        $ada  = $data->num_rows();
      
        
        return $ada;
    }

function getYesterdayVisitor()
    {
        $CI = & get_instance();
        ini_set('date.timezone', 'Asia/Jakarta');
        $kemarin = date("Y-m-d",strtotime("-1 days"));
        //date('d.m.Y',strtotime("-1 days"));

        $query = "SELECT COUNT(*) as count FROM visitor WHERE DATE(created_at) = '$kemarin' group by ipaddress ";
        $data = $CI->db->query($query);
        $ada  = $data->num_rows();
        
        
        return $ada;
    }

    function getMonthVisitor()
    {
        $CI = & get_instance();
        ini_set('date.timezone', 'Asia/Jakarta');
        $bulan = date("m");
        $tahun = date("Y");
     
        //date('d.m.Y',strtotime("-1 days"));

        $query = "SELECT COUNT(*) as count FROM visitor WHERE MONTH(created_at) = '$bulan' and YEAR(created_at)= '$tahun' group by ipaddress ";
        $data = $CI->db->query($query);
        $ada  = $data->num_rows();
        
        return $ada;
    }

    function getAllVisitor()
    {
        $CI = & get_instance();
        ini_set('date.timezone', 'Asia/Jakarta');
        $bulan = date("m");
        $tahun = date("Y");
     
        //date('d.m.Y',strtotime("-1 days"));

        $query = "SELECT COUNT(*) as count FROM visitor group by ipaddress ";
        $data = $CI->db->query($query);
        $ada  = $data->num_rows();
        
        
        return $ada;
    }


function getVisitor($waktu){
  {
    $CI = & get_instance();
      ini_set('date.timezone', 'Asia/Jakarta');
      $date = new DateTime();
      $date->setTime(0, 0, 0);
      $dayNow = clone  $date;
      $date->modify('-1 day');

      $query = "SELECT COUNT(*) as count FROM visitor WHERE created_at > '{$date->format('Y-m-d H:i:s')}' AND created_at < '{$dayNow->format('Y-m-d H:i:s')}'";
      $data = $CI->db->query($query);
      $ada = $data->num_rows();
      if($ada==0){
          $hasil = 0;
      }else{
          $y = $data->row_array();
          $hasil = $y['count'];
      }
      
      return $hasil;
  }
}
function getVideoTerbaru(){
  $CI = & get_instance();
  $cek = $CI->db->query("select * from m_video where isdeleted=0 order by created desc limit 3")->result_array();
  $show = "";
  foreach($cek as $c){
    $link = $c["link"];
    $link = str_replace("https://www.youtube.com/watch?v=","",$link);
    $nama = substr($c["nama"],0,15)."...";
    $show .= "<div class='col-xs-6 col-sm-4'>
    <div class='aboutImage'>
      <a href='single-course-right-sidebar.html'>

      <iframe width='300' height='170' src='https://www.youtube.com/embed/$link' 
        frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; 
        gyroscope; picture-in-picture' allowfullscreen></iframe>

      
        
       <!-- <span class='captionLink'>$nama<span></span></span> -->
      </a>
    </div><!-- aboutImage -->
  </div>";
    /*
      <div class='col-xs-6 col-sm-3'>
              <div class='aboutImage'>
                <a href='single-course-right-sidebar.html'>
                  <img src='<?php echo $master['folder_assets']; ?>img/home/learn/learn_1.jpg' alt='' class='img-responsive' />
                  
                  <span class='captionLink'>English Literature<span></span></span>
                </a>
              </div><!-- aboutImage -->
            </div>

    */
  }

  return $show;
}
function getListPage($content){
  $CI = & get_instance();
  $show = "";

  foreach($content as $c){
    $temp_id = $c["temp_id"];
    $temp_idmaster = $c["temp_idmaster"];
    $cs = $CI->db->query("select menuwebsite from menuwebsite where temp_id=$temp_idmaster")->row_array();
    $kategori = $cs["menuwebsite"];
    $penulis = $c["penulis"];
    $lastupdate = $c["lastupdate"];
    $judul = $c["judul"];
    $slug = $c["slug"];
    $textcontent = substr(strip_tags(html_entity_decode($c["textcontent"])),0,275)."...";
    $tglindo = tglHariIndonesia(substr($lastupdate,0,10));
    $cek = $CI->db->query("select * from t_albumdet where temp_id=$temp_id and isdeleted=0 order by created asc")->row_array();
    $linkgb = base_url()."assets/images/lampiran/" . $cek["gambar"];
    $linkhref = base_url()."news/".$slug;
    $show .= "<div class='post'>
                  <div class='post_thumb'>
                  <img src='$linkgb' alt='' />
                </div><!--end post thumb-->
                <div class='meta'>
									<span class='author'>By: <a href='#'>$penulis</a></span>
									<span class='category'> <a href='#'>$kategori</a></span>
									<span class='date'>Posted: <a href='#'>$tglindo</a></span>
                </div><!--end meta-->
                <h1><a href='$linkhref'>$judul</a></h1>
                <div class='post_desc'>
									<p>$textcontent</p>
								</div><!--end post desc-->
             </div>";
  }

  return $show;
  /*
  <div class='post'>
								<div class='post_thumb'>
									<img src='img/news/news-post-01.jpg' alt='' />
								</div><!--end post thumb-->
								<div class='meta'>
									<span class='author'>By: <a href='single-post-right-sidebar.html'>Alexandra Jenmi</a></span>
									<span class='category'> <a href='single-post-right-sidebar.html'>Indesign</a></span>
									<span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
								</div><!--end meta-->
								<h1><a href='single-post-right-sidebar.html'>Incredible standard post Image</a></h1>
								<div class='post_desc'>
									<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse...</p>
								</div><!--end post desc-->
								<div class='post_bottom'>
									<ul>
										<li class='like'>
											<a href='#'>
												<img src='img/news/like_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='share'>
											<a href='#'>
												<img src='img/news/share_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
										<li class='favorite'>
											<a href='#'>
												<img src='img/news/favorite_icon.png' alt='' />
												<span>12</span>
											</a>
										</li>
									</ul>
								</div><!--end post bottom-->
							</div><!--end post-->

  */
}
function getBeritaTerbaru(){ //belum selesai
  $CI = & get_instance();
  $beritaterbaru = $CI->db->query("select * from t_listpage where isdeleted=0 order by created asc limit 5")->result_array();
  $show = "<ul>";
  foreach($beritaterbaru as $b){
     $temp_id = $b["temp_id"];
     $as = $CI->db->query("select * from t_albumdet where temp_id=$temp_id and isdeleted=0 order by created asc limit 1")->row_array();
     $gb = $as["gambar"];
     $slug = $b["slug"];
     $judul = substr($b["judul"],0,48)."...";
     $linkgb = base_url()."assets/images/lampiran/" . $gb;
     $linkhref = base_url()."news/".$slug;
     $tglindo = tglHariIndonesia(substr($b["lastupdate"],0,10));
    //  $linkref = base_url()."main/berita/
    /*
     $linkhref = base_url()."news/".$slug;
    $show .= "<div class='post'>
                  <div class='post_thumb'>
                  <img src='$linkgb' alt='' />
                </div><!--end post thumb-->
                <div class='meta'>
									<span class='author'>By: <a href='#'>$penulis</a></span>
									<span class='category'> <a href='#'>$kategori</a></span>
									<span class='date'>Posted: <a href='#'>$tglindo</a></span>
                </div><!--end meta-->
                <h1><a href='$linkhref'>$judul</a></h1>
                <div class='post_desc'>
									<p>$textcontent</p>
								</div><!--end post desc-->
             </div>";

    */

     $show .= "<li>";
       $show .= "<span class='rel_thumb'>
                    <img src='$linkgb' alt='' />
                </span>
                <div class='rel_right'>
                  <a href='$linkhref'>
                      <h4>$judul</h4>
                  </a>
                  <span class='date'>Posted: <a href='#'>$tglindo</a></span>
              </div>
              ";

     $show .= "</li>";

  }
  $show .= "</ul>";


  /*
   <ul>
          <li>
              <span class='rel_thumb'>
                  <img src='img/news/rel_thumb.png' alt='' />
              </span>
              <!--end rel_thumb-->
              <div class='rel_right'>
                  <a href='single-post-right-sidebar.html'>
                      <h4>Offered in small class sizes with great emphasis...</h4>
                  </a>
                  <span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
              </div>
              <!--end rel right-->
          </li>
          <li>
              <span class='rel_thumb'>
                  <img src='img/news/rel_thumb.png' alt='' />
              </span>
              <!--end rel_thumb-->
              <div class='rel_right'>
                  <a href='single-post-right-sidebar.html'>
                      <h4>Offered in small class sizes with great emphasis...</h4>
                  </a>
                  <span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
              </div>
              <!--end rel right-->
          </li>
          <li>
              <span class='rel_thumb'>
                  <img src='img/news/rel_thumb.png' alt='' />
              </span>
              <!--end rel_thumb-->
              <div class='rel_right'>
                  <a href='single-post-right-sidebar.html'>
                      <h4>Offered in small class sizes with great emphasis...</h4>
                  </a>
                  <span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
              </div>
              <!--end rel right-->
          </li>
          <li>
              <span class='rel_thumb'>
                  <img src='img/news/rel_thumb.png' alt='' />
              </span>
              <!--end rel_thumb-->
              <div class='rel_right'>
                  <a href='single-post-right-sidebar.html'>
                      <h4>Offered in small class sizes with great emphasis...</h4>
                  </a>
                  <span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
              </div>
              <!--end rel right-->
          </li>
          <li>
              <span class='rel_thumb'>
                  <img src='img/news/rel_thumb.png' alt='' />
              </span>
              <!--end rel_thumb-->
              <div class='rel_right'>
                  <a href='single-post-right-sidebar.html'>
                      <h4>Offered in small class sizes with great emphasis...</h4>
                  </a>
                  <span class='date'>Posted: <a href='single-post-right-sidebar.html'>January 24, 2015</a></span>
              </div>
              <!--end rel right-->
          </li>
      </ul>

  */

  return $show;
}
function getLinkExternal(){
  $CI = & get_instance();
  $getlink = $CI->db->query("select * from m_linkexternal where isdeleted=0 order by created asc")->result_array();
  $show = "";
  foreach($getlink as $g){
    $link = $g["link"];
    $gb = $g["gambar"];
    $linkgb = base_url()."assets/images/lampiran/" . $gb;
    $show .= "<a target='_blank' href='$link'><img src='$linkgb' /></a><br>";
  }
  return $show;
}
function getPengumuman(){
  $CI = & get_instance();
  $peng = $CI->db->query("select * from t_pengumuman where isdeleted=0 and yttampilkanslide='Y' order by created asc ")->result_array();
  $show = "<ul>";
  foreach($peng as $p){
    $temp_id = $p["temp_id"];
    $gb = $CI->db->query("select * from t_albumdet where temp_id=$temp_id order by num asc limit 1")->row_array();
    $gbr = $gb["gambar"];
    $slug = $p["slug"];
    $judul = $p["judul"];
    $textcontent = substr(strip_tags(html_entity_decode($p["textcontent"])),0,175)."...";
  
    $updated = tglHariIndonesia(substr($p["created"],0,10));
    $linkgbr = base_url()."assets/images/lampiran/" .$gbr;
    $linkhal = base_url()."pengumuman/".$slug;
       $show .= "<li>";
       $show .= "<span class='rel_thumb'>
                  <a href='single-post-right-sidebar.html'><img src='$linkgbr' alt=''></a>
                  </span><!--end rel_thumb-->

                  <div class='rel_right'>
                  <h4><a href='$linkhal'>$judul</a></h4>
                  <div class='meta'>
                    <span class='author'>Posted in: <a href='#'>Update</a></span>
                    <span class='date'>on: <a href='#'>$updated</a></span>
                  </div>
                  <p>$textcontent</p>
                </div><!--end rel right-->


       
                ";
       /*
       <span class='rel_thumb'>
                  <a href='single-post-right-sidebar.html'><img src='<?php echo $master['folder_assets']; ?>img/news/related_thumb_01.png' alt=''></a>
                </span><!--end rel_thumb-->
                <div class='rel_right'>
                  <h4><a href='single-post-right-sidebar.html'>Lorem Ipsum dolar simt Amet simply dummy Text Lorem Ipsum dolar</a></h4>
                  <div class='meta'>
                    <span class='author'>Posted in: <a href='#'>Update</a></span>
                    <span class='date'>on: <a href='#'>January 24, 2015</a></span>
                  </div>
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation...</p>
                </div><!--end rel right-->

       */
       $show .= "</li>";
  }
  $show .= "</ul>";

  return $show;
}
function getSlider(){
  $CI = & get_instance();

  $data = $CI->db->query("select * from t_listpage where yttampilkanslide='Y' and isdeleted=0 order by temp_id desc")->result_array();
  $urut = 0;
  $show = "";
  foreach($data as $d){
    $urut++;
    if($urut==1){
      $class = "item active";
    }else{
      $class = "item";
    }

    $temp_id = $d["temp_id"];
    $foto = $CI->db->query("select * from t_albumdet where temp_id=$temp_id and isdeleted=0 order by id asc limit 1")->row_array();
    $linkgambar = base_url()."assets/images/lampiran/".$foto["gambar"];

    $judul = $d["judul"];
    $textcontent = $d["textcontent"];
    $textcontent = strip_tags(html_entity_decode($textcontent));
    $textcontent = substr($textcontent,0,220);


    $show .= "<div class='$class'>
                <img style='height='300px'  src='$linkgambar' alt='' />
                <div class='banner_caption'>
                  <div class='container'>
                    <div class='row'>
                      <div class='col-xs-12'>
                        <div class='caption_inner animated fadeInUp'>
                          <h1>$judul</h1>
                          <p>$textcontent</p>
                          <a href='about.html'>Selengkapnya</a>
                        </div><!--end caption_inner-->
                      </div>
                    </div><!--end row-->
                  </div><!--end container-->
                </div><!--end banner_caption-->
              </div>";


  }
  return $show;
  /*
   <div class='item active'>
      <img src='<?php echo $master['folder_assets']; ?>img/home/slider/slider_image_1.jpg' alt='' />
      <div class='banner_caption'>
        <div class='container'>
          <div class='row'>
            <div class='col-xs-12'>
              <div class='caption_inner animated fadeInUp'>
                <h1>Welcome To Royal College</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat sem aliquam lobortis. Mauris porta fermentum volutpat. Praesent est sapien, tincidunt vel arcu vitae, mattis sollicitudin lectus.</p>
                <a href='about.html'>Learn More</a>
              </div><!--end caption_inner-->
            </div>
          </div><!--end row-->
        </div><!--end container-->
      </div><!--end banner_caption-->
    </div>
    <div class='item'>
      <img src='<?php echo $master['folder_assets']; ?>img/home/slider/slider_image_2.jpg' alt='' />
      <div class='banner_caption'>
        <div class='container'>
          <div class='row'>
            <div class='col-xs-12'>
              <div class='caption_inner animated fadeInUp'>
                <h1>Admission going on</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat sem aliquam lobortis. Mauris porta fermentum volutpat. Praesent est sapien, tincidunt vel arcu vitae, mattis sollicitudin lectus.</p>
                <a href='buying-steps.html'>Apply Now</a>
              </div><!--end caption_inner-->
            </div>
          </div><!--end row-->
        </div><!--end container-->
      </div><!--end banner_caption-->
    </div>
    <div class='item'>
      <img src='<?php echo $master['folder_assets']; ?>img/home/slider/slider_image_3.jpg' alt='' />
      <div class='banner_caption'>
        <div class='container'>
          <div class='row'>
            <div class='col-xs-12'>
              <div class='caption_inner animated fadeInUp'>
                <h1>Arrange a tour to our college</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat sem aliquam lobortis. Mauris porta fermentum volutpat. Praesent est sapien, tincidunt vel arcu vitae, mattis sollicitudin lectus.</p>
                <a href='contact-us.html'>Contact Us</a>
              </div><!--end caption_inner-->
            </div>
          </div><!--end row-->
        </div><!--end container-->
      </div><!--end banner_caption-->
    </div>
    <div class='item'>
      <img src='<?php echo $master['folder_assets']; ?>img/home/slider/slider_image_4.jpg' alt='' />
      <div class='banner_caption'>
        <div class='container'>
          <div class='row'>
            <div class='col-xs-12'>
              <div class='caption_inner animated fadeInUp'>
                <h1>Find your dream course</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean consectetur ante volutpat sem aliquam lobortis. Mauris porta fermentum volutpat. Praesent est sapien, tincidunt vel arcu vitae, mattis sollicitudin lectus.</p>
                <a href='course-fullwidth.html'>Find Course</a>
              </div><!--end caption_inner-->
            </div>
          </div><!--end row-->
        </div><!--end container-->
      </div><!--end banner_caption-->
    </div>

  */
}

function getListPageDetail($content){
  // print_r($content);
  $CI = & get_instance();
  $penulis = $content["penulis"];
  $lastupdate = $content["lastupdate"]; 
  // 2020-01-02 12:13:00
  $tglindo = tglHariIndonesia(substr($lastupdate,0,10));
  $judul = $content["judul"];

  $textcontent = $content["textcontent"]; 
  $contentgambar = $content["contentgambar"]; 


  $show = "";

  $show .= "<h1>$judul</h1>";


$temp_id = $content["temp_id"];
$gambar = $CI->db->query("select * from t_albumdet where temp_id=$temp_id and isdeleted=0")->result_array();
foreach($gambar as $g){
  $gbr = $g["gambar"];
  $urlgambar = base_url()."assets/images/lampiran/".$gbr;
  $show  .= "<div class='post_thumb'>
                <img src='$urlgambar' alt='' />
              </div>";
}




  $show .="<div class='meta'>
              <span class='author'>By: <a href='#'>$penulis</a></span>
              <span class='category'> <a href='#'>$judul</a></span>
              <span class='date'>Posted: <a href='#'>$tglindo</a></span>
          </div>";

$show .= "<div class='post_desc'>";
$show .= html_entity_decode($textcontent);
$show .= "</div>";




  return $show;
            
}

function getStatisPage($content){

  // print_r($content);
  $penulis = $content["penulis"];
  $lastupdate = $content["lastupdate"]; 
  // 2020-01-02 12:13:00
  $tglindo = tglHariIndonesia(substr($lastupdate,0,10));
  $judul = str_replace("-"," ",strtoupper($content["id"])); 

  $textcontent = $content["textcontent"]; 
  $contentgambar = $content["contentgambar"]; 


  $show = "";

  $show .= "<h1>$judul</h1>";

    $urlgambar = base_url()."assets/images/lampiran/".$contentgambar;
     $show  .= "<div class='post_thumb'>
                   <img src='$urlgambar' alt='' />
                </div>";




  $show .="<div class='meta'>
              <span class='author'>By: <a href='#'>$penulis</a></span>
              <span class='category'> <a href='#'>$judul</a></span>
              <span class='date'>Posted: <a href='#'>$tglindo</a></span>
          </div>";

$show .= "<div class='post_desc'>";
$show .= html_entity_decode($textcontent);
$show .= "</div>";




  return $show;
            
  
}

function getPostPengumuman($content){
$CI = & get_instance();
  // print_r($content);
  $penulis = $content["penulis"];
  $lastupdate = $content["lastupdate"]; 
  // 2020-01-02 12:13:00
  $tglindo = tglHariIndonesia(substr($lastupdate,0,10));
  $judul = $content["judul"];

  $textcontent = $content["textcontent"]; 
  $contentgambar = $content["contentgambar"]; 


  $show = "";

  $show .= "<h1>$judul</h1>";
  $show .="<div class='meta'>
            <span class='author'>By: <a href='#'>$penulis</a></span>
            <span class='category'> <a href='#'>$judul</a></span>
            <span class='date'>Posted: <a href='#'>$tglindo</a></span>
          </div>";
  $temp_id = $content["temp_id"];
  $gambar = $CI->db->query("select * from t_albumdet where temp_id=$temp_id and isdeleted=0")->result_array();
  foreach($gambar as $g){
    $gbr = $g["gambar"];
    $urlgambar = base_url()."assets/images/lampiran/".$gbr;
    $show  .= "<div class='post_thumb'>
                  <img src='$urlgambar' alt='' />
               </div>";
  }

   






$show .= "<div class='post_desc'>";
$show .= html_entity_decode($textcontent);
$show .= "</div>";




  return $show;
            
  
}

function getPostSingle($content){

  $CI = & get_instance();
    // print_r($content);
    $penulis = $content["penulis"];
    $lastupdate = $content["lastupdate"]; 
    // 2020-01-02 12:13:00
    $tglindo = tglHariIndonesia(substr($lastupdate,0,10));
    $judul = $content["judul"]; 
    $ytheader = $content["ytheader"]; 
    $fotoheader = $content["fotoheader"]; 
    $idjeniscontent = $content["idjeniscontent"]; 
    $pdffile = $content["pdffile"]; 
    $textcontent = $content["textcontent"]; 
    $contentgambar = $content["contentgambar"]; 
    $temp_id = $content["temp_id"]; 

    /*
    Jenis Content = 
    1. Preview Gambar
    2. Preview PDF
    3. Text
    */
    $show = "";

    $show .= "<h1>$judul</h1>";
    if($ytheader=="Y"){
      $urlgambar = base_url()."assets/images/lampiran/".$fotoheader;
       $show  .= "<div class='post_thumb'>
                     <img src='$urlgambar' alt='' />
                  </div>";
    }


    if($idjeniscontent=="1"){
        $urlgambar = base_url()."assets/images/lampiran/".$contentgambar;
        $show  .= "<div class='post_thumb'>
                      <img src='$urlgambar' alt='' />
                   </div>";
    }

    $show .="<div class='meta'>
                <span class='author'>By: <a href='#'>$penulis</a></span>
                <span class='category'> <a href='#'>$judul</a></span>
                <span class='date'>Posted: <a href='#'>$tglindo</a></span>
            </div>";

   

    if($idjeniscontent=="3"){
        $show .= "<div class='post_desc'>";
        $show .= strip_tags(html_entity_decode($textcontent));
        $show .= "</div>";
    }

    $temp_id = $content["temp_id"];
    $gambar = $CI->db->query("select * from t_albumdet where temp_id=$temp_id and isdeleted=0")->result_array();
    foreach($gambar as $g){
      $gbr = $g["gambar"];
      $urlgambar = base_url()."assets/images/lampiran/".$gbr;
      $show  .= "<div class='post_thumb'>
                    <img src='$urlgambar' alt='' />
                  </div>";
    }



    if($idjeniscontent=="2"){
        //<embed src="file_name.pdf" width="800px" height="2100px" />
        $urlpdf = base_url()."berkas/gambar/".$pdffile;
        $show .= "<div class='post_desc'>";
        $show .= "<embed src='$urlpdf' width='769px' height='2100px' />";
        $show .= "</div>";
    }

    return $show;
						  
				/*
                        <div class='post_thumb'>
                            <img src='img/news/thumb_01.jpg' alt='' />
                        </div>
                        <!--end post thumb-->
                        <div class='meta'>
                            <span class='author'>By: <a href='#'>Alexandra Jenmi</a></span>
                            <span class='category'> <a href='#'>Indesign</a></span>
                            <span class='date'>Posted: <a href='#'>January 24, 2015</a></span>
                        </div>
                        <!--end meta-->
                        <h1>Incredible standard post Image</h1>
                        <div class='post_desc'>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure
                                dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                                Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt
                                mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit
                                voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo
                                inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim
                                ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed quia consequuntur
                                magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro quisquam est, qui
                                dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed quia non numquam
                                eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat voluptatem.</p>
                            <div class='block_quate'>
                                <p>“Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                                    incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                    exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute
                                    irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla
                                    pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia
                                    deserunt”</p>
                            </div>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure
                                dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                                Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt</p>

                            <p>mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit
                                voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo
                                inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim
                                ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit, sed</p>

                            <p>quia consequuntur magni dolores eos qui ratione voluptatem sequi nesciunt. Neque porro
                                quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed
                                quia non numquam eius modi tempora incidunt ut labore et dolore magnam aliquam quaerat
                                voluptatem.</p>
                                */
}
function getUrl($idjenishalaman,$temp_id){
  $CI = & get_instance();
  /*
  "1"	"HOME"
  "3"	"HALAMAN INFORMASI"
  "4"	"DAFTAR BERITA"
  "5"	"DAFTAR VIDEO"
  "6"	"GALERI"
  "7"	"ALBUM GALERI"
  "8"	"NAVIGASI MENU"
  "9"	"KRITIK DAN SARAN"
  */
  $url = "";
  if($idjenishalaman=="3"){ 
     $t = $CI->db->query("select slug from t_singlepage where temp_id=$temp_id")->row_array();
    //  $slug = $t["slug"];
     $url = isset($t["slug"]) ?  base_url()."main/".$t["slug"] : "#";

  }elseif($idjenishalaman=="1"){
    $url = base_url();
  }elseif($idjenishalaman=="4"){
    $t = $CI->db->query("select b.slug as slugjenishalaman,a.slug from menuwebsite a 
                         left join m_jenishalaman b on a.idjenishalaman=b.id  where a.temp_id=$temp_id")->row_array();
    $slug = $t["slug"];
    $slugjenishalaman = $t["slugjenishalaman"];

    //$route['main/(:any)/(:any)'] = 'Homemanado/$1/$2'; //r
    $url = base_url()."main/".$slugjenishalaman."/".$slug;

  }elseif($idjenishalaman=="6"){
    $t = $CI->db->query("select b.slug as slugjenishalaman,a.slug from menuwebsite a 
    left join m_jenishalaman b on a.idjenishalaman=b.id  where a.temp_id=$temp_id")->row_array();
    $slug = $t["slug"];
    $slugjenishalaman = $t["slugjenishalaman"];

    //$route['main/(:any)/(:any)'] = 'Homemanado/$1/$2'; //r
    $url = base_url()."foto/".$slug;

  }elseif($idjenishalaman=="7"){
    $t = $CI->db->query("select b.slug as slugjenishalaman,a.slug from menuwebsite a 
    left join m_jenishalaman b on a.idjenishalaman=b.id  where a.temp_id=$temp_id")->row_array();
    $slug = $t["slug"];
    $slugjenishalaman = $t["slugjenishalaman"];

    //$route['main/(:any)/(:any)'] = 'Homemanado/$1/$2'; //r
    $url = base_url()."album-foto/".$slug;

  }

  return $url;
}
function menuwebsite(){

    $CI = & get_instance();
    //cek level 1
    $menulev1 = $CI->db->query('select * from menuwebsite where level=1 and isdeleted=0 order by urutlev1 asc ')->result_array();
    $menu = '';
    foreach($menulev1 as $lev1){
        $active = '';
        $id = $lev1["id"];
        $menu1 = $lev1['menuwebsite'];
        $punyaSub = $lev1['punyaSub'];
        $dropdown = ($punyaSub=='Y') ? 'dropdown' : '';
        $classdropdown = ($punyaSub=="Y") ? "class='dropdown-toggle' data-toggle='dropdown' role='button' aria-haspopup='true' aria-expanded='false'" : "";

        $temp_id = $lev1["temp_id"];
        $idjenishalaman = $lev1["idjenishalaman"];
        $link = getUrl($idjenishalaman,$temp_id);
        // echo "$menu1 adalah $link ,jenishalaman $idjenishalaman<br>";
        $menu .= "<li class='$active $dropdown'>
                 ";
        $menu .= "<a href='$link' $classdropdown >$menu1</a>
                  ";

            if($punyaSub=="Y"){
                $menu .= " <ul class='dropdown-menu'>
                           ";
                $second = $CI->db->query("select a.*,b.nama as jenishalaman from menuwebsite a 
                                            left join m_jenishalaman b on a.idjenishalaman=b.id
                                            where a.level=2 
                                            and a.isdeleted=0 and a.parent='$id' and a.isdeleted=0 order by a.urutlev2 asc")->result_array();
                       foreach($second as $sc){
                           $id2 = $sc["id"];
                           $menu2 = $sc['menuwebsite'];
                           $punyaSub2 = $sc['punyaSub'];
                           $dropdown2 = ($punyaSub2=='Y') ? 'dropdown' : '';
                           $classdropdown2 = ($punyaSub2=="Y") ? "class='dropdown-toggle' data-toggle='dropdown' role='button' aria-haspopup='true' aria-expanded='false'" : "";

                           $menu .= "<li class='$active $dropdown2'>
                                     ";
                           $temp_id2 = $sc["temp_id"];
                           $idjenishalaman2 = $sc["idjenishalaman"];              
                           $link2 = getUrl($idjenishalaman2,$temp_id2);
                           $menu .= "<a href='$link2' $classdropdown2 >$menu2</a>
                                     ";

                           //start
                           if($punyaSub2=="Y"){
                            $menu .= " <ul class='dropdown-menu'>";
                            $three = $CI->db->query("select a.*,b.nama as jenishalaman from menuwebsite a 
                                                        left join m_jenishalaman b on a.idjenishalaman=b.id
                                                        where a.level=3 
                                                        and a.isdeleted=0 and a.parent='$id2' and a.isdeleted=0 order by a.urutlev3 asc")->result_array();
                                   foreach($three as $th){
                                       $id3 = $th["id"];
                                       $menu3 = $th['menuwebsite'];
                                       $punyaSub3 = $th['punyaSub'];
                                       $dropdown3 = ($punyaSub3=='Y') ? 'dropdown' : '';
                                    //    $classdropdown3 = ($punyaSub=="Y") ? "class='dropdown-toggle' data-toggle='dropdown' role='button' aria-haspopup='true' aria-expanded='false'" : "";
                                       $classdropdown3 = ($punyaSub=="Y") ? "" : "";
            
                                       $menu .= "<li class='$active $dropdown3'>";
                                       $menu .= "<a href='#' $classdropdown3 >$menu3</a>";
            
                                       
                                       $menu .= "</li>";
                                   }
            
                            $menu .= " </ul'>";
                        }
                           //finish


                           $menu .= "</li>
                                   ";
                       }

                $menu .= " </ul>
                          ";
            }

        $menu .= "</li>
                 ";


    }
    return $menu;
   
}

function getSlug($temp_id,$jenis="single",$judul=""){
  $CI = & get_instance();
  $cek = $CI->db->query("select * from menuwebsite where temp_id=$temp_id")->row_array();
  $level = $cek["level"];
  if($level=="1"){
    $slug = $cek["menuwebsite"];
  }elseif($level=="2"){
    $parent = $cek["parent"];
    $cek2 = $CI->db->query("select * from menuwebsite where id='$parent'")->row_array();
    $slugp = $cek2["menuwebsite"];
    $slug  = $slugp." ".$cek["menuwebsite"];

  }elseif($level=="3"){
    $parent = $cek["parent"];
    $cek2 = $CI->db->query("select * from menuwebsite where id='$parent'")->row_array();
    $slugp = $cek2["menuwebsite"];
    $parentp = $cek2["parent"];
    $cek3 =  $CI->db->query("select * from menuwebsite where id='$parentp'")->row_array();
    $slugpp = $cek3["menuwebsite"];
    $slug = $slugpp." ".$slugp." ".$cek["menuwebsite"];
  }

  $slug = strtolower($slug);
  $slug = str_replace(" ","-",$slug);

  if($jenis=="list"){
     $judul = strtolower($judul);
     $judul = str_replace(" ","-",$judul);
     $slug = $slug ."-".$judul;
  }

  return $slug;

}

function getNamaListPage($temp_id){
  $CI = & get_instance();
  $cek = $CI->db->query("select * from menuwebsite where temp_id=$temp_id")->row_array();
  $level = $cek["level"];
  if($level=="1"){
    $slug = $cek["menuwebsite"];
  }elseif($level=="2"){
    $parent = $cek["parent"];
    $cek2 = $CI->db->query("select * from menuwebsite where id='$parent'")->row_array();
    $slugp = $cek2["menuwebsite"];
    $slug  = $slugp." ".$cek["menuwebsite"];

  }elseif($level=="3"){
    $parent = $cek["parent"];
    $cek2 = $CI->db->query("select * from menuwebsite where id='$parent'")->row_array();
    $slugp = $cek2["menuwebsite"];
    $parentp = $cek2["parent"];
    $cek3 =  $CI->db->query("select * from menuwebsite where id='$parentp'")->row_array();
    $slugpp = $cek3["menuwebsite"];
    $slug = $slugpp." ".$slugp." ".$cek["menuwebsite"];
  }

  $slug = strtoupper($slug);
  // $slug = str_replace(" ","-",$slug);

  return $slug;

}



function buttonJenisHalaman($idjenishalaman,$temp_idmenu){
  $CI = & get_instance();
  $c = $CI->db->query("select controller from m_jenishalaman where id='$idjenishalaman'")->row_array();
  $controller = $c["controller"];
  $link = "";
  $button = "";
  if($controller=="none"){
      $link = "";
      $button = "";
  }elseif($controller=="Singlepage"){
      $link = base_url()."hq/$controller/explore/$temp_idmenu";
      $button = "<a href='$link' class='btn btn-success btn-xs'>Kelola</a>";
  }elseif($controller=="Listpage"){
      $link = base_url()."hq/$controller/index/$temp_idmenu";
      $button = "<a href='$link' class='btn btn-success btn-xs'>Kelola</a>";
  }elseif($controller=="Albumgaleri"){
    $link = base_url()."hq/$controller/index/$temp_idmenu";
    $button = "<a href='$link' class='btn btn-success btn-xs'>Kelola</a>";
   }else{
    $link = base_url()."hq/$controller/explore/$temp_idmenu";
    $button = "<a href='$link' class='btn btn-success btn-xs'>Kelola</a>";
  }

 

  return $button;

}
function getJmlDilihat($idjenishalaman,$temp_idmenu){
  $CI = & get_instance();
  $c = $CI->db->query("select controller from m_jenishalaman where id='$idjenishalaman'")->row_array();
  $controller = isset($c["controller"]) ? $c["controller"] : "";
  $link = "";
  $button = "";
  if($controller=="none"){
      $link = "";
      $button = "";
  }elseif($controller=="Singlepage"){
       $cek = $CI->db->query("select jmldilihat from t_singlepage where temp_id=$temp_idmenu")->row_array();
       $jmldilihat = isset($cek["jmldilihat"]) ? $cek["jmldilihat"] : "";
  }elseif($controller=="Listpage"){
       $cek = $CI->db->query("select jmldilihat from t_listpage where temp_id=$temp_idmenu")->row_array();
       $jmldilihat = isset($cek["jmldilihat"]) ? $cek["jmldilihat"] : "";
  }elseif($controller=="Albumgaleri"){
       $cek = $CI->db->query("select jmldilihat from t_galeri where temp_id=$temp_idmenu")->row_array();
       $jmldilihat = isset($cek["jmldilihat"]) ? $cek["jmldilihat"] : "";
}else{
       $jmldilihat = "0";
  }

 

  return $jmldilihat;

}