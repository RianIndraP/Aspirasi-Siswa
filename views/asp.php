<?php
include_once '../includes/header.php';

$query = "  SELECT  aspirasi.id_aspirasi, 
                    aspirasi.status, 
                    input_aspirasi.id_pelaporan AS ip, 
                    aspirasi.id_pelaporan AS ips, 
                    input_aspirasi.nis, 
                    siswa.kelas, 
                    input_aspirasi.id_kategori AS ik, 
                    kategori.ket_kategori, 
                    input_aspirasi.lokasi, 
                    input_aspirasi.ket, 
                    aspirasi.feedback,
                    input_aspirasi.created_at
            FROM input_aspirasi
            INNER JOIN siswa ON input_aspirasi.nis = siswa.nis 
            INNER JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori
            LEFT JOIN aspirasi ON input_aspirasi.id_pelaporan = aspirasi.id_pelaporan
            ORDER BY input_aspirasi.id_pelaporan DESC;";
$result = mysqli_query($conn, $query);
$aspirasi = [];

while ($row = mysqli_fetch_assoc($result)) {
    if (empty($row['status'])) {
        $row['status'] = 'menunggu';
    }
    $aspirasi[] = $row;
}

// ── Filter logic ──
$filter_bulan    = $_GET['bulan']   ?? '';
$filter_tahun    = $_GET['tahun']   ?? '';
$filter_tgl_dari = $_GET['dari']    ?? '';
$filter_tgl_smp  = $_GET['sampai']  ?? '';
$search_nis      = $_GET['nis']     ?? '';

$filtered = array_filter($aspirasi, function ($row) use (
    $filter_bulan,
    $filter_tahun,
    $filter_tgl_dari,
    $filter_tgl_smp,
    $search_nis,
    $is_admin,
) {
    $tglData = strtotime($row['created_at']);

    if ($is_admin && $filter_bulan) {
        if (date('m', $tglData) !== str_pad($filter_bulan, 2, '0', STR_PAD_LEFT)) {
            return false;
        }
    }

    if ($is_admin && $filter_tahun) {
        if (date('Y', $tglData) !== $filter_tahun) {
            return false;
        }
    }

    // 🔑 dari tanggal (00:00:00)
    if ($is_admin && $filter_tgl_dari) {
        $dari = strtotime($filter_tgl_dari . ' 00:00:00');
        if ($tglData < $dari) return false;
    }

    // 🔑 sampai tanggal (23:59:59)
    if ($is_admin && $filter_tgl_smp) {
        $sampai = strtotime($filter_tgl_smp . ' 23:59:59');
        if ($tglData > $sampai) return false;
    }

    if ($search_nis) {
        if (
            strpos($row['nis'], $search_nis) === false &&
            stripos($row['kelas'], $search_nis) === false &&
            stripos($row['ket_kategori'], $search_nis) === false
        ) {
            return false;
        }
    }

    return true;
});


// ── Statistik ──
$total    = count($aspirasi);
$menunggu = count(array_filter($aspirasi, fn($r) => $r['status'] === 'menunggu'));
$proses   = count(array_filter($aspirasi, fn($r) => $r['status'] === 'proses'));
$selesai  = count(array_filter($aspirasi, fn($r) => $r['status'] === 'selesai'));

?>

<main>

    <!-- ── Page Header ── -->
    <section class="form-hero">
        <div class="hero-badge"><span></span> <?= $is_admin ? 'Panel Admin' : 'Data Aspirasi' ?></div>
        <h1 class="hero-title" style="font-size:clamp(1.8rem,4vw,2.8rem); margin-bottom:0.5rem;">
            <?php if ($is_admin): ?>
                Kelola <span class="accent">Aspirasi</span>
            <?php else: ?>
                Aspirasi <span class="accent">Siswa</span>
            <?php endif; ?>
        </h1>
        <p class="hero-desc" style="margin-bottom:0; font-size:0.9rem;">
            <?= $is_admin
                ? 'Lihat, kelola, dan tindaklanjuti seluruh aspirasi yang masuk.'
                : 'Pantau status aspirasi yang telah disampaikan oleh seluruh siswa.' ?>
        </p>
    </section>

    <div class="section-divider"></div>

    <!-- ── Statistik (Admin Only) ── -->
    <?php if ($is_admin): ?>
        <section class="stats-section">
            <p class="mono-label">statistik aspirasi</p>
            <div class="stats-grid">

                <div class="stat-card">
                    <span class="stat-num"><?= $total ?></span>
                    <span class="stat-lbl">Total Masuk</span>
                </div>

                <div class="stat-card">
                    <span class="stat-num" style="color:#f0a500"><?= $menunggu ?></span>
                    <span class="stat-lbl">Menunggu</span>
                    <div class="stat-bar">
                        <div class="stat-fill" style="width:<?= $total ? round($menunggu / $total * 100) : 0 ?>%; background:#f0a500"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <span class="stat-num" style="color:#4db8ff"><?= $proses ?></span>
                    <span class="stat-lbl">Diproses</span>
                    <div class="stat-bar">
                        <div class="stat-fill" style="width:<?= $total ? round($proses / $total * 100) : 0 ?>%; background:#4db8ff"></div>
                    </div>
                </div>

                <div class="stat-card">
                    <span class="stat-num" style="color:var(--color-accent)"><?= $selesai ?></span>
                    <span class="stat-lbl">Selesai</span>
                    <div class="stat-bar">
                        <div class="stat-fill" style="width:<?= $total ? round($selesai / $total * 100) : 0 ?>%; background:var(--color-accent)"></div>
                    </div>
                </div>

            </div>
        </section>
        <div class="section-divider"></div>
    <?php endif; ?>

    <!-- ── Filter ── -->
    <section class="filter-section">
        <form method="GET" class="filter-form">

            <div class="filter-group" style="min-width:200px;">
                <label class="filter-label">Cari Kelas / NIS / Katgeori</label>
                <input type="text" name="nis" class="filter-input"
                    placeholder="NIS / Kelas (XII RPL 1) / Kategori" value="<?= htmlspecialchars($search_nis) ?>">
            </div>

            <?php if ($is_admin): ?>
                <div class="filter-group">
                    <label class="filter-label">Bulan</label>
                    <div class="sel-wrap">
                        <select name="bulan" class="filter-select">
                            <option value="">Semua Bulan</option>
                            <?php
                            $bl = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
                            foreach ($bl as $num => $nm) {
                                $sel = ($filter_bulan !== '' && str_pad($filter_bulan, 2, '0', STR_PAD_LEFT) === $num) ? 'selected' : '';
                                echo "<option value=\"$num\" $sel>$nm</option>";
                            } ?>
                        </select>
                        <span class="sel-arr">&#8595;</span>
                    </div>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Tahun</label>
                    <div class="sel-wrap">
                        <select name="tahun" class="filter-select">
                            <option value="">Semua Tahun</option>
                            <?php foreach (['2025', '2024', '2023'] as $y):
                                $sel = $filter_tahun === $y ? 'selected' : ''; ?>
                                <option value="<?= $y ?>" <?= $sel ?>><?= $y ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="sel-arr">&#8595;</span>
                    </div>
                </div>

                <div class="filter-group">
                    <label class="filter-label">Dari Tanggal</label>
                    <input type="date" name="dari" class="filter-input" value="<?= htmlspecialchars($filter_tgl_dari) ?>">
                </div>

                <div class="filter-group">
                    <label class="filter-label">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="filter-input" value="<?= htmlspecialchars($filter_tgl_smp) ?>">
                </div>
            <?php endif; ?>


            <div class="filter-actions">
                <button type="submit" class="btn-primary" style="white-space:nowrap; padding:0.6rem 1.25rem;">Terapkan &rarr;</button>
                <a href="asp.php" class="btn-outline">Reset</a>
            </div>

        </form>
    </section>

    <!-- ── Table ── -->
    <section class="table-section">

        <div class="table-meta">
            <span class="mono-label" style="margin:0; font-size:0.65rem;">
                <?= count($filtered) ?> aspirasi ditemukan
            </span>
        </div>

        <div class="tbl-wrap">
            <table class="asp-table">
                <thead>
                    <tr>
                        <?php if ($is_admin): ?>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                        <?php endif; ?>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Feedback</th>
                        <th>Tanggal</th>
                        <?php if ($is_admin): ?>
                            <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($filtered)): ?>
                        <tr>
                            <td colspan="<?= $is_admin ? 9 : 6 ?>" class="empty-cell">
                                <span>&#9632;</span>&nbsp; Tidak ada aspirasi yang ditemukan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($filtered as $row): ?>
                            <tr>
                                <?php if ($is_admin): ?>
                                    <td class="td-mono"><?= htmlspecialchars($row['nis']) ?></td>
                                    <td class="td-bold"><?= htmlspecialchars($row['kelas']) ?></td>
                                <?php endif; ?>

                                <td><span class="tag-kat"><?= htmlspecialchars($row['ket_kategori']) ?></span></td>
                                <td class="td-dim td-nowrap"><?= htmlspecialchars($row['lokasi']) ?></td>

                                <td class="td-break td-clip">
                                    <span title="<?= htmlspecialchars($row['ket']) ?>">
                                        <?= htmlspecialchars(mb_strimwidth($row['ket'], 0, 50, '…')) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="badge-s badge-<?= $row['status'] ?? 'menunggu' ?>">
                                        <?= ucfirst($row['status'] ?? 'menunggu') ?>
                                    </span>
                                </td>

                                <td class="td-clip">
                                    <?php if (!empty($row['feedback'])): ?>
                                        <span class="td-dim" title="<?= htmlspecialchars($row['feedback']) ?>">
                                            <?= htmlspecialchars(mb_strimwidth($row['feedback'], 0, 100, '…')) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="td-muted">—</span>
                                    <?php endif; ?>
                                </td>

                                <td class="td-mono td-nowrap"><?= date('d M Y', strtotime($row['created_at'])) ?></td>

                                <?php if ($is_admin): ?>
                                    <td>
                                        <button class="btn-aksi"
                                            onclick="openModal(<?= htmlspecialchars(json_encode($row)) ?>)">
                                            Kelola
                                        </button>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

<!-- ── Modal (Admin) ── -->
<?php if ($is_admin): ?>
    <div class="modal-bg" id="modalBg" onclick="closeModal()">
        <div class="modal-box" onclick="event.stopPropagation()">

            <div class="modal-head">
                <span class="mono-label" style="margin:0;">kelola aspirasi</span>
                <button class="modal-x" onclick="closeModal()">&#x2715;</button>
            </div>

            <form action="" method="POST" class="modal-body">
                <input type="hidden" name="id" id="m-id">

                <!-- Info aspirasi -->
                <div class="m-info" id="m-info"></div>

                <!-- Status -->
                <div class="fg">
                    <label class="fl">Ubah Status</label>
                    <div class="sel-wrap">
                        <select name="status" id="m-status" class="filter-select" style="background:var(--color-bg)">
                            <option value="menunggu">Menunggu</option>
                            <option value="proses">Diproses</option>
                            <option value="selesai">Selesai</option>
                        </select>
                        <span class="sel-arr">&#8595;</span>
                    </div>
                </div>

                <!-- Feedback -->
                <div class="fg">
                    <label class="fl">Feedback <span style="color:var(--color-muted);font-weight:300;">(opsional)</span></label>
                    <textarea name="feedback" id="m-feedback" class="m-textarea"
                        rows="4" placeholder="Tulis respons atau tindak lanjut..."></textarea>
                </div>

                <div class="modal-foot">
                    <button type="button" class="btn-outline" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-primary" style="padding:0.65rem 1.5rem;" name="submit">
                        Simpan &rarr;
                    </button>
                </div>
            </form>

            <?php
            if (isset($_POST['submit'])) {
                $id = $_POST['id'];
                $status = $_POST['status'];
                $feedback = mysqli_real_escape_string($conn, $_POST['feedback']);

                $cek = mysqli_query($conn, "SELECT 1 FROM aspirasi WHERE id_pelaporan = $id");

                if (mysqli_num_rows($cek) == 0) {
                    $sql = "INSERT INTO aspirasi (status, id_pelaporan, feedback) VALUES ('$status', $id, '$feedback')";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        echo "<script>
                                alert('Simpan data berhasil.');
                                window.location.href = 'asp.php';
                            </script>";
                    } else {
                        echo "<script>alert('Simpan data gagal: " . mysqli_error($conn) . "')</script>";
                    }
                } else {
                    $sql = "UPDATE aspirasi SET status = '$status', feedback = '$feedback' WHERE id_pelaporan = $id";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        echo "<script>
                                alert('Simpan data berhasil.');
                                window.location.href = 'asp.php';
                            </script>";
                    } else {
                        echo "<script>alert('Simpan data gagal: " . mysqli_error($conn) . "')</script>";
                    }
                }
            }
            ?>

        </div>
    </div>
<?php endif; ?>

<?php include_once '../includes/footer.php'; ?>

<?php if ($is_admin): ?>
    <script>
        function openModal(d) {
            document.getElementById('m-id').value = d.ip;
            document.getElementById('m-status').value = d.status;
            document.getElementById('m-feedback').value = d.feedback || '';

            const info = document.getElementById('m-info');
            info.innerHTML =
                `<strong style="color:var(--color-text)">${d.kelas}</strong>&nbsp;·&nbsp;NIS: ${d.nis}<br>` +
                `<span>${d.lokasi}</span><br><br>` +
                `<span style="color:var(--color-muted)">${d.ket}</span>`;
            info.classList.add('show');

            document.getElementById('modalBg').classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('modalBg').classList.remove('open');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeModal();
        });
    </script>
<?php endif; ?>