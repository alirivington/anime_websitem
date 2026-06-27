<!doctype html>
<html lang="en">
  <head>
  <?php
    session_start();


    if(isset($_POST['kadi'], $_POST['sifre'])) {
        $kadi = $_POST['kadi'];
        $sifre = $_POST['sifre'];
        $durum="";
        $baglanti = mysqli_connect("localhost", "root", "", "animeler");
        $sorgu = "select * from kayit where kullanici='$kadi' and sifre='$sifre'";
        $veri = mysqli_query($baglanti, $sorgu);
    
        if(mysqli_num_rows($veri) > 0) {
           
            $_SESSION['kadi'] = $kadi;

            header("location:index.php");
         
           
        }
         else {
            
             $durum="Kullanıcı adı veya şifre yanlış";
        }
    
        mysqli_close($baglanti);
      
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
    .background-color:#1c1c1c;
    padding:50px;
    
    border-radius:30px;
    height:1000px;
    
}
.yankutu{
    border-radius:10px;
    height:1000px;
    background-color:#1c1c1c!important;
    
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
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
*{
    margin: 0;
    padding: 0;
    font-family: 'poppins',sans-serif;
}
section{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    width: 100%;
    
    background: url('background6.jpg')no-repeat;
    background-position: center;
    background-size: cover;
}
.form-box{
    position: relative;
    width: 400px;
    height: 450px;
    background: transparent;
    border: 2px solid rgba(255,255,255,0.5);
    border-radius: 20px;
    backdrop-filter: blur(15px);
    display: flex;
    justify-content: center;
    align-items: center;

}
h2{
    font-size: 2em;
    color: #fff;
    text-align: center;
}
.inputbox{
    position: relative;
    margin: 30px 0;
    width: 310px;
    border-bottom: 2px solid #fff;
}
.inputbox label{
    position: absolute;
    top: 50%;
    left: 5px;
    transform: translateY(-50%);
    color: #fff;
    font-size: 1em;
    pointer-events: none;
    transition: .5s;
}
input:focus ~ label,
input:valid ~ label{
top: -5px;
}
.inputbox input {
    width: 100%;
    height: 50px;
    background: transparent;
    border: none;
    outline: none;
    font-size: 1em;
    padding:0 35px 0 5px;
    color: #fff;
}
.inputbox ion-icon{
    position: absolute;
    right: 8px;
    color: #fff;
    font-size: 1.2em;
    top: 20px;
}
.forget{
    margin: -15px 0 15px ;
    font-size: .9em;
    color: #fff;
    display: flex;
    justify-content: space-between;  
}

.forget label input{
    margin-right: 3px;
    
}
.forget label a{
    color: #fff;
    text-decoration: none;
}
.forget label a:hover{
    text-decoration: underline;
}
button{
    width: 100%;
    height: 40px;
    border-radius: 40px;
    background: #fff;
    border: none;
    outline: none;
    cursor: pointer;
    font-size: 1em;
    font-weight: 600;
}
.register{
    font-size: .9em;
    color: #fff;
    text-align: center;
    margin: 25px 0 10px;
}
.register p a{
    text-decoration: none;
    color: #fff;
    font-weight: 600;
}
.register p a:hover{
    text-decoration: underline;
}
.opa:hover{opacity:0.7 ;}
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
            <a href="kayit.php"><button class="buton">
                Sign Up
            </button></a>

            <a href="giris.php"><button class="buton">
                Sign In
            </button></a>
            
            </div>
            </div>
</div>
<br> 

<section>
        <div class="form-box">
            <div class="form-value">
                <form action="giris.php" method="post">
                    <h2 class="text-white">Giriş Yap</h2>
                    <div class="inputbox">
                        <ion-icon name="person-outline"></ion-icon>
                        <input type="text" required name="kadi">
                        <label for="">Kullanıcı Adı</label>
                    </div>
                    <div class="inputbox">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                        <input type="password" required name="sifre">
                        <label for="">Şifre</label>
                    </div>
                    <div class="forget">
                        <label for=""><input type="checkbox">Beni Hatırla  <a href="#">Şifremi Unuttum</a></label>
                      
                    </div>
                    
                    
                    <?php if(isset($durum)){
                          echo "<div class='text-white'>".$durum."</div>";

                    }
                    ?>
                     
                    <button>Giriş Yap</button>
                    
                    <div class="register">
                        <p>Hesabın Yoksa <a href="kayit.php">Kayıt Ol</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    


 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
  </body>
</html>