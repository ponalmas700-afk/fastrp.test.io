<?php
	include 'includes/init.php';
	$ipb = new ipb();
	
	$page->SetTitle('SMoTD')
	->SetCharset('<meta http-equiv="X-UA-Compatible" content="IE=edge">')
	->Start();
	$ipb->EchoPost('Staff Megathread', 52902);
	$page->End();
?>