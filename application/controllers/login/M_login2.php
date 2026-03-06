<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class M_login2 extends CI_Controller {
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

        $this->contentManagement();

    }

    public function contentManagement(){
        //$params["grid"] = $this->initGrid();
        $params["title"] = "";
        $params["tgl1"] = isset($_GET["tgl1"])?$_GET["tgl1"]:date('d/m/Y', strtotime(' -30 day'));;
        $params["tgl2"] = isset($_GET["tgl2"])?$_GET["tgl2"]:Date("d/m/Y");

        $this->render_view('mesjid/zis/v_m_zis_list', $params);
    }

    public function logout(){
        foreach ($_SESSION as $key => $value) {
            unset($_SESSION[$key]);
        }
        redirect('','refresh');
    }

    public function chgPasswd(){


        $params["title"] = "Ganti Password";
        $params["dmlmode"] = "UPDATE";
        $params["TglDok"] = Date("d/m/Y");
        $params["nama"] = $this->session->userdata('nama');
        $idrec = $this->session->userdata('user_id');

        if($idrec!=""){
            $params["ID"] = $idrec;
            $this->render_view('login/v_m_chgpasswd', $params);

        }
    }

    public function UpdatePasswd()
    {
        $this->load->library('session');
        $this->load->helper(array('form','url','download'));
        $id = isset($_POST["iID"])?$_POST["iID"]:"";
        $oldPasswd = isset($_POST["ioldpasswd"])?$_POST["ioldpasswd"]:"";
        $newPasswd = isset($_POST["inewpasswd"])?$_POST["inewpasswd"]:"";
        $newPasswd2 = isset($_POST["inewpasswd2"])?$_POST["inewpasswd2"]:"";

        if($id!=="" ){
            $this->load->library('AdodbConnMySQL');
            $conn = $this->adodbconnmysql->getMySQLConn("HR");
            $this->load->helper('erp_wb_helper');

            $conn->SetFetchMode(ADODB_FETCH_ASSOC);
            $sql="select passwd from m_users where user_id like ?";
            $arrBindParam = array($id);
            $rst = $conn->Execute($sql,$arrBindParam);
            if($rst){
                if($rst->recordCount()>0){
                    if($rst->fields["passwd"]==$oldPasswd){
                       if($oldPasswd!=$newPasswd){
                           $sql2="Update m_users set passwd=? where user_id like ?";
                           $arrBindParam2 = array($newPasswd, $id);
                           $rst2=$conn->Execute($sql2, $arrBindParam2);
                           if($rst){
                               $status="OK";
                               $errMsg="GANTI PASSWORD BERHASIL!!!";
                           }else{
                               $status="ERROR";
                               $errMsg="GANTI PASSWORD GAGAL!!!";
                           }
                       }else{
                           $status="ERROR";
                           $errMsg="PASSWORD BARU TIDAK BOLEH SAMA DENGAN PASSWORD LAMA!!!";
                       }
                    }else{
                        $status="ERROR";
                        $errMsg="PASSWORD LAMA SALAH!!!";
                    }
                }
            }
        }

        $data = array(
            'Status' => $status,
            'ErrorMsg'=>$errMsg
        );
        print_r(json_encode($data,JSON_PRETTY_PRINT));

        //echo "........";
    }

    public function tesLogin(){
	    $status = "OK";
        $data = array(
            'Status' => $status
        );
        print_r(json_encode($data,JSON_PRETTY_PRINT));
	}
}
