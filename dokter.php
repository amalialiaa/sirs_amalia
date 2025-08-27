<?php
 include('koneksii.php');
 $db = new database();
 $dokter = $db->tampil_dokter();
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Halaman tampil</title>
 <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="admin.css">
    <link rel="stylesheet" type="text/css" href="fontawesome-free/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c5530;
            --secondary-color: #34d399;
            --accent-color: #10b981;
            --dark-color: #1f2937;
            --light-color: #f8fafc;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            min-height: 100vh;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: none;
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            color: var(--secondary-color) !important;
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .logout-btn {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            padding: 10px 20px;
            border-radius: 25px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
            color: white;
            text-decoration: none;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--dark-color) 0%, #374151 100%);
            min-height: calc(100vh - 76px);
            position: fixed;
            top: 76px;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            padding: 2rem 0;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: var(--accent-color);
            border-radius: 3px;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 15px 25px !important;
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--accent-color), var(--secondary-color));
            transition: all 0.3s ease;
            z-index: -1;
        }

        .nav-link:hover::before,
        .nav-link.active::before {
            left: 0;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white !important;
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(52, 211, 153, 0.3);
        }

        .nav-link i {
            width: 20px;
            margin-right: 15px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover i {
            transform: scale(1.2);
        }

        .sidebar hr {
            display: none;
        }

        /* Content area */
        .content {
            margin-left: var(--sidebar-width);
            margin-top: 76px;
            padding: 2rem;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .content {
                margin-left: 0;
            }
            
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            .mobile-toggle {
                display: block !important;
            }
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Welcome Card */
        .welcome-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            text-align: center;
            margin: 2rem 0;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <button class="mobile-toggle me-3" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            
            <a class="navbar-brand">
                <i class="fa-solid fa-hospital"></i>
                SIRS BY AMALIA
            </a>
            
            <div class="d-flex">
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    Logout
                </a>
            </div>
        </div>
    </nav>
<div class="row no-gutters mt-5">
  <div class="col-md-2 bg-dark mt-2 pr-3  p-5 t-3">
   <ul class="nav flex-column  mb-5  ">
          <li class="nav-item">
        <a class="nav-link  text-white"  href="index.php"> <i class="fa-solid fa-house-user"></i> Dashboard</a><hr class="bg-secondary">
      </li>
       <li class="nav-item">
       <a class="nav-link text-white" href="user.php"> <i class="fa-solid fa-user-plus"></i> User</a><hr class="bg-secondary">
      </li>
       <li class="nav-item">
      <a class="nav-link text-white" href="pasien.php"> <i class="fa-solid fa-users"></i> Pasien</a><hr class="bg-secondary">
     </li>
      <li class="nav-item">
      <a class="nav-link text-white" href="registrasi.php"><i class="fa-solid fa-database"></i> Registrasi</a><hr class="bg-secondary">
     </li>
      <li class="nav-item">
      <a class="nav-link text-white" href="pegawai.php"> <i class="fa-solid fa-user-nurse"></i></i >  Pegawai</a><hr class="bg-secondary">
     </li>
      <li class="nav-item">
      <a class="nav-link active text-white" href="dokter.php"> <i class="fa-solid fa-user-doctor"></i> Dokter</a><hr class="bg-secondary">
     </li>
     <li class="nav-item">
      <a class="nav-link text-white" href="resep.php"> <i class="fa-solid fa-notes-medical"></i> Resep</a><hr class="bg-secondary">
     </li>
     <li class="nav-item">
      <a class="nav-link text-white" href="obat.php"> <i class="fa-solid fa-tablets"></i> Obat</a><hr class="bg-secondary">
     </li>
     <li class="nav-item">
      <a class="nav-link text-white" href="pembayaran.php"> <i class="fa-solid fa-hand-holding-dollar"></i> Pembayaran</a><hr class="bg-secondary">
     </li>
     <li class="nav-item">
      <a class="nav-link text-white" href="kamar.php"> <i class="fa-solid fa-bed-pulse"></i> Kamar</a><hr class="bg-secondary">
     </li>
     
      </ul>
  </div>
    <div class="col-md-10 p-5 pt-5">
    <h1> >> Manage Data Dokter</h1><hr>

    <a href="tambahdokter.php" class="btn btn-primary mb-3">Tambah Data</a>

    
  <!--   <form class="d-flex" role="search">
      <input class="btn-sm-10 me-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success" type="submit">Search</button>
      <td></td>
    </form> -->
    

    <table class="table table-striped table-bordered">
  <tr>
    <th>No</th>
    <th>Nama Dokter</th>
    <th>Spesialis</th>
    <th>Jk</th>
    <th>Alamat</th>
    <th>Opsi</th>
  </tr>
    
<?php 
    $no = 1;
    foreach($dokter as $row){
      ?>
      <tr>
        <td scope="row"><?php echo $no++; ?></td>
        <td><?php echo $row['nama_dokter']; ?></td>
        <td><?php echo $row['spesialis']; ?></td>
        <td><?php echo $row['jk']; ?></td>
        <td><?php echo $row['alamat']; ?></td>
        <td>
          <button type="button" class="btn btn-warning"><a href="editdokter.php?id=<?php echo $row['id_dokter']; ?>">Edit</a></button>
          <button type="button" class="btn btn-danger"><a href="prosesdokter.php?action=delete&id=<?php echo $row['id_dokter']; ?>">Hapus</a></button>
        </td>
      </tr>
      <?php 
    }
?>

  
</table>
</div>

<script src="assets/js/bootstrap.min.js"></script>



  <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
</body>
</html>