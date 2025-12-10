  <script src="https://cdnjs.cloudflare.com/ajax/libs/tablesort/5.2.1/tablesort.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/tablesort/5.2.1/sorts/tablesort.number.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Tablesort.extend('number', function(item) {
        return item.match(/^-?\d+[,\.]?\d*$/);
      }, function(a, b) {
        return parseFloat(a.replace(/,/g, '').replace('%', '')) - parseFloat(b.replace(/,/g, '').replace('%', ''));
      });

      Tablesort.extend('percentage', function(item) {
        return item.match(/^\d+(\.\d+)?%$/);
      }, function(a, b) {
        return parseFloat(a.replace('%', '')) - parseFloat(b.replace('%', ''));
      });

      new Tablesort(document.getElementById('table'));
    });
  </script>

	<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-">
          <div class="col-sm-5 col-7">
            <h1>Dokumen Evaluasi</h1>
          </div>
          <div class="col-sm-7 col-5">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dokumen Evaluasi</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
             <div class="card-header p-0">
                 <ul class="nav nav-pills">
                  <li class="nav-item">
                    <a class="nav-link active" href="#tab_dokumen" data-toggle="tab">
                      <i class="fas fa-copy"></i> Dokumen Evaluasi
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#tab_rekap" data-toggle="tab">
                      <i class="fas fa-chart-bar"></i> Rekap Nilai Komponen
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="#tab_perbandingan" data-toggle="tab">
                      <i class="fas fa-chart-line"></i> Perbandingan & Predikat
                    </a>
                  </li>
        </ul>

              </div>
              
            

              <!-- Tab Content -->
              <div class="tab-content">
                <!-- Tab 1: Dokumen Evaluasi -->
                <div class="tab-pane active" id="tab_dokumen">
              <div class="card-body table-responsive">
                <table id="table" style="width: 100%;" class="table table-bordered">
                  <thead class="thead-dark">
                    <tr>
                      <th class="text-center align-middle" style="width: 10px">No</th>
                      <th class="text-center align-middle" >Kode Unit</th>
                      <th class="text-center align-middle" >Nama Unit</th>
                      <th class="text-center align-middle">Progres Kriteria</th>
                      <th class="text-center align-middle" >Nilai Eva</th>
                      <?php if($this->session->userdata('id_role') == "4" || $this->session->userdata('id_role') == "3" || $this->session->userdata('id_role') == "7"): ?>
                      <th class="text-center align-middle" colspan="2" style="width: 120px">Berita Acara Evaluasi <?php echo $this->session->userdata('tahun'); ?></th>
                      <th class="text-center align-middle" colspan="2" style="width: 120px">Laporan Evaluasi Final <?php echo $this->session->userdata('tahun'); ?></th>
                      <?php endif; ?>
                      <?php if($this->session->userdata('id_role') == "2" || $this->session->userdata('id_role') == "6"): ?>
                      <th class="text-center align-middle" style="width: 120px">Berita Acara Evaluasi <?php echo $this->session->userdata('tahun'); ?></th>
                      <th class="text-center align-middle" style="width: 120px">Laporan Evaluasi Final <?php echo $this->session->userdata('tahun'); ?></th>
                      <?php endif; ?>
                      <th class="text-center align-middle" style="width: 120px">Status Evaluasi</th>
                      <?php if($this->session->userdata('id_role') == "4" || $this->session->userdata('id_role') == "3" || $this->session->userdata('id_role') == "7"): ?>
                      <th class="text-center align-middle" >Aksi</th>
                      <?php endif; ?>
                    </tr>
                  </thead>

                  <?php if($this->session->userdata('id_role') == "4" || $this->session->userdata('id_role') == "3" || $this->session->userdata('id_role') == "7"): ?>
                  <tbody>

                  <?php
                  	 $no = 1;
                  	 foreach ($unit3monev2 as $unt) : ?>
                    <tr>
                     	<td class="text-center"><?php echo $no++ ?> </td>
                    	<td title="<?php echo $unt['nm_unit']; ?>" class="text-center"><?php echo $unt['kd_unit']; ?></td>
                      <td style="width: 800px"><?php echo $unt['nm_unit']; ?></td>
                      <td class="text-center" style="width: 120px"><?php $format = number_format((float)$unt['persen'],2,",","."); echo $format; ?>%</td> 
                      <td class="text-center" style="width: 120px"><?php $format = number_format((float)$unt['totalnilai'],2,",","."); echo $format; ?></td>

                      <td class="text-center align-middle" style="width: 30px">
                        <?php if ($unt['status_data1'] == "0"): ?>
                        <div class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDataba<?php echo $unt['id_dok_ev']; ?>">Upload</div>
                       <?php endif; ?>
                     </td>

                     <td class="text-center align-middle" style="width: 30px">
                      <?php if ($unt['ba_ev'] != ""): ?>
                      <a class= "btn btn-secondary btn-xs" href="../assets/dok_ev/<?php echo $unt['ba_ev']; ?>" target="_blank">Preview</a>
                       <?php endif; ?>
                     </td>

						            <td class="text-center align-middle" style="width: 30px">
                          <?php if ($unt['status_data1'] == "0"): ?>
                          <div class= "btn btn-primary btn-xs" data-toggle="modal" data-target="#EditDatalap<?php echo $unt['id_dok_ev']; ?>">Upload</div>
                       <?php endif; ?>
                     </td>

                     <td class="text-center align-middle" style="width: 30px">
                      <?php if ($unt['lap_ev'] != ""): ?>
                      <a class= "btn btn-secondary btn-xs" href="../assets/dok_ev/<?php echo $unt['lap_ev']; ?>" target="_blank">Preview</a>
                       <?php endif; ?>
                     </td>
						     
                  <td class="text-center"><?php 
						       if ($unt['status_data1'] == "0"){echo "Draft";} elseif ($unt['status_data1'] == "1"){echo "Final";} else {echo "";}; ?></td>

                        <td class="text-center align-middle" style="width: 30px">
                          <?php if (($unt['status_data1'] == "0") && ($unt['ba_ev'] != "") && ($unt['lap_ev'] != "")): ?>
                          <div class= "btn btn-success btn-xs" data-toggle="modal" data-target="#EditData<?php echo $unt['id_dok_ev']; ?>"><i class="fas fa-edit"></i></div>
                       <?php endif; ?>
                     </td>
                      
                    </tr>
                   <?php endforeach; ?>

                  </tbody>
                  <?php endif; ?>

                  <?php if($this->session->userdata('id_role') == "2" || $this->session->userdata('id_role') == "6"): ?>
                  <tbody>

                  <?php
                     $no = 1;
                     foreach ($unit3monev2 as $unt) : ?>
                    <tr>
                      <td class="text-center"><?php echo $no++ ?> </td>
                      <td class="text-center"><?php echo $unt['kd_unit']; ?></td>
                      <td style="width: 900px"><?php echo $unt['nm_unit']; ?></td>
                      <td class="text-center" style="width: 120px"><?php $format = number_format((float)$unt['persen'],2,",","."); echo $format; ?>%</td> 
                      <td class="text-center" style="width: 120px"><?php $format = number_format((float)$unt['totalnilai'],2,",","."); echo $format; ?></td>
                      
                     <td class="text-center align-middle" style="width: 30px">
                      <?php if ($unt['ba_ev'] != ""): ?>
                      <a class= "btn btn-secondary btn-xs" href="../assets/dok_ev/<?php echo $unt['ba_ev']; ?>" target="_blank">Preview</a>
                       <?php endif; ?>
                     </td>

                        
                     <td class="text-center align-middle" style="width: 30px">
                      <?php if ($unt['lap_ev'] != ""): ?>
                      <a class= "btn btn-secondary btn-xs" href="../assets/dok_ev/<?php echo $unt['lap_ev']; ?>" target="_blank">Preview</a>
                       <?php endif; ?>
                     </td>
                 
                  <td class="text-center"><?php 
                   if ($unt['status_data1'] == "0"){echo "Draft";} elseif ($unt['status_data1'] == "1"){echo "Final";} else {echo "";}; ?></td>

                       
                    </tr>
                   <?php endforeach; ?>
                  </tbody>
                  <?php endif; ?>

                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                 
                </ul>
              </div>
              </div>
              <!-- End Tab 1: Dokumen Evaluasi -->

              <!-- Tab 2: Rekap Nilai Komponen -->
              <div class="tab-pane" id="tab_rekap">
                <style>
                  .table-rekap-komponen { margin-bottom: 0; }
                  .table-rekap-komponen thead th { font-size: 11px; font-weight: 600; padding: 8px 4px; vertical-align: middle; }
                  .table-rekap-komponen tbody td { font-size: 12px; padding: 8px 6px; }
                  .header-komponen { background-color: #e8eaed !important; color: #000 !important; font-weight: bold; font-size: 11px; }
                  .row-summary { background-color: #f8f9fa; font-weight: 600; }
                  .row-summary td { color: #000; }
                  .text-blue { color: #0066cc; font-weight: 600; }
                  .btn-export { margin-right: 5px; }
                  .export-buttons { margin-bottom: 15px; padding: 10px 15px; }
                </style>

                <div class="card-body p-0">
                  <h4 style="padding: 10px; color: green; font-weight: bold; text-align: center;">TAB REKAP NILAI KOMPONEN AKTIF</h4>
                  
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
              </div>
              <!-- End Tab 2 -->

              <!-- Tab 3: Perbandingan & Predikat -->
              <div class="tab-pane" id="tab_perbandingan">
                <?php $this->load->view('v_dok_ev_perbandingan'); ?>
              </div>
              <!-- End Tab 3 -->

              </div>
              <!-- End Tab Content -->
            </div>
            <!-- /.card -->

            
          </div>
          <!-- /.col -->
          

        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


	








<!-- Modal Edit -->
<?php $no = 0; 
foreach ($unit3monev as $unt) : ?>
<div class="modal fade" id="EditData<?php echo $unt['id_dok_ev']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ubah Status Evaluasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

      	<?php echo form_open_multipart('dok_ev/update_data'); ?>
       
        	 
        	<input type="hidden" name="id_dok_ev" value="<?php echo $unt['id_dok_ev']; ?>">

        	
        	
          <div  class="row">
        	<div class="form-group col-md-12">
     		 <label for="inputState">Status Evaluasi</label>
      			<select id="inputState" name="status_data1" class="form-control" value="<?php 
						  if ($unt['status_data1'] == "0"){echo "Draft";} elseif ($unt['status_data1'] == "1"){echo "Final";} else {echo "";}; ?>">
        		<option hidden="true" value="<?php echo $unt['status_data1']; ?>"><?php 
						  if ($unt['status_data1'] == "0"){echo "Draft";} elseif ($unt['status_data1'] == "1"){echo "Final";} else {echo "";}; ?></option>
        		<option <?php 
              if ($unt['status_data1'] == "0"){echo "";} elseif ($unt['status_data1'] == "1"){echo "Hidden";} else {echo "Hidden";}; ?> value="0">Draft</option>
        		<option value="1">Final</option>
      			</select>
            </div>
   				 </div>
           
        	

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
        	
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>


<!-- Modal Edit Laporan-->
<?php $no = 0; 
foreach ($unit3monev as $unt) : ?>
<div class="modal fade" id="EditDatalap<?php echo $unt['id_dok_ev']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Laporan Evaluasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('dok_ev/update_data2'); ?>
       
           
          <input type="hidden" name="id_dok_ev" value="<?php echo $unt['id_dok_ev']; ?>">

          
            <div class="row">
            <div class="form-group col-md-12">
            <label>Upload Laporan Evaluasi</label>
            <input type="file" name="lap_ev" class="form-control" value="<?php echo $unt['lap_ev']; ?>">
          </div>
           </div>
           <div class="row">
                <div class="col-md-12">
                  <label>*Keterangan</label>
              <br>Max file size: 15MB
              <br>Format file: PDF
              <br>
              <br>
          </div>
          </div>
          

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>


<!-- Modal Edit BA-->
<?php $no = 0; 
foreach ($unit3monev as $unt) : ?>
<div class="modal fade" id="EditDataba<?php echo $unt['id_dok_ev']; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">BA Evaluasi</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <?php echo form_open_multipart('dok_ev/update_data3'); ?>
       
           
          <input type="hidden" name="id_dok_ev" value="<?php echo $unt['id_dok_ev']; ?>">

          
            <div class="row">
            <div class="form-group col-md-12">
            <label>Upload BA Evaluasi</label>
            <input type="file" name="ba_ev" class="form-control" value="<?php echo $unt['ba_ev']; ?>">
          </div>
           </div>
           <div class="row">
                <div class="col-md-12">
                  <label>*Keterangan</label>
              <br>Max file size: 15MB
              <br>Format file: PDF
              <br>
              <br>
          </div>
          </div>
          

        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
          
      <?php echo form_close(); ?>
      </div>

      
    </div>
  </div>
</div>
<?php endforeach; ?>









