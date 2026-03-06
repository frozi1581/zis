<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class CheckCode extends CI_Controller {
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

        
    }
	
    public function render_view($content = "main", $params = array()){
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
        $idrec = isset($_GET['id']) ? $_GET['id'] : "";
        if($idrec!=""){
            $params["ID"] = $idrec;
            $this->load->library('AdodbConnMySQL');
            $conn = $this->adodbconnmysql->getMySQLConn("HR");
            $this->load->helper('erp_wb_helper');
            $conn->SetFetchMode(ADODB_FETCH_ASSOC);
            $sql="select id, nama_pemberi, alamat, tgl, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah, created_date from m_zkt_infq_sdq  where id like ? ";
            $arrParamData=array($idrec);
            $rst=$conn->Execute($sql, $arrParamData);
            if($rst){

                if($rst->recordCount()>0){
                    echo "<p>";
                    echo "Nama : ".$rst->fields["nama_pemberi"]."<br/>";
                    echo "Alamat : ".$rst->fields["alamat"]."<br/>";
                    echo "Diverifikasi pada : ".$rst->fields["created_date"]."<br/>";
                    echo "</p>";

                }
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
                echo $errMsg;
            }

        }
		
    }

    public function contentManagement(){
	    //$params["grid"] = $this->initGrid();
        $params["title"] = "";
        $params["tgl1"] = isset($_GET["tgl1"])?$_GET["tgl1"]:date('d/m/Y', strtotime(' -30 day'));;
        $params["tgl2"] = isset($_GET["tgl2"])?$_GET["tgl2"]:Date("d/m/Y");

		$this->render_view('mesjid/zis/v_m_zis_list', $params);
    }

	
    public function getGridData(){
		$errMsg = "";$recPerPage = 20;$currPage = 1;$where = "";
        $totalZFRP = 0; $totalZFBERAS = 0; $totalZMRP = 0; $totalINFAQRP = 0; $totalSODAQOHRP = 0;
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
		$query="select a.id, a.nama_pemberi, a.alamat, a.tgl, a.jml_tanggungan, a.zf_rupiah, a.zf_beras, a.zm_rupiah, a.infaq_rupiah, a.sodaqoh_rupiah from m_zkt_infq_sdq a where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y')";
		$arrParamData=array($tgl1, $tgl2);
		//$rst=$conn->PageExecute($query,$recPerPage,$currPage,$arrParamData);
	    $rst=$conn->PageExecute($query, $recPerPage,$currPage, $arrParamData);
		if($rst)
		{
			$total_rows = $this->adodbconnmysql->gettotalrec($conn,$query, $arrParamData);
			
			$query2="select sum(a.zf_rupiah) as zf_rupiah, sum(a.zf_beras) as zf_beras, sum(a.zm_rupiah) as zm_rupiah, sum(a.infaq_rupiah) as infaq_rupiah, sum(a.sodaqoh_rupiah) as sodaqoh_rupiah from m_zkt_infq_sdq a  where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') ";
            $arrParamData=array($tgl1, $tgl2);
			$rst2 = $conn->Execute($query2,$arrParamData);
			if($rst2){
				$totalZFRP = $rst2->fields["zf_rupiah"];
                $totalZFBERAS = $rst2->fields["zf_beras"];
                $totalZMRP = $rst2->fields["zm_rupiah"];
                $totalINFAQRP = $rst2->fields["infaq_rupiah"];
                $totalSODAQOHRP = $rst2->fields["sodaqoh_rupiah"];
                $totalAll = $totalZFRP + $totalZMRP + $totalINFAQRP + $totalSODAQOHRP;
			}
			
			if($rst->recordCount()>0){
				$i=0;
				while(!$rst->EOF)
				{
                    $id=$rst->fields["id"];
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


                    $arrData[] = array('',$id,$nama,$alamat, $tgl, $tanggungan, $zfrp, $zfberas, $zmrp, $infaqrp, $sodaqohrp);
					$rst->moveNext();
					$i++;
				}
				
			}else{
				$total_rows = 0;
				$arrData[] = array('','','Data Tidak Ditemukan....','','','','','','','','');
			}
		}else{
			$total_rows = 0;
            $arrData[] = array('','','Data Tidak Ditemukan....','','','','','','','','');
		
			$errMsg = $conn->ErrorMsg();
		}

        $data = array(
            'data' => $arrData,
            'total' => array(number_format($totalZFRP,0), number_format($totalZMRP,0), number_format($totalINFAQRP,0), number_format($totalSODAQOHRP,0), number_format($totalSODAQOHRP,0), number_format($totalAll,0) )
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
		$zfrp = $_POST['izfrp'];
        $zfberas = $_POST['izfberas'];
        $zmrp = $_POST['izmrp'];
        $infaqrp = $_POST['iinfaqrp'];
        $sodaqohrp = $_POST['isodaqoh'];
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
			$query="Insert into m_zkt_infq_sdq (id, nama_pemberi, alamat, tgl, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah,created_by, created_date) values (?,?,?,?,?,?,?,?,?,?,?, NOW())";
			$arrParamData=array($lastIdNum,$nama,$alamat, $otanggal, $tanggungan, $zfrp, $zfberas, $zmrp, $infaqrp, $sodaqohrp, $userid);

			$rst=$conn->Execute($query, $arrParamData);
			if($rst){
				$status = "OK";
			}else{
			    $status = "ERROR";
			    $errMsg = $conn->ErrorMsg();
            }
		}else{
			$query="Update m_zkt_infq_sdq set nama = ? , alamat = ?, tgl = ?, jml_tanggungan = ?, zf_rupiah = ?, zf_beras = ?, zm_rupiah = ?, infaq_rupiah = ?, sodaqoh_rupiah = ?, last_update_by = ?, last_update_date=NOW() Where id = ? ";
			$arrParamData=array($nama,$alamat, $otanggal, $tanggungan, $zfrp, $zfberas, $zmrp, $infaqrp, $sodaqohrp, $userid, $id);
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
	
	public function getDataDetail(){
		$nip="";$nama="";$uk="";$lbrwika=0;$lbrwton=0;$lbrwege=0;$lbrwr=0;
		$errMsg = "";
		$status = "";
		$id = $_POST['iID'];
		
		$this->load->library('AdodbConnMySQL');
		$conn = $this->adodbconnmysql->getMySQLConn("HR");
		$this->load->helper('erp_wb_helper');
		$conn->SetFetchMode(ADODB_FETCH_ASSOC);
		$query="select a.nip as ID, a.nip, a.nama, a.unit_kerja,  COALESCE (b.lbr_wika,0) as lbr_wika, COALESCE (b.lbr_wton,0) as lbr_wton, COALESCE (b.lbr_wege,0) as lbr_wege, COALESCE (b.lbr_wr,0) as lbr_wr, COALESCE (b.lbr_wikon,0) as lbr_wikon
				from m_anggota a
				left join v_kepemilikan b on a.nip=b.nip
				where a.nip like ? ";
		$arrParamData=array($id);
		$rst=$conn->Execute($query, $arrParamData);
		if($rst){
			if($rst->recordCount()>0){
				$nip=$id;
				$nama=$rst->fields["nama"];
				$uk = $rst->fields["unit_kerja"];
				$lbrsaham[0]=$rst->fields["lbr_wika"];
				$lbrsaham[1]=$rst->fields["lbr_wton"];
				$lbrsaham[2]=$rst->fields["lbr_wege"];
				$lbrsaham[3]=$rst->fields["lbr_wr"];
				$lbrsaham[4]=$rst->fields["lbr_wikon"];
				$status="OK";
			}
		}
		$data = array(
			'nip'=>$nip,
			'nama'=>$nama,
			'uk'=>$uk,
			'lbrsaham'=>$lbrsaham,
			'Status' => $status,
			'ErrorMsg'=>$errMsg
		);
		print_r(json_encode($data,JSON_PRETTY_PRINT));
		
	}
	
	public function validatorFld(){
		$errMsg = "";
		$status = "";
		$iType = $_POST['iType'];
		$nip = $_POST['inip'];
		$messageReturn = "";
		
		$this->load->library('AdodbConnMySQL');
		$conn = $this->adodbconnmysql->getMySQLConn("HR");
		$this->load->helper('erp_wb_helper');
		$conn->SetFetchMode(ADODB_FETCH_ASSOC);
		
		switch($iType){
			case "nip":
				$messageReturn = "NIP NOT available!!!";
				$query="select nip, nama, unit_kerja from m_anggota where nip like ? ";
				$arrParamData=array($nip);
				$rst=$conn->Execute($query, $arrParamData);
				if($rst){
					if($rst->recordCount()>0){
						$messageReturn = "NIP Sudah digunakan oleh ".$rst->fields["nama"]." , pada unit kerja ".$rst->fields["unit_kerja"]."!!!";
						$status = "NOTOK";
					}else{
						$messageReturn = "";
						$status = "OK";
					}
				}
				
				break;
		}
		
		$data = array(
			'Status' => $status,
			'Message' => $messageReturn,
			'ErrorMsg'=>$errMsg
		);
		print_r(json_encode($data,JSON_PRETTY_PRINT));
		
	}

	public function printData(){
		$tgl1 = isset($_GET["tgl1"])?$_GET["tgl1"]:Date("d/m/Y");
        $tgl2 = isset($_GET["tgl2"])?$_GET["tgl2"]:Date("d/m/Y");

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
		$pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-arrayyan.jpg", 15, 18, 18, 20, 'JPG', '', '', true, 150, '', false, false, 0, false, false, false);
		$pdf->Write(0, 'LAPORAN ZAKAT/INFAQ/SODAQOH', '', 0, 'C', true, 0, false, false, 0);
		$pdf->Write(0, "MASJID AR-RAYYAN TAMAN PULO INDAH", '', 0, 'C', true, 0, false, false, 0);
        $pdf->SetFont('calibri', '', 10);
        $pdf->Write(0, "Periode : $tgl1 s/d $tgl2", '', 0, 'C', true, 0, false, false, 0);

        $attrHdr1="background-color:#cfcfc4;border:1px solid #000000;";
        $attrHdr2="background-color:#e5e5e5;border:1px solid #000000;";
        $attrHdr3="background-color:#cfcfc4;border:1px solid #000000;";

        $tbl = "<br/><br/>
		<table cellspacing=\"0\" cellpadding=\"2\">
			<thead>
				<tr style=\"text-align:center;font-weight:bold;\">
					<th rowspan=\"2\" style=\"width:5%;$attrHdr1\">NO</th>
					<th rowspan=\"2\" style=\"width:20%;$attrHdr1\">NAMA</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">ALAMAT</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">TANGGAL</th>
					<th colspan=\"3\" style=\"width:25%;$attrHdr1\">ZAKAT FITRAH</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">ZAKAT MAL</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">INFAQ</th>
					<th rowspan=\"2\" style=\"width:10%;$attrHdr1\">SODAQOH</th>
				</tr>
				<tr style=\"text-align:center;font-weight:bold;vertical-align: middle;\">
					<th style=\"width:5%;$attrHdr1\">Orang</th>
					<th style=\"width:10%;$attrHdr1\">Rp.</th>
					<th style=\"width:10%;$attrHdr1\">Kg.</th>
				</tr>
			</thead>
			<tbody>";

        for($i=1;$i<100;$i++){
            $tbl.= "
				<tr>
					<td style=\"width:5%;border:1px solid #000000;\">$i</td>
					<td style=\"width:20%;border:1px solid #000000;\"></td>
					<td style=\"width:10%;border:1px solid #000000;\"></td>
					<td style=\"width:10%;border:1px solid #000000;\"></td>
					<td style=\"width:5%;border:1px solid #000000;\"></td>
					<td style=\"width:10%;border:1px solid #000000;\"></td>
					<td style=\"width:10%;border:1px solid #000000;\"></td>
					<td style=\"width:10%;border:1px solid #000000;\"> </td>
					<td style=\"width:10%;border:1px solid #000000;\"></td>
					<td style=\"width:10%;border:1px solid #000000;\"></td>
				</tr>
			";
        }
        $tbl .= "</tbody></table>";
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
            $sql="select id, nama_pemberi, alamat, tgl, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah from m_zkt_infq_sdq  where id like ? ";
            $arrParamData=array($idrec);
            $rst=$conn->Execute($sql, $arrParamData);
            if($rst){

                if($rst->recordCount()>0){
                    foreach($rst->fields as $key=>$value){
                        $params["DATA"][$key]=$value;
                    }

                    $this->render_view('mesjid/zis/v_m_zis_inputform', $params);
                }
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
                echo $errMsg;
            }

        }


    }

    public function printRowData(){
        $idrec = isset($_GET["idrec"])?$_GET["idrec"]:"";

        $this->load->library('AdodbConnMySQL');
        $conn = $this->adodbconnmysql->getMySQLConn("HR");
        $conn->SetFetchMode(ADODB_FETCH_ASSOC);

        $pathTCPDF = $this->config->item( 'wb_server_path' )."assets/TCPDF/";

        require_once($pathTCPDF.'examples/tcpdf_include.php');

        // create new PDF document
        $pdf = new TCPDF('L', 'mm', 'C5', true, 'UTF-8', false);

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

        $sql="select id, nama_pemberi, tgl, alamat, jml_tanggungan, zf_rupiah, zf_beras, zm_rupiah, infaq_rupiah, sodaqoh_rupiah from m_zkt_infq_sdq where id like ?";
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

            }
        }

        // add a page
        $pdf->AddPage();
        $pdf->SetFont('calibri', '', 8);
        $pdf->Image($this->config->item( 'wb_server_path' )."assets/images/logo-arrayyan.jpg", 15, 18, 18, 20, 'JPG', '', '', true, 150, '', false, false, 0, false, false, false);
        $pdf->SetXY(50, 20);
        $pdf->Write(0, 'A. Komplek Taman Pulo Indah', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(53, 23);
        $pdf->Write(0, "Jl. Qurma Raya Blok Q2 - Penggilingan", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(53, 26);
        $pdf->Write(0, "Jakarta Timur", '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(50, 29);
        $pdf->Write(0, 'T. +62 811 1091 777', '', 0, 'L', true, 0, false, false, 0);
        //$pdf->SetFont('calibri', '', 10);
        $pdf->SetXY(50, 32);
        $pdf->Write(0, 'W. www.masjid-arrayyan.com', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(50, 35);
        $pdf->Write(0, 'E. info@masjid-arrayyan.com', '', 0, 'L', true, 0, false, false, 0);

        // QRCODE,H : QR-CODE Best error correction
        $pdf->write2DBarcode('http://arrayan.aplikasi-masjid.com/api/CheckCode?id='.$idrec, 'QRCODE,H', 110, 18, 25, 25, $style, 'N');

        $pdf->SetXY(150, 20);
        $pdf->Write(0, 'TANDA TERIMA', '', 0, 'L', true, 0, false, false, 0);
        $pdf->SetXY(150, 35);
        $pdf->Write(0, "No. $idrec", '', 0, 'L', true, 0, false, false, 0);

        $pdf->SetXY(50, 45);
        $tbl="<table cellspacing=\"0\" cellpadding=\"2\">";
        $tbl.=" <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Telah Terima Dari</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"50%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$nama</td>
                </tr>
                <tr>
                    <td colspan=\"2\" width=\"25%\" style=\"text-align:left;\"></td>
                    <td width=\"50%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$alamat</td>
                </tr>";
        if($zfrp>0){
            $untukbayar="Zakat Fitrah";
            $berupa="Uang senilai Rp. ".number_format($zfrp);
        }
        if($zfberas>0){
            $untukbayar="Zakat Fitrah";
            $berupa="Beras ".number_format($zfberas)." liter";
        }
        if($zmrp>0){
            if($untukbayar!=""){
                $untukbayar.=", Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp);
            }else{
                $untukbayar.="Zakat Mal";
                $berupa="Uang senilai Rp. ".number_format($zmrp);
            }
        }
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
        $tbl.="
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Untuk Pembayaran</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"50%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$untukbayar</td>
                </tr>";

        $tbl.="
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\">Berupa</td>
                    <td width=\"5%\" style=\"text-align:center;\">:</td>
                    <td width=\"50%\" style=\"border-bottom:0.5px solid black;text-align:left;\">$berupa</td>
                </tr>
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\"></td>
                    <td width=\"5%\" style=\"text-align:center;\"></td>
                    <td width=\"50%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"20%\" style=\"text-align:left;\"></td>
                    <td width=\"5%\" style=\"text-align:center;\"></td>
                    <td width=\"50%\" style=\"text-align:left;\"></td>
                </tr>
                <tr>
                    <td width=\"25%\" style=\"text-align:center;\">Diserahkan oleh,</td>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"25%\" style=\"text-align:center;\">Diterima oleh,</td>
                </tr>
                 <tr>
                    <td width=\"25%\" style=\"text-align:center;\">Tanda Tangan & Nama Jelas,</td>
                    <td width=\"30%\" style=\"text-align:center;\"></td>
                    <td width=\"25%\" style=\"text-align:center;\">Tanda Tangan & Nama Jelas</td>
                </tr>
                </table>
                ";




        $pdf->writeHTML($tbl, true, false, false, false, 'C');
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
}
