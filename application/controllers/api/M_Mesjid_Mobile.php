<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class M_Mesjid_Mobile extends CI_Controller {
	/**
	 * Copyright
	 * 
	 * Februari 2018
	 */

	
	public function __construct(){
        parent::__construct();
		
        date_default_timezone_set('Asia/Jakarta');
        $this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
		$this->load->helper(array('form','url','download'));

		/*
		$userid = ($this->session->userdata('user_id')!==null)?$this->session->userdata('user_id'):"";
		if($userid==""){
			redirect('login/M_login');
		}
		*/
        
    }
	
    public function render_view($content = "main", $params = array()){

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

    }

    public function getGridData(){
		$errMsg = "";$recPerPage = 20;$currPage = 1;$where = "";
        $totalZFRP = 0; $totalZFBERAS = 0; $totalZMRP = 0; $totalINFAQRP = 0; $totalSODAQOHRP = 0;
	    $totalAll = 0;

	    $ifldorderby = "name asc";
	    $tgl1 = isset($_GET["tgl1"])?$_GET["tgl1"]:date('d/m/Y', strtotime(' -900 day'));
	    $tgl2 = isset($_GET["tgl2"])?$_GET["tgl2"]:date("d/m/Y");
		if(isset($_GET["pagenum"]))$currPage = intval($_GET["pagenum"])+1;
		if(isset($_GET["pagesize"]))$recPerPage = intval($_GET["pagesize"]);
	    if(isset($_GET["ifldorderby"]))$ifldorderby = $_GET["ifldorderby"];
	    
	    $this->load->library('AdodbConnMySQL');
	    $conn = $this->adodbconnmysql->getMySQLConn("HR");
	    $this->load->helper('erp_wb_helper');
	
	    $conn->SetFetchMode(ADODB_FETCH_ASSOC);
		
		//if(isset($_GET["filterscount"]))$where = genJQWFilterSQL($this->initGrid()) ;
		//$query="select a.id, a.nama_pemberi, a.alamat, a.tgl, a.jns_trx, a.jml_tanggungan, a.zf_rupiah, a.zf_beras, a.zm_rupiah, a.infaq_rupiah, a.sodaqoh_rupiah from m_zkt_infq_sdq a where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') order by a.id desc";
        $query="select a.id, a.nama_pemberi, a.alamat, a.tgl, a.jns_trx, a.jml_tanggungan, a.zf_rupiah, a.zf_beras, a.zm_rupiah, a.infaq_rupiah, a.sodaqoh_rupiah from m_zkt_infq_sdq a where a.is_deleted='0' and a.tgl between str_to_date(?,'%d/%m/%Y') AND str_to_date(?,'%d/%m/%Y') order by a.id desc";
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

                    //$arrData[] = array('',$id,$nama,$alamat, $tgl, $jnstrx, $tanggungan, $zfrp, $zfberas, $zmrp, $infaqrp, $sodaqohrp,$idbase64enc);
                    $arrData[] = array(
                        "id"=>$id,
                        "nama"=>$nama,
                        "alamat"=>$alamat,
                        "tgl"=>$tgl,
                        "jnstrx"=>$jnstrx,
                        "tanggungan"=>$tanggungan,
                        "zfrp"=>$zfrp,
                        "zfberas"=>$zfberas,
                        "zmrp"=>$zmrp,
                        "infaqrp"=>$infaqrp,
                        "sodaqohrp"=>$sodaqohrp
                    );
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
            'data' => $arrData
        );
        header('Content-Type: application/json');
        print_r(json_encode($data,JSON_PRETTY_PRINT));


    }



}
