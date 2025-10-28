<?php
session_start();

// Use absolute path to avoid path issues
$root_path = dirname(dirname(dirname(__DIR__)));
require_once $root_path . '/config/database.php';
require_once $root_path . '/models/siswaModel.php';
require_once $root_path . '/models/presensiModel.php';

// Check guru role
check_role(['guru']);

$siswaModel = new SiswaModel();
$presensiModel = new PresensiModel();

$idKelas = $_GET['id_kelas'] ?? null;
$tanggal = $_GET['tanggal'] ?? null;
$idMapel = $_GET['id_mapel'] ?? null;

if (!$idKelas || !$tanggal || !$idMapel) {
    echo '<tr><td colspan="6" class="text-center text-danger">Parameter tidak valid!</td></tr>';
    exit;
}

// Get students in the selected class
$siswaKelas = $siswaModel->getSiswaByKelas($idKelas);

if (empty($siswaKelas)) {
    echo '<tr><td colspan="6" class="text-center text-muted">Tidak ada siswa di kelas ini</td></tr>';
} else {
    foreach ($siswaKelas as $index => $siswa) {
        // Check if attendance already exists
        $existingPresensi = $presensiModel->isPresensiExists($siswa['id_siswa'], $idMapel, $tanggal);
        
        echo '<tr>';
        echo '<td>' . htmlspecialchars($siswa['nis']) . '</td>';
        echo '<td>' . htmlspecialchars($siswa['nama']) . '</td>';
        
        if ($existingPresensi) {
            // Show existing attendance data
            $presensiData = $presensiModel->getPresensiBySiswa($siswa['id_siswa'], [
                'tanggal_mulai' => $tanggal,
                'tanggal_selesai' => $tanggal,
                'id_mata_pelajaran' => $idMapel
            ]);
            
            if (!empty($presensiData)) {
                $presensi = $presensiData[0];
                echo '<td><input type="time" class="form-control" name="presensi[' . $siswa['id_siswa'] . '][jam_masuk]" value="' . $presensi['jam_masuk'] . '"></td>';
                echo '<td><input type="time" class="form-control" name="presensi[' . $siswa['id_siswa'] . '][jam_keluar]" value="' . $presensi['jam_keluar'] . '"></td>';
                echo '<td>';
                echo '<select class="form-select" name="presensi[' . $siswa['id_siswa'] . '][status]">';
                echo '<option value="hadir"' . ($presensi['status'] == 'hadir' ? ' selected' : '') . '>Hadir</option>';
                echo '<option value="izin"' . ($presensi['status'] == 'izin' ? ' selected' : '') . '>Izin</option>';
                echo '<option value="sakit"' . ($presensi['status'] == 'sakit' ? ' selected' : '') . '>Sakit</option>';
                echo '<option value="alpa"' . ($presensi['status'] == 'alpa' ? ' selected' : '') . '>Alpa</option>';
                echo '</select>';
                echo '</td>';
                echo '<td><input type="text" class="form-control" name="presensi[' . $siswa['id_siswa'] . '][keterangan]" value="' . htmlspecialchars($presensi['keterangan']) . '" placeholder="Keterangan"></td>';
            }
        } else {
            // Show empty form for new attendance
            echo '<td><input type="time" class="form-control" name="presensi[' . $siswa['id_siswa'] . '][jam_masuk]" value="07:30"></td>';
            echo '<td><input type="time" class="form-control" name="presensi[' . $siswa['id_siswa'] . '][jam_keluar]" value="09:00"></td>';
            echo '<td>';
            echo '<select class="form-select" name="presensi[' . $siswa['id_siswa'] . '][status]">';
            echo '<option value="hadir" selected>Hadir</option>';
            echo '<option value="izin">Izin</option>';
            echo '<option value="sakit">Sakit</option>';
            echo '<option value="alpa">Alpa</option>';
            echo '</select>';
            echo '</td>';
            echo '<td><input type="text" class="form-control" name="presensi[' . $siswa['id_siswa'] . '][keterangan]" placeholder="Keterangan"></td>';
        }
        
        echo '</tr>';
    }
}
?>
