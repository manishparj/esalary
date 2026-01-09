<?php
$request_url  = 'http://10.1.60.142/reciver.php';
$curl = curl_init( $request_url );
# Setup request to send json via POST.
$myarrray=array("Volvo","BMW","Toyota");
$send_data = json_encode($myarray);  
curl_setopt( $curl, CURLOPT_POSTFIELDS, $send_data );
curl_setopt( $curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json'));
# Return response instead of printing.
curl_setopt( $curl, CURLOPT_RETURNTRANSFER, true );
# Send request.
$result = curl_exec($curl);
curl_close($curl);
# Print response.
echo "<pre>$result</pre>";
?>