<?php
	if(isset($list_js_plugin)){
		foreach ($list_js_plugin as $list_js) {?>
            <script src="<?php echo base_url('assets/global/plugins/bower_components/'.$list_js); ?>"></script>
			<?php
		}
	}


?>

<style>
    /* The switch - the box around the slider */
    .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
    }

    /* Hide default HTML checkbox */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* The slider */
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
    }

    input:checked + .slider {
        background-color: #2196F3;
    }

    input:focus + .slider {
        box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="max-height: 600px;">
    <!-- Content Header (Page header) -->

    <!-- Main content -->
    <section class="content" >

        <form role="form" class="form-horizontal" id="faddNew" method="post" name="fupload" action="<?php echo base_url().'mesjid/M_Mustahik/saveData'?>" enctype="multipart/form-data" >
        <div class="row" style="margin-top: 30px;">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <div class="row">
                            <div class="col-sm-12">
                                <h3 class="box-title"><?php echo $title; ?></h3>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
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
                    <div class="row" style="padding-left: 10px;">
                        <div class="col-md-11">
                            <!-- Hidden no dokumen -->
                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblNoKK">No Kartu Keluarga : </label>
                                </div>
                                <div class="col-md-4">
                                    <?php

                                    ?>
                                    <input type="text" id="txtNoKK" style="width:100%;text-align:left;text-transform: uppercase;" maxlength="16" name="txtNoKK"  class="form-control" value="<?php echo isset($DATA['no_kk'])?$DATA['no_kk']:''; ?>"/>
                                </div>
                                <div id="error_msg_no_kk" class="col-md-4"></div>
                                <div class="col-md-4"><button type="button" class="btn btn-warning pull-left" style="margin-left: 0px;margin-right: 5px;margin-bottom: 5px" onclick="validasikk()">Cek No KK</button></div
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblNama">Nama : </label>
                                </div>
                                <div class="col-md-6">
                                    <?php

                                    ?>
                                            <input type="text" id="txtNAMA" style="width:100%;text-align:left;text-transform: uppercase;" name="txtNAMA"  class="form-control" value="<?php echo isset($DATA['nama_pemberi'])?$DATA['nama_pemberi']:''; ?>"/>
                                </div>
                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lbrAlamat">Alamat : </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="txtAlamat" style="width:100%;text-align:left;text-transform: uppercase;" name="txtAlamat"  class="form-control clsAlamat" value="<?php echo isset($DATA['alamat'])?$DATA['alamat']:''; ?>"/>
                                </div>
                                <div id="error_msg"></div>
                            </div>


                            <div class="row">
                                <div class="col-md-12">


                                </div>
                            </div>
                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-default pull-left" style="margin-left: 0px;margin-right: 5px;margin-bottom: 5px" onclick="cancelForm()">Cancel</button>
                                    <button type="button" id="btnModalSubmit" name="btnModalSubmit" style="margin-left: 5px;margin-bottom: 5px" class="btn btn-primary" onclick="submitUpload()">Submit</button>
                                    <input type="hidden" id="dmlmode" value="<?php echo isset($dmlmode)?$dmlmode:'INSERT'; ?>" />
                                    <input type="hidden" id="id" value="<?php echo isset($ID)?$ID:''; ?>" />
	                               
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                    <!--  -->
                    <div class="row">
                        <div class="col-md-12" style="align-content: center;text-align:center;width:100%;">
							
                        </div>
                    </div>
                    <div class="row">
                        <br/>
                    </div>
                    <!------------  table ------------------------------->
                    <!-- Start body content -->
                    <div class="body-content animated fadeIn">
                    </div><!-- /.body-content -->
                    <!--/ End body content -->
                    <!------------ end table ---------------------------->

                </div>

            </div>
            <!-- /.box -->

            <!--/.col (left) -->
        </div>
        <!-- /.row -->
        </form>
		
    </section>
    <!-- /.content -->
</div>

<!-- /.content-wrapper -->
<script type="text/javascript">

    $(document).ready(function() {
        var id = '<?php echo isset($DATA["id"])?$DATA["id"]:"";?>';
        var nokk = '<?php echo isset($DATA["no_kk"])?$DATA["no_kk"]:"";?>';
        var nama = '<?php echo isset($DATA["nama"])?$DATA["nama"]:"";?>';
        var alamat = '<?php echo isset($DATA["alamat"])?$DATA["alamat"]:"";?>';

        $('#id').val(id);
        $('#txtNoKK').val(nokk);
        $('#txtNAMA').val(nama);
        $('#txtAlamat').val(alamat);

    } );

    function validasikk(){
        var dmlmode = "validate";
        var nokk  = $('#txtNoKK').val();


        if(nokk===''){
            alert("No Kartu Keluarga Wajib Di Isi.....");
            $("#txtNoKK").focus();
        }
        var paramsSent = { idmlmode: dmlmode, inokk: nokk};

        //console.log(paramsSent);

        $.ajax({
            url: "<?php echo base_url().'mesjid/M_Validasikk/validatekk' ?>",
            type: 'POST',
            data: paramsSent,
            dataType: 'json',
            success: function (data) {
                //console.log(data);
                $('#error_msg_no_kk').html(data.Status);
                if(data.Status=="Terdaftar..."){
                    $('#txtNAMA').val(data.Nama);
                    $('#txtAlamat').val(data.Alamat);
                }
            },
            error: function (data) {
                console.log(data);
                console.log("ERROR :"+data.ErrorMsg);
            }
        });




    }

    function cancelForm(){
        window.location.href = "<?php echo base_url().'mesjid/M_Validasikk/'; ?>";
    }
    
    function submitUpload(){
        var dmlmode = $('#dmlmode').val();
        var ID = $('#id').val();
        var nokk  = $('#txtNoKK').val();
        var nama  = $('#txtNAMA').val().toUpperCase();


        
        if(nokk===''){
            alert("No Kartu Keluarga Wajib Di Isi.....");
            $("#txtNoKK").focus();
        }
        var paramsSent = { idmlmode: dmlmode, iID:ID, inokk: nokk, inama:nama};
        
        //console.log(paramsSent);

        $.ajax({
            url: "<?php echo base_url().'mesjid/M_Validasikk/saveData' ?>",
            type: 'POST',
            data: paramsSent,
            dataType: 'json',
            success: function (data) {
                if(data.Status=="OK"){
                    window.alert("Data sudah tersimpan....");
                    window.location.href = "<?php echo base_url().'mesjid/M_Validasikk';?>";
                }else{
                    window.alert("ERROR :"+data.ErrorMsg);
                }
            },
            error: function (data) {
                console.log(data);
                console.log("ERROR :"+data.ErrorMsg);
            }
        });


        
        
    }

</script>