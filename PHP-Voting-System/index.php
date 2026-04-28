<?php include "header.php";

session_start();
if(isset($_SESSION['SESS_NAME'])!=""){
    header("Location: voter.php");
}
?>

<?php global $msg; echo $msg;?>

<p>
<center>
<legend><font color='#7700ff' size='18'> This system allows all registered users to vote for their favorite language</p>
<p> In order to make a vote you have to register first and then login.</p> 
</font>
</legend>
</center>
<p>&nbsp;&nbsp;</p>
<?php include "footer.php";?>