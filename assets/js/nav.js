        document.addEventListener('DOMContentLoaded', function() {
            'use strict';

            // ----- MOBILE MENU & BACKDROP (unchanged) -----
            const navbarCollapse = document.getElementById('navbarContent');
            const mobileMenuButton = document.querySelector('.navbar-toggler');
            const closeMenuBtn = document.querySelector('.menu-close-btn');
            const siteHeader = document.querySelector('.site-header');
            
            // Create backdrop if not exists
            let navbarBackdrop = document.querySelector('.navbar-backdrop');
            if (!navbarBackdrop && navbarCollapse) {
                navbarBackdrop = document.createElement('div');
                navbarBackdrop.className = 'navbar-backdrop';
                navbarCollapse.parentNode.insertBefore(navbarBackdrop, navbarCollapse.nextSibling);
            }

            // Bootstrap collapse instance
            let bsCollapse;
            if (navbarCollapse) {
                bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                if (!bsCollapse) {
                    bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });
                }
            }

            function handleShow() {
                if (navbarBackdrop) navbarBackdrop.classList.add('show');
                document.body.classList.add('no-scroll');
            }
            function handleHide() {
                if (navbarBackdrop) navbarBackdrop.classList.remove('show');
                document.body.classList.remove('no-scroll');
            }
            if (navbarCollapse) {
                navbarCollapse.addEventListener('show.bs.collapse', handleShow);
                navbarCollapse.addEventListener('hide.bs.collapse', handleHide);
            }

            // Close menu: backdrop, close button, nav links, resize, escape
            if (navbarBackdrop) {
                navbarBackdrop.addEventListener('click', () => bsCollapse?.hide());
            }
            if (closeMenuBtn) {
                closeMenuBtn.addEventListener('click', () => bsCollapse?.hide());
            }
            document.querySelectorAll('.navbar-nav .nav-link:not(.dropdown-toggle)').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992 && bsCollapse) bsCollapse.hide();
                });
            });
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992 && bsCollapse) bsCollapse.hide();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && window.innerWidth < 992 && bsCollapse) {
                    if (navbarCollapse?.classList.contains('show')) bsCollapse.hide();
                }
            });

            // ----- DESKTOP SCROLL EFFECT: SLIDE UP 70px, STICKY TOP -----
            const scrollThreshold = 50; // scroll beyond 50px to activate
            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                
                // Desktop only (≥992px)
                if (window.innerWidth >= 992) {
                    if (currentScroll > scrollThreshold) {
                        siteHeader.classList.add('header-scrolled');
                    } else {
                        siteHeader.classList.remove('header-scrolled');
                    }
                }
            });

            console.log('✅ Desktop: scroll → slide up 70px & sticky top');
        });