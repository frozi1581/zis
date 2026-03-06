<?php
	if(isset($list_js_plugin)){
		foreach ($list_js_plugin as $list_js) {?>
            <script src="<?php echo base_url('assets/global/plugins/bower_components/'.$list_js); ?>"></script>
			<?php
		}
	}
?>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="max-height: 600px;">
    <!-- Content Header (Page header) -->

    <!-- Main content -->
    <section class="content">

        <form role="form" class="form-horizontal" id="faddNew" method="post" name="fupload" action="<?php echo base_url().'mesjid/M_ZIS/saveData'?>" enctype="multipart/form-data" >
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
                                    <label id="lblTglDok">Tanggal : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input id="tgldokId" type="text" value="<?php echo isset($TglDok)?$TglDok:""; if ($this->session->flashdata('message')) { $data=$this->session->flashdata('message'); if (isset($data['TglDok'])) { echo $data['TglDok']; } }?>" class="form-control tgl-dok" name="txtTglDok" />
                                        <span class="input-group-btn">
						        <button type="button" class="btn btn-primary" data-toggle="datepicker" data-target-name="txtTglDok"><span class="glyphicon glyphicon-calendar"></span></button></span>
                                    </div>
                                </div>
                                <div id="error_msg"></div>

                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblTglDok">Nama Toko/Agen: </label>
                                </div>
                                <div class="col-md-6">
                                            <input type="text" id="txtNAMA" style="width:100%;text-align:left;text-transform: uppercase;" name="txtNAMA"  class="form-control" value="<?php echo isset($DATA['nama_pemberi'])?$DATA['nama_pemberi']:'mmm'; ?>"/>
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

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblZF">Jumlah : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Rp.</span></button></span>
                                        <input type="text" id="txtZFRP" style="width:100%;text-align:right;" name="txtZFRP"  class="form-control clsZFRP" value="<?php echo isset($DATA[0]['zf_rp'])?$DATA[0]['zf_rp']:''; ?>"/>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Beras</span></button></span>
                                        <input type="text" id="txtZFBERAS" style="width:100%;text-align:right;" name="txtZFBERAS"  class="form-control clsZFBERAS" value="<?php echo isset($DATA[0]['zf_beras'])?$DATA[0]['zf_beras']:''; ?>"/>
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Liter</span></button></span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Beras</span></button></span>
                                        <input type="text" id="txtZFBERAS2" style="width:100%;text-align:right;" name="txtZFBERAS2"  class="form-control clsZFBERAS2" value="<?php echo isset($DATA[0]['zf_beras2'])?$DATA[0]['zf_beras2']:''; ?>"/>
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Kg</span></button></span>
                                    </div>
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
        var nama = '<?php echo isset($DATA["nama_pemberi"])?$DATA["nama_pemberi"]:"";?>';
        var tgl = '<?php echo isset($DATA["tgl"])?$DATA["tgl"]:"";?>';
        var alamat = '<?php echo isset($DATA["alamat"])?$DATA["alamat"]:"";?>';
        var tanggungan = '<?php echo isset($DATA["jml_tanggungan"])?$DATA["jml_tanggungan"]:"";?>';
        var zf_rp = '<?php echo isset($DATA["zf_rupiah"])?$DATA["zf_rupiah"]:"";?>';
        var zf_beras = '<?php echo isset($DATA["zf_beras"])?$DATA["zf_beras"]:"";?>';
        var zf_beras2 = '<?php echo isset($DATA["zf_beras2"])?$DATA["zf_beras2"]:"";?>';
        var zm_rp = '<?php echo isset($DATA["zm_rupiah"])?$DATA["zm_rupiah"]:"";?>';
        var infaq_rp = '<?php echo isset($DATA["infaq_rupiah"])?$DATA["infaq_rupiah"]:"";?>';
        var sodaqoh_rp = '<?php echo isset($DATA["sodaqoh_rupiah"])?$DATA["sodaqoh_rupiah"]:"";?>';

        //console.log(zm_rp);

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

        
        $('#id').val(id);
        $('#txtNAMA').val(nama);
        $('#tgldokId').val(tgl);
        $('#txtAlamat').val(alamat);
        $('#txtZFRP').val(zf_rp);
        $('#txtZFBERAS').val(zf_beras);
        $('#txtZFBERAS2').val(zf_beras2);

        $('.clsZFRP').number(true,0);
        $('.clsZFBERAS').number(true,2);
        $('.clsZFBERAS2').number(true,2);
    } );
    
    function cancelForm(){
        window.location.href = "<?php echo base_url().'mesjid/M_ZIS/'; ?>";
    }
    
    function submitUpload(){
        var dmlmode = $('#dmlmode').val();
        var ID = $('#id').val();
        var tanggal  = $('#tgldokId').val();
        var nama  = $('#txtNAMA').val().toUpperCase();
        var alamat = $('#txtAlamat').val().toUpperCase();
        var tanggungan = $('#txtTanggungan').val();
        var zf_rp = $('#txtZFRP').val();
        var zf_beras = $('#txtZFBERAS').val();
        var zf_beras2 = $('#txtZFBERAS2').val();
        
        if(tanggal===''){
            alert("Tanggal Wajib Di Isi.....");
            $("#tgldokId").focus();
        }
        var paramsSent = { idmlmode: dmlmode, iID:ID, itanggal: tanggal, inama:nama, ialamat: alamat, izfrp:zf_rp, izfberas:zf_beras, izfberas2:zf_beras2};
        
        //console.log(paramsSent);
        
        $.ajax({
            url: "<?php echo base_url().'mesjid/M_ZIS/saveDataBeras' ?>",
            type: 'POST',
            data: paramsSent,
            dataType: 'json',
            success: function (data) {
                if(data.Status=="OK"){
                    window.alert("Data sudah tersimpan....");
                    window.location.href = "<?php echo base_url().'mesjid/M_ZIS';?>";
                }else{
                    window.alert("ERROR :"+data.ErrorMsg);
                }
            },
            error: function (data) {
                console.log(data);
                console.log('error');
            }
        });

        
        
    }

</script>