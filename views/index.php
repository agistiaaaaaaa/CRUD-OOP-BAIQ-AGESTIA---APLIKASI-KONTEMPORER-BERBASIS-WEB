<?php
require_once __DIR__ . '/../controllers/MahasiswaController.php';

$controller = new MahasiswaController();
$result = $controller->handleRequest();
$action = $result['action'];
$message = $result['message'];
$messageType = $result['messageType'];
$mahasiswa = $result['mahasiswa'];
$data = $result['data'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi CRUD Mahasiswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
            min-height: 100vh;
            padding: 16px;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .header h1 {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .header p {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.813rem;
            font-weight: 500;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .btn-back:hover {
            background: rgba(255,255,255,0.3);
        }

        .content {
            padding: 24px;
        }

        .message {
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 0.813rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .message.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .message.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .form-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 24px;
            border: 1px solid #e2e8f0;
        }

        .form-section h2 {
            color: #1e293b;
            margin-bottom: 16px;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #475569;
            font-weight: 500;
            font-size: 0.813rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.875rem;
            transition: all 0.3s;
            background: white;
            color: #1e293b;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.813rem;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-secondary {
            background: #64748b;
            color: white;
        }

        .btn-secondary:hover {
            background: #475569;
        }

        .table-section {
            overflow-x: auto;
        }

        .table-section h2 {
            color: #1e293b;
            margin-bottom: 16px;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        thead {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            font-size: 0.813rem;
        }

        th {
            font-weight: 600;
        }

        tbody tr {
            border-bottom: 1px solid #e2e8f0;
            transition: background 0.2s;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-small {
            padding: 6px 12px;
            font-size: 0.75rem;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-ti {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-si {
            background: #f3e8ff;
            color: #6b21a8;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 12px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <div class="header-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div>
                    <h1>Aplikasi CRUD Mahasiswa</h1>
                    <p>Manajemen Data Mahasiswa dengan OOP</p>
                </div>
            </div>
            <a href="dashboard.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Dashboard
            </a>
        </div>

        <div class="content">
            <?php if($message): ?>
                <div class="message <?php echo $messageType; ?>">
                    <i class="fas <?php echo $messageType == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Form Create/Update -->
            <div class="form-section">
                <h2>
                    <i class="fas <?php echo $action == 'update' ? 'fa-edit' : 'fa-plus-circle'; ?>" style="color: #6366f1;"></i>
                    <?php echo $action == 'update' ? 'Update Data Mahasiswa' : 'Tambah Data Mahasiswa'; ?>
                </h2>
                <form method="POST" action="crud.php?action=<?php echo $action == 'update' ? 'update&id=' . $mahasiswa->id : 'create'; ?>">
                    <?php if($action == 'update'): ?>
                        <input type="hidden" name="id" value="<?php echo $mahasiswa->id; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nim"><i class="fas fa-id-card" style="color: #6366f1; font-size: 0.75rem;"></i> NIM</label>
                        <input type="text" id="nim" name="nim" 
                               value="<?php echo isset($mahasiswa->nim) ? $mahasiswa->nim : ''; ?>" 
                               required placeholder="Masukkan NIM">
                    </div>

                    <div class="form-group">
                        <label for="nama"><i class="fas fa-user" style="color: #6366f1; font-size: 0.75rem;"></i> Nama</label>
                        <input type="text" id="nama" name="nama" 
                               value="<?php echo isset($mahasiswa->nama) ? $mahasiswa->nama : ''; ?>" 
                               required placeholder="Masukkan Nama">
                    </div>

                    <div class="form-group">
                        <label for="jurusan"><i class="fas fa-book" style="color: #6366f1; font-size: 0.75rem;"></i> Jurusan</label>
                        <select id="jurusan" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknik Informatika" 
                                <?php echo (isset($mahasiswa->jurusan) && $mahasiswa->jurusan == 'Teknik Informatika') ? 'selected' : ''; ?>>
                                Teknik Informatika
                            </option>
                            <option value="Sistem Informasi" 
                                <?php echo (isset($mahasiswa->jurusan) && $mahasiswa->jurusan == 'Sistem Informasi') ? 'selected' : ''; ?>>
                                Sistem Informasi
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="semester"><i class="fas fa-calendar-alt" style="color: #6366f1; font-size: 0.75rem;"></i> Semester</label>
                        <select id="semester" name="semester" required>
                            <option value="">Pilih Semester</option>
                            <?php for($i = 1; $i <= 8; $i++): ?>
                                <option value="<?php echo $i; ?>" 
                                    <?php echo (isset($mahasiswa->semester) && $mahasiswa->semester == $i) ? 'selected' : ''; ?>>
                                    Semester <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas <?php echo $action == 'update' ? 'fa-save' : 'fa-plus'; ?>"></i>
                        <?php echo $action == 'update' ? 'Update Data' : 'Tambah Data'; ?>
                    </button>
                    
                    <?php if($action == 'update'): ?>
                        <a href="crud.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i>
                            Batal
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Table Read -->
            <div class="table-section">
                <h2>
                    <i class="fas fa-list" style="color: #6366f1;"></i>
                    Data Mahasiswa
                </h2>
                <?php if($data->rowCount() > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Jurusan</th>
                                <th>Semester</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            while($row = $data->fetch(PDO::FETCH_ASSOC)): 
                            ?>
                                <tr>
                                    <td style="color: #64748b; font-weight: 500;"><?php echo $no++; ?></td>
                                    <td style="font-weight: 500;"><?php echo htmlspecialchars($row['nim']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $row['jurusan'] == 'Teknik Informatika' ? 'badge-ti' : 'badge-si'; ?>">
                                            <?php echo htmlspecialchars($row['jurusan']); ?>
                                        </span>
                                    </td>
                                    <td style="color: #64748b;"><?php echo htmlspecialchars($row['semester']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="crud.php?action=update&id=<?php echo $row['id']; ?>" 
                                               class="btn btn-warning btn-small">
                                                <i class="fas fa-edit"></i>
                                                Edit
                                            </a>
                                            <a href="crud.php?action=delete&id=<?php echo $row['id']; ?>" 
                                               class="btn btn-danger btn-small"
                                               onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                <i class="fas fa-trash-alt"></i>
                                                Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada data mahasiswa. Silakan tambah data baru!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
