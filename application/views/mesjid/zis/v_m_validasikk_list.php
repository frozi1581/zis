<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
<meta name="viewport" content="width=device-width, initial-scale=1 maximum-scale=1 minimum-scale=1" />
<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/lookupbox.css">
<link rel="stylesheet" href="<?php echo base_url() ?>assets/css/jquery-ui.min.css">
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.lookupbox.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui.min.js"></script>
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/tooltip.css" type="text/css" />
<?php
if(isset($list_js_plugin)){
    foreach ($list_js_plugin as $list_js) {?>
        <!-- JS plugin -->
        <script src="<?php echo base_url('assets/global/plugins/bower_components/'.$list_js); ?>"></script>
<?php
    }
}
?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/tooltip.css" type="text/css" />

<!-- START @THEME STYLES -->
<link href="<?php echo base_url('assets/admin/css/components.css'); ?>" rel="stylesheet">
<!-- CSS page -->

 <style type="text/css">
   	.modal {
	  max-height: calc(100% - 100px);
	  position: fixed;
		top: 50%;
		left: 50%;
	  transform: translate(-50%, -50%);
	}

</style>

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper" style="margin-top:100px;">
    <!-- Content Header (Page header) -->
      <?php if ($this->session->flashdata('message')) { $data=$this->session->flashdata('message'); if (isset($data['f_info'])) {?>
          <div class="alert-danger alert-dismissable">
          <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
          <strong>Info!</strong> <?php echo $data['f_info']; } ?>
          </div>
      <?php } ?>
      <?php if ($this->session->flashdata('messageonupdate')) { ?>
          <div class="alert-success alert-dismissable">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
              <strong>Info!</strong> <?php print_r($this->session->flashdata('messageonupdate')); ?>
          </div>
      <?php } ?>
      <?php if ($this->session->flashdata('messageonupdate_error')) { ?>
          <div class="alert-danger alert-dismissable">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
              <strong>Info!</strong> <?php echo $this->session->flashdata('messageonupdate_error'); ?>
          </div>
      <?php } ?>
    <!-- Main content -->
    <?php
        $addStyle="";
        if($isMobile=='1'){
            $addStyle="margin-top:30px;";
        }

        ?>
    <section class="content" style="<?php echo $addStyle;?>">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-md-3">
            <button id="btnAddNew" class="btn btn-primary" style="margin-bottom: 20px;"><i class="far fa-plus"> Data</i></button>
        </div>
    </div>

      <div class="row" style="margin-top:10px;">
         <!-- left column -->
        <div class="col-md-12">
                <!------------  table ------------------------------->
                <!-- Start body content -->
            
            <table id="tblValidasikk" class="display" style="width:100%">
                <thead>
                <tr>
                    <th>ACTIONS</th>
                    <th>ID</th>
                    <th>No Kartu Keluarga</th>
                    <th>Nama</th>
                    <th>Tahun Hijirah</th>
                    <th>Tahun Masehi</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th>ACTIONS</th>
                    <th>ID</th>
                    <th>No Kartu Keluarga</th>
                    <th>Tahun Hijirah</th>
                    <th>Tahun Masehi</th>
                </tr>
                </tfoot>
            </table>


			<!-- /.body-content -->
<!--/ End body content -->
                <!------------ end table ---------------------------->
                
                </div>    
              
            
          </div>
          <!-- /.box -->
       
        <!--/.col (left) -->
      </div>
      <!-- /.row -->
      
    </section
    >
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


<script type="text/javascript">


    function gridData(){
        var tgl1='<?php echo $tgl1; ?>';
        var tgl2='<?php echo $tgl2; ?>';
        $('#tblValidasikk').DataTable( {
            pageLength: 10,
            filter: true,
            deferRender: true,
            responsive:true,
            "ajax": '<?php echo base_url(); ?>mesjid/M_Validasikk/getGridData',
            "fnInitComplete": function(oSettings, json) {

            },
            columnDefs: [
                {
                    targets:[0],
                    "render": function ( data, type, row ) {
                        //var idrec = row[1];
                        //var inama = row[3];
                        console.log(row);
                        //var idrecencoded = row[6];
                        //console.log(idrec);

                        if(inama!=='Data Tidak Ditemukan....'){
                            <?php
                                if($this->session->userdata('groupname')=='VIEWER'){
                            ?>
                                    return '&nbsp;<button class="btn btn-info" onclick="javascript:printRowData('+idrec+');"><i class="far fa-print"></i></button>';
                            <?php
                                }else{
                            ?>
                                    return '&nbsp;<button class="btn btn-warning" onclick="javascript:editRowData('+idrec+');"><i class="far fa-edit"></i></button>&nbsp;<button class="btn btn-danger" onclick="javascript:delRowData('+idrec+');"><i class="far fa-trash"></i></button>';
                            <?php
                                }
                            ?>

                        }else{
                            return '&nbsp;';
                        }


                    },
                    className: 'dt-body-center dt-head-center'
                },
                {
                    "targets": [ 1 ],
                    "visible": false
                }
            ]
        } );

    };

    function delRowData(idrec){
        var theres = confirm('Yakin hapus data ini ?');
        if (theres == true) {
            window.location.href='<?php echo base_url(); ?>mesjid/M_Validasikk/deleteData?iID=' + idrec;
        }
    }
    function editRowData(idrec){
        window.location.href='<?php echo base_url(); ?>mesjid/M_Validasikk/editData?idrec=' + idrec;
    }



    $(document).ready(function() {

        $('#btnAddNew').on('click',function(){
            window.location.href='<?php echo base_url(); ?>mesjid/M_Validasikk/addNewData';
        });

        gridData();

    } );
</script>
