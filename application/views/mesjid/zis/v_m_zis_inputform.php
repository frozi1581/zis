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
                                    <label id="lblTglDok">Nama : </label>
                                </div>
                                <div class="col-md-6">
                                    <?php

                                    ?>
                                            <input type="text" id="txtNAMA" style="width:100%;text-align:left;text-transform: uppercase;" name="txtNAMA"  class="form-control" value="<?php echo isset($DATA['nama_pemberi'])?$DATA['nama_pemberi']:'mmm'; ?>"/>
                                </div>
                                <div id="error_msg"></div>
                            </div>
                            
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
                                    <label id="lbrAlamat">Alamat : </label>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="txtAlamat" style="width:100%;text-align:left;text-transform: uppercase;" name="txtAlamat"  class="form-control clsAlamat" value="<?php echo isset($DATA['alamat'])?$DATA['alamat']:''; ?>"/>
                                </div>
                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblZF">Zakat Fitrah  </label>
                                </div>
                                <div class="col-md-2">
                                    <label id="lblTanggungan">Jumlah Jiwa/Orang : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">

                                        <input type="text" id="txtTanggungan" style="width:100%;text-align:right;" name="txtTanggungan"  class="form-control clsTanggungan" value="<?php echo isset($DATA[0]['jml_tanggungan'])?$DATA[0]['jml_tanggungan']:''; ?>"/>
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Orang</span></button></span>
                                    </div>
                                </div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">

                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox-container">
                                        <?php
                                        if($DATA['zf_is_beras']=='Y'){
                                            ?>
                                            <input type="checkbox" id="optberasuang" checked>
                                            <?php
                                        }else{
                                            ?>
                                            <input type="checkbox" id="optberasuang">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-2 clsZFUang" >
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-primary"><span>Rp.</span></button>
                                        </span>
                                        <input type="text" id="txtZFRPPerJiwa" style="width:100%;text-align:right;" name="txtZFRPPerJiwa"  class="form-control clsZFRP" value="<?php echo isset($DATA['zf_rp_per_jiwa'])?$DATA['zf_rp_per_jiwa']:''; ?>"/>
                                        <span class="input-group-btn">
                                            <button type="button" class="btn btn-primary"><span> Per Orang</span></button>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-2 clsZFBeras">
                                    <div class="input-group">
                                        <input type="text" id="txtZFBERAS" style="width:100%;text-align:right;" name="txtZFBERAS"  class="form-control clsZFBERAS" value="<?php echo isset($DATA['zf_beras'])?$DATA['zf_beras']:''; ?>"/>
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Liter</span></button></span>
                                    </div>
                                </div>

                                <div id="error_msg"></div>
                            </div>


                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">

                                </div>
                                <div class="col-md-2 clsZFBeras">

                                </div>
                                <div class="col-md-2 clsZFBeras">
                                    <div class="input-group">
                                        <input type="text" id="txtZFBERAS2" style="width:100%;text-align:right;" name="txtZFBERAS2"  class="form-control clsZFBERAS2" value="<?php echo isset($DATA['zf_beras_kg'])?$DATA['zf_beras_kg']:''; ?>"/>
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Kg</span></button></span>
                                    </div>
                                </div>
                                <div class="col-md-2 clsZFUang">
                                    <div class="checkbox-container">
                                        <?php
                                        if($DATA['zf_is_trf']=='N'){
                                            ?>
                                            <input type="checkbox" id="optzftunaitrf" checked>
                                            <?php
                                        }else{
                                            ?>
                                            <input type="checkbox" id="optzftunaitrf">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-2 clsZFUang" >
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Rp.</span></button></span>
                                        <input type="text" id="txtZFRP" style="width:100%;text-align:right;" name="txtZFRP"  class="form-control clsZFRP" value="<?php echo isset($DATA[0]['zf_rp'])?$DATA[0]['zf_rp']:''; ?>"/>
                                    </div>
                                </div>

                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblZF">Zakat Mal : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox-container">
                                        <?php
                                            if($DATA['zm_is_trf']=='N'){
                                         ?>
                                                <input type="checkbox" id="optzmtunaitrf" checked>
                                        <?php
                                            }else{
                                        ?>
                                                <input type="checkbox" id="optzmtunaitrf">
                                        <?php
                                            }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Rp.</span></button></span>
                                        <input type="text" id="txtZMRP" style="width:100%;text-align:right;" name="txtZMRP"  class="form-control clsZMRP" value="<?php echo isset($DATA['zm_rp'])?$DATA['zm_rp']:''; ?>"/>
                                    </div>
                                </div>

                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblInfaq">Infaq : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox-container">
                                        <?php
                                        if($DATA['infaq_is_trf']=='N'){
                                            ?>
                                            <input type="checkbox" id="optinfaqtunaitrf" checked>
                                            <?php
                                        }else{
                                            ?>
                                            <input type="checkbox" id="optinfaqtunaitrf">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Rp.</span></button></span>
                                        <input type="text" id="txtInfaq" style="width:100%;text-align:right;" name="txtInfaq"  class="form-control clsInfaq" value="<?php echo isset($DATA['infaq_rp'])?$DATA['infaq_rp']:''; ?>"/>
                                    </div>
                                </div>

                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblInfaq">Sodaqoh : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox-container">
                                        <?php
                                        if($DATA['sodaqoh_is_trf']=='N'){
                                            ?>
                                            <input type="checkbox" id="optsodaqohtunaitrf" checked>
                                            <?php
                                        }else{
                                            ?>
                                            <input type="checkbox" id="optsodaqohtunaitrf">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Rp.</span></button></span>
                                        <input type="text" id="txtSodaqoh" style="width:100%;text-align:right;" name="txtSodaqoh"  class="form-control clsSodaqoh" value="<?php echo isset($DATA['sodaqoh_rp'])?$DATA['sodaqoh_rp']:''; ?>"/>
                                    </div>
                                </div>

                                <div id="error_msg"></div>
                            </div>

                            <div class="row" style="padding-bottom: 10px;padding-top: 10px;">
                                <div class="col-md-2">
                                    <label id="lblInfaq">Fidyah : </label>
                                </div>
                                <div class="col-md-2">
                                    <div class="checkbox-container">
                                        <?php
                                        if($DATA['fidyah_is_trf']=='N'){
                                            ?>
                                            <input type="checkbox" id="optfidyahtunaitrf" checked>
                                            <?php
                                        }else{
                                            ?>
                                            <input type="checkbox" id="optfidyahtunaitrf">
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-btn">
                                    <button type="button" class="btn btn-primary"><span>Rp.</span></button></span>
                                        <input type="text" id="txtFidyah" style="width:100%;text-align:right;" name="txtFidyah"  class="form-control clsFidyah" value="<?php echo isset($DATA['fidyah_rp'])?$DATA['fidyah_rp']:''; ?>"/>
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
    new DG.OnOffSwitch({
        el: '#optberasuang',
        height: 35,
        trackColorOn:'#0288D1',
        textOn:'Beras',
        textOff:'Uang',
        name:'switchzf',
        width:'110',
        listener:function(name, checked){
            var iJmlJiwa = $('#txtTanggungan').val();

            if(checked===true){
                $('.clsZFBeras').show();
                $('.clsZFUang').hide();
                var iliter = parseFloat(iJmlJiwa * 3.5);
                var iKg = parseFloat(iJmlJiwa * 2.8);
                $('#txtZFBERAS').val(iliter);
                $('#txtZFBERAS2').val(iKg);
            }else{
                $('.clsZFBeras').hide();
                $('.clsZFUang').show();
                var rpperjiwa = parseFloat($('#txtZFRPPerJiwa').val().replace(/,/g, ""));
                var zfrp = iJmlJiwa * rpperjiwa;
                $('#txtZFRP').val(zfrp);
            }
        }
    });

    new DG.OnOffSwitch({
        el: '#optzftunaitrf',
        height: 35,
        trackColorOn:'#0288D1',
        textOn:'Tunai',
        textOff:'Transfer',
        name:'switchzm',
        width:'110',
        listener:function(name, checked){

        }
    });

    new DG.OnOffSwitch({
        el: '#optzmtunaitrf',
        height: 35,
        trackColorOn:'#0288D1',
        textOn:'Tunai',
        textOff:'Transfer',
        name:'switchzm',
        width:'110',
        listener:function(name, checked){

        }
    });

    new DG.OnOffSwitch({
        el: '#optinfaqtunaitrf',
        height: 35,
        trackColorOn:'#0288D1',
        textOn:'Tunai',
        textOff:'Transfer',
        name:'switchinfaq',
        width:'110',
        listener:function(name, checked){
        }
    });

    new DG.OnOffSwitch({
        el: '#optsodaqohtunaitrf',
        height: 35,
        trackColorOn:'#0288D1',
        textOn:'Tunai',
        textOff:'Transfer',
        name:'switchsodaqoh',
        width:'110',
        listener:function(name, checked){
        }
    });

    new DG.OnOffSwitch({
        el: '#optfidyahtunaitrf',
        height: 35,
        trackColorOn:'#0288D1',
        textOn:'Tunai',
        textOff:'Transfer',
        name:'switchfidyah',
        width:'110',
        listener:function(name, checked){
        }
    });

    $(document).ready(function() {
        var id = '<?php echo isset($DATA["id"])?$DATA["id"]:"";?>';
        var nama = '<?php echo isset($DATA["nama_pemberi"])?$DATA["nama_pemberi"]:"";?>';
        var tgl = '<?php echo isset($DATA["tgl"])?$DATA["tgl"]:"";?>';
        var alamat = '<?php echo isset($DATA["alamat"])?$DATA["alamat"]:"";?>';
        var tanggungan = '<?php echo isset($DATA["jml_tanggungan"])?$DATA["jml_tanggungan"]:"";?>';
        var zf_rp = '<?php echo isset($DATA["zf_rp"])?$DATA["zf_rp"]:"";?>';
        var zf_rp_per_jiwa = '<?php echo isset($DATA["zf_rp_per_jiwa"])?$DATA["zf_rp_per_jiwa"]:"";?>';
        var zf_beras = '<?php echo isset($DATA["zf_beras"])?$DATA["zf_beras"]:"";?>';
        var zf_beras2 = '<?php echo isset($DATA["zf_beras_kg"])?$DATA["zf_beras_kg"]:"";?>';
        var zm_rp = '<?php echo isset($DATA["zm_rp"])?$DATA["zm_rp"]:"";?>';
        var infaq_rp = '<?php echo isset($DATA["infaq_rp"])?$DATA["infaq_rp"]:"";?>';
        var sodaqoh_rp = '<?php echo isset($DATA["sodaqoh_rp"])?$DATA["sodaqoh_rp"]:"";?>';
        var fidyah_rp = '<?php echo isset($DATA["fidyah_rp"])?$DATA["fidyah_rp"]:"";?>';
        <?php
        if($DATA['zf_is_beras']=='Y'){
        ?>
            $('.clsZFUang').hide();
            $('.clsZFBeras').show();
            //console.log(zm_rp);
        <?php }else{ ?>
            $('.clsZFBeras').hide();
             $('.clsZFUang').show();
        <?php } ?>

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

        $('#txtTanggungan').keyup(function(){
            var iJmlJiwa = this.value;
            var optberasuang = $('#optberasuang').is(":checked");
            if(optberasuang===true){
                var iliter = parseFloat(iJmlJiwa * 3.5);
                var iKg = parseFloat(iJmlJiwa * 2.5);
                $('#txtZFBERAS').val(iliter);
                $('#txtZFBERAS2').val(iKg);
            }else{
                var rpperjiwa = parseFloat($('#txtZFRPPerJiwa').val().replace(/,/g, ""));
                var zfrp = iJmlJiwa * rpperjiwa;
                $('#txtZFRP').val(zfrp);

            }

        });

        $('#txtZFRPPerJiwa').keyup(function(){
            var rpperjiwa = parseFloat(this.value.replace(/,/g, ""));
            var iJmlJiwa = $('#txtTanggungan').val().replace(/,/g, "");
            var zfrp = iJmlJiwa * rpperjiwa;
            $('#txtZFRP').val(zfrp);
        });

        $('#txtZFBERAS2').keyup(function(){
            var ikg = this.value;
            var iliter = parseFloat(this.value / 0.8);
            var iJmlJiwa = iliter / 3.5;
            //$('#txtZFBERAS').val(iliter);
            //$('#txtTanggungan').val(iJmlJiwa);
        });

        $('#txtZFBERAS').keyup(function(){
            var iliter = this.value;
            var ikg = Math.round(parseFloat(this.value * 0.8) * 100) / 100;

            var iJmlJiwa = iliter / 3.5;
            //$('#txtZFBERAS2').val(ikg);
            //$('#txtTanggungan').val(iJmlJiwa);
        });

        $('#id').val(id);
        $('#txtNAMA').val(nama);
        $('#tgldokId').val(tgl);
        $('#txtAlamat').val(alamat);
        $('#txtTanggungan').val(tanggungan);
        $('#txtZFRP').val(zf_rp);
        $('#txtZFRPPerJiwa').val(zf_rp_per_jiwa);
        $('#txtZFBERAS').val(zf_beras);
        $('#txtZFBERAS2').val(zf_beras2);
        $('#txtZMRP').val(zm_rp);
        $('#txtInfaq').val(infaq_rp);
        $('#txtSodaqoh').val(sodaqoh_rp);
        $('#txtFidyah').val(fidyah_rp);

        $('.clsZFRP').number(true,0);
        $('.clsZFBERAS').number(true,1);
        $('.clsZFBERAS2').number(true,1);
        $('.clsZMRP').number(true,0);
        $('.clsInfaq').number(true,0);
        $('.clsSodaqoh').number(true,0);
        $('.clsFidyah').number(true,0);
        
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
        var zf_is_beras = ($('#optberasuang').is(":checked")===true)?'Y':'N';
        var zf_is_trf = ($('#optzftunaitrf').is(":checked")===true)?'N':'Y';
        var zf_rp = $('#txtZFRP').val();
        var zf_beras = $('#txtZFBERAS').val();
        var zm_is_trf = ($('#optzmtunaitrf').is(":checked")===true)?'N':'Y';
        var zm_rp = $('#txtZMRP').val();
        var infaq_is_trf = ($('#optinfaqtunaitrf').is(":checked")===true)?'N':'Y';
        var infaq_rp = $('#txtInfaq').val();
        var sodaqoh_is_trf = ($('#optsodaqohtunaitrf').is(":checked")===true)?'N':'Y';
        var sodaqoh_rp = $('#txtSodaqoh').val();
        
        if(tanggal===''){
            alert("Tanggal Wajib Di Isi.....");
            $("#tgldokId").focus();
        }
        var paramsSent = { idmlmode: dmlmode, iID:ID, itanggal: tanggal, inama:nama, ialamat: alamat, itanggungan:tanggungan, izfrp:zf_rp, izfberas:zf_beras, izmrp:zm_rp, iinfaqrp:infaq_rp, isodaqoh:sodaqoh_rp, izfisberas:zf_is_beras, izfistrf:zf_is_trf, izmistrf:zm_is_trf, iinfaqistrf:infaq_is_trf, isodaqohistrf:sodaqoh_is_trf };
        
        //console.log(paramsSent);

        $.ajax({
            url: "<?php echo base_url().'mesjid/M_ZIS/saveData' ?>",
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
                console.log("ERROR :"+data.ErrorMsg);
            }
        });


        
        
    }

</script>