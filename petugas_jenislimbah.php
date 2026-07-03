<?php
include('_config.php');
$_SESSION['url'] = 'jenis_limbah'; // Bisa tambahkan menu ini di _admin_header.php
include('_admin_header.php');
?>

<div class="card">
    <h4 class="card-header">Manajemen Jenis Limbah (Kategori)</h4>
    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary" onclick="showCreateModal()">Tambah Jenis Baru</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Jenis Limbah</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Jenis Limbah</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="jenisForm">
                <div class="modal-body">
                    <input type="hidden" id="id_jenis" name="id_jenis">
                    <input type="hidden" id="action" name="action" value="create">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Kategori Limbah</label>
                        <input type="text" class="form-control" id="nama_jenis" name="nama_jenis" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include('_admin_footer.php'); ?>

<script>
$(document).ready(function() {
    loadData();

    // Submit Form (Create / Update)
    $('#jenisForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: 'petugas_jenislimbah_api.php',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if(res.status == 'success') {
                    $('#formModal').modal('hide');
                    Swal.fire('Berhasil!', 'Data tersimpan.', 'success');
                    loadData();
                }
            }
        });
    });
});

// Read Data
function loadData() {
    $.ajax({
        url: 'petugas_jenislimbah_api.php',
        type: 'GET',
        data: { action: 'read' },
        dataType: 'json',
        success: function(res) {
            let html = '';
            if(res.data.length > 0) {
                $.each(res.data, function(i, item) {
                    html += `<tr>
                        <td>${i + 1}</td>
                        <td>${item.nama_jenis}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="showEditModal(${item.id_jenis}, '${item.nama_jenis}')">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteData(${item.id_jenis})">Hapus</button>
                        </td>
                    </tr>`;
                });
            } else {
                html = `<tr><td colspan="3" class="text-center">Belum ada data</td></tr>`;
            }
            $('#tableBody').html(html);
        }
    });
}

function showCreateModal() {
    $('#jenisForm')[0].reset();
    $('#id_jenis').val('');
    $('#action').val('create');
    $('#modalTitle').text('Tambah Jenis Limbah');
    $('#formModal').modal('show');
}

function showEditModal(id, nama) {
    $('#id_jenis').val(id);
    $('#nama_jenis').val(nama);
    $('#action').val('update');
    $('#modalTitle').text('Edit Jenis Limbah');
    $('#formModal').modal('show');
}

function deleteData(id) {
    Swal.fire({
        title: 'Yakin hapus data ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'petugas_jenislimbah_api.php',
                type: 'POST',
                data: { action: 'delete', id_jenis: id },
                dataType: 'json',
                success: function(res) {
                    if(res.status == 'success') {
                        Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
                        loadData();
                    } else {
                        Swal.fire('Gagal!', res.message, 'error');
                    }
                }
            });
        }
    });
}
</script>