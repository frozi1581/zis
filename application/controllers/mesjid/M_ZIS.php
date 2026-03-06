<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class M_ZIS extends CI_Controller {
	/**
	 * Copyright
	 * 
	 * Februari 2018
	 */
	 
	var $oraConn = "OS";
	var $sqlLookup01="";
	var $sqlLookup02="";
	var $sqlLookup03="";
	var $ivalue="";
	
	
	public function __construct(){
        parent::__construct();
		
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
		$this->load->helper(array('form','url','download'));
		
		$userid = ($this->session->userdata('user_id')!==null)?$this->session->userdata('user_id'):"";
		if($userid==""){
			redirect('login/M_login');
		}
        
    }

    function isMobile() {
        return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
    }
	
    public function render_view($content = "main", $params = array()){
        $params["isMobile"] = $this->isMobile();
        $this->load->view('shared/header2',$params);
		$this->load->view('shared/sidebar',$params);
		$this->load->view($content,$params);
		$this->load->view('shared/footer',$params);
    }
    public function errorPage($value='')
    {
        $this->render_view('error');
    }

    public function index()
	{
		
		$this->contentManagement();
		
    }

    public function contentManagement(){
	    //$params["grid"] = $this->initGrid();
        $params["title"] = "";
        $params["tgl1"] = isset($_GET["tgl1"])?$_GET["tgl1"]:date('d/m/Y', strtotime(' -30 day'));;
        $params["tgl2"] = isset($_GET["tgl2"])?$_GET["tgl2"]:Date("d/m/Y");
        $params["isMobile"] = $this->isMobile();

		$this->render_view('mesjid/zis/v_m_zis_list', $params);
    }

	
    public function getGridData(){
		$errMsg = "";$recPerPage = 20;$currPage = 1;$where = "";
        $totalZFRP = 0; $totalZFBERAS = 0; $totalZMRP = 0; $totalINFAQRP = 0; $totalSODAQOHRP = 0;$totalFIDYAHRP = 0;
	    $totalAll = 0;

	    $ifldorderby = "name asc";
	    $tgl1 = isset($_GET["tgl1"])?$_GET["tgl1"]:date('d/m/Y', strtotime(' -30 day'));
	    $tgl2 = isset($_GET["tgl2"])?$_GET["tgl2"]:date("d/m/Y");
		if(isset($_GET["pagenum"]))$currPage = intval($_GET["pagenum"])+1;
		if(isset($_GET["pagesize"]))$recPerPage = intval($_GET["pagesize"]);
	    if(isset($_GET["ifldorderby"]))$ifldorderby = $_GET["ifldorderby"];
	    
	    $this->load->library('AdodbConnMySQL');
	    $conn = $this->adodbconnmysql->getMySQLConn("HR");
	    $this->load->helper('erp_wb_helper');
	
	    $conn->SetFetchMode(ADODB_FETCH_ASSOC);
		
		//if(isset($_GET["filterscount"]))$where = genJQWFilterSQL($this->initGrid()) ;
		$query="select a.id, a.nama_pemberi, a.alamat, a.tgl, a.jns_trx, a.jml_tanggungan, a.zf_rupiah, a.zf_beras, a.zm_rupiah, a.infaq_rupiah, a.sodaqoh_rupiah, a.fidyah_rupiah from m_zkt_infq_sdq a where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') order by a.id desc";
		$arrParamData=array($tgl1, $tgl2);
		//$rst=$conn->PageExecute($query,$recPerPage,$currPage,$arrParamData);
	    $rst=$conn->PageExecute($query, $recPerPage,$currPage, $arrParamData);
		if($rst)
		{
			$total_rows = $this->adodbconnmysql->gettotalrec($conn,$query, $arrParamData);
			
			$query2="select sum(a.zf_rupiah + a.zf_rupiah_trf) as zf_rupiah, sum(a.zf_beras) as zf_beras, sum(a.zm_rupiah + a.zm_rupiah_trf) as zm_rupiah, sum(a.infaq_rupiah + a.infaq_rupiah_trf) as infaq_rupiah, sum(a.sodaqoh_rupiah + a.sodaqoh_rupiah_trf) as sodaqoh_rupiah, sum(a.fidyah_rupiah + a.fidyah_rupiah_trf) as fidyah_rupiah from m_zkt_infq_sdq a  where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') ";
            $arrParamData=array($tgl1, $tgl2);
			$rst2 = $conn->Execute($query2,$arrParamData);
			if($rst2){
				$totalZFRP = $rst2->fields["zf_rupiah"];
                $totalZFBERAS = $rst2->fields["zf_beras"];
                $totalZMRP = $rst2->fields["zm_rupiah"];
                $totalINFAQRP = $rst2->fields["infaq_rupiah"];
                $totalSODAQOHRP = $rst2->fields["sodaqoh_rupiah"];
                $totalFIDYAHRP = $rst2->fields["fidyah_rupiah"];
                $totalAll = $totalZFRP + $totalZMRP + $totalINFAQRP + $totalSODAQOHRP + $totalFIDYAHRP;
			}
			
			if($rst->recordCount()>0){
				$i=0;
				while(!$rst->EOF)
				{
                    $id=$rst->fields["id"];
                    $idbase64enc = base64_encode($id);
                    $jnstrx=$rst->fields["jns_trx"];
                    $nama=$rst->fields["nama_pemberi"];
                    $alamat=$rst->fields["alamat"];
                    $tgl=$rst->fields["tgl"];
                    $arrTgl = explode("-",$tgl);
                    $tgl = $arrTgl[2]."/".$arrTgl[1]."/".$arrTgl[0];
                    $tanggungan=$rst->fields["jml_tanggungan"];
                    $zfrp=number_format($rst->fields["zf_rupiah"],0);
                    $zfberas=number_format($rst->fields["zf_beras"],2);
                    $zmrp=number_format($rst->fields["zm_rupiah"],0);
                    $infaqrp=number_format($rst->fields["infaq_rupiah"],0);
                    $sodaqohrp=number_format($rst->fields["sodaqoh_rupiah"],0);
                    $fidyahrp=number_format($rst->fields["fidyah_rupiah"],0);

                    $arrData[] = array('',$id,$nama,$alamat, $tgl, $jnstrx, $tanggungan, $zfrp, $zfberas, $zmrp, $infaqrp, $sodaqohrp, $fidyahrp,$idbase64enc);
					$rst->moveNext();
					$i++;
				}
				
			}else{
				$total_rows = 0;
				$arrData[] = array('','','Data Tidak Ditemukan....','','','','','','','','','');
			}
		}else{
			$total_rows = 0;
            $arrData[] = array('','','Data Tidak Ditemukan....','','','','','','','','','');
		
			$errMsg = $conn->ErrorMsg();
		}

        $data = array(
            'data' => $arrData,
            'total' => array(number_format($totalZFRP,0), number_format($totalZMRP,0), number_format($totalINFAQRP,0), number_format($totalSODAQOHRP,0), number_format($totalSODAQOHRP,0), number_format($totalAll,0), number_format($totalZFBERAS,2) )
        );

        print_r(json_encode($data,JSON_PRETTY_PRINT));


    } 
    
	public function saveData(){
		$errMsg = "";
		$status = "";
		$dmlmode = $_POST['idmlmode'];
		$id = $_POST['iID'];
		$nama = $_POST['inama'];
		$tanggal = $_POST['itanggal'];
		$alamat = $_POST['ialamat'];
		$tanggungan = $_POST['itanggungan'];

		$zfisberas = $_POST['izfisberas'];
        $zfistrf = $_POST['izfistrf'];
		//$zfrp = $_POST['izfrp'];
        $zfrp = ($zfistrf=='N')?$_POST['izfrp']:0;
		$zfrptrf = ($zfistrf=='Y')?$_POST['izfrp']:0;
		$zfrpperjiwa = round(($zfrp + $zfrptrf) / $tanggungan,0);
        $zfberas = $_POST['izfberas'];
        $zfberas2 = $_POST['izfberas2'];;
		if(($zfrp + $zfrptrf)>0){
            $zfberas = 0;
            $zfberas2 = 0;
        }

        $zmistrf = $_POST['izmistrf'];
        //$zmrp = $_POST['izmrp'];
        $zmrp = ($zmistrf=='N')?$_POST['izmrp']:0;
        $zmrptrf = ($zmistrf=='Y')?$_POST['izmrp']:0;
        $infaqistrf = $_POST['iinfaqistrf'];
        //$infaqrp = $_POST['iinfaqrp'];
        $infaqrp = ($infaqistrf=='N')?$_POST['iinfaqrp']:0;
        $infaqrptrf = ($infaqistrf=='Y')?$_POST['iinfaqrp']:0;
        $sodaqohistrf = $_POST['isodaqohistrf'];
        //$sodaqohrp = $_POST['isodaqoh'];
        $sodaqohrp = ($sodaqohistrf=='N')?$_POST['isodaqoh']:0;
        $sodaqohrptrf = ($sodaqohistrf=='Y')?$_POST['isodaqoh']:0;
        //$fidyahrp = ($fidyahistrf=='N')?$_POST['isfidyah']:0;
        //$fidyahrptrf = ($fidyahistrf=='Y')?$_POST['isfidyah']:0;
        $userid = $this->session->userdata("user_id");
        $lastIdNum = "";

		$this->load->library('AdodbConnMySQL');
		$conn = $this->adodbconnmysql->getMySQLConn("HR");
		$this->load->helper('erp_wb_helper');
		$conn->SetFetchMode(ADODB_FETCH_ASSOC);

		$arrTgl = explode("/", $tanggal);
		$otanggal = $arrTgl[2]."-".$arrTgl[1]."-".$arrTgl[0];

		if($dmlmode=="INSERT"){
		    $sql="select COALESCE(max(id),0) as jml from m_zkt_infq_sdq where id like '".Date("Y")."%'";
		    $rst = $conn->Execute($sql);
		    if($rst){
		        if($rst->recordCount()>0){
		            if($rst->fields["jml"]=="0"){
                        $lastIdNum = Date("Y").sprintf("%06d",1);
                    }else{
                        $lastIdNum = $rst->fields["jml"]+1;
                    }

                }else{
                    $lastIdNum = Date("Y").sprintf("%06d",1);
                }
            }else{
                $lastIdNum = Date("Y").sprintf("%06d",1);
            }
			$query="Insert into m_zkt_infq_sdq (id, nama_pemberi, alamat, tgl, jml_tanggungan, zf_rupiah, zf_rupiah_trf, zf_rupiah_per_jiwa, zf_beras, zf_beras_kg, zm_rupiah, zm_rupiah_trf, infaq_rupiah, infaq_rupiah_trf, sodaqoh_rupiah, sodaqoh_rupiah_trf, zf_is_beras, zf_is_trf, zm_is_trf, infaq_is_trf, sodaqoh_is_trf, created_by, created_date) values (?,?,?,?,?,?,?,?,?,?,?,?,?,? ,?,?,?,?,?,?,?,?, NOW())";
			$arrParamData=array($lastIdNum,$nama,$alamat, $otanggal, $tanggungan, $zfrp, $zfrptrf, $zfrpperjiwa, $zfberas, $zfberas2, $zmrp, $zmrptrf, $infaqrp, $infaqrptrf, $sodaqohrp, $sodaqohrptrf, $zfisberas, $zfistrf, $zmistrf, $infaqistrf, $sodaqohistrf, $userid);

			$rst=$conn->Execute($query, $arrParamData);
			//var_dump($conn->ErrorMsg());
			if($rst){
				$status = "OK";
			}else{
			    $status = "ERROR";
			    $errMsg = $conn->ErrorMsg();
            }
		}else{
            //$otanggal = $tanggal;
			$query="Update m_zkt_infq_sdq set nama_pemberi = ? , alamat = ?, tgl = ?, jml_tanggungan = ?, zf_rupiah = ?, zf_rupiah_trf=?, zf_rupiah_per_jiwa=?, zf_beras = ?, zm_rupiah = ?, zm_rupiah_trf=?, infaq_rupiah = ?, infaq_rupiah_trf=?, sodaqoh_rupiah = ?, sodaqoh_rupiah_trf=?, zf_is_beras=?, zf_is_trf=?, zm_is_trf=?, infaq_is_trf=?, sodaqoh_is_trf=?, last_update_by = ?, last_update_date=NOW() Where id = ? ";
			$arrParamData=array($nama,$alamat, $otanggal, $tanggungan, $zfrp,$zfrptrf, $zfrpperjiwa, $zfberas, $zmrp, $zmrptrf, $infaqrp, $infaqrptrf, $sodaqohrp, $sodaqohrptrf, $zfisberas, $zfistrf, $zmistrf, $infaqistrf, $sodaqohistrf, $userid, $id);
			$rst=$conn->Execute($query, $arrParamData);
			if($rst){
				$status = "OK";
			}else{
			    $status = "ERROR";
			    $errMsg = $conn->ErrorMsg();
            }
		}

        //$this->session->set_flashdata('message', 'Data Berhasil Ditambahkan/edit.....');
        //redirect("/mesjid/M_ZIS","refresh");
		
		$data = array(
			'Status' => $status,
			'ErrorMsg'=>$errMsg
		);
		print_r(json_encode($data,JSON_PRETTY_PRINT));
		
	}

    public function saveDataBeras(){
        $errMsg = "";
        $status = "";
        $dmlmode = $_POST['idmlmode'];
        $id = $_POST['iID'];
        $nama = $_POST['inama'];
        $tanggal = $_POST['itanggal'];
        $alamat = $_POST['ialamat'];
        $zfrp = $_POST['izfrp'];
        $zfberas = $_POST['izfberas'];
        $zfberas2 = $_POST['izfberas2'];
        $userid = $this->session->userdata("user_id");
        $lastIdNum = "";

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $this->load->helper('erp_wb_helper');
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $arrTgl = explode("/", $tanggal);
        $otanggal = $arrTgl[2]."-".$arrTgl[1]."-".$arrTgl[0];

        if($dmlmode=="INSERT"){
            $sql="select COALESCE(max(id),0) as jml from m_zkt_infq_sdq where id like '".Date("Y")."%'";
            $rst = $conn->Execute($sql);
            if($rst){
                if($rst->recordCount()>0){
                    if($rst->fields["jml"]=="0"){
                        $lastIdNum = Date("Y").sprintf("%06d",1);
                    }else{
                        $lastIdNum = $rst->fields["jml"]+1;
                    }

                }else{
                    $lastIdNum = Date("Y").sprintf("%06d",1);
                }
            }else{
                $lastIdNum = Date("Y").sprintf("%06d",1);
            }
            $query="Insert into m_zkt_infq_sdq (id, nama_pemberi, alamat, tgl, jml_tanggungan, zf_rupiah, zf_beras, zf_beras_kg, zm_rupiah, infaq_rupiah, sodaqoh_rupiah,jns_trx, created_by, created_date) values (?, ?,?,?,?,?,?,?,?,?,?,'BELI BERAS', ?, NOW())";
            $arrParamData=array($lastIdNum,$nama,$alamat, $otanggal, '0', ($zfrp * -1), $zfberas, $zfberas2, '0', '0', '0', $userid);

            $rst=$conn->Execute($query, $arrParamData);
            if($rst){
                $status = "OK";
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
            }
        }else{
            $otanggal = $tanggal;
            $query="Update m_zkt_infq_sdq set nama_pemberi = ? , alamat = ?, tgl = ?, jml_tanggungan = ?, zf_rupiah = ?, zf_beras = ?, zf_beras_kg = ?,  zm_rupiah = ?, infaq_rupiah = ?, sodaqoh_rupiah = ?, last_update_by = ?, last_update_date=NOW() Where id = ? ";
            $arrParamData=array($nama,$alamat, $otanggal, $tanggungan, $zfrp, $zfberas, $zfberas2, $zmrp, $infaqrp, $sodaqohrp, $userid, $id);
            $rst=$conn->Execute($query, $arrParamData);
            if($rst){
                $status = "OK";
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
            }
        }

        //$this->session->set_flashdata('message', 'Data Berhasil Ditambahkan/edit.....');
        //redirect("/mesjid/M_ZIS","refresh");

        $data = array(
            'Status' => $status,
            'ErrorMsg'=>$errMsg
        );
        print_r(json_encode($data,JSON_PRETTY_PRINT));

    }

	public function deleteData(){
		$errMsg = "";
		$status = "";
		$id = $_GET['iID'];
        $userid = $this->session->userdata("user_id");

		$this->load->library('AdodbConnMySQL');
		$conn = $this->adodbconnmysql->getMySQLConn("HR");
		$this->load->helper('erp_wb_helper');
		$conn->SetFetchMode(ADODB_FETCH_ASSOC);
		//$query="delete from m_zkt_infq_sdq where id like ?";
        $query="update m_zkt_infq_sdq set is_deleted='1', deleted_by=?, deleted_date=NOW() where id=?";
		$arrParamData=array($userid, $id);
		$rst=$conn->Execute($query, $arrParamData);
		if($rst){
			$status = "OK";
		}else{
            $status = "ERROR";
            $errMsg = $conn->ErrorMsg();
        }

        //$this->session->set_flashdata('message', 'Data Berhasil Dihapus.....');
		redirect("/mesjid/M_ZIS","refresh");
		/*$data = array(
			'Status' => $status,
			'ErrorMsg'=>$errMsg
		);
		print_r(json_encode($data,JSON_PRETTY_PRINT));
		*/
		
	}

    // Fungsi untuk mengubah dari liter ke kilogram
    function literKeKg($liter) {
        $faktorKonversi = 0.85;
        return $liter * $faktorKonversi;
    }

// Fungsi untuk mengubah dari kilogram ke liter
    function kgKeLiter($kg) {
        $faktorKonversi = 0.85;
        return $kg / $faktorKonversi;
    }

    public function printData(){
        $tgl1 = isset($_GET["tgl1"])?$_GET["tgl1"]:Date("d/m/Y");
        $tgl2 = isset($_GET["tgl2"])?$_GET["tgl2"]:Date("d/m/Y");

        $totalTanggungan = 0;

        $totalZFRP = 0;$totalZFRPTrf = 0;$totalZFRPAll=0;
        $totaZFRPMinus = 0;
        $totalZFBERAS = 0;
        $totalZMRP = 0;$totalZMRPTrf = 0;
        $totalINFAQRP = 0;$totalINFAQRPTrf = 0;
        $totalSODAQOHRP = 0;$totalSODAQOHRPTrf = 0;
        $totalFIDYAHRP = 0;$totalFIDYAHRPTrf = 0;
        $totalAll = 0;

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $pathTCPDF = $this->config->item( 'wb_server_path' )."assets/TCPDF/";

        require_once($pathTCPDF.'examples/tcpdf_include.php');
        // create new PDF document
        $pdf = new TCPDF('L', 'mm', 'A3', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator('ROZI');
        $pdf->SetAuthor('MASJID AR-RAYYAN');
        $pdf->SetTitle('Laporan Harian');
        $pdf->SetSubject('Zakat Infaq Sodaqoh');
        $pdf->SetKeywords('zakat, infaq, sodaqoh');

        $pdf->setPrintHeader(false);

        // set header and footer fonts
        //$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // ---------------------------------------------------------

        // set font
        $pdf->SetFont('calibri', 'B', 12);

        // add a page
        $pdf->AddPage();
        $pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-annur.png", 15, 4, 18, 20, 'PNG', '', '', true, 150, '', false, false, 0, false, false, false);

        $pdf->SetXY(15, 5);
        $pdf->Write(0, 'LAPORAN PENERIMAAN ZAKAT/INFAQ/SODAQOH', '', 0, 'C', true, 0, false, false, 0);
        $pdf->Write(0, "MASJID JAMI AN-NUR PERUM ELOK/DKI PENGGILINGAN", '', 0, 'C', true, 0, false, false, 0);
        $pdf->SetFont('calibri', '', 10);
        $pdf->Write(0, "Periode : $tgl1 s/d $tgl2", '', 0, 'C', true, 0, false, false, 0);

        $pdf->SetXY(30, 24);
        $attrHdr1="background-color:#cfcfc4;border:1px solid #000000;font-weight:bold;";
        $attrHdr2="background-color:#e5e5e5;border:1px solid #000000;";
        $attrHdr3="background-color:#cfcfc4;border:1px solid #000000;";

        $tbl = "<br/><br/>
		<table cellspacing=\"0\" cellpadding=\"2\">
			<thead>
				<tr style=\"text-align:center;font-weight:bold;\">
					<th rowspan=\"2\" style=\"width:2%;$attrHdr1\">NO</th>
					<th rowspan=\"2\" style=\"width:5%;$attrHdr1\">JENIS</th>
					<th rowspan=\"2\" style=\"width:15%;$attrHdr1\">NAMA</th>
					<th rowspan=\"2\" style=\"width:7%;$attrHdr1\">ALAMAT</th>
					<th rowspan=\"2\" style=\"width:5%;$attrHdr1\">TANGGAL</th>
					<th colspan=\"4\" style=\"width:19%;$attrHdr1\">ZAKAT FITRAH</th>
					<th colspan=\"2\" style=\"width:10%;$attrHdr1\">ZAKAT MAL</th>
					<th colspan=\"2\" style=\"width:10%;$attrHdr1\">INFAQ</th>
					<th colspan=\"2\" style=\"width:10%;$attrHdr1\">SODAQOH</th>
					<th colspan=\"2\" style=\"width:10%;$attrHdr1\">FIDYAH</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">TOTAL UANG</th>
				</tr>
				<tr style=\"text-align:center;font-weight:bold;vertical-align: middle;\">
					<th style=\"width:3%;$attrHdr1\">Orang</th>
					<th style=\"width:3%;$attrHdr1\">Liter</th>
					<th style=\"width:3%;$attrHdr1\">Kg</th>
					<th style=\"width:5%;$attrHdr1\">Tunai (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Transfer (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Tunai (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Transfer (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Tunai (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Transfer (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Tunai (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Transfer (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Tunai (Rp.)</th>
					<th style=\"width:5%;$attrHdr1\">Transfer (Rp.)</th>
				</tr>
				<tr>
					<th style=\"width:2%;border:1px solid #000000;text-align:center;font-size:8px;\">1</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">2</th>
					<th style=\"width:15%;border:1px solid #000000;text-align:center;font-size:8px;\">3</th>
					<th style=\"width:7%;border:1px solid #000000;text-align:center;font-size:8px;\">4</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">5</th>
					<th style=\"width:3%;border:1px solid #000000;text-align:center;font-size:8px;\">6</th>
					<th style=\"width:3%;border:1px solid #000000;text-align:center;font-size:8px;\">7</th>
					<th style=\"width:3%;border:1px solid #000000;text-align:center;font-size:8px;\">8</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">9</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">10</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">11</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">12</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">13</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">14</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">15</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">16</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">17</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">18</th>
					<th style=\"width:10%;border:1px solid #000000;text-align:center;font-size:8px;\">19 = 9+10+11+12+13+14+15+16+17+18</th>
				</tr>
			</thead>
			<tbody>";

        if($tgl1!="" && $tgl2!=""){
            $this->load->library('AdodbConnMySQL');
            $conn = $this->adodbconnmysql->getMySQLConn("HR");
            $this->load->helper('erp_wb_helper');
            $conn->SetFetchMode(ADODB_FETCH_ASSOC);

            $query="select a.id, a.jns_trx, a.nama_pemberi, a.alamat, a.tgl, a.jml_tanggungan, coalesce (a.zf_rupiah,0) as zf_rupiah, coalesce (a.zf_rupiah_trf,0) as zf_rupiah_trf, coalesce (a.zf_beras,0) as zf_beras, coalesce (a.zf_beras_kg,0) as zf_beras_kg, coalesce (a.zm_rupiah,0) as zm_rupiah, coalesce (a.zm_rupiah_trf,0) as zm_rupiah_trf, coalesce (a.infaq_rupiah,0) as infaq_rupiah, coalesce (a.infaq_rupiah_trf,0) as infaq_rupiah_trf, coalesce (a.sodaqoh_rupiah,0) as sodaqoh_rupiah, coalesce (a.sodaqoh_rupiah_trf,0) as sodaqoh_rupiah_trf, coalesce (a.fidyah_rupiah,0) as fidyah_rupiah, coalesce (a.fidyah_rupiah_trf,0) as fidyah_rupiah_trf from m_zkt_infq_sdq a where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') order by a.tgl asc";
            $arrParamData=array($tgl1, $tgl2);
            $rst=$conn->Execute($query, $arrParamData);
            if($rst)
            {
                $total_rows = $this->adodbconnmysql->gettotalrec($conn,$query, $arrParamData);
                $totalTanggungan = 0;
                $totalZFRP = 0;
                $totalZFBERAS = 0;$totalZFBERASKg = 0;
                $totalZMRP = 0;
                $totalINFAQRP = 0;
                $totalSODAQOHRP = 0;
                $totalFIDYAHRP = 0;
                $totalAll = $totalZFRP + $totalZMRP + $totalINFAQRP + $totalSODAQOHRP + $totalFIDYAHRP;
                $totalPerBaris =0;
                $jmlmuzakiberas = 0;
                $totalbeliberasrp = 0;
                $totalbeliberaskg = 0;

                if($rst->recordCount()>0){
                    $i=1;
                    while(!$rst->EOF)
                    {
                        $totalPerBaris =0;
                        $id=$rst->fields["id"];
                        $jnstrx=$rst->fields["jns_trx"];
                        $nama=$rst->fields["nama_pemberi"];
                        $alamat=$rst->fields["alamat"];
                        $tgl=$rst->fields["tgl"];
                        $arrTgl = explode("-",$tgl);
                        $tgl = $arrTgl[2]."/".$arrTgl[1]."/".$arrTgl[0];
                        $tanggungan=$rst->fields["jml_tanggungan"];
                        $zfrp=number_format($rst->fields["zf_rupiah"],0);
                        $zfrptrf=number_format($rst->fields["zf_rupiah_trf"],0);
                        $zfberas=number_format($rst->fields["zf_beras"],2);
                        $zfberaskg=number_format($rst->fields["zf_beras_kg"],2);
                        $jmlmuzakiberas += ($zfberas<>0)?$tanggungan:0;

                        if($jnstrx=="BELI BERAS"){
                            $totalbeliberasrp += $rst->fields["zf_rupiah"];
                            $totalbeliberaskg += $rst->fields["zf_beras_kg"];
                        }

                        $zmrp=number_format($rst->fields["zm_rupiah"],0);
                        $zmrptrf=number_format($rst->fields["zm_rupiah_trf"],0);
                        $infaqrp=number_format($rst->fields["infaq_rupiah"],0);
                        $infaqrptrf=number_format($rst->fields["infaq_rupiah_trf"],0);
                        $sodaqohrp=number_format($rst->fields["sodaqoh_rupiah"],0);
                        $sodaqohrptrf=number_format($rst->fields["sodaqoh_rupiah_trf"],0);
                        $fidyahrp=number_format($rst->fields["fidyah_rupiah"],0);
                        $fidyahrptrf=number_format($rst->fields["fidyah_rupiah_trf"],0);
                        if($zfrp>0 || $zfrptrf>0 || $zfberas>0){
                            $totalTanggungan += $rst->fields["jml_tanggungan"];
                        }
                        //$totalTanggungan += $rst->fields["jml_tanggungan"];
                        $totalZFRP += ($rst->fields["zf_rupiah"]>0)?$rst->fields["zf_rupiah"]:0;
                        $totalZFRPTrf += $rst->fields["zf_rupiah_trf"];
                        $totalZFRPAll += ($rst->fields["zf_rupiah"] + $rst->fields["zf_rupiah_trf"]);
                        $totaZFRPMinus += ($rst->fields["zf_rupiah"]<0)?$rst->fields["zf_rupiah"]:0;
                        $totalZFBERAS += $this->literKeKg($rst->fields["zf_beras"]);
                        $totalZFBERASKg += $this->literKeKg($rst->fields["zf_beras_kg"]);
                        $totalZMRP += $rst->fields["zm_rupiah"];
                        $totalZMRPTrf += $rst->fields["zm_rupiah_trf"];
                        $totalINFAQRP += $rst->fields["infaq_rupiah"];
                        $totalINFAQRPTrf += $rst->fields["infaq_rupiah_trf"];
                        $totalSODAQOHRP += $rst->fields["sodaqoh_rupiah"];
                        $totalSODAQOHRPTrf += $rst->fields["sodaqoh_rupiah_trf"];
                        $totalFIDYAHRP += $rst->fields["fidyah_rupiah"];
                        $totalFIDYAHRPTrf += $rst->fields["fidyah_rupiah_trf"];

                        $totalPerBaris = number_format($rst->fields["zf_rupiah"] + $rst->fields["zf_rupiah_trf"] + $rst->fields["zm_rupiah"] + $rst->fields["zm_rupiah_trf"] + $rst->fields["infaq_rupiah"] + $rst->fields["infaq_rupiah_trf"] + $rst->fields["sodaqoh_rupiah"] + $rst->fields["sodaqoh_rupiah_trf"] + $rst->fields["fidyah_rupiah"] + $rst->fields["fidyah_rupiah_trf"], 0);

                        $totalAll += ($rst->fields["zf_rupiah"] + $rst->fields["zf_rupiah_trf"] + $rst->fields["zm_rupiah"] + $rst->fields["zm_rupiah_trf"] + $rst->fields["infaq_rupiah"] + $rst->fields["infaq_rupiah_trf"] + $rst->fields["sodaqoh_rupiah"] + $rst->fields["sodaqoh_rupiah_trf"] + $rst->fields["fidyah_rupiah"] + $rst->fields["fidyah_rupiah_trf"]) ;

                        $zfberas = ($zfberas>0)?$zfberas:"-";
                        $zfberaskg = ($zfberaskg>0)?$zfberaskg:"-";
                        $zfrp = ($zfrp<>0)?$zfrp:"-";
                        $zfrptrf = ($zfrptrf<>0)?$zfrptrf:"-";
                        $zmrp = ($zmrp<>0)?$zmrp:"-";
                        $zmrptrf = ($zmrptrf<>0)?$zmrptrf:"-";
                        $infaqrp = ($infaqrp<>0)?$infaqrp:"-";
                        $infaqrptrf = ($infaqrptrf<>0)?$infaqrptrf:"-";
                        $sodaqohrp = ($sodaqohrp<>0)?$sodaqohrp:"-";
                        $sodaqohrptrf = ($sodaqohrptrf<>0)?$sodaqohrptrf:"-";
                        $fidyahrp = ($fidyahrp<>0)?$fidyahrp:"-";
                        $fidyahrptrf = ($fidyahrp<>0)?$fidyahrptrf:"-";
                        $totalPerBaris = ($totalPerBaris<>0)?$totalPerBaris:"-";
                        $tbl.= "
                            <tr>
                                <td style=\"width:2%;border:1px solid #000000;text-align:center;\">$i</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:center;\">$jnstrx</td>
                                <td style=\"width:15%;border:1px solid #000000;text-align:left;\">$nama</td>
                                <td style=\"width:7%;border:1px solid #000000;text-align:left;\">$alamat</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:center;\">$tgl</td>
                                <td style=\"width:3%;border:1px solid #000000;text-align:center;\">$tanggungan</td>
                                <td style=\"width:3%;border:1px solid #000000;text-align:right;\">$zfberas</td>
                                <td style=\"width:3%;border:1px solid #000000;text-align:right;\">$zfberaskg</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$zfrp</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$zfrptrf</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$zmrp</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$zmrptrf</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$infaqrp</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$infaqrptrf</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$sodaqohrp</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$sodaqohrptrf</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$fidyahrp</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$fidyahrptrf</td>
                                <td style=\"width:10%;border:1px solid #000000;text-align:right;\">$totalPerBaris</td>
                            </tr>
                        ";

                        $rst->moveNext();
                        $i++;
                    }

                }else{
                    $total_rows = 0;

                }
            }else{
                $total_rows = 0;
            }

        }

        if(($totaZFRPMinus*-1)>$totalZFRP){
            $totalZFRP = 0;
            $totalZFRPTrf = $totalZFRPTrf - ($totaZFRPMinus*-1);
        }else{
            $totalZFRP = $totalZFRP - ($totaZFRPMinus*-1);
        }
        $tbl.= "</tbody><tfoot>
                            <tr>
                                <td colspan=\"5\" rowspan=\"2\" style=\"width:34%;border:1px solid #000000;text-align:center;$attrHdr1\">JUMLAH</td>
                                <td rowspan=\"2\" style=\"width:3%;border:1px solid #000000;text-align:center;$attrHdr1\">$totalTanggungan</td>
                                <td rowspan=\"2\" style=\"width:3%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZFBERAS,2)."</td>
                                <td rowspan=\"2\" style=\"width:3%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZFBERASKg,2)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZFRP,0)."</td>
                                 <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZFRPTrf,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZMRP,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZMRPTrf,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalINFAQRP,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalINFAQRPTrf,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalSODAQOHRP,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalSODAQOHRPTrf,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalFIDYAHRP,0)."</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalFIDYAHRPTrf,0)."</td>
                                <td style=\"width:10%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalAll,0)."</td>
                            </tr>
                        ";
        $tbl.= "
                            <tr>
                                <td coslpan=\"2\" style=\"width:10%;border:1px solid #000000;text-align:center;$attrHdr1\">".number_format($totalZFRPAll,0)."</td>
                                 
                                <td coslpan=\"2\" style=\"width:10%;border:1px solid #000000;text-align:center;$attrHdr1\">".number_format($totalZMRP + $totalZMRPTrf,0)."</td>
                              
                                <td colspan=\"2\" style=\"width:10%;border:1px solid #000000;text-align:center;$attrHdr1\">".number_format($totalINFAQRP + $totalINFAQRPTrf,0)."</td>
                                <td colspan=\"2\" style=\"width:10%;border:1px solid #000000;text-align:center;$attrHdr1\">".number_format($totalSODAQOHRP + $totalSODAQOHRPTrf,0)."</td>
                                <td colspan=\"2\" style=\"width:10%;border:1px solid #000000;text-align:center;$attrHdr1\">".number_format($totalFIDYAHRP + $totalFIDYAHRPTrf,0)."</td>
                                <td style=\"width:10%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalAll,0)."</td>
                            </tr>
                        ";
        $tbl .= "</tfoot></table>";

        $tbl .="<br/><br/><table cellspacing=\"0\" cellpadding=\"2\">";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\">Jakarta, ".Date("d-m-Y")."</td>
                    </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\">Disetujui Oleh,</td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\"><u>Rekapitulasi :</u></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\">Dibuat Oleh,</td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">1. Zakat Fitrah :</td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jumlah beras :  <b>".number_format($totalZFBERASKg,2)." Kg atau senilai ".number_format($totalZFBERAS,2)." Liter </b></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\">(..........................)</td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jumlah uang :  <b>Rp. ".number_format($totalZFRPAll,0).",- </b></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\">(..........................)</td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Jumlah beli beras :  <b>Rp. ".number_format(abs($totalbeliberasrp),0).",- = ".number_format($totalbeliberaskg,2)." Kg</b></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $jmlmuzakinonberas = $totalTanggungan - $jmlmuzakiberas;
        $kebutuhanberas = $totalTanggungan * 2.5;
        $totalberassaatini = $totalbeliberaskg + $totalZFBERASKg;
        $kekuranganbeliberas = $kebutuhanberas - $totalberassaatini;
        $paketberas2kg = round($kekuranganbeliberas / 2.5);
        $paketberas5kg = round($kekuranganbeliberas / 5);
        $paketberas10kg = round($kekuranganbeliberas / 10);

        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kebutuhan beras :  <b> ".number_format($kebutuhanberas,2)." Kg ($totalTanggungan Orang x 2.5 Kg)</b></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total beras saat ini :  <b> ".number_format($totalberassaatini,2)." Kg </b></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:left;\">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kekurangan beli beras :  <b> ".number_format($kekuranganbeliberas,2)." Kg</b></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
       
        $pdf->SetFont('times', '', 8);


        $pdf->writeHTML($tbl, true, false, false, false, 'C');
        /*$hdrStyle=" style=\"border:1px solid black;text-align:center;font-weight:bold;\" ";
        $strTblContent="<table cellpadding=\"4\">
                            <thead>
                                <tr>
                                    <th $hdrStyle>UPS / SAHAM</th>
                                    <th $hdrStyle>Qty</th>
                                    <th $hdrStyle>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                        ";
        $query="select a.kode_emiten, a.sekuritas, b.deskripsi_emiten, a.lbr_saham from m_kepemilikan a inner join m_emiten b on b.kode_emiten=a.kode_emiten and a.sekuritas=b.sekuritas where a.nip = ? and a.lbr_saham > 0";
        $arrParamData=array($inip);
        $rst=$conn->Execute($query, $arrParamData);
        if($rst) {
            if ($rst->recordCount() > 0) {
                $nourut=1;
                while(!$rst->EOF){
                    $kodeemiten = $rst->fields["kode_emiten"];
                    $deskripsiemiten = $rst->fields["deskripsi_emiten"];
                    $qty = $rst->fields["lbr_saham"];
                    $sekuritas = $rst->fields["sekuritas"];

                    $strTblContent.="<tr>";
                    $strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;\">$nourut. $deskripsiemiten</td>";

                    $strTblContentDetil="";
                    $query2="select a.kode_emiten, a.sekuritas, b.deskripsi_emiten, DATE_FORMAT(a.tgl,'%d-%m-%Y') as tgljual, a.lbr_saham from m_kepemilikan a inner join m_emiten b on b.kode_emiten=a.kode_emiten and a.sekuritas=b.sekuritas where a.nip = ? and a.kode_emiten = ? and a.lbr_saham < 0";
                    $arrParamData2=array($inip, $kodeemiten);
                    $rst2=$conn->Execute($query2, $arrParamData2);
                    if($rst2) {
                        if ($rst2->recordCount() > 0) {
                            $strTblContentDetil.="<table style=\"width:100%;\" border=\"0\">";
                            while(!$rst2->EOF){
                                $tglJual=$rst2->fields["tgljual"];
                                $lbrJual=number_format($rst2->fields["lbr_saham"],0)." lbr";
                                $strTblContentDetil.="<tr><td>$tglJual</td><td>:</td><td>$lbrJual</td></tr>";
                                $rst2->moveNext();
                            }
                            $strTblContentDetil.="</table>";
                        }
                    }

                    $strTblContent.="<td style=\"text-align:right;height:30px;border-left:1px solid black;border-right:1px solid black;\">".number_format($qty,0)." lbr <br/>$strTblContentDetil</td>";
                    $strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;\">&nbsp;$sekuritas</td>";
                    $strTblContent.="</tr>";
                    $rst->moveNext();
                    $nourut++;
                }

            }
        }
        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;border-bottom:1px solid black;\"></td>";
        $strTblContent.="<td style=\"text-align:right;height:30px;border-left:1px solid black;border-right:1px solid black;border-bottom:1px solid black;\"></td>";
        $strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;border-bottom:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        //area simpanan wajib, simpanan pokok, dan sukarela
        $simpananpokok = 0;
        $simpananwajib = 0;
        $simpanansukarela = 0;
        $jualwtonditahan = 0;
        $totalsimpanan = 0;
        $hutang = 0;

        $query="select a.pokok, a.wajib, a.sukarela from m_simpanan a  where a.nip = ?";
        $arrParamData=array($inip);
        $rst=$conn->Execute($query, $arrParamData);
        if($rst) {
            if ($rst->recordCount() > 0) {
                $nourut=1;
                $simpananpokok = $rst->fields["pokok"];
                $simpananwajib = $rst->fields["wajib"];
                $simpanansukarela = $rst->fields["sukarela"];

                $totalsimpanan = $simpananpokok + $simpananwajib + $simpanansukarela;
            }

        }


        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;\"></td>";
        $strTblContent.="<td style=\"text-align:right;height:30px;\"><i>Rupiah</i></td>";
        $strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Simpanan Pokok</td>";
        $strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($simpananpokok,0)."</td>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Simpanan Wajib</td>";
        $strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($simpananwajib,0)."</td>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Simpanan Sukarela</td>";
        $strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($simpanansukarela,0)."</td>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Jual WTON Ditahan 5%</td>";
        $strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($jualwtonditahan,0)."</td>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">&nbsp;</td>";
        $strTblContent.="<td style=\"text-align:right;height:20px;border-top:1px solid black;\">".number_format($totalsimpanan,0)."</td>";
        $strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="<tr>";
        $strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;border-bottom:1px solid black;\">Hutang</td>";
        $strTblContent.="<td style=\"text-align:right;height:30px;border-bottom:1px solid black;\">".number_format($hutang,0)."</td>";
        $strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;border-bottom:1px solid black;\">&nbsp;</td>";
        $strTblContent.="</tr>";

        $strTblContent.="</tbody>";
        $strTblContent.="</table>";
        $pdf->writeHTML($strTblContent, true, false, false, false, 'C');
        */

        $waktuSaatIni = Date("YmdHis");
        //$serverPath = $this->config->item( 'wb_server_path' );
        $fnoutputname = "lap-rekap-harian-penjualan-".$waktuSaatIni.".pdf";

        //Close and output PDF document
        $pdf->Output($fnoutputname, "I");

        //$pdf->Output('kuitti'.$ordernumber.'.pdf', 'F');
        //============================================================+
        // END OF FILE
        //============================================================+
    }
    
	public function printDataOld(){
		$tgl1 = isset($_GET["tgl1"])?$_GET["tgl1"]:Date("d/m/Y");
        $tgl2 = isset($_GET["tgl2"])?$_GET["tgl2"]:Date("d/m/Y");

        $totalTanggungan = 0;

        $totalZFRP = 0;
        $totalZFBERAS = 0;
        $totalZMRP = 0;
        $totalINFAQRP = 0;
        $totalSODAQOHRP = 0;
        $totalAll = 0;

		$this->load->library('AdodbConnMySQL');
		$conn = $this->adodbconnmysql->getMySQLConn("HR");
		$conn->SetFetchMode(ADODB_FETCH_ASSOC);
		
		$pathTCPDF = $this->config->item( 'wb_server_path' )."assets/TCPDF/";
		
		require_once($pathTCPDF.'examples/tcpdf_include.php');
		// create new PDF document
		$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
		
		// set document information
		$pdf->SetCreator('ROZI');
		$pdf->SetAuthor('MASJID AR-RAYYAN');
		$pdf->SetTitle('Laporan Harian');
		$pdf->SetSubject('Zakat Infaq Sodaqoh');
		$pdf->SetKeywords('zakat, infaq, sodaqoh');
		
		$pdf->setPrintHeader(false);
		
		// set header and footer fonts
		//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
		
		// set margins
		$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
		$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
		
		// set auto page breaks
		$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		
		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
		
		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
			require_once(dirname(__FILE__).'/lang/eng.php');
			$pdf->setLanguageArray($l);
		}
		
		// ---------------------------------------------------------
		
		// set font
		$pdf->SetFont('calibri', 'B', 12);
		
		// add a page
		$pdf->AddPage();
		$pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-annur.png", 15, 4, 18, 20, 'PNG', '', '', true, 150, '', false, false, 0, false, false, false);

        $pdf->SetXY(15, 5);
		$pdf->Write(0, 'LAPORAN PENERIMAAN ZAKAT/INFAQ/SODAQOH', '', 0, 'C', true, 0, false, false, 0);
		$pdf->Write(0, "MASJID AR-RAYYAN TAMAN PULO INDAH", '', 0, 'C', true, 0, false, false, 0);
        $pdf->SetFont('calibri', '', 10);
        $pdf->Write(0, "Periode : $tgl1 s/d $tgl2", '', 0, 'C', true, 0, false, false, 0);

        $pdf->SetXY(30, 24);
        $attrHdr1="background-color:#cfcfc4;border:1px solid #000000;font-weight:bold;";
        $attrHdr2="background-color:#e5e5e5;border:1px solid #000000;";
        $attrHdr3="background-color:#cfcfc4;border:1px solid #000000;";

        $tbl = "<br/><br/>
		<table cellspacing=\"0\" cellpadding=\"2\">
			<thead>
				<tr style=\"text-align:center;font-weight:bold;\">
					<th rowspan=\"2\" style=\"width:4%;$attrHdr1\">NO</th>
					<th rowspan=\"2\" style=\"width:8%;$attrHdr1\">JENIS</th>
					<th rowspan=\"2\" style=\"width:18%;$attrHdr1\">NAMA</th>
					<th rowspan=\"2\" style=\"width:12%;$attrHdr1\">ALAMAT</th>
					<th rowspan=\"2\" style=\"width:8%;$attrHdr1\">TANGGAL</th>
					<th colspan=\"3\" style=\"width:18%;$attrHdr1\">ZAKAT FITRAH</th>
					<th rowspan=\"2\" style=\"width:8%;$attrHdr1\">ZAKAT MAL</th>
					<th rowspan=\"2\" style=\"width:8%;$attrHdr1\">INFAQ</th>
					<th rowspan=\"2\" style=\"width:8%;$attrHdr1\">SODAQOH</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">TOTAL</th>
				</tr>
				<tr style=\"text-align:center;font-weight:bold;vertical-align: middle;\">
					<th style=\"width:5%;$attrHdr1\">Orang</th>
					<th style=\"width:5%;$attrHdr1\">Liter</th>
					<th style=\"width:8%;$attrHdr1\">Rp.</th>
				</tr>
				<tr>
					<th style=\"width:4%;border:1px solid #000000;text-align:center;font-size:8px;\">1</th>
					<th style=\"width:8%;border:1px solid #000000;text-align:center;font-size:8px;\">2</th>
					<th style=\"width:18%;border:1px solid #000000;text-align:center;font-size:8px;\">3</th>
					<th style=\"width:12%;border:1px solid #000000;text-align:center;font-size:8px;\">4</th>
					<th style=\"width:8%;border:1px solid #000000;text-align:center;font-size:8px;\">5</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">6</th>
					<th style=\"width:5%;border:1px solid #000000;text-align:center;font-size:8px;\">7</th>
					<th style=\"width:8%;border:1px solid #000000;text-align:center;font-size:8px;\">8</th>
					<th style=\"width:8%;border:1px solid #000000;text-align:center;font-size:8px;\">9</th>
					<th style=\"width:8%;border:1px solid #000000;text-align:center;font-size:8px;\">10</th>
					<th style=\"width:8%;border:1px solid #000000;text-align:center;font-size:8px;\">11</th>
					<th style=\"width:10%;border:1px solid #000000;text-align:center;font-size:8px;\">12 = 8 + 9 + 10 + 11</th>
				</tr>
			</thead>
			<tbody>";

        if($tgl1!="" && $tgl2!=""){
            $this->load->library('AdodbConnMySQL');
            $conn = $this->adodbconnmysql->getMySQLConn("HR");
            $this->load->helper('erp_wb_helper');
            $conn->SetFetchMode(ADODB_FETCH_ASSOC);

            $query="select a.id, a.jns_trx, a.nama_pemberi, a.alamat, a.tgl, a.jml_tanggungan, a.zf_rupiah, a.zf_beras, a.zm_rupiah, a.infaq_rupiah, a.sodaqoh_rupiah from m_zkt_infq_sdq a where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') order by a.tgl asc";
            $arrParamData=array($tgl1, $tgl2);
            $rst=$conn->Execute($query, $arrParamData);
            if($rst)
            {
                $total_rows = $this->adodbconnmysql->gettotalrec($conn,$query, $arrParamData);
                $totalZFRP = 0;
                $totalZFBERAS = 0;
                $totalZMRP = 0;
                $totalINFAQRP = 0;
                $totalSODAQOHRP = 0;
                $totalAll = $totalZFRP + $totalZMRP + $totalINFAQRP + $totalSODAQOHRP;
                $totalPerBaris =0;
                if($rst->recordCount()>0){
                    $i=1;
                    while(!$rst->EOF)
                    {
                        $totalPerBaris =0;
                        $id=$rst->fields["id"];
                        $jnstrx=$rst->fields["jns_trx"];
                        $nama=$rst->fields["nama_pemberi"];
                        $alamat=$rst->fields["alamat"];
                        $tgl=$rst->fields["tgl"];
                        $arrTgl = explode("-",$tgl);
                        $tgl = $arrTgl[2]."/".$arrTgl[1]."/".$arrTgl[0];
                        $tanggungan=$rst->fields["jml_tanggungan"];
                        $zfrp=number_format($rst->fields["zf_rupiah"],0);
                        $zfberas=number_format($rst->fields["zf_beras"],2);
                        $zmrp=number_format($rst->fields["zm_rupiah"],0);
                        $infaqrp=number_format($rst->fields["infaq_rupiah"],0);
                        $sodaqohrp=number_format($rst->fields["sodaqoh_rupiah"],0);
                        $totalTanggungan += $rst->fields["jml_tanggungan"];
                        $totalZFRP += $rst->fields["zf_rupiah"];
                        $totalZFBERAS += $rst->fields["zf_beras"];
                        $totalZMRP += $rst->fields["zm_rupiah"];
                        $totalINFAQRP += $rst->fields["infaq_rupiah"];
                        $totalSODAQOHRP += $rst->fields["sodaqoh_rupiah"];

                        $totalPerBaris = number_format($rst->fields["zf_rupiah"] + $rst->fields["zm_rupiah"] + $rst->fields["infaq_rupiah"] + $rst->fields["sodaqoh_rupiah"],0);
                        $totalAll += ($rst->fields["zf_rupiah"] + $rst->fields["zm_rupiah"] + $rst->fields["infaq_rupiah"] + $rst->fields["sodaqoh_rupiah"]);
                        $tbl.= "
                            <tr>
                                <td style=\"width:4%;border:1px solid #000000;text-align:center;\">$i</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:left;\">$jnstrx</td>
                                <td style=\"width:18%;border:1px solid #000000;text-align:left;\">$nama</td>
                                <td style=\"width:12%;border:1px solid #000000;text-align:left;\">$alamat</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:center;\">$tgl</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:center;\">$tanggungan</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;\">$zfberas</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;\">$zfrp</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;\">$zmrp</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;\">$infaqrp</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;\">$sodaqohrp</td>
                                <td style=\"width:10%;border:1px solid #000000;text-align:right;\">$totalPerBaris</td>
                            </tr>
                        ";

                        $rst->moveNext();
                        $i++;
                    }

                }else{
                    $total_rows = 0;

                }
            }else{
                $total_rows = 0;
            }

        }

        $tbl.= "</tbody><tfoot>
                            <tr>
                                <td colspan=\"5\" style=\"width:50%;border:1px solid #000000;text-align:center;$attrHdr1\">JUMLAH</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:center;$attrHdr1\">$totalTanggungan</td>
                                <td style=\"width:5%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZFBERAS,2)."</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZFRP,0)."</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalZMRP,0)."</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalINFAQRP,0)."</td>
                                <td style=\"width:8%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalSODAQOHRP,0)."</td>
                                <td style=\"width:10%;border:1px solid #000000;text-align:right;$attrHdr1\">".number_format($totalAll,0)."</td>
                            </tr>
                        ";
        $tbl .= "</tfoot></table>";

        $tbl .="<br/><br/><table cellspacing=\"0\" cellpadding=\"2\">";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\">Jakarta, ".Date("d-m-Y")."</td>
                    </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\">Disetujui Oleh,</td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\">Dibuat Oleh,</td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                </tr>";
        $tbl .="<tr>
                    <td style=\"width:20%;text-align:center;\">(..........................)</td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\"></td>
                    <td style=\"width:20%;text-align:center;\">(..........................)</td>
                </tr>";
		$pdf->SetFont('times', '', 8);

		
		$pdf->writeHTML($tbl, true, false, false, false, 'C');
		/*$hdrStyle=" style=\"border:1px solid black;text-align:center;font-weight:bold;\" ";
		$strTblContent="<table cellpadding=\"4\">
							<thead>
								<tr>
									<th $hdrStyle>UPS / SAHAM</th>
									<th $hdrStyle>Qty</th>
									<th $hdrStyle>Keterangan</th>
								</tr>
							</thead>
							<tbody>
						";
		$query="select a.kode_emiten, a.sekuritas, b.deskripsi_emiten, a.lbr_saham from m_kepemilikan a inner join m_emiten b on b.kode_emiten=a.kode_emiten and a.sekuritas=b.sekuritas where a.nip = ? and a.lbr_saham > 0";
		$arrParamData=array($inip);
		$rst=$conn->Execute($query, $arrParamData);
		if($rst) {
			if ($rst->recordCount() > 0) {
				$nourut=1;
				while(!$rst->EOF){
					$kodeemiten = $rst->fields["kode_emiten"];
					$deskripsiemiten = $rst->fields["deskripsi_emiten"];
					$qty = $rst->fields["lbr_saham"];
					$sekuritas = $rst->fields["sekuritas"];
					
					$strTblContent.="<tr>";
					$strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;\">$nourut. $deskripsiemiten</td>";
					
					$strTblContentDetil="";
					$query2="select a.kode_emiten, a.sekuritas, b.deskripsi_emiten, DATE_FORMAT(a.tgl,'%d-%m-%Y') as tgljual, a.lbr_saham from m_kepemilikan a inner join m_emiten b on b.kode_emiten=a.kode_emiten and a.sekuritas=b.sekuritas where a.nip = ? and a.kode_emiten = ? and a.lbr_saham < 0";
					$arrParamData2=array($inip, $kodeemiten);
					$rst2=$conn->Execute($query2, $arrParamData2);
					if($rst2) {
						if ($rst2->recordCount() > 0) {
							$strTblContentDetil.="<table style=\"width:100%;\" border=\"0\">";
							while(!$rst2->EOF){
								$tglJual=$rst2->fields["tgljual"];
								$lbrJual=number_format($rst2->fields["lbr_saham"],0)." lbr";
								$strTblContentDetil.="<tr><td>$tglJual</td><td>:</td><td>$lbrJual</td></tr>";
								$rst2->moveNext();
							}
							$strTblContentDetil.="</table>";
						}
					}
					
					$strTblContent.="<td style=\"text-align:right;height:30px;border-left:1px solid black;border-right:1px solid black;\">".number_format($qty,0)." lbr <br/>$strTblContentDetil</td>";
					$strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;\">&nbsp;$sekuritas</td>";
					$strTblContent.="</tr>";
					$rst->moveNext();
					$nourut++;
				}
				
			}
		}
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;border-bottom:1px solid black;\"></td>";
		$strTblContent.="<td style=\"text-align:right;height:30px;border-left:1px solid black;border-right:1px solid black;border-bottom:1px solid black;\"></td>";
		$strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;border-bottom:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		//area simpanan wajib, simpanan pokok, dan sukarela
		$simpananpokok = 0;
		$simpananwajib = 0;
		$simpanansukarela = 0;
		$jualwtonditahan = 0;
		$totalsimpanan = 0;
		$hutang = 0;
		
		$query="select a.pokok, a.wajib, a.sukarela from m_simpanan a  where a.nip = ?";
		$arrParamData=array($inip);
		$rst=$conn->Execute($query, $arrParamData);
		if($rst) {
			if ($rst->recordCount() > 0) {
				$nourut=1;
				$simpananpokok = $rst->fields["pokok"];
				$simpananwajib = $rst->fields["wajib"];
				$simpanansukarela = $rst->fields["sukarela"];
				
				$totalsimpanan = $simpananpokok + $simpananwajib + $simpanansukarela;
			}
				
		}
		
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;\"></td>";
		$strTblContent.="<td style=\"text-align:right;height:30px;\"><i>Rupiah</i></td>";
		$strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Simpanan Pokok</td>";
		$strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($simpananpokok,0)."</td>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Simpanan Wajib</td>";
		$strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($simpananwajib,0)."</td>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Simpanan Sukarela</td>";
		$strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($simpanansukarela,0)."</td>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">Jual WTON Ditahan 5%</td>";
		$strTblContent.="<td style=\"text-align:right;height:20px;\">".number_format($jualwtonditahan,0)."</td>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-left:1px solid black;\">&nbsp;</td>";
		$strTblContent.="<td style=\"text-align:right;height:20px;border-top:1px solid black;\">".number_format($totalsimpanan,0)."</td>";
		$strTblContent.="<td style=\"text-align:left;height:20px;border-right:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="<tr>";
		$strTblContent.="<td style=\"text-align:left;height:30px;border-left:1px solid black;border-bottom:1px solid black;\">Hutang</td>";
		$strTblContent.="<td style=\"text-align:right;height:30px;border-bottom:1px solid black;\">".number_format($hutang,0)."</td>";
		$strTblContent.="<td style=\"text-align:left;height:30px;border-right:1px solid black;border-bottom:1px solid black;\">&nbsp;</td>";
		$strTblContent.="</tr>";
		
		$strTblContent.="</tbody>";
		$strTblContent.="</table>";
		$pdf->writeHTML($strTblContent, true, false, false, false, 'C');
		*/

		$waktuSaatIni = Date("YmdHis");
		//$serverPath = $this->config->item( 'wb_server_path' );
		$fnoutputname = "lap-rekap-harian-penjualan-".$waktuSaatIni.".pdf";
		
		//Close and output PDF document
		$pdf->Output($fnoutputname, "I");
		
		//$pdf->Output('kuitti'.$ordernumber.'.pdf', 'F');
		//============================================================+
		// END OF FILE
		//============================================================+
	}

    public function addNewData(){
        $params["title"] = "Tambah Data";
        $params["dmlmode"] = "INSERT";
        //$params["TglDok"] = Date("d/m/Y");
        $DATA["tgl"] = Date("d/m/Y");
        $DATA["zf_rp_per_jiwa"] = "50000";
        $DATA['zf_is_beras'] = 'Y';
        $DATA['zf_is_trf'] = 'N';
        $DATA['zm_is_trf'] = 'N';
        $DATA['infaq_is_trf'] = 'N';
        $DATA['sodaqoh_is_trf'] = 'N';
        $DATA['fidyah_is_trf'] = 'N';
        $params["DATA"]=$DATA;
        $this->render_view('mesjid/zis/v_m_zis_inputform', $params);
    }

    public function editData(){

        $params["title"] = "Edit Data";
        $params["dmlmode"] = "UPDATE";
        $params["TglDok"] = Date("d/m/Y");
        $idrec = isset($_GET['idrec']) ? $_GET['idrec'] : "";

        if($idrec!=""){
            $params["ID"] = $idrec;
            $this->load->library('AdodbConnMySQL');
            $conn = $this->adodbconnmysql->getMySQLConn("HR");
            $this->load->helper('erp_wb_helper');
            $conn->SetFetchMode(ADODB_FETCH_ASSOC);
            $sql="select id, nama_pemberi, alamat, DATE_FORMAT(tgl,'%d/%m/%Y') as tgl, jml_tanggungan, (coalesce (zf_rupiah,0) + coalesce (zf_rupiah_trf,0) ) as zf_rp, zf_beras, zf_beras_kg, (coalesce (zm_rupiah,0) + coalesce (zm_rupiah_trf,0)) as zm_rp, (coalesce (infaq_rupiah,0) + coalesce (infaq_rupiah_trf,0)) as infaq_rp, (coalesce (sodaqoh_rupiah,0) + coalesce (sodaqoh_rupiah_trf,0)) as sodaqoh_rp, zf_is_beras, zf_is_trf, zm_is_trf, infaq_is_trf, sodaqoh_is_trf, fidyah_is_trf, (coalesce (fidyah_rupiah,0) + coalesce (fidyah_rupiah_trf,0)) as fidyah_rp from m_zkt_infq_sdq  where id like ? ";
            $arrParamData=array($idrec);
            $rst=$conn->Execute($sql, $arrParamData);
            if($rst){

                if($rst->recordCount()>0){
                    foreach($rst->fields as $key=>$value){
                        $params["DATA"][$key]=$value;
                    }
                    $rp_per_jiwa = round($rst->fields["zf_rp"]  / $rst->fields["jml_tanggungan"]);
                    $params["DATA"]["rp_per_jiwa"] = $rp_per_jiwa;
                    $this->render_view('mesjid/zis/v_m_zis_inputform', $params);
                }
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
                echo $errMsg;
            }

        }


    }

    public function editDataBeras(){

        $params["title"] = "Edit Data";
        $params["dmlmode"] = "UPDATE";
        $params["TglDok"] = Date("d/m/Y");
        $idrec = isset($_GET['idrec']) ? $_GET['idrec'] : "";

        if($idrec!=""){
            $params["ID"] = $idrec;
            $this->load->library('AdodbConnMySQL');
            $conn = $this->adodbconnmysql->getMySQLConn("HR");
            $this->load->helper('erp_wb_helper');
            $conn->SetFetchMode(ADODB_FETCH_ASSOC);
            $sql="select id, nama_pemberi, alamat, tgl, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah from m_zkt_infq_sdq  where id like ? ";
            $arrParamData=array($idrec);
            $rst=$conn->Execute($sql, $arrParamData);
            if($rst){

                if($rst->recordCount()>0){
                    foreach($rst->fields as $key=>$value){
                        $params["DATA"][$key]=$value;
                    }

                    $this->render_view('mesjid/zis/v_m_zis_beliberasform', $params);
                }
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
                echo $errMsg;
            }

        }


    }

    public function beliBeras(){

        $params["title"] = "Pembelian Beras";
        $params["dmlmode"] = "INSERT";
        $params["TglDok"] = Date("d/m/Y");
        $idrec = isset($_GET['idrec']) ? $_GET['idrec'] : "";

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $this->load->helper('erp_wb_helper');
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);
        $sql="select sum(zf_rupiah) as jml_rupiah from m_zkt_infq_sdq";
        $arrParamData=array();
        $rst=$conn->Execute($sql, $arrParamData);
        if($rst){

            if($rst->recordCount()>0){
                foreach($rst->fields as $key=>$value){
                    $params["DATA"][$key]=$value;
                }

                $this->render_view('mesjid/zis/v_m_zis_beliberasform', $params);
            }
        }else{
            $status = "ERROR";
            $errMsg = $conn->ErrorMsg();
            echo $errMsg;
        }

    }

    public function printRowData(){
        $idrec = isset($_GET["idrec"])?$_GET["idrec"]:"";
        //$idrec = base64_decode($idrec);
        $untukbayar = "";
        $berupa = "";
        $totalNilai = 0;

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $pathTCPDF = $this->config->item( 'wb_server_path' )."assets/TCPDF/";

        require_once($pathTCPDF.'examples/tcpdf_include.php');

        // create new PDF document
        $pdf = new TCPDF('L', 'mm', 'A6', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator('ROZI');
        $pdf->SetAuthor('MASJID JAMI AN-NUR');
        $pdf->SetTitle('Kuitansi ZIS');
        $pdf->SetSubject('Zakat Infaq Sodaqoh');
        $pdf->SetKeywords('zakat, infaq, sodaqoh');

        $pdf->setPrintHeader(false);

        // set header and footer fonts
        //$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $pdf->setPrintFooter(false);

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // set style for barcode
        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0,0,0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );

        // ---------------------------------------------------------

        $sql="select id, nama_pemberi, DATE_FORMAT(tgl,'%d/%m/%Y') as tgl, alamat, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah from m_zkt_infq_sdq where id like ?";
        $arrParamData = array($idrec);
        $rst=$conn->Execute($sql,$arrParamData);
        if($rst){
            if($rst->recordCount()>0){

                $nama = $rst->fields["nama_pemberi"];
                $tgl = $rst->fields["tgl"];
                $alamat = $rst->fields["alamat"];
                $tanggungan = $rst->fields["jml_tanggungan"];
                $zfrp = $rst->fields["zf_rupiah"];
                $zfberas = $rst->fields["zf_beras"];
                $infaqrp = $rst->fields["infaq_rupiah"];
                $zmrp = $rst->fields["zm_rupiah"];
                $sodaqohrp = $rst->fields["sodaqoh_rupiah"];

                $totalNilai = $zfrp + $zmrp + $infaqrp + $sodaqohrp;
            }
        }

        // add a page
        $pdf->AddPage();
        $pdf->SetFont('calibri', '', 7);
        $pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-annur.png", 10, 2, 19, 21, 'PNG', '', '', true, 150, '', false, false, 0, false, false, false);
        $pdf->SetXY(30, 5);
        $pdf->Write(0, 'A. Jl. Rengas Elok 3', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(33, 8);
        $pdf->Write(0, "Penggilingan - Cakung", '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetXY(33, 9);
        //$pdf->Write(0, "Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(33, 11);
        $pdf->Write(0, 'Jakarta Timur', '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetFont('calibri', '', 10);
        $pdf->SetXY(33, 14);
        $pdf->Write(0, 'DKI Jakarta', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(30, 20);
        $pdf->Write(0, 'T. 0857 1800 2978', '', 0, 'L', true, 0, false, false, 0);

        // QRCODE,H : QR-CODE Best error correction
        $pdf->write2DBarcode('http://annur.aplikasi-masjid.com/api/CheckCode?id='.$idrec, 'QRCODE,H', 117, 5, 14, 14, $style, 'N');

        $pdf->SetXY(110, 2);
        $pdf->Write(0, 'TANDA TERIMA', '', 0, 'R', true, 0, false, false, 0);
        $pdf->SetXY(110, 19);
        $pdf->Write(0, "No. $idrec", '', 0, 'R', true, 0, false, false, 0);

        $pdf->SetXY(10, 24);

        $tbl="<table cellspacing=\"0\" cellpadding=\"2\">";
        $tbl.=" <tr style=\"height:2px;\">
                    <td width=\"100%\" colspan=\"3\" style=\"border-top:0.5px solid black;height:5px;\"></td>
                </tr>
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Telah Terima Dari</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$nama</td>
                </tr>
                <tr>
                    <td width=\"25%\" colspan=\"2\"  style=\"text-align:left;\"></td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$alamat</td>
                </tr>";
        $countItem = 0;

        if($zfrp>0)$countItem++;
        if($zfberas>0)$countItem++;
        if($zmrp>0)$countItem++;
        if($infaqrp>0)$countItem++;
        if($sodaqohrp>0)$countItem++;

        if($countItem>1){
            //untuk multi item yang di pilih
            if($zfrp>0){
                $untukbayar="Zakat Fitrah (Rp. ".number_format($zfrp).",-)";
                //$berupa="Uang senilai Rp. ".number_format($zfrp);
            }
            if($zfberas>0){
                $untukbayar="Zakat Fitrah (Beras ".number_format($zfberas,2)." liter)";
                $berupa="Beras ".number_format($zfberas,2)." liter";
            }
            if($zmrp>0){
                if($untukbayar!=""){
                    $untukbayar.=", Zakat Mal (Rp. ".number_format($zmrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($zmrp);
                }else{
                    $untukbayar="Zakat Mal (Rp. ".number_format($zmrp).")";
                    //$berupa="Uang senilai Rp. ".number_format($zmrp);
                }
            }

            if($infaqrp>0){
                if($untukbayar!=""){
                    $untukbayar.=", Infaq (Rp. ".number_format($infaqrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($infaqrp);
                }else{
                    $untukbayar="Infaq (Rp. ".number_format($infaqrp).")";
                    //$berupa="Uang senilai Rp. ".number_format($infaqrp);
                }
            }

            if($sodaqohrp>0){
                if($untukbayar!=""){
                    $untukbayar.=", Sodaqoh (Rp. ".number_format($sodaqohrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($sodaqohrp);
                }else{
                    $untukbayar="Sodaqoh (Rp. ".number_format($sodaqohrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($sodaqohrp);
                }
            }

            if($berupa!=""){
                $berupa.=", Uang senilai Rp. ".number_format($totalNilai,0).",-";
            }else{
                $berupa="Uang senilai Rp. ".number_format($totalNilai,0).",-";
            }

        }else{
            //hanya untuk 1 item saja yang di pilih
            if($zfrp>0){
                $untukbayar="Zakat Fitrah ";
                $berupa="Uang senilai Rp. ".number_format($zfrp).",-";
            }
            if($zfberas>0){
                $untukbayar="Zakat Fitrah";
                $berupa="Beras ".number_format($zfberas,2)." liter";
            }
            if($zmrp>0){
                $untukbayar="Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp).",-";
            }
            if($infaqrp>0){
                $untukbayar="Infaq";
                $berupa="Uang senilai Rp. ".number_format($infaqrp).",-";
            }
            if($sodaqohrp>0){
                $untukbayar="Sodaqoh";
                $berupa="Uang senilai Rp. ".number_format($sodaqohrp).",-";
            }

        }


        /*
        if($zmrp>0){
            if($untukbayar!=""){
                $untukbayar.=", Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp);
            }else{
                $untukbayar.="Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp);
            }
        }

        /*
        if($infaqrp>0){
            if($untukbayar!=""){
                $untukbayar.=", Infaq";
                $berupa="Uang senilai Rp. ".number_format($infaqrp);
            }else{
                $untukbayar.="Infaq";
                $berupa="Uang senilai Rp. ".number_format($infaqrp);
            }
        }
        if($sodaqohrp>0){
            if($untukbayar!=""){
                $untukbayar.=", Sodaqoh";
                $berupa="Uang senilai Rp. ".number_format($sodaqohrp);
            }else{
                $untukbayar.="Sodaqoh";
                $berupa="Uang senilai Rp. ".number_format($sodaqohrp);
            }
        }
        */

        $tbl.="
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Untuk Pembayaran</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$untukbayar</td>
                </tr>
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Berupa</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$berupa</td>
                </tr>
                ";
        $pdf->SetFont('calibri', '', 7);
        $tbl.="
                
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\">Jakarta, $tgl</td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\">Diserahkan oleh,</td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\">Diterima oleh,</td>
                </tr>
                 <tr>
                    <td width=\"30%\" style=\"text-align:left;font-size:7px;\">Tanda Tangan & Nama Jelas</td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;font-size:7px;\">Tanda Tangan & Nama Jelas</td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\">(..............................)</td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\">(..............................)</td>
                </tr>
                </table>
                ";




        $pdf->writeHTML($tbl, true, false, false, false, 'C');
        $waktuSaatIni = Date("YmdHis");
        //$serverPath = $this->config->item( 'wb_server_path' );
        $fnoutputname = "kuitansi-".$waktuSaatIni.".pdf";

        //Close and output PDF document
        $pdf->Output($fnoutputname, "I");

        //$pdf->Output('kuitti'.$ordernumber.'.pdf', 'F');
        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printRowData3(){
        $idrec = isset($_GET["idrec"])?$_GET["idrec"]:"";
        //$idrec = base64_decode($idrec);
        $untukbayar = "";
        $berupa = "";
        $totalNilai = 0;

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $pathTCPDF = $this->config->item( 'wb_server_path' )."assets/TCPDF/";

        require_once($pathTCPDF.'examples/tcpdf_include.php');

        // create new PDF document
        $pdf = new TCPDF('L', 'mm', 'A5', true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator('ROZI');
        $pdf->SetAuthor('MASJID AR-RAYYAN');
        $pdf->SetTitle('Kuitansi ZIS');
        $pdf->SetSubject('Zakat Infaq Sodaqoh');
        $pdf->SetKeywords('zakat, infaq, sodaqoh');

        $pdf->setPrintHeader(false);

        // set header and footer fonts
        //$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $pdf->setPrintFooter(false);

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // set margins
        $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // set style for barcode
        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0,0,0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );

        // ---------------------------------------------------------

        $sql="select id, nama_pemberi, DATE_FORMAT(tgl,'%d/%m/%Y') as tgl, alamat, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah from m_zkt_infq_sdq where id like ?";
        $arrParamData = array($idrec);
        $rst=$conn->Execute($sql,$arrParamData);
        if($rst){
            if($rst->recordCount()>0){

                $nama = $rst->fields["nama_pemberi"];
                $tgl = $rst->fields["tgl"];
                $alamat = $rst->fields["alamat"];
                $tanggungan = $rst->fields["jml_tanggungan"];
                $zfrp = $rst->fields["zf_rupiah"];
                $zfberas = $rst->fields["zf_beras"];
                $infaqrp = $rst->fields["infaq_rupiah"];
                $zmrp = $rst->fields["zm_rupiah"];
                $sodaqohrp = $rst->fields["sodaqoh_rupiah"];

                $totalNilai = $zfrp + $zmrp + $infaqrp + $sodaqohrp;
            }
        }

        // add a page
        $pdf->AddPage();
        $pdf->SetFont('calibri', '', 9);
        $pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-annur.jpg", 10, 10, 20, 23, 'JPG', '', '', true, 150, '', false, false, 0, false, false, false);
        $pdf->SetXY(30, 13);
        $pdf->Write(0, 'A. Komplek Taman Pulo Indah', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(33, 17);
        $pdf->Write(0, "Jl. Qurma Raya Blok Q2 - Penggilingan - Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetXY(33, 9);
        //$pdf->Write(0, "Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(30, 21);
        $pdf->Write(0, 'T. +62 811 1091 777', '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetFont('calibri', '', 10);
        $pdf->SetXY(30, 25);
        $pdf->Write(0, 'W. www.masjid-annur.com', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(30, 29);
        $pdf->Write(0, 'E. info@masjid-annur.com', '', 0, 'L', true, 0, false, false, 0);

        // QRCODE,H : QR-CODE Best error correction
        $pdf->write2DBarcode('http://annur.aplikasi-masjid.com/api/CheckCode?id='.$idrec, 'QRCODE,H', 177, 16, 14, 14, $style, 'N');

        $pdf->SetXY(110, 13);
        $pdf->Write(0, 'TANDA TERIMA', '', 0, 'R', true, 0, false, false, 0);
        $pdf->SetXY(110, 29);
        $pdf->Write(0, "No. $idrec", '', 0, 'R', true, 0, false, false, 0);

        $pdf->SetXY(10, 35);
        $pdf->SetFont('calibri', '', 9);

        $tbl="<table cellspacing=\"0\" cellpadding=\"2\">";
        $tbl.=" <tr style=\"height:2px;\">
                    <td width=\"100%\" colspan=\"3\" style=\"border-top:0.5px solid black;height:5px;\"></td>
                </tr>
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Telah Terima Dari</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$nama</td>
                </tr>
                <tr>
                    <td width=\"25%\" colspan=\"2\"  style=\"text-align:left;\"></td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$alamat</td>
                </tr>";
        $countItem = 0;

        if($zfrp>0)$countItem++;
        if($zfberas>0)$countItem++;
        if($zmrp>0)$countItem++;
        if($infaqrp>0)$countItem++;
        if($sodaqohrp>0)$countItem++;

        if($countItem>1){
            //untuk multi item yang di pilih
            if($zfrp>0){
                $untukbayar="Zakat Fitrah (Rp. ".number_format($zfrp).",-)";
                //$berupa="Uang senilai Rp. ".number_format($zfrp);
            }
            if($zfberas>0){
                $untukbayar="Zakat Fitrah (Beras ".number_format($zfberas,2)." liter)";
                $berupa="Beras ".number_format($zfberas,2)." liter";
            }
            if($zmrp>0){
                if($untukbayar!=""){
                    $untukbayar.=", Zakat Mal (Rp. ".number_format($zmrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($zmrp);
                }else{
                    $untukbayar="Zakat Mal (Rp. ".number_format($zmrp).")";
                    //$berupa="Uang senilai Rp. ".number_format($zmrp);
                }
            }

            if($infaqrp>0){
                if($untukbayar!=""){
                    $untukbayar.=", Infaq (Rp. ".number_format($infaqrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($infaqrp);
                }else{
                    $untukbayar="Infaq (Rp. ".number_format($infaqrp).")";
                    //$berupa="Uang senilai Rp. ".number_format($infaqrp);
                }
            }

            if($sodaqohrp>0){
                if($untukbayar!=""){
                    $untukbayar.=", Sodaqoh (Rp. ".number_format($sodaqohrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($sodaqohrp);
                }else{
                    $untukbayar="Sodaqoh (Rp. ".number_format($sodaqohrp).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($sodaqohrp);
                }
            }

            if($berupa!=""){
                $berupa.=", Uang senilai Rp. ".number_format($totalNilai,0).",-";
            }else{
                $berupa="Uang senilai Rp. ".number_format($totalNilai,0).",-";
            }

        }else{
            //hanya untuk 1 item saja yang di pilih
            if($zfrp>0){
                $untukbayar="Zakat Fitrah ";
                $berupa="Uang senilai Rp. ".number_format($zfrp).",-";
            }
            if($zfberas>0){
                $untukbayar="Zakat Fitrah";
                $berupa="Beras ".number_format($zfberas,2)." liter";
            }
            if($zmrp>0){
                $untukbayar="Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp).",-";
            }
            if($infaqrp>0){
                $untukbayar="Infaq";
                $berupa="Uang senilai Rp. ".number_format($infaqrp).",-";
            }
            if($sodaqohrp>0){
                $untukbayar="Sodaqoh";
                $berupa="Uang senilai Rp. ".number_format($sodaqohrp).",-";
            }

        }

        $tbl.="
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Untuk Pembayaran</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$untukbayar</td>
                </tr>
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Berupa</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"74%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$berupa</td>
                </tr>
                ";

        $tbl.="
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\">Jakarta, $tgl</td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\">Diserahkan oleh,</td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\">Diterima oleh,</td>
                </tr>
                 <tr>
                    <td width=\"30%\" style=\"text-align:left;font-size:8px;\">Tanda Tangan & Nama Jelas</td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;font-size:8px;\">Tanda Tangan & Nama Jelas</td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"30%\" style=\"text-align:left;\">(..............................)</td>
                    <td width=\"40%\" style=\"text-align:center;\"></td>
                    <td width=\"30%\" style=\"text-align:left;\">(..............................)</td>
                </tr>
                </table>
                ";




        $pdf->writeHTML($tbl, true, false, false, false, 'C');
        $waktuSaatIni = Date("YmdHis");
        //$serverPath = $this->config->item( 'wb_server_path' );
        $fnoutputname = "kuitansi-".$waktuSaatIni.".pdf";

        //Close and output PDF document
        $pdf->Output($fnoutputname, "I");

        //$pdf->Output('kuitti'.$ordernumber.'.pdf', 'F');
        //============================================================+
        // END OF FILE
        //============================================================+
    }

    public function printRowData2(){
        $idrec = isset($_GET["idrec"])?$_GET["idrec"]:"";
        //$idrec = base64_decode($idrec);
        $untukbayar = "";
        $berupa = "";
        $totalNilai = 0;

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $pathTCPDF = $this->config->item( 'wb_server_path' )."assets/TCPDF/";

        require_once($pathTCPDF.'examples/tcpdf_include.php');

        // create new PDF document
        $pdf = new TCPDF('P', 'mm', array('87','60'), true, 'UTF-8', false);

        // set document information
        $pdf->SetCreator('ROZI');
        $pdf->SetAuthor('MASJID JAMI AN-NUR');
        $pdf->SetTitle('Kuitansi ZIS');
        $pdf->SetSubject('Zakat Infaq Sodaqoh');
        $pdf->SetKeywords('zakat, infaq, sodaqoh');

        $pdf->setPrintHeader(false);

        // set header and footer fonts
        //$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
        $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $pdf->setPrintFooter(false);

        // set default monospaced font
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

        // remove default header/footer
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);

        // set margins
        //$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        //$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

        // set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

        // set image scale factor
        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        // set some language-dependent strings (optional)
        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }

        // set style for barcode
        $style = array(
            'border' => 0,
            'vpadding' => 'auto',
            'hpadding' => 'auto',
            'fgcolor' => array(0,0,0),
            'bgcolor' => false, //array(255,255,255)
            'module_width' => 1, // width of a single module in points
            'module_height' => 1 // height of a single module in points
        );

        // ---------------------------------------------------------

        $sql="select id, nama_pemberi, DATE_FORMAT(tgl,'%d/%m/%Y') as tgl, alamat, jml_tanggungan, zf_rupiah, zf_rupiah_trf, zf_beras, zm_rupiah, zm_rupiah_trf, infaq_rupiah, infaq_rupiah_trf, sodaqoh_rupiah, sodaqoh_rupiah_trf from m_zkt_infq_sdq where id like ?";
        $arrParamData = array($idrec);
        $rst=$conn->Execute($sql,$arrParamData);
        if($rst){
            if($rst->recordCount()>0){

                $nama = $rst->fields["nama_pemberi"];

                $tgl = $rst->fields["tgl"];
                $alamat = $rst->fields["alamat"];
                $tanggungan = $rst->fields["jml_tanggungan"];
                $zfrp = $rst->fields["zf_rupiah"];
                $zfrp_trf = $rst->fields["zf_rupiah_trf"];
                $zfberas = $rst->fields["zf_beras"];
                $infaqrp = $rst->fields["infaq_rupiah"];
                $infaqrp_trf = $rst->fields["infaq_rupiah_trf"];
                $zmrp = $rst->fields["zm_rupiah"];
                $zmrp_trf = $rst->fields["zm_rupiah_trf"];
                $sodaqohrp = $rst->fields["sodaqoh_rupiah"];
                $sodaqohrp_trf = $rst->fields["sodaqoh_rupiah_trf"];

                $totalNilai = $zfrp + $zfrp_trf + $zmrp + $zmrp_trf + $infaqrp + $infaqrp_trf + $sodaqohrp + $sodaqohrp_trf;

            }
        }


        // add a page
        $pdf->AddPage();

        $pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-annur.png", 5, 0, 10, 11, 'PNG', '', '', true, 150, '', false, false, 0, false, false, false);
        $pdf->SetFont('calibri', 'italic', 4);
        $pdf->SetXY(15, 2);
        $pdf->Write(0, "Tanda Terima", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(15, 4);
        $pdf->Write(0, "Zakat/Infaq/Sodaqoh", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(15, 6);
        $pdf->SetFont('calibri', '', 4);
        $pdf->Write(0, "PERUM ELOK/KOMP DKI", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(15, 8);
        $pdf->Write(0, "Penggilingan - Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(4, 10);
        $pdf->Write(0, "", '', 0, 'L', true, 0, false, false, 0);
        $countItem = 0;

        if($zfrp>0 || $zfrp_trf>0)$countItem++;
        if($zfberas>0)$countItem++;
        if($zmrp>0 || $zmrp_trf>0)$countItem++;
        if($infaqrp>0 || $infaqrp_trf>0)$countItem++;
        if($sodaqohrp>0 || $sodaqohrp_trf>0)$countItem++;

        if($countItem>1){
            //untuk multi item yang di pilih
            if($zfrp>0 || $zfrp_trf>0){
                $untukbayar="Zakat Fitrah (Rp. ".number_format($zfrp + $zfrp_trf).",-) untuk $tanggungan Jiwa";
                //$berupa="Uang senilai Rp. ".number_format($zfrp);
            }
            if($zfberas>0){
                $untukbayar="Zakat Fitrah (Beras ".number_format($zfberas,2)." liter) untuk $tanggungan Jiwa";
                $berupa="Beras ".number_format($zfberas,2)." liter";
            }


            if($zmrp>0 || $zmrp_trf>0){

                if($untukbayar!=""){
                    $untukbayar.=", Zakat Mal (Rp. ".number_format($zmrp + $zmrp_trf).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($zmrp);
                }else{
                    $untukbayar="Zakat Mal (Rp. ".number_format($zmrp + $zmrp_trf).")";
                    //$berupa="Uang senilai Rp. ".number_format($zmrp);
                }
            }

            if($infaqrp>0 || $infaqrp_trf>0){
                if($untukbayar!=""){
                    $untukbayar.=", Infaq (Rp. ".number_format($infaqrp + $infaqrp_trf).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($infaqrp);
                }else{
                    $untukbayar="Infaq (Rp. ".number_format($infaqrp + $infaqrp_trf).")";
                    //$berupa="Uang senilai Rp. ".number_format($infaqrp);
                }
            }

            if($sodaqohrp>0 || $sodaqohrp_trf>0){
                if($untukbayar!=""){
                    $untukbayar.=", Sodaqoh (Rp. ".number_format($sodaqohrp + $sodaqohrp_trf).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($sodaqohrp);
                }else{
                    $untukbayar="Sodaqoh (Rp. ".number_format($sodaqohrp + $sodaqohrp_trf).",-)";
                    //$berupa="Uang senilai Rp. ".number_format($sodaqohrp);
                }
            }

            if($berupa!=""){
                $berupa.=", Uang senilai Rp. ".number_format($totalNilai,0).",-";
            }else{
                $berupa="Uang senilai Rp. ".number_format($totalNilai,0).",-";
            }

        }else{
            //hanya untuk 1 item saja yang di pilih
            if($zfrp>0 || $zfrp_trf>0){
                $untukbayar="Zakat Fitrah untuk $tanggungan Jiwa";
                $berupa="Uang senilai Rp. ".number_format($zfrp + $zfrp_trf).",-";
            }
            if($zfberas>0){
                $untukbayar="Zakat Fitrah untuk $tanggungan Jiwa";
                $berupa="Beras ".number_format($zfberas,2)." liter";
            }
            if($zmrp>0 || $zmrp_trf>0){
                $untukbayar="Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp + $zmrp_trf).",-";
            }
            if($infaqrp>0 || $infaqrp_trf>0){
                $untukbayar="Infaq";
                $berupa="Uang senilai Rp. ".number_format($infaqrp +  $infaqrp_trf).",-";
            }
            if($sodaqohrp>0 || $sodaqohrp_trf>0){
                $untukbayar="Sodaqoh";
                $berupa="Uang senilai Rp. ".number_format($sodaqohrp + $sodaqohrp_trf).",-";
            }

        }
        $pdf->SetFont('calibri', '', 6);
        $pdf->SetXY(5, 10);
        $tbl="<table width=\"100%\">";
        $tbl.=" <tr style=\"height:2px;\">
                    <td width=\"100%\" colspan=\"3\" style=\"border-top:0.5px solid black;height:5px;\"></td>
                </tr>
                <tr>
                    <td height=\"20\" width=\"37%\" style=\"text-align:left;border-bottom:0.3px dotted black;font-size:7px;\">Telah Terima Dari :</td> 
                <td width=\"63%\" style=\"border-bottom:0.3px dotted black;text-align:right;font-size:7px;\">$nama</td>
                    
                </tr>
                <tr>
                    <td height=\"20\" width=\"37%\" style=\"text-align:left;border-bottom:0.3px dotted black;font-size:7px;\">Alamat :</td> 
                <td width=\"63%\" style=\"border-bottom:0.3px dotted black;text-align:right;font-size:7px;\">$alamat</td>
                    
                </tr>
                
                <tr>
                    <td  height=\"20\" width=\"37%\" style=\"text-align:left;border-bottom:0.3px dotted black;font-size:7px;\">Untuk Pembayaran :</td>
                    <td width=\"63%\" style=\"border-bottom:0.3px dotted black;text-align:right;font-size:7px;\">$untukbayar</td>
                </tr>
                <tr>
                    <td  height=\"20\" width=\"37%\" style=\"text-align:left;border-bottom:0.3px dotted black;font-size:7px;\">Berupa :</td>
                    <td width=\"63%\" style=\"border-bottom:0.3px dotted black;text-align:right;font-size:7px;\">$berupa</td>
                </tr>
                ";

        $tbl.="</table>";
        /*$tbl.="<table width=\"100%;\">";
        $tbl.="<tr>
                    <td width=\"45%\"></td>
                    <td width=\"10%\"></td>
                    <td width=\"45%\"></td>
               </tr>
                <tr>
                    <td width=\"100%\" colspan=\"3\" style=\"text-align:right;font-size:7px;\">Jakarta, $tgl</td>
               </tr>
        ";
        $tbl.="<tr>
                    <td width=\"45%\" style=\"text-align:center;font-size:7px;\">Diserahkan</td>
                    <td width=\"10%\"></td>
                    <td width=\"45%\" style=\"text-align:center;font-size:7px;\">Diterima</td>
               </tr>
        ";
        $tbl.="<tr>
                    <td width=\"45%\"></td>
                    <td width=\"10%\"></td>
                    <td width=\"45%\"></td>
               </tr>
              <tr>
                    <td width=\"45%\"></td>
                    <td width=\"10%\"></td>
                    <td width=\"45%\"></td>
               </tr>
               <tr>
                    <td width=\"45%\"></td>
                    <td width=\"10%\"></td>
                    <td width=\"45%\"></td>
               </tr>
        ";
        $tbl.="<tr>
                    <td width=\"45%\">(............)</td>
                    <td width=\"10%\"></td>
                    <td width=\"45%\">(............)</td>
               </tr>
        ";
        $tbl.="</table>";*/

        $pdf->writeHTML($tbl, true, false, false, false, 'C');

        $pdf->SetFont('calibri', 'italic', 5);
        $pdf->SetXY(5, 39);
        $pdf->Write(0, "Jakarta, $tgl", '', 0, 'C', true, 0, false, false, 0);
        // QRCODE,H : QR-CODE Best error correction
        $pdf->write2DBarcode('https://annur.aplikasi-masjid.com/api/CheckCode?id='.$idrec, 'QRCODE,H', 22, 41, 12, 12, $style, 'N');

        $pdf->SetXY(5, 53);
        $pdf->Write(0, "Tanda terima ini diterbitkan oleh sistem dengan kode QR, sehingga sah tanpa tandatangan atau stamp. Silahkan scan kode QR. Terima Kasih", '', 0, 'C', true, 0, false, false, 0);
// output the HTML content
        //$pdf->writeHTML($html, true, 0, true, 0);
        /*
        $pdf->SetXY(33, 17);
        $pdf->Write(0, "Jl.  - Penggilingan - Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetXY(33, 9);
        //$pdf->Write(0, "Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(30, 21);
        $pdf->Write(0, 'T. +62 811 1091 777', '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetFont('calibri', '', 10);
        $pdf->SetXY(30, 25);
        $pdf->Write(0, 'W. ', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(30, 29);
        $pdf->Write(0, 'E. ', '', 0, 'L', true, 0, false, false, 0);

        // QRCODE,H : QR-CODE Best error correction
        $pdf->write2DBarcode('https://annur.aplikasi-masjid.com/api/CheckCode?id='.$idrec, 'QRCODE,H', 177, 16, 14, 14, $style, 'N');

        $pdf->SetXY(110, 13);
        $pdf->Write(0, 'TANDA TERIMA', '', 0, 'R', true, 0, false, false, 0);
        $pdf->SetXY(110, 29);
        $pdf->Write(0, "No. $idrec", '', 0, 'R', true, 0, false, false, 0);
        */

        //$pdf->writeHTML($tbl, true, false, false, false, 'C');
        $waktuSaatIni = Date("YmdHis");
        //$serverPath = $this->config->item( 'wb_server_path' );
        $fnoutputname = "kuitansi-".$waktuSaatIni.".pdf";

        //Close and output PDF document
        $pdf->Output($fnoutputname, "I");

        //$pdf->Output('kuitti'.$ordernumber.'.pdf', 'F');
        //============================================================+
        // END OF FILE
        //============================================================+
    }

}
