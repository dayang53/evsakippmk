<?php 



class Dok_ev extends CI_Controller {

	public function __construct()
		{
			parent::__construct();

			if ($this->session->userdata('id_role')==null) {
				redirect('auth2/index');
			}

			
		}

	public function index (){
		$this->load->model('m_dok_ev');
		$this->load->model('m_hasil_evaluasi');
		

		$data['user']= $this->m_auth2->get_datauser();
		$data['unit2']= $this->m_home->get_data2();
		$id_unit = $this->session->userdata('id_unit');
		$tahun = $this->session->userdata('tahun');
		$data['unit3']= $this->m_dok_ev->get_data3($tahun,$id_unit);
		$data['unit3monev']= $this->m_dok_ev->get_data3monev($tahun);
		$data['unit3monev2']= $this->m_dok_ev->get_data3monev2($tahun);
		$data['unit4']= $this->m_home->get_data4($id_unit);

		// Data for Rekap Komponen tab
		$data['nilai_komponen'] = $this->m_hasil_evaluasi->get_nilai_komponen($tahun);
		$data['rata_rata'] = $this->m_hasil_evaluasi->get_rata_rata($tahun);
		$data['bobot'] = $this->m_hasil_evaluasi->get_bobot();
		$data['pemenuhan'] = $this->m_hasil_evaluasi->get_pemenuhan($tahun);

		// Data for Perbandingan tab
		$data['hasil_evaluasi'] = $this->m_hasil_evaluasi->get_hasil_evaluasi($tahun);

		$this->load->view('templates/header', $data);

		

		if ($this->session->userdata('id_role')==4)  {
		$this->load->view('v_dok_ev', $data);}
		elseif ($this->session->userdata('id_role')==5)  {
		$this->load->view('v_dok_ev2', $data);}
		elseif ($this->session->userdata('id_role')==6)  {
		$this->load->view('v_dok_ev', $data);}
		elseif ($this->session->userdata('id_role')==7)  {
		$this->load->view('v_dok_ev', $data);}
		elseif ($this->session->userdata('id_role')==1)  {
		$this->load->view('v_dok_ev2', $data);}
		elseif ($this->session->userdata('id_role')==2)  {
		$this->load->view('v_dok_ev', $data);}
		elseif ($this->session->userdata('id_role')==3)  {
		$this->load->view('v_dok_ev', $data);}else {
		$this->load->view('404');}

		$this->load->view('templates/sidebar');
		$this->load->view('templates/footer', $data);

	}


	



public function update_data (){

		$id_unit 				= $this->input->post('id_unit');
		$tahun 					= $this->input->post('tahun');
		$id_dok_ev 				= $this->input->post('id_dok_ev');
		$status_data1 			= $this->input->post('status_data1');
		$modified_by 			= $this->session->userdata('username');

		$data = array(
			'status_data1'			=> $status_data1,
			'modified_by'			=> $modified_by,
		);


		$where = array(
				'id_dok_ev' => $id_dok_ev
		);

		$this->m_dok_ev->update_data($where,$data,'ta_dok_ev');
		redirect('/dok_ev/index');	
	}


	public function update_data2() {
    $id_dok_ev = $this->input->post('id_dok_ev');
    $modified_by = $this->session->userdata('username');
    $lap_ev = $_FILES['lap_ev'];

    if ($lap_ev['name'] == '') {
        // File tidak diunggah
        echo "No file uploaded"; die();
    } else {
        // Konfigurasi upload
        $config['upload_path'] = './assets/dok_ev';
        $config['allowed_types'] = 'pdf';
        $config['max_size'] = 15360; // Ukuran file maksimal dalam kilobytes (15MB = 15 * 1024KB)

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('lap_ev')) {
            // Gagal upload, tampilkan pesan error
            $error = $this->upload->display_errors();
            echo "Upload Gagal: " . $error; die();
        } else {
            // Sukses upload
            $lap_ev = $this->upload->data('file_name');
        }
    }

    $data = array(
        'lap_ev' => $lap_ev,
        'modified_by' => $modified_by,
    );

    $where = array(
        'id_dok_ev' => $id_dok_ev,
    );

    $this->m_dok_ev->update_data($where, $data, 'ta_dok_ev');
    redirect('/dok_ev/index');
}




	public function update_data3() {

    $id_dok_ev = $this->input->post('id_dok_ev');
    $modified_by = $this->session->userdata('username');
    $ba_ev = $_FILES['ba_ev'];

    if ($ba_ev['name'] == '') {
        // File tidak diunggah
        echo "No file uploaded"; die();
    } else {
        // Konfigurasi upload
        $config['upload_path'] = './assets/dok_ev';
        $config['allowed_types'] = 'pdf';
        $config['max_size'] = 15360; // Ukuran file maksimal dalam kilobytes (15MB = 15 * 1024KB)

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('ba_ev')) {
            // Gagal upload, tampilkan pesan error
            $error = $this->upload->display_errors();
            echo "Upload Gagal: " . $error; die();
        } else {
            // Sukses upload
            $ba_ev = $this->upload->data('file_name');
        }
    }

    $data = array(
        'ba_ev' => $ba_ev,
        'modified_by' => $modified_by,
    );

    $where = array(
        'id_dok_ev' => $id_dok_ev,
    );

    $this->m_dok_ev->update_data($where, $data, 'ta_dok_ev');
    redirect('/dok_ev/index');
}


	// Export Rekap Kompeten to Excel
	public function export_excel_kompeten() {
		$this->load->model('m_hasil_evaluasi');
		$tahun = $this->session->userdata('tahun');
		
		$rekap_kompeten = $this->m_hasil_evaluasi->get_nilai_komponen($tahun);
		$rata_rata = $this->m_hasil_evaluasi->get_rata_rata($tahun);
		$bobot = $this->m_hasil_evaluasi->get_bobot();
		$pemenuhan = $this->m_hasil_evaluasi->get_pemenuhan($tahun);
		
		// Set headers for Excel download
		header("Content-Type: application/vnd.ms-excel");
		header("Content-Disposition: attachment; filename=Rekap_Nilai_Kompeten_" . $tahun . ".xls");
		header("Pragma: no-cache");
		header("Expires: 0");
		
		echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
		echo '<head>';
		echo '<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
		echo '<xml>';
		echo '<x:ExcelWorkbook>';
		echo '<x:ExcelWorksheets>';
		echo '<x:ExcelWorksheet>';
		echo '<x:Name>Rekap Nilai Kompeten</x:Name>';
		echo '<x:WorksheetOptions>';
		echo '<x:Print>';
		echo '<x:ValidPrinterInfo/>';
		echo '</x:Print>';
		echo '</x:WorksheetOptions>';
		echo '</x:ExcelWorksheet>';
		echo '</x:ExcelWorksheets>';
		echo '</x:ExcelWorkbook>';
		echo '</xml>';
		echo '</head>';
		echo '<body>';
		
		echo '<h2 style="text-align: center;">REKAP NILAI KOMPETEN TAHUN ' . $tahun . '</h2>';
		echo '<table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; width: 100%;">';
		echo '<thead>';
		echo '<tr>';
		echo '<th rowspan="2" style="background-color: #343a40; color: white; text-align: center;">No</th>';
		echo '<th rowspan="2" style="background-color: #343a40; color: white; text-align: center;">Unit Kerja</th>';
		echo '<th colspan="4" style="background-color: #495057; color: white; text-align: center;">NILAI PER KOMPONEN</th>';
		echo '<th rowspan="2" style="background-color: #343a40; color: white; text-align: center;">Nilai</th>';
		echo '<th rowspan="2" style="background-color: #343a40; color: white; text-align: center;">Kategori</th>';
		echo '</tr>';
		echo '<tr>';
		echo '<th style="background-color: #343a40; color: white; text-align: center;">Perencanaan</th>';
		echo '<th style="background-color: #343a40; color: white; text-align: center;">Pengukuran</th>';
		echo '<th style="background-color: #343a40; color: white; text-align: center;">Pelaporan</th>';
		echo '<th style="background-color: #343a40; color: white; text-align: center;">Evaluasi</th>';
		echo '</tr>';
		echo '</thead>';
		echo '<tbody>';
		
		$no = 1;
		foreach ($rekap_kompeten as $rk) {
			echo '<tr>';
			echo '<td style="text-align: center;">' . $no++ . '</td>';
			echo '<td>' . $rk['nm_unit'] . '</td>';
			echo '<td style="text-align: center;">' . number_format((float)$rk['perencanaan'], 2, ',', '.') . '</td>';
			echo '<td style="text-align: center;">' . number_format((float)$rk['pengukuran'], 2, ',', '.') . '</td>';
			echo '<td style="text-align: center;">' . number_format((float)$rk['pelaporan'], 2, ',', '.') . '</td>';
			echo '<td style="text-align: center;">' . number_format((float)$rk['evaluasi'], 2, ',', '.') . '</td>';
			echo '<td style="text-align: center;"><strong>' . number_format((float)$rk['nilai'], 2, ',', '.') . '</strong></td>';
			echo '<td style="text-align: center;"><strong>' . $rk['kategori'] . '</strong></td>';
			echo '</tr>';
		}
		
		// Rata-rata
		echo '<tr style="background-color: #f8f9fa; font-weight: bold;">';
		echo '<td colspan="2" style="text-align: center;">Rata-Rata</td>';
		echo '<td style="text-align: center;">' . number_format((float)$rata_rata['perencanaan'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;">' . number_format((float)$rata_rata['pengukuran'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;">' . number_format((float)$rata_rata['pelaporan'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;">' . number_format((float)$rata_rata['evaluasi'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;"><strong>' . number_format((float)$rata_rata['nilai'], 2, ',', '.') . '</strong></td>';
		echo '<td style="text-align: center;"><strong>A</strong></td>';
		echo '</tr>';
		
		// Bobot
		echo '<tr style="background-color: #f8f9fa; font-weight: bold;">';
		echo '<td colspan="2" style="text-align: center;">Bobot</td>';
		echo '<td style="text-align: center;">' . number_format((float)$bobot['perencanaan'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;">' . number_format((float)$bobot['pengukuran'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;">' . number_format((float)$bobot['pelaporan'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;">' . number_format((float)$bobot['evaluasi'], 2, ',', '.') . '</td>';
		echo '<td style="text-align: center;"></td>';
		echo '<td style="text-align: center;"></td>';
		echo '</tr>';
		
		// Pemenuhan
		echo '<tr style="background-color: #e3f2fd; font-weight: bold; color: #1565c0;">';
		echo '<td colspan="2" style="text-align: center;">Pemenuhan</td>';
		echo '<td style="text-align: center;">' . number_format((float)$pemenuhan['perencanaan'], 2, ',', '.') . '%</td>';
		echo '<td style="text-align: center;">' . number_format((float)$pemenuhan['pengukuran'], 2, ',', '.') . '%</td>';
		echo '<td style="text-align: center;">' . number_format((float)$pemenuhan['pelaporan'], 2, ',', '.') . '%</td>';
		echo '<td style="text-align: center;">' . number_format((float)$pemenuhan['evaluasi'], 2, ',', '.') . '%</td>';
		echo '<td style="text-align: center;"></td>';
		echo '<td style="text-align: center;"></td>';
		echo '</tr>';
		
		echo '</tbody>';
		echo '</table>';
		echo '</body>';
		echo '</html>';
	}

	// Export Rekap Kompeten to PDF
	public function export_pdf_kompeten() {
		$this->load->model('m_hasil_evaluasi');
		$tahun = $this->session->userdata('tahun');
		
		$rekap_kompeten = $this->m_hasil_evaluasi->get_nilai_komponen($tahun);
		$rata_rata = $this->m_hasil_evaluasi->get_rata_rata($tahun);
		$bobot = $this->m_hasil_evaluasi->get_bobot();
		$pemenuhan = $this->m_hasil_evaluasi->get_pemenuhan($tahun);
		
		// Output HTML for PDF printing
		?>
		<!DOCTYPE html>
		<html>
		<head>
			<meta charset="UTF-8">
			<title>Rekap Nilai Kompeten <?php echo $tahun; ?></title>
			<style>
				@page {
					size: A4 landscape;
					margin: 15mm;
				}
				body {
					font-family: Arial, sans-serif;
					font-size: 10px;
				}
				h2 {
					text-align: center;
					margin-bottom: 20px;
				}
				table {
					width: 100%;
					border-collapse: collapse;
					margin-bottom: 20px;
				}
				th, td {
					border: 1px solid #000;
					padding: 6px;
					text-align: center;
				}
				th {
					background-color: #343a40;
					color: white;
					font-weight: bold;
				}
				.header-komponen {
					background-color: #495057 !important;
				}
				.row-summary {
					background-color: #f8f9fa;
					font-weight: bold;
				}
				.row-pemenuhan {
					background-color: #e3f2fd;
					font-weight: bold;
					color: #1565c0;
				}
				@media print {
					button {
						display: none;
					}
				}
			</style>
			<script>
				window.onload = function() {
					window.print();
				}
			</script>
		</head>
		<body>
			<h2>REKAP NILAI KOMPETEN TAHUN <?php echo $tahun; ?></h2>
			
			<table>
				<thead>
					<tr>
						<th rowspan="2">No</th>
						<th rowspan="2">Unit Kerja</th>
						<th colspan="4" class="header-komponen">NILAI PER KOMPONEN</th>
						<th rowspan="2">Nilai</th>
						<th rowspan="2">Kategori</th>
					</tr>
					<tr>
						<th>Perencanaan</th>
						<th>Pengukuran</th>
						<th>Pelaporan</th>
						<th>Evaluasi</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$no = 1;
					foreach ($rekap_kompeten as $rk): 
					?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td style="text-align: left;"><?php echo $rk['nm_unit']; ?></td>
						<td><?php echo number_format((float)$rk['perencanaan'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$rk['pengukuran'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$rk['pelaporan'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$rk['evaluasi'], 2, ',', '.'); ?></td>
						<td><strong><?php echo number_format((float)$rk['nilai'], 2, ',', '.'); ?></strong></td>
						<td><strong><?php echo $rk['kategori']; ?></strong></td>
					</tr>
					<?php endforeach; ?>
					
					<!-- Rata-rata -->
					<tr class="row-summary">
						<td colspan="2">Rata-Rata</td>
						<td><?php echo number_format((float)$rata_rata['perencanaan'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$rata_rata['pengukuran'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$rata_rata['pelaporan'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$rata_rata['evaluasi'], 2, ',', '.'); ?></td>
						<td><strong><?php echo number_format((float)$rata_rata['nilai'], 2, ',', '.'); ?></strong></td>
						<td><strong>A</strong></td>
					</tr>
					
					<!-- Bobot -->
					<tr class="row-summary">
						<td colspan="2">Bobot</td>
						<td><?php echo number_format((float)$bobot['perencanaan'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$bobot['pengukuran'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$bobot['pelaporan'], 2, ',', '.'); ?></td>
						<td><?php echo number_format((float)$bobot['evaluasi'], 2, ',', '.'); ?></td>
						<td></td>
						<td></td>
					</tr>
					
					<!-- Pemenuhan -->
					<tr class="row-pemenuhan">
						<td colspan="2">Pemenuhan</td>
						<td><?php echo number_format((float)$pemenuhan['perencanaan'], 2, ',', '.'); ?>%</td>
						<td><?php echo number_format((float)$pemenuhan['pengukuran'], 2, ',', '.'); ?>%</td>
						<td><?php echo number_format((float)$pemenuhan['pelaporan'], 2, ',', '.'); ?>%</td>
						<td><?php echo number_format((float)$pemenuhan['evaluasi'], 2, ',', '.'); ?>%</td>
						<td></td>
						<td></td>
					</tr>
				</tbody>
			</table>
			
			<button onclick="window.print();" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; cursor: pointer;">Print / Save as PDF</button>
		</body>
		</html>
		<?php
	}

	


}

 ?>