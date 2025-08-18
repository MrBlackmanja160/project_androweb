<style>
.input-group-button {
    padding: 0;
    border: none;
    background: none;
}

.input-group .input-group-button:first-child .btn {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.input-group .input-group-button:last-child .btn {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.input-group select.form-control {
    -webkit-appearance: none;
}

body {
    overflow: scroll;
}

.highcharts-container {
    margin: 0 auto;
}
</style>
<style type="text/css">
.pie_progress {
    width: 150px;
}

.pie_progress2 {
    width: 120px;
}

.gauge.gauge-big {
    font-size: 70px;
}

@media all and (max-width: 768px) {
    .pie_progress {
        width: 30%;
        max-width: 50%;
    }

    .gauge.gauge-big {
        font-size: 117px;
    }
}

.demo2 {
    position: relative;
    width: 40vw;
    height: 40vw;
    box-sizing: border-box;
    float: right;
    margin: 0px auto;
}

.h4,
h4 {
    font-size: 1.125rem;
}
</style>


<style type="text/css">
.pie_progress {
    width: 150px;
}

.pie_progress2 {
    width: 120px;
}

.gauge.gauge-big {
    font-size: 70px;
}

@media all and (max-width: 768px) {
    .pie_progress {
        width: 30%;
        max-width: 50%;
    }

    .gauge.gauge-big {
        font-size: 117px;
    }
}

.demo2 {
    position: relative;
    width: 40vw;
    height: 40vw;
    box-sizing: border-box;
    float: right;
    margin: 0px auto;
}

#p0_title {
    font-size: .875rem;
}

#modal-overview {
    position : absolute;
    width : 100%;
    top:30%;
    left:30%;
    transform: translate(-30%, -30%);
}

.list-group-item {
    padding: 3px 10px
}

.list-group{
    max-height: 100px;
    margin-bottom: 10px;
    overflow-y:scroll;
    -webkit-overflow-scrolling: touch;
}

/* width */
::-webkit-scrollbar {
  width: 10px;
}

/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey; 
  border-radius: 10px;
}
 
/* Handle */
::-webkit-scrollbar-thumb {
  background: #95a5a6; 
  border-radius: 5px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #b30000; 
}

a { color: inherit; text-decoration: none;  } 

html,body {overflow-x: hidden;}
</style>
<div class="aligner" style='text-align:center'>
    <h2 id='idjudul'>DASHBOARD PENGGUNAAN ANGGARAN</h2>
    <p id='jmlresponden'></p>
</div>

<div class="row">
    <div class="col-md-6">
        <!-- <div class="m-b-10 m-t-10 f-s-12">
                <a href="#modal-widget-list-with-icon" class="pull-right text-grey-darker m-r-3 f-w-500" data-toggle="modal">source code</a>
                <b class="text-inverse">Select a Report</b>
        </div> -->

        <ul class="nav nav-tabs widget-list widget-list-rounded m-b-30" data-id="widget">
        <li style='width:100%'>
            <!-- <a href="#home" data-toggle="tab" class="widget-list-item" > -->
            <a style='height:45px' href="javascript:void(0)" data-id='1' data-group='dinas' class='godashboard' data-toggle="tab" class="widget-list-item" >
                <div class="widget-list-content">
                    <h4 class="widget-list-title">DINAS</h4>
                </div>
                <div class="widget-list-action text-right">
                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                </div>
            </a>
            </li>
            <li style='width:100%'>
            <a style='height:45px' href="#allunits" data-toggle="tab" class="widget-list-item">
                <div class="widget-list-content">
                    <h4 class="widget-list-title">BY UNIT</h4>
                </div>
                <div class="widget-list-action text-right">
                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                </div>
            </a>
            </li>
            <li style='width:100%'>
            <a style='height:45px' href="#allbidangs" data-toggle="tab" class="widget-list-item">
                <div class="widget-list-content">
                    <h4 class="widget-list-title">BY BIDANG</h4>
                </div>
                <div class="widget-list-action text-right">
                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                </div>
            </a>
            </li>
        
            <li style='width:100%'>
            <a style='height:45px' href="#allkegiatan" data-toggle="tab" class="widget-list-item">
                <div class="widget-list-content">
                    <h4 class="widget-list-title">BY KEGIATAN</h4>
                </div>
                <div class="widget-list-action text-right">
                    <i class="fa fa-angle-right fa-lg text-muted"></i>
                </div>
            </a>
            </li>
        

        </ul>

    </div>
    <div class="col-md-6">
        <div class="tab-content" style='padding:10px'>
        <div id="home" class="tab-pane fade active">
            
        </div>
        <div id="allunits" class="tab-pane ">
            <h4 class='panel-title' style='font-size:15px'>PILIH UNIT</h4>
                <input class="form-control" id="searchunit" type="text" placeholder="Search..">


                <ul class="list-group" id="listunit" style='margin-top:5px;'>
                <?php
                        $query     = "select a.id,a.nama as text 
                                    from 
                                    m_unit a 
                                    where  a.isdeleted=0"; 

                        $dtprovince = $this->db->query($query)->result_array();
                        foreach($dtprovince as $dp){
                            $text = $dp["text"];
                            $id   = $dp["id"];
                            echo "<li class='list-group-item'><a href='javascript:void(0)' data-id='$id' data-group='unit' class='godashboard'>$text</a></li>";
                            // echo "<option value='$id'>$text</option>";
                        }            

                    ?>
                    
                </ul>  

                <!-- <button class="btn btn-info btn-sm">Show</button> -->
        </div>
        <div id="allbidangs" class="tab-pane ">
        <h4 class='panel-title' style='font-size:15px'>PILIH BIDANG/PROGRAM</h4>
                <input class="form-control" id="searchprogram" type="text" placeholder="Search..">
                <ul class="list-group" id="listbidang" style='margin-top:5px;'>
                <?php
                        $query     = "select a.id,a.nama as text 
                                    from 
                                    m_bidangprogram a 
                                    where  a.isdeleted=0"; 

                        $dtprovince = $this->db->query($query)->result_array();
                        foreach($dtprovince as $dp){
                            $text = $dp["text"];
                            $id   = $dp["id"];
                            echo "<li class='list-group-item'><a href='javascript:void(0)' data-id='$id' data-group='bidang' class='godashboard'>$text</a></li>";
                            // echo "<option value='$id'>$text</option>";
                        }            

                    ?>
                    
                </ul> 
        </div>

        <div id="allkegiatan" class="tab-pane ">
        <h4 class='panel-title' style='font-size:15px'>PILIH KEGIATAN</h4>
                <input class="form-control" id="searchkegiatan" type="text" placeholder="Search..">


                <ul class="list-group" id="listkegiatan" style='margin-top:5px;'>
                <?php
                        $query     = "select a.id,a.nama as text 
                                    from 
                                    m_kegiatan a 
                                    where  a.isdeleted=0"; 

                        $dtprovince = $this->db->query($query)->result_array();
                        foreach($dtprovince as $dp){
                            $text = $dp["text"];
                            $id   = $dp["id"];
                            echo "<li class='list-group-item'><a href='javascript:void(0)' data-id='$id' data-group='kegiatan' class='godashboard'>$text</a></li>";
                            // echo "<option value='$id'>$text</option>";
                        }            

                    ?>
                    
                </ul> 
        </div>
        </div><!-- tab-content -->
    </div> 
</div>

<div id="createchart">

</div>


<!-- end #content -->

</div>









</body>

</html>