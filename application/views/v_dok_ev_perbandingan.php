<style>
  .positive-change { color: #28a745; font-weight: bold; }
  .negative-change { color: #dc3545; font-weight: bold; }
  .info-box {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    padding: 15px 20px;
    margin: 15px;
    border-radius: 4px;
  }
  .info-box p {
    margin: 5px 0;
    font-size: 13px;
    line-height: 1.6;
  }
  .table-perbandingan {
    margin-bottom: 0;
  }
  .table-perbandingan thead th {
    font-size: 11px;
    font-weight: 600;
    padding: 8px 4px;
    vertical-align: middle;
    background-color: #f5f5f5;
  }
  .table-perbandingan tbody td {
    font-size: 12px;
    padding: 8px 6px;
  }
  .header-section {
    background-color: #e8eaed !important;
    color: #000 !important;
    font-weight: bold;
  }
  .row-summary-perbandingan {
    background-color: #f8f9fa;
    font-weight: 600;
  }
</style>

<!-- Information Box -->
<div class="info-box">
  <p><strong>Perlu menambahkan fitur yang dapat memberikan informasi rekap per unit, rekap per komponen penilaian serta persentase perubahan nilai.</strong></p>
  <p>Dengan contoh sebagai berikut:</p>
</div>

<!-- Tabel 1: Rekap Nilai Komponen -->
<div class="card-body table-responsive p-0" style="padding-bottom: 20px !important;">
  <table class="table table-bordered table-hover table-perbandingan">
    <thead>
      <tr>
        <th rowspan="2" class="text-center align-middle" style="width: 40px; border-right: 2px solid #dee2e6;">No</th>
        <th rowspan="2" class="text-center align-middle" style="width: 180px; border-right: 2px solid #dee2e6;">Unit Kerja</th>
        <th colspan="4" class="text-center header-section" style="border-right: 2px solid #dee2e6;">NILAI PER KOMPONEN</th>
        <th rowspan="2" class="text-center align-middle" style="width: 80px; border-right: 2px solid #dee2e6;">Nilai</th>
        <th rowspan="2" class="text-center align-middle" style="width: 90px;">Kategori</th>
      </tr>
      <tr>
        <th class="text-center" style="width: 100px;">Perencanaan</th>
        <th class="text-center" style="width: 100px;">Pengukuran</th>
        <th class="text-center" style="width: 100px;">Pelaporan</th>
        <th class="text-center" style="width: 100px; border-right: 2px solid #dee2e6;">Evaluasi</th>
      </tr>
    </thead>
    <tbody>
    <?php
      $no = 1;
      foreach ($nilai_komponen as $nk) : 
    ?>
      <tr>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo $no++; ?></td>
        <td style="border-right: 2px solid #dee2e6;"><?php echo $nk['nm_unit']; ?></td>
        <td class="text-center"><?php echo number_format((float)$nk['perencanaan'], 2, ',', '.'); ?></td>
        <td class="text-center"><?php echo number_format((float)$nk['pengukuran'], 2, ',', '.'); ?></td>
        <td class="text-center"><?php echo number_format((float)$nk['pelaporan'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo number_format((float)$nk['evaluasi'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$nk['nilai'], 2, ',', '.'); ?></strong></td>
        <td class="text-center"><strong><?php echo $nk['kategori']; ?></strong></td>
      </tr>
    <?php endforeach; ?>
    
    <tr class="row-summary-perbandingan">
      <td colspan="2" class="text-center" style="border-right: 2px solid #dee2e6;"><strong>Rata-Rata</strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$rata_rata['perencanaan'], 2, ',', '.'); ?></strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$rata_rata['pengukuran'], 2, ',', '.'); ?></strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$rata_rata['pelaporan'], 2, ',', '.'); ?></strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$rata_rata['evaluasi'], 2, ',', '.'); ?></strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$rata_rata['nilai'], 2, ',', '.'); ?></strong></td>
      <td class="text-center"><strong>A</strong></td>
    </tr>
    
    <tr class="row-summary-perbandingan">
      <td colspan="2" class="text-center" style="border-right: 2px solid #dee2e6;"><strong>Bobot</strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$bobot['perencanaan'], 2, ',', '.'); ?></strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$bobot['pengukuran'], 2, ',', '.'); ?></strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$bobot['pelaporan'], 2, ',', '.'); ?></strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$bobot['evaluasi'], 2, ',', '.'); ?></strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"></td>
      <td class="text-center"></td>
    </tr>
    
    <tr class="row-summary-perbandingan">
      <td colspan="2" class="text-center" style="border-right: 2px solid #dee2e6;"><strong>Pemenuhan</strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$pemenuhan['perencanaan'], 2, ',', '.'); ?>%</strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$pemenuhan['pengukuran'], 2, ',', '.'); ?>%</strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$pemenuhan['pelaporan'], 2, ',', '.'); ?>%</strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$pemenuhan['evaluasi'], 2, ',', '.'); ?>%</strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"></td>
      <td class="text-center"></td>
    </tr>
    </tbody>
  </table>
</div>

<!-- Tabel 2: Perbandingan & Predikat -->
<div class="card-body table-responsive p-0">
  <table class="table table-bordered table-hover table-perbandingan">
    <thead>
      <tr>
        <th rowspan="2" class="text-center align-middle" style="width: 40px; border-right: 2px solid #dee2e6;">No</th>
        <th rowspan="2" class="text-center align-middle" style="width: 180px; border-right: 2px solid #dee2e6;">Unit Kerja</th>
        <th colspan="2" class="text-center header-section" style="border-right: 2px solid #dee2e6;">Hasil Evaluasi</th>
        <th rowspan="2" class="text-center align-middle" style="width: 100px; border-right: 2px solid #dee2e6;">Predikat</th>
        <th rowspan="2" class="text-center align-middle" style="width: 120px; border-right: 2px solid #dee2e6;">Kenaikan/<br>Penurunan</th>
        <th rowspan="2" class="text-center align-middle" style="width: 80px;">%</th>
      </tr>
      <tr>
        <th class="text-center" style="width: 100px;"><?php echo ($this->session->userdata('tahun') - 1); ?></th>
        <th class="text-center" style="width: 100px; border-right: 2px solid #dee2e6;"><?php echo $this->session->userdata('tahun'); ?></th>
      </tr>
    </thead>
    <tbody>
    <?php
      $no = 1;
      $total_2023 = 0;
      $total_2024 = 0;
      $total_kenaikan = 0;
      foreach ($hasil_evaluasi as $he) : 
        $total_2023 += $he['nilai_2023'];
        $total_2024 += $he['nilai_2024'];
        $total_kenaikan += $he['kenaikan'];
    ?>
      <tr>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo $no++; ?></td>
        <td style="border-right: 2px solid #dee2e6;"><?php echo $he['nm_unit']; ?></td>
        <td class="text-center"><?php echo number_format((float)$he['nilai_2023'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo number_format((float)$he['nilai_2024'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;">
          <strong><?php echo $he['kategori']; ?></strong>
        </td>
        <td class="text-center <?php echo $he['kenaikan'] >= 0 ? 'positive-change' : 'negative-change'; ?>" style="border-right: 2px solid #dee2e6;">
          <?php echo number_format((float)$he['kenaikan'], 2, ',', '.'); ?>
        </td>
        <td class="text-center <?php echo $he['persen'] >= 0 ? 'positive-change' : 'negative-change'; ?>">
          <?php echo number_format((float)$he['persen'], 1, ',', '.'); ?>%
        </td>
      </tr>
    <?php endforeach; ?>
    
    <?php 
      $count = count($hasil_evaluasi);
      $avg_2023 = $count > 0 ? $total_2023 / $count : 0;
      $avg_2024 = $count > 0 ? $total_2024 / $count : 0;
      $avg_kenaikan = $count > 0 ? $total_kenaikan / $count : 0;
      $avg_persen = $avg_2023 > 0 ? (($avg_2024 - $avg_2023) / $avg_2023) * 100 : 0;
    ?>
    <tr class="row-summary-perbandingan">
      <td colspan="2" class="text-center" style="border-right: 2px solid #dee2e6;"><strong>Rata-rata</strong></td>
      <td class="text-center"><strong><?php echo number_format((float)$avg_2023, 2, ',', '.'); ?></strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$avg_2024, 2, ',', '.'); ?></strong></td>
      <td class="text-center" style="border-right: 2px solid #dee2e6;">
        <strong>
          <?php 
            if ($avg_2024 >= 90) echo 'AA';
            elseif ($avg_2024 >= 80) echo 'A';
            elseif ($avg_2024 >= 70) echo 'BB';
            elseif ($avg_2024 >= 60) echo 'B';
            elseif ($avg_2024 >= 50) echo 'CC';
            elseif ($avg_2024 >= 30) echo 'C';
            else echo 'D';
          ?>
        </strong>
      </td>
      <td class="text-center <?php echo $avg_kenaikan >= 0 ? 'positive-change' : 'negative-change'; ?>" style="border-right: 2px solid #dee2e6;">
        <?php echo number_format((float)$avg_kenaikan, 2, ',', '.'); ?>
      </td>
      <td class="text-center <?php echo $avg_persen >= 0 ? 'positive-change' : 'negative-change'; ?>">
        <?php echo number_format((float)$avg_persen, 1, ',', '.'); ?>%
      </td>
    </tr>
    </tbody>
  </table>
</div>
