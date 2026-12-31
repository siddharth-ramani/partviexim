<?php
// Shared product presentation for the home and catalogue pages.
function product_card(array $product,string $group=''): void { ?>
<article class="catalogue-card" <?= $group!==''&&content_product_group($product['category'])!==$group?'hidden':'' ?> data-group="<?= e(content_product_group($product['category'])) ?>" data-category="<?= e($product['category']) ?>" data-search="<?= e(strtolower($product['name'].' '.$product['category'].' '.$product['short'])) ?>">
    <a class="product-photo" href="products/<?= e($product['slug']) ?>" tabindex="-1" aria-hidden="true"><img loading="lazy" decoding="async" width="400" height="400" src="<?= e(media_url($product['image'])) ?>" srcset="<?= e(media_srcset($product['image'])) ?>" sizes="(max-width:575px) 45vw, (max-width:991px) 45vw, 280px" alt="<?= e($product['name']) ?>"></a>
    <div class="catalogue-card-body"><span class="eyebrow"><?= e($product['category']) ?></span><h3><a href="products/<?= e($product['slug']) ?>"><?= e($product['name']) ?></a></h3><p><?= e($product['short']) ?></p><a class="card-link" href="products/<?= e($product['slug']) ?>"><?= content_text('product_link_label','site') ?> <span aria-hidden="true">↗</span></a></div>
</article>
<?php }
function catalogue_cta(): void { if(!content_on('show_cta','site'))return; ?>
<section class="fresh-cta"><div class="container"><div><span class="eyebrow dark"><?= content_text('copy_075efbca80', 'site') ?></span><h2><?= content_text('copy_9ab3a01287', 'site') ?><br><?= content_text('copy_02edeb90b4', 'site') ?></h2><p><?= content_text('copy_106986fa82', 'site') ?></p></div><a href="<?= content_text('cta_link','site') ?>" class="btn btn-primary"><?= content_text('copy_9a56902bc1', 'site') ?> <span aria-hidden="true">↗</span></a></div></section>
<?php }

function client_catalogue_banner(): void {
    $file=content_value('catalogue_file','site');
    if(!content_on('show_catalogue','site')||!is_file(__DIR__.'/../'.$file))return;
?>
<section class="catalogue-download section-pad"><div class="container"><div class="catalogue-download-inner"><img loading="lazy" src="<?= content_image('catalogue_image','site') ?>" width="300" height="300" alt="Parthvi Exim product catalogue cover"><div><span class="eyebrow dark"><?= content_text('catalogue_eyebrow','site') ?></span><h2><?= content_text('catalogue_heading','site') ?></h2><p><?= content_text('catalogue_copy','site') ?></p><a class="btn btn-primary" href="<?= e($file) ?>" download><?= site_icon('download') ?> <?= content_text('catalogue_label','site') ?></a><span class="download-meta">PDF · <?= number_format(filesize(__DIR__.'/../'.$file)/1048576,1) ?> MB</span></div></div></div></section>
<?php }
function client_blog_cards(int $limit=0): void {
    $posts=content_blog_posts();if($limit)$posts=array_slice($posts,0,$limit);
    foreach($posts as $record):$p=$record['data']; ?>
    <article class="journal-card"><a class="journal-image" href="<?= e(content_blog_url($p)) ?>" tabindex="-1" aria-hidden="true"><img loading="lazy" src="<?= e(media_url($p['image'])) ?>" width="600" height="400" alt="<?= e($p['image_alt']??$p['title']) ?>"></a><div><span class="eyebrow dark"><?= e($p['label']) ?></span><h3><a href="<?= e(content_blog_url($p)) ?>"><?= e($p['title']) ?></a></h3><p><?= e($p['excerpt']) ?></p><a class="text-link" href="<?= e(content_blog_url($p)) ?>"><?= content_text('read_label','blogs') ?> <span aria-hidden="true">↗</span></a></div></article>
    <?php endforeach;
}
