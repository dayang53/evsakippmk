<!DOCTYPE html>
<html lang="en">
<head>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/tablesort/5.2.1/tablesort.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/tablesort/5.2.1/sorts/tablesort.number.min.js"></script>
  <style>
    .table-header-info {
      background-color: #f8f9fa;
      padding: 15px;
      margin-bottom: 20px;
      border-left: 4px solid #007bff;
    }
    .table-header-info p {
      margin: 5px 0;
      font-size: 14px;
    }
    .table-header-info strong {
      color: #007bff;
    }
    .table-responsive {
      overflow-x: auto;
    }
    .table th {
      background-color: #343a40;
      color: white;
      text-align: center;
      vertical-align: middle;
      font-size: 12px;
      padding: 8px;
    }
    .table td {
      font-size: 12px;
      padding: 6px;
    }
    .kategori-badge {
      display: inline-block;
      padding: 4px 8px;
      border-radius: 4px;
      font-weight: bold;
      font-size: 11px;
    }
    .kategori-AA { background-color: #28a745; color: white; }
    .kategori-A { background-color: #5cb85c; color: white; }
    .kategori-BB { background-color: #17a2b8; color: white; }
    .kategori-B { background-color: #5bc0de; color: white; }
    .kategori-CC { background-color: #ffc107; color: black; }
    .kategori-C { background-color: #f0ad4e; color: black; }
    .kategori-D { background-color: #dc3545; color: white; }
    .positive-change { color: #28a745; font-weight: bold; }
    .negative-change { color: #dc3545; font-weight: bold; }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
<script src="<?php echo base_url() ?>assets/plugins/jquery/jquery.min.js"></script>
	<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Nilai Hasil Evaluasi</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Nilai Hasil Evaluasi</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        
        <!-- Tabel 1: Nilai Hasil Evaluasi Per Unit dengan Detail Komponen -->
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Nilai Hasil Evaluasi Per Unit - Detail Komponen</strong></h3>
              </div>
              
              <div class="table-header-info">
                <p><strong>Informasi:</strong> Tabel ini menampilkan rekap nilai evaluasi per unit dengan breakdown per komponen (Perencanaan, Pengukuran, Pelaporan, Evaluasi) dan kategori hasil evaluasi.</p>
              </div>

              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table id="table1" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th style="width: 40px">No</th>
                      <th style="width: 200px">Unit Kerja</th>
                      <th colspan="5" style="background-color: #6c757d;">NILAI PER KOMPONEN</th>
                      <th rowspan="2" style="width: 80px">Nilai</th>
                      <th rowspan="2" style="width: 80px">Kategori</th>
                    </tr>
                    <tr>
                      <th></th>
                      <th></th>
                      <th style="width: 100px; background-color: #6c757d;">Perencanaan</th>
                      <th style="width: 100px; background-color: #6c757d;">Pengukuran</th>
                      <th style="width: 100px; background-color: #6c757d;">Pelaporan</th>
                      <th style="width: 100px; background-color: #6c757d;">Evaluasi</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                    $no = 1;
                    foreach ($nilai_komponen as $nk) : 
                  ?>
                    <tr>
                      <td class="text-center"><?php echo $no++; ?></td>
                      <td><?php echo $nk['nm_unit']; ?></td>
                      <td class="text-center"><?php echo number_format((float)$nk['perencanaan'], 2, ',', '.'); ?></td>
                      <td class="text-center"><?php echo number_format((float)$nk['pengukuran'], 2, ',', '.'); ?></td>
                      <td class="text-center"><?php echo number_format((float)$nk['pelaporan'], 2, ',', '.'); ?></td>
                      <td class="text-center"><?php echo number_format((float)$nk['evaluasi'], 2, ',', '.'); ?></td>
                      <td class="text-center"><strong><?php echo number_format((float)$nk['nilai'], 2, ',', '.'); ?></strong></td>
                      <td class="text-center">
                        <span class="kategori-badge kategori-<?php echo $nk['kategori']; ?>">
                          <?php echo $nk['kategori']; ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  
                  <!-- Rata-rata Row -->
                  <tr style="background-color: #e9ecef; font-weight: bold;">
                    <td colspan="2" class="text-center">Rata-Rata</td>
                    <td class="text-center"><?php echo number_format((float)$rata_rata['perencanaan'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$rata_rata['pengukuran'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$rata_rata['pelaporan'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$rata_rata['evaluasi'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$rata_rata['nilai'], 2, ',', '.'); ?></td>
                    <td></td>
                  </tr>
                  
                  <!-- Bobot Row -->
                  <tr style="background-color: #d1ecf1; font-weight: bold;">
                    <td colspan="2" class="text-center">Bobot</td>
                    <td class="text-center"><?php echo number_format((float)$bobot['perencanaan'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$bobot['pengukuran'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$bobot['pelaporan'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$bobot['evaluasi'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$bobot['total'], 2, ',', '.'); ?></td>
                    <td></td>
                  </tr>
                  
                  <!-- Pemenuhan Row -->
                  <tr style="background-color: #fff3cd; font-weight: bold;">
                    <td colspan="2" class="text-center">Pemenuhan</td>
                    <td class="text-center"><?php echo number_format((float)$pemenuhan['perencanaan'], 2, ',', '.'); ?>%</td>
                    <td class="text-center"><?php echo number_format((float)$pemenuhan['pengukuran'], 2, ',', '.'); ?>%</td>
                    <td class="text-center"><?php echo number_format((float)$pemenuhan['pelaporan'], 2, ',', '.'); ?>%</td>
                    <td class="text-center"><?php echo number_format((float)$pemenuhan['evaluasi'], 2, ',', '.'); ?>%</td>
                    <td class="text-center"><?php echo number_format((float)$pemenuhan['total'], 2, ',', '.'); ?>%</td>
                    <td></td>
                  </tr>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>

        <!-- Tabel 2: Hasil Evaluasi dengan Perbandingan Tahun -->
        <div class="row mt-4">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title"><strong>Hasil Evaluasi - Perbandingan Tahun</strong></h3>
              </div>
              
              <div class="table-header-info">
                <p><strong>Informasi:</strong> Tabel ini menampilkan perbandingan hasil evaluasi antara tahun <?php echo ($this->session->userdata('tahun') - 1); ?> dan <?php echo $this->session->userdata('tahun'); ?>, termasuk prediksi kategori dan persentase perubahan.</p>
              </div>

              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table id="table2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th style="width: 40px">No</th>
                      <th style="width: 200px">Unit Kerja</th>
                      <th colspan="2" style="background-color: #6c757d;">Hasil Evaluasi</th>
                      <th rowspan="2" style="width: 80px">Prediksi</th>
                      <th rowspan="2" style="width: 100px">Kenaikan/<br>Penurunan</th>
                      <th rowspan="2" style="width: 80px">%</th>
                    </tr>
                    <tr>
                      <th></th>
                      <th></th>
                      <th style="width: 100px; background-color: #6c757d;"><?php echo ($this->session->userdata('tahun') - 1); ?></th>
                      <th style="width: 100px; background-color: #6c757d;"><?php echo $this->session->userdata('tahun'); ?></th>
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
                      <td class="text-center"><?php echo $no++; ?></td>
                      <td><?php echo $he['nm_unit']; ?></td>
                      <td class="text-center"><?php echo number_format((float)$he['nilai_2023'], 2, ',', '.'); ?></td>
                      <td class="text-center"><?php echo number_format((float)$he['nilai_2024'], 2, ',', '.'); ?></td>
                      <td class="text-center">
                        <span class="kategori-badge kategori-<?php echo $he['kategori']; ?>">
                          <?php echo $he['kategori']; ?>
                        </span>
                      </td>
                      <td class="text-center <?php echo $he['kenaikan'] >= 0 ? 'positive-change' : 'negative-change'; ?>">
                        <?php echo number_format((float)$he['kenaikan'], 2, ',', '.'); ?>
                      </td>
                      <td class="text-center <?php echo $he['persen'] >= 0 ? 'positive-change' : 'negative-change'; ?>">
                        <?php echo number_format((float)$he['persen'], 1, ',', '.'); ?>%
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  
                  <!-- Rata-rata Row -->
                  <?php 
                    $count = count($hasil_evaluasi);
                    $avg_2023 = $count > 0 ? $total_2023 / $count : 0;
                    $avg_2024 = $count > 0 ? $total_2024 / $count : 0;
                    $avg_kenaikan = $count > 0 ? $total_kenaikan / $count : 0;
                    $avg_persen = $avg_2023 > 0 ? (($avg_2024 - $avg_2023) / $avg_2023) * 100 : 0;
                  ?>
                  <tr style="background-color: #e9ecef; font-weight: bold;">
                    <td colspan="2" class="text-center">Rata-rata</td>
                    <td class="text-center"><?php echo number_format((float)$avg_2023, 2, ',', '.'); ?></td>
                    <td class="text-center"><?php echo number_format((float)$avg_2024, 2, ',', '.'); ?></td>
                    <td class="text-center">
                      <?php 
                        if ($avg_2024 >= 90) echo '<span class="kategori-badge kategori-AA">AA</span>';
                        elseif ($avg_2024 >= 80) echo '<span class="kategori-badge kategori-A">A</span>';
                        elseif ($avg_2024 >= 70) echo '<span class="kategori-badge kategori-BB">BB</span>';
                        elseif ($avg_2024 >= 60) echo '<span class="kategori-badge kategori-B">B</span>';
                        elseif ($avg_2024 >= 50) echo '<span class="kategori-badge kategori-CC">CC</span>';
                        elseif ($avg_2024 >= 30) echo '<span class="kategori-badge kategori-C">C</span>';
                        else echo '<span class="kategori-badge kategori-D">D</span>';
                      ?>
                    </td>
                    <td class="text-center <?php echo $avg_kenaikan >= 0 ? 'positive-change' : 'negative-change'; ?>">
                      <?php echo number_format((float)$avg_kenaikan, 2, ',', '.'); ?>
                    </td>
                    <td class="text-center <?php echo $avg_persen >= 0 ? 'positive-change' : 'negative-change'; ?>">
                      <?php echo number_format((float)$avg_persen, 1, ',', '.'); ?>%
                    </td>
                  </tr>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>

        <!-- Login Information Box -->
        <div class="row mt-4">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body" style="background-color: #f8f9fa;">
                <p style="margin: 5px 0;"><strong>Login - Dashboard - Sidebar - Dokumen Evaluasi</strong></p>
                <p style="margin: 5px 0;">Menampilkan fitur rekap serinci mungkin dan persentase perubahan nilai (AA, A, BB, B, CC, C, DD, D, EE, E, Belum Diisi)</p>
                <p style="margin: 10px 0 5px 0;"><strong>evsakip.kemenkopmk.go.id</strong></p>
                <p style="margin: 5px 0;">usr : evaluator</p>
                <p style="margin: 5px 0;">pass : 123456</p>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Initialize table sorting if needed
    if (typeof Tablesort !== 'undefined') {
      new Tablesort(document.getElementById('table1'));
      new Tablesort(document.getElementById('table2'));
    }
  });
</script>

</body>
</html>
