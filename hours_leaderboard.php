<?php
	include 'includes/init.php';

	$page->SetTitle('Hours Leaderboard')
	->Start();

	$util 	= new util();
	$steam 	= new steam();
	$ba 	= new badmin();

	$rec_limit 	= 50;
	
	if(isset($_GET['p']) && $_GET['p'] > 1){
		$p 		= $_GET['p'];
		$count 	= (($p - 1) * $rec_limit);
	}else{
		$p 		= 1;
		$count 	= 0;
	}

	$data = $ba->GetTopPlayers((($p - 1) * $rec_limit), $rec_limit);

	$econ = $ba->GetTotalHours();
?>

<div style='padding-bottom: 40px;'>
<div style='padding-bottom: 40px;'>
	<div class='form-inline pull-left'> 
		<h4><?php echo 'The total time played is ' . $util->FormatTime($econ) . ' '; ?> </h4>
	</div>
</div>


<div class='panel panel-default'>
	<div class="panel-heading">
		<h3 class="panel-title">Hours Leaderbaord</h3>
	</div>
	<table class='table'>
		<tr>
			<th>Rank</th>
			<th>Player</th>
			<th>Time</th>	
		</tr>
		<?php
			foreach($data as $v){
				$count++;
				echo '<tr>';
				echo '<td>' . number_format($count) . '</td>';
				echo '<td><img src="' . $steam->GetAvatar($v['steamid']) . '" width="24" height="24" style="margin-right: 10px;"></img>' . $steam->NameID($v['name'], $v['steamid']) . '</td>';
				echo '<td>' . $util->FormatTime($v['playtime']) . '</td>';
				echo '</tr>';
			}
		?>
	</table>
</div>

<nav>
  <ul class="pager">
	<?php
		if (isset($_GET['p']) && $_GET['p'] > 1){
			echo '<li><a href="'.$util->GetFile().'?p=' . ($p - 1) . '">Back</a></li>';
		}
		if ($count >= $rec_limit){
			echo '<li><a href="'.$util->GetFile().'?p=' . ($p + 1) . '">Next</a></li>';
		}
	?>
	</ul>
</nav>

<?php
	$page->End();
?>