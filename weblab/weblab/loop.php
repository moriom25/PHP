<?php
$fnum=$_POST['fnum'];
$lnum=$_POST['lnum'];
for($i=$fnum;$i<$lnum;$i++)
{
    echo '<p style="color:pink;">Moriom Khondoker</p><br>';
}
?>
<form id="" method="post" action="loop.php">
First Number <input type="number" name="fnum"><br>
Last Number <input type="number" name="lnum"><br>
   <input type="submit"> 
</form>