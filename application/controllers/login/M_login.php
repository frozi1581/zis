<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class M_login extends CI_Controller {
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
        
    }
	
    public function render_view($content = "main", $params = array()){
		$this->load->view($content,$params);
    }
    public function errorPage($value='')
    {
        $this->render_view('error');
    }

    public function index()
	{
		$this->load->library('session');
		$this->load->helper(array('form','url','download'));
		$username = isset($_POST["username"])?$_POST["username"]:"";
		$passwd = isset($_POST["pass"])?$_POST["pass"]:"";
		
		if($username!=="" && $passwd!=""){
			$this->load->library('AdodbConnMySQL');
			$conn = $this->adodbconnmysql->getMySQLConn("HR");
			$this->load->helper('erp_wb_helper');
			
			$conn->SetFetchMode(ADODB_FETCH_ASSOC);
			$sql="select user_id, passwd, nama, group_id, group_name from m_users where user_id like ? and is_active='Y'";
			$arrBindParam = array($username);
			$rst = $conn->Execute($sql,$arrBindParam);
			if($rst){
				if($rst->recordCount()>0){
					if($rst->fields["passwd"]==$passwd){
					    $nama = $rst->fields["nama"];
					    $groupid = $rst->fields["group_id"];
					    $groupname = $rst->fields["group_name"];

						$this->session->set_userdata('user_id', $username);
                        $this->session->set_userdata('nama', $nama);
                        $this->session->set_userdata('groupid', $groupid);
                        $this->session->set_userdata('groupname', $groupname);

						redirect('mesjid/M_ZIS');
					}
				}
			}
		}
        $this->contentManagement();

        //echo "........";
    }
    

    public function contentManagement(){
		$params="";
		$this->render_view('login/v_login', $params);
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
            $this->load->view('shared/header2',$params);
            $this->load->view('shared/sidebar',$params);
           // $this->load->view($content,$params);
            $this->load->view('shared/footer',$params);
            $this->render_view('login/v_m_chgpasswd', $params);

        }
    }

    public function tesLogin(){
	    $status = "OK";
        $data = array(
            'Status' => $status
        );
        print_r(json_encode($data,JSON_PRETTY_PRINT));
	}
}
