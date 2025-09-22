<?php
class Tools extends CI_Controller
{

    public $master;
    function __construct()
    {
        parent::__construct();
        // chek_session();
    }
// GenerateReport
    function GenerateReportPenjualanSales(){

        if (php_sapi_name() !== 'cli') {
            die("This script can only be run from the command line.");
        }

       

        $idregional = getenv('ID_REGIONAL');
        $idarea = getenv('ID_AREA');
        $idteamleader = getenv('ID_TEAM_LEADER');
        $idsales = getenv('ID_SALES');
        $datefrom = getenv('DATE_FROM');
        $dateto = getenv('DATE_TO');
        $opsitampil = getenv('OPSI_TAMPIL');
        $idprovinsi = getenv('ID_PROVINSI');
        $idkabupaten = getenv('ID_KABUPATEN');
        $idkecamatan = getenv('ID_KECAMATAN');
        $idkelurahan = getenv('ID_KELURAHAN');
        $iduser = getenv('ID_USER');
        $idlevel = getenv('ID_LEVEL');
        $idjabatan = getenv('ID_JABATAN');


        ProsesGenerateReportPenjualanSales($idregional,$idarea,$idteamleader,$idsales,$datefrom,$dateto,$opsitampil,$idprovinsi,$idkabupaten,$idkecamatan,$idkelurahan,$idlevel,$iduser,$idjabatan);

    }


    function rekalkulasiKhusus()
    {
        $ky = $this->db->query("select * from t_stokspgdet where temp_id=75988 and isdeleted=0 ");
        foreach ($ky->result_array() as $k) {

            $qty = $k["qty"];
            $jenis = "penjualan";
            $idbarang = $k["idbarang"];

            //cek id tabel t_stokspgdet 
            $cekMas = $this->db->query("select temp_id from t_stokawalspg where temp_idcheckin =75953")->row_array();

            // echo "temp_idcheckin $temp_idcheckin";
            $temp_idStok = $cekMas["temp_id"];
            // echo "tempidstok $temp_idStok";
            $cekDet = $this->db->query("select id from t_stokspgdet where idbarang='$idbarang' and temp_id=$temp_idStok and isdeleted=0")->row_array();
            $idstokspgdet = $cekDet["id"];


            $recal = rekalkulasiStokSPG($idstokspgdet, $jenis, $qty);

            // print_r($recal);
            $detStokSpg["stokawal"] = $recal["stokawal"];
            $detStokSpg["barangdatang"] = $recal["barangdatang"];
            // $detStokSpg["returbarang"] = $recal["returbarang"];
            $detStokSpg["stokakhir"] = $recal["stokakhir"];
            $detStokSpg["penjualan"] = $recal["penjualan"];

            $this->db->where("id", $idstokspgdet);
            $this->db->update("t_stokspgdet", $detStokSpg);
        }
    }

    function cekinputanstokawal()
    {
        $temp_idcheckin = $this->input->post("temp_idcheckin");
        $jenis = $this->input->post("jenis");
        $hasil = cekInputanStok($temp_idcheckin, $jenis);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function cekJarak()
    {
        $latitude1 = "-7.548643";
        $longitude1 =  "110.604843";
        $latitude2 = "-7.549089";
        $longitude2 = "110.605249";
        getInfoUser("12");

        $data = cekBetweenPoint($latitude1, $longitude1, $latitude2, $longitude2);
        print_r($data);



        // echo $jarak = distance($lat_user,$lng_user,$lat_toko,$lng_toko,"meter");
        // echo "<br>";
        // echo $jarak = distance($lat_user,$lng_user,$lat_toko,$lng_toko,"kilometers");
        // echo "<br>";
        // $jarak = getMeter($lat_user,$lng_user,$lat_toko,$lng_toko);

        // if (($latitude1 == $latitude2) && ($longitude1 == $longitude2)) { return 0; } // distance is zero because they're the same point
        // $p1 = deg2rad($latitude1);
        // $p2 = deg2rad($latitude2);
        // $dp = deg2rad($latitude2 - $latitude1);
        // $dl = deg2rad($longitude2 - $longitude1);
        // $a = (sin($dp/2) * sin($dp/2)) + (cos($p1) * cos($p2) * sin($dl/2) * sin($dl/2));
        // $c = 2 * atan2(sqrt($a),sqrt(1-$a));
        // $r = 6371008; // Earth's average radius, in meters
        // $d = $r * $c;
        // echo $d;
        // echo "<br>";

        // $cekFunction2 = $this->getDistanceBetweenPoints($latitude1,$longitude1,$latitude2,$longitude2);
        //  print_r($cekFunction2);
        // return $d; // distance, in meters

    }

    function getDistanceBetweenPoints($lat1, $lon1, $lat2, $lon2)
    {
        $theta = $lon1 - $lon2;
        $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
        $miles = acos($miles);
        $miles = rad2deg($miles);
        $miles = $miles * 60 * 1.1515;
        $feet = $miles * 5280;
        $yards = $feet / 3;
        $kilometers = $miles * 1.609344;
        $meters = $kilometers * 1000;
        return compact('miles', 'feet', 'yards', 'kilometers', 'meters');
    }

    public function cekNewTempId()
    {
        $temp_id = cek_id_new();
        echo "ini temp_id baru " . $temp_id;
    }

    public function updateYTMain()
    {
        //cek User 
        $user = $this->db->query("select id,ytmaindistributor from m_user where ispegawai='Y'")->result();
        foreach ($user as $s) {
            $idsales_asdivisi = $s->id;
            $ytmaindistributor = ($s->ytmaindistributor == "Y") ? 1 : 0;

            $this->db->query("update t_penjualanproduk set ytmaindistributor='$ytmaindistributor' where idsales_asdivisi='$idsales_asdivisi' ");
            echo "Masook $idsales_asdivisi";
            echo "<br>";
            /*
            //cek ytmaindistributor 
            $dts = $this->db->query("select ytmaindistributor from m_user where id='$idsales_asdivisi'")->row_array();
            $ytmaindistributor = ($dts["ytmaindistributor"] =="Y") ? 1 :0;

            $data["ytmaindistributor"] = $ytmaindistributor;


            */
            //update t_penjualanproduk 
        }
    }

    public function updateBBPostingO()
    {
        $query = $this->db->query("SELECT a.temp_id,b.idsales_asdivisi,b.grandtotal,month(b.tglinvoice) as bulan,year(b.tglinvoice) as tahun FROM t_penjualanprodukdet a LEFT JOIN t_penjualanproduk b ON a.temp_id=b.temp_id 
        WHERE a.isdeleted=0 AND b.isdeleted=0 AND b.status='C' AND a.status='O' and month(b.tglinvoice)='3' and year(b.tglinvoice)='2022'")->result_array();

        $akunjual = getAkunBB("kaspenjualansales");
        foreach ($query as $q) {
            $grandtotal = $q["grandtotal"];
            $bulan = $q["bulan"];
            $tahun = $q["tahun"];
            $temp_id = $q["temp_id"];
            $idsales_asdivisi = $q["idsales_asdivisi"];

            $this->db->query("update det_bukubesar set nominal=$grandtotal where temp_id=$temp_id and idakun='$akunjual' and iddivisi='$idsales_asdivisi'");
            kalkulasiBBBulanan($akunjual, "3", "2022", $idsales_asdivisi);
            echo "done <br>";

            //kalkulasi 


            //update di bukubesar


        }
    }

    public function tembakBukuBesarMTR()
    {

        //acuan buku besar = kaspenjualansales;
        //cek semua user 
        $users = $this->db->query("select id,namadepan,namabelakang from m_user where ispegawai='Y' and isdeleted=0")->result_array();
        $akunjual = getAkunBB("kaspenjualansales");
        $no = 0;
        foreach ($users as $u) {
            $iddivisi = $u["id"];
            //cek saldo akhir bulan februari 2022

            // kalkulasiBBBulanan($idakun, $bulan, $tahun, $iddivisi);
            /*
              Set Kosongi Saldo Akhir Januari 
              Hitung Ulang kalkulasi bulanan februari
              HitungUlang kalkulasi Bulanan maret

            */

            //kosongi saldo akhir januari 
            $cek1 = $this->db->query("select ifnull(s_akhir,0) as s_akhir from bb_bulanan where bulan='1' and tahun='2022' and iddivisi='$iddivisi' and idakun='$akunjual'")->row_array();
            $s_akhir_jan = $cek1["s_akhir"];
            if ($s_akhir_jan > 0) {
                //kosongi 
                $this->db->query("update bb_bulanan set s_akhir=0 where bulan='1' and tahun='2022' and iddivisi='$iddivisi' and idakun='$akunjual'");
                //kalkulasi bulan feb 
                kalkulasiBBBulanan($akunjual, "2", "2022", $iddivisi);
                kalkulasiBBBulanan($akunjual, "3", "2022", $iddivisi);

                echo "finish $u[namadepan] $u[namabelakang]<br>";
            }
        }
    }


    public function getSaldoAkhirAwal()
    {

        //acuan buku besar = kaspenjualansales;
        //cek semua user 
        $users = $this->db->query("select id,namadepan,namabelakang from m_user where ispegawai='Y' and isdeleted=0")->result_array();
        $akunjual = getAkunBB("kaspenjualansales");
        $no = 0;
        foreach ($users as $u) {
            $iddivisi = $u["id"];
            //cek saldo akhir bulan februari 2022
            $dtbb = [];
            $dtbb["idakun"] = $akunjual;
            $dtbb["iddivisi"] = $iddivisi;

            $bb_bulan1 = $dtbb;
            $bb_bulan1["bulan"] = 1;
            $bb_bulan1["tahun"] = 2022;

            $this->db->select("s_awal,debet,kredit,s_akhir");
            $bulan1 = $this->db->get_where("bb_bulanan", $bb_bulan1)->row_array();

            $s_awal_bulan1 = $bulan1["s_awal"];
            $debet_bulan1 = $bulan1["debet"];
            $kredit_bulan1 = $bulan1["kredit"];

            $s_akhir_bulan1 = $s_awal_bulan1 + $debet_bulan1 - $kredit_bulan1;

            $updbulan1 = [];
            $updbulan1["s_akhir"] = $s_akhir_bulan1;

            $this->db->where($bb_bulan1);
            $this->db->update("bb_bulanan", $updbulan1);

            // echo $this->db->last_query();

            // $s_akhir_feb = $feb["s_akhir"];

            //update ke maret 
            $bb_bulan2 = $dtbb;
            $bb_bulan2["bulan"] = 2;
            $bb_bulan2["tahun"] = 2022;

            $upd = [];
            $upd["s_awal"] = $s_akhir_bulan1;

            $this->db->where($bb_bulan2);
            $this->db->update("bb_bulanan", $upd);

            $no++;
            echo "<br>$no . Update Kas Penjualan Awal Maret $u[namadepan] $u[namabelakang] = " . convMoneyCustom($s_akhir_bulan1, 0) . "<br>";
        }
    }

    public function saverotateimage()
    {
        $rotation = $this->input->post("rotation");
        $namafile = $this->input->post("namafile");

        if ($rotation == -90 || $rotation == 270) {
            $rotation = 90;
        } elseif ($rotation == -180 || $rotation == 180) {
            $rotation = 180;
        } elseif ($rotation == -270 || $rotation == 90) {
            $rotation = 270;
        }

        header('Content-type: image/png');

        $path = FCPATH . "assets/images/lampiran/" . $namafile;
        $source = imagecreatefromjpeg($path);
        $rotate = imagerotate($source, $rotation, 0);

        imagejpeg($rotate, $path);

        $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function exportbuatform()
    {
        $temp_id = $this->uri->segment(3);
        // echo "ini temp_id $temp_id";

        $datamaster         = $this->db->query("select * from t_buatform where temp_id=$temp_id")->row_array();
        $dataform           = [];
        $dataform["master"] = $datamaster;

        $detsub1            = $this->db->query("select * from t_buatformdet where temp_id=$temp_id and isdeleted=0")->result_array();

        $detail         = [];
        foreach ($detsub1 as $ds) {
            $detail_content = [];
            $detail_content["detail"] = $ds;

            $idparent = $ds["id"];
            $detsub1 = $this->db->query("select * from t_buatformdetrow where idparent=$idparent and isdeleted=0 order by nourut asc ")->result_array();
            $detail_content["subdetail"] = $detsub1;

            $detail[] = $detail_content;
        }

        $dataform["detail"] = $detail;




        /*
         $hasil = array (
             "master" => ..., 
             "detail" => 
                         array(
                                "row" => datarow 
                                 "subdetail" => .... 
                         ),
                         array(
                                "row" => datarow 
                                 "subdetail" => .... 
                         ),

         )


        */






        $namatabel = $datamaster["namatabel"];
        file_put_contents("json/armaster.json", json_encode($dataform));

        //t_buatform 
        //t_buatformdet
        //t_buatformdetrow

        // file_put_contents("json/armaster.json",json_encode($armaster));


        $this->load->helper('download');
        $data = file_get_contents('./json/armaster.json');
        force_download("$namatabel.json", $data);
    }

    public function uploadbuatform()
    {
        //link for phpspreadsheet --> https://www.warungbelajar.com/membuat-laporan-excel-dengan-phpspreadsheet-di-codeigniter.html

        $fileName = $_FILES["file"]["name"];
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp = $_FILES["file"]["tmp_name"];
        $fileType = $_FILES["file"]["type"];
        $fileSize = $_FILES["file"]["size"];

        $Sukses = "Y";
        $Pesan  = "";

        // print_r($_FILES);

        // $file       = date("YmdHis")."_".$fileName;
        // $nmfile     = $file . '.' . $extension;
        $filetujuan = "json_import/" . $fileName;
        $Sukses     = "Y";
        $Pesan      = "";

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $buatform = json_decode(file_get_contents($filetujuan), true);

            $namatabel = $buatform["master"]["namatabel"];
            $cek = $this->db->query("SHOW TABLES LIKE '%$namatabel%' ")->num_rows();
            if ($cek == -1) {
                $Sukses = "T";
                $Pesan = "Nama Tabel $namatabel sdh ada";
            }

            if ($Sukses == "Y") {
                $new_temp_id         = cek_id();
                $dtmaster            = $buatform["master"];
                unset($dtmaster["id"]);
                $dtmaster["temp_id"] = $new_temp_id;
                $dtmaster["created"] = date("Y-m-d H:i:s");
                $dtmaster["useri"]   = $this->session->userdata("username");

                $this->db->set('id', 'UUID()', FALSE);
                $this->db->insert("t_buatform", $dtmaster);

                $detail = $buatform["detail"];

                foreach ($detail as $det) {
                    $datadetail = $det["detail"];
                    $datadetail["temp_id"] = $new_temp_id;
                    unset($datadetail["id"]);
                    $this->db->insert("t_buatformdet", $datadetail);

                    $idparent = $this->db->insert_id();

                    $subdetail = $det["subdetail"];
                    foreach ($subdetail as $sub) {

                        $subdet = $sub;
                        $subdet["idparent"] = $idparent;
                        $subdet["temp_id"] = $new_temp_id;
                        unset($subdet["id"]);
                        $this->db->insert("t_buatformdetrow", $subdet);
                    }
                }
            }


            // print_r($armasterfromfile);

            $hasil    = array('Sukses' => $Sukses, 'Pesan' => $Pesan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    function getGeoJSON()
    {

        $query = "select a.id as id, a.nama as kelurahan, b.nama as kecamatan, c.nama as kabupaten ,
                  d.nama as provinsi, a.geojson as geojson
                  from m_kelurahan a 
                  left join m_kecamatan b on a.idkecamatan = b.id 
                  left join m_kabupaten c on b.idkabupaten = c.id 
                  left join m_provinsi d on c.idprovinsi = d.id
                  where d.id=11 
                  order by a.geojson,c.id,b.id,a.id asc";

        $data = $this->db->query($query)->result();
        $allvillages = file_get_contents('assets/Indonesia_villages.json');
        $json = json_decode($allvillages);

        echo "<table border='1px'>";
        echo "<tr>
               <td>No</td>
               <td>ID</td>
               <td>Prov</td>
               <td>Kab</td>
               <td>Kec</td>
               <td>Kel</td>
               <td>Result</td>
               <td>JSON</td>
             </tr>";

        $notfound = 0;
        foreach ($data as $index => $dt) {
            $provinsi   = $dt->provinsi;
            $kabupaten  = str_replace("KABUPATEN ", "", $dt->kabupaten);

            $kecamatan  = $dt->kecamatan;
            $kelurahan  = $dt->kelurahan;

            $id = $dt->id;

            $color = "red";
            $result = 0;
            $xx = 0;

            $prop = "";
            $kab = "";
            $kec = "";
            $kel = "";
            $geojson = '';

            if ($kabupaten == "LEBAK") {
                if ($kecamatan == "GUNUNG KENCANA") {
                    $kecamatan = "GUNUNGKENCANA";
                }
            }

            if ($kabupaten == "TANGERANG") {
                if ($kecamatan == "PASARKEMIS") {
                    $kecamatan = "PASAR KEMIS";
                }

                if ($kecamatan == "MEKAR BARU") {
                    $kecamatan = "MEKARBARU";
                }
            }

            if ($kabupaten == "SERANG") {
                if ($kecamatan == "GUNUNG SARI") {
                    $kecamatan = "GUNUNGSARI";
                }

                if ($kecamatan == "TUNJUNG TEJA") {
                    $kecamatan = "TUNJUNGTEJA";
                }

                if ($kecamatan == "PULO AMPEL") {
                    $kecamatan = "PULOAMPEL";
                }

                if ($kecamatan == "LEBAK WANGI") {
                    $kecamatan = "LEBAK WANGI";
                }


                if ($kecamatan == "PABUARAN") {

                    if ($kelurahan == "TALAGA WARNA") {
                        $kelurahan = "TALAGAWARNA";
                    }
                }
            }

            if ($kabupaten == "KOTA TANGERANG") {
                if ($kecamatan == "JATI UWUNG") {
                    $kecamatan = "JATIUWUNG";
                }
            }

            if ($kabupaten == "KOTA CILEGON") {
                $kabupaten = "CILEGON";
            }

            if ($kabupaten == "KOTA TANGERANG SELATAN") {
                $kabupaten = "TANGERANG SELATAN";
            }

            if ($kabupaten == "KOTA TANGERANG SELATAN") {
                $kabupaten = "TANGERANG SELATAN";
            }

            // LOOP THROUGH JSON
            foreach ($json->features as $i => $feature) {
                $json_provinsi = $feature->properties->NAME_1;
                $json_kabupaten = $feature->properties->NAME_2;
                $json_kecamatan = $feature->properties->NAME_3;
                $json_kelurahan = $feature->properties->NAME_4;

                if (
                    strtolower($provinsi) == strtolower($json_provinsi) &&
                    strtolower($kabupaten) == strtolower($json_kabupaten) &&
                    strtolower($kecamatan) == strtolower($json_kecamatan) &&
                    strtolower($kelurahan) == strtolower($json_kelurahan)
                ) {
                    // $result = $feature;
                    $result = 1;
                    $color = "green";
                    $geojson = json_encode($feature);
                    // echo "asiiik ketemu <br>";

                    $prop = strtolower($json_provinsi);
                    $kab = strtolower($json_kabupaten);
                    $kec = strtolower($json_kecamatan);
                    $kel = strtolower($json_kelurahan);

                    break;
                }
            }

            if ($result == 0) {
                $notfound++;
            }

            echo "<tr>
                    <td>" . $index . "</td>
                    <td>" . $id . "</td>
                    <td>" . strtolower($provinsi) . " vs " . strtolower($prop) . "</td>
                    <td>" . strtolower($kabupaten) . " vs " . strtolower($kab) . "</td>
                    <td>" . strtolower($kecamatan) . " vs " . strtolower($kec) . "</td>
                    <td>" . strtolower($kelurahan) . " vs " . strtolower($kel) . "</td>
                    <td style='background:$color'>" . $result . "</td>
                    <td>" . $dt->geojson . "</td>
                </tr>";

            // INSERT INTO DB
            // $q = "update m_kelurahan set geojson = '$geojson' where id = $id";
            // $this->db->query ($q);
        }

        echo "</table>";

        echo "<br>, Mbak Ika yang enggak ktemu : $notfound";


        // // Get input
        // $provinsi   = $this->input->post('provinsi');
        // $kabupaten  = $this->input->post('kabupaten');
        // $kecamatan  = $this->input->post('kecamatan');
        // $kelurahan  = $this->input->post('kelurahan');

        // // Test form
        // echo '
        //     <form method="POST">
        //         <input type="text" name="provinsi" placeholder="provinsi" value="'.$provinsi.'"><br>
        //         <input type="text" name="kabupaten" placeholder="kabupaten" value="'.$kabupaten.'"><br>
        //         <input type="text" name="kecamatan" placeholder="kecamatan" value="'.$kecamatan.'"><br>
        //         <input type="text" name="kelurahan" placeholder="kelurahan" value="'.$kelurahan.'"><br>
        //         <button>OKE MAN</button>
        //     </form>
        // ';

        // // WARNING! READING HUGE FILE
        // $allvillages = file_get_contents('assets/Indonesia_villages.json');
        // $json = json_decode($allvillages);

        // // echo $provinsi.'<br>';
        // echo $kabupaten.'<br>';
        // echo $kecamatan.'<br>';
        // echo $kelurahan.'<hr>';

        // // MAIN LOOP
        // $result = 'Data not found';
        // foreach ($json->features as $i => $feature) {
        //     $json_provinsi = $feature->properties->NAME_1;
        //     $json_kabupaten = $feature->properties->NAME_2;
        //     $json_kecamatan = $feature->properties->NAME_3;
        //     $json_kelurahan = $feature->properties->NAME_4;

        //     // Match
        //     if (
        //         strtolower($provinsi) == strtolower($json_provinsi) &&
        //         strtolower($kabupaten) == strtolower($json_kabupaten) &&
        //         strtolower($kecamatan) == strtolower($json_kecamatan) &&
        //         strtolower($kelurahan) == strtolower($json_kelurahan)
        //     ) {
        //         $result = $feature;
        //         break;
        //     }
        // }

        // // RESULT
        // echo '<pre>';
        // print_r($result);
        // echo '</pre>';
    }

    public function copyBuatForm()
    {
        $temp_id = $this->uri->segment(3);
        $perkimdb = $this->load->database('perkim', TRUE); //set dulu di database

        //11902
        //buat temp_id baru
        //tabel2nya :  
        //1. t_buatform a =
        //2. t_buatformdet b = left join a.temp_id = b.temp_id
        //3. t_buatformdetrow c  left join c.idparent = b.id
        //4. temp_buatformdetrow d

        echo $temp_id;

        $temp_idnew = cek_id();
        $dtmaster = $perkimdb->query("select * from t_buatform where temp_id=$temp_id and isdeleted=0")->row_array();
        unset($dtmaster["id"]);
        unset($dtmaster["temp_id"]);
        $dtmaster["temp_id"] = $temp_idnew;
        $this->db->set('id', 'UUID()', FALSE);
        $this->db->insert("t_buatform", $dtmaster);

        echo "copy Form " . $dtmaster["judul"];


        $dtdetail = $perkimdb->query("select * from t_buatformdet where temp_id = $temp_id and isdeleted =0")->result_array();
        foreach ($dtdetail as $det) {

            $idparent = $det["id"];
            unset($det["id"]);
            unset($det["temp_id"]);

            $det["temp_id"] = $temp_idnew;
            $this->db->insert("t_buatformdet", $det);

            echo "masuk 2 <br>";

            $last_id = $this->db->insert_id();

            $detrow = $perkimdb->query("select * from t_buatformdetrow where idparent='$idparent' and isdeleted=0")->result_array();
            foreach ($detrow as $dr) {

                unset($dr["id"]);
                unset($dr["temp_id"]);
                unset($dr["idparent"]);

                $dr["temp_id"] = $temp_idnew;
                $dr["idparent"] = $last_id;

                $this->db->insert("t_buatformdetrow", $dr);

                echo "masuk sub 3";
            }
        }
    }

    public function updateYTProduksiStok()
    {
        $dtjual = $this->db->query("Select * from t_penjualanoutletdet ")->result_array();
        foreach ($dtjual as $d) {
            $iddetail = $d["id"];
            $id = $d["idbarang"];

            //cek idbarang ini ada di idikanoutlet m_barang yang kategorinya ikanproduksi 
            $idkelompokikanproduksi =  getIdKelompokBarang("IKAN PRODUKSI");
            $cek = $this->db->query("select * from m_barang 
                                     where idkelompok='$idkelompokikanproduksi' 
                                     and idikanoutlet = '$id'")->num_rows();


            $ytproduksi = "";
            if ($cek > 0) {
                $ytproduksi = "Y";
            } else {
                $ytproduksi = "T";
            }


            $this->db->query("update t_penjualanoutletdet set ytproduksi='$ytproduksi' where id='$iddetail'");
        }
    }

    public function updateLimitStok()
    {

        $this->db->select("a.*");
        $this->db->from("m_barang a");
        $this->db->join("m_jenisbarang b", "a.idjenis=b.id", "left");
        $this->db->join("m_merkbarang c", "a.idmerk=c.id", "left");
        $this->db->join("m_kelompokbarang d", "a.idkelompok=d.id", "left");
        $this->db->join("m_typebarang f", "a.idtype=f.id", "left");
        $this->db->join("m_satuanbarang g", "a.idsatuan=g.id", "left");
        $this->db->join("m_kategoribarang h", "a.idkategori=h.id", "left");
        $this->db->where('a.isdeleted', 0);

        $idkelompokikan = getIdKelompokBarang("STOK OUTLET");
        $this->db->where("d.id='$idkelompokikan'");

        $data = $this->db->get()->result_array();
        foreach ($data as $d) {
            $idbarang = $d["id"];
            $divisis = $this->db->query("select * from divisi where isdeleted=0")->result_array();


            foreach ($divisis as $dv) {
                $iddivisi = $dv["id"];
                $name = $dv["name"];

                $new["idbarang"] = $idbarang;
                $new["iddivisi"] = $iddivisi;
                $new["isdeleted"] = 0;
                $new["limit"] = rand(25, 50);

                $cek = $this->db->query("select id from limitstok where iddivisi='$iddivisi' and idbarang='$idbarang'")->num_rows();
                if ($cek == 0) {
                    $this->db->set('id', 'UUID()', FALSE);
                    $this->db->insert("limitstok", $new);
                } else {
                    $this->db->where(array("iddivisi" => $iddivisi, "idbarang" => $idbarang));
                    $this->db->update("limitstok", $new);
                }

                echo "done $name<br>";
                echo $this->db->last_query();
                echo "<br>";
            }
        }
    }

    public function getProvinsi()
    {
        $filter = $this->input->post();
        $this->db->select("a.id,a.nama as text")
            ->from("m_provinsi a")
            ->where(["a.isdeleted" => 0]);
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }
        $data["results"]       = $this->db->get()->result();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getKabupaten()
    {
        $filter = $this->input->post();
        $this->db->select("a.id,a.nama as text")
            ->from("m_kabupaten a")
            ->where(["a.isdeleted" => 0, "a.idprovinsi" => $filter["idprovinsi"]]);
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }
        $data["results"]       = $this->db->get()->result();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getKecamatan()
    {
        $filter = $this->input->post();
        $this->db->select("a.id,a.nama as text")
            ->from("m_kecamatan a")
            ->where(["a.isdeleted" => 0, "a.idkabupaten" => $filter["idkabupaten"]]);
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }
        $data["results"]       = $this->db->get()->result();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function getKelurahan()
    {
        $filter = $this->input->post();
        $this->db->select("a.id,a.nama as text")
            ->from("m_kelurahan a")
            ->where(["a.isdeleted" => 0, "a.idkecamatan" => $filter["idkecamatan"]]);
        if (isset($filter["q"])) {
            $this->db->like("a.nama", $filter["q"]);
        }
        $data["results"]       = $this->db->get()->result();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }




    // public function getKabupaten()
    // {
    //     $idprovinsi = $this->input->post("idprovinsi");
    //     $query      = "select a.id,a.nama as text from m_kabupaten a where a.isdeleted=0 and a.idprovinsi='$idprovinsi'";

    //     $hasil      = $this->db->query($query)->result_array();
    //     $hasil      = json_encode($hasil);

    //     $this->output
    //         ->set_content_type('application/json')
    //         ->set_output(json_encode($hasil));
    // }




    public function getKolam()
    {
        $temp_idproduksi = $this->input->post("temp_idproduksi");
        $d = $this->db->query("select * from t_produksi where temp_id=$temp_idproduksi")->row_array();
        $idkelompokkolam = $d["idkelompokkolam"];
        $query       = "select a.id,a.nama as text from m_kolam a where a.isdeleted=0 and a.idkelompokkolam='$idkelompokkolam'";
        $hasil       = $this->db->query($query)->result_array();
        $hasil       = json_encode($hasil);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    function compareBBStok()
    {
        $bulanawal = $this->uri->segment(3);
        $tahunawal = $this->uri->segment(4);
        $bulanakhir = $this->uri->segment(5);
        $tahunakhir = $this->uri->segment(6);

        $stok = $this->db->query("select * from m_barang where isdeleted=0")->result_array();

        $show = "<table border='1px'>
                  <tr>
                    <td>No</td>
                    <td>Nama</td>
                    <td>Qty1</td>
                    <td>Qt2</td>
                    <td>HargaPerpcs1</td>
                    <td>HargaPerpcs2</td>
                    <td>GrandTotal1</td>
                    <td>GrandTotal2</td>
                  </tr>";

        $no = 0;
        foreach ($stok as $s) {
            $no++;
            $idbarang = $s["id"];
            $nama = $s["nama"];
            $a1 = $this->db->query("select * from stok_bulanan where idbarang='$idbarang' and bulan=$bulanawal and tahun=$tahunawal")->row_array();
            $a2 = $this->db->query("select * from stok_bulanan where idbarang='$idbarang' and bulan=$bulanakhir and tahun=$tahunakhir")->row_array();

            $s_akhir1 = $a1["s_akhir"];
            $s_akhir2 = $a2["s_akhir"];
            $hargaperpcs1 = $a1["hargaperpcs"];
            $hargaperpcs2 = $a2["hargaperpcs"];
            $grandtotal1 = $a1["grandtotal"];
            $grandtotal2 = $a2["grandtotal"];

            $bg_sakhir = 0;
            $bg_hargaperpcs = 0;
            $bg_grandtotal = 0;


            if ($s_akhir1 != $s_akhir2) {
                $bg_sakhir = "bgcolor='red'";
            }
            if ($hargaperpcs1 != $hargaperpcs2) {
                $bg_hargaperpcs = "bgcolor='red'";
            }

            if ($grandtotal1 != $grandtotal2) {
                $bg_grandtotal = "bgcolor='red'";
            }

            $show .= "<tr>
                        <td>$no</td>
                        <td>$nama</td>
                        <td $bg_sakhir>$s_akhir1</td>
                        <td $bg_sakhir >$s_akhir2</td>
                        <td $bg_hargaperpcs>$hargaperpcs1</td>
                        <td $bg_hargaperpcs>$hargaperpcs2</td>
                        <td $bg_grandtotal>$grandtotal1</td>
                        <td $bg_grandtotal>$grandtotal2</td>
                      </tr>";
        }

        $show .= "</table>";
        echo $show;
    }

    public function duplikatLayout()
    {
        $dlayout = $this->db->query("select * from m_layout where temp_id=1")->result_array();

        foreach ($dlayout as $d) {
            $row = $d;
            unset($row["temp_id"]);
            unset($row["id"]);
            $row["temp_id"] = 2;
            $this->db->insert("m_layout", $row);
            echo "masuk <br>";
        }
    }

    public function cekPenjualanHarian()
    {
        $bypenjualan = $this->db->query("");
    }

    public function udpateEDCTidakMasuk()
    {
        //cek penjualan EDC
        //cek Banknya
        //cek bukubesar terhadap Akun Bank Tsb, masuk Tidak 
        //Tgl Jual, Nobukti, Jml Uang, Bank, Masuk BB Tidak?, Ada di Kas Kecil Tidak? 
        //cek temp_id 
        // akun penjualan vs 

        echo "<table border='1px'>";
        echo "<tr>
               <td>No</td>
               <td>Tanggal</td>
               <td>Nobukti</td>
               <td>Temp_id</td>
               <td>Jml Uang</td>
               <td>Dgn DP</td>
               <td>Bank</td>
               <td>Masuk BB?</td>
               <td>Masuk Piutang</td>
               <td>Status</td>
               <td>Query</td>
              </tr>";

        $jualEDB = $this->db->query("SELECT * FROM t_penjualan WHERE idbayar='edc618fz-f0ee-11e9-9844-4cedfb2c8d58' 
                     and  isdeleted=0 and (status = 'I' or status='C')  and created < '2021-03-17' order by created asc")->result_array();
        $no = 0;
        foreach ($jualEDB as $j) {
            $no++;
            $masukBB = "";
            $masukPiutang = "";
            $queryup = "";
            $temp_id    = $j["temp_id"];
            $nobukti    = $j["nobukti"];
            $idakun_edc = $j["idakun_edc"];
            $cekbank    = $this->db->query("select akun from m_akun where id='$idakun_edc'")->row_array();
            $namabank   = $cekbank["akun"];
            $dgnDP      = $j["dgnDP"];
            $status     = $j["status"];
            $tglinvoice = $j["tglinvoice"];
            $grandakhir = $j["grandakhir"];
            $convGrandAkhir = convMoneyCustom($grandakhir, 0);

            if ($dgnDP == "") {
                $dgnDP = "belumpakai";
            }

            //cek dibukubesar 
            $cekBB = $this->db->query("select * from det_bukubesar where temp_id=$temp_id and idakun='$idakun_edc'")->num_rows();
            if ($cekBB == 0) {
                $masukBB = "TIDAK";
                $bgcolor = "bgcolor='red'";
            } else {
                $masukBB = "YA";
                $bgcolor = "";
            }

            //cek apakah masuk di piutang dagang = eea59c02-2ccd-11ea-854a-4cedfb2c8d58
            $idakunpiutangdagang = "eea59c02-2ccd-11ea-854a-4cedfb2c8d58";

            $cekBB = $this->db->query("select * from det_bukubesar where temp_id=$temp_id and idakun='$idakunpiutangdagang'");

            if ($cekBB->num_rows() == 0) {
                $masukPiutang = "TIDAK";
                $bgcolorp = "bgcolor='red'";
                $queryup = "";
            } else {
                $masukPiutang = "YA";
                $bgcolorp = "";
                $dtbb = $cekBB->row_array();
                $iddetail = $dtbb["id"];
                //update 
                $queryup = "update det_bukubesar set idakun='$idakun_edc' where id='$iddetail'";

                $this->db->query($queryup);
            }


            echo "<tr>
                    <td>$no</td>
                    <td>$tglinvoice</td>
                    <td>$nobukti</td>
                    <td>$temp_id</td>
                    <td>$grandakhir</td>
                    <td>$dgnDP</td>
                    <td>$namabank</td>
                    <td $bgcolor>$masukBB</td>
                    <td $bgcolorp>$masukPiutang</td>
                    <td>$status</td>
                    <td>$queryup</td>
                </tr>";
        }

        echo "</table>";
    }

    public function updatePiutangPelanggan()
    {
        // Cek DAta Pelanggan
        // Masing2 Pelanggan Cek Penjualannya yang statusnya Masih I 
        // Cek di Log_pelanggan terhadap penjualan tsb yang sudah di bayar.
        // kemudian Bandingkan Total yang Sudah dibayar dengan nominal Jual Awal 
        // Update Jml Bayar dan Belum BAyar di penjualan 
        // Jika yang sudah dibayar = Nominal Jual Awal maka status Lunas = C 
        //Cek Penjualan yang statusnya Masih I = belum lunas.

        $pelanggan = $this->db->query("select * from m_pelanggan where isdeleted=0")->result_array();
        $no = 0;
        echo "<table border='1px'>";
        echo "<tr>
               <td>No</td>
               <td>Pelanggan</td>
               <td>Tanggal</td>
               <td>Nobukti</td>
               <td>Jml Total Piutang</td>
               <td>Jml Sdh Bayar</td>
               <td>Jml Blm Bayar</td>
               <td>Dg DP</td>
               <td>Nilai DP</td>
               <td>Status</td>
              </tr>";
        foreach ($pelanggan as $p) {
            $idpelanggan = $p["id"];
            $namapelanggan = $p["namalengkap"];
            $penjualanI = $this->db->query("select * from t_penjualan 
                                            where created > '2020-10-01' and isdeleted=0 
                                            and idbayar='edc618fc-f0ee-11e9-9844-4cedfb2c8d58'
                                            and idpelanggan='$idpelanggan'")->result_array();
            foreach ($penjualanI as $pi) {
                $idpenjualan = $pi["id"];
                $nobuktijual = $pi["nobukti"];
                $tglinvoice = $pi["tglinvoice"];
                $jumlahpiutang = $pi["grandakhir"];
                $dgnDP = $pi["dgnDP"];
                $inputbayar = $pi["inputbayar"];
                $statusinput = $pi["status"];

                $convJmlPiutang = convMoneyCustom($jumlahpiutang, 2);

                //cek sdh dibayar berapa ??
                //cek di log_pelanggan where idpelanggan=idpelanggan and nobuktijual
                $sdhbayar = $this->db->query("select sum(grandtotal) as jumlah from 
                                                 log_pelanggan where idpelanggan='$idpelanggan' and buktijual='$nobuktijual'
                                                 and jenis='BAYAR'")->row_array();
                $jmlsdhbayar = $sdhbayar["jumlah"];

                //    if($dgnDP=="Y"){
                //        $jmlsdhbayar = $jmlsdhbayar + $inputbayar;
                //    }
                //cek jmlbayar VS jumlahpiutang 

                $blmbayar   = $jumlahpiutang - $jmlsdhbayar;
                $sdhbayar   = $jmlsdhbayar;

                $convBlmByr = convMoneyCustom($blmbayar, 0);
                $convSdhByr = convMoneyCustom($sdhbayar, 0);
                $convInpBayar = convMoneyCustom($inputbayar, 0);

                if ($sdhbayar == $jumlahpiutang) {
                    $status = "C";
                } else {
                    $status = "I";
                }





                if ($blmbayar > 0) {
                    $no++;
                    $ekse = "";
                    if (($inputbayar + $sdhbayar) == $jumlahpiutang) {

                        // if($nobuktijual!="JL20A14HQ0001" || $nobuktijual!="JL20A14HQ0047" || 
                        //     $nobuktijual=="JL21322HQ0033" || $nobuktijual=="JL20A04HQ0040" || $nobuktijual=="JL20A11HQ0051"){

                        // }

                        if ($nobuktijual == "JL20A14HQ0001") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL20A14HQ0047") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL21322HQ0033") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL20A04HQ0040") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL20A11HQ0051") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL21308HQ0062") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL20A14HQ0001") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL20A14HQ0001") {
                            $ekse = "";
                        } elseif ($nobuktijual == "JL20A14HQ0001") {
                            $ekse = "";
                        } else {
                            $ekse = "Eksekusi";
                        }
                    }


                    echo "<tr>
                            <td>$no</td>
                            <td>$namapelanggan</td>
                            <td>$tglinvoice</td>
                            <td>$nobuktijual</td>
                            <td>$convJmlPiutang</td>
                            <td>$convSdhByr</td>
                            <td>$convBlmByr</td>
                            <td>$dgnDP</td>
                            <td>$convInpBayar</td>
                            <td>$statusinput $ekse</td>
                            </tr>";

                    // echo "joss";
                    if ($ekse == "Eksekusi") {
                        // echo "Masuk";

                        $upd = [];
                        $upd["blmbayar"] = 0;
                        $upd["sdhbayar"] = $jumlahpiutang;
                        $upd["status"]   = "C";


                        // $this->db->where("id",$idpenjualan);
                        // $this->db->update("t_penjualan",$upd);
                    }
                }



                //    echo "$no . Update Piutang $namapelanggan Untuk Nobukti Jual $nobuktijual, Total Piutang = $convJmlPiutang, Sdh Bayar = , Belum BAyar =  "

                //    print_r($upd);




            }
        }

        echo "</table>";
    }

    public function updateHargaJualBarang()
    {
        $CI = &get_instance();
        $data = $CI->db->query("select * from hargajualbarang_online where isdeleted=0")->result_array();

        foreach ($data as $dt) {

            $idbarang = $dt["idbarang"];
            $id = $dt["id"];
            $harga = $dt["harga"];
            $jenispelanggan = $dt["jenispelanggan"];

            if ($jenispelanggan == "RETAIL") {
                $idtypeharga = "4b73664f-4d3b-11ea-a225-ac1f6ba56123";
                $typeharga = "Retail Eceran";
            } elseif ($jenispelanggan == "PROMO") {
                $idtypeharga = "53784196-4d3b-11ea-a225-ac1f6ba56123";
                $typeharga = "Promo";
            }

            $new = [];
            $new["id"]          = $id;
            $new["idbarang"]    = $idbarang;
            $new["idtypeharga"] = $idtypeharga;
            $new["harga"]       = $harga;
            $new["typeharga"]   = $typeharga;
            $new["isdeleted"]   = 0;

            $this->db->insert("hargajualbarang", $new);
        }
    }

    public function refreshHargaPerpcs()
    {
        $idbarang = $this->uri->segment(3);
        $data = $this->db->query("select * from hargaperpcs where idbarang='$idbarang' order by timeposting asc")->result_array();

        $i = 0;
        $qtyakhirbfr = 0;
        $nilaiakhirbfr = 0;
        $hargaperpcsbefore = 0;

        echo "<table border='1px'>
               <tr>
                  <td>Temp ID</td>
                  <td>No</td>
                  <td>Time Posting</td>
                  <td>Barang</td>
                  
                  <td>Jenis</td>
                  <td>Harga</td>
                  <td>Qty</td>
                  <td>Total</td>
                  <td>Qty Akhir</td>
                  <td>Harga Per PCS</td>
                  <td>Nilai Akhir</td>
                  
               </tr>";

        foreach ($data as $d) {
            $i++;

            if ($i > 1) {
                $idhargaperpcs = $d["id"];

                $send["jenis"]              = $d["jenis"];
                $send["qtyakhirbfr"]        = $qtyakhirbfr;
                $send["qtyinput"]           = $d["qty"];
                $send["nilaiakhirbfr"]      = $nilaiakhirbfr;
                $send["total"]              = $d["total"];
                $send["perpcs_harga"]       = $d["harga"];
                $send["hargaperpcsbefore"]  = $hargaperpcsbefore;
                $send["idbarang"]           = $d["idbarang"];
                $send["iddivisi"]           = $d["iddivisi"];

                $hasil            = getHargaPerPCS($send);

                $total            = $hasil["total"];
                $qtyakhirafter    = $hasil["qtyakhirafter"];
                $nilaiakhirafter  = $hasil["nilaiakhirafter"];
                $hargaperpcsafter = $hasil["hargaperpcsafter"];

                $up = [];
                $up["total"]       = $total;
                $up["qtyakhir"]    = $qtyakhirafter;
                $up["nilaiakhir"]  = $nilaiakhirafter;
                $up["hargaperpcs"] = $hargaperpcsafter;


                $this->db->where("id", $idhargaperpcs);
                $this->db->update("hargaperpcs", $up);

                $query = $this->db->query("select a.*,b.nama as barang from hargaperpcs a 
                  left join m_barang b on a.idbarang=b.id
                  where a.id=$idhargaperpcs")->row_array();

                $temp_id = isset($query["temp_id"]) ? $query["temp_id"] : "";
                $nobukti = isset($query["nobukti"]) ? $query["nobukti"] : "";
                $barang = isset($query["barang"]) ? $query["barang"] : "";
                $qty = isset($query["qty"]) ? convMoneyCustom($query["qty"], 2) : "";
                $qtyakhir = isset($query["qtyakhir"]) ? convMoneyCustom($query["qtyakhir"], 2) : "";
                $harga = isset($query["harga"]) ? convMoneyCustom($query["harga"], 2) : "";
                $total = isset($query["total"]) ? convMoneyCustom($query["total"], 2) : "";
                $nilaiakhir = isset($query["nilaiakhir"]) ? convMoneyCustom($query["nilaiakhir"], 2) : "";
                $nominal = isset($query["nominal"]) ? $query["nominal"] : "";
                $hargaperpcs = isset($query["hargaperpcs"]) ? convMoneyCustom($query["hargaperpcs"], 2) : "";
                $jenis = isset($query["jenis"]) ? $query["jenis"] : "";
                $timeposting = isset($query["timeposting"]) ? $query["timeposting"] : "";
                $barang = isset($query["barang"]) ? $query["barang"] : "";

                echo "
                 <tr>
                   <td>$temp_id</td>
                   <td>$i</td>
                   <td>$timeposting</td>
                   <td>$barang</td>
                   
                   <td>$jenis</td>
                   <td>$harga</td>
                   <td>$qty</td>
                   <td>$total</td>
                   <td>$qtyakhir</td>
                   
                   <td>$hargaperpcs</td>
                   <td>$nilaiakhir</td>
                  
                 </tr>
                 ";
            }

            $qtyakhirbfr = $d["qtyakhir"];
            $nilaiakhirbfr = $d["nilaiakhir"];
            $hargaperpcsbefore = $d["hargaperpcs"];
        }

        echo "</table>";
    }

    public function tempFunction()
    {
        //cek barang : 
        $temp_id = 15534;
        $br = $this->db->query("select * from t_pembeliandet where temp_id=$temp_id and isdeleted=0")->result_array();
        foreach ($br as $b) {
            $idbarang = $b["idbarang"];
            //cek di log_stok 
            $ck = $this->db->query("select * from hargaperpcs where idbarang='$idbarang' and temp_id=$temp_id")->result_array();
            $i = 0;
            foreach ($ck as $c) {
                $i++;
                $id = $c["id"];
                if ($i == 1) {
                    $this->db->query("delete from hargaperpcs where id='$id'");
                    echo "sdh dihapus <br>";
                }
            }
        }
    }

    public function stokBulanan()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $idbarang = $this->uri->segment(5);
        $query = "select a.*,b.nama as barang from stok_bulanan a 
                  left join m_barang b on a.idbarang=b.id
                  where a.idbarang='$idbarang' order by tahun,bulan asc";
        $dt = $this->db->query($query)->result_array();

        echo "<table border='1px'>
               <tr>
                  <td>No</td>
                  <td>Bulan</td>
                  <td>Tahun</td>
                  <td>Awal</td>
                  <td>D</td>
                  <td>K</td>
                  <td>Stok Akhir</td>
                  <td>Hargaperpcs</td>
                  <td>Total</td>
                
                  
               </tr>";

        $no = 0;
        foreach ($dt as $d) {
            $no++;
            $barang = isset($d["barang"]) ? $d["barang"] : "";
            $bulan = isset($d["bulan"]) ? $d["bulan"] : "";
            $tahun = isset($d["tahun"]) ? $d["tahun"] : "";
            $s_awal = isset($d["s_awal"]) ? convMoneyCustom($d["s_awal"], 2) : "";
            $debet = isset($d["debet"]) ? convMoneyCustom($d["debet"], 2) : "";
            $kredit = isset($d["kredit"]) ? convMoneyCustom($d["kredit"], 2) : "";
            $s_akhir = isset($d["s_akhir"]) ? convMoneyCustom($d["s_akhir"], 2) : "";
            $hargaperpcs = isset($d["hargaperpcs"]) ? convMoneyCustom($d["hargaperpcs"], 2) : "";
            $grandtotal = isset($d["grandtotal"]) ? convMoneyCustom($d["grandtotal"], 2) : "";

            echo "
                 <tr>
                   <td>$no</td>
                   <td>$bulan</td>
                   <td>$tahun</td>
                   <td>$s_awal</td>
                   <td>$debet</td>
                   <td>$kredit</td>
                   <td>$s_akhir</td>
                   <td>$hargaperpcs</td>
                   <td>$grandtotal</td>
                   
                  
                  
                 </tr>
                 ";
        }

        echo "</table>";
    }

    public function selfIdBarangCheck()
    {
        $tabel = $this->uri->segment(3);
        $idbarang = $this->uri->segment(4);
        $query = "select a.*,b.nama as barang from $tabel a 
                  left join m_barang b on a.idbarang=b.id
                  where a.idbarang='$idbarang' order by a.temp_id asc";
        $dt = $this->db->query($query)->result_array();

        echo "ini di tabel $tabel <br>";
        echo "<table border='1px'>
               <tr>
                  <td>No</td>
                  <td>Temp ID</td>
                  <td>Time Posting</td>
                  <td>Barang</td>
                 
                  <td>Jenis</td>
                  <td>Harga</td>
                  <td>Qty</td>
                  <td>Total</td>
                  <td>Qty Akhir</td>
                  
                  <td>Harga Per PCS</td>
                  <td>Nilai Akhir</td>
                  
               </tr>";

        $no = 0;
        foreach ($dt as $d) {
            $no++;
            $temp_id = isset($d["temp_id"]) ? $d["temp_id"] : "";
            $nobukti = isset($d["nobukti"]) ? $d["nobukti"] : "";
            $barang = isset($d["barang"]) ? $d["barang"] : "";
            $qty = isset($d["qty"]) ? convMoneyCustom($d["qty"], 2) : "";
            $qtyakhir = isset($d["qtyakhir"]) ? convMoneyCustom($d["qtyakhir"], 2) : "";
            $harga = isset($d["harga"]) ? convMoneyCustom($d["harga"], 2) : "";
            $total = isset($d["total"]) ? convMoneyCustom($d["total"], 2) : "";
            $nilaiakhir = isset($d["nilaiakhir"]) ? convMoneyCustom($d["nilaiakhir"], 2) : "";
            $nominal = isset($d["nominal"]) ? $d["nominal"] : "";
            $hargaperpcs = isset($d["hargaperpcs"]) ? convMoneyCustom($d["hargaperpcs"], 2) : "";
            $jenis = isset($d["jenis"]) ? $d["jenis"] : "";
            $timeposting = isset($d["timeposting"]) ? $d["timeposting"] : "";
            $barang = isset($d["barang"]) ? $d["barang"] : "";

            echo "
                 <tr>
                   <td>$no</td>
                   <td>$temp_id</td>
                   <td>$timeposting</td>
                   <td>$barang</td>
                   
                   <td>$jenis</td>
                   <td>$harga</td>
                   <td>$qty</td>
                   <td>$total</td>
                   <td>$qtyakhir</td>
                   
                   <td>$hargaperpcs</td>
                   <td>$nilaiakhir</td>
                  
                 </tr>
                 ";
        }

        echo "</table>";
    }

    public function selfIdBarangBukubesar()
    {
        $tabel = $this->uri->segment(3);
        $idbarang = $this->uri->segment(4);
        $query = "select a.*,b.akun as akun from det_bukubesar a
                 left join m_akun b on a.idakun=b.id
                 where 
                 a.idbarang='$idbarang' and b.akun='PERSEDIAAN BARANG'
                  order by a.created asc";
        $dt = $this->db->query($query)->result_array();

        echo "ini di tabel $tabel <br>";
        echo "<table border='1px'>
               <tr>
                  <td>No</td>
                  <td>Temp ID</td>
                  <td>Jenis</td>
                  <td>Akun</td>
                  <td>uraian</td>
                  <td>Nobukti</td>
                  <td>Qty</td>
                  <td>Harga</td>
                  <td>DK</td>
                  <td>Nominal</td>
                  <td>SaldoAkhir</td>
               </tr>";

        $no = 0;
        $saldoakhir = 0;
        foreach ($dt as $d) {
            $no++;
            $temp_id = isset($d["temp_id"]) ? $d["temp_id"] : "";
            $nobukti = isset($d["nobukti"]) ? $d["nobukti"] : "";
            $barang = isset($d["barang"]) ? $d["barang"] : "";
            $qty = isset($d["qty"]) ? $d["qty"] : "";
            $harga = isset($d["harga"]) ? convMoneyCustom($d["harga"], 2) : "";
            $nominal = isset($d["nominal"]) ? convMoneyCustom($d["nominal"], 2) : "";
            $jenis = isset($d["jenis"]) ? $d["jenis"] : "";
            $akun = isset($d["akun"]) ? $d["akun"] : "";
            $uraian = isset($d["uraian"]) ? $d["uraian"] : "";
            $dk = isset($d["dk"]) ? $d["dk"] : "";
            $nominalX = isset($d["nominal"]) ? $d["nominal"] : "";

            $saldoakhir = ($dk == "1") ? $saldoakhir + $nominalX : $saldoakhir - $nominalX;

            echo "
                 <tr>
                   <td>$no</td>
                   <td>$temp_id</td>
                   <td>$jenis</td>
                   <td>$akun</td>
                   <td>$uraian</td>
                   <td>$nobukti</td>
                   <td>$qty</td>
                   <td>$harga</td>
                   <td>$dk</td>
                   <td>$nominal</td>
                   <td>" . convMoneyCustom($saldoakhir, 2) . "</td>
                 </tr>
                 ";
        }

        echo "</table>";
    }

    public function returOtomatis()
    {

        $bulan = "4";
        $tahun = "2021";
        $transaksi = "returjual";
        $dtretur = $this->db->query("select * from temp_penjualan where sdheksekusi=0 limit 50")->result_array();

        echo "<table border='1px'>";
        echo "<tr>
                <td>No</td>
                <td>Waktu Eksekusi</td>
                <td>Tanggal</td>
                <td>Transaksi</td>
                <td>Nobukti</td>
                <td>Temp_id</td>
                <td>Temp_id Beli</td>
                <td>Sukses</td>
                <td>Pesan</td>
                <td>Penjualan</td>
                <td>HPP</td>
                <td>Penj-HPP</td>
                <td>Ongkos Kirim</td>
                <td>Ongkos Potong</td>
                <td>Potongan</td>
                <td>Global Laba Rugi</td>
                <td>Aktiva</td>
                <td>Pasiva</td>
                <td>Balance</td>
                <td>Stok BB</td>
                <td>Stok Fisik</td>
                <td>YT Selisih Stok</td>
                <td>Eksekusi</td>
                </tr>";
        foreach ($dtretur as $dt) {
            $Sukses = "Y";
            $id = $dt["id"];
            $temp_id = $dt["temp_id"];
            $nobukti = $dt["nobukti"];
            $hasil = postingReturJual("Y", $temp_id, "new");

            $Sukses = $hasil["Sukses"];
            $Pesan = $hasil["Pesan"];

            if ($Sukses == "Y") {
                $this->db->query("update temp_penjualan set sdheksekusi=1 where id='$id'");
            }

            //cek neraca 
            $this->updateBBAkumBulanan2($bulan, $tahun);

            $neraca = getNeraca($bulan, $tahun);
            //$hasil = array("LR"=>convMoneyCustom($nilailr,2),"Aktiva"=>convMoneyCustom($nilaiAktiva,2),"Pasiva"=>convMoneyCustom($nilaipasiva,2),"Balance"=>$balance);
            $LR = $neraca["LR"];
            $Aktiva = $neraca["Aktiva"];
            $Pasiva = $neraca["Pasiva"];
            $Balance = $neraca["Balance"];

            $datetime = date("Y-m-d H:i:s");

            $detjual = getJualHPP($temp_id, $transaksi);
            $nominaljual = convMoneyCustom($detjual["nominaljual"], 2);
            $nominalhpp = convMoneyCustom($detjual["nominalhpp"], 2);
            $laba = convMoneyCustom($detjual["laba"], 2);
            $ongkir = convMoneyCustom($detjual["ongkir"], 2);
            $ongpot = convMoneyCustom($detjual["ongpot"], 2);
            $potjual = convMoneyCustom($detjual["potjual"], 2);

            if (floatval($detjual["laba"]) < 0  && $transaksi == "penjualan") {
                $Sukses = "Y";
                $Pesan  = "Laba Minus";
            }

            if ($Balance == "Tidak") {
                $Sukses = "Y";
                $Pesan  = "Neraca Tidak Balance";
            }





            //compare stok di bukubesar dengan itung2an fisik x hargaperpcs (dari stok_bulanan)
            $idakunpersediaan = getAkunBB("persBarang");


            $stokBB = getSaldo($idakunpersediaan, $bulan, $tahun);
            // echo $this->db->last_query();
            $saldoStokBB = $stokBB["s_akhir"];
            $saldoStokFisik = getNilaiStok($bulan, $tahun);

            $selisihstok = $saldoStokFisik - $saldoStokBB;

            $stokbukubesar =  convMoneyCustom($saldoStokBB, 2);

            $stokfisik     = convMoneyCustom(getNilaiStok($bulan, $tahun), 2);

            if ($selisihstok != 0) {

                $Sukses = "T";
                $Pesan  = "Nominal Stok tidak sama, Pertama kali, Truncate hargaperpcs dl y";
                $ytselisihstok = "Y";
            } else {
                $ytselisihstok = "T";
            }

            if ($Balance == "Tidak" || $Sukses == "T" || ($transaksi == "penjualan" && $nominalhpp == "0.00")) {
                $this->db->query("update urut_input set sdheksekusi=0 where id=$id");
            } else {
                $this->db->query("update urut_input set sdheksekusi=1,waktu_eksekusi='$datetime' where id=$id");
            }

            $datetime = date("Y-m-d H:i:s");

            echo "<tr>
                 <td>$id</td>
                 <td>$datetime</td>
                 <td></td>
                 <td>$transaksi</td>
                 <td>$nobukti</td>
                 <td>$temp_id</td>
                 <td></td>
                 <td>$Sukses</td>
                 <td>$Pesan</td>
                 <td>$nominaljual</td>
                 <td>$nominalhpp</td>
                 <td>$laba</td>
                 <td>$ongkir</td>
                 <td>$ongpot</td>
                 <td>$potjual</td>
                 <td>$LR</td>
                 <td>$Aktiva</td>
                 <td>$Pasiva</td>
                 <td>$Balance</td>
                 <td>$stokbukubesar</td>
                 <td>$stokfisik</td>
                 <td>$ytselisihstok</td>
                 <td>Y</td>
               </tr>";

            if ($Balance == "Tidak" || $Sukses == "T" || ($transaksi == "penjualan" && (floatval($nominalhpp) < 0))) {
                echo $Pesan;
                echo "<br> berhenti di id $id";

                break;
            }
        }

        echo "</table>";
    }

    public function simpanTempPenjualanRetur()
    {
        $dtretur = $this->db->query("SELECT * FROM t_penjualan WHERE STATUS='R' AND tglinvoice >= '2020-11-01' AND tglinvoice < '2021-03-17'
                                     ORDER BY tglinvoice ASC")->result_array();
        foreach ($dtretur as $dt) {

            $up = [];
            $up["nobukti"] = $dt["nobukti"];
            $up["tglinvoice"] = $dt["tglinvoice"];
            $up["temp_id"] = $dt["temp_id"];
            $up["sdheksekusi"] = "0";

            $this->db->insert("temp_penjualan", $up);
        }
    }

    public function updateStatusRkeC()
    {
        $dtretur = $this->db->query("select * from temp_penjualan where sdheksekusi=0 ")->result_array();
        foreach ($dtretur as $dt) {
            $temp_id = $dt["temp_id"];
            $this->db->query("update t_penjualan set status='C' where temp_id='$temp_id' ");

            // $up = [];
            // $up["nobukti"] = $dt["nobukti"];
            // $up["tglinvoice"] = $dt["tglinvoice"];
            // $up["temp_id"] = $dt["temp_id"];
            // $up["eksekusi"] = "1";

            // $this->db->insert("temp_penjualan",$up);
        }
    }

    public function updateKodeItemDasar()
    {
        //ssetKodeItemDasar($idkelompokbarang,$nourut = NULL)
        $dtbarang = $this->db->query("select * from m_barang where isdeleted=0")->result_array();
        foreach ($dtbarang as $d) {
            $id = $d["id"];
            $idkelompokbarang = $d["idkelompokbarang"];
            $idsatuan = $d["idsatuan"];
            $hit = $this->db->query("select * from m_barang where idkelompokbarang='$idkelompokbarang' and haskode='Y'")->num_rows();
            $nourut = $hit + 1;
            echo "ini nourut $nourut";
            echo "<br>";
            // echo "ini idkelompokbarang $idkelompokbarang";
            $kode = setKodeItemDasar($idkelompokbarang, $idsatuan, $nourut);
            echo "ini kodenya $kode";
            echo "<br>";
            $this->db->query("update m_barang set kode='$kode',haskode='Y' where id='$id'");
            echo $this->db->last_query();
            echo "<br>";
            echo "done";
            echo "<br>";
        }
    }

    public function updatePiutangDgnDP()
    {
        $dtpiutang = $this->db->query("select * from t_penjualan where isdeleted=0 and dgnDP='Y' and status<>'O'")->result_array();
        $mode = "old";
        $akunpiutang  = getAkunBB("piutangdagang");
        foreach ($dtpiutang as $d) {
            $id = $d["id"];
            $temp_id = $d["temp_id"];
            $databukti = $this->db->query("select *,YEAR(modified) as tahun,MONTH(modified) as bulan,date(modified) as tanggal from t_penjualan where temp_id=$temp_id")->row_array();
            $grandakhir = $databukti["grandakhir"];
            $nobukti = $databukti["nobukti"];

            $idpelanggan = $databukti["idpelanggan"];
            $dtpelanggan = getInfoPelanggan($idpelanggan);
            $pelanggan = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

            $forbb["tglposting"] = ($mode == "new") ? date("Y-m-d") : $databukti["tanggal"];
            $forbb["nobukti"] = $databukti["nobukti"];
            $forbb["iddivisi"] = $databukti["iddivisi"];
            $forbb["bulan"]      = $databukti["bulan"];
            $forbb["tahun"]      = $databukti["tahun"];
            $forbb["user"] = ($mode == "new") ? $this->session->userdata("username") : $databukti["usere"];
            $forbb["isdeleted"] = 0;
            $forbb["created"] = ($mode == "new") ? date("Y-m-d H:i:s") : $databukti["modified"];
            $forbb["temp_id"] = $databukti["temp_id"];
            $forbb["temp_idbeli"] = 0;
            $forbb["controller"] = "Penjualanbarangjasa";
            $forbb["scope"] = "hq";
            $forbb["mode"]      = $mode; // date("Y-m-d");
            $forbb["jenis"]      = "jual"; // date("Y-m-d");

            $bbbayar = $forbb;
            $bbbayar["idakun"]  = $akunpiutang;
            $bbbayar["dk"]      = "1"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            $bbbayar["uraian"]  = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbbayar);

            $ket = "Penjualan $nobukti ke Pelanggan " . $pelanggan . ", sebesar $grandakhir";
            echo $ket;
            echo "<br>";
        }
    }
    public function updateBukuBesarBayarHutang()
    {
        $dtbh = $this->db->query("select * from t_bayarhutang where tglinvoice <= '2020-09-26' and status='C' and isdeleted=0")->result_array();
        foreach ($dtbh as $d) {
            $id = $d["id"];
            $tglinvoice = $d["tglinvoice"];
            $temp_id = $d["temp_id"];
            $nobukti = $d["nobukti"];
            $this->db->query("update t_bayarhutang set tglvaluta='$tglinvoice' where id='$id'");
            $this->db->query("update det_bukubesar set tglposting='$tglinvoice' where temp_id=$temp_id");
            echo "Nobukti $nobukti has updated";
        }
    }
    public function updateBukuBesarPelunasanPiutang()
    {
        $dtbh = $this->db->query("select * from t_pelunasan where tglinvoice <= '2020-09-29' and status='C' and isdeleted=0")->result_array();
        foreach ($dtbh as $d) {
            $id = $d["id"];
            $tglinvoice = $d["tglinvoice"];
            $temp_id = $d["temp_id"];
            $nobukti = $d["nobukti"];
            $this->db->query("update t_pelunasan set tglvaluta='$tglinvoice' where id='$id'");
            $this->db->query("update det_bukubesar set tglposting='$tglinvoice' where temp_id=$temp_id");
            echo "Nobukti $nobukti has updated";
        }
    }
    public function updateTimeReturJual()
    {
        $dtretur = $this->db->query("select * from t_penjualan where status='R' and tglinvoice <= '2020-11-03'")->result_array();
        foreach ($dtretur as $d) {
            $nobuktiretur = $d["nobuktiretur"];
            $temp_id = $d["temp_id"];
            $idjual = $d["id"];
            // echo "ini idjualnya $idjual";
            // echo "<br>";
            $cek = $this->db->query("select modified from t_returpenjualan where nobukti='$nobuktiretur' and isdeleted=0")->row_array();
            $timeretur = $cek["modified"];
            echo "ini $temp_id modified returnya " . $timeretur;
            echo "<br>";

            $this->db->query("update t_penjualan set timeretur='$timeretur' where id='$idjual'");
            // echo "berhasil  ";
            // echo "<br>";

        }
    }

    public function hapusDuplikatKerja()
    {

        $CI = &get_instance();
        // $CI->db->query("update m_pekerjaansatuan set isdeleted=0");
        $data = $CI->db->query("select * from m_pekerjaansatuan where isdeleted=0")->result_array();
        foreach ($data as $d) {
            $nama = $d["nama"];
            $id = $d["id"];
            $cek = $CI->db->query("select * from m_pekerjaansatuan where nama='$nama'")->num_rows();
            if ($cek > 1) {
                $this->db->query("update m_pekerjaansatuan set isdeleted=1 where id='$id'");
                echo "Nama $nama telah dihapus satu";
                echo "<br>";
            }
        }
    }

    public function godataphs()
    {

        $idproyek = $this->input->post("idproyek");
        $sess = array("idproyek" => $idproyek);
        $this->session->set_userdata($sess);
        $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "idproyek" => $idproyek);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function godetail()
    {

        $sessionvalue = $this->input->post("sessionvalue");
        $temp_id_tabelchild = $this->input->post("temp_id_tabelchild");

        $ie_item        = getIEItem($temp_id_tabelchild, "filter", 1);
        // print_r($ie_item);
        $nm             = $ie_item[0]["nm"];

        $session_master = $ie_item[0]["session_master"];

        $this->session->set_userdata("$session_master", $sessionvalue);

        $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil");

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function getSelectAjax()
{
    $search       = $this->input->post("search");
    $iduser       = $this->input->post("iduser");
    $query        = $this->input->post("query");
    $idparent     = $this->input->post("idparent");
    $valueparent  = $this->input->post("valueparent");
    $source_kolom = $this->input->post("source_kolom");

    $querykhusus  = explode("#", $query);
    $yes          = [];

    if (count($querykhusus) > 0) {
        $kode = isset($querykhusus[0]) ? $querykhusus[0] : "";
        if ($kode == "queryTokoCheckin") {
            $toleransijarak = getKententuan("toleransijarak");
            $latitude       = $querykhusus[1];
            $longitude      = $querykhusus[2];

            /*
             $query_toko_checkin = "SELECT a.id, CONCAT (a.nama, ' - ', b.nama, ' - ', c.nama, ', ', d.nama, ', ', e.nama, ', ', f.nama) AS text 
             FROM m_toko a INNER JOIN m_typelokasi b ON a.idtypelokasi = b.id 
             INNER JOIN m_provinsi c ON a.idprovinsi = c.id 
             INNER JOIN m_kabupaten d ON a.idkabupaten = d.id 
             INNER JOIN m_kecamatan e ON a.idkecamatan = e.id 
             INNER JOIN m_kelurahan f ON a.idkelurahan = f.id 
             INNER JOIN t_wilayah_kerja g ON a.id = g.idtoko WHERE a.isdeleted=0 AND g.iduser = '$idsales_asdivisi' and a.ytactive='Y'";
            */

            // BY Wilayah Kerja
            // $query = "SELECT a.id, CONCAT (a.nama, ' - ', a.alamat) AS text FROM m_toko a 
            //   INNER JOIN m_typelokasi b ON a.idtypelokasi = b.id 
            //   INNER JOIN t_wilayah_kerja g ON a.id = g.idtoko
            //   where  a.ytactive='Y' and g.iduser = '$iduser' and a.isdeleted=0
            //   and ((6371 * acos( cos( radians($latitude) ) * cos( radians( a.lat ) )  * cos( radians( a.lng ) - radians($longitude) ) 
            //   + sin( radians($latitude) )  * sin( radians( a.lat ) )))*1000) < $toleransijarak";

            // BY User Store
            // $query = "SELECT a.id, CONCAT (a.nama, ' - ', a.alamat) AS text FROM m_toko a 
            //   INNER JOIN m_user_store g ON a.id = g.idtoko
            //   where  a.ytactive='Y' and g.iduser = '$iduser' and a.isdeleted=0
            //   and
            //                 ( 
            //                 (
            //                     ((6371 * acos( cos( radians($latitude) ) * cos( radians( a.lat ) )  * cos( radians( a.lng ) - radians($longitude) ) 
            //                     + sin( radians($latitude) )  * sin( radians( a.lat ) )))*1000) < $toleransijarak 
            //                 )
            //                 or 
            //                     ( a.lat is null and a.lng is null)
            //                 )  ";

            $query = "SELECT a.id, CONCAT (a.kode, ' - ', a.nama) AS text 
                      FROM m_toko a 
                      WHERE a.ytactive='Y' AND a.isdeleted=0";
        }
    }

    if ($query == "listKelompokNds") {

        $sql = "SELECT id_int AS id, nama AS text 
                FROM m_kelompoknds 
                WHERE isdeleted=0 
                ORDER BY id_int ASC";
        $yes = $this->db->query($sql)->result_array();

    } elseif ($query == "listJenisNds") {

        // map idparent dari UI ke kolom DB
        $kolomRelasi = $idparent;
        if ($idparent == 'idkelompoknds') {
            $kolomRelasi = 'id_kelompok_int';
        }

        $sql = "SELECT a.id_int AS id, a.nama AS text
                FROM m_jenisnds a
                WHERE a.isdeleted = 0";

        if (!empty($valueparent)) {
            $sql .= " AND a.$kolomRelasi = " . $this->db->escape($valueparent);
        }

        if (!empty($search)) {
            $kol = !empty($source_kolom) ? $source_kolom : "a.nama";
            $sql .= " AND $kol LIKE " . $this->db->escape("%$search%");
        }

        $sql .= " ORDER BY a.id_int ASC";
        $yes = $this->db->query($sql)->result_array();

    } elseif ($query == "SELECT a.id,CONCAT(a.nama,', ',b.nama,', ',c.nama,', ',d.nama) AS text FROM m_kelurahan a INNER JOIN m_kecamatan b ON a.idkecamatan=b.id INNER JOIN m_kabupaten c ON b.idkabupaten=c.id INNER JOIN m_provinsi d ON c.idprovinsi=d.id AND a.isdeleted=0") {

        if ($iduser != "") {
            $query = "SELECT a.id,CONCAT(a.nama,', ',b.nama,', ',c.nama,', ',d.nama) AS text 
                      FROM m_kelurahan a 
                      INNER JOIN m_kecamatan b ON a.idkecamatan=b.id 
                      INNER JOIN m_kabupaten c ON b.idkabupaten=c.id 
                      INNER JOIN m_provinsi d ON c.idprovinsi=d.id 
                      LEFT JOIN t_wilayah_kerja e ON c.id=e.idkabupaten
                      WHERE a.isdeleted=0 AND e.iduser='$iduser'";
        }

        $filter = explode(",", $search);
        $kel  = $filter[0];
        $kec  = isset($filter[1]) ? str_replace(" ", "", $filter[1]) : "none";
        $kab  = isset($filter[2]) ? str_replace(" ", "", $filter[2]) : "none";
        $prov = isset($filter[3]) ? str_replace(" ", "", $filter[3]) : "none";

        $query .= " AND REPLACE(a.nama,' ','') like '%$kel%' ";
        if ($kec != "none")  $query .= " AND REPLACE(b.nama,' ','') like '%$kec%'";
        if ($kab != "none")  $query .= " AND REPLACE(c.nama,' ','') like '%$kab%'";
        if ($prov != "none") $query .= " AND REPLACE(d.nama,' ','') like '%$prov%'";
        $query .= " LIMIT 50";

        $yes = $this->db->query($query)->result_array();

    } elseif (substr($query, 0, 16) == "select a.temp_id") {

        $query .= " AND $source_kolom LIKE '%$search%' 
                    ORDER BY a.temp_id ASC LIMIT 50";
        $yes = $this->db->query($query)->result_array();

    } elseif ($source_kolom == "") {

        $query .= " AND a.nama LIKE '%$search%' LIMIT 50";
        $yes = $this->db->query($query)->result_array();

    } else {

        if ($idparent != "" && $valueparent != "") {
            $query .= " AND $idparent='$valueparent' 
                        AND $source_kolom LIKE '%$search%' 
                        LIMIT 50";
        } else {
            $query .= " AND $source_kolom LIKE '%$search%' LIMIT 50";
        }
        $yes = $this->db->query($query)->result_array();
    }

    echo json_encode($yes);
}


    public function setSession()
    {
        //session_master:'$session_master',valuesession:valuesession

        $session_master = $this->input->post("session_master");
        $valuesession   = $this->input->post("valuesession");

        // echo "ini session master $session_master, value $valuesession";

        $this->session->set_userdata("$session_master", $valuesession);

        $hasil = array("Sukses" => "Y", "Pesan" => "Berhasil", "nilai" => $valuesession);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }

    public function UpdateUrutKategori()
    {
        // $tabel = $this->uri->segment(3);
        // echo "ini tabel $tabel";
        $data = $this->db->query("select * from m_kategoribarang group by idkelompokbarang order by id asc ")->result_array();
        $i = 0;
        foreach ($data as $d) {
            // $id = $d["id"];
            $idkelompokbarang = $d["idkelompokbarang"];
            $ge = $this->db->query("select id from m_kategoribarang where idkelompokbarang=$idkelompokbarang")->result_array();
            $i = 0;
            foreach ($ge as $g) {
                $i++;
                $id = $g["id"];
                $this->db->query("update m_typebarang set urut=$i where id=$id");
            }

            $i++;
            // $this->db->query("update $tabel set urut=$i where id=$id");
        }
    }

    public function UpdateUrutType()
    {
        // $tabel = $this->uri->segment(3);
        // echo "ini tabel $tabel";
        $data = $this->db->query("select * from m_typebarang group by idkategori order by id asc ")->result_array();
        $i = 0;
        foreach ($data as $d) {
            // $id = $d["id"];
            $idkategori = $d["idkategori"];
            $ge = $this->db->query("select id from m_typebarang where idkategori=$idkategori")->result_array();
            $i = 0;
            foreach ($ge as $g) {
                $i++;
                $id = $g["id"];
                $this->db->query("update m_typebarang set urut=$i where id=$id");
            }

            $i++;
            // $this->db->query("update $tabel set urut=$i where id=$id");
        }
    }

    public function updateProdusen()
    {
        $prod = $this->db->query("select * from m_produsen where isdeleted=0")->result_array();
        foreach ($prod as $p) {
            $id = $p["id"];
            $alamat = $p["alamat"];
            $pecah = explode(",", $alamat);
            $jml = count($pecah);
            $urut = $jml - 1;
            $kab = "Kab. " . $pecah[$urut];
            $this->db->query("update m_produsen set kabupaten='$kab' where id='$id'");
        }
    }

    public function updateAllAnggaran()
    {

        /*
        updateSubKegiatan($temp_idanggaran,$idsubkegiatan,$tahun);
        updateKegiatan($temp_idanggaran,$idkegiatan,$tahun);
        updateProgram($temp_idanggaran,$idprogram,$tahun);
        updateUnit($temp_idanggaran,$idunit,$tahun);
        updateMasterAnggaran($temp_idanggaran,$tahun);

        */

        $tahun = $this->uri->segment(3);
        $angg = $this->db->query("select * from t_masteranggarantahunan where tahun='$tahun' and status='C'")->row_array();
        $temp_idanggaran = $angg["temp_id"];

        $datasubkegiatan = $this->db->query("select * from m_subkegiatan where isdeleted=0")->result_array();
        foreach ($datasubkegiatan as $ds) {
            $idsubkegiatan = $ds["id"];
            updateSubKegiatan($temp_idanggaran, $idsubkegiatan, $tahun);
        }

        $datakegiatan = $this->db->query("select * from m_kegiatan where isdeleted=0")->result_array();
        foreach ($datakegiatan as $ds) {
            $idkegiatan = $ds["id"];
            updateKegiatan($temp_idanggaran, $idkegiatan, $tahun);
        }

        $databidangprogram = $this->db->query("select * from m_bidangprogram where isdeleted=0")->result_array();
        foreach ($databidangprogram as $ds) {
            $idprogram = $ds["id"];
            updateProgram($temp_idanggaran, $idprogram, $tahun);
        }

        $dataunit = $this->db->query("select * from m_unit where isdeleted=0")->result_array();
        foreach ($dataunit as $du) {
            $idunit = $du["id"];
            updateUnit($temp_idanggaran, $idunit, $tahun);
        }

        updateMasterAnggaran($temp_idanggaran, $tahun);
    }

    public function updatePerusahaan()
    {
        $dt = $this->db->query("select * from m_perusahaan order by id asc")->result_array();
        foreach ($dt as $d) {
            $ins = $d;
            unset($ins["id"]);
            $this->db->insert("m_perusahaantemp", $ins);
        }
    }

    public function lukirtabel()
    {
        $dt = $this->db->query("select * from t_albumdet order by id asc")->result_array();
        foreach ($dt as $d) {
            $ins = $d;
            unset($ins["id"]);
            $this->db->insert("t_albumdettemp", $ins);
        }
    }


    public function menuwebsiteSlug()
    {
        $dt = $this->db->query("select * from menuwebsite where isdeleted=0")->result_array();

        foreach ($dt as $d) {
            $menuwebsite = $d["menuwebsite"];
            $id = $d["id"];
            $slug = str_replace(" ", "-", strtolower($menuwebsite));
            $this->db->query("update menuwebsite set slug='$slug' where id='$id'");
            //    $data["slug"] = $slug;
        }
    }
    public function upload_pdf()
    {
        $user       = rand(5, 10000);
        $fileName   = $_FILES["file"]["name"];
        $extension  = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp   = $_FILES["file"]["tmp_name"];
        $nmfile     = $user . '.' . $extension;
        $filetujuan = "berkas/pdf/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $filesimpan = base_url() . $filetujuan;
            $hasil      = array('nama' => $nmfile, 'path' => $filesimpan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    function downloadfile()
    {
        $nama_file = $this->uri->segment(3);
        $nama_file = str_replace('%20', ' ', $nama_file);
        // echo "ini namafile $nama_file";
        // $this->load->helper('download');
        // $data = file_get_contents('./berkas/file/'.$nama_file);
        // force_download($nama_file,$data);


        $this->load->helper('download');
        $data = file_get_contents('./berkas/file/' . $nama_file);
        force_download($nama_file, $data);
    }

    public function uploadfile()
    {
        $user       = rand(5, 10000);
        $fileName   = $_FILES["file"]["name"];
        $extension  = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileTemp   = $_FILES["file"]["tmp_name"];
        $nmfile     = $user . '.' . $extension;
        $filetujuan = "berkas/file/" . $nmfile;

        if (move_uploaded_file($fileTemp, $filetujuan)) {
            $filesimpan = base_url() . $filetujuan;
            $hasil      = array('nama' => $nmfile, 'path' => $filesimpan);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }

    public function uploaddinamis()
    {
        //https://stackoverflow.com/questions/34237020/jquery-plugin-croppie-to-crop-image-error/34623950#34623950
        //   $kolombase = $this->input->post("kolombase");

        if (isset($_POST['imagebase64'])) {
            $imagebase = $_POST["imagebase"];
            $data = $_POST["$imagebase"];
            $idcombine  =  date("YmdHis");

            list($type, $data) = explode(';', $data);
            list(, $data) = explode(',', $data);
            $data = base64_decode($data);
            $imageName = $idcombine . '.png';

            file_put_contents("assets/images/lampiran/$imageName", $data);

            // $path                     = "assets/images/lampirantemp/$imageName";
            $new_path                 = "assets/images/lampiran/" . $idcombine . ".png";
            $namafile = $idcombine . ".png";
            compress($new_path, $new_path, 80);


            $hasil = array("sukses" => "Y", "pesan" => "Berhasil", "path" => base_url() . "assets/images/lampiran/$namafile", "namafile" => $namafile);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($hasil));
        }
    }
    function update()
    {
        $ket = $this->uri->segment(3);
        $data = ["ket" => $ket];
        $this->db->insert("versionapp", $data);
    }

    function trialCurl()
    {
        // create curl resource
        $ch = curl_init();

        // set url
        // curl_setopt($ch, CURLOPT_URL, "https://sikumbang.ppdpp.id/lokasi-perumahan/$idlokasi");
        // -7.547599780148805, 110.61038078521757
        curl_setopt($ch, CURLOPT_URL, "https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=-7.547599780148805&lon=110.61038078521757");

        //return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

        // $output contains the output string
        $output = curl_exec($ch);
        echo $output;

        // close curl resource to free up system resources
        curl_close($ch);
    }

    // function kosongiTransaksiBlesscom(){
    //     kosongiTabel("bb_bulanan");
    //     kosongiTabel("det_bukubesar");
    //     kosongiTabel("stok_bulanan");
    //     kosongiTabel("log_stok");
    //     kosongiTabel("hargaperpcs");
    //     kosongiTabel("log_suplier");
    //     kosongiTabel("log_pelanggan");
    //     kosongiTabel("t_pembelianproduk");
    //     kosongiTabel("t_pembelianprodukdet");
    //     kosongiTabel("t_pengembalianproduk");
    //     kosongiTabel("t_pengembalianprodukdet");
    //     kosongiTabel("t_penjualanproduk");
    //     kosongiTabel("t_penjualanprodukdet");
    // }



    public function cekStokTidakMasukLog()
    {

        $data = $this->db->query("select a.id,b.nobukti,b.tglinvoice,c.nama,b.temp_id,
                                  b.idpelanggan from t_penjualandet a 
                                left join t_penjualan b 
                                on a.temp_id=b.temp_id 
                                left join m_barang c on a.idbarang=c.id
                                where (b.status='C' or b.status='I') and b.isdeleted=0
                                and ytpaket='Y' and jenisitem='barang' and a.isdeleted=0
                                and YEAR(b.tglinvoice)='2020' and MONTH(b.tglinvoice)='10'
                                order by b.tglinvoice asc
                              ")->result_array();
        foreach ($data as $d) {
            $iddetail = $d["id"];
            $nobukti = $d["nobukti"];
            $nama = $d["nama"];
            $tglinvoice = $d["tglinvoice"];
            $idpelanggan = $d["idpelanggan"];
            $temp_id = $d["temp_id"];

            $cek = $this->db->query("select * from log_stok where iddetail='$iddetail'");
            if ($cek->num_rows() == 0) {

                //    echo "iddetail $iddetail ini blm masuk $nobukti $tglinvoice , barang $nama <br>";
                $toStok = [
                    "content" => $this->db->query("select id,idbarang,qty,harga,idsatuan,ytpaket,idpaket from t_penjualandet where id='$iddetail'")->result_array(),
                    "iddivisi" => $this->session->userdata("iddivisi"),
                    "buktiorder" => "",
                    "buktiterima" => "",
                    "buktibeli" => "",
                    "buktijual" => "$nobukti",
                    "buktiretur" => "",
                    "buktiopname" => "",
                    "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                    "idpelanggan" => $idpelanggan,
                    "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                    "tgl" => $tglinvoice,
                    "time" => date("Y-m-d H:i:s"),
                    "user" => $this->session->userdata("username"),
                    "scope" => "hq",
                    "temp_id" => $temp_id,
                    "controller" => "Penjualanbarangjasa",
                ];

                $bulan = "10";
                $tahun = "2020";
                sendToLogStok($toStok, $bulan, $tahun);
            }
        }
    }

    function cekdetailHPP()
    {
        $temp_id = $this->uri->segment(3);
        $idakunhpppenjualan = getAkunBB("hpppenjualan");

        $tampil = "<table border='1px'>";
        $tampil .= "<tr>
                    <td>temp_id</td>
                    <td>Uraian</td>
                    <td>Nominal</td>
                    <td>DK</td>
                </tr>";


        $query = $this->db->query("select * from det_bukubesar where temp_id=$temp_id and idakun='$idakunhpppenjualan' and dk='1' order by num asc")->result_array();
        $total = 0;
        foreach ($query as $q) {
            $uraian = $q["uraian"];
            $nominal = $q["nominal"];
            $total += $nominal;
            $dk = $q["dk"];
            $tampil .= "<tr>
                        <td>$temp_id</td>
                        <td>$uraian</td>
                        <td>" . convMoneyCustom($nominal, 0) . "</td>
                        <td>$dk</td>
                    </tr>";
        }

        $tampil .= "<tr>
                    <td colspan='2'></td>
                    <td>" . convMoneyCustom($total, 0) . "</td>
                    <td></td>
                </tr>";


        $tampil .= "</table>";
        echo $tampil;
    }

    function createUserKegiatan()
    {
        $kegiatans = $this->db->query("select * from m_kegiatan where isdeleted=0")->result_array();
        foreach ($kegiatans as $u) {
            $idkegiatan = $u["id"];
            $level = "ADMIN KEGIATAN";
            $idleveluser = getIdLevel($level);

            // $cek = $this->db->query("select * from m_user where idkegiatan='$idkegiatan'")->num_rows();

            $username = "ADM-KEGIATAN-$idkegiatan";
            $user["user"] = $username;
            $password = rand(1000, 9999);

            $user["idlevel"]        = $idleveluser;
            $user["photo"]          = "img/profil/nouser.png";
            $user["namafile"]       = "nouser.png";
            $user["isdeleted"]      = 0;
            $user["created"]        = date("Y-m-d H:i:s");
            $user["namalengkap"]    = $this->input->post("nama");
            $user["email"]          = $this->input->post("email");;
            $user["idkegiatan"]         =  $idkegiatan;
            $user["idaplikasi"]     =  getIdAplikasi();
            $options = ['cost' => 10,];
            $user["password"]       = password_hash($password, PASSWORD_DEFAULT, $options);

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("m_user", $user);

            $update["user"] = $username;
            $update["password"] = $password;

            $this->db->where("id", $idkegiatan);
            $this->db->update("m_kegiatan", $update);
        }
    }
    function createUserProgram()
    {
        $programs = $this->db->query("select * from m_bidangprogram where isdeleted=0")->result_array();
        foreach ($programs as $u) {
            $idprogram = $u["id"];
            $level = "ADMIN PROGRAM";
            $idleveluser = getIdLevel($level);

            // $cek = $this->db->query("select * from m_user where idprogram='$idprogram'")->num_rows();

            $username = "ADM-PROGRAM-$idprogram";
            $user["user"] = $username;
            $password = rand(1000, 9999);

            $user["idlevel"]        = $idleveluser;
            $user["photo"]          = "img/profil/nouser.png";
            $user["namafile"]       = "nouser.png";
            $user["isdeleted"]      = 0;
            $user["created"]        = date("Y-m-d H:i:s");
            $user["namalengkap"]    = $this->input->post("nama");
            $user["email"]          = $this->input->post("email");;
            $user["idprogram"]         =  $idprogram;
            $user["idaplikasi"]     =  getIdAplikasi();
            $options = ['cost' => 10,];
            $user["password"]       = password_hash($password, PASSWORD_DEFAULT, $options);

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("m_user", $user);

            $update["user"] = $username;
            $update["password"] = $password;

            $this->db->where("id", $idprogram);
            $this->db->update("m_bidangprogram", $update);
        }
    }
    function createUserUnit()
    {
        $units = $this->db->query("select * from m_unit where isdeleted=0")->result_array();
        foreach ($units as $u) {
            $idunit = $u["id"];
            $level = "ADMIN UNIT";
            $idleveluser = getIdLevel($level);

            // $cek = $this->db->query("select * from m_user where idunit='$idunit'")->num_rows();

            $username = "ADM-UNIT-$idunit";
            $user["user"] = $username;
            $password = rand(1000, 9999);

            $user["idlevel"]        = $idleveluser;
            $user["photo"]          = "img/profil/nouser.png";
            $user["namafile"]       = "nouser.png";
            $user["isdeleted"]      = 0;
            $user["created"]        = date("Y-m-d H:i:s");
            $user["namalengkap"]    = $this->input->post("nama");
            $user["email"]          = $this->input->post("email");;
            $user["idunit"]         =  $idunit;
            $user["idaplikasi"]     =  getIdAplikasi();
            $options = ['cost' => 10,];
            $user["password"]       = password_hash($password, PASSWORD_DEFAULT, $options);

            $this->db->set('id', 'UUID()', FALSE);
            $this->db->insert("m_user", $user);

            $update["user"] = $username;
            $update["password"] = $password;

            $this->db->where("id", $idunit);
            $this->db->update("m_unit", $update);
        }
    }

    function cekJurnalTidakKomplit()
    {
        //penjualan jurnalnya ?
        $tabel = "t_penjualan";
        $datajual = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel")->result_array();
        foreach ($datajual as $databukti) {
            $temp_id = $databukti["temp_id"];
            $idbayar = $databukti["idbayar"]; //$this->input->post("idbayar");
            $bayar = cekBayar($idbayar);
            $ytpajak = $databukti["ytpajak"];

            $total = $databukti["total"];
            $totalbarang = $databukti["totalbarang"];
            $totalbarangbon = $databukti["totalbarangbon"];
            $totaljasa = $databukti["totaljasa"];
            $totaljasaorang = $databukti["totaljasaorang"];
            $nobukti = $databukti["nobukti"];

            $potonganpenjualan = $databukti["potonganpenjualan"];
            $service_charge = $databukti["service_charge"];
            $pajak = $databukti["pajak"];
            $grandtotal = $databukti["grandtotal"];
            $ongkoskirim = $databukti["ongkoskirim"];
            $ongkospotong = $databukti["ongkospotong"];
            $grandakhir = $databukti["grandakhir"];

            $forbb["temp_id"] = $databukti["temp_id"];
            $hasil = "";

            if ($ytpajak == "Y") {
                $bbpajak = $forbb;
                $bbpajak["idakun"] = getAkunBB("ppnkeluaran");
                $bbpajak["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbpajak["nominal"] = $pajak;

                $hasil .= "Nobukti $nobukti Pajak Keluaran = " . cekTrueBB($bbpajak) . "<br>";
            }

            // TODO JIKA ADAPOTONGAN       Sisi = 1 -> sama sama dengan kas/piutang/edc menambah sisi aktiva
            if ($potonganpenjualan > 0) {

                $bbpotongan = $forbb;
                $bbpotongan["idakun"] = getAkunBB("potonganpenjualan");
                $bbpotongan["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbpotongan["nominal"] = $potonganpenjualan;
                // $bbpotongan["uraian"] = "Potongan Penjualan $nobukti ke Pelanggan " . $pelanggan;


                $hasil .= "Nobukti $nobukti Pajak Potongan = " . cekTrueBB($bbpotongan) . "<br>";
            }
            // TODO JIKA SERVICE CHARGE
            if ($service_charge > 0) {

                $serviceCharge = $forbb;
                $serviceCharge["idakun"] = getAkunBB("pendServiceCharge");
                $serviceCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
                $serviceCharge["nominal"] = $service_charge;
                // $serviceCharge["uraian"] = "Service Charge $nobukti ke Pelanggan " . $pelanggan;


                $hasil .= "Nobukti $nobukti Service Charge = " . cekTrueBB($serviceCharge) . "<br>";

                //hutang service charge
                //hpp service charge
                //HPP Untuk SPV (HPP VS Hutang)
                $bbHtgServCharge = $forbb;
                $bbHtgServCharge["idakun"] = getAkunBB("hutangserviceCharge");
                $bbHtgServCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbHtgServCharge["nominal"] = $service_charge;
                $bbHtgServCharge["uraian"] = "Hutang Service Charge $nobukti ";

                $hasil .= "Nobukti $nobukti Hutang Service Charge = " . cekTrueBB($bbHtgServCharge) . "<br>";

                // TODO PERSEDIAAN BARANG - HPP

                $bbhppmami = $forbb;
                $bbhppmami["idakun"] = getAkunBB("hpp_komisi_servcharg");
                $bbhppmami["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbhppmami["nominal"] = $service_charge;
                // $bbhppmami["uraian"] = "Komisi Service Charge $nobukti ";
                $hasil .= "Nobukti $nobukti komisi SC = " . cekTrueBB($bbhppmami) . "<br>";
            }
            // TODO ONGKOS KIRIM   Sisi = 2  //pencatatan akun nominal
            if ($ongkoskirim > 0) {
                $bbongkir = $forbb;
                $bbongkir["idakun"] = getAkunBB("pendOngkosKirim");
                $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbongkir["nominal"] = $ongkoskirim;
                // $bbongkir["uraian"] = "Ongkos $nobukti Kirim " . $pelanggan;

                $hasil .= "Nobukti $nobukti  Ongkir = " . cekTrueBB($bbongkir) . "<br>";
            }

            // TODO ONGKOS POTONG   Sisi = 2  //pencatatan akun nominal
            if ($ongkospotong > 0) {
                $bbongkir = $forbb;
                $bbongkir["idakun"] = getAkunBB("pendOngkosPotong");
                $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbongkir["nominal"] = $ongkospotong;
                // $bbongkir["uraian"] = "Ongkos Potong $nobukti Kirim " . $pelanggan;
                $hasil .= "Nobukti $nobukti  Ongkospotong = " . cekTrueBB($bbongkir) . "<br>";
            }

            // TODO TUNAI -> KAS

            $status = "C";

            if ($bayar == "TUNAI") {
                $akunbayar = getAkunBB("kas");
            } elseif ($bayar == "KREDIT") {
                $akunbayar = getAkunBB("piutangdagang");
                $status = "I";
            } elseif ($bayar == "EDC") {
                $akunbayar = $databukti["idakun_edc"];
            }

            $bbbayar = $forbb;
            $bbbayar["idakun"] = $akunbayar;
            $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbbayar["nominal"] = $grandakhir;
            // $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
            $hasil .= "Nobukti $nobukti  Uang Masuk/Bayar = " . cekTrueBB($bbbayar) . "<br>";

            $bbbarang = $forbb;
            $bbbarang["idakun"] = getAkunBB("penjualan");
            $bbbarang["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbbarang["nominal"] = $totalbarang;
            // $bbbarang["uraian"] = "Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
            $hasil .= "Nobukti $nobukti  Penjualan = " . cekTrueBB($bbbarang) . "<br>";

            $bbbarangbon = $forbb;
            $bbbarangbon["idakun"] = getAkunBB("penjualanBon");
            $bbbarangbon["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbbarangbon["nominal"] = $totalbarangbon;
            // $bbbarangbon["uraian"] = "Penjualan $nobukti Kitchen ke Pelanggan " . $pelanggan;
            $hasil .= "Nobukti $nobukti  Uang Bon = " . cekTrueBB($bbbarangbon) . "<br>";

            $bbjasa = $forbb;
            $bbjasa["idakun"] = getAkunBB("penjualanJasa");
            $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbjasa["nominal"] = $totaljasa;
            // $bbjasa["uraian"] = "Penjualan $nobukti Room ke Pelanggan " . $pelanggan;

            $hasil .= "Nobukti $nobukti  Uang Jasa = " . cekTrueBB($bbjasa) . "<br>";

            $bbjasa = $forbb;
            $bbjasa["idakun"] = getAkunBB("penjualanJasaOrang");
            $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbjasa["nominal"] = $totaljasaorang;
            // $bbjasa["uraian"] = "Penjualan $nobukti Room ke Pelanggan " . $pelanggan;
            $hasil .= "Nobukti $nobukti  Penjualan Room = " . cekTrueBB($bbjasa) . "<br>";


            $detbarang = $this->db->query("select * from t_penjualandet where temp_id=$temp_id and
                                                            isdeleted=0 and jenisitem='barang'")->result_array();
            foreach ($detbarang as $dj) {
                $idbarang = $dj["idbarang"];
                $dz = barangShowOne($idbarang);
                $namabarang = $dz["justbarang"];
                $nominalhpp = $dj["hpp"];
                $nominalharga = $dj["harga"];
                $qty = $dj["qty"];
                $totalwoy = floatval($nominalhpp) * floatval($qty);
                // $ket = "Penjualan $nobukti $namabarang ke $pelanggan Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

                $bbstok = $forbb;
                $bbstok["idakun"] = getAkunBB("persBarang");
                $bbstok["dk"] = "2"; // 1=Debet , 2 = Kredit
                $bbstok["nominal"] = $totalwoy;
                // $bbstok["uraian"] = $ket;
                // $bbstok["idbarang"] = $idbarang;
                // $bbstok["hpp"] = $nominalhpp;
                // $bbstok["harga"] = $nominalharga;
                // $bbstok["jenis"] = "jual";

                $hasil .= "Nobukti $nobukti  Persediaan Barang = " . cekTrueBB($bbstok) . "<br>";


                // TODO PERSEDIAAN BARANG - HPP

                $bbhpp = $forbb;
                $idakunhpp = getAkunBB("hpppenjualan");
                // echo $idakunhpp." - ";
                $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
                $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
                $bbhpp["nominal"] = $totalwoy;
                // $bbhpp["uraian"] = $ket;
                // $bbhpp["idbarang"] = $idbarang;
                // $bbhpp["hpp"] = $nominalhpp;
                // $bbhpp["harga"] = $nominalharga;
                // $bbhpp["jenis"] = "jual";

                $hasil .= "Nobukti $nobukti  HPP Penjualan = " . cekTrueBB($bbhpp) . "<br>";

                // echo $this->db->last_query();

            }
        }
    }





    function updateModifiedIfNull()
    {
        /*
        pembelian = modified
        retur = modified
        penjualan = modified
        //set timeretur berdasarkan bukti retur
        t_returpenjualan = modified
        t_bayarhutang = modified
        t_pelunasan = modified
        t_setorkas = modified
        t_bankkeluar = modified
        t_kaskeluar = modified
        t_jurnalmemo = modified


        */

        $this->db->query("update t_pembelian set modified=created where modified IS NULL");
        $this->db->query("update t_returpembelian set modified=created where modified IS NULL");
        $this->db->query("update t_penjualan set modified=created where modified IS NULL");
        //timeretur
        $this->db->query("update t_pembelian set modified=created where modified IS NULL");
        $dataretur = $this->db->query("select *,date(modified) as tglretur from t_returpenjualan where status='C'");
        foreach ($dataretur->result_array as $dr) {
            $temp_idjual = $dr["temp_idjual"];
            $modified = $dr["modified"];
            $tglretur = $dr["tglretur"];

            $xx = [];
            $xx["timeretur"] = $modified;
            $xx["tglretur"] = $tglretur;

            $this->db->where("temp_id", $temp_idjual);
            $this->db->update("t_penjualan", $xx);
        }

        $this->db->query("update t_bayarhutang set modified=created where modified IS NULL");
        $this->db->query("update t_pelunasan set modified=created where modified IS NULL");
        $this->db->query("update t_setorkas set modified=created where modified IS NULL");
        $this->db->query("update t_bankkeluar set modified=created where modified IS NULL");
        $this->db->query("update t_kaskeluar set modified=created where modified IS NULL");
        $this->db->query("update t_jurnalmemo set modified=created where modified IS NULL");
    }

    function kosongiTransaksi()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);

        //pertama kali jalankan 
        $this->db->query("CREATE TABLE IF NOT EXISTS log_stoktemp like log_stok");
        $this->db->query("truncate log_stoktemp");
        $this->db->query("insert into log_stoktemp select * from log_stok");

        $this->db->query("CREATE TABLE IF NOT EXISTS det_bukubesartemp like det_bukubesar");
        $this->db->query("truncate det_bukubesartemp");
        $this->db->query("insert into det_bukubesartemp select * from det_bukubesar");



        $this->db->query("delete from log_suplier where month(tgl) >='$bulan' and year(tgl)='$tahun'");
        $this->db->query("delete from log_suplier where year(tgl) > '$tahun'");


        $this->db->query("delete from log_stok where month(created)>='$bulan' and year(created)='$tahun'");
        $this->db->query("delete from log_stok where year(created)>'$tahun'");

        $this->db->query("delete from log_input where bulan >='$bulan' and tahun='$tahun'");
        $this->db->query("delete from log_input where tahun >'$tahun'");

        $this->db->query("delete from det_bukubesar where month(tglposting)>='$bulan' and year(tglposting)='$tahun'");
        $this->db->query("delete from det_bukubesar where year(tglposting) > '$tahun'");

        $this->db->query("delete from hargaperpcs where month(timeposting) >= '$bulan' and year(timeposting)='$tahun'");
        $this->db->query("delete from hargaperpcs where  year(timeposting) > '$tahun'");




        // //log dari penjualan 
        $this->db->query("delete from log_pelanggan where month(created)='$bulan' and year(created)='$tahun'");
        $this->db->query("delete from log_jasa where month(created)='$bulan' and year(created)='$tahun'");
        $this->db->query("delete from log_jasaorang where month(created)='$bulan' and year(created)='$tahun'");
        $this->db->query("delete from log_kitchen where month(created)='$bulan' and year(created)='$tahun'");
        $this->db->query("delete from log_paket where month(created)='$bulan' and year(created)='$tahun'");

        $this->db->query("delete from log_pelanggan where year(created) > '$tahun'");
        $this->db->query("delete from log_jasa where year(created) > '$tahun'");
        $this->db->query("delete from log_jasaorang where year(created) > '$tahun'");
        $this->db->query("delete from log_kitchen where year(created) > '$tahun'");
        $this->db->query("delete from log_paket where year(created) > '$tahun'");

        // //delete bb_bulanan
        // //delete stok_bulanan
        $this->db->query("delete from bb_bulanan where bulan>=$bulan and tahun=$tahun");
        $this->db->query("delete from bb_bulanan where tahun>$tahun");

        $this->db->query("delete from stok_bulanan where bulan>=$bulan and tahun=$tahun");
        $this->db->query("delete from stok_bulanan where tahun>$tahun");


        if (COMPANY_ID == "CITRA UTAMA") {
            //hapus bulan september dulu. 
            $queryhapus_sept = "delete from det_bukubesar where year(tglposting)='2020' and month(tglposting)='9'";
            $this->db->query("$queryhapus_sept");
        }



        //kalau returjual -> berdasarkan temp_idjual
        $queryAll = " 
                    insert into urut_input (transaksi,temp_id,status,nobukti,modified,timeretur,nobuktiretur,temp_idbeli,sdheksekusi) 
                    select A.*,0
                        from 
                        (
                        (
                            select 'pembelian' as transaksi,a.temp_id,a.status,a.nobukti,a.modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli 
                            from t_pembelian a 
                            
                            
                            where a.status<>'O' and month(a.modified)='$bulan' and year(a.modified)='$tahun' and isdeleted=0
                                
                                )
                        UNION

                        (select 'returbeli' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,temp_idbeli from t_returpembelian 
                        where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        
                        UNION

                        (select 'penjualan' as transaksi,a.temp_id,a.status,a.nobukti,a.modified,'' as timeretur,a.nobuktiretur,0 as temp_idbeli 
                        from t_penjualan a 
                        
                        where a.status<>'O' and month(a.modified)='$bulan' and year(a.modified)='$tahun'  and isdeleted=0)
                        UNION

                        (select 'returjual' as transaksi,temp_id,status,nobukti,timeretur as modified,timeretur,nobuktiretur,0 as temp_idbeli 
                        from t_penjualan a where status='R' 
                        and month(a.timeretur)='$bulan' and year(a.timeretur)='$tahun'  and isdeleted=0 )
                    
                        UNION

                        

                        (select 'bayarhutang' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli from t_bayarhutang where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        UNION
                        (select 'pelunasan' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli from t_pelunasan where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        UNION
                        (select 'setorkas' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli from t_setorkas where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        UNION
                        (select 'bankkeluar' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli from t_bankkeluar where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        UNION
                        (select 'kaskeluar' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli from t_kaskeluar where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        UNION
                        (select 'jurnalmemo' as transaksi,temp_id,status,nobukti,modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli from t_jurnalmemo where status<>'O' and month(modified)='$bulan' and year(modified)='$tahun')
                        ) as A order by A.modified,A.temp_id asc


                    ";





        /*
                    Retur Jual Lama tidak perlu di eksekusi karena sdh ada di daftar penjualan 
                    (select 'returjuallama' as transaksi,temp_idjual,status,nobukti,modified as modified,NULL as timeretur,'' as nobuktiretur,0 as temp_idbeli 
                        from t_returpenjualan where status='C' and month(modified)='$bulan' and year(modified)='$tahun' and tglinvoice <='2020-11-03')
                        UNION

                    */
        $this->db->query("truncate urut_input");
        $this->db->query($queryAll);

        echo "Berhasil Kosongi transaksi Bulan $bulan, Tahun $tahun";



        //    if($bulan == "1") {
        //       $tahun = $tahun - 1;
        //       $bulan = "12";
        //     }else{
        //       $bulan = $bulan - 1;
        //     }
        // echo "ini bulan $bulan tahun $tahun";

        tutupbuku($bulan, $tahun);
    }

    function hitungUlangTransaksi()
    {

        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $opsi = $this->uri->segment(5);
        $offset = $this->uri->segment(6);
        $limit = $this->uri->segment(7);

        $setsession = array("sesbulan" => $bulan, "sestahun" => $tahun);
        $this->session->set_userdata($setsession);
        // echo "ini opsi $opsi";
        if ($opsi == "all") {
            $kondisi = "";
        } elseif ($opsi == "offset") {
            $kondisi = "limit 18446744073709551615 offset $offset";
        } elseif ($opsi == "limit") {
            $kondisi = "limit $limit";
        } elseif ($opsi == "limitDanOffset") {
            $kondisi = "limit $limit offset $offset";
        }

        echo "<table border='1px'>";
        echo "<tr>
                <td>No</td>
                <td>Waktu Eksekusi</td>
                <td>Tanggal</td>
                <td>Transaksi</td>
                <td>Nobukti</td>
                <td>Temp_id</td>
                <td>Temp_id Beli</td>
                <td>Sukses</td>
                <td>Pesan</td>
                <!-- <td>Penjualan</td>
                <td>HPP</td>
                <td>Penj-HPP</td>
                <td>Ongkos Kirim</td>
                <td>Ongkos Potong</td>
                <td>Potongan</td> -->
                <td>Global Laba Rugi</td>
                <td>Aktiva</td>
                <td>Pasiva</td>
                <td>Balance</td>
                <td>Stok BB</td>
                <td>Stok Fisik</td>
                <td>YT Selisih Stok</td>
                <td>Eksekusi</td>
                </tr>";


        $ds = $this->db->query("select * from urut_input where year(modified)='$tahun' and month(modified)='$bulan' and sdheksekusi=0 order by id asc $kondisi");
        //   $ds = $this->db->query("select * from urut_input order by id asc $kondisi");
        //   echo $this->db->last_query();
        $no = 0;

        foreach ($ds->result_array() as $d) {
            $no++;
            $transaksi    = $d["transaksi"];
            $temp_id      = $d["temp_id"];
            $temp_idbeli  = $d["temp_idbeli"];
            $status       = $d["status"];
            $nobukti      = $d["nobukti"];
            $modified     = $d["modified"];
            $timeretur    = $d["timeretur"];
            $nobuktiretur = $d["nobuktiretur"];
            $temp_idbeli  = $d["temp_idbeli"];
            $id = $d["id"];

            //   $this->db->trans_begin();

            if ($transaksi == "pembelian") {
                $hasil = postingBeli($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "returbeli") {
                $hasil = postingReturBeli($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "penjualan") {
                $hasil = postingPenjualan("Y", $temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "returjual") {
                //   echo "masuk retur jual di Tools, temp_id $temp_id <br>";
                $hasil = postingReturJual("Y", $temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "bayarhutang") {
                $hasil = postingBayarHutang($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "pelunasan") {
                $hasil = postingPelunasan($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "setorkas") {
                $hasil = postingSetorKas($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "bankkeluar") {
                $hasil = postingBankKeluar($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "kaskeluar") {
                $hasil = postingKasKeluar($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            } elseif ($transaksi == "jurnalmemo") {
                $hasil = postingJurnalMemo($temp_id, "old");
                $Sukses = $hasil["Sukses"];
                $Pesan = $hasil["Pesan"];
            }

            //cek neraca 
            // $this->updateBBAkumBulanan2($bulan,$tahun);
            //echo logTime("Get Neraca");
            $neraca = getNeraca($bulan, $tahun);
            //echo logTime("Get Neraca-end");




            //$hasil = array("LR"=>convMoneyCustom($nilailr,2),"Aktiva"=>convMoneyCustom($nilaiAktiva,2),"Pasiva"=>convMoneyCustom($nilaipasiva,2),"Balance"=>$balance);
            $LR = $neraca["LR"];
            $Aktiva = $neraca["Aktiva"];
            $Pasiva = $neraca["Pasiva"];
            $Balance = $neraca["Balance"];

            $datetime = date("Y-m-d H:i:s");

            // $detjual = getJualHPP($temp_id,$transaksi);
            // $nominaljual = convMoneyCustom( $detjual["nominaljual"],2);
            // $nominalhpp = convMoneyCustom($detjual["nominalhpp"],2);
            // $laba = convMoneyCustom($detjual["laba"],2);
            // $ongkir = convMoneyCustom($detjual["ongkir"],2);
            // $ongpot = convMoneyCustom($detjual["ongpot"],2);
            // $potjual = convMoneyCustom($detjual["potjual"],2);

            // if(floatval($detjual["laba"]) < 0  && $transaksi=="penjualan"){
            //     $Sukses = "Y";
            //     $Pesan  = "Laba Minus";
            // }

            if ($Balance == "Tidak") {
                $Sukses = "Y";
                $Pesan  = "Neraca Tidak Balance";
            }

            //compare stok di bukubesar dengan itung2an fisik x hargaperpcs (dari stok_bulanan)
            $idakunpersediaan = getAkunBB("persBarang");


            $stokBB          = getSaldo($idakunpersediaan, $bulan, $tahun);
            // echo $this->db->last_query();
            $saldoStokBB    = $stokBB["s_akhir"];
            $saldoStokFisik = getNilaiStok($bulan, $tahun);

            $selisihstok    = $saldoStokFisik - $saldoStokBB;

            $stokbukubesar =  convMoneyCustom($saldoStokBB, 2);

            $stokfisik     = convMoneyCustom(getNilaiStok($bulan, $tahun), 2);

            //echo logTime("Finish Stok");

            if ($selisihstok != 0) {

                $Sukses = "T";
                $Pesan  = "Nominal Stok tidak sama, Pertama kali, Truncate hargaperpcs dl y";
                $ytselisihstok = "Y";
            } else {
                $ytselisihstok = "T";
            }

            // if($Balance=="Tidak" || $Sukses=="T" || ($transaksi=="penjualan" && $nominalhpp=="0.00")){
            if ($Balance == "Tidak" || $Sukses == "T") {
                $this->db->query("update urut_input set sdheksekusi=0 where id=$id");
            } else {
                $this->db->query("update urut_input set sdheksekusi=1,waktu_eksekusi='$datetime' where id=$id");
            }

            /*
            yang dihapus
            <td>$nominaljual</td>
                    <td>$nominalhpp</td>
                    <td>$laba</td>
                    <td>$ongkir</td>
                    <td>$ongpot</td>
                    <td>$potjual</td>

            */

            echo "<tr>
                    <td>$id</td>
                    <td>$datetime</td>
                    <td>$modified</td>
                    <td>$transaksi</td>
                    <td>$nobukti</td>
                    <td>$temp_id</td>
                    <td>$temp_idbeli</td>
                    <td>$Sukses</td>
                    <td>$Pesan</td>
                    
                    <td>$LR</td>
                    <td>$Aktiva</td>
                    <td>$Pasiva</td>
                    <td>$Balance</td>
                    <td>$stokbukubesar</td>
                    <td>$stokfisik</td>
                    <td>$ytselisihstok</td>
                    <td>Y</td>
                </tr>";

            // if($Balance=="Tidak" || $Sukses=="T" || ($transaksi=="penjualan" && (floatval($nominalhpp) < 0))){
            if ($Balance == "Tidak" || $Sukses == "T") {
                echo $Pesan;
                echo "<br> berhenti di id $id";

                break;
            }
        }

        tutupbuku($bulan, $tahun);

        echo "</table>";
    }
    function CekStokTidakSama()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        // $bulan = 6;
        // $tahun = 2020;
        $barang = $this->db->query("select * from m_barang where isdeleted=0")->result_array();
        $nilaistok = 0;

        echo "<table border='1px'>
                <tr>
                <td>No</td>
                <td>Nama Barang</td>
                <td>ID Barang</td>
                <td>Buku Besar</td>
                <td>di HargaPerPCS</td>
                <td>di Stok Bulanan</td>
                <td>YTSama</td>
                </tr>";

        $no = 0;
        foreach ($barang as $b) {
            $no++;
            $idbarang = $b["id"];
            $nominalstok = $this->db->query("select grandtotal from stok_bulanan where idbarang='$idbarang' and bulan='$bulan' and tahun='$tahun'")->row_array();

            $grandtotal = $nominalstok["grandtotal"];
            $nilaistok += $grandtotal;
            $nilaiStokbarang = getNilaiStokBarang($idbarang);
            $querylast = $this->db->last_query();

            //cek di bukubesar 

            //cek bukubesar 
            $idakunpers = getAkunBB("persBarang");
            $angkastokbbmasuk = $this->db->query("select sum(if(dk=1,nominal,0)) - sum(if(dk=2,nominal,0)) as nilaibukubesar from det_bukubesar where idakun='$idakunpers' and idbarang='$idbarang'")->row_array();
            $nilaibukubesar = $angkastokbbmasuk["nilaibukubesar"];

            // // echo " - Stok masuk ".$jml." <br>";
            // $angkastokbbkeluar = $this->db->query("select sum(nominal) as total from det_bukubesar where idakun='$idakunpers' and dk=2  and idbarang='$idbarang'")->row_array();
            // $jmlkeluar = $angkastokbbkeluar["total"];

            // $nilaibukubesar = $jml-$jmlkeluar;

            $ytsama = "Y";
            $indikator = "";

            if (floatval($nilaibukubesar) != floatval($nilaiStokbarang)) {
                $ytsama = "T";
                $indikator .= "1 ";
            }

            if (floatval($nilaibukubesar) != floatval($grandtotal)) {
                $ytsama = "T";
                $indikator .= "2 ";
            }

            if (floatval($nilaiStokbarang) != floatval($grandtotal)) {
                $ytsama = "T";
                $indikator .= "3 ";
            }



            if ($ytsama == "Y") {
                $sama = "Nilai Sama";
                $bgcolor = "";
            } else {
                $sama = "Tidak";
                $bgcolor = "bgcolor='red'";
            }

            $dtbarang = getInfoBarang($idbarang);
            $namabarang = $dtbarang["nama"];

            echo "<tr>
                    <td $bgcolor>$no</td>
                    <td $bgcolor>$namabarang</td>
                    <td $bgcolor>$idbarang</td>
                    <td $bgcolor>" . convMoneyCustom($nilaibukubesar, 2) . "</td>
                    <td $bgcolor>" . convMoneyCustom($nilaiStokbarang, 2) . "</td>
                    <td $bgcolor>" . convMoneyCustom($grandtotal, 2) . "</td>
                    <td $bgcolor>$sama $indikator</td>
                </tr>";

            //    echo "Nilai di Stok  -  , Nilai di hargaperpcs  , nilai di stok_bulanan = , dan hasilnya <br>";
        }

        echo "</table>";

        // echo "ini grandtotal ".convMoneyCustom($nilaistok,2);


        // echo " - Stok keluar ".$jmlkeluar." <br>";
        // echo "Stok Sisa ".convMoneyCustom($sisa,2);







    }

    function showJurnalByTempID()
    {
        $temp_id = $this->uri->segment(3);
        $this->db->select("c.nokat,b.urut,concat(c.nokat,b.urut,'.',a.noakun) as noakun,d.ap,f.nama as barang ");
        $this->db->from("det_bukubesar e");

        $this->db->join("m_akun a", "e.idakun=a.id", "left");
        $this->db->join("m_urutbb b", "b.id=a.idurut", "left");
        $this->db->join("m_kategoribb c", "c.id=b.idkat", "left");
        $this->db->join("m_ap d", "d.id=a.idap", "left");
        $this->db->join("m_barang f", "e.idbarang=f.id", "left");
        $this->db->where("e.temp_id", $temp_id);


        $data = $this->db->get()->result_array();
        print_r($data);
    }

    function hapusDari()
    {
        $id = $this->uri->segment(3);
        $month = $this->uri->segment(4);
        $year = $this->uri->segment(5);

        $created = "2020-12-19 11:32:02";

        $mulaihapus = $this->db->query("select * from urut_input where id>=$id and sdheksekusi=1")->result_array();
        foreach ($mulaihapus as $mh) {
            $temp_id = $mh["temp_id"];
            $iddet = $mh["id"];
            $modified = $mh["modified"];

            //   $dt1 = "select * from log_suplier where temp_id = $temp_id  and created='$modified'";
            //  $dt2 = "select * from log_stok where temp_id = $temp_id  and created='$modified'";
            //  $dt3 = "select * from det_bukubesar where temp_id = $temp_id and created='$modified'";
            //  echo $dt3;
            //  echo "<br>";
            //  $dt4 = "select * from hargaperpcs where temp_id =$temp_id  and created='$modified'";


            // //  log dari penjualan 
            //  $dt5 = "select * from log_pelanggan where temp_id = $temp_id  and created='$modified'";
            //  $dt6 = "select * from log_jasa where temp_id = $temp_id  and created='$modified'";
            //  $dt7 = "select * from log_jasaorang where temp_id = $temp_id  and created='$modified'";
            //  $dt8 = "select * from log_kitchen where temp_id = $temp_id  and created='$modified'";
            //  $dt9 = "select * from log_paket where temp_id = $temp_id  and created='$modified'";



            // $this->db->query("delete from log_suplier where temp_id = $temp_id  and created='$modified'");
            // $this->db->query("delete from log_stok where temp_id = $temp_id  and created='$modified'");
            // $this->db->query("delete from det_bukubesar where temp_id = $temp_id and created='$modified'");
            // $this->db->query("delete from hargaperpcs where temp_id =$temp_id  and created='$modified'");


            // //log dari penjualan 
            // $this->db->query("delete from log_pelanggan where temp_id = $temp_id  and created='$modified'");
            // $this->db->query("delete from log_jasa where temp_id = $temp_id  and created='$modified'");
            // $this->db->query("delete from log_jasaorang where temp_id = $temp_id  and created='$modified'");
            // $this->db->query("delete from log_kitchen where temp_id = $temp_id  and created='$modified'");
            // $this->db->query("delete from log_paket where temp_id = $temp_id  and created='$modified'");

            echo "delete berhasil";

            // $this->db->query("update urut_input set sdheksekusi=0 where id=$iddet");



        }

        // $this->updateBBAkumBulanan2($month,$year);

    }

    function StokTidakSama()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $idbarang = $this->uri->segment(5);



        //bismillah
        //urutkan by log_stok
        //hitung di buku besar
        //hitung di hargaperpcs
        //hitung di stok_bulanan
        //bismillah
    }



    function selectDetailTransaksiJual()
    {
        $CI = &get_instance();
        // $tabel = $this->uri->segment(3);
        $temp_id = $this->uri->segment(3);
        $query = $CI->db->query("SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, 
        concat(d.kode, ' # ', d.nama) as namaroom, 
        concat(e.kode, ' # ', e.nama) as namakitchen, concat(f.kode, ' # ', f.nama) as namaguide, 
        concat(g.nobukti, ' # ', g.nama) as namapaket, c.satuan
                FROM t_penjualandet a
                LEFT JOIN m_barang b ON a.idbarang=b.id
                LEFT JOIN m_rooms d ON a.idbarang=d.id
                LEFT JOIN m_itemkitchen e ON a.idbarang=e.id
                LEFT JOIN m_guideservice f ON a.idbarang=f.id
                LEFT JOIN t_paket g ON a.idbarang=g.id
                LEFT JOIN m_satuanbarang c ON a.idsatuan=c.id
                WHERE a.temp_id = '2849'
                AND a.isdeleted = '0'
                AND a.ytpaket <> 'Y'
                ORDER BY a.num ASC")->result_array();
        //


        echo "<table border='1px'>
            <tr>
                <td>Id Barang</td>
                <td>Barang</td>
                <td>Qty</td>
                <td>Satuan</td>
                <td>Hpp</td>
                <td>Harga</td>
                <td>Laba Satuan</td>
                <td>Total</td>
            </tr>";

        foreach ($query as $q) {
            $idbarang = $q["idbarang"];
            $barang = $q["namabarang"];
            $qty = $q["qty"];
            $satuan = $q["satuan"];
            $hpp = $q["hpp"];
            $harga = $q["harga"];
            $total = $q["total"];
            $labasatuan = $harga - $hpp;

            echo "<tr>
                    <td>$idbarang</td>
                    <td>$barang</td>
                    <td>$qty</td>
                    <td>$satuan</td>
                    <td>" . convMoneyCustom($hpp, 2) . "</td>
                    <td>" . convMoneyCustom($harga, 2) . "</td>
                    <td>" . convMoneyCustom($labasatuan, 2) . "</td>
                    <td>" . convMoneyCustom($total, 2) . "</td>
                </tr>";
        }
        echo "</table>";

        /*
        array("#", "Barang", "Qty","Satuan", "@Harga","Total", "Action");

        */
    }

    function updatePenjualanSdhBayarBlmBayar()
    {
        $penjualankredit = $this->db->query("select * from t_penjualan a left join m_bayar b on a.idbayar=b.id where a.isdeleted=0 and b.ketbayar='KREDIT'")->result_array();
        echo "<table border='1px'>";
        echo "<tr>
            <td>No</td>
            <td>Nobukti</td>
            <td>Grand Akhir</td>
            <td>SdhBayar</td>
            <td>BlmBayar</td>
            <td>Selisih</td>
            <td>Beda</td>
            <td>query</td>
            </tr>";
        $no = 0;
        foreach ($penjualankredit as $p) {
            $nobukti = $p["nobukti"];
            $id = $p["id"];
            $grandakhir = $p["grandakhir"];
            $cek = $this->db->query("select sum(if(jenis='KREDIT',grandtotal,0)) as totkredit,
                                            sum(if(jenis='BAYAR',grandtotal,0)) as totbayar 
                                    from log_pelanggan where buktijual='$nobukti'")->row_array();
            $totbayar = $cek["totbayar"];
            $totkredit = $cek["totkredit"];

            $sdhbayar = $totbayar;
            $blmbayar = $totkredit - $totbayar;

            $selisih = $sdhbayar + $blmbayar;

            if ($selisih > $grandakhir) {
                $sel = "lebihbesar";
            } else {
                $sel = "sama";
            }
            $no++;

            echo "<tr>
                <td>$no</td>
                <td>$nobukti</td>
                <td>" . convMoneyCustom($grandakhir, 0) . "</td>
                <td>" . convMoneyCustom($sdhbayar, 0) . "</td>
                <td>" . convMoneyCustom($blmbayar, 0) . "</td>
                <td>" . convMoneyCustom($selisih, 0) . "</td>
                <td>" . $sel . "</td>";


            $up = ["blmbayar" => $blmbayar, "sdhbayar" => $sdhbayar];
            $this->db->where("nobukti", $nobukti);
            $this->db->update("t_penjualan", $up);

            echo "<td>" . $this->db->last_query() . "</td> 
                </tr>";
        }
        echo  "</table>";
    }

    function cekInputJualSatuan()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);

        $data = $this->db->query("select a.idbarang,a.idsatuan,a.temp_id,b.nobukti from t_penjualandet a left join t_penjualan b on a.temp_id=b.temp_id where month(b.modified)='$bulan'
                               and year(b.modified)='$tahun' and b.isdeleted=0 and a.isdeleted=0 ")->result_array();
        foreach ($data as $d) {
            $idbarang = $d["idbarang"];
            $idsatuan = $d["idsatuan"];
            $nobukti = $d["nobukti"];
            $temp_id = $d["temp_id"];
            $barang = getInfoBarang($idbarang);
            $satinput = getInfoSatuan($idsatuan);
            $namabarang = $barang["nama"];
            //cek satuan default tidak 
            $cek = $this->db->query("select * from m_barang where id='$idbarang' and idsatuan='$idsatuan'");

            if ($cek->num_rows() == 0) {
                //cek sat default 
                $cekbar = $this->db->query("select idsatuan from m_barang where id='$idbarang'")->row_array();

                $idsatuandefault = $cekbar["idsatuan"];
                $satdefault = getInfoSatuan($idsatuandefault);
                // $satdefault = $satdef["satuan"];

                //cek di hargasatuan
                $cek2 = $this->db->query("select * from satuanjual where idbarang='$idbarang' and idsatuandefault='$idsatuandefault' and idsatuanconvert='$idsatuan'")->num_rows();
                if ($cek2 == 0) {
                    echo "Cek $nobukti , temp_id $temp_id, idbarang $idbarang barang $namabarang , satinput $satinput, satdefault  $satdefault blm ada harga satuan <br>";
                }
            }
        }
    }









    function cekSub()
    {
        $buktireturbeli = $this->uri->segment(3);
        $pj = strlen($buktireturbeli);
        $pjnew = $pj - 2;
        $nobuktiretur = substr($buktireturbeli, 0, $pjnew);
        echo $nobuktiretur;
        // RB20A02HQ0017-1-1
    }

    function cekDetBukuBesarStok()
    {
        // $idbarang = $this->uri->segment(3);
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);

        $akunpers = getAkunBB("persBarang");

        $total = 0;

        //start <td>Buku Besar Detail</td>
        $barang = $this->db->query("select * from m_barang where isdeleted=0")->result_array();
        echo "<table border='1px'>
            <tr>
            <td>IDBARANG</td>
            <td>Barang</td>
            <td>FISIK</td>
            <td>Buku Besar</td>
           
            <td>Status</td>
            </tr>";

        foreach ($barang as $b) {
            $nama = $b["nama"];
            $idbarang = $b["id"];
            //cek nominal fisik
            $fis = $this->db->query("select grandtotal from stok_bulanan where idbarang='$idbarang' and bulan=$bulan and tahun=$tahun")->row_array();
            $stokfisik = convMoneyCustom($fis["grandtotal"], 2);

            $bb  = $this->db->query("select sum(if(dk=1,nominal,0)) - sum(if(dk=2,nominal,0)) as nilaistok from det_bukubesar where idbarang='$idbarang'
                                  and idakun='$akunpers' ")->row_array();

            $stokbb = convMoneyCustom($bb["nilaistok"], 2);



            // $detbukubesar = $this->db->query("select * from det_bukubesar where year(tglposting)<='$tahun' and 
            //                                   month(tglposting)<='$bulan' and idbarang='$idbarang' and idakun='$akunpers' order by created asc")->result_array();
            $detbukubesar = $this->db->query("select * from det_bukubesar where idbarang='$idbarang' and idakun='$akunpers' order by created asc")->result_array();

            $total = 0;

            foreach ($detbukubesar as $d) {
                $tglposting = $d["tglposting"];
                $idakun = $d["idakun"];
                $namaakun = getnoakunkomplit($idakun);
                $akunkomplit = $namaakun["akunkomplit"];
                $nobukti = $d["nobukti"];
                $uraian = $d["uraian"];
                $dk = $d["dk"];
                $nominal = $d["nominal"];
                $temp_id = $d["temp_id"];
                $hpp = $d["hpp"];
                $harga = $d["harga"];
                $jenis = $d["jenis"];
                $temp_idbeli = $d["temp_idbeli"];
                $idbarang = $d["idbarang"];

                if ($dk == 1) {
                    $total += $nominal;
                } else {
                    $total -= $nominal;
                }
            }

            $sama = "";

            $nettotal = convMoneyCustom($total, 2);
            if ($nettotal == "0") {
                $nettotal = "0,00";
            }
            if ($stokfisik == "0") {
                $stokfisik = "0,00";
            }

            if ($stokbb == "0") {
                $stokbb = "0,00";
            }

            if ($stokfisik != $stokbb) {
                $sama = "Tidak";
            }

            if ($sama == "Tidak") {
                //cek last hargaperpcs
            }


            // if($sama=="Tidak"){
            echo "<tr>
            <td>$idbarang</td>
            <td>$nama</td>
            <td>$stokfisik</td>
            <td>" . $stokbb . "</td>
           
            <td>$sama</td>
           </tr>";

            // } <td>".$nettotal."</td>


        }
        echo "  </table>";
        //end
    }

    function cekDetBukuBesarStokSelf()
    {
        $idbarang = $this->uri->segment(3);
        $bulan = $this->uri->segment(4);
        $tahun = $this->uri->segment(5);

        $akunpers = getAkunBB("persBarang");

        $total = 0;

        //start

        $detbukubesar = $this->db->query("select * from det_bukubesar where idbarang='$idbarang' and idakun='$akunpers' order by created asc")->result_array();

        $total = 0;

        echo "<table border='1px'>
                <tr>
                  <td>Tanggal</td>
                  <td>Nobukti</td>
                  <td>Nama Akun</td>
                  <td>Barang</td>
                  <td>Uraian</td>
                  <td>Temp_id</td>
                  <td>DK</td>
                  <td>Nominal</td>
                  <td>Jenis</td>
                  <td>Saldo</td>
                  <td>Temp_id Beli</td>
                </tr>
             ";

        foreach ($detbukubesar as $d) {
            $tglposting  = $d["tglposting"];
            $idakun      = $d["idakun"];
            $namaakun    = getnoakunkomplit($idakun);
            $akunkomplit = $namaakun["akunkomplit"];
            $nobukti     = $d["nobukti"];
            $uraian      = $d["uraian"];
            $dk          = $d["dk"];
            $nominal     = $d["nominal"];
            $temp_id     = $d["temp_id"];
            $barang = getInfoBarang($idbarang);
            $namabarang = $barang["nama"];
            $hpp = $d["hpp"];
            $harga = $d["harga"];
            $jenis = $d["jenis"];
            $temp_idbeli = $d["temp_idbeli"];

            if ($dk == 1) {
                $total += $nominal;
            } else {
                $total -= $nominal;
            }

            echo "
                <tr>
                  <td>$tglposting</td>
                  <td>$nobukti</td>
                  <td>$akunkomplit</td>
                  <td>$namabarang</td>
                  <td>$uraian</td>
                  <td>$temp_id</td>
                  <td>$dk</td>
                  <td>" . convMoneyCustom($nominal, 2) . "</td>
                  <td>$jenis</td>
                  <td>" . convMoneyCustom($total, 2) . "</td>
                  <td>$temp_idbeli</td>
                </tr>
             ";
        }


        echo "  </table>";
        //end
    }

    function compareStokBBvsFisik()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);

        $barang = $this->db->query("select * from m_barang where isdeleted=0")->result_array();
        echo "<table>
            <tr>
            <td>Barang</td>
            <td>FISIK</td>
            <td>Buku Besar</td>
            <td>Status</td>
            </tr>";
        foreach ($barang as $b) {
            $nama = $b["nama"];
            $idbarang = $b["id"];
            //cek nominal fisik
            $fis = $this->db->query("select grandtotal from stok_bulanan where idbarang='$idbarang' and bulan=$bulan and tahun=$tahun")->row_array();
            $stokfisik = convMoneyCustom($fis["grandtotal"], 2);

            $bb  = $this->db->query("select sum(if(dk=1,nominal,0)) - sum(if(dk=2,nominal,0)) as nilaistok from det_bukubesar where idbarang='$idbarang'
                                 and YEAR(tglposting)<='$tahun' and MONTH(tglposting)<='$bulan'")->row_array();

            $stokbb = convMoneyCustom($bb["nilaistok"], 2);

            $sama = "";
            if ($stokbb != $stokfisik) {
                $sama = "Tidak";
            }

            echo "<tr>
                <td>$nama</td>
                <td>$stokfisik</td>
                <td>$stokbb</td>
                <td>$sama</td>
               </tr>";
        }
        echo "  </table>";
    }

    function cekHargaperPCS()
    {
        $idbarang = $this->uri->segment(3);
        $bulan = $this->uri->segment(4);
        $tahun = $this->uri->segment(5);

        echo "<table border='1px'>";
        echo "<tr>
            <td>Created</td>
            <td>Nama Barang</td>
            <td>Jenis</td>
            <td>Harga</td>
            <td>Qty</td>
            <td>Total</td>
            <td>Qty Akhir</td>
            
            <td>Harga Per PCS</td>
            <td>Nilai Akhir</td>
            <td>Temp_id</td>
         </tr>";
        $data = $this->db->query("select a.*,b.nama from hargaperpcs a left join m_barang b on a.idbarang=b.id where a.idbarang='$idbarang' order by id asc")->result_array();
        foreach ($data as $d) {

            $created = $d["created"];
            $nama = $d["nama"];
            $jenis = $d["jenis"];
            $harga = $d["harga"];
            $qty = $d["qty"];
            $total = $d["total"];
            $qtyakhir = $d["qtyakhir"];
            $nilaiakhir = $d["nilaiakhir"];
            $hargaperpcs = $d["hargaperpcs"];
            $temp_id = $d["temp_id"];

            echo "<tr>
               <td>" . $created . "</td>
               <td>" . $nama . "</td>
               <td>" . $jenis . "</td>
               <td>" . $harga . "</td>
               <td>" . $qty . "</td>
               <td>" . convMoneyCustom($total, 2) . "</td>
               <td>" . convMoneyCustom($qtyakhir, 2) . "</td>
               <td>" . convMoneyCustom($hargaperpcs, 2) . "</td>
               <td>" . convMoneyCustom($nilaiakhir, 2) . "</td>
               <td>" . $temp_id . "</td>
             </tr>";
        }
        //cek stok bulanan 
        $stokbu = $this->db->query("select * from stok_bulanan where idbarang='$idbarang' and bulan=$bulan and tahun=$tahun")->row_array();
        $stokbulanan = $stokbu["grandtotal"];
        echo "<tr>
            <td colspan='8'>Stok Bulanan =</td>
            <td>" . convMoneyCustom($stokbulanan, 2) . "</td>
         </tr>";

        echo "</table>";
    }

    function cekDetailJualOrBeli()
    {
        $temp_id = $this->uri->segment(4);
        $transaksi = $this->uri->segment(3);
        if ($transaksi == "beli") {
            $tabel = "t_pembeliandet";
            $tabelmaster = "t_pembelian";
        } elseif ($transaksi == "jual") {
            $tabel = "t_penjualandet";
            $tabelmaster = "t_penjualan";
        }
        //cek detail pembelian 
        $detbeli = $this->db->query("SELECT a.*, concat(b.kode, ' # ', b.nama) as namabarang, ifnull(e.harga, '0') as hargabeli, c.satuan, h.status
                                    FROM $tabel a
                                    LEFT JOIN m_barang b ON a.idbarang=b.id
                                    LEFT JOIN $tabelmaster h ON a.temp_id=h.temp_id
                                    LEFT JOIN m_satuanbarang c ON b.idsatuan=c.id
                                    LEFT JOIN (select a.*,concat(b.kode,' - ',b.nama) as namanya from
                                                            hargabelibarang a
                                                            left join m_suplier b on a.idsuplier=b.id
                                                            where a.ypakai='Y' ) 
                                                            e ON e.idbarang=a.idbarang
                                    WHERE a.temp_id = '$temp_id'
                                    AND a.isdeleted = '0'")->result_array();
        echo "<table border='1px'>";
        echo "<tr>
            <td>No</td>
            <td>Barang</td>
            <td>Idbarang</td>
            <td>Qty</td>
            <td>HArga</td>
            <td>Total</td>
            <td>Fisik</td>
            <td>NominalBB</td>
            <td>Status</td>
          </tr>";
        $no = 0;
        foreach ($detbeli as $b) {
            $no++;
            $Barang = $b["namabarang"];
            $Idbarang = $b["idbarang"];
            $Qty = $b["qty"];
            if ($transaksi == "beli") {
                $HArga = $b["harga"];
                $Total = convMoneyCustom($b["total"], 2);
            } elseif ($transaksi == "jual") {
                $HArga = $b["hpp"];
                $Total = convMoneyCustom($HArga * $Qty, 2);
                echo "ini Harga $HArga and qty $Qty <br>";
            }



            $nilaiakhirfisik = convMoneyCustom(getNilaiTotalPCS($Idbarang, $this->session->userdata("iddivisi")), 2); //ambil dari hargaperpcs 
            //cek yang masuk di bukubesar 
            $idakunpersediaan = getAkunBB("persBarang");
            $ceknominaldibb = $this->db->query("select nominal from det_bukubesar where temp_id=$temp_id and idbarang='$Idbarang'")->row_array();
            $nominalbb = convMoneyCustom($ceknominaldibb["nominal"], 2);


            if ($nilaiakhirfisik == $Total) {
                $status = "";
            } else {
                $status = "Tidak Sama";
            }
            echo "<tr>
            <td>$no</td>
            <td>$Barang</td>
            <td>$Idbarang</td>
            <td>$Qty</td>
            <td>$HArga</td>
            <td>$Total</td>
            <td>$nilaiakhirfisik</td>
            <td>$nominalbb</td>
            <td>$status</td>
          </tr>";
        }
        echo "</table>";
    }

    function reloadPostingBBPenjualan()
    {
        $temp_id = $this->uri->segment(3);
        $tabel = "t_penjualan";
        $tabeldetail = "t_penjualandet";
        //cek statusnya C or R or O 
        $rekapTotal = rekapTotalPenjualan($tabel, $tabeldetail, $temp_id);
        $databukti = $this->db->query("select *,YEAR(tglinvoice) as tahun,MONTH(tglinvoice) as bulan from $tabel where temp_id=$temp_id")->row_array();

        //data pelangagn
        $idpelanggan = $databukti["idpelanggan"];
        $dtpelanggan = getInfoPelanggan($idpelanggan);
        $pelanggan   = $dtpelanggan["kode"] . " - " . $dtpelanggan["namalengkap"];

        $sdhbayar = $rekapTotal["sdhbayar"];
        $blmbayar = $rekapTotal["blmbayar"];
        $status = $databukti["status"];
        // if($status!="O" && $status!="R"){

        $idbayar = $databukti["idbayar"]; //$this->input->post("idbayar");
        $bayar = cekBayar($idbayar);
        $ytpajak = $databukti["ytpajak"];

        $total = $databukti["total"];
        $totalbarang = $databukti["totalbarang"];
        $totalbarangbon = $databukti["totalbarangbon"];
        $totaljasa = $databukti["totaljasa"];
        $totaljasaorang = $databukti["totaljasaorang"];
        $nobukti = $databukti["nobukti"];

        $potonganpenjualan = $databukti["potonganpenjualan"];
        $service_charge = $databukti["service_charge"];
        $pajak = $databukti["pajak"];
        $grandtotal = $databukti["grandtotal"];
        $ongkoskirim = $databukti["ongkoskirim"];
        $ongkospotong = $databukti["ongkospotong"];
        $grandakhir = $databukti["grandakhir"];

        $forbb["tglposting"] = $databukti["tglinvoice"];
        $forbb["nobukti"] = $databukti["nobukti"];
        $forbb["iddivisi"] = $databukti["iddivisi"];
        $forbb["temp_id"] = $databukti["temp_id"];
        $forbb["scope"] = "hq"; //$databukti["scope"];


        if ($ytpajak == "Y") {
            $bbpajak = $forbb;
            $bbpajak["idakun"] = getAkunBB("ppnkeluaran");
            $bbpajak["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbpajak["nominal"] = $pajak;
            $bbpajak["uraian"] = "PPN Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpajak);
        }

        if ($ytpajak == "Y") {
            $bbpajak = $forbb;
            $bbpajak["idakun"] = getAkunBB("ppnkeluaran");
            $bbpajak["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbpajak["nominal"] = $pajak;
            $bbpajak["uraian"] = "PPN Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpajak);
        }

        // TODO JIKA ADAPOTONGAN       Sisi = 1 -> sama sama dengan kas/piutang/edc menambah sisi aktiva
        if ($potonganpenjualan > 0) {

            $bbpotongan = $forbb;
            $bbpotongan["idakun"] = getAkunBB("potonganpenjualan");
            $bbpotongan["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbpotongan["nominal"] = $potonganpenjualan;
            $bbpotongan["uraian"] = "Potongan Penjualan $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($bbpotongan);
        }
        // TODO JIKA SERVICE CHARGE
        if ($service_charge > 0) {

            $serviceCharge = $forbb;
            $serviceCharge["idakun"] = getAkunBB("pendServiceCharge");
            $serviceCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
            $serviceCharge["nominal"] = $service_charge;
            $serviceCharge["uraian"] = "Service Charge $nobukti ke Pelanggan " . $pelanggan;
            insertBukuBesar($serviceCharge);

            //hutang service charge
            //hpp service charge
            //HPP Untuk SPV (HPP VS Hutang)
            $bbHtgServCharge = $forbb;
            $bbHtgServCharge["idakun"] = getAkunBB("hutangserviceCharge");
            $bbHtgServCharge["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbHtgServCharge["nominal"] = $service_charge;
            $bbHtgServCharge["uraian"] = "Hutang Service Charge $nobukti ";
            insertBukuBesar($bbHtgServCharge);

            // TODO PERSEDIAAN BARANG - HPP

            $bbhppmami = $forbb;
            $bbhppmami["idakun"] = getAkunBB("hpp_komisi_servcharg");
            $bbhppmami["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbhppmami["nominal"] = $service_charge;
            $bbhppmami["uraian"] = "Komisi Service Charge $nobukti ";
            insertBukuBesar($bbhppmami);
        }
        // TODO ONGKOS KIRIM   Sisi = 2  //pencatatan akun nominal
        if ($ongkoskirim > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosKirim");
            $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbongkir["nominal"] = $ongkoskirim;
            $bbongkir["uraian"] = "Ongkos $nobukti Kirim " . $pelanggan;
            insertBukuBesar($bbongkir);
        }

        // TODO ONGKOS POTONG   Sisi = 2  //pencatatan akun nominal
        if ($ongkospotong > 0) {
            $bbongkir = $forbb;
            $bbongkir["idakun"] = getAkunBB("pendOngkosPotong");
            $bbongkir["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbongkir["nominal"] = $ongkospotong;
            $bbongkir["uraian"] = "Ongkos Potong $nobukti Kirim " . $pelanggan;
            insertBukuBesar($bbongkir);
        }

        // TODO TUNAI -> KAS



        if ($bayar == "TUNAI") {
            $akunbayar = getAkunBB("kas");
        } elseif ($bayar == "KREDIT") {
            $akunbayar = getAkunBB("piutangdagang");
            $status = "I";
        } elseif ($bayar == "EDC") {
            $akunbayar = $databukti["idakun_edc"];
        }

        $bbbayar = $forbb;
        $bbbayar["idakun"] = $akunbayar;
        $bbbayar["dk"] = "1"; // 1=Debet , 2 = Kredit
        $bbbayar["nominal"] = $grandakhir;
        $bbbayar["uraian"] = "Penjualan $nobukti ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbayar);

        $bbbarang = $forbb;
        $bbbarang["idakun"] = getAkunBB("penjualan");
        $bbbarang["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbarang["nominal"] = $totalbarang;
        $bbbarang["uraian"] = "Penjualan $nobukti Barang ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarang);

        $bbbarangbon = $forbb;
        $bbbarangbon["idakun"] = getAkunBB("penjualanBon");
        $bbbarangbon["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbbarangbon["nominal"] = $totalbarangbon;
        $bbbarangbon["uraian"] = "Penjualan $nobukti Kitchen ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbbarangbon);

        $bbjasa = $forbb;
        $bbjasa["idakun"] = getAkunBB("penjualanJasa");
        $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbjasa["nominal"] = $totaljasa;
        $bbjasa["uraian"] = "Penjualan $nobukti Room ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbjasa);

        $bbjasa = $forbb;
        $bbjasa["idakun"] = getAkunBB("penjualanJasaOrang");
        $bbjasa["dk"] = "2"; // 1=Debet , 2 = Kredit
        $bbjasa["nominal"] = $totaljasaorang;
        $bbjasa["uraian"] = "Penjualan $nobukti Room ke Pelanggan " . $pelanggan;
        insertBukuBesar($bbjasa);

        $detbarang = $this->db->query("select * from $tabeldetail where temp_id=$temp_id and
                                                         isdeleted=0 and jenisitem='barang'")->result_array();
        foreach ($detbarang as $dj) {
            $idbarang = $dj["idbarang"];
            $dz = barangShowOne($idbarang);
            $namabarang = $dz["justbarang"];
            $nominalhpp = $dj["hpp"];
            $nominalharga = $dj["harga"];
            $qty = $dj["qty"];
            $totalwoy = floatval($nominalhpp) * floatval($qty);
            $ket = "Penjualan $nobukti $namabarang ke $pelanggan Qty : " . convMoneyCustom($qty, 0) . " , HPP : " . convMoneyCustom($nominalhpp, 0);

            $bbstok = $forbb;
            $bbstok["idakun"] = getAkunBB("persBarang");
            $bbstok["dk"] = "2"; // 1=Debet , 2 = Kredit
            $bbstok["nominal"] = $totalwoy;
            $bbstok["uraian"] = $ket;
            $bbstok["idbarang"] = $idbarang;
            $bbstok["hpp"] = $nominalhpp;
            $bbstok["harga"] = $nominalharga;
            $bbstok["jenis"] = "jual";

            insertBukuBesar($bbstok);
            // TODO PERSEDIAAN BARANG - HPP

            $bbhpp = $forbb;
            $idakunhpp = getAkunBB("hpppenjualan");
            // echo $idakunhpp." - ";
            $bbhpp["idakun"] = $idakunhpp; // getAkunBB("hpppenjualan");
            $bbhpp["dk"] = "1"; // 1=Debet , 2 = Kredit
            $bbhpp["nominal"] = $totalwoy;
            $bbhpp["uraian"] = $ket;
            $bbhpp["idbarang"] = $idbarang;
            $bbhpp["hpp"] = $nominalhpp;
            $bbhpp["harga"] = $nominalharga;
            $bbhpp["jenis"] = "jual";

            insertBukuBesar($bbhpp);

            // echo $this->db->last_query();

        }

        // }
    }

    function cekJurnalBukuBesar()
    {
        $temp_id = $this->uri->segment(3);



        // echo "$balance $tglposting Nobukti $nobukti, Controller $controller Nilai D $tD, Nilai K $tK <br>";

        $query = $this->db->query("SELECT a.id,a.tglposting,a.nobukti,a.idakun,b.akun,a.dk,a.nominal,a.uraian,a.controller,a.temp_id,left(uraian,5) as jenis
                        FROM det_bukubesar a 
                        LEFT JOIN m_akun b ON a.idakun=b.id 
                        WHERE  temp_id=$temp_id and a.nominal>0
                        ORDER BY a.temp_id, a.num ASC ")->result_array();
        // echo "-----------<br>";
        $no = 0;

        $akunkas = getAkunBB("kas");
        $akunpenjualan = getAkunBB("penjualan");
        $akunpotongan = getAkunBB("potonganpenjualan");
        $nominalkas = 0;
        $iddetailbbforkas = "";
        $idpenjualan = "";
        $nominalpenjualan = 0;
        $nominalpotongan = 0;

        $jenissbl = "";

        echo "<table border='1px'>
           <tr>
             <td>No</td>
             <td>Akun</td>
             <td>Uraian</td>
             <td>Jenis</td>
             <td>DK</td>
             <td>Nominal</td>
             <td>Temp ID</td>
             <td>Id Detail</td>
           </tr>";

        $iddetailjualretur = "";
        $nominalpenjualanawal = "";
        foreach ($query as $q2) {
            $no++;
            $iddetailnya = $q2["id"];

            $temp_id    = $q2["temp_id"];
            $idakun     = $q2["idakun"];
            $jenis      = $q2["jenis"];
            $uraian     = $q2["uraian"];
            $akun       = $q2["akun"];
            $dk         = $q2["dk"];
            $nominal    = $q2["nominal"];
            $conv       = convMoneyCustom($nominal, 2);

            // if($jenissbl!=$jenis){
            // if($jenissbl!=$jenis){
            //     echo "<tr heigh='100'>
            //     <td>--</td>
            //     <td></td>
            //     <td></td>
            //     <td></td>
            //     <td></td>
            //     <td></td>
            //     <td></td>
            //     <td></td>
            //    </tr>";
            //    $jenissbl = $jenis;
            // }
            echo "<tr>
                   <td>$no</td>
                   <td>$akun</td>
                   <td>$uraian</td>
                   <td>$jenis</td>
                   <td>$dk</td>
                   <td> $conv</td>
                   <td>$temp_id</td>
                   <td>$iddetailnya</td>
                  </tr>";
        }
        echo "</table>";
    }

    function cekJurnalByTempId()
    {
        $temp_id = $this->uri->segment(3);

        $querygrup = $this->db->query("SELECT  a.id,a.tglposting,a.nobukti,a.idakun,b.akun,a.dk,a.nominal,a.uraian,a.controller,a.temp_id,left(uraian,5) as jenis,a.created
    FROM det_bukubesar a 
    LEFT JOIN m_akun b ON a.idakun=b.id 
    WHERE temp_id=$temp_id group by a.temp_id  ORDER BY a.temp_id,a.num ASC ")->result_array();

        foreach ($querygrup as $q) {
            $id = $q["id"];
            $temp_id = $q["temp_id"];
            // $identitas = $q["identitas"];
            $nobukti = $q["nobukti"];
            $controller = $q["controller"];
            $tglposting = $q["tglposting"];
            $jenis = $q["jenis"];
            //hitung D dan K nya 
            $cek = $this->db->query("select sum(if(dk='1',nominal,0)) as Debet, sum(if(dk='2',nominal,0)) as Kredit
                                 from det_bukubesar where temp_id=$temp_id ")->row_array();
            // echo $this->db->last_query();
            // echo "<br>";
            $totalD = $cek["Debet"];
            $totalK = $cek["Kredit"];

            $tD = convMoneyCustom($totalD, 2);
            $tK = convMoneyCustom($totalK, 2);

            $balance = "TIDAK";
            if ($totalD == $totalK) {
                $balance = "YA";
            }




            echo "$balance <br>$tglposting Nobukti $nobukti, Controller $controller Nilai D $tD, Nilai K $tK <br>";

            $query = $this->db->query("SELECT a.id,a.tglposting,a.nobukti,a.idakun,b.akun,a.dk,a.nominal,a.uraian,a.controller,a.temp_id,left(uraian,5) as jenis
                                FROM det_bukubesar a 
                                LEFT JOIN m_akun b ON a.idakun=b.id 
                                WHERE temp_id=$temp_id and a.nominal>0
                                ORDER BY a.temp_id, a.num ASC ")->result_array();
            echo "-----------<br>";
            $no = 0;

            $akunkas = getAkunBB("kas");
            $akunpenjualan = getAkunBB("penjualan");
            $akunpotongan = getAkunBB("potonganpenjualan");
            $nominalkas = 0;
            $iddetailbbforkas = "";
            $idpenjualan = "";
            $nominalpenjualan = 0;
            $nominalpotongan = 0;

            $jenissbl = "";

            echo "<table border='1px'>
                   <tr>
                     <td>No</td>
                     <td>idakun</td>
                     <td>Akun</td>
                     <td>Uraian</td>
                     <td>Jenis</td>
                     <td>DK</td>
                     <td>Nominal</td>
                     <td>Temp ID</td>
                     <td>Id Detail</td>
                   </tr>";

            $iddetailjualretur = "";
            $nominalpenjualanawal = "";
            foreach ($query as $q2) {
                $no++;
                $iddetailnya = $q2["id"];

                $temp_id    = $q2["temp_id"];
                $idakun     = $q2["idakun"];
                $jenis      = $q2["jenis"];
                $uraian     = $q2["uraian"];
                $akun       = $q2["akun"];
                $dk         = $q2["dk"];
                $nominal    = $q2["nominal"];
                $conv       = convMoneyCustom($nominal, 2);


                echo "<tr>
                           <td>$no</td>
                           <td>$idakun</td>
                           <td>$akun</td>
                           <td>$uraian</td>
                           <td>$jenis</td>
                           <td>$dk</td>
                           <td> $conv</td>
                           <td>$temp_id</td>
                           <td>$iddetailnya</td>
                          </tr>";
                // echo $no.". Akun : $akun , DK : $dk , Uraian $uraian, Nominal :  $conv ,  $temp_id<br>";  

                if ($idakun == $akunkas && $jenis == "Retur") {
                    $nominalkas = $nominal;
                    $iddetailbbforkas = $iddetailnya;
                } elseif ($idakun == $akunpenjualan && $jenis == "Retur") {
                    $nominalpenjualan = $nominal;
                    $idpenjualan = $iddetailnya;
                    // $querynya = "update det_bukubesar set nominal=$nominalkas where id='$idpenjualan'";
                } elseif ($idakun == $akunpotongan) {
                    $nominalpotongan = $nominal;
                } elseif ($idakun == "$akunpenjualan" && $jenis == "Penju") {
                    $nominalpenjualanawal = $nominal;
                }

                if ($idakun == "$akunpenjualan" && $jenis == "Retur") {
                    $iddetailjualretur = $iddetailnya;
                }
            }
            echo "</table>";

            if ($iddetailjualretur != "") {
                $querynyaretur = "update det_bukubesar set nominal=$nominalpenjualanawal where id='$iddetailjualretur'";
                $this->db->query($querynyaretur);
                echo $querynyaretur . "<br>";
            }
            //   $querynya = "update det_bukubesar set nominal=$nominalkas where id='$idpenjualan'";
            //    echo $querynya;
            //   $this->db->query($querynya);

            //  echo "------------ $querynya <br><br>";     

            //kas kecil diupdate nominalnya disamakan dengan pengajualan barang            







        }
        // $this->updateBBAkumBulanan($year,$month);


    }


    function rekalkulasiKodeBarang()
    {
        $all = $this->db->query("select * from m_barang where isdeleted=0 group by idkategori")->result_array();

        foreach ($all as  $a) {
            $id = $a["id"];
            $idkategori = $a["idkategori"];
            $sa = $this->db->query("select * from m_barang where isdeleted=0 and idkategori='$idkategori' group by idtype")->result_array();
            foreach ($sa as $as) {
                $idtype = $as["idtype"];

                $barang = $this->db->query("select * from m_barang where idkategori='$idkategori' and idtype='$idtype' and isdeleted=0 ")->result_array();
                $urut = 0;
                foreach ($barang as $b) {
                    $urut++;
                    $idbarang = $b["id"];
                    $kodebarang = setKodeBarang($idkategori, $idtype, $urut);

                    $this->db->query("update m_barang set kode='$kodebarang' where id='$idbarang'");
                    echo "set $kodebarang finish";
                    echo "<br>";
                }
            }
        }



        // $idkategori = $this->input->post("idkategori");

    }
    function tutupbuku($bulan = NULL, $tahun = NULL)
    {
        //kalkulasiBB  -> Biaya dan Pendapatan saldo awal, debet/kredt = Nol
        //kalkulasistok 
        //  $this->rekalkulasiStokStart($bulan,$tahun);

        if ($bulan == "12") {
            $tahun = $tahun + 1;
            $bulan = "1";
        } else {
            $bulan = $bulan + 1;
            $tahun = $tahun + 1;
        }


        $this->tutubukustok($bulan, $tahun);
        $this->tutupbukuBB($bulan, $tahun);
    }

    function itung()
    {
        $angka = $this->uri->segment(3);
        $hasil = $angka % 10;
        echo $hasil;
    }

    function tryPost()
    {
        $url = base_url() . "Order/receivePost"; // 'http://server.com/path';

        // use key 'http' even if you send the request to https://...
        // $url = $file_name;

        //The data you want to send via POST
        $fields = [
            'nama'      => "ony",
            'alamat'     => "bhayangkara",
            'notelp'     => '000000'
        ];



        //url-ify the data for the POST
        $fields_string = http_build_query($fields);

        //open connection
        $ch = curl_init();

        //set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);

        //So that curl_exec returns the contents of the cURL; rather than echoing it
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        //execute post
        $result = curl_exec($ch);
        echo $result;
    }

    function tutupbukuBB($bulan = NULL, $tahun = NULL)
    {
        if ($bulan == NULL) {
            $bulan = $this->uri->segment(3);
        } else {
            $tahun = $this->uri->segment(4);
        }

        $bb    = $this->db->query("select id from m_akun where isdeleted=0 ")->result_array();
        foreach ($bb as $b) {
            $idakun = $b["id"];
            kalkulasiBBBulanan($idakun, $bulan, $tahun);
        }
    }

    function urutkanDetBukuBesar()
    {
        $datanow = $this->db->query("select * from det_bukubesar order by tglposting asc")->result_array();
        $i = 0;
        foreach ($datanow as $dtn) {
            $id = $dtn["id"];
            $i++;
            $this->db->query("update det_bukubesar set num=$i where id='$id'");
            //   echo $this->db->last_query()."<br>";

        }
    }

    function checkBalancing($bulan = NULL, $tahun = NULL)
    {
        if ($bulan == NULL) {
            $bulan = $this->uri->segment(3);
        } else {
            $tahun = $this->uri->segment(4);
        }
        $cek = $this->db->query("select temp_id from det_bukubesar where YEAR(tglposting)='$tahun' and MONTH(tglposting)='$bulan' group by temp_id  order by temp_id asc,dk asc,created asc ")->result_array();

        $temp_idbfr = "";
        $i = 0;
        //kolom , Nomorbukti, Nama Akun  , Debet , Kredit
        //bawahnya ..           Total    : ------, ------
        //ket balance -> Tidak balance 
        foreach ($cek as $c) {
            $i++;
            $temp_id = $c["temp_id"];

            $dua = $this->db->query("select * from det_bukubesar where YEAR(tglposting)='$tahun' and MONTH(tglposting)='$bulan' and temp_id=$temp_id order by temp_id asc,dk asc,created asc")->result_array();
            $totdebet  = 0;
            $totkredit = 0;
            $tabel = "<table border='1px' class='table table-bordered'>";
            $tabel .= "<tr>
                         <td>Controller</td>
                         <td>Temp_id</td>
                         <td>Nama Akun</td>
                         <td>Debet</td>
                         <td>Kredit</td>
                      </tr>
                      <tbody>";
            foreach ($dua as $d) {
                $dk = $d["dk"];
                $nominal = $d["nominal"];
                $idakun = $d["idakun"];
                $controller = $d["controller"];
                $temp_id = $d["temp_id"];

                $dtakun = getnoakunkomplit($idakun);
                $akun   = $dtakun["akunkomplit"];
                if ($dk == "1") {
                    $debet = convMoney($nominal);
                    $kredit = 0;
                    $totdebet += $nominal;
                } else {
                    $debet = 0;
                    $kredit = convMoney($nominal);
                    $totkredit += $nominal;
                }

                $tabel .= "<tr>
                             <td>$controller</td>
                             <td>$temp_id</td>
                             <td>$idakun - $akun</td>
                             <td>$debet</td>
                             <td>$kredit</td>
                           </tr>";
            }
            $tabel .= "<tr>
                          <td colspan='3'>Total</td>
                          <td>$totdebet</td>
                          <td>$totkredit</td>
                      </tr>";
            if ($totdebet == $totkredit) {
                $balance = "BALANCE";
            } else {
                $balance = "TIDAK BALANCE";
            }
            $tabel .= "<tr>
                        <td colspan='5'>$balance</td>
                    </tr>";

            $tabel .= "</tbody></table> <br>";

            echo $tabel;
        }
    }

    function rekalkulasiStokStart()
    {
        //perulangan m_barang
        //per barang select * from log_stok -> 
        //jika beli dan jika jual -> update harga per pcs , kemudian update nilai akhir 
        //dan juga update di detail buku besar 
        $allbarang = $this->db->query("select * from m_barang where isdeleted=0")->result_array();
        // echo $this->db->last_query();
        $urut = 0;
        foreach ($allbarang as $a) {
            $urut++;
            echo "<br> <b>Ini urut $urut</b> </br>";
            $idbarang = $a["id"];
            $log = $this->db->query("select *,MONTH(tgl) as bln,YEAR(tgl) as tahun from log_stok where idbarang='$idbarang' order by modified asc")->result_array();
            // echo $this->db->last_query();
            foreach ($log as $l) {
                $jenis = $l["jenis"];
                if ($jenis == "beli") {
                    $nobukti = $l["buktibeli"];
                } elseif ($jenis == "jual") {
                    $nobukti = $l["buktijual"];
                } elseif ($jenis == "returbeli") {
                    $nobukti = $l["buktireturbeli"];
                } elseif ($jenis == "returjual") {
                    $nobukti = $l["buktireturjual"];
                }

                echo "<br>ini jenis : $jenis, dengan nobukti $nobukti";
                $bulan = $l["bln"];
                $tahun = $l["tahun"];

                //cek tabel temp_hasupdate 
                $dx = array("nobukti" => $nobukti);
                $ada = $this->db->get_where("temp_hasupdate", $dx)->num_rows();
                echo "<br> ini untuk nobukti $nobukti ada atau tidak = $ada <br>";
                if ($ada == 0) {
                    $this->db->insert("temp_hasupdate", $dx);
                    if ($jenis == "beli") {
                        //cek detailpembelian untuk 
                        echo "<br> <b>masuk beli</b> </br>";
                        $databukti = $this->db->query("select * from t_pembelian where nobukti='$nobukti'")->row_array();
                        $temp_id = $databukti["temp_id"];
                        $data = [
                            "content" => $this->db->query("select id,idbarang,qty,harga,idsatuan from t_pembeliandet where temp_id=$temp_id and isdeleted=0")->result_array(),
                            "iddivisi" => $databukti["iddivisi"],
                            "buktiorder" => "",
                            "buktiterima" => "",
                            "buktibeli" => $databukti["nobukti"],
                            "buktijual" => "",
                            "buktiretur" => "",
                            "buktiopname" => "",
                            "jenis" => "beli", //'order','retur','stokopname','terima','beli','jual'
                            "idsuplier" => $databukti["idsuplier"], //$this->input->post("idsuplier"),
                            "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                            "tgl" => $databukti["tglinvoice"], //tglIndoToSQL($this->input->post("tglinvoice"), "/"),
                            "time" => date("Y-m-d H:i:s"),
                            "user" => $this->session->userdata("username"),
                            "scope" => "hq", //$databukti["scope"],
                            "temp_id" => $databukti["temp_id"],
                            "controller" => "Pembelian"
                        ];
                        //update stok
                        sendToLogStok($data, $bulan, $tahun);
                        //updatebukubesar


                    } elseif ($jenis == "jual") {
                        //cek detailpembelian untuk 
                        echo "<br> <b>masuk jual</b> </br>";
                        $databukti = $this->db->query("select * from t_penjualan where nobukti='$nobukti'")->row_array();
                        $temp_id = $databukti["temp_id"];
                        //update hpp nya dulu 
                        //  $xx = $this->db->query("select id,idbarang,qty,harga,hpp,idsatuan from t_penjualandet where temp_id=$temp_id and isdeleted=0")->result_array();
                        // foreach($xx as $x){
                        //     $id = $x["id"];
                        //     $idbarang = $x["idbarang"];
                        //     $iddivisi = $this->session->userdata("iddivisi");
                        //     $hpp = getHargaPerPcsJual($idbarang,$iddivisi);
                        //     $dy   = array("hpp"=>$hpp);
                        //     $this->db->where("id",$id);
                        //     $this->db->update("t_penjualan",$dy);

                        // }

                        $data = [
                            "content" => $this->db->query("select id,idbarang,qty,harga,hpp,idsatuan from t_penjualandet where temp_id=$temp_id and isdeleted=0")->result_array(),
                            "iddivisi" => $databukti["iddivisi"],
                            "buktiorder" => "",
                            "buktiterima" => "",
                            "buktibeli" => "",
                            "buktijual" => $databukti["nobukti"],
                            "buktiretur" => "",
                            "buktiopname" => "",
                            "jenis" => "jual", //'order','retur','stokopname','terima','beli','jual'
                            "idpelanggan" => $databukti["idpelanggan"],
                            "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                            "tgl" => $databukti["tglinvoice"], //tglIndoToSQL($this->input->post("tglinvoice"), "/"),
                            "time"       => date("Y-m-d H:i:s"),
                            "user"       => $this->session->userdata("username"),
                            "scope"      => "hq", //$databukti["scope"],
                            "temp_id"    => $databukti["temp_id"],
                            "controller" => "Penjualan"
                        ];
                        //update stok
                        sendToLogStok($data, $bulan, $tahun);
                        //updatebukubesar
                        // break;
                    } elseif ($jenis == "returjual") {
                        //cek detailpembelian untuk 
                        // echo "<br> <b>masuk retur jual</b> </br>";
                        $databukti = $this->db->query("select * from t_returpenjualan where nobukti='$nobukti'")->row_array();
                        $temp_id = $databukti["temp_idjual"];
                        //update hpp nya dulu 
                        //  $xx = $this->db->query("select id,idbarang,qty,harga,hpp,idsatuan from t_penjualandet where temp_id=$temp_id and isdeleted=0")->result_array();
                        // foreach($xx as $x){
                        //     $id = $x["id"];
                        //     $idbarang = $x["idbarang"];
                        //     $iddivisi = $this->session->userdata("iddivisi");
                        //     $hpp = getHargaPerPcsJual($idbarang,$iddivisi);
                        //     $dy   = array("hpp"=>$hpp);
                        //     $this->db->where("id",$id);
                        //     $this->db->update("t_penjualan",$dy);

                        // }

                        $data = [
                            "content" => $this->db->query("select id,idbarang,qty,harga,hpp,idsatuan from t_penjualandet where temp_id=$temp_id and isdeleted=0")->result_array(),
                            "iddivisi" => $databukti["iddivisi"],
                            "buktiorder" => "",
                            "buktiterima" => "",
                            "buktibeli" => "",
                            "buktijual" => "",
                            "buktiretur" => "",
                            "buktireturbeli" => "",
                            "buktireturjual" => $databukti["nobukti"],
                            "buktiopname" => "",
                            "jenis"       => "returjual", //'order','retur','stokopname','terima','beli','jual'
                            "idpelanggan" => $databukti["idpelanggan"],
                            "dk" => "D", // O -> Order, D = Masuk , K = Keluar
                            "tgl" => $databukti["tglinvoice"], //tglIndoToSQL($this->input->post("tglinvoice"), "/"),
                            "time"       => date("Y-m-d H:i:s"),
                            "user"       => $this->session->userdata("username"),
                            "scope"      => "hq", //$databukti["scope"],
                            "temp_id"    => $databukti["temp_idjual"],
                            "controller" => "Penjualan"
                        ];
                        //update stok
                        sendToLogStok($data, $bulan, $tahun);
                        //updatebukubesar
                        // break;
                    } elseif ($jenis == "returbeli") {
                        //cek detailpembelian untuk 
                        echo "<br> <b>masuk retur beli</b> </br>";
                        $databukti = $this->db->query("select * from t_returpembelian where nobukti='$nobukti'")->row_array();
                        $temp_id = $databukti["temp_idbeli"];
                        //update hpp nya dulu 
                        //  $xx = $this->db->query("select id,idbarang,qty,harga,hpp,idsatuan from t_penjualandet where temp_id=$temp_id and isdeleted=0")->result_array();
                        // foreach($xx as $x){
                        //     $id = $x["id"];
                        //     $idbarang = $x["idbarang"];
                        //     $iddivisi = $this->session->userdata("iddivisi");
                        //     $hpp = getHargaPerPcsJual($idbarang,$iddivisi);
                        //     $dy   = array("hpp"=>$hpp);
                        //     $this->db->where("id",$id);
                        //     $this->db->update("t_penjualan",$dy);

                        // }

                        $data = [
                            "content" => $this->db->query("select id,idbarang,qty,harga,hpp,idsatuan from t_pembeliandet where temp_id=$temp_id and isdeleted=0")->result_array(),
                            "iddivisi" => $databukti["iddivisi"],
                            "buktiorder" => "",
                            "buktiterima" => "",
                            "buktibeli" => "",
                            "buktijual" => "",
                            "buktiretur" => "",
                            "buktireturbeli" => $databukti["nobukti"],
                            "buktireturjual" => "",
                            "buktiopname" => "",
                            "jenis"       => "returbeli", //'order','retur','stokopname','terima','beli','jual'
                            "idsuplier"   => $databukti["idsuplier"],
                            "dk" => "K", // O -> Order, D = Masuk , K = Keluar
                            "tgl" => $databukti["tglinvoice"], //tglIndoToSQL($this->input->post("tglinvoice"), "/"),
                            "time"       => date("Y-m-d H:i:s"),
                            "user"       => $this->session->userdata("username"),
                            "scope"      => "hq", //$databukti["scope"],
                            "temp_id"    => $databukti["temp_idjual"],
                            "controller" => "Pembelian"
                        ];
                        //update stok
                        sendToLogStok($data, $bulan, $tahun);
                        //updatebukubesar
                        // break;
                    }
                }
            }
        }
    }

    function hitungJualanJuni()
    {
        //hitung hpp berdsarkan penjualan
        //jurnalnya HPP VS PErsediaan BArang
        //Cek Penjualan
        $query = $this->db->query("select a.*,DAY(a.created) as tglinvoice from t_penjualandet a 
                                   left join t_penjualan b on a.temp_id=b.temp_id 
                                   where b.tglinvoice > '2020-05-31' and (b.status='I' or b.status='C' or b.status='R') and b.isdeleted=0 and a.isdeleted=0")->result_array();
        $totalselisih = 0;
        foreach ($query as $q) {
            // rata2 HPP pas ditanggal transaksi tersebut.
            $idbarang       = $q["idbarang"];
            $tglinvoice     = $q["tglinvoice"];
            //cek harga 
            $hrg = $this->db->query("select hargaperpcs from hargaperpcs where DAY(created)='$tglinvoice' and idbarang='$idbarang' and hargaperpcs <> 0.00")->row_array();
            $hargaperpcs = $hrg["hargaperpcs"];
            $hpp = $q["hpp"];



            $convhpp         = convMoneyCustom($hpp, 2);
            $convHargaPerPcs = convMoneyCustom($hargaperpcs, 2);



            echo "Compare HPP : $convhpp  VS Per PCS : $convHargaPerPcs <br>";

            $status = $q["status"];
            $qty    = $q["qty"];

            $totinputawal  = $hpp * $qty;
            $totinputafter = $hargaperpcs * $qty;

            $selisih       = $totinputafter - $totinputawal;

            if ($status == "R") {
                $totalselisih -= $selisih;
            } else {
                $totalselisih += $selisih;
            }
        }

        $convTotalSelisih = convMoneyCustom($totalselisih, 2);
        echo $convTotalSelisih;
        //cek total hpp yang masuk dibukubesar
    }

    function updateStokBulananAll()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $idbarang = $this->uri->segment(5);
        if ($idbarang == "") {
            $kondisi = "";
        } else {
            $kondisi = " and id='$idbarang'";
        }
        $iddivisi = $this->session->userdata("iddivisi");
        $allstok = $this->db->query("select * from m_barang where isdeleted=0 $kondisi")->result_array();

        foreach ($allstok as $a) {
            $idbarang = $a["id"];
            updateStokBulanan($idbarang, $iddivisi, $bulan, $tahun);
        }
    }

    function updateStokBulananAllSelf($bulan, $tahun)
    {

        $iddivisi = $this->session->userdata("iddivisi");
        $allstok = $this->db->query("select * from m_barang where isdeleted=0")->result_array();

        foreach ($allstok as $a) {
            $idbarang = $a["id"];
            updateStokBulanan($idbarang, $iddivisi, $bulan, $tahun);
        }
    }

    function akumStokBulanan()
    {
        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $idbarang = $this->uri->segment(5);
        $idsales_asdivisi = $this->uri->segment(6);

        updateStokBulanan($idbarang, $idsales_asdivisi, $bulan, $tahun);
    }

    function updateUbahIdBarang()
    {

        $bulan = 1;
        $tahun = 2022;

        $barangsebelum = array(
            // "6abc4c6a-6d45-11ec-96cd-c2ce4f8dd103",
            // "525b0c90-6d45-11ec-96cd-c2ce4f8dd103",
            "c44377ba-6723-11ec-aea4-ac1f6bac81c9",
            // "1f64ab45-6d3b-11ec-96cd-c2ce4f8dd103"
        );

        $barangsesudah = array(
            //    "30be363c-6723-11ec-aea4-ac1f6bac81c9",
            //    "cd50c387-6722-11ec-aea4-ac1f6bac81c9",
            "223d9d42-6d45-11ec-96cd-c2ce4f8dd103",
            //    "e52480d0-6723-11ec-aea4-ac1f6bac81c9"
        );

        for ($i = 0; $i < count($barangsebelum); $i++) {
            # code...
            $idbarangsebelum = $barangsebelum[$i];
            $idbarangsesudah = $barangsesudah[$i];

            //update detail penjualan 
            $this->db->query("update t_pembelianprodukdet set idbarang='$idbarangsesudah' where idbarang='$idbarangsebelum'");
            $this->db->query("update t_penjualanprodukdet set idbarang='$idbarangsesudah' where idbarang='$idbarangsebelum'");
            $this->db->query("update t_pengembalianprodukdet set idbarang='$idbarangsesudah' where idbarang='$idbarangsebelum'");
            $this->db->query("update log_stok set idbarang='$idbarangsesudah' where idbarang='$idbarangsebelum'");
            $this->db->query("update hargaperpcs set idbarang='$idbarangsesudah' where idbarang='$idbarangsebelum'");

            //kalkulasi stok_bulanan per user 
            $m_user = $this->db->query("select * from m_user where idjabatan IS NOT NULL and isdeleted=0")->result_array();
            foreach ($m_user as $m) {
                $idsales_asdivisi = $m["id"];
                updateStokBulanan($idbarangsesudah, $idsales_asdivisi, $bulan, $tahun);
                updateStokBulanan($idbarangsebelum, $idsales_asdivisi, $bulan, $tahun);
                echo "Reload barangsebelum $idbarangsebelum to $idbarangsesudah <br>";
            }
        }
    }

    function rekalkulasiHargaPengembalianProduk()
    {

        $get = $this->db->query("select * from t_pengembalianprodukdet where isdeleted=0")->result_array();
        foreach ($get as $g) {
            $idbarang = $g["idbarang"];
            $qty = $g["qty"];
            $harga = getHargaJualProduk($idbarang);
            $total = $qty * $harga;
            $iddetail = $g["id"];

            $this->db->query("update t_pengembalianprodukdet set total='$total',harga='$harga' where id='$iddetail'");
            $this->db->query("update log_stok set hargainput='$harga' and harga='$harga' where iddetail='$iddetail'");
            echo "done <br>";
        }
    }

    function updateWilayahLog()
    {
        $dtlog = $this->db->query("select * from m_log where isdeleted=0")->result_array();

        foreach ($dtlog as $d) {
            $idlog = $d["id"];
            $idtoko = $d["idtoko"];
            $infoToko = getInfoToko($idtoko);

            $upd = [];
            $upd["idkelurahan"] = $infoToko["data"]["idkelurahan"];
            $upd["idkecamatan"] = $infoToko["data"]["idkecamatan"];
            $upd["idkabupaten"] = $infoToko["data"]["idkabupaten"];
            $upd["idprovinsi"] = $infoToko["data"]["idprovinsi"];

            $this->db->where("id", $idlog);
            $this->db->update("m_log", $upd);

            echo "Berhasil <br>";
        }
    }

    function updateWorkDuration()
    {
        $dtlog = $this->db->query("select * from m_log where isdeleted=0")->result_array();
        echo "<table border='1px'>
            <tr>
              <td>Checkin</td>
              <td>Checkout</td>
              <td>Selisih</td>
            </tr>";
        foreach ($dtlog as $d) {
            $idlog = $d["id"];
            $time_check_in = $d["time_check_in"];
            $time_check_out = $d["time_check_out"];

            $work_duration = "";
            if ($time_check_out != "0000-00-00 00:00:00" || $time_check_out != "") {
                $work_duration = selisih_waktu($time_check_out, $time_check_in);

                $this->db->query("update m_log set work_duration='$work_duration' where id='$idlog'");
            }

            echo "<tr>
                <td>$time_check_in</td>
                <td>$time_check_out</td>
                <td>$work_duration</td>
             </tr>";
        }

        echo "</table>";
    }



    function rekalkulasiProdukMTR()
    {

        $bulan = $this->uri->segment(3);
        $tahun = $this->uri->segment(4);
        $idsales_asdivisi = $this->uri->segment(5);

        gasRekalkulasiMTR($bulan, $tahun, $idsales_asdivisi);
    }

    function rekalkulasiHPP()
    {
        $idbarang = $this->uri->segment(3);
        $bulan = $this->uri->segment(4);
        $tahun = $this->uri->segment(5);
        echo "ini idbarang $idbarang";
        if ($idbarang == "") {
            $query = "select * from m_barang where isdeleted=0";
        } else {
            $query = "select * from m_barang where isdeleted=0 and id='$idbarang'";
        }
        $barang = $this->db->query($query)->result_array();
        $hargaperpcsbefore = 0;
        foreach ($barang as $b) {
            $nama = $b["nama"];
            echo "rekalkulasi Stok $nama <br>";
            $idbarang = $b["id"];
            echo "ini idbarang $idbarang";
            $hpps = $this->db->query("select *,month(created) as month from hargaperpcs where idbarang='$idbarang' order by created asc")->result_array();
            $i = 0;
            foreach ($hpps as $hpp) {
                $i++;
                $idhpp = $hpp["id"];
                $ibefore = $i - 2;
                $jenis = $hpp["jenis"];
                $created = $hpp["created"];
                $perpcs = [];
                if ($i == 1) {
                    //  echo "<br> blm ada harga per pcs<br>";
                    $qty = $hpp["qty"];
                    $harga = $hpp["harga"];
                    $total = $qty * $harga;
                    $qtyakhir = $qty;
                    $nilaiakhir = $total;
                    $hargaperpcsafter = $total / $qty;
                    $perpcs["total"]       = $total;
                    $perpcs["qtyakhir"]    = $qtyakhir;
                    $perpcs["nilaiakhir"]    = $nilaiakhir;
                    $perpcs["hargaperpcs"] = $hargaperpcsafter;

                    $this->db->where("id", $idhpp);
                    $this->db->update("hargaperpcs", $perpcs);
                } else {

                    $qtyinput   = $hpp["qty"];
                    $hargainput = $hpp["harga"];
                    $total      = floatval($qtyinput) * floatval($hargainput);


                    $idbefore      = $hpps[$ibefore]["id"];
                    $before = $this->db->query("select * from hargaperpcs where id=$idbefore")->row_array();

                    $nilaiakhirbfr = $before["nilaiakhir"];
                    $qtyakhirbfr   = $before["qtyakhir"];
                    $hargaperpcsbefore   = $before["hargaperpcs"];


                    echo "idsekarang $idhpp, idsebelumnya : $idbefore  ";

                    echo "hemm..pet kopett $qtyakhirbfr ";

                    if ($jenis == "beli") {

                        $bagiafter  = (floatval($qtyakhirbfr) + floatval($qtyinput));

                        if ($bagiafter == 0) {
                            $hargaperpcsafter  = 0;
                            $qtyakhirafter     = $qtyinput + $qtyakhirbfr;
                            $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
                        } else {
                            $hargaperpcsafter  = ($nilaiakhirbfr + $total) / ($qtyakhirbfr + $qtyinput); //$total/$bagi;
                            $qtyakhirafter      = $qtyinput + $qtyakhirbfr;
                            $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
                        }
                    } elseif ($jenis == "returbeli") {

                        $totalafter = (floatval($nilaiakhirbfr) - floatval($total));
                        $bagi       = (floatval($qtyakhirbfr) - floatval($qtyinput));

                        if ($totalafter == 0) {
                            $hargaperpcsafter  = 0;
                            $qtyakhirafter     = 0; //$qtyakhirbfr-$qtyinput;
                            $nilaiakhirafter   = 0; //$hargaperpcsafter * $qtyakhirafter;

                        } elseif ($bagi == 0) {

                            $hargaperpcsafter  = 0;
                            $qtyakhirafter     = $bagi; //$qtyakhirbfr-$qtyinput;
                            $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
                        } else {
                            $hargaperpcsafter  = $totalafter / $bagi;
                            $qtyakhirafter     = $bagi; //$qtyakhirbfr-$qtyinput;
                            $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
                        }
                    } elseif ($jenis == "returjual") {
                        $stokakhir = $qtyakhirbfr + $qtyinput;

                        if ($stokakhir == 0) {
                            $hargaperpcsafter  = 0;
                            $qtyakhirafter      = 0;
                            $nilaiakhirafter   = 0;
                        } else {
                            $month = $hpp["month"];

                            //  if($month=="12"){
                            //      echo "ini 12 <br>";
                            //      echo "ini harga $harga <br>";
                            //     $harga = $harga/$qty;
                            //     $total =  $harga*$qty;
                            //     echo "ini total $total <br>";

                            //  }


                            $hargaperpcsafter  = ($nilaiakhirbfr + $total) / ($qtyakhirbfr + $qtyinput);
                            $qtyakhirafter      = $qtyakhirbfr + $qtyinput;
                            $nilaiakhirafter   = $hargaperpcsafter * $qtyakhirafter;
                        }
                    } elseif ($jenis == "jual") {

                        //untuk penjualan -> 
                        //hargainput diubah sesuai dengan hpp yang sebelumnya ! 

                        $qtyinput   = $hpp["qty"];
                        $hargainput = $before["hargaperpcs"];
                        $perpcs["harga"] = $hargainput;
                        $total      = floatval($qtyinput) * floatval($hargainput);

                        $nilaiakhirafter = $nilaiakhirbfr - $total;
                        $qtyakhirafter   = $qtyakhirbfr - $qtyinput;
                        if ($qtyakhirafter > 0) {
                            $hargaperpcsafter = $nilaiakhirafter / $qtyakhirafter;
                        } else {
                            $hargaperpcsafter = 0;
                        }
                    }

                    // echo "nilaiakhirbefore $nilaiakhirbfr, qtyakhirbefore $qtyakhirbfr , hargaperpcs $hargaperpcsafter";
                    echo "id = $idhpp -> Jenis -> $jenis, Created = $created ,
                           nilaiakhirbefore " . convMoney($nilaiakhirbfr) . ",
                           harga Input : " . convMoney($hargainput) . ",
                           qty Input   : " . $qtyinput . ",
                           qty before  : " . $qtyakhirbfr . ",
                           Qty Akhir   : " . convMoney($qtyakhirafter), ",
                           Harga Per Per PCS " . convMoney($hargaperpcsafter) . " <br>";
                    $perpcs["total"]       = $total;
                    $perpcs["qtyakhir"]    = $qtyakhirafter;
                    $perpcs["nilaiakhir"]    = $nilaiakhirafter;
                    $perpcs["hargaperpcs"] = $hargaperpcsafter;

                    //  if($jenis=="returjual"){
                    //     echo "<br>";
                    //     print_r($perpcs);
                    //     echo "<br>";

                    //  }

                    $this->db->where("id", $idhpp);
                    $this->db->update("hargaperpcs", $perpcs);

                    $hargaperpcsbefore = $hpp["hargaperpcs"];
                }
            } //selesai perulangan hpp
        }

        //update di stok bulanan 
        //bulan mei dan juni 
        foreach ($barang as $b) {
            $idbarang = $b["id"];
            $tahun = date('Y'); // $tahun;
            $month = date("m");
            $bulan = array("$month");
            foreach ($bulan as $b) {
                $kondisi = array("idbarang" => $idbarang, "bulan" => $b, "tahun" => $tahun);
                //dapetin nilai harga rata2 terakhir 
                $cek = $this->db->query("select hargaperpcs from hargaperpcs where idbarang='$idbarang' order by created desc limit 1")->row_array();

                //$harga = $cek["hargaperpcs"];
                $update["hargaperpcs"] = $cek["hargaperpcs"];
                $this->db->where($kondisi);
                $this->db->update("stok_bulanan", $update);
            }
        }
    }

    function updateStokMotoris()
    {
        $bulan = "2";
        $tahun = "2022";

        $dtuser = $this->db->query("select * from m_user where isdeleted=0 and idjabatan in (6,7,8,9,10,11)")->result_array();
        foreach ($dtuser as $dt) {
            $iddivisi = $dt["id"];
            tutubukustok($bulan, $tahun, $iddivisi);
            echo "user ke $iddivisi <br>";
        }
    }

    function tutubukustok($bulan = NULL, $tahun = NULL)
    {
        $this->db->trans_begin();

        if ($bulan == NULL) {
            $bulan = $this->uri->segment(3);
        } else {
            $tahun = $this->uri->segment(4);
        }

        $iddivisi = $this->session->userdata("iddivisi");



        $allstok = $this->db->query("select * from m_barang where isdeleted=0")->result_array();


        foreach ($allstok as $a) {
            $idbarang = $a["id"];
            updateStokBulanan($idbarang, $iddivisi, $bulan, $tahun);
        }


        echo "finish";
        $this->db->trans_commit();
    }

    function sendNotifikasi()
    {
        $apiserver = "AAAA1OJ7MiE:APA91bHnYw72bWDW1t5qwuIjVfQKHfwp6c4G8nIRhCtHAaORAZ93zw-qZsp4vRHS2-0_-mEYQO4lvF17lcKBqsi4l41QviNMprsTz4LOpmy7cjdpJ43hE0fZVVQrg9cQCJ311dl3uouG";
        $tokenclient = "evLMSyz_Wur5daXU3fmsvH:APA91bH-Q6bZGwS7giOQ_nMy-R3gjk8qagFwrvwbiQQwT0VTgqSHpQ1QROCWnbIJSAJG-GcneXGFFbYhyCkK7j1Qm-Rr01DtDkpAOIttfdvFd-zXcByHv59KTF263IXBwkdATGAwEIC2";

        define('API_ACCESS_KEY', $apiserver);
        $fcmUrl = 'https://fcm.googleapis.com/fcm/send';
        $token = $tokenclient;

        $title = $this->uri->segment(3);
        $body  = $this->uri->segment(4);
        $notification = [
            'title' => $title,
            'body' => $body,
            'icon' => 'myIcon',
            'sound' => 'mySound'
        ];
        $extraNotificationData = ["message" => $notification, "moredata" => 'dd'];

        $fcmNotification = [
            //'registration_ids' => $tokenList, //multple token array
            'to'        => $token, //single token
            'notification' => $notification,
            'data' => $extraNotificationData
        ];

        $headers = [
            'Authorization: key=' . API_ACCESS_KEY,
            'Content-Type: application/json'
        ];


        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $fcmUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fcmNotification));
        $result = curl_exec($ch);
        curl_close($ch);


        echo $result;
    }

    function updateTableCair()
    {
        $data = $this->db->query("select * from pencairan")->resulr_array();
        foreach ($data as $d) {
            $nik = $d["nik"];
            $ck = $this->db->query("select * from am_umkm where isdeleted=0 and nik='$nik'")->result_array();
            $i = 0;
            foreach ($ck as $c) {
                $i++;
                $id = $c["id"];
                if ($i == 1) {
                    $this->db->query("update am_umkm set ytcair='CAIR' where id='$id'");
                    echo "sdh Update <br>";
                }
            }
        }
    }


    function updateTeamLevelKalbe(){
        $data = $this->db->query("select id,idjabatanteamlevel from m_user where isdeleted=0")->result_array();
        foreach($data as $d){
            $iduser = $d["id"];
            $idjabatanteamlevel = $d["idjabatanteamlevel"];
            $datateamlevel = getTeamLevel($idjabatanteamlevel, $iduser);

            //Update tabel

            unset($datateamlevel["namalengkap"]);
            // m_log
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("m_log",$datateamlevel);

            // t_penjualanproduk
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_penjualanproduk",$datateamlevel);

            // t_pengembalianproduk
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_pengembalianproduk",$datateamlevel);

            // t_pembelianproduk
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_pembelianproduk",$datateamlevel);

            // t_checklistdistribusi
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_checklistdistribusi",$datateamlevel);

            // t_checklistdistribusibykategori
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_checklistdistribusibykategori",$datateamlevel);

            // t_fotoactivity
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_fotoactivity",$datateamlevel);

            // t_fotoactivitysmd
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_fotoactivitysmd",$datateamlevel);

            // t_inputpo
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_inputpo",$datateamlevel);

            // t_inputijin
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_inputijin",$datateamlevel);

            // t_inputstok
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_inputstok",$datateamlevel);

            // t_serahuang
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_serahuang",$datateamlevel);

             // t_stokawalspg
             $this->db->where("idsales_asdivisi",$iduser);
             $this->db->update("t_stokawalspg",$datateamlevel);

              // t_stokbarangdatangspg
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_stokbarangdatangspg",$datateamlevel);
            
              // t_stokreturbarangspg
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_stokreturbarangspg",$datateamlevel);

              // t_stoksaldoakhirspg
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_stoksaldoakhirspg",$datateamlevel);

              // t_updateharga
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_updateharga",$datateamlevel);

              // t_inputhargakalbe
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_inputhargakalbe",$datateamlevel);

              // t_inputhargakompetitor
            $this->db->where("idsales_asdivisi",$iduser);
            $this->db->update("t_inputhargakompetitor",$datateamlevel);

           
            
        }
    }
}
