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
                                    <form action="request_act.php" method="POST" enctype="multipart/form-data">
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
                                                <input type="file" name="lampiran" class="form-control-file" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                                                <small class="text-muted">
                                                    * Opsional (jpg / png, max 2MB)
                                                </small>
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
</body>

</html>