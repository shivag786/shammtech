<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Land extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
	    $data['exams'] = $this->db->query('select * from exam_tbl')->result_array();
	    $this->load->view('landing_common/header');
		$this->load->view('landing',$data);
		$this->load->view('landing_common/footer');
	}
	
}