<?php
$tnama=@$_POST['tnama'];
$tpass=@$_POST['tpass'];
if ($tnama=="jahfal" and $tpass=="123")
{
    header("location:betul.php");
}else
{
    echo "USER NAME / PASSWORD SALAH";
}
?>
<p><p><p>
<a href="index.php">Back To Password</a>
</p>