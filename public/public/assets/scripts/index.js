const calculator = document.getElementById('calculator');
const counter = document.querySelector('.counter');
const footer = document.querySelector('footer');
const homeSections = document.querySelectorAll('.home-section');
const homeTab = document.getElementById('pills-home-tab');
const isDesktop = window.matchMedia('(hover: hover)')?.matches;
const isMobile = 'ontouchstart' in window || navigator?.maxTouchPoints;
const mainNav = document.querySelector('.main-nav');
const mainNavContent = document.getElementById('mainNavContent');
const mainNavLink = document.querySelectorAll('.main-nav__link');
const mainNavLinkArr = Array.prototype.slice.call(mainNavLink);
const mainNavContainer = mainNav?.querySelector('.main-nav__container');
const mainNavHeader = mainNav?.querySelector('.main-nav__header');
const mainNavList = mainNav?.querySelector('.main-nav__list');

const navbarToggler = document.querySelector('.navbar-toggler');

const printBtn = document.querySelector('.u-btn-print');
const profileTab = document.getElementById('pills-profile-tab');
const searchForm = document.getElementById('searchForm');
const searchToggle = document.getElementById('searchToggle');
const shareCopyBtn = document.querySelector('.share-toggle__btn--share');
const shareToggle = document.getElementById('shareToggle');
const shareToggleBtn = document.getElementById('shareToggleBtn');
const smallScreen = window.matchMedia('(max-width: 1199.5px)')?.matches;
const tabsContainers = [...document.querySelectorAll('.tabs__container')];
const timelineContainer = document.querySelector('.timeline__container');
const timeline = document.querySelector('.timeline');
// const videoThumbs = document.getElementById('videoThumbs');
const widgetToggle = document.getElementById('widgetToggle');
const widgetCalc = document.getElementById('widgetCalc');
const brandVideo = document.getElementById('brandVideo');

if (brandVideo) {
    const brandVideoContainer = document.querySelector('.brand-video');
    const brandLogo = document.querySelector('.brand');

    setTimeout(() => {
        if (!brandVideoContainer.classList.contains('brand-video--started')) {
            brandLogo.classList.add('brand--rise');
        }
    }, 1000);

    brandVideo.addEventListener(
        'play',
        () => {
            brandVideoContainer.classList.add('brand-video--started');
        },
        false
    );
    brandVideo.addEventListener(
        'loadeddata',
        () => {
            brandVideoContainer.classList.add('brand-video--opacity');
        },
        false
    );
    brandVideo.addEventListener(
        'ended',
        () => {
            brandVideoContainer.remove('brand-video--started');
            brandVideoContainer.classList.add('brand-video--dismissed');
            brandLogo.classList.add('brand--rise');
        },
        false
    );
}

if (widgetToggle && widgetCalc) {
    document.addEventListener('click', (ev) => {
        if (
            ev.target !== widgetToggle &&
            widgetToggle.classList.contains('widget__toggle--open') &&
            !widgetCalc.contains(ev.target)) {
            widgetToggle.click();
        }
    });
    const calcOpenState = localStorage.getItem('calcOpenState');

    if (+calcOpenState === 1 || calcOpenState === null) {
        widgetToggle.classList.add('widget__toggle--open');
        widgetCalc.classList.add('widget__calculator--open');
        widgetToggle.setAttribute('aria-expanded', true);
    } else if (+calcOpenState === 0) {
        widgetToggle.classList.remove('widget__toggle--open');
        widgetCalc.classList.remove('widget__calculator--open');
        widgetToggle.setAttribute('aria-expanded', false);
    }
    const EURFIXING = 1.95583;
    const setText = (el, text) => (el.textContent = text);
    const addZero = n => (n > 9 ? n : '0' + n);
    const convert = (amount, coef) => amount * coef;

    const convertHandler = (ev, coef, toChange) => {
        const parsed = ev.target.value.replace(/\s/g, '').replace(',', '.');
        const amount = Number(parsed);

        if (Number.isNaN(amount)) {
            ev.target.value = 0;
            toChange.value = 0;
            return;
        }

        if (/\s/.test(ev.target.value)) {
            ev.target.value = parsed;
        }
        toChange.value = Number(convert(amount, coef).toFixed(2)).toString().replace('.', ',');
    };

    widgetToggle.addEventListener('click', widgetToggleHandler);
    function widgetToggleHandler() {
        widgetToggle.classList.toggle('widget__toggle--open');
        widgetCalc.classList.toggle('widget__calculator--open');

        if (widgetToggle.classList.contains('widget__toggle--open')) {
            widgetToggle.setAttribute('aria-expanded', true);
            localStorage.setItem('calcOpenState', 1);
        } else {
            widgetToggle.setAttribute('aria-expanded', false);
            localStorage.setItem('calcOpenState', 0);
        }
    }
    const lev = document.getElementById('widgetCalcLev');
    const euro = document.getElementById('widgetCalcEuro');
    euro.addEventListener('keyup', ev => {
        convertHandler(ev, EURFIXING, lev);
    });
    lev.addEventListener('keyup', ev => {
        convertHandler(ev, 1 / EURFIXING, euro);
    });
}

const throttle = (fn, time) => {
    let t = true;
    return (...args) => {
        if (t) {
            fn(...args);
            t = false;
            setTimeout(() => {
                t = true;
            }, time);
        }
    };
};
const ariaToggle = element => {
    if (element.getAttribute('aria-expanded') === 'false') {
        element.setAttribute('aria-expanded', 'true');
    } else {
        element.setAttribute('aria-expanded', 'false');
    }
};

const resetAria = (elm, parentElm, selector) => {
    const ariaElTrue = [...parentElm.querySelectorAll(selector)].filter(e => elm !== e && e.getAttribute('aria-expanded') === 'true');
    ariaElTrue.map(item => ariaToggle(item));
};

const createBtn = className => {
    const btn = document.createElement('button');
    btn.classList.add(`${className}`);
    return btn;
};

const injectCss = cssRule => {
    const style = document.createElement('style');
    style.innerHTML = `${cssRule}`;
    document.querySelector('head').appendChild(style);
};

const headerHeight = () => {
    const header = document.querySelector('.header');
    const headerHeight = header.getBoundingClientRect().height;
    injectCss(`.big-hero {--headerHeight: ${headerHeight}px}`);
};

const mainNavMargin = () => {
    if (window.innerWidth >= 992 && mainNavContainer) {
        const padding = (window.innerWidth - mainNavContainer.offsetWidth) / 2;
        mainNavContainer.style = `margin-left: ${padding}px`;
    }
};
const mainNavOnScorollHadnler = () => {
    const scrollTreshold = window.innerHeight / 4;
    const scrollPosition = window.scrollY;
    const headerNav = document.querySelector('.header__nav');
    if (headerNav) {
        scrollPosition >= scrollTreshold ? headerNav.classList.add('main-nav--fixed') : headerNav.classList.remove('main-nav--fixed');
    }
};
const outsideToggleClickHandler = e => {
    if (e.target !== shareToggle && e.target !== shareToggleBtn) {
        shareToggle.classList.remove('d-block');
        shareToggleBtn.setAttribute('aria-expanded', false);
    }
};

const pillsTabing = element => {
    const tabsBtns = element.querySelectorAll('.tabs__btn');
    const tabsWidth = 100 / tabsBtns.length;
    const ul = element.querySelector('.tabs.nav');

    ul.style.setProperty('--tabsWidth', tabsWidth + '%');

    tabsBtns.forEach((btn, i) => {
        btn.addEventListener('click', () => {
            ul.style.setProperty('--tabOffset', i * tabsWidth + '%');
        });
    });
};

if (mainNav) {
    const submenuToggleArr = Array.prototype.slice.call(document.querySelectorAll('.main-nav__item > button.main-nav__link[aria-expanded]'));
    const subnavToggleArr = Array.prototype.slice.call(document.querySelectorAll('.subnav__item > button.subnav-toggle'));

    const langLink = mainNav.querySelector('.main-nav__link--lang');
    const mainNavRight = mainNav.querySelector('.main-nav__right');

    const subToggle = item => {
        item.addEventListener('click', e => {
            let parentMenu = e.target.parentElement.parentElement;
            ariaToggle(item);
            resetAria(e.target, parentMenu, '.subnav-toggle');
        });
    };

    submenuToggleArr.forEach(subToggle);
    subnavToggleArr.forEach(subToggle);

    if (isDesktop) {
        const throttledResize = throttle(mainNavMargin, 50);
        window.addEventListener('resize', throttledResize);
    }

    const searchToggleHandler = () => {
        searchForm.classList.toggle('search__form--open');
        ariaToggle(searchToggle);
    };
    if (navbarToggler) {
        navbarToggler.addEventListener('click', () => mainNav.classList.toggle('main-nav--open'));
    }

    if (printBtn) {
        printBtn.addEventListener('click', () => {
            window.print();
        });
    }

    if (searchToggle) {
        searchToggle.addEventListener('click', searchToggleHandler);

        shareCopyBtn && shareCopyBtn.addEventListener('click', () => navigator.clipboard.writeText(window.location.href));
    }
    if (window.innerWidth > 992 && window.innerWidth < 1399.5 && mainNavList) {
        if (searchToggle) {
            const search = mainNav.querySelector('.main-nav__search');
            const li = document.createElement('li');
            li.classList.add('main-nav__item');
            mainNavList.appendChild(li);

            li.appendChild(search);
        }
    }

    if (window.innerWidth < 991.5) {
        if (langLink && mainNavHeader) {
            mainNavHeader.appendChild(langLink);
        }

        if (searchToggle && mainNavHeader) {
            const search = mainNav.querySelector('.main-nav__search');
            mainNavHeader.appendChild(search);
        }

        if (mainNavRight && mainNavList) {
            const li = document.createElement('li');
            li.classList.add('main-nav__item');
            mainNavList.appendChild(li);
            li.appendChild(mainNavRight);
        }
    }
    mainNavMargin();
    if (window.innerWidth > 991.5) {
        headerHeight();
    }

    document.addEventListener('click', ev => {
        if (ev.target !== mainNav && !mainNav.contains(ev.target) && navbarToggler.getAttribute('aria-expanded') === 'true') {
            navbarToggler.click();
        }
    });

    if (window.innerWidth > 992) {
        window.addEventListener('scroll', throttle(mainNavOnScorollHadnler, 50));
    }
}
if (shareToggleBtn) {
    shareToggleBtn.addEventListener('click', shareToggleHandler);
    document.addEventListener('click', outsideToggleClickHandler);
}

if (homeSections.length) {
    const tf = throttle(() => {
        const el = [...homeSections].find(e => {
            const rect = e.getBoundingClientRect();
            return (
                rect.top + rect.height / 1.5 > 0 && // top
                rect.left + rect.width / 1.5 > 0 && // left
                rect.top + rect.height / 1.5 < (window.innerHeight || document.documentElement.clientHeight) && // bottom
                rect.left + rect.width / 1.5 < (window.innerWidth || document.documentElement.clientWidth) // right
            );
        });
        if (el) {
            if (el.querySelector('.tabs-widget-container')) {
                const tab = el.querySelector('.btn.tabs__btn.active').id;
                const subtab = el.querySelector('.accord__btn.btn:not(.collapsed)');
                history.replaceState(null, null, '#' + tab + (subtab ? subtab.dataset.bsTarget : ''));
            } else {
                history.replaceState(null, null, '#' + el.id);
            }
        }
    }, 200);

    window.addEventListener('scroll', tf);
}

[...document.querySelectorAll('.accord__btn')].map(e =>
    e.addEventListener('click', () => {
        setTimeout(() => {
            if (!e.classList.contains('collapsed')) {
                window.location.hash = e.parentElement.id;
            }
        }, 100);
    })
);

tabsContainers.map(e => pillsTabing(e));

if (timelineContainer && timeline) {
    const prev = document.getElementById('tmlnPrev');
    const next = document.getElementById('tmlnNext');
    const columns = document.getElementsByClassName('timeline__col');
    const calcColsWidth = cols => {
        if (!cols) {
            return 0;
        }
        const lastItemRect = cols[cols.length - 1].lastElementChild.getBoundingClientRect();
        const colCount = cols.length;
        const colRect = cols[0].getBoundingClientRect();
        const totalW = (colRect.width + colRect.left) * colCount;

        return totalW + lastItemRect.right - totalW;
    };

    const hideOrShowButtons = (buttons = [], columsWidth) => {
        const viewPortWidth = window.innerWidth;
        buttons.map(e => (viewPortWidth > columsWidth + 10 ? e.classList.add('d-none') : e.classList.remove('d-none')));
    };
    hideOrShowButtons([prev, next], calcColsWidth(columns));
    let resizeTimeout;

    window.addEventListener('resize', () => {
        if (resizeTimeout) {
            clearTimeout(resizeTimeout);
        }

        resizeTimeout = setTimeout(() => {
            hideOrShowButtons([prev, next], calcColsWidth(columns));
        }, 500);
    });
    timeline.scroll(0, 0);
    let isScrolling = false;
    const horizontalyScrollElement = (element, scrollby, animationTime, totalScroll) => {
        let interval;
        if (isScrolling) {
            return;
        }

        isScrolling = true;
        const intervalTime = Math.abs(animationTime / (totalScroll / scrollby));
        let temp = scrollby < 0 ? totalScroll : 0;

        interval = setInterval(() => {
            temp += scrollby;

            if ((temp <= 0 && scrollby < 0) || (temp >= totalScroll && scrollby > 0)) {
                clearInterval(interval);

                isScrolling = false;
            }

            element.scroll(element.scrollLeft + scrollby, 0);
        }, intervalTime);
    };

    let xDown = null;
    let yDown = null;
    const handleTouchStart = ev => {
        const firstTouch = ev.touches[0];

        xDown = firstTouch.clientX;
        yDown = firstTouch.clientY;
    };

    prev.addEventListener('click', () => {
        horizontalyScrollElement(timeline, -20, 300, 336);
    });

    next.addEventListener('click', () => {
        horizontalyScrollElement(timeline, 20, 300, 336);
    });

    const handleTouchMove = ev => {
        if (!xDown || !yDown) {
            return;
        }

        var xUp = ev.touches[0].clientX;
        var yUp = ev.touches[0].clientY;

        var xDiff = xDown - xUp;
        var yDiff = yDown - yUp;

        if (Math.abs(xDiff) > Math.abs(yDiff)) {
            if (xDiff > 0) {
                horizontalyScrollElement(timeline, 20, 200, 336);
            } else {
                horizontalyScrollElement(timeline, -20, 200, 336);
            }
        }

        xDown = null;
        yDown = null;
    };

    timeline.addEventListener('touchstart', handleTouchStart, false);
    timeline.addEventListener('touchmove', handleTouchMove, false);
}

function shareToggleHandler() {
    if (shareToggle.classList.contains('d-block')) {
        shareToggle.classList.remove('d-block');
        shareToggleBtn.setAttribute('aria-expanded', false);
    } else {
        shareToggle.classList.add('d-block');
        shareToggleBtn.setAttribute('aria-expanded', true);
    }
}

const tabSections = [...document.getElementsByClassName('tabs-widget-container')];
const accordionContainers = [...document.getElementsByClassName('accordion')];

tabSections.map(tabSection => {
    tabSection.addEventListener('click', ev => {
        const { classList, id } = ev.target;

        if (classList.contains('tabs__btn')) {
            history.replaceState(null, null, '#' + id);
        }
        closeAccordeonInTabs(tabSection, ev.target);
    });
});

const closeAccordeonInTabs = (container, target) => {
    [...container.querySelectorAll('.accord__btn')].filter(btn => btn.getAttribute('aria-expanded') === 'true' && btn !== target).map(e => e.dispatchEvent(new Event('click', { bubbles: false })));
};

accordionContainers.map(ac => {
    ac.addEventListener('click', ev => {
        const t = ev.target;
        const tabsParent = t.closest('.tabs-widget-container');
        if (tabsParent) {
            const activeBtn = tabsParent.querySelector('.btn.tabs__btn.active');
            setTimeout(() => {
                history.replaceState(null, null, '#' + activeBtn.id + (t.dataset.bsTarget ?? ''));
            }, 100);
        } else {
            history.replaceState(null, null, '#' + t.dataset.bsTarget);
        }
    });
});

const handleAccordClick = ev => {
    const toClose = accordBtns.filter(btn => btn.getAttribute('aria-expanded') === 'true' && btn !== ev.target);
    toClose.map(e => e.click());
};

let hash = window.location.hash;
if (hash) {
    hash = hash.split('#').filter(Boolean);
    if (hash.length === 1) {
        document.getElementById(hash[0]).scrollIntoView({ block: 'start' });
    } else {
        document.getElementById(hash[0]).click();
        document.querySelector(`[data-bs-target="#${hash[1]}"`).click();
        setTimeout(() => {
            document.getElementById(hash[0]).scrollIntoView({ block: 'start' });
        }, 300);
    }
}

const pillsUl = document.querySelectorAll('.article-media__nav');
if (pillsUl.length) {
    const mediaArticleHandler = pillsUl => {
        const btns = pillsUl.querySelectorAll('button');
        const cssWidthMap = { 1: 100, 2: 50, 3: 33.33 };
        const cssOffsetMap = { 1: 0, 2: btns.length === 2 ? 50 : 33.33, 3: 66.66 };
        pillsUl.style = `--article-gallery-nav-width: ${cssWidthMap[btns.length]}%; --article-gallery-nav-offset: ${cssOffsetMap[btns.length]}%;`;
        pillsUl.style.setProperty('--article-gallery-nav-width', cssWidthMap[btns.length] + '%');
        pillsUl.style.setProperty('--article-gallery-nav-offset', cssOffsetMap[btns.length] + '%');
        const toggleClass = direction => {
            const map = { left: ['right', 'center'], right: ['left', 'center'], center: ['left', 'right'] };
            pillsUl.classList.add('tabs--' + direction);
            map[direction].map(e => pillsUl.classList.remove('tabs--' + e));
        };
        Array.prototype.map.call(btns, (btn, index) => {
            btn.addEventListener('click', () => {
                if (index === 0) {
                    toggleClass('left');
                } else if (index === 1 && btns.length === 2) {
                    toggleClass('right');
                } else if (index === 1 && btns.length === 3) {
                    toggleClass('center');
                }
                if (index === 2) {
                    toggleClass('right');
                }
                pillsUl.style.setProperty('--article-gallery-nav-offset', cssOffsetMap[index + 1] + '%');
            });
        });
        const opened = window.location.hash && document.querySelector(window.location.hash);
        if (opened) {
            const index = [...document.querySelectorAll('.tab-pane')].indexOf(opened.closest('.tab-pane'));
            const map = { 0: 'left', 1: 'right' };
            if (index !== -1) {
                toggleClass(map[index]);
                pillsUl.querySelectorAll('li')[index].firstElementChild.click();
                opened.firstElementChild.click();
            }
        }
    };
    pillsUl.forEach(e => mediaArticleHandler(e));
}

const mapEl = document.getElementById('map');
if (mapEl) {
    try {
        const data = JSON.parse(mapEl.dataset.coordinates);
        const map = L.map(mapEl).setView([data.lat, data.lng], 13);
        const marker = L.marker([data.lat, data.lng]).addTo(map);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
    } catch (e) {}
}
