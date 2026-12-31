<?php
// Temporary, single-release data upgrade. Removed immediately after verification.
header('Cache-Control: no-store, private');header('X-Robots-Tag: noindex, nofollow');header('X-Content-Type-Options: nosniff');
if(($_SERVER['REQUEST_METHOD']??'')!=='POST'||time()>1798702059||!hash_equals('900f4f96196c6de0cd04e2355fb7715e17eaf4ee8f56c8a59f3eac4944de0a94',hash('sha256',$_SERVER['HTTP_X_PARTHVI_RELEASE_KEY']??''))){http_response_code(404);exit;}
if(!is_file(__DIR__.'/../includes/client-refresh.php')||!is_file(__DIR__.'/../database/client-2026-images.json')||!is_file(__DIR__.'/../assets/documents/parthvi-exim-product-catalogue-2026.pdf')||!is_file(__DIR__.'/../assets/images/client-2026/white-onion-powder.webp')){http_response_code(503);exit;}
header('Content-Type: application/json; charset=UTF-8');
try{
 require_once __DIR__.'/../includes/client-refresh.php';
 $before=['admins'=>(int)cms_db()->query('SELECT COUNT(*) FROM admins')->fetchColumn(),'inquiries'=>(int)cms_db()->query('SELECT COUNT(*) FROM inquiries')->fetchColumn()];
 $shared=cms_page('site')['data'];
 if(!empty($shared['_client_refresh_v1'])){echo json_encode(['success'=>true,'already_applied'=>true,'products_published'=>count(cms_records('products')),'articles_published'=>count(cms_records('blogs'))]);exit;}
 $result=client_refresh_apply();
 echo json_encode(['success'=>true,'admin_accounts_preserved'=>(int)cms_db()->query('SELECT COUNT(*) FROM admins')->fetchColumn()===$before['admins'],'inquiries_not_removed'=>(int)cms_db()->query('SELECT COUNT(*) FROM inquiries')->fetchColumn()>=$before['inquiries']]+$result);
}catch(Throwable $e){error_log('Client release data upgrade failed: '.$e->getMessage());http_response_code(500);echo json_encode(['success'=>false,'error'=>'The release data upgrade could not be completed.']);}
