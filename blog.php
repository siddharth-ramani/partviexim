<?php
require_once __DIR__.'/includes/data.php';
$slug=is_string($_GET['slug']??null)?$_GET['slug']:'';$blogDetail=null;
foreach(content_blog_posts() as $record){if($record['data']['slug']===$slug){$blogDetail=$record['data'];break;}}
if(!$blogDetail){
    foreach(content_blog_posts() as $record)if(in_array($slug,$record['data']['previous_slugs']??[],true)){header('Location: '.cms_base().content_blog_url($record['data']),true,301);exit;}
    require __DIR__.'/404.php';exit;
}
$useSiteBase=true;$seoPath=content_blog_url($blogDetail);
$currentPage=['slug'=>'blog','data'=>['title'=>$blogDetail['title'],'description'=>$blogDetail['excerpt'],'seo_title'=>$blogDetail['seo_title']?:$blogDetail['title'],'seo_description'=>$blogDetail['seo_description']?:$blogDetail['excerpt']]];
require __DIR__.'/includes/header.php';require __DIR__.'/includes/catalogue-view.php';
?>
<article class="journal-article"><header class="journal-article-header container"><a class="text-link" href="blogs">← <?= content_text('back_label','blogs') ?></a><div class="article-meta"><span class="eyebrow dark"><?= e($blogDetail['label']) ?></span></div><h1><?= e($blogDetail['title']) ?></h1><p class="lead-copy"><?= e($blogDetail['excerpt']) ?></p></header><div class="container"><img class="article-cover" src="<?= e(media_url($blogDetail['image'])) ?>" alt="<?= e($blogDetail['image_alt']??$blogDetail['title']) ?>" width="1200" height="650" fetchpriority="high"><div class="article-body"><?php foreach(preg_split('/\R{2,}/',trim($blogDetail['text'])) as $block): ?><?php if(str_starts_with($block,'## ')): ?><h2><?= e(substr($block,3)) ?></h2><?php else: ?><p><?= e($block) ?></p><?php endif; ?><?php endforeach; ?><a class="btn btn-primary" href="contact"><?= content_text('enquiry_label','blogs') ?> ↗</a></div></div></article>
<?php catalogue_cta();require __DIR__.'/includes/footer.php'; ?>
