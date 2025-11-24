<?php
    include '../../app.php';
    include './show.php';

    // mengecek form yang dikirim apakah dengan name ="tombol" kalau iya maka akan berhasil dilanjut
    if(isset($_POST['tombol'])){
        // escapeString : untuk menghindari inputan anomali dari user
        $date = escapeString($_POST['date']);
        $author = escapeString($_POST['author']);
        $tittle = escapeString($_POST['tittle']);
        $description = escapeString($_POST['description']);

        $storages = "../../../storages/prestasi/";

        $imageNew = $prestasi->image;

            // cek apkah user mengupload gambar baru
        if(!empty($_FILES['image']['tmp_name'])){
            $imageOld = $_FILES['image']['tmp_name'];
            $imageNew = time() . '.png';

            // hapus gambar lama jika ada 
            if(!empty($prestasi->image) && file_exists($storages . $prestasi->image)){
                unlink($storages . $prestasi->image);
            }

            // simpan gambar baru
            move_uploaded_file($imageOld,$storages . $imageNew);

        }

        $qUpdate = "UPDATE achievements SET date='$date', author='$author', tittle='$tittle', description='$description', image='$imageNew' WHERE id='$prestasi->id'";
       
       
        $result = mysqli_query($connect,$qUpdate) or die(mysqli_error($connect));
        if($result){        
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = '../../pages/prestasi/index.php';
                    </script>}
                ";

            }else{
                echo "
                    <script>
                        alert('Data Gagal Diubah');
                        window.location.href = '../../pages/prestasi/edit.php';
                    </script>}
                ";
            }
    }
?>