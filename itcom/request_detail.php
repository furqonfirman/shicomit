<?php
if (session_status() == PHP_SESSION_NONE) session_start();
if (! isset($_SESSION['username'])) { // Jika tidak ada session username berarti dia belum login
    header("location: ../index.php"); // Kita Redirect ke halaman index.php karena belum login
}
$title  = "Tiket";
include '../nyambung.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($koneksi, "
    SELECT * FROM itrsi_comit.tickets WHERE id_ticket='$id'
"));
?>
<!DOCTYPE html>
<html lang="en">
<?php include '../pretel/head.php'; ?>

<body id="page-top">
    <div id="wrapper"><!-- Page Wrapper -->
        <?php include '../pretel/sidebar.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column"> <!-- Content Wrapper -->
            <div id="content"> <!-- Main Content -->
                <?php include '../pretel/topbar.php'; ?>
                <div class="container-fluid"><!-- Begin Page Content -->
                    <!-- Judul Halaman -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"><?= $title ?>:<?= $data['no_ticket'] ?></h1>
                    </div>
                    <div class="row"> <!-- ISINE -->

                        <div class="container-fluid">

                            <div class="card shadow mb-4">
                                <div class="card-header bg-primary text-white">
                                    <strong>No Tiket: </strong> <?= $data['no_ticket'] ?>
                                </div>

                                <div class="card-body">

                                    <form method="POST" action="request_act.php">
                                        <div class="form-group" action="request_update.php">
                                            <input type="hidden" name="act" value="update">
                                            <input type="hidden" name="id_ticket" value="<?= $id  ?>">

                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">Judul</label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="judul" class="form-control" value="<?= $data['judul'] ?>">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">Deskripsi Masalah</label>
                                                <div class="col-sm-10">
                                                    <textarea name="deskripsi" class="form-control" rows="5"><?= htmlspecialchars($data['deskripsi']) ?></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">Lokasi </label>
                                                <div class="col-sm-10">
                                                    <input type="text" name="unit" class="form-control" value="<?= $data['unit'] ?>">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">Kategori</label>
                                                <div class="col-sm-10">
                                                    <label>Kategori</label>
                                                    <select name="kategori" class="form-control" required>
                                                        <option value="">-- Pilih Kategori --</option>
                                                        <option value="Hardware" <?= ($data['kategori'] == 'Hardware') ? 'selected' : '' ?>>Hardware</option>
                                                        <option value="Software" <?= ($data['kategori'] == 'Software') ? 'selected' : '' ?>>Software</option>
                                                        <option value="Jaringan" <?= ($data['kategori'] == 'Jaringan') ? 'selected' : '' ?>>Jaringan</option>
                                                        <option value="Koreksi data" <?= ($data['kategori'] == 'Koreksi data') ? 'selected' : '' ?>>Koreksi Data</option>
                                                        <option value="Update aplikasi" <?= ($data['kategori'] == 'Update aplikasi') ? 'selected' : '' ?>>Update Aplikasi</option>
                                                        <option value="Pengajuan aplikasi baru" <?= ($data['kategori'] == 'Pengajuan aplikasi baru') ? 'selected' : '' ?>>Pengajuan Aplikasi Baru</option>
                                                        <option value="Mapping data" <?= ($data['kategori'] == 'Mapping data') ? 'selected' : '' ?>>Mapping Data</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">Prioritas</label>
                                                <div class="col-sm-10">

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio"
                                                            id="prioHigh"
                                                            name="prioritas"
                                                            value="High"
                                                            class="custom-control-input"
                                                            <?= ($data['prioritas'] == 'High') ? 'checked' : '' ?>
                                                            required>
                                                        <label class="custom-control-label text-danger font-weight-bold" for="prioHigh">
                                                            High (Cito)
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio"
                                                            id="prioMedium"
                                                            name="prioritas"
                                                            value="Medium"
                                                            class="custom-control-input"
                                                            <?= ($data['prioritas'] == 'Medium') ? 'checked' : '' ?>>
                                                        <label class="custom-control-label text-warning font-weight-bold" for="prioMedium">
                                                            Medium
                                                        </label>
                                                    </div>

                                                    <div class="custom-control custom-radio custom-control-inline">
                                                        <input type="radio"
                                                            id="prioLow"
                                                            name="prioritas"
                                                            value="Low"
                                                            class="custom-control-input"
                                                            <?= ($data['prioritas'] == 'Low') ? 'checked' : '' ?>>
                                                        <label class="custom-control-label text-success font-weight-bold" for="prioLow">
                                                            Low
                                                        </label>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">
                                                    <i class="fas fa-paperclip"></i> Lampiran
                                                </label>

                                                <div class="col-sm-10">
                                                    <div class="row">
                                                        <?php
                                                        if (!empty($data['lampiran'])) {
                                                            $files = explode(',', $data['lampiran']);

                                                            foreach ($files as $file) {
                                                                $file = trim($file);
                                                                if (empty($file)) continue;

                                                                $path = $site . '/itcom/uploads/ticket/' . $file;
                                                                $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));

                                                                // Konfigurasi Icon & Warna
                                                                $icon = 'fa-file-alt text-secondary';
                                                                if ($ext == 'pdf') $icon = 'fa-file-pdf text-danger';
                                                                elseif (in_array($ext, ['doc', 'docx'])) $icon = 'fa-file-word text-primary';
                                                                elseif (in_array($ext, ['xls', 'xlsx'])) $icon = 'fa-file-excel text-success';
                                                                elseif (in_array($ext, ['ppt', 'pptx'])) $icon = 'fa-file-powerpoint text-warning';
                                                        ?>
                                                                <div class="col-xl-3 col-md-4 col-sm-6 mb-3">
                                                                    <div class="card h-100 shadow-sm border-left-primary">
                                                                        <div class="card-body p-3 d-flex flex-column">

                                                                            <div class="text-center d-flex align-items-center justify-content-center bg-light rounded mb-3"
                                                                                style="height: 120px; overflow: hidden;">

                                                                                <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) { ?>
                                                                                    <a href="<?= $path ?>" target="_blank" class="w-100 h-100">
                                                                                        <img src="<?= $path ?>"
                                                                                            class="img-fluid"
                                                                                            style="width: 100%; height: 100%; object-fit: cover;">
                                                                                    </a>
                                                                                <?php } else { ?>
                                                                                    <i class="fas <?= $icon ?> fa-4x"></i>
                                                                                <?php } ?>

                                                                            </div>

                                                                            <div class="text-center mb-3 flex-grow-1">
                                                                                <p class="small font-weight-bold text-dark mb-0 text-truncate-2"
                                                                                    title="<?= $file ?>"
                                                                                    style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 38px; line-height: 19px;">
                                                                                    <?= $file ?>
                                                                                </p>
                                                                            </div>

                                                                            <a href="<?= $path ?>" target="_blank" class="btn btn-sm btn-block btn-outline-primary shadow-sm">
                                                                                <i class="fas fa-external-link-alt mr-1"></i> Open File
                                                                            </a>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php
                                                            } // End Foreach
                                                        } else {
                                                            ?>
                                                            <div class="col-12">
                                                                <div class="alert alert-light border shadow-sm">
                                                                    <i class="fas fa-info-circle mr-2"></i> No attachments available.
                                                                </div>
                                                            </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold"> <i class="fas fa-paperclip"></i> Lampiran</label>



                                                <?php if (!empty($data['lampiran'])) {

                                                    $file = $data['lampiran'];
                                                    $path = $site . '/itcom/uploads/ticket/' . $file;
                                                    $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                ?>
                                                    <div class="col-sm-10">
                                                        <div class="card shadow-sm">
                                                            <div class="card-body text-center">

                                                                <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) { ?>
                                                                    <a href="<?= $path ?>" target="_blank">
                                                                        <img src="<?= $path ?>"
                                                                            class="img-fluid rounded mb-2"
                                                                            style="max-height:200px; object-fit:cover;">
                                                                    </a>
                                                                <?php } else { ?>
                                                                    
                                                                    <i class="fas fa-file-alt fa-4x text-secondary mb-3"></i>
                                                                <?php } ?>

                                                                <div class="small text-truncate mb-2" title="<?= $file ?>">
                                                                    <?= $file ?>
                                                                </div>

                                                                <a href="<?= $path ?>" target="_blank"
                                                                    class="btn btn-sm btn-outline-primary">
                                                                    <i class="fas fa-eye"></i> Buka Lampiran
                                                                </a>

                                                            </div>
                                                        </div>

                                                    </div>


                                                <?php } else { ?>

                                                    <div class="alert alert-light border mt-3">
                                                        <i class="fas fa-info-circle"></i> Tidak ada lampiran
                                                    </div>

                                                <?php } ?>
                                            </div> -->

                                            <div class="form-group row">
                                                <label class="col-sm-2 col-form-label font-weight-bold">Status Awal</label>
                                                <div class="col-sm-4">
                                                    <select name="status" class="form-control" disabled>
                                                        <option value="Pending" <?= ($data['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                                                        <option value="On Progress" <?= ($data['status'] == 'On Progress') ? 'selected' : '' ?>>On Progress</option>
                                                        <option value="Resolved" <?= ($data['status'] == 'Resolved') ? 'selected' : '' ?>>Resolved</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <?php
                                            $idunit_pegawai = $_SESSION['unitId'];
                                            //echo $idunit_pegawai;	
                                            if ($idunit_pegawai == '13') {
                                                # code...
                                                $input_status = "";
                                            } else {
                                                # code...
                                                $input_status = "disabled";
                                            }
                                            ?>

                                            <!-- <button type="submit" name="submit" class="btn btn-success">
                                                <i class="fas fa-save"></i> Update
                                            </button> -->
                                            <button type="submit" name="submit"
                                                class="btn <?= ($row['status'] != 'Pending') ? 'btn-success' : 'btn-success'; ?>"
                                                <?= ($row['status'] != 'Pending') ? 'disabled' : ''; ?>
                                                title="<?= ($row['status'] != 'Pending') ? 'Ticket sudah diproses tidak boleh dirubah' : 'Simpan Perubahan'; ?>">
                                                <i class="fas fa-save"></i> Update
                                            </button>

                                            <a href="request.php" class="btn btn-secondary">
                                                Kembali
                                            </a>

                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>










                    </div><!-- NUTUP-->
                </div><!-- /.container-fluid end content-->
            </div> <!-- End of Main Content -->
            <?php include '../pretel/footer.php'; ?><!-- Footer -->

        </div> <!-- End of Content Wrapper -->
    </div> <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button dan Logout Modal-->
    <?php include '../pretel/ndisor.php'; ?>
</body>

</html>