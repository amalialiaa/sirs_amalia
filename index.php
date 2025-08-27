<?php
include 'koneksii.php';
session_start();


if (!isset($_SESSION['is_login']) || $_SESSION['is_login'] !== TRUE) {
    header('location: login2.php');
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>SIRS BY AMALIA</title>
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
   

<div class="row no-gutters mt-5 ">
	<div class="col-md-2 bg-dark mt-2 pr-3  t-3 p-5">
		<ul class="nav flex-column  mb-5  ">
          <li class="nav-item">
        <a class="nav-link active text-white"  href="index.php"> <i class="fa-solid fa-house-user"></i> Dashboard</a><hr class="bg-secondary">
      </li>
       <li class="nav-item">
       <a class="nav-link text-white" href="user.php"> <i class="fa-solid fa-user-plus"></i> User</a><hr class="bg-secondary">
      </li>
       <li class="nav-item">
      <a class="nav-link text-white"  href="pasien.php"> <i class="fa-solid fa-users"></i> Pasien</a><hr class="bg-secondary">
     </li>
      <li class="nav-item">
      <a class="nav-link text-white" href="registrasi.php"><i class="fa-solid fa-database"></i> Registrasi</a><hr class="bg-secondary">
     </li>
      <li class="nav-item">
      <a class="nav-link text-white" href="pegawai.php"> <i class="fa-solid fa-user-nurse"></i></i >  Pegawai</a><hr class="bg-secondary">
     </li>
      <li class="nav-item">
      <a class="nav-link text-white" href="dokter.php"> <i class="fa-solid fa-user-doctor"></i> Dokter</a><hr class="bg-secondary">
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
		<h3><i class="fa-solid fa-house-user mr-2"></i> HALAMAN UTAMA || SIRS BY AMALIA</h3><hr>
    <div class="row">
      <div class="text-center">
        <div class="card-body">
          <marquee>Selamat Datang di Halaman Utama </marquee> 
        </div>
      </div>
      <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">User Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="tampiluser.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">Pasien Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="tampilpasien.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">Dokter Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="tampildokter.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Pegawai Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="tampilpegawai.php">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
          </div>
    </div>
	</div>
</div>

 <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.10.2.js"></script>
      <!-- BOOTSTRAP SCRIPTS -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- METISMENU SCRIPTS -->
    <script src="assets/js/jquery.metisMenu.js"></script>
     <!-- DATA TABLE SCRIPTS -->
    <script src="assets/js/dataTables/jquery.dataTables.js"></script>
    <script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
    <script>
            $(document).ready(function () {
                $('#dataTables-example').dataTable();
            });
    </script>
         <!-- CUSTOM SCRIPTS -->
    <script src="assets/js/custom.js"></script>

 


<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>