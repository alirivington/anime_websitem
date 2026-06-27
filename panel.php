<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background: url("https://wallpaper.dog/large/5462979.jpg") no-repeat fixed center;
            font-family: Poppins, Arial !important;
            background-size: cover;
            color: white !important;
        }

        .container {
            margin-top: 50px;
        }

        h4 {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }

        li {
            margin-bottom: 10px;
            cursor: pointer;
        }

        li:before {
            content: "\f054";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            display: inline-block;
            margin-right: 10px;
        }

        .form-group {
            display: none;
            margin-top: 20px;
        }

        .form-group.show {
            display: block;
        }

        .form-group label {
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border-radius: 4px;
            border: none;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        .form-group button {
            margin-top: 10px;
            padding: 8px 16px;
            border-radius: 4px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
          rel="stylesheet"
          integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ"
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
<div class="container">
    <h4>Admin Sayfası</h4>
    <ul>
        <li onclick="showForm('ekle')">Ekleme</li>
        <li onclick="showForm('guncelle')">Güncelleme</li>
        <li onclick="showForm('sil')">Silme</li>
    </ul>

    <!-- Ekleme Formu -->
    <div id="ekle-form" class="form-group">
        <form action="panel.php" method="POST">
            <label for="baslik">Başlık:</label>
            <input type="text" id="baslik" name="baslik" required>

            <label for="konu">Konu:</label>
            <textarea id="konu" name="konu" rows="5" required></textarea>

            <label for="resim">Resim URL:</label>
            <input type="text" id="resim" name="resim" required>

            <button type="submit">Ekle</button>
        </form>
    </div>

    <!-- Güncelleme Formu -->
    <div id="guncelle-form" class="form-group">
        <form action="panel.php" method="POST">
            <label for="guncelle_id">Güncellenecek ID:</label>
            <input type="text" id="guncelle_id" name="guncelle_id" required>

            <label for="guncelle_baslik">Yeni Başlık:</label>
            <input type="text" id="guncelle_baslik" name="guncelle_baslik" required>

            <label for="guncelle_konu">Yeni Konu:</label>
            <textarea id="guncelle_konu" name="guncelle_konu" rows="5" required></textarea>

            <label for="guncelle_resim">Yeni Resim URL:</label>
            <input type="text" id="guncelle_resim" name="guncelle_resim" required>

            <button type="submit">Güncelle</button>
        </form>
    </div>

    <!-- Silme Formu -->
    <div id="sil-form" class="form-group">
        <form action="panel.php" method="POST">
            <label for="sil_id">Silinecek ID:</label>
            <input type="text" id="sil_id" name="sil_id" required>

            <button type="submit">Sil</button>
        </form>
    </div>
</div>

<script>
    function showForm(formId) {
        var form = document.getElementById(formId + "-form");
        var forms = document.getElementsByClassName("form-group");

        // Tüm formları gizle
        for (var i = 0; i < forms.length; i++) {
            forms[i].classList.remove("show");
        }

        // İstenilen formu göster
        form.classList.add("show");
    }
</script>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("baglan.php");

    if (isset($_POST["baslik"]) && isset($_POST["konu"]) && isset($_POST["resim"])) {
        $baslik = $_POST["baslik"];
        $konu = $_POST["konu"];
        $resim = $_POST["resim"];
        $baglanti=mysqli_connect("localhost","root","","animeler");
       

        $sql = "INSERT INTO anime (baslik, konu, resim) VALUES ('$baslik', '$konu', '$resim')";
        if (mysqli_query($baglanti, $sql)) {
            echo "Veri başarıyla eklendi.";
        } else {
            echo "Veri eklenirken hata oluştu: " . mysqli_error($baglanti);
        }
    } else if (isset($_POST["guncelle_id"]) && isset($_POST["guncelle_baslik"]) && isset($_POST["guncelle_konu"]) && isset($_POST["guncelle_resim"])) {
        $guncelle_id = $_POST["guncelle_id"];
        $guncelle_baslik = $_POST["guncelle_baslik"];
        $guncelle_konu = $_POST["guncelle_konu"];
        $guncelle_resim = $_POST["guncelle_resim"];
        $baglanti=mysqli_connect("localhost","root","","animeler");
       

        $sql = "UPDATE anime SET baslik='$guncelle_baslik', konu='$guncelle_konu', resim='$guncelle_resim' WHERE id=$guncelle_id";
        
        if (mysqli_query($baglanti, $sql)) {
            echo "Veri başarıyla güncellendi.";
        } else {
            echo "Veri güncellenirken hata oluştu: " . mysqli_error($baglanti);
        }
    } else if (isset($_POST["sil_id"])) {
        $sil_id = $_POST["sil_id"];
        $baglanti=mysqli_connect("localhost","root","","animeler");
        
        $sql_select = "SELECT * FROM anime WHERE id=$sil_id";
        $result_select = mysqli_query($baglanti, $sql_select);
        $row = mysqli_fetch_assoc($result_select);
    
        $sql_delete = "DELETE FROM anime WHERE id=$sil_id";
        if (mysqli_query($baglanti, $sql_delete)) {
            echo "Veri başarıyla silindi.";
    
          
            $konu = $row["konu"];
            $resim = $row["resim"];
            error_reporting(E_ERROR | E_PARSE);

            
            unlink($konu); 
            unlink($resim); 

           
            error_reporting(E_ALL);
            
        } else {
            echo "Veri silinirken hata oluştu: " . mysqli_error($baglanti);
        }

   
    mysqli_close($baglanti);
}
}
?>
</body>

</html>
