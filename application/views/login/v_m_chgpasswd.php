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

        <form role="form" class="form-horizontal" id="faddNew" method="post" name="fupload" action="<?php echo base_url().'login/M_Login/UpdatePasswd'?>" enctype="multipart/form-data" >
        <div class="row">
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
                                    <label id="lblTglDok">Nama : </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="txtNama" style="width:100%;text-align:left;text-transform: uppercase;" name="txtNama"  class="form-control" value="<?php echo $nama; ?>" readonly/>
                                </div>
                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblTglDok">Password Lama : </label>
                                </div>
                                <div class="col-md-6">
                                   <input type="password" id="txtOldPasswd" style="width:100%;text-align:left;text-transform: uppercase;" name="txtOldPasswd"  class="form-control" value=""/>
                                </div>
                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblTglDok">Password Baru : </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="password" id="txtNewPasswd" style="width:100%;text-align:left;text-transform: uppercase;" name="txtNewPasswd"  class="form-control" value=""/>
                                </div>
                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblTglDok">Konfirmasi Password Baru : </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="password" id="txtNewPasswd2" style="width:100%;text-align:left;text-transform: uppercase;" name="txtNewPasswd2"  class="form-control" value=""/>
                                </div>
                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-default pull-left" style="margin-left: 0px;margin-right: 5px;margin-bottom: 5px" onclick="cancelForm()">Cancel</button>
                                    <button type="button" id="btnModalSubmit" name="btnModalSubmit" style="margin-left: 5px;margin-bottom: 5px" class="btn btn-primary" onclick="submitUpload()">Submit</button>
                                    <input type="hidden" id="dmlmode" value="<?php echo isset($dmlmode)?$dmlmode:'UPDATE'; ?>" />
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
    function cancelForm(){
        window.location.href = "<?php echo base_url().'mesjid/M_ZIS/'; ?>";
    }

    function submitUpload(){
        var id = $('#id').val();
        var oldPasswd = $('#txtOldPasswd').val();
        var newPasswd = $('#txtNewPasswd').val();
        var newPasswd2 = $('#txtNewPasswd2').val();

        if(newPasswd!=newPasswd2){
            alert('Password Baru dan Konfirmasi Password Baru tidak sama!!!');
            return false;
        }else{
            var paramsSent = { iID:id, ioldpasswd: oldPasswd, inewpasswd:newPasswd, inewpasswd2: newPasswd2};
            console.log(paramsSent);

            $.ajax({
                url: "<?php echo base_url().'login/M_login2/UpdatePasswd' ?>",
                type: 'POST',
                data: paramsSent,
                dataType: 'json',
                success: function (data) {
                    if(data.Status=="OK"){
                        window.alert(data.ErrorMsg);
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
        
    }

</script>