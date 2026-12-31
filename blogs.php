<?php
$pageTitle='Ingredient Guides & Product Notes';
$pageDescription='Read Parthvi Exim ingredient guides on dehydrated vegetables, spices, peanuts and natural products.';
require __DIR__.'/includes/header.php';require __DIR__.'/includes/catalogue-view.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow dark"><?= content_text('eyebrow','blogs') ?></span><h1><?= content_text('heading','blogs') ?></h1><p><?= content_text('intro','blogs') ?></p></div></section>
<section class="section-pad"><div class="container"><div class="journal-grid"><?php client_blog_cards(); ?></div><?php if(!content_blog_posts()): ?><p>Our ingredient guides will be available here soon.</p><?php endif; ?></div></section>
<?php catalogue_cta();require __DIR__.'/includes/footer.php'; ?>
