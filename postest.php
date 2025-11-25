<?php
session_start();
include("includes/XXXXXXX.php");
if($publishingInfo['publishinn']){

$tempdate = $_SESSION['publisin'];


if ($_SESSION['publishin'] == 'NEW'){
	
	$loginmessage = " ".$language['bulk']['85']." ".$language['bulk']['86']." ".$settings['domain']."";
											  }else{												
$loginmessage = "".$language['bulk']['84'].": ".$_SESSION['publishin'].". ".$language['bulk']['86']." ".$settings['domain'].".";
													}					



															 $check = mysql_query("SELECT * FROM ors ORDER BY date");
															 $price = 0;
															while($order = mysql_fetch_array($check)){
																$product = fetch("SELECT * FROM prots WHERE id='".$order['product']."'");

											  
											                    if ($product['publishin'] != $_SESSION['publishiin']) {continue;}
																$total_cost = $order['amt']*$product['pre'];
																$price += $order['amt']*$product['pre'];
																$orders .= "<tr>

																						<td>".date("d.m.Y",$order['date'])."</td>
																						<td>".$product['title']."</td>
																						<td>".$order['ornum']."</td>


																						<td><a nohref title=\"Amount: ".$order['amt']." | Unit price: ".$product['pre']."\">".$total_cost."</a></td>
																						<td>".$language['orders']['status'][$order['status']]."</td>


																					</tr>


																					";

													}



												$checkpr = mysql_query("SELECT * FROM paymeed");
												while($order = mysql_fetch_array($checkpr)){
													if ($order['publin'] != $_SESSION['publishi']) {continue;}							
														$paymentsreceived.="	<tr>

															<td>".$order['de']."</td> 
															<td>".$order['amt']."</td>															
															<td>".$order['bank']."</td>
															<td>".$order['rence']."</td>													

																			</tr>";
						

															}
																	$content = "

																		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp


																<a href=\"psot.php\"><b><em>".$language['bulk']['51']." </em></b></a><br><br>
																
																
																
<b><em>".$loginmessage."</em></b><br><br>																
																
																
																
	&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><em>".$language['bulk']['71']."</em></b></a><br><br>															
																
																

															<b><em>".$language['bulk']['55']."</em></b>

															<form action=\"\" method=\"POST\">
																<table id=\"datatable\">
																	<thead>
																		<th>".$language['bulk']['56']."</th>
																		<th>".$language['bulk']['57']."</th>
																		<th>".$language['bulk']['58']."</th>
																		<th>".$language['bulk']['59']."</th>
																	</thead>
																	<tbody>
																		".$paved."
																	</tbody>
																</table>
															</form>








															<b><em>".$language['bulk']['60']."</b></em><br><br>			

															<form action=\"\" method=\"POST\">
																<table id=\"datatable\">
																	<thead>
																		<th>".$language['bulk']['56']."</th>
																		<th>".$language['bulk']['61']."</th>
																		<th>".$language['bulk']['62']."</th>


																		<th>".$language['bulk']['57']."</th>
																		<th>Status</th>

																	</thead>
																	<tbody>
																		".$orders."
																	</tbody>
																</table>






															</form>






															";

}else{header("Location: index.php");}
			
				include_once("includes/tempte.php");
				?>
