<?php
header('Content-Type:application/json');
header('Access-Control-Allow-Origin:*');
header('Access-Control-Allow-Methods:GET,POST');

            // koneksi database
$connect = mysqli_connect('localhost', 'root', '', 'bioskop');

            // GET = tampilkan data tiket
if ($_SERVER['REQUEST_METHOD']=='GET') {

    $sql = "SELECT * FROM tiket_bioskop ORDER BY id DESC";
    $result = mysqli_query($connect, $sql);

    $data = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode($data);
 }

            // POST = simpan pemesanan
elseif ($_SERVER['REQUEST_METHOD']=='POST') {

    $input = json_decode(file_get_contents('php://input'), true);

    $aksi = $input['aksi'];

    // CREATE
    if ($aksi == "tambah") {

        $film = $input['film'];
        $bioskop = $input['bioskop'];
        $jumlah_tiket = $input['jumlah_tiket'];
        $jam_tayang = $input['jam_tayang'];

        $sql = "INSERT INTO tiket_bioskop
        (film,bioskop,jumlah_tiket,jam_tayang)
        VALUES
        ('$film','$bioskop','$jumlah_tiket','$jam_tayang')";

    }

    // UPDATE
    elseif ($aksi == "update") {

        $id = $input['id'];
        $film = $input['film'];
        $bioskop = $input['bioskop'];
        $jumlah_tiket = $input['jumlah_tiket'];
        $jam_tayang = $input['jam_tayang'];

        $sql = "UPDATE tiket_bioskop SET
        film='$film',
        bioskop='$bioskop',
        jumlah_tiket='$jumlah_tiket',
        jam_tayang='$jam_tayang'
        WHERE id='$id'";

    }

    // DELETE
    elseif ($aksi == "delete") {

        $id = $input['id'];

        $sql = "DELETE FROM tiket_bioskop
        WHERE id='$id'";

    }

    $result = mysqli_query($connect,$sql);

    if($result){

        echo json_encode([
            "status"=>"sukses"
        ]);

    }else{

        echo json_encode([
            "status"=>"gagal",
            "message"=>mysqli_error($connect)
        ]);

    }

}
?>