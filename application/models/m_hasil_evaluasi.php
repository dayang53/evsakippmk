<?php 

class M_hasil_evaluasi extends CI_Model {

	// Get nilai per komponen for all units
	public function get_nilai_komponen($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("
			SELECT 
				b.kd_unit,
				b.nm_unit,
				ROUND(SUM(CASE WHEN d.id_komponen = 1 THEN 
					(CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)
				ELSE 0 END), 2) as perencanaan,
				ROUND(SUM(CASE WHEN d.id_komponen = 2 THEN 
					(CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)
				ELSE 0 END), 2) as pengukuran,
				ROUND(SUM(CASE WHEN d.id_komponen = 3 THEN 
					(CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)
				ELSE 0 END), 2) as pelaporan,
				ROUND(SUM(CASE WHEN d.id_komponen = 4 THEN 
					(CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)
				ELSE 0 END), 2) as evaluasi,
				ROUND(SUM(
					(CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)
				), 2) as nilai,
				CASE 
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 90 THEN 'AA'
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 80 THEN 'A'
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 70 THEN 'BB'
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 60 THEN 'B'
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 50 THEN 'CC'
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 30 THEN 'C'
					WHEN ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) >= 0 THEN 'D'
					ELSE 'Belum Diisi'
				END as kategori
			FROM ref_unit b
			LEFT JOIN ta_ev0 c ON b.id_unit = c.id_unit AND c.tahun = $tahun
			LEFT JOIN ref_subkomponen d ON c.id_subkomponen = d.id_subkomponen
			GROUP BY b.id_unit, b.kd_unit, b.nm_unit
			ORDER BY b.kd_unit
		");
		return $query->result_array();
	}

	// Get hasil evaluasi comparison (current year vs previous year)
	public function get_hasil_evaluasi($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$tahun_lalu = $tahun - 1;
		$tahun_lalu = $this->db->escape($tahun_lalu);
		
		$query = $this->db->query("
			SELECT 
				b.kd_unit,
				b.nm_unit,
				ROUND(COALESCE(prev.nilai, 0), 2) as nilai_2023,
				ROUND(COALESCE(curr.nilai, 0), 2) as nilai_2024,
				COALESCE(curr.kategori, 'Belum Diisi') as kategori,
				ROUND(COALESCE(curr.nilai, 0) - COALESCE(prev.nilai, 0), 2) as kenaikan,
				CASE 
					WHEN COALESCE(prev.nilai, 0) > 0 THEN 
						ROUND(((COALESCE(curr.nilai, 0) - COALESCE(prev.nilai, 0)) / COALESCE(prev.nilai, 1)) * 100, 1)
					ELSE 0
				END as persen
			FROM ref_unit b
			LEFT JOIN (
				SELECT 
					c.id_unit,
					ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) as nilai
				FROM ta_ev0 c
				LEFT JOIN ref_subkomponen d ON c.id_subkomponen = d.id_subkomponen
				WHERE c.tahun = $tahun_lalu
				GROUP BY c.id_unit
			) prev ON b.id_unit = prev.id_unit
			LEFT JOIN (
				SELECT 
					c.id_unit,
					ROUND(SUM((CASE 
						WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
						WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
						WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
						WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
						WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
						WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
						WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
						WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
						ELSE 0
					END)), 2) as nilai,
					CASE 
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 90 THEN 'AA'
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 80 THEN 'A'
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 70 THEN 'BB'
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 60 THEN 'B'
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 50 THEN 'CC'
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 30 THEN 'C'
						WHEN ROUND(SUM((CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)), 2) >= 0 THEN 'D'
						ELSE 'Belum Diisi'
					END as kategori
				FROM ta_ev0 c
				LEFT JOIN ref_subkomponen d ON c.id_subkomponen = d.id_subkomponen
				WHERE c.tahun = $tahun
				GROUP BY c.id_unit
			) curr ON b.id_unit = curr.id_unit
			ORDER BY b.kd_unit
		");
		return $query->result_array();
	}

	// Get rata-rata values
	public function get_rata_rata($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("
			SELECT 
				ROUND(AVG(perencanaan), 2) as perencanaan,
				ROUND(AVG(pengukuran), 2) as pengukuran,
				ROUND(AVG(pelaporan), 2) as pelaporan,
				ROUND(AVG(evaluasi), 2) as evaluasi,
				ROUND(AVG(nilai), 2) as nilai
			FROM (
				SELECT 
					ROUND(SUM(CASE WHEN d.id_komponen = 1 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as perencanaan,
					ROUND(SUM(CASE WHEN d.id_komponen = 2 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as pengukuran,
					ROUND(SUM(CASE WHEN d.id_komponen = 3 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as pelaporan,
					ROUND(SUM(CASE WHEN d.id_komponen = 4 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as evaluasi,
					ROUND(SUM(
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					), 2) as nilai
				FROM ref_unit b
				LEFT JOIN ta_ev0 c ON b.id_unit = c.id_unit AND c.tahun = $tahun
				LEFT JOIN ref_subkomponen d ON c.id_subkomponen = d.id_subkomponen
				GROUP BY b.id_unit
			) as subquery
		");
		$result = $query->row_array();
		return $result ? $result : ['perencanaan' => 0, 'pengukuran' => 0, 'pelaporan' => 0, 'evaluasi' => 0, 'nilai' => 0];
	}

	// Get bobot values
	public function get_bobot()
	{
		$query = $this->db->query("
			SELECT 
				SUM(CASE WHEN id_komponen = 1 THEN bobot2 ELSE 0 END) as perencanaan,
				SUM(CASE WHEN id_komponen = 2 THEN bobot2 ELSE 0 END) as pengukuran,
				SUM(CASE WHEN id_komponen = 3 THEN bobot2 ELSE 0 END) as pelaporan,
				SUM(CASE WHEN id_komponen = 4 THEN bobot2 ELSE 0 END) as evaluasi,
				SUM(bobot2) as total
			FROM ref_subkomponen
		");
		$result = $query->row_array();
		return $result ? $result : ['perencanaan' => 30, 'pengukuran' => 30, 'pelaporan' => 15, 'evaluasi' => 25, 'total' => 100];
	}

	// Get pemenuhan percentage
	public function get_pemenuhan($tahun)
	{
		$tahun = $this->db->escape($tahun);
		$query = $this->db->query("
			SELECT 
				ROUND(AVG(perencanaan) / 30 * 100, 2) as perencanaan,
				ROUND(AVG(pengukuran) / 30 * 100, 2) as pengukuran,
				ROUND(AVG(pelaporan) / 15 * 100, 2) as pelaporan,
				ROUND(AVG(evaluasi) / 25 * 100, 2) as evaluasi,
				ROUND(AVG(nilai) / 100 * 100, 2) as total
			FROM (
				SELECT 
					ROUND(SUM(CASE WHEN d.id_komponen = 1 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as perencanaan,
					ROUND(SUM(CASE WHEN d.id_komponen = 2 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as pengukuran,
					ROUND(SUM(CASE WHEN d.id_komponen = 3 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as pelaporan,
					ROUND(SUM(CASE WHEN d.id_komponen = 4 THEN 
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					ELSE 0 END), 2) as evaluasi,
					ROUND(SUM(
						(CASE 
							WHEN c.jawaban0ev='100' THEN (1*d.bobot2)
							WHEN c.jawaban0ev='90' THEN (0.9*d.bobot2)
							WHEN c.jawaban0ev='80' THEN (0.8*d.bobot2)
							WHEN c.jawaban0ev='70' THEN (0.7*d.bobot2)
							WHEN c.jawaban0ev='60' THEN (0.6*d.bobot2)
							WHEN c.jawaban0ev='50' THEN (0.5*d.bobot2)
							WHEN c.jawaban0ev='30' THEN (0.3*d.bobot2)
							WHEN c.jawaban0ev='0' THEN (0*d.bobot2)
							ELSE 0
						END)
					), 2) as nilai
				FROM ref_unit b
				LEFT JOIN ta_ev0 c ON b.id_unit = c.id_unit AND c.tahun = $tahun
				LEFT JOIN ref_subkomponen d ON c.id_subkomponen = d.id_subkomponen
				GROUP BY b.id_unit
			) as subquery
		");
		$result = $query->row_array();
		return $result ? $result : ['perencanaan' => 0, 'pengukuran' => 0, 'pelaporan' => 0, 'evaluasi' => 0, 'total' => 0];
	}

}

?>
