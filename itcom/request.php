<?php
session_start();
if (! isset($_SESSION['username'])) { // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
}
$title  = "Request IT";
include '../nyambung.php';
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../pretel/head.php'; ?>
<style>
    .upload-area {
        border: 2px dashed #4e73df;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        background: #f8f9fc;
        cursor: pointer;
        transition: 0.3s;
    }

    .upload-area:hover {
        background: #eaecf4;
        border-color: #2e59d9;
    }

    .preview-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .preview-item {
        position: relative;
        width: 100px;
        height: 100px;
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .preview-item .remove-btn {
        position: absolute;
        top: 0;
        right: 0;
        background: rgba(255, 0, 0, 0.7);
        color: white;
        border: none;
        font-size: 12px;
        cursor: pointer;
        padding: 2px 5px;
    }
</style>

<body id="page-top">
    <div id="wrapper"><!-- Page Wrapper -->
        <?php include '../pretel/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column"> <!-- Content Wrapper -->
            <div id="content"> <!-- Main Content -->
                <?php include '../pretel/topbar.php'; ?>
                <div class="container-fluid"><!-- Begin Page Content -->
                    <!-- Judul Halaman -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-primary"><?= $title ?></h1>
                        <h6 class="m-0 font-weight-bold text-danger">Manage and track technical issues</h6>
                    </div>
                    <div class="row"> <!-- ISINE -->
                        <?php
                        // generate nomor tiket
                        $no_ticket = "TCK-" . date("Ymd") . "-" . rand(1000, 9999);
                        ?>

                        <div class="container-fluid">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="<?php echo $site; ?>/index.php">Dashboard</a>
                                </li>
                                <li class="breadcrumb-item active">Tambah Request</li>
                            </ol>

                            <div class="card mb-3">
                                <div class="card-header font-weight-bold bg-primary text-white">
                                    <i class="fas fa-plus-circle"></i> Buat Tiket Request Baru

                                </div>
                                <div class="card-body">
                                    <div id="alert-container">
                                        <?php if (isset($_GET['alert'])): ?>
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <strong>Gagal!</strong> <?= htmlspecialchars($_GET['alert']); ?>
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <form id="formTicket">
                                        <input type="hidden" name="act" value="add">
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">No Tiket</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control " name="no_ticket" value="<?= $no_ticket ?>" readonly>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Judul </label>
                                            <div class="col-sm-10">
                                                <input type="text" name="judul" class="form-control" placeholder="Contoh: Gagal bridging BPJS atau Printer Macet" required>
                                            </div>
                                        </div>


                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Lokasi </label>
                                            <div class="col-sm-10">
                                                <input type="text" name="unit" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Kategori</label>
                                            <div class="col-sm-10">
                                                <select name="kategori" class="form-control" required>
                                                    <option value="">-- Pilih Kategori --</option>
                                                    <option value="Hardware">Hardware</option>
                                                    <option value="Software">Software</option>
                                                    <option value="Jaringan">Jaringan</option>
                                                    <option value="Koreksi data">Koreksi Data</option>
                                                    <option value="Update aplikasi">Update Aplikasi</option>
                                                    <option value="Pengajuan aplikasi baru">Pengajuan Aplikasi Baru</option>
                                                    <option value="Mapping data">Mapping Data</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Prioritas</label>
                                            <div class="col-sm-10">
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="prioHigh" name="prioritas" value="High" class="custom-control-input" required>
                                                    <label class="custom-control-label text-danger font-weight-bold" for="prioHigh">
                                                        High (Cito)
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="prioMedium" name="prioritas" value="Medium" class="custom-control-input">
                                                    <label class="custom-control-label text-warning font-weight-bold" for="prioMedium">
                                                        Medium
                                                    </label>
                                                </div>

                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input type="radio" id="prioLow" name="prioritas" value="Low" class="custom-control-input">
                                                    <label class="custom-control-label text-success font-weight-bold" for="prioLow">
                                                        Low
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Deskripsi Masalah</label>
                                            <div class="col-sm-10">
                                                <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan detail kendala Anda..." required></textarea>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Lampiran</label>
                                            <div class="col-sm-10">
                                                <div class="upload-area" id="dropzone">
                                                    <i class="fas fa-cloud-upload-alt fa-3x text-primary"></i>
                                                    <p class="mb-0">Choose Files, Drop Files, or **Paste Print Screen Image** here</p>
                                                    <small class="text-muted">** allow multiple files ** Image (max 2MB), Document PDF/Word/Excel/PPT (max 2MB)</small>
                                                    <input type="file" name="lampiran[]" id="fileInput" multiple class="d-none" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                                                </div>
                                                <div class="preview-container" id="previewContainer"></div>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold">Status Awal</label>
                                            <div class="col-sm-4">
                                                <input type="text" class="form-control" value="Pending" readonly name="status">
                                                <small class="text-muted text-italic">*Tiket baru otomatis berstatus Pending</small>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label font-weight-bold"></label>
                                            <div class="col-sm-10">
                                                <button type="submit" name="submit" class="btn btn-primary shadow-sm">
                                                    <i class="fas fa-save"></i> Kirim Permintaan
                                                </button>
                                                <a href="<?php echo $site; ?>index.php" class="btn btn-secondary shadow-sm">Batal</a>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>


                        <?php

                        $id_user = $_SESSION['id_user'];

                        $query = mysqli_query($koneksi, "SELECT * FROM itrsi_comit.tickets 
                    WHERE created_by='$id_user'
                    ORDER BY created_at DESC ");

                        ?>

                        <div class="container-fluid">

                            <?php while ($row = mysqli_fetch_array($query)) { ?>

                                <div class="card shadow-sm mb-3 border-left-<?=
                                                                            $row['status'] == 'Pending' ? 'secondary' : ($row['status'] == 'On Progress' ? 'info' : 'success') ?>">

                                    <div class="card-body">

                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="text-muted">
                                                <a href="user_tracking.php?no_ticket=<?= $row['no_ticket'] ?>" target="_blank" class="text-decoration-none text-info font-weight-bold">
                                                    <i class="fas fa-search-location mr-1"></i><?= $row['no_ticket'] ?>
                                                </a>
                                            </small>

                                            <div>
                                                <span class="badge badge-<?=
                                                                            $row['status'] == 'Pending' ? 'secondary' : ($row['status'] == 'On Progress' ? 'info' : 'success') ?>">
                                                    <?= strtoupper($row['status']) ?>
                                                </span>

                                                <span class="badge badge-<?=
                                                                            $row['prioritas'] == 'High' ? 'danger' : ($row['prioritas'] == 'Medium' ? 'warning' : 'success') ?>">
                                                    <?= strtoupper($row['prioritas']) ?>
                                                </span>
                                            </div>
                                        </div>

                                        <h5 class="font-weight-bold mb-2">
                                            <a href="request_detail.php?id=<?= $row['id_ticket'] ?>" class="text-decoration-none text-dark">
                                                <?= $row['judul'] ?>
                                            </a>
                                        </h5>

                                        <div class="text-muted small">
                                            <i class="fas fa-hospital"></i> <?= $row['unit'] ?> &nbsp;
                                            <i class="fas fa-user"></i> <?= $row['nama'] ?> &nbsp;
                                            <i class="far fa-clock"></i> <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                                        </div>

                                    </div>
                                </div>

                            <?php } ?>

                        </div>

                    </div><!-- NUTUP-->
                </div><!-- /.container-fluid end content-->
            </div> <!-- End of Main Content -->
            <?php include '../pretel/footer.php'; ?><!-- Footer -->

        </div> <!-- End of Content Wrapper -->
    </div> <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button dan Logout Modal-->
    <?php include '../pretel/ndisor.php'; ?>
    <script>
        let container = new DataTransfer();
        const fileInput = document.getElementById('fileInput');
        const previewContainer = document.getElementById('previewContainer');
        const dropzone = document.getElementById('dropzone');

        dropzone.addEventListener('click', () => fileInput.click());

        dropzone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropzone.classList.add('bg-light', 'border-primary');
        });

        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('bg-light', 'border-primary');
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropzone.classList.remove('bg-light', 'border-primary');
            handleFiles(e.dataTransfer.files);
        });

        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        //paste print screen input files
        document.addEventListener('paste', function(e) {
            const items = (e.clipboardData || e.originalEvent.clipboardData).items; //
            let pasteFiles = [];

            for (let i = 0; i < items.length; i++) {
                if (items[i].kind === 'file' && items[i].type.indexOf('image/') !== -1) {
                    const blob = items[i].getAsFile();

                    const fileName = `clipboard_${new Date().getTime()}.png`;
                    const file = new File([blob], fileName, {
                        type: items[i].type
                    });

                    pasteFiles.push(file);
                }
            }

            if (pasteFiles.length > 0) {
                handleFiles(pasteFiles); 
            }
        });

        //cek img*/document max 2mb
        function handleFiles(newFiles) {
            const allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
            const imgExtensions = ['jpg', 'jpeg', 'png'];

            Array.from(newFiles).forEach(file => {
                const ext = file.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(ext)) {
                    alert(`File "${file.name}" is not allowed!!`);
                    return;
                }

                if (!imgExtensions.includes(ext)) {
                    if (file.size > 2 * 1024 * 1024) {
                        alert(`Gagal! File dokumen "${file.name}" terlalu besar. Maksimal 2MB.`);
                        return;
                    }
                } else {
                    if (file.size > 5 * 1024 * 1024) {
                        alert(`Gagal! File gambar "${file.name}" terlalu besar untuk diproses.`);
                        return;
                    }
                }

                const isDuplicate = Array.from(container.files).some(f => f.name === file.name && f.size === file.size);
                if (!isDuplicate) {
                    container.items.add(file);
                }
            });
            updateInputAndPreview();
        }

        function updateInputAndPreview() {
            fileInput.files = container.files;
            previewContainer.innerHTML = '';

            Array.from(container.files).forEach((file, index) => {
                const ext = file.name.split('.').pop().toLowerCase();
                let icon = 'fa-file-alt';
                if (['jpg', 'jpeg', 'png'].includes(ext)) icon = 'fa-file-image text-success';
                if (['pdf'].includes(ext)) icon = 'fa-file-pdf text-danger';
                if (['doc', 'docx'].includes(ext)) icon = 'fa-file-word text-primary';

                const html = `
            <div class="alert alert-light border d-flex justify-content-between align-items-center mb-2 p-2 w-100 shadow-sm">
                <div class="text-truncate mr-2">
                    <i class="fas ${icon} mr-2"></i> 
                    <span class="small font-weight-bold">${file.name}</span> 
                    <small class="text-muted">(${(file.size / 1024).toFixed(1)} KB)</small>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeFile(${index})">
                    <i class="fas fa-times"></i>
                </button>
            </div>`;
                previewContainer.insertAdjacentHTML('beforeend', html);
            });
        }

        function removeFile(index) {
            const newContainer = new DataTransfer();
            Array.from(container.files).forEach((file, i) => {
                if (i !== index) newContainer.items.add(file);
            });
            container = newContainer;
            updateInputAndPreview();
        }

        function compressImage(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = (event) => {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        let width = img.width;
                        let height = img.height;
                        const max_size = 1280;

                        if (width > height) {
                            if (width > max_size) {
                                height *= max_size / width;
                                width = max_size;
                            }
                        } else {
                            if (height > max_size) {
                                width *= max_size / height;
                                height = max_size;
                            }
                        }
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);

                        canvas.toBlob((blob) => {
                            resolve(blob);
                        }, 'image/jpeg', 0.7);
                    };
                    img.onerror = (err) => reject(err);
                };
                reader.onerror = (err) => reject(err);
            });
        }

        $('#formTicket').on('submit', async function(e) {
            e.preventDefault();

            const btnSubmit = $(this).find('button[type="submit"]');
            const originalBtnText = btnSubmit.html();

            const formData = new FormData(this);

            formData.delete('lampiran[]');

            btnSubmit.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Processing...');

            try {
                const files = container.files;
                for (let i = 0; i < files.length; i++) {
                    let file = files[i];
                    let ext = file.name.split('.').pop().toLowerCase();

                    if (['jpg', 'jpeg', 'png'].includes(ext) && file.size > 2 * 1024 * 1024) {
                        try {
                            const compressedBlob = await compressImage(file);
                            if (compressedBlob.size > 2 * 1024 * 1024) {
                                throw new Error(`Gambar "${file.name}" masih terlalu besar setelah dikompres.`);
                            }
                            const newFileName = file.name.replace(/\.[^/.]+$/, "") + ".jpg";
                            formData.append('lampiran[]', compressedBlob, newFileName);
                        } catch (err) {
                            showError(err.message);
                            return;
                        }
                    } else {
                        formData.append('lampiran[]', file);
                    }
                }

                $.ajax({
                    url: "request_act.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            // pesan sukses
                            $('#alert-container').html(`
                                <div class="alert alert-success border-left-success shadow alert-dismissible fade show">
                                    <i class="fas fa-check-circle mr-2"></i> 
                                    <strong>Success!</strong> ${response.message}
                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                </div>
                            `);

                            $('#formTicket')[0].reset();

                            container = new DataTransfer();
                            updateInputAndPreview();

                            $('html, body').animate({
                                scrollTop: 0
                            }, 'slow');

                            btnSubmit.prop('disabled', false).html(originalBtnText);

                            setTimeout(() => {
                                location.reload();
                            }, 2000);

                        } else {
                            showError(response.message);
                        }
                    },
                    error: function(xhr) {
                        let errorMsg = "";

                        try {
                            const res = JSON.parse(xhr.responseText);
                            errorMsg = res.message;
                        } catch (e) {
                            if (xhr.status === 413) {
                                errorMsg = "File terlalu besar! Total file melebihi limit server.";
                            } else if (xhr.status === 404) {
                                errorMsg = "File tidak ditemukan.";
                            } else {
                                errorMsg = "kompresi gagal";
                            }
                        }
                        showError(errorMsg);
                    }
                });

                function showError(msg) {
                    $('#alert-container').html(`
                    <div class="alert alert-danger border-left-danger shadow alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Gagal!</strong> ${msg}
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                    `);
                    $('html, body').animate({
                        scrollTop: 0
                    }, 'slow');
                    btnSubmit.prop('disabled', false).html(originalBtnText);
                }

            } catch (error) {
                alert(error.message);
                btnSubmit.prop('disabled', false).html(originalBtnText);
            }
        });
    </script>
</body>

</html>