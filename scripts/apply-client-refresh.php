<?php
// Run once after deploying the client refresh. Existing later CMS edits are preserved.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../includes/client-refresh.php';
$result=client_refresh_apply();
echo 'Client refresh applied. Product photographs updated: '.$result['products_updated'].PHP_EOL;
