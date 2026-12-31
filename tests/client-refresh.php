<?php
// Run only against the isolated development router on 127.0.0.1:8097.
$base='http://127.0.0.1:8097';$cookie=tempnam(sys_get_temp_dir(),'parthvi-client-');$passed=0;
function req(string $path,?array $data=null): array {
    global $base,$cookie;$c=curl_init($base.$path);
    curl_setopt_array($c,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HEADER=>true,CURLOPT_COOKIEJAR=>$cookie,CURLOPT_COOKIEFILE=>$cookie]);
    if($data!==null){curl_setopt($c,CURLOPT_POST,true);curl_setopt($c,CURLOPT_POSTFIELDS,$data);}
    $raw=curl_exec($c);if($raw===false)throw new RuntimeException(curl_error($c));
    $n=curl_getinfo($c,CURLINFO_HEADER_SIZE);$status=curl_getinfo($c,CURLINFO_RESPONSE_CODE);curl_close($c);
    return ['status'=>$status,'body'=>substr($raw,$n)];
}
function check(bool $ok,string $message): void {global $passed;if(!$ok)throw new RuntimeException('FAIL: '.$message);$passed++;echo "PASS: $message\n";}
function form(string $html): array {
    $d=new DOMDocument();@$d->loadHTML($html);$xp=new DOMXPath($d);$out=[];
    foreach($xp->query('//form[contains(@class,"editor-form")]//input | //form[contains(@class,"editor-form")]//textarea') as $f){
        $name=$f->getAttribute('name');$type=$f->getAttribute('type');
        if(!$name||in_array($type,['file','submit'])||($type==='checkbox'&&!$f->hasAttribute('checked')))continue;
        $out[$name]=$f->nodeName==='textarea'?$f->textContent:$f->getAttribute('value');
    }return $out;
}
try{
    $r=req('/admin/login.php');preg_match('/name="csrf" value="([a-f0-9]+)"/',$r['body'],$m);
    $r=req('/admin/login.php',['csrf'=>$m[1],'email'=>'admin@gmail.com','password'=>getenv('PARTHVI_TEST_PASSWORD')?:'123456']);check($r['status']===302,'Admin sign-in');
    $page=req('/admin/index.php?section=pages&slug=index');$fields=form($page['body']);check(isset($fields['copy_banner_1_title'],$fields['copy_family_4_title'],$fields['copy_range_5_title']),'Banners, four groups and five-product range have editable fields');
    $fields['copy_banner_1_title']='QA client banner';check(req('/admin/index.php?section=pages&slug=index',$fields)['status']===302,'Save banner title');check(str_contains(req('/')['body'],'QA client banner'),'Saved banner appears publicly');
    $url='/admin/index.php?section=blogs&edit=new';$fields=form(req($url)['body']);$fields=array_merge($fields,['title'=>'QA ingredient guide','slug'=>'qa-ingredient-guide','label'=>'BUYER GUIDE','excerpt'=>'A test ingredient guide introduction.','text'=>"## A section heading\n\nA plain-text paragraph with <script>alert(1)</script>.",'image_alt'=>'Test ingredient photograph','seo_title'=>'QA Ingredient Search Title','seo_description'=>'A unique description for this isolated article.','position'=>'9','published'=>'1']);
    $fields['image']=new CURLFile(dirname(__DIR__).'/assets/images/parthvi-exim-client-logo.png','image/png','test-image.png');
    check(req($url,$fields)['status']===302,'Create and publish article');
    $article=req('/blogs/qa-ingredient-guide');check($article['status']===200&&str_contains($article['body'],'QA ingredient guide'),'Article route renders');check(str_contains($article['body'],'<h2>A section heading</h2>')&&str_contains($article['body'],'&lt;script&gt;alert(1)&lt;/script&gt;'),'Article headings render and HTML remains escaped');check(str_contains($article['body'],'QA Ingredient Search Title')&&str_contains($article['body'],'BlogPosting'),'Article SEO title and schema render');check(str_contains(req('/sitemap.xml')['body'],'blogs/qa-ingredient-guide'),'Published article enters sitemap');
    $list=req('/admin/index.php?section=blogs')['body'];$doc=new DOMDocument();@$doc->loadHTML($list);$xp=new DOMXPath($doc);$edit='';foreach($xp->query('//tr') as $tr)if(str_contains($tr->textContent,'QA ingredient guide')){$a=$xp->query('.//a[contains(@href,"edit=")]',$tr)->item(0);$edit='/admin/'.$a->getAttribute('href');}
    check($edit!=='','Saved article is editable');$fields=form(req($edit)['body']);$fields['slug']='qa-guide-renamed';check(req($edit,$fields)['status']===302,'Rename article URL');check(req('/blogs/qa-ingredient-guide')['status']===301&&req('/blogs/qa-guide-renamed')['status']===200,'Previous article URL redirects');
    $fields=form(req($edit)['body']);unset($fields['published']);check(req($edit,$fields)['status']===302,'Save article as draft');check(req('/blogs/qa-guide-renamed')['status']===404&&!str_contains(req('/sitemap.xml')['body'],'blogs/qa-guide-renamed'),'Draft is removed from public routes and sitemap');
    $fields=form(req($edit)['body']);$fields['slug']='../invalid';check(str_contains(req($edit,$fields)['body'],'lowercase letters'),'Invalid article URL rejected');
    $product=req('/admin/index.php?section=products')['body'];$doc=new DOMDocument();@$doc->loadHTML($product);$xp=new DOMXPath($doc);$edit='';foreach($xp->query('//tr') as $tr)if(str_contains($tr->textContent,'White Onion Flakes')){$edit='/admin/'.$xp->query('.//a[contains(@href,"edit=")]',$tr)->item(0)->getAttribute('href');break;}
    $fields=form(req($edit)['body']);$fields['gallery_0']=new CURLFile(dirname(__DIR__).'/assets/images/parthvi-exim-client-logo.png','image/png','gallery.png');check(req($edit,$fields)['status']===302,'Upload additional product photograph');check(str_contains(req('/products/white-onion-flakes')['body'],'data-gallery-src='),'Uploaded product gallery appears publicly');$fields=form(req($edit)['body']);$fields['remove_gallery_0']='1';req($edit,$fields);check(!str_contains(req('/products/white-onion-flakes')['body'],'data-gallery-src='),'Additional product photograph can be removed');
    $home=req('/')['body'];check(substr_count($home,'data-banner-slide')===4&&substr_count($home,'data-banner-dot=')===4,'Four banner slides and four controls render');check(req('/blogs/not-a-real-article')['status']===404,'Unknown article returns 404');
    echo "\n$passed client refresh integration checks passed.\n";
}finally{@unlink($cookie);}
