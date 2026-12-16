<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.1.4/dist/sweetalert2.min.css">
<script>
    <?= $this->session->flashdata('message'); ?>
</script>

<?php
// Contoh: data edit yang sudah tersimpan
$selected_prodi = isset($ekivalensi['kode_prodi']) ? $ekivalensi['kode_prodi'] : '';
$selected_kurikulum_baru = isset($ekivalensi['kurikulum_baru']) ? $ekivalensi['kurikulum_baru'] : '';
$selected_kurikulum_lama = isset($ekivalensi['kurikulum_lama']) ? $ekivalensi['kurikulum_lama'] : '';
?>

<div class="container">
    <div class="page-inner">
        <?php $this->load->view('admin/templates/breadcumb.php'); ?>

        <?php
        if (!empty(validation_errors())) : ?>
            <h6 class="btn btn-danger btn-sm"><?= validation_errors(); ?></h6>
        <?php
        endif; ?>

        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <h4 class="card-title"><?= $form; ?></h4>
                </div>
            </div>
            <form action="<?= base_url($action); ?>" method="post">
                <div class="card-body">
                    
					<div class="form-group">
						<label for="kode_prodi">Program Studi *</label>
						<select name="kode_prodi" class="form-control" id="kode_prodi" required>
							<option value="">Pilih prodi dibawah ini</option>
							<?php foreach ($prodi as $row) : ?>
								<option value="<?= $row['kode_prodi']; ?>"
									<?= ($row['kode_prodi'] == $selected_prodi) ? 'selected' : ''; ?>>
									<?= $row['nama_prodi']; ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="form-group">
						<label for="kurikulum_baru">Kurikulum Baru *</label>
						<div class="select2-input">
							<select id="kurikulum_baru" name="kurikulum_baru" class="form-control basic" required>
								<option value="">Pilih kurikulum baru dibawah ini</option>
							</select>
						</div>
					</div>

					<div class="form-group">
						<label for="kurikulum_lama">Kurikulum Lama *</label>
						<div class="select2-input">
							<select id="kurikulum_lama" name="kurikulum_lama" class="form-control basic" required>
								<option value="">Pilih kurikulum lama dibawah ini</option>
							</select>
						</div>
					</div>



                </div>
                <div class="card-footer">
                    <a href="<?= base_url($this->uri->segment(1)); ?>" class="btn btn-secondary" data-dismiss="modal">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    var selectedProdi = "<?= $selected_prodi; ?>";
    var selectedKurikulumBaru = "<?= $selected_kurikulum_baru; ?>";
    var selectedKurikulumLama = "<?= $selected_kurikulum_lama; ?>";
    
    if(selectedProdi != ''){
        $('#kode_prodi').val(selectedProdi);
        setTimeout(function(){
            $('#kode_prodi').trigger('change');
        }, 100);
    }
    
    $('#kode_prodi').on('change', function(){
        var kode_prodi = $(this).val();
        if(kode_prodi != ''){
            $.ajax({
                url: '<?= base_url("ekivalensi/get_kurikulum_baru_by_prodi"); ?>',
                method: 'POST',
                data: { kode_prodi: kode_prodi },
                dataType: 'json',
                success: function(response){
                    var htmlBaru = '<option value="">Pilih kurikulum baru dibawah ini</option>';
                    $.each(response, function(index, row){
                        htmlBaru += '<option value="'+ row.kurikulum_id +'">'+ row.nama +' - '+ row.mulai_berlaku +'</option>';
                    });
                    $('#kurikulum_baru').html(htmlBaru);
                    if(selectedKurikulumBaru != ''){
                        $('#kurikulum_baru').val(selectedKurikulumBaru).trigger('change');
                    } else {
                        $('#kurikulum_lama').html('<option value="">Pilih kurikulum lama dibawah ini</option>');
                    }
                },
                error: function(xhr, status, error){
                    console.log('Terjadi kesalahan: ' + error);
                }
            });
        } else {
            $('#kurikulum_baru').html('<option value="">Pilih kurikulum baru dibawah ini</option>');
            $('#kurikulum_lama').html('<option value="">Pilih kurikulum lama dibawah ini</option>');
        }
    });
    
    $('#kurikulum_baru').on('change', function(){
        var kode_prodi = $('#kode_prodi').val();
        var kurikulum_baru = $(this).val();
        if(kode_prodi != '' && kurikulum_baru != ''){
            $.ajax({
                url: '<?= base_url("ekivalensi/get_kurikulum_lama_by_prodi"); ?>',
                method: 'POST',
                data: { kode_prodi: kode_prodi, kurikulum_baru: kurikulum_baru },
                dataType: 'json',
                success: function(response){
                    var htmlLama = '<option value="">Pilih kurikulum lama dibawah ini</option>';
                    $.each(response, function(index, row){
                        htmlLama += '<option value="'+ row.kurikulum_id +'">'+ row.nama +' - '+ row.mulai_berlaku +'</option>';
                    });
                    $('#kurikulum_lama').html(htmlLama);
                    if(selectedKurikulumLama != ''){
                        $('#kurikulum_lama').val(selectedKurikulumLama);
                    }
                },
                error: function(xhr, status, error){
                    console.log('Terjadi kesalahan: ' + error);
                }
            });
        } else {
            $('#kurikulum_lama').html('<option value="">Pilih kurikulum lama dibawah ini</option>');
        }
    });
});
</script>
