<?php
	include_once './includes/init.php';

	$page->SetTitle('Hello!')
	->Start();
?>

<div class="jumbotron">     
	<div class="container">
		<div class="row">
			<div class="col-sm-12 col-lg-12">
				<div class="text-center col-sm-12 col-lg-12">
					<h1 class="error-title">Hello!</h1>
					<p class="lead">
						You appear to be lost, consider following some of the links on the navbar.
					</p>
				</div>
			</div>
		</div>
	</div>
</div>

<?php
	$page->End();