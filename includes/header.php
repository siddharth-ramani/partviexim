<?php require_once __DIR__ . '/data.php';
require_once __DIR__.'/icons.php';
$pageTitle=$currentPage['data']['title']??$pageTitle??$siteName;
$pageDescription=$currentPage['data']['description']??$pageDescription??'';
$pageTitle=trim($currentPage['data']['seo_title']??'') ?: seo_page_title($currentPage['slug']??'index',$pageTitle);
$pageDescription=trim($currentPage['data']['seo_description']??'') ?: $pageDescription;
require_once __DIR__.'/site-url.php';
if(!empty($noIndex)||http_response_code()>=400||seo_is_preview())header('X-Robots-Tag: noindex, follow');
$skipTarget = (isset($productDetail) || !empty($useSiteBase)) ? (parse_url($_SERVER['REQUEST_URI'] ?? cms_base(), PHP_URL_PATH) ?? cms_base()) : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if (isset($productDetail) || !empty($useSiteBase)): ?><base href="<?= e(cms_base()) ?>"><?php endif; ?>
    <title><?php echo e($pageTitle . ' | ' . $siteName); ?></title><?php require __DIR__ . '/favicon.php'; ?>
    <meta name="description" content="<?php echo e($pageDescription); ?>">
    <?php require __DIR__ . '/seo.php'; ?>
    <?php $priorityImage=isset($productDetail)?$productDetail['image']:(isset($categoryDetail)?$categoryDetail['image']:(($currentPage['slug']??'')==='index'&&content_on('show_hero','index')?content_value('banner_1_image','index'):''));if($priorityImage): ?><link rel="preload" as="image" fetchpriority="high" href="<?= e(media_url($priorityImage)) ?>" <?php if(($currentPage['slug']??'')==='index'&&media_srcset($priorityImage)): ?>imagesrcset="<?= e(media_srcset($priorityImage)) ?>" imagesizes="(max-width:1280px) 96vw, 1240px"<?php endif; ?>><?php endif; ?>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/style.css'); ?>">
    <link rel="stylesheet" href="assets/css/refresh.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/refresh.css'); ?>">
    <?php if(content_has_custom_theme()): ?><link rel="stylesheet" href="theme.php?v=<?= e(cms_page('site')['version']) ?>"><?php endif; ?>
    <link rel="stylesheet" href="assets/css/client.css?v=<?= filemtime(__DIR__.'/../assets/css/client.css') ?>">
    <?php if(content_value('google_verification','site')!==''): ?><meta name="google-site-verification" content="<?= content_text('google_verification','site') ?>"><?php endif; ?>
</head>
<body>
<a class="skip-link" href="<?= e($skipTarget) ?>#main-content">Skip to content</a>
<header class="site-header sticky-top">
    <div class="top-strip">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><?php echo e(setting('tagline')); ?></span>
            <?php site_social_links('header-socials'); ?>
        </div>
    </div>
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            <a class="navbar-brand" href="./">
                <img decoding="async" width="1860" height="845" class="site-logo" src="<?php echo e(media_url(setting('logo'))); ?>" alt="<?php echo e(setting('site_name')); ?>">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link <?php echo activeClass('index.php'); ?>" href="./"><?= content_text('nav_home', 'site') ?></a></li>
                    <li class="nav-item"><a class="nav-link <?php echo activeClass('about.php'); ?>" href="about"><?= content_text('nav_about', 'site') ?></a></li>
                    <li class="nav-item dropdown products-dropdown">
                        <button class="nav-link dropdown-toggle <?php echo activeClass('products.php'); ?>" id="productsMenuToggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-controls="productsMenu"><?= content_text('nav_products', 'site') ?></button>
                        <ul class="dropdown-menu products-menu" id="productsMenu" aria-labelledby="productsMenuToggle">
                            <li class="products-menu-all"><a class="dropdown-item" href="products"><?= content_text('copy_fc3c3526ef', 'site') ?> <span aria-hidden="true">↗</span></a></li>
                            <?php foreach ($productCategories as $category=>$entry): ?>
                                <?php if($category==='Indian Spices'): ?>
                                    <li class="products-menu-label"><?= e($category) ?></li>
                                    <?php foreach($entry['products'] as $item): ?><li><a class="dropdown-item" href="products/<?= e($item['slug']) ?>"><?= e($item['name']) ?></a></li><?php endforeach; ?>
                                <?php elseif(count($entry['products'])===1): $item=$entry['products'][0]; ?>
                                    <li><a class="dropdown-item" href="products/<?= e($item['slug']) ?>"><?= e($item['name']) ?></a></li>
                                <?php else: ?><li><a class="dropdown-item" href="<?= e(category_url($category)) ?>"><?= e($category) ?></a></li><?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link <?php echo activeClass('certificates.php'); ?>" href="certificates"><?= content_text('nav_certificates', 'site') ?></a></li>
                    <?php if(content_on('show_blogs','site')): ?><li class="nav-item"><a class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']),['blogs.php','blog.php'])?'active':'' ?>" href="blogs"><?= content_text('nav_blogs','site') ?></a></li><?php endif; ?>
                    <li class="nav-item"><a class="nav-link <?php echo activeClass('contact.php'); ?>" href="contact"><?= content_text('nav_contact', 'site') ?></a></li>
                </ul>
                <a class="btn btn-sm btn-primary ms-lg-3 nav-inquiry" href="contact"><?= content_text('copy_bbaec07aaf', 'site') ?></a>
            </div>
        </div>
    </nav>
</header>
<main id="main-content" tabindex="-1">
