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
  <div class="content-wrapper">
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
          $addStyle="margin-top:90px;";
      }

      ?>
    <section class="content"  style="<?php echo $addStyle;?>">
      <!-- Small boxes (Stat box) -->
      <div class="row">
          <div class="col-md-2 col-sm-4 col-xs-12">
              <div class="info-box">
                  <span class="info-box-icon bg-aqua">
                      <i class="far fa-baby"></i>
                  </span>
                  <div class="info-box-content">
                        <span class="info-box-text">Zakat Fitrah</span>
                        <span class="info-box-number" id="lbrzf">0</span>
                      <small><i>Rupiah</i></small>
                  </div>
              </div>
          </div>



          <div class="col-md-2 col-sm-4 col-xs-12">
              <div class="info-box">
                  <span class="info-box-icon bg-blue">
                      <i class="far fa-hands-helping"></i>
                  </span>
                  <div class="info-box-content">
                      <span class="info-box-text">Infaq</span>
                      <span class="info-box-number" id="lbrinfaq">0</span>
                      <small><i>Rupiah</i></small>
                  </div>
              </div>
          </div>

          <div class="col-md-2 col-sm-4 col-xs-12">
              <div class="info-box">
                  <span class="info-box-icon bg-green">
                      <i class="far fa-hands-heart"></i>
                  </span>
                  <div class="info-box-content">
                      <span class="info-box-text">Sodaqoh</span>
                      <span class="info-box-number"  id="lbrsodaqoh">0</span>
                      <small><i>Rupiah</i></small>
                  </div>
              </div>
          </div>

          <div class="col-md-2 col-sm-6 col-xs-12">
              <div class="info-box">
                  <span class="info-box-icon bg-red">
                      <i class="far fa-house"></i>
                  </span>
                  <div class="info-box-content">
                      <span class="info-box-text">Zakat Mal</span>
                      <span class="info-box-number" id="lbrzm">0</span>
                      <small><i>Rupiah</i></small>
                  </div>
              </div>
          </div>

          <div class="col-md-2 col-sm-6 col-xs-12">
              <div class="info-box">
                  <span class="info-box-icon bg-yellow">
                      <i class="far fa-mosque"></i>
                  </span>
                  <div class="info-box-content">
                      <span class="info-box-text">TOTAL</span>
                      <span class="info-box-number" id="lbrtotal">0</span>
                      <small><i>Rupiah</i></small>
                  </div>
              </div>
          </div>

          <div class="col-md-2 col-sm-4 col-xs-12">
              <div class="info-box">
                  <span class="info-box-icon bg-aqua">
                      <i class="far fa-baby"></i>
                  </span>
                  <div class="info-box-content">
                      <span class="info-box-text">Zakat Fitrah</span>
                      <span class="info-box-number" id="lbrzfberas">0</span>
                      <small><i>Liter (Beras)</i></small>
                  </div>
              </div>
          </div>
      </div>

        <?php
        $addStyle="";
        if($isMobile=='1'){
            $addStyle="margin-top:90px;";
        }

        ?>

      <div class="row">
        <div class="col-md-1">
            <button id="btnAddNew" class="btn btn-primary" style="margin-bottom: 20px;"><i class="far fa-plus">&nbsp;Tambah Data</i></button>
        </div>
        <div class="col-md-4">
            <div class="input-group" style="margin-left:0px;">
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-primary" onclick="">Periode : </button>
                        </span>
                <div class="input-group" id="dvLapBulananPenjualan" style="display:'';">
                    <div class="input-group">
                        <input id="txtTglDokA" type="text" value="<?php echo $tgl1; ?>" class="form-control tgl-dok" name="txtTglDokA" style="width:100px;"/>
                        <span class="input-group-btn">
                                <button type="button" class="btn btn-primary" data-toggle="datepicker" data-target-name="txtTglDokA"><span class="glyphicon glyphicon-calendar"></span></button></span>
                        <span class="input-group-btn">
                            <button type="button" class="btn btn-primary" onclick=""> s/d  </button>
                        </span>
                        <input id="txtTglDokB" type="text" value="<?php echo $tgl2; ?>" class="form-control tgl-dok" name="txtTglDokB" style="width:100px;"/>
                        <span class="input-group-btn">
                                <button type="button" class="btn btn-primary" data-toggle="datepicker" data-target-name="txtTglDokB"><span class="glyphicon glyphicon-calendar"></span></button></span>
                        <span class="input-group-btn">
                                <button type="button" class="btn btn-primary" onclick="javascript:filterData();"><span><i class="far fa-filter fa-lg"></i></span></button>
                            </span>
                    </div>


                </div>
            </div>
        </div>

        <div class="col-md-1">
            <button id="btnPrint" class="btn btn-primary" style="margin-bottom: 20px;"><i class="far fa-print" onclick="javascript:printData();"> Cetak/Print</i></button>
        </div>

      <div class="col-md-1">
          <button id="btnBeliBeras" class="btn btn-primary" style="margin-bottom: 20px;" onclick="javascript:beliBeras();">Pembelian Beras</button>
      </div>
    </div>

      <div class="row">
         <!-- left column -->
        <div class="col-md-12">
                <!------------  table ------------------------------->
                <!-- Start body content -->
            
            <table id="tblZIS" class="display" style="width:100%">
                <thead>
                <tr>
                    <th>ACTIONS</th>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Tanggungan (Orang)</th>
                    <th>Zakat Fitrah (Rp)</th>
                    <th>Zakat Fitrah (Liter)</th>
                    <th>Zakat Mal (Rp)</th>
                    <th>Infaq (Rp)</th>
                    <th>Sodaqoh (Rp)</th>
                    <th>Fidyah (Rp)</th>
                </tr>
                </thead>
                <tfoot>
                <tr>
                    <th>ACTIONS</th>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Tanggungan (Orang)</th>
                    <th>Zakat Fitrah (Rp)</th>
                    <th>Zakat Fitrah (Liter)</th>
                    <th>Zakat Mal (Rp)</th>
                    <th>Infaq (Rp)</th>
                    <th>Sodaqoh (Rp)</th>
                    <th>Fidyah (Rp)</th>
                </tr>
                </tfoot>
            </table>
            
            
            
	
	        <?php
		       
	
	        ?>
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
    function filterData(){
        var tgl1 = $('#txtTglDokA').val();
        var tgl2 = $('#txtTglDokB').val();
        window.location.href="<?php echo base_url(); ?>mesjid/M_ZIS/?tgl1="+tgl1+"&tgl2="+tgl2;
    }

    function beliBeras(){
        window.location.href="<?php echo base_url(); ?>mesjid/M_ZIS/beliBeras";
    }

    function gridData(){
        var tgl1='<?php echo $tgl1; ?>';
        var tgl2='<?php echo $tgl2; ?>';
        $('#tblZIS').DataTable( {
            pageLength: 10,
            filter: true,
            deferRender: true,
            responsive:true,
            "ajax": '<?php echo base_url(); ?>mesjid/M_ZIS/getgridData?tgl1='+tgl1+'&tgl2='+tgl2,
            "fnInitComplete": function(oSettings, json) {
                console.log(json);
                //console.log(json['total'][0]);
                $('#lbrzf').html(json['total'][0]);
                $('#lbrzm').html(json['total'][1]);
                $('#lbrinfaq').html(json['total'][2]);
                $('#lbrsodaqoh').html(json['total'][3]);
                $('#lbrtotal').html(json['total'][5]);
                $('#lbrzfberas').html(json['total'][6]);
            },
            columnDefs: [
                /*{
                    "targets": 0,
                    "data": null,
                    "defaultContent": "<a class='btn'><i class='fas fa-file-pdf fa-lg'></i><a>",
                    className: 'dt-body-center'
                },*/
                {
                    targets:[0],
                    "render": function ( data, type, row ) {
                        var idrec = row[1];
                        var inama = row[2];
                        var idrecencoded = row[11];
                        //console.log(idrecencoded);

                        if(inama!=='Data Tidak Ditemukan....'){
                            <?php
                                if($this->session->userdata('groupname')=='VIEWER'){
                            ?>
                                    return '&nbsp;<button class="btn btn-info" onclick="javascript:printRowData('+idrec+');"><i class="far fa-print"></i></button>';
                            <?php
                                }else{
                            ?>
                                    return '&nbsp;<button class="btn btn-warning" onclick="javascript:editRowData('+idrec+');"><i class="far fa-edit"></i></button>&nbsp;<button class="btn btn-danger" onclick="javascript:delRowData('+idrec+');"><i class="far fa-trash"></i></button>&nbsp;<button class="btn btn-info" onclick="javascript:printRowData('+idrec+');"><i class="far fa-print"></i></button>';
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
                    targets: [1,4,5],
                    className: 'dt-body-center'
                },
                {
                  targets:[2],
                  width:"5%"
                },
                {
                    targets: [2,3],
                    className: 'dt-body-left'
                },
                {
                    targets: [6,7,8,9,10],
                    className: 'dt-body-right'
                }
            ]
        } );

    };

    function delRowData(idrec){
        var theres = confirm('Yakin hapus data ini ?');
        if (theres == true) {
            window.location.href='<?php echo base_url(); ?>mesjid/M_ZIS/deleteData?iID=' + idrec;
        }
    }
    function editRowData(idrec){
        window.location.href='<?php echo base_url(); ?>mesjid/M_ZIS/editData?idrec=' + idrec;
    }

    function printRowData(idrec){
        var urlCetak ='<?php echo base_url(); ?>mesjid/M_ZIS/printRowData?idrec=' + idrec;
        window.open(urlCetak ,'_blank');
    }

    function printData(){
        var tgl1 = $('#txtTglDokA').val();
        var tgl2 = $('#txtTglDokB').val();
        var urlCetak ='<?php echo base_url(); ?>mesjid/M_ZIS/printData?tgl1=' + tgl1 + "&tgl2=" + tgl2;
        window.open(urlCetak ,'_blank');
    }

    $(document).ready(function() {


        $('[data-toggle=datepicker]').each(function() {
            var target = $(this).data('target-name');
            var t = $('input[name=' + target + ']');
            t.datepicker({
                dateFormat: 'dd/mm/yy',
                theme: 'classic'
            });
            $(this).on("click", function() {
                t.datepicker("show");

            });
        });


        $(".tgl-dok").datepicker({
            dateFormat: 'dd/mm/yy',
            onSelect: function(dateText) {

                //console.log(dateText);

            }
        });

        $('#btnAddNew').on('click',function(){
            window.location.href='<?php echo base_url(); ?>mesjid/M_ZIS/addNewData';
        });

        gridData();

    } );
</script>
