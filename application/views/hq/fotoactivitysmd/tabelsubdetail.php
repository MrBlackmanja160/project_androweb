<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table id="tabelsubdetail_<?php echo $idjenisphoto; ?>" class="table table-bordered">
                <thead>
                    <tr>
                        <?php 
                            foreach ($kolomdetail as $k) {
                                echo "<th>$k</th>";
                            }
                        ?>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

        </div>
    </div>
</div>