<?php
session_start();
if(isset($_SESSION["login_ev"]))
{
	if($_SESSION["login_ev"] == "SI")
	{
	}
}
else
{
    echo '<script>window.location.href="index.php"</script>';
}
?>
	
	