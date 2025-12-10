<style>
  .table-rekap-komponen {
    margin-bottom: 0;
  }
  .table-rekap-komponen thead th {
    font-size: 11px;
    font-weight: 600;
    padding: 8px 4px;
    vertical-align: middle;
  }
  .table-rekap-komponen tbody td {
    font-size: 12px;
    padding: 8px 6px;
  }
  .header-komponen {
    background-color: #e8eaed !important;
    color: #000 !important;
    font-weight: bold;
    font-size: 11px;
  }
  .row-summary {
    background-color: #f8f9fa;
    font-weight: 600;
  }
  .row-summary td {
    color: #000;
  }
  .text-blue {
    color: #0066cc;
    font-weight: 600;
  }
  .btn-export {
    margin-right: 5px;
  }
  .export-buttons {
    margin-bottom: 15px;
    padding: 10px 15px;
  }
</style>

<div class="card-body p-0">
  <h3 style="color: red; text-align: center; padding: 20px;">DEBUG: VIEW LOADED v_dok_ev_rekap_komponen.php</h3>
  <!-- Export Buttons -->
  <div class="export-buttons">
    <a href="<?php echo base_url('dok_ev/export_excel_kompeten'); ?>" class="btn btn-success btn-sm btn-export">
      <i class="fas fa-file-excel"></i> Export Excel
    </a>
    <a href="<?php echo base_url('dok_ev/export_pdf_kompeten'); ?>" class="btn btn-danger btn-sm btn-export" target="_blank">
      <i class="fas fa-file-pdf"></i> Export PDF
    </a>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-hover table-rekap-komponen">
      <thead>
        <tr>
          <th rowspan="2" class="text-center align-middle" style="width: 40px; border-right: 2px solid #dee2e6;">No</th>
          <th rowspan="2" class="text-center align-middle" style="width: 200px; border-right: 2px solid #dee2e6;">Unit Kerja</th>
          <th colspan="4" class="text-center header-komponen" style="border-right: 2px solid #dee2e6;">NILAI PER KOMPONEN</th>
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
        if (isset($nilai_komponen) && !empty($nilai_komponen)):
          $no = 1;
          foreach ($nilai_komponen as $nk) : 
      ?>
        <tr>
          <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo $no++; ?></td>
          <td style="border-right: 2px solid #dee2e6;"><?php echo isset($nk['nm_unit']) ? $nk['nm_unit'] : ''; ?></td>
          <td class="text-center"><?php echo isset($nk['perencanaan']) ? number_format((float)$nk['perencanaan'], 2, ',', '.') : '0,00'; ?></td>
          <td class="text-center"><?php echo isset($nk['pengukuran']) ? number_format((float)$nk['pengukuran'], 2, ',', '.') : '0,00'; ?></td>
          <td class="text-center"><?php echo isset($nk['pelaporan']) ? number_format((float)$nk['pelaporan'], 2, ',', '.') : '0,00'; ?></td>
          <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo isset($nk['evaluasi']) ? number_format((float)$nk['evaluasi'], 2, ',', '.') : '0,00'; ?></td>
          <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo isset($nk['nilai']) ? number_format((float)$nk['nilai'], 2, ',', '.') : '0,00'; ?></strong></td>
          <td class="text-center">
            <strong><?php echo isset($nk['kategori']) ? $nk['kategori'] : ''; ?></strong>
          </td>
        </tr>
      <?php 
          endforeach;
        else:
      ?>
        <tr>
          <td colspan="8" class="text-center">Tidak ada data evaluasi.</td>
        </tr>
      <?php endif; ?>
      
      <!-- Rata-rata Row -->
      <?php if (isset($rata_rata) && !empty($rata_rata)): ?>
      <tr class="row-summary">
        <td colspan="2" class="text-center" style="border-right: 2px solid #dee2e6;">Rata-Rata</td>
        <td class="text-center"><?php echo number_format((float)$rata_rata['perencanaan'], 2, ',', '.'); ?></td>
        <td class="text-center"><?php echo number_format((float)$rata_rata['pengukuran'], 2, ',', '.'); ?></td>
        <td class="text-center"><?php echo number_format((float)$rata_rata['pelaporan'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo number_format((float)$rata_rata['evaluasi'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><strong><?php echo number_format((float)$rata_rata['nilai'], 2, ',', '.'); ?></strong></td>
        <td class="text-center"><strong>A</strong></td>
      </tr>
      <?php endif; ?>
      
      <!-- Bobot Row -->
      <?php if (isset($bobot) && !empty($bobot)): ?>
      <tr class="row-summary">
        <td colspan="2" class="text-center" style="border-right: 2px solid #dee2e6;">Bobot</td>
        <td class="text-center"><?php echo number_format((float)$bobot['perencanaan'], 2, ',', '.'); ?></td>
        <td class="text-center"><?php echo number_format((float)$bobot['pengukuran'], 2, ',', '.'); ?></td>
        <td class="text-center"><?php echo number_format((float)$bobot['pelaporan'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"><?php echo number_format((float)$bobot['evaluasi'], 2, ',', '.'); ?></td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"></td>
        <td class="text-center"></td>
      </tr>
      <?php endif; ?>
      
      <!-- Pemenuhan Row -->
      <?php if (isset($pemenuhan) && !empty($pemenuhan)): ?>
      <tr class="row-summary">
        <td colspan="2" class="text-center text-blue" style="border-right: 2px solid #dee2e6;">Pemenuhan</td>
        <td class="text-center text-blue"><?php echo number_format((float)$pemenuhan['perencanaan'], 2, ',', '.'); ?>%</td>
        <td class="text-center text-blue"><?php echo number_format((float)$pemenuhan['pengukuran'], 2, ',', '.'); ?>%</td>
        <td class="text-center text-blue"><?php echo number_format((float)$pemenuhan['pelaporan'], 2, ',', '.'); ?>%</td>
        <td class="text-center text-blue" style="border-right: 2px solid #dee2e6;"><?php echo number_format((float)$pemenuhan['evaluasi'], 2, ',', '.'); ?>%</td>
        <td class="text-center" style="border-right: 2px solid #dee2e6;"></td>
        <td class="text-center"></td>
      </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
