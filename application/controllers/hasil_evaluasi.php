<?php 

class Hasil_evaluasi extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}

			$this->load->model('m_hasil_evaluasi');
		}

	public function index (){
		$data['user']= $this->m_auth2->get_datauser();
		$data['unit2']= $this->m_home->get_data2();
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		
		// Get data for nilai per komponen table
		$data['nilai_komponen'] = $this->m_hasil_evaluasi->get_nilai_komponen($tahun);
		
		// Get data for hasil evaluasi comparison table
		$data['hasil_evaluasi'] = $this->m_hasil_evaluasi->get_hasil_evaluasi($tahun);
		
		// Calculate statistics
		$data['rata_rata'] = $this->m_hasil_evaluasi->get_rata_rata($tahun);
		$data['bobot'] = $this->m_hasil_evaluasi->get_bobot();
		$data['pemenuhan'] = $this->m_hasil_evaluasi->get_pemenuhan($tahun);

		$this->load->view('templates/header', $data);
		$this->load->view('v_hasil_evaluasi', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);
	}

}

?>
