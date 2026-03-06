<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class M_Mustahik extends CI_Controller {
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
        $this->load->view('shared/header',$params);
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

		$this->render_view('mesjid/zis/v_m_mustahik_list', $params);
    }

	
    public function getGridData(){
		$errMsg = "";$recPerPage = 20;$currPage = 1;$where = "";

		if(isset($_GET["pagenum"]))$currPage = intval($_GET["pagenum"])+1;
		if(isset($_GET["pagesize"]))$recPerPage = intval($_GET["pagesize"]);
	    if(isset($_GET["ifldorderby"]))$ifldorderby = $_GET["ifldorderby"];
	    
	    $this->load->library('AdodbConnMySQL');
	    $conn = $this->adodbconnmysql->getMySQLConn("HR");
	    $this->load->helper('erp_wb_helper');
	
	    $conn->SetFetchMode(ADODB_FETCH_ASSOC);

		$query="select a.id, a.no_kk, a.nama, a.alamat from db_masjid.m_mustahik a where a.is_deleted='0' and id_masjid like '".$this->config->item('id_masjid')."' order by a.id desc";
		$arrParamData=array();
	    $rst=$conn->PageExecute($query, $recPerPage,$currPage, $arrParamData);
		if($rst)
		{
			$total_rows = $this->adodbconnmysql->gettotalrec($conn,$query, $arrParamData);
			if($rst->recordCount()>0){
				$i=0;
				while(!$rst->EOF)
				{
                    $id=$rst->fields["id"];
                    $idbase64enc = base64_encode($id);

                    $nokk=$rst->fields["no_kk"];
                    $nama=$rst->fields["nama"];
                    $alamat=$rst->fields["alamat"];

                    $arrData[] = array('',$id,$nokk, $nama,$alamat, $idbase64enc);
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

        print_r(json_encode($data,JSON_PRETTY_PRINT));


    }


    public function saveData(){
		$errMsg = "";
		$status = "";
		$dmlmode = $_POST['idmlmode'];
		$id = $_POST['iID'];
        $nokk = $_POST['inokk'];
		$nama = $_POST['inama'];
		$alamat = $_POST['ialamat'];

        $userid = $this->session->userdata("user_id");
        $lastIdNum = "";

		$this->load->library('AdodbConnMySQL');
		$conn = $this->adodbconnmysql->getMySQLConn("HR");
		$this->load->helper('erp_wb_helper');
		$conn->SetFetchMode(ADODB_FETCH_ASSOC);

		if($dmlmode=="INSERT"){
		    $sql="select COALESCE(max(id),0) as jml from db_masjid.m_mustahik where id like '".Date("Y")."%'";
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
			$query="Insert into db_masjid.m_mustahik (id, no_kk, nama, alamat,  created_by, created_date, id_masjid, is_deleted) values (?,?,?,?,?, NOW(), ?,'0')";
			$arrParamData=array($lastIdNum,$nokk, $nama,$alamat,  $userid, $this->config->item('id_masjid'));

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
			$query="Update db_masjid.m_mustahik set no_kk = ?, nama = ? , alamat = ?, last_update_by=?, last_update_date=NOW() Where id = ? ";
			$arrParamData=array($nokk, $nama,$alamat,  $userid,$id);
			$rst=$conn->Execute($query, $arrParamData);
			if($rst){
				$status = "OK";
			}else{
			    $status = "ERROR";
			    $errMsg = $conn->ErrorMsg();
            }
		}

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
        $query="update db_masjid.m_mustahik set is_deleted='1', deleted_by=?, deleted_date=NOW() where id=?";
		$arrParamData=array($userid, $id);
		$rst=$conn->Execute($query, $arrParamData);
		if($rst){
			$status = "OK";
		}else{
            $status = "ERROR";
            $errMsg = $conn->ErrorMsg();
        }

        redirect("/mesjid/M_Mustahik","refresh");

	}

    public function addNewData(){
        $params["title"] = "Tambah Data";
        $params["dmlmode"] = "INSERT";
        //$params["TglDok"] = Date("d/m/Y");
        $DATA["tgl"] = Date("d/m/Y");

        $params["DATA"]=$DATA;
        $this->render_view('mesjid/zis/v_m_mustahik_inputform', $params);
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
            $sql="select id, no_kk, nama, alamat, DATE_FORMAT(tgl,'%d/%m/%Y') as tgl from db_masjid.m_mustahik  where id like ? ";
            $arrParamData=array($idrec);
            $rst=$conn->Execute($sql, $arrParamData);
            if($rst){

                if($rst->recordCount()>0){
                    foreach($rst->fields as $key=>$value){
                        $params["DATA"][$key]=$value;
                    }

                    $this->render_view('mesjid/zis/v_m_mustahik_inputform', $params);
                }
            }else{
                $status = "ERROR";
                $errMsg = $conn->ErrorMsg();
                echo $errMsg;
            }

        }


    }


}
