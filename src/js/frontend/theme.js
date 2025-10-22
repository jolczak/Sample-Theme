import { Icons } from "./icons";
import Splide from '@splidejs/splide';
import { CountUp } from 'countup.js';
import { runWhenInView } from './utils';

const Theme = {
	init: function() {
		this.bindEvents();
        this.headerTransparencyToggle();
        this.toggleFaq();
        this.initBoardSlider();
        this.initBannerCounters();
        this.initLogoSlider();
	},

    bindEvents: function() {
        document.querySelector('.site-header__mobile-nav-toggle').addEventListener('click', this.toggleMobileNav);
        document.querySelector('.site-header__search-toggle').addEventListener('click', this.toggleSearch);
        window.addEventListener('scroll', this.headerTransparencyToggle);        
    },

    toggleMobileNav: function() {
        document.querySelector('.site-header__nav .menu-main-container').classList.toggle('active');

        if(document.querySelector('.site-header__nav .close') == null) {
            const close = document.createElement('button');
            close.classList.add('close');
            close.innerHTML = Icons['close'];

            close.addEventListener('click', (e) => {
                document.querySelector('.site-header__nav .menu-main-container').classList.remove('active')
            });

            document.querySelector('.site-header__nav .menu-main-container').append(close);
        }
    },

    toggleSearch: function() {
        document.querySelector('.site-header__search-toggle').classList.toggle('active');
        document.querySelector('.site-search').classList.toggle('active');
    },

    headerTransparencyToggle: function() {
        const target = document.querySelector('.site-header--transparency-enabled');

        if(target == null) return;

        if(window.scrollY > 0) {
            target.classList.remove('site-header--transparent');
        } else {
            target.classList.add('site-header--transparent');
        }
    },

    toggleFaq: function() {
        const targets = document.querySelectorAll('.faq-item__toggle');

        Array.from(targets).forEach(target => {
            target.addEventListener('click', (e) => {
                const btn = e.currentTarget;
                
                btn.parentElement.classList.toggle('faq-item--active');
            })
        })
    },

    initBoardSlider: function() {
        const targets = document.querySelectorAll('.the-board__items.splide');

        if(!targets.length) return;

        Array.from(targets).forEach(target => {
            document.addEventListener( 'DOMContentLoaded', function() {
                var splide = new Splide( target, {
                    type   : 'loop',
                    arrows : true,
                    arrowPath: 'M3.077,0V6.154H29.508L0,35.662,4.338,40,33.846,10.492V36.923H40V0Z',
                    autoplay: true,
                    pauseOnHover: false,
                    perPage: 3,
                    perMove: 1,
                    pagination: false,
                    gap: 'var(--theme--space--50)',
                    breakpoints: {
                        700: {
                            perPage: 2
                        },
                        500: {
                            perPage: 1
                        }
                    }
                } );
                splide.mount();
            } );
        });
    },

    initBannerCounters: function() {
        const targets = document.querySelectorAll('.banner-stat__main span[data-countup-number]');

        if(!targets.length) return;

        Array.from(targets).forEach(target => {
            runWhenInView(target, this.startCounting);
        })
    },

    startCounting: function(target) {
        const countUp = new CountUp(target, target.getAttribute('data-countup-number'));
        countUp.start();
    },

    initLogoSlider: function() {
        const targets = document.querySelectorAll('.members__logos');

        if(!targets.length) return;

        Array.from(targets).forEach(target => {
            document.addEventListener( 'DOMContentLoaded', function() {
                var splide = new Splide( target, {
                    type   : 'loop',
                    arrows : false,
                    pauseOnHover: false,
                    pauseOnFocus: false,
                    perPage: 2,
                    perMove: 2,
                    gap: '20px',
                    pagination: true,
                    autoplay: true,
                    mediaQuery: 'min',
                    breakpoints: {
                        500: {
                            perPage: 4,
                            perMove: 4
                        },
                        768: {
                            perPage: 5,
                            perMove: 5
                        },
                        1200: {
                            perPage: 6,
                            perMove: 6
                        }
                    }
                } );
                splide.mount();
                
            } );
        })
    },
}

Theme.init();