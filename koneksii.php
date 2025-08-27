<?php 
 
class database{
	var $host = "localhost";
	var $uname = "root";
	var $pass = "";
	var $db = "rs_app";
	var $koneksii;
	
	

	function __construct(){
		$this->koneksii = mysqli_connect($this->host, $this->uname, $this->pass, $this->db);
		if (mysqli_connect_errno()){
			echo "Koneksi database gagal : " . mysqli_connect_error();
		}
	}

	// USER
	function tampil_user(){
		$data = mysqli_query($this->koneksii,"select * from tb_user");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

    function user($username, $password, $role){
	    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
	    mysqli_query($this->koneksii,"INSERT INTO tb_user VALUES('', '$username', '$hashedPassword', '$role')");
	}

	function hapus($id){
		mysqli_query($this->koneksii,"delete from tb_user where id='$id'");
	}

	function edit_user($id){
		$data = mysqli_query($this->koneksii,"select * from tb_user where id='$id'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}
 
	function update($id,$username,$password,$role){
		mysqli_query($this->koneksii,"update tb_user set username='$username', password='$password', role='$role' where id='$id'");
	}

	//PASIEN
	function tampil_data(){
		$data = mysqli_query($this->koneksii,"select * from pasien");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_data($nama_pasien,$alamat,$jk,$nohp,$ttl)
	{
		mysqli_query($this->koneksii,"insert into pasien values ('','$nama_pasien','$alamat','$jk','$nohp','$ttl')");
	}


	function edit_pasien($id_pasien){
		$pasien = mysqli_query($this->koneksii,"select * from pasien where id_pasien='$id_pasien'");
		while($d = mysqli_fetch_array($pasien)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_pasien($nama_pasien,$nohp,$jk,$alamat,$id_pasien,$ttl)
	{
		$query = mysqli_query($this->koneksii, "update pasien set nama_pasien = '$nama_pasien', nohp= '$nohp', jk= '$jk', alamat = '$alamat', ttl='$ttl' where id_pasien = '$id_pasien' ");
	}

    function delete_data($id_pasien)
	{
		$query = mysqli_query($this->koneksii,"delete from pasien where id_pasien='$id_pasien'");
	}

	//REGISTRASI
	function tampil_regis(){
		$data = mysqli_query($this->koneksii,"select * from registrasi");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_regis($tgl_daftar,$no_daftar,$keluhan)
	{
		mysqli_query($this->koneksii,"insert into registrasi values ('','$tgl_daftar','$no_daftar','$keluhan')");
	}

	function edit_regis($id_registrasi){
		$data = mysqli_query($this->koneksii,"select * from registrasi where id_registrasi='$id_registrasi'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_regis($tgl_daftar,$no_daftar,$keluhan,$id_registrasi)
	{
		$query = mysqli_query($this->koneksii, "update registrasi set tgl_daftar = '$tgl_daftar', no_daftar= '$no_daftar',keluhan = '$keluhan' where id_registrasi = '$id_registrasi' ");
	}

    function delete_regis($id_registrasi)
	{
		$query = mysqli_query($this->koneksii,"delete from registrasi where id_registrasi='$id_registrasi'");
	}

	//PEGAWAI
	function tampil_pegawai(){
		$data = mysqli_query($this->koneksii,"select * from pegawai");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_pegawai($nama_pegawai,$no_hp,$jk,$alamat)
	{
		mysqli_query($this->koneksii,"insert into pegawai values ('','$nama_pegawai','$no_hp','$jk','$alamat')");
	}

	function edit_pegawai($id_pegawai){
		$data = mysqli_query($this->koneksii,"select * from pegawai where id_pegawai='$id_pegawai'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_pegawai($nama_pegawai,$no_hp,$jk,$alamat,$id_pegawai)
	{
		$query = mysqli_query($this->koneksii, "update pegawai set nama_pegawai = '$nama_pegawai', no_hp= '$no_hp', jk= '$jk', alamat = '$alamat' where id_pegawai = '$id_pegawai' ");
	}

    function delete_pegawai($id_pegawai)
	{
		$query = mysqli_query($this->koneksii,"delete from pegawai where id_pegawai='$id_pegawai'");
	}

	//DOKTER
	function tampil_dokter(){
		$data = mysqli_query($this->koneksii,"select * from dokter");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_dokter($nama_dokter,$spesialis,$jk,$alamat)
	{
		mysqli_query($this->koneksii,"insert into dokter values ('','$nama_dokter','$spesialis','$jk','$alamat')");
	}

	function edit_dokter($id_dokter){
		$data = mysqli_query($this->koneksii,"select * from dokter where id_dokter='$id_dokter'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_dokter($nama_dokter,$spesialis,$jk,$alamat,$id_dokter)
	{
		$query = mysqli_query($this->koneksii, "update dokter set nama_dokter = '$nama_dokter', spesialis= '$spesialis', jk= '$jk', alamat = '$alamat' where id_dokter = '$id_dokter' ");
	}

    function delete_dokter($id_dokter)
	{
		$query = mysqli_query($this->koneksii,"delete from dokter where id_dokter='$id_dokter'");
	}

	//RESEP
	function tampil_resep(){
		$data = mysqli_query($this->koneksii,"select * from resep");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_resep($id_obat, $diagnosa)
	{
		mysqli_query($this->koneksii,"insert into resep values ('','$id_obat','$diagnosa')");
	}

	function edit_resep($id_resep){
		$data = mysqli_query($this->koneksii,"select * from resep where id_resep='$id_resep'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_resep($id_obat,$diagnosa,$id_resep)
	{
		$query = mysqli_query($this->koneksii, "update resep set id_obat = '$id_obat', diagnosa= '$diagnosa' where id_resep = '$id_resep' ");
	}

    function delete_resep($id_resep)
	{
		$query = mysqli_query($this->koneksii,"delete from resep where id_resep='$id_resep'");
	}

	//OBAT
	function tampil_obat(){
		$data = mysqli_query($this->koneksii,"select * from obat");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_obat($nama_obat,$dosis,$jenis_obat,$aturan_minum,$harga)
	{
		mysqli_query($this->koneksii,"insert into obat values ('','$nama_obat','$dosis','$jenis_obat','$aturan_minum','$harga')");
	}

	function edit_obat($id_obat){
		$data = mysqli_query($this->koneksii,"select * from obat where id_obat='$id_obat'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_obat($nama_obat,$dosis,$jenis_obat,$aturan_minum,$harga,$id_obat)
	{
		$query = mysqli_query($this->koneksii, "update obat set nama_obat = '$nama_obat', dosis= '$dosis', jenis_obat= '$jenis_obat', harga= '$harga', aturan_minum = '$aturan_minum' where id_obat = '$id_obat' ");
	}

    function delete_obat($id_obat)
	{
		$query = mysqli_query($this->koneksii,"delete from obat where id_obat='$id_obat'");
	}

	// PEMBAYARAN
	function tampil_pembayaran(){
		$data = mysqli_query($this->koneksii,"select * from pembayaran");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_pembayaran($id_pasien,$tgl_bayar,$jenis_pembayaran)
	{
		mysqli_query($this->koneksii,"insert into pembayaran values ('','$id_pasien','$tgl_bayar','$jenis_pembayaran')");
	}

	function edit_pembayaran($id_pembayaran){
		$data = mysqli_query($this->koneksii,"select * from pembayaran where id_pembayaran='$id_pembayaran'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_pembayaran($id_pasien,$tgl_bayar,$jenis_pembayaran,$id_pembayaran)
	{
		$query = mysqli_query($this->koneksii, "update pembayaran set id_pasien = '$id_pasien', tgl_bayar= '$tgl_bayar', jenis_pembayaran= '$jenis_pembayaran' where id_pembayaran = '$id_pembayaran' ");
	}

    function delete_pembayaran($id_pembayaran)
	{
		$query = mysqli_query($this->koneksii,"delete from pembayaran where id_pembayaran='$id_pembayaran'");
	}

	//KAMAR
	function tampil_kamar(){
		$data = mysqli_query($this->koneksii,"select * from kamar");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
    } 

	function tambah_kamar($id_pasien,$nama_kamar,$jenis_kamar)
	{
		mysqli_query($this->koneksii,"insert into kamar values ('','$id_pasien','$nama_kamar','$jenis_kamar')");
	}

	function edit_kamar($id_kamar){
		$data = mysqli_query($this->koneksii,"select * from kamar where id_kamar='$id_kamar'");
		while($d = mysqli_fetch_array($data)){
			$hasil[] = $d;
		}
		return $hasil;
	}

	function ubah_kamar($id_pasien,$nama_kamar,$jenis_kamar,$id_kamar)
	{
		$query = mysqli_query($this->koneksii, "update kamar set id_pasien = '$id_pasien', nama_kamar= '$nama_kamar', jenis_kamar= '$jenis_kamar' where id_kamar = '$id_kamar' ");
	}

    function delete_kamar($id_kamar)
	{
		$query = mysqli_query($this->koneksii,"delete from kamar where id_kamar='$id_kamar'");
	}

	function register($username, $password, $role)
													{   
    // simpan password pakai hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $insert = mysqli_query(
        $this->koneksii,
        "INSERT INTO tb_user (username, password, role) VALUES ('$username', '$hashedPassword', '$role')"
    );
    return $insert;
	}

	function login($username, $password, $role)
{
    try {
        // Debug: Log input parameters
        error_log("=== LOGIN DEBUG START ===");
        error_log("Username: '$username' (length: " . strlen($username) . ")");
        error_log("Role: '$role' (length: " . strlen($role) . ")");
        error_log("Password length: " . strlen($password));
        
        // Sanitize input untuk mencegah SQL injection
        $username = mysqli_real_escape_string($this->koneksii, trim($username));
        $role = mysqli_real_escape_string($this->koneksii, trim($role));
        
        // Debug: Check database connection
        if (!$this->koneksii) {
            throw new Exception("Database connection failed");
        }
        
        // Debug: First, check if user exists without role filter
        $debug_query = "SELECT username, role FROM tb_user WHERE username='$username'";
        $debug_result = mysqli_query($this->koneksii, $debug_query);
        
        if ($debug_result) {
            $found_users = [];
            while ($row = mysqli_fetch_assoc($debug_result)) {
                $found_users[] = $row;
            }
            error_log("Users found with username '$username': " . json_encode($found_users));
        }
        
        // Main query
        $query = "SELECT * FROM tb_user WHERE username='$username' AND role='$role'";
        error_log("Executing query: $query");
        
        $result = mysqli_query($this->koneksii, $query);
        
        if (!$result) {
            throw new Exception("Query error: " . mysqli_error($this->koneksii));
        }
        
        $data_user = mysqli_fetch_array($result);
        
        if ($data_user) {
            error_log("User found in database");
            error_log("DB Password hash: " . substr($data_user['password'], 0, 20) . "...");
            
            // Check if password is already hashed or plain text
            $is_hashed = (strlen($data_user['password']) === 60 && substr($data_user['password'], 0, 4) === '$2y$');
            error_log("Password appears to be hashed: " . ($is_hashed ? 'Yes' : 'No'));
            
            $password_match = false;
            
            if ($is_hashed) {
                // Use password_verify for hashed passwords
                $password_match = password_verify($password, $data_user['password']);
                error_log("password_verify result: " . ($password_match ? 'SUCCESS' : 'FAILED'));
            } else {
                // Direct comparison for plain text (not recommended for production)
                $password_match = ($password === $data_user['password']);
                error_log("Plain text comparison: " . ($password_match ? 'SUCCESS' : 'FAILED'));
                error_log("WARNING: Password is stored as plain text - consider using password_hash()");
            }
            
            if ($password_match) {
                $_SESSION['user_id'] = $data_user['id'];
                $_SESSION['username'] = $data_user['username'];
                $_SESSION['role'] = $data_user['role'];
                $_SESSION['is_login'] = TRUE;
                error_log("LOGIN SUCCESSFUL for user: " . $data_user['username']);
                error_log("=== LOGIN DEBUG END ===");
                return TRUE;
            } else {
                error_log("PASSWORD MISMATCH");
                error_log("=== LOGIN DEBUG END ===");
                throw new Exception("Password tidak cocok");
            }
        } else {
            error_log("NO USER FOUND with username='$username' AND role='$role'");
            error_log("=== LOGIN DEBUG END ===");
            throw new Exception("User tidak ditemukan");
        }
        
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        error_log("=== LOGIN DEBUG END ===");
        throw $e;
    }
}
} 

?>