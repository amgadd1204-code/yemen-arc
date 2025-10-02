<?php
session_start();
$conn=new PDO("mysql:host=localhost;dbname=aa","root","");
$sql=$conn->query("select name from aam");
$admin=$sql->fetch(PDO::FETCH_ASSOC);
if($_SERVER['REQUEST_METHOD']=='POST')
{
    $user=$_POST['user'];
    if(in_array($user,$admin))
      {
          $_SESSION['user']=$user;
          echo "welcome to"+ $_SESSION['user']."you are admin u re to con";
          header("REFRESH:3;URL=coo.php");
      }
      else
      {
        echo "you are not admin👍";
        header("REFRESH:3;URL=HHH.php");
      }

}
else
{
    echo "sorry u cant login";
}