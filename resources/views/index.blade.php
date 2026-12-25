<?php

/*

type: layout
content_type: static
name: Home
position: 1
description: Home

*/


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wedding</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/wedding.css') }}?v=wed1">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="/vendor/microweber-packages/frontend-assets-libs/mdi/css/materialdesignicons.min.css">
</head>
<body class="Wedding">
    <header class="wd-header">
        <div class="container">
            <div class="wd-header-inner">
                <a class="wd-brand" href="{{ site_url() }}">
                    <img src="{{ template_asset('img/logo.png') }}" alt="Wedding logo">
                    <span>Wedding</span>
                </a>
                <div class="navigation-holder">
                    <module type="menu" name="Wedding navigation" template="bootstrap5" />
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="wd-hero edit" rel="global" field="wedding_hero" style="background-image:url('{{ template_asset('img/hero.jpg') }}')">
            <div class="wd-hero-copy">
                <span class="wd-eyebrow">Two hearts, one story</span>
                <h1>We are getting married</h1>
                <p>Join us as we celebrate the beginning of our forever. Explore our story, the big day, and everything you need to know.</p>
                <a class="btn btn-primary" href="#wd-content">Our Story</a>
            </div>
        </section>

        <div id="wd-content" class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="features/skin-2"/>
            <module type="layouts" template="videos/skin-1"/>
            <module type="layouts" template="gallery/skin-3"/>
            <module type="layouts" template="content/skin-2"/>
            <module type="layouts" template="blog/skin-1"/>
            <module type="layouts" template="testimonials/skin-3"/>
        </div>
    </main>

    <footer class="wd-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <a class="wd-brand" href="{{ site_url() }}">
                        <img src="{{ template_asset('img/logo_footer.png') }}" alt="Wedding logo">
                        <span>Wedding</span>
                    </a>
                    <div class="wd-socials">
                        <module type="social_links" template="skin-1"/>
                    </div>
                </div>
                <div class="col-md-6 text-md-end edit" rel="global" field="footer_tagline">
                    <p class="mb-0">Thank you for being part of our journey.</p>
                </div>
            </div>
            <div class="wd-copy edit" rel="global" field="footer_copyright">
                <p class="mb-0">&copy; All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <button id="to-top" class="btn btn-primary btn-square" type="button" aria-label="Back to top" style="position:fixed;right:20px;bottom:20px;display:none;z-index:1040;"><i class="mdi mdi-arrow-up mdi-18px lh-1 m-0"></i></button>

    <script>
        (function () {
            var toTop = document.getElementById('to-top');
            if (!toTop) return;
            function onScroll() {
                toTop.style.display = window.pageYOffset > 400 ? 'inline-flex' : 'none';
            }
            window.addEventListener('scroll', onScroll);
            toTop.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            onScroll();
        })();
    </script>
</body>
</html>
