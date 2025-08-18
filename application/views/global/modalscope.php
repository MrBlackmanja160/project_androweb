<style>
.btn-group bootstrap-select{
    width: 100%
}
</style>
<div class="modal fade" id="opsiscope">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><?php echo getJudul(); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- begin col-3 -->
                    <div class="col-lg-6 col-md-6">
                        <div id="scopehq" data-scope='hq' class="widget widget-stats bg-gradient-teal selscope"
                            style="cursor:pointer">
                            <div class="stats-icon stats-icon-lg"><i class="fa fa-globe fa-fw"></i></div>
                            <div class="stats-content">
                                <div class="stats-title">HEAD QUARTER</div>
                                <div class="stats-number" style='text-align:center'>HQ</div>
                                <div class="stats-progress progress">
                                    <div class="progress-bar" style="width: 100%;"></div>
                                </div>
                                <div class="stats-desc"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end col-3 -->
                    <!-- begin col-3 -->
                    <div class="col-lg-6 col-md-6">
                        <div data-scope='hs' class="widget widget-stats bg-gradient-blue selscope"
                            style="cursor:pointer">
                            <div class="stats-icon stats-icon-lg"><i class="fa fa-dollar-sign fa-fw"></i></div>
                            <div class="stats-content">
                                <div class="stats-title">STORE HOLDING</div>
                                <div class="stats-number" style='text-align:center'>HS</div>
                                <div class="stats-progress progress">
                                    <div class="progress-bar" style="width: 100%;"></div>
                                </div>
                                <div class="stats-desc"></div>
                            </div>
                        </div>
                    </div>
                    <!-- end col-3 -->
                    <!-- begin col-3 -->

                </div>
                <div class="row">
                    <div class="col-lg-12 col-md-12">
                        
                    </div>

                </div>
                <!-- end col-3 -->


            </div>
        </div>

    </div>
</div>