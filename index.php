<!doctype html>
<html lang="en">
  <head>
  <?php
  session_start();
  if(isset($_SESSION['kadi'])) {
      $durum= "Hoşgeldin ".$_SESSION['kadi'];
  }
  ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>

    body{background:url("https://wallpaper.dog/large/5462979.jpg") no-repeat fixed center;
            font-family: Poppins,Arial !important;
    
    background-size:cover;}

.body{
    background-color:#0e0e0e !important;
}



    .a{
        margin:0px !important;
    padding:0px !important;
    }
    .analogo{
    
    }
    .menubar{
        width:100%;
        
        

    }
    
    .menubar ul li{
        float:left;
        text-decoration:none;
        list-style-type:none;
    }

    .arama{
        background-color:#1c1c1c!important;
        border:0px;
        width:335px;
        height:45px;
        padding:3px;
        padding-left:10px;
        border-radius:15px;
        margin:15px;
        color:white;
    }
    .arama:hover{
        opacity:0.7;
        

    }
    .buton{
        
        margin-top:24px;
        float:right;
        font-size:17px;
        width:125px;
        height:45px;
        border:0px;
        margin-left:17px;
        border-radius:35px;
        background: transparent;
        backdrop-filter: blur(15px);
        border: 2px solid rgba(255,255,255,0.5);
        color:white;
    }
    .buton:hover{
        opacity: 0.7;

    }
    .buton2{
        
        margin-top:24px;
        float:right;
        font-size:17px;
        width:125px;
        height:45px;
        border:0px;
        margin-left:17px;
        border-radius:35px;
        background: transparent;
        backdrop-filter: blur(15px);
        
        color:white;
    }

    .search-container {
    position: relative;
  }

  .search-container input[type="text"] {
    padding-right: 40px; /* logo genişliği + buton boşluğu */
  }

  .search-container button {
    position: absolute;
    margin-left:-55px !important;
    margin-top:18px !important;
    width: 40px; /* logo genişliği */
    height: 40px; /* logo yüksekliği */
    border: none;
    background-color: transparent;
    color:white;
  }
  input::placeholder {
  color: white;
}

.anakutu{
    width:80%;
    
    padding:50px;
   
    
    border-radius:30px;
    height:1600px;
    
}
.yankutu{
    border-radius:10px;
    height:1000px;
    background: transparent;
    backdrop-filter: blur(105px);
    border: 2px solid rgba(255,255,255,0.5);
    border-radius: 20px;
    
    
}
.ana{
    width:180px;
    height:280px;
    float:left;
    margin:5px;
    
    
    
}
.ana:hover {
   transform: scale(1.05);
  opacity: 0.7;
}

.kutu{
    width:172px;
    height:235px;
    
    
}
.resimm{
    width:176px;
    height:235px;
    border-radius:7px;
   
    
    
}


img {
  max-width: 100%;
  height: auto;
}
.anakutu2{
    width:300px;
    height:75px;
    margin-bottom:5px;
}
.anakutu2:hover {
   transform: scale(1.05);
  opacity: 0.7;
}
.resimkutu{
    margin-left:5px;
    width:55px;
    height:75px;
    
    float:left;
}
.resim3{
    width:55px;
    height:75px;

}
.yazikutu{
    width:230px;
    height:75px;
    
    float:left;
    margin-left:5px;

}
.yazib{
    font-size:16px;
    color:white;

}
.baslik3{
    width:300px;
    height:60px;
    
    padding-top:15px;
}
.baslikb{
    font-size:18px;
    text-align:center;
    
}
.resimd{
width:100% !important;
height:100%;
border:1px solid black;
}
.arkapln{
    background: transparent !important;
   
    border-radius: 20px!important;
    backdrop-filter: blur(15px)!important;
    
    justify-content: center!important;
}
.arkpln{
    background-color:#2a0262!important;
    color:white !important;
    border-radius: 15px !important;
}
.ANAN{
    background:black !important;
}
.ANAN li a:hover{
    background-color:#1c1c1c !important;
}
.opa:hover{opacity:0.7 ;}
.amenu{
    list-style-type:none;
    margin-left:-43px;

}
.amenu li a {
    color:white !important;
    float:left;
    margin:2.5px;
    width:30px;
    height:30px;
    text-align:center;
    border-radius:7px;
    padding-top:3px;
    background-color:#0e0e0e;
    

}
.denme {
    color:white !important;
    float:left;
    margin:2.5px;
    width:30px;
    height:30px;
    text-align:center;
    border:0px;
    border-radius:7px;
    padding-top:3px;
    background-color:#0e0e0e;
    margin-top:-2.2px;
    margin-left:-0.2px;
    

}
.denme:hover{
    background-color:purple;
}
.fmenu {
    list-style-type:none !important;
}
.fmenu li a{
    text-decoration:none;
     font-size:13px;
     color:#525252 !important; 
}
.fmenu li a:hover{
    color: white!important;
}
    </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
  <body>
    <div class="container">



        <div class="row">
    
            <div class="col-8">
            
          
    <div class="menubar">
        <ul>
        <a href="index.php"><li><img src="image/logo.png" width="175" height="75"></li></a>
        <li>
        <?php require_once 'baglan.php'; ?>   
        <form action="arama.php" method="GET">
  <div class="search-container text-white">
    <input class="arama text-white" style="background: transparent;
    border: 2px solid rgba(255,255,255,0.5);
    backdrop-filter: blur(15px);" placeholder="Arama Yap..." type="text" name="kelime">
    <button type="submit" name="ara"><i class="fa-solid fa-magnifying-glass"></i></button>
  </div>
</form>
        </li>
        
        </ul>
    </div>
       </div>
       
       <div class="col">
    <?php
    if(isset($_SESSION['kadi'])){
        $kadi = $_SESSION['kadi'];
        echo '<a style="margin-bottom:-20px !important;" href="cikis.php"><button class="buton">Çıkış Yap</button></a>';
        echo '<div class=" buton2 text-white" style="font-size:14px; padding-top:10px;">Hoş geldin, '.$kadi.'</div>';
        
    } else {
        if(isset($durum)){
            echo "<div class='text-white'>".$durum."</div>";
        }
        echo '<a href="kayit.php"><button class="buton">Sign Up</button></a>';
        echo '<a href="giris.php"><button class="buton">Sign In</button></a>';
    }
    ?>
</div>
<div style="clear:both;"></div>




      
<br> 
<div class="container">

<div class="row">
    <div class="col-9 anakutu">
        
    <ul class="nav nav-pills">
  <li class="nav-item">

  </li>
  <li class="nav-item dropdown">
    <a class="nav-link text-white" style="background-color:#1c1c1c;" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false"><i class="fa-solid fa-bars fa-lg"></i></a>
    <ul class="dropdown-menu ANAN" style="background: transparent;
    border: 2px solid rgba(255,255,255,0.5);
    
    backdrop-filter: blur(9px); color:white !important;">
      <li><a class="dropdown-item text-white " href="#">Yeni Çıkanlar</a></li>
      <li><a class="dropdown-item text-white" href="#">Türler</a></li>
      <li><a class="dropdown-item text-white" href="#">Rastgele</a></li>

    </ul>
  </li>

</ul>
<h5 class="text-white" style="margin-top:15px; margin-left:5px;">Popüler Seriler</h5>
				
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "animeler";

// MySQL veritabanına bağlanma
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Bağlantı hatası kontrolü
if (!$conn) {
    die("Veritabanına bağlanılamadı: " . mysqli_connect_error());
}

// Tablodaki tüm verileri seçme
$sql = "SELECT * FROM anime";
$result = mysqli_query($conn, $sql);

// Verileri döngü ile alma
if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $resim = $row["resim"];
        $isim = $row["baslik"];
        $id = $row["id"];

        // Her başlığın yanında bir bağlantı oluşturma
        print "<a href='video.php?id=$id'>";
        print "<div class='ana'>";
        print "<div class='kutu'>";
        echo "<img class='resimm' src='$resim'>";
        print "</div>";
        print "<div style='text-align:center; color:#ababab; font-size:14px;'>";
        echo $isim;
        print "</div>";
        print "</div>";
        print "</a>";
    }
}
?>

    </div>
    <div class="col-3 yankutu">
    <h6 class="text-white" style="padding-top:15px;">Yeni Eklenen Animeler</h6>

    <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "animeler";
            
            // MySQL veritabanına bağlanma
            $conn = mysqli_connect($servername, $username, $password, $dbname);
            
            // Bağlantı hatası kontrolü
            if (!$conn) {
              die("Veritabanına bağlanılamadı: " . mysqli_connect_error());
            }
            
            
                                // Tablodaki tüm verileri seçme
                                $sql = "SELECT * FROM topanime";
                                $result = mysqli_query($conn, $sql);
               
                               // Verileri döngü ile alma
                               if (mysqli_num_rows($result) > 0) {
                               while($row = mysqli_fetch_assoc($result)) {
                               $resim = $row["resim"];
                               $isim = $row["baslik"];
                               // Resim veya isimle yapılacak işlemler burada yapılabilir
                               echo "<div class='row'>";
                                    echo "<div class='col-3 opa'>";
                                            echo '<img class="resimd" src='.$resim.'>';
                                    echo "</div>";

                                    echo "<div class='col opa'>";
                                            echo "<p class='yazid' style='color:white; font-size:14px;'>".$isim."</p>";
                                    echo "</div>";

                               echo "</div>";
                               echo "<br>";
                               echo "<div style='clear:both;'></div>";
                               
                              
                               
                               }
                                }




        ?>

        
    </div>

            



      
    </div>

</div>



</div>
</div>
<div style="clear:both; margin-top:250px;"> </div>
<div class="container">
    <div class="row">
            <div class="col-10"></div>
                <div class="col">
                    <img src="image/1.png" style="position:relative; top:214px;">
                </div>
    </div>
</div>
            
<footer class="container-fluid" style="width:100%; height:215px; background-color:#1c1c1c;">
            <div class="container">
            <div class="row" style="padding-top:25px;">
                
                <div class="col text-white"><p  style="font-size:15px;">A-Z LIST | <label style="font-size:13px;"> Alfabetik sıralamaya göre anime arayın.</label></p></div>
  
            </div>
            <div class="row">
                <div class="col">
                <form action="list.php" method="GET">
                    <ul class="amenu">
                        <li><a>All</a></li>
                        <li><a><button class="denme" type="submit" name="button" value="A">A</button>

</a></li>
                        <li><a><button class="denme" type="submit" name="button" value="B">B</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="C">C</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="D">D</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="E">E</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="F">F</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="G">G</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="H">H</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="I">I</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="J">J</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="K">K</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="L">L</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="M">M</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="N">N</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="O">O</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="P">P</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="Q">Q</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="R">R</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="S">S</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="T">T</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="U">U</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="V">V</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="W">W</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="X">X</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="Y">Y</button></a></li>
                        <li><a><button class="denme" type="submit" name="button" value="Z">Z</button></a></li>
                        

                        

                            
                    </ul>
                            </form>
                </div>
                
            </div>
            <div class="row" style="margin-top:10px;">
                <div class="col" style=" height:90px; padding-top:8px;">
                <a href="index.php"><img src="image/logo.png" width="175" height="75"></a>
                </div>
                <div class="col" style=" height:90px; color:white !important; font-weight:bold; text-align:center;">
                
                <ul class="fmenu" style="  text-align:center;">
                <li><a href="#" style="font-size:15px; color:white !important;">Yardım</a></li>
                    <li><a>Bize ulaşın</a></li>
                    <li><a>SSS</a></li>
                            </ul>
                </div>
                <div class="col" style=" height:90px;">
                <ul class="fmenu" style="  text-align:center;">
                <li><a href="#" style="font-size:15px; color:white !important;">Linkler</a></li>
                    <li><a>A-Z Liste</a></li>
                    
                    <li><a>Yakında</a></li>
                            </ul>
                </div>
                <div class="col" style=" height:90px;">

                </div>
                
                


            </div>



                            </footer>
           
           
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>