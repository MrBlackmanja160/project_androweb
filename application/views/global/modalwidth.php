<style>
    .container {
        position: relative;
        overflow: hidden;
        width: 100%;
        padding-top: 56.25%;
        /* 16:9 Aspect Ratio (divide 9 by 16 = 0.5625) */
    }

    /* Then style the iframe to fit in the container div with full height and width */
    .responsive-iframe {
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        width: 100%;
        height: 100%;
    }
</style>

<!-- <div class="modal" tabindex="-1" role="dialog" id="modalM9">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview</h5>
                <button style='margin-top:-35px' type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="center">
                    <img id='gimbirnyi' width="400px" />
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary closemodal" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div> -->

<div class="modal fade" id="modalM9">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Preview</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <img id='gimbirnyi' width="400px" />
                </div>

            </div>
            <div class="modal-footer">
                <a href="javascript:;" class="btn btn-white" data-dismiss="modal">Close</a>
                <!-- <a href="javascript:;" class="btn btn-success">Action</a> -->
            </div>
        </div>
    </div>
</div>

<div class="modal modal-message fade" id="modalM10" style='width:100%!important'>
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Preview</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body" style="width:90%">
                <div class="text-center">
                    <img id='pic-view' width="400px" />
                </div>
                <input type='hidden' id='rotation'/>
                <input type='hidden' id='namafile'/>
                <input type='hidden' id='idgambar'/>
                <input type='hidden' id='linkgambar'/>

            </div>
            <div class="modal-footer">
                <a id='rright' href="javascript:;" class="btn btn-white" >Rotate</a>
                <a id='saverotateimage' href="javascript:;" class="btn btn-white" >Save</a>
                <a href="javascript:;" class="btn btn-white" data-dismiss="modal">Close</a>
                <!-- <a href="javascript:;" class="btn btn-success">Action</a> -->
            </div>
        </div>
    </div>
</div>


<div class="modal modal-message " id="modsdalM9" style='width:50%!important'>
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-body">
                <div class="center">
                    <img id='gimbirnyi' width="400px" />
                </div>

            </div>


        </div>

    </div>
</div>


<div class="modal modal-message fade" id="modalM7" style='width:100%!important'>
    <div class="modal-dialog">
        <div class="modal-content">

            <div id='bodyM7' class="modal-body" style="width:90%">

            </div>


        </div>

    </div>
</div>

<div class="modal modal-message fade" id="modal_formini" style='width:80%!important;margin-left:10%;'>
    <div class="modal-dialog">
        <div class="modal-content" >
            <div class="modal-header" style='width:100%'>
                <button id='tutupModalMini' type="button" style='margin-left:90%' class="close pull-left" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="container" style='height:100vh'>
                <iframe width='500px' style='border: none;' class="responsive-iframe" id='isiiframe' src=""></iframe>
            </div>


        </div>

    </div>
</div>

<div class="modal modal-message fade" id="modalRealisasi" style='width:100%!important'>
    <div class="modal-dialog">
        <div class="modal-content">

            <div id='bodyRealisasi' class="modal-body" style="width:90%">

            </div>


        </div>

    </div>
</div>

<div id="dialog-popup" style="margin-left:40px" class="modal modal-message fade" id="modal-message" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="myModalLabel" class="modal-title">Modal Message Header</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div style="width:90%" class="modal-body" id="MyModalBody">
                <p>Text in a modal</p>
                <p>Do you want to turn on location services so GPS can use your location ?</p>
            </div>
            <div class="modal-footer">
                <a href="javascript:;" class="btn btn-white" data-dismiss="modal">Close</a>
            </div>
        </div>
    </div>
</div>

<div id="modalwidth" style="margin-left:40px" class="modal modal-message fade" id="modal-message" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="myModalLabel" class="modal-title">Modal Message Header</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div style="width:100%" class="modal-body" id="MyModalBody">
                <p>Text in a modal</p>
                <p>Do you want to turn on location services so GPS can use your location ?</p>
            </div>
            <div class="modal-footer">
                <a href="javascript:;" class="btn btn-white" data-dismiss="modal">Close</a>
            </div>
        </div>
    </div>
</div>


<div class="modal" id="modalprogress">
    <div class="modal-dialog">
        <div class="modal-content">

            <div id='bodyM7' class="modal-body">
                <div class="widget-chart-info">
                    <h4 id="judulprogress" class="widget-chart-info-title"></h4>
                    <p id="deskripsiprogress" class="widget-chart-info-desc"></p>
                    <div class="widget-chart-info-progress">
                        <b>Proses</b>
                        <span id='nomorproses' class="pull-right"></span>
                    </div>
                    <div class="progress progress-sm">
                        <div id='progressbarkirimemail' class="progress-bar progress-bar-striped progress-bar-animated rounded-corner" style="width:0%;"></div>
                    </div>
                </div>

            </div>


        </div>

    </div>
</div>