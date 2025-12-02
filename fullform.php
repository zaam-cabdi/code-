 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
      *{
        padding: 0;
        margin: 0;
        box-sizing: border-box;
      }
      body{
        max-width: 450px;
        margin: 80px auto;
        display: block;
        min-height: 1000px;
        
       background-image: linear-gradient(
    rgba(0,0,0,0.5),
    rgba(0,0,0,0.8)
),
url("https://static.vecteezy.com/system/resources/previews/010/820/720/original/white-background-random-minimalist-abstract-illustration-for-logo-card-banner-web-and-printing-vector.jpg");

background-size: cover;



      }
      .sam{
        
    background-color: rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(5px);
    border-radius: 10px;
        max-width: 100%;
        padding: 40px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 1.4rem;
         background-color: rgba(255, 255, 255, 0.3);
        height: 500px;
       

        
        
      }

      .saam input{
        font-size: 12px ;
        padding: 10px;
        background:transparent;
      }
      .saam{
         margin-top: -10px ;
         padding: 60px 0;
      }
     .saam{

     }
     h4{
        text-align:center;
        font-size:1.4rem;
        color:white
     }
     .am input{
        margin:40px 0;
        margin-top:8px;
        padding:12px
     }
     button{
        align-items:center;
        padding:10px;
        background-color:orange;
        color:white;
     }
     textarea{
        background-color:transparent;
        padding:12px;
     }
    </style>
 </head>
 <body>
  <?php

$nameErr = $idErr = $telErr = $math = $feeErr = $yearErr =$sam=$emailkhal="";
$id=$name=$tell=$mather_name=$class=$semester=$saam=$email=" ";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["n"])){
        $nameErr = "Magaca soo geli";
    } 
    else{
        $name = test($_POST["n"]);
    }}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["sam"])){
        $idErr = "idd soo geli";
    } 
    else{
        $id = test($_POST["sam"]);
    }}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["sams"])){
        $telErr = "tell soo geli";
    } 
    else{
        $tell = test($_POST["sams"]);
    }}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["saa"])){
        $math  = "Mather_name soo geli";
    } 
    else{
        $mather_name = test($_POST["saa"]);
    }}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["saam"])){
        $feeErr= "semster soo geli";
    } 
    else{
        $semester= test($_POST["jinsi"]);
    }}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["samsam"])){
        $yearErr = "class soo geli";
    } 
    else{
        $class = test($_POST["samsam"]);
    }if(empty($_POST['s'])){
        $sam="soogali xaa ama sigle";

    }else{

        $saam=test($_POST['s']);
    }if(empty($_POST["sah"])){
        if(filter_var($email,FILTER_VALIDATE_EMAIL))
            $emailkhal="galis emailka";
    }else{
        $email=test($_POST['sah']);
    }

}
function test($info){
    $info = trim($info);
    $info = stripslashes($info);
    $info = htmlspecialchars($info);
    return $info;
}
 ?>
 <div>
 <h4>REGISTRATION</h4>
  <div class="sam">
    <div class="am">
      
   <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <label>name</label>
    <input type="text" placeholder="full-name" name="n"><br>
    <label>email</label>
    <input type="email" placeholder="email" name="sah"><br>
    <label for="">password</label>
    <input type="password" placeholder="email" name="sams"><br>
    


    
    
   
   </div>
   <div class="saam">
   
    <label>birth</label>
    <input type="date" placeholder="full-name" name="saa"><br><br>
    <label>jinsi:</label><br>
    <input type="checkbox"   name="jinsi" value="male"> male
   <input type="checkbox"   name="jinsi"value="female">female<br>
    <label for="">link</label>
    <input type="url" placeholder="link"  name="samsam"><br><br>
   
      <textarea name="" id="" cols="30" placeholder="mase"  name="sam">massege</textarea><br>

<button>register</button>

    
    
</form>
   </div>
   </div>
</div>
   <?php
echo $id;
    echo "<br>"; 
    echo"id waa". $name;
    echo "<br>"; 
    echo $tell;
    echo "<br>";
    echo $mather_name;
    echo "<br>";
   
    
    echo $semester;
    echo "<br>";
    echo $class;
    echo "<br>";
    echo $sam;
    echo "<br>";
    echo $email;
    echo "<br>"
;
    ?>
    </html>
 </body>
 </html>