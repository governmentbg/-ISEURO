const smallScreen = window.matchMedia('(max-width: 1199.5px)').matches;
const isMobile = 'ontouchstart' in window || navigator.maxTouchPoints;
// const isTablet = window.innerWidth > smallScreen && ('ontouchstart' in window || navigator.maxTouchPoints);
const isDesktop = window.matchMedia('(hover: hover)').matches;

// const mainNav = document.querySelector('.main-nav');
const mainNavContainer = mainNav?.querySelector('.main-nav__container');
const mainNavHeader = mainNav?.querySelector('.main-nav__header');
const mainNavList = mainNav?.querySelector('.main-nav__list');

const ariaToggle = function (element) {
    if (element.getAttribute('aria-expanded') === 'false') {
        element.setAttribute('aria-expanded', 'true');
    } else {
        element.setAttribute('aria-expanded', 'false');
    }
};
const resetAria = (elm, parentElm) => {
    const ariaElTrue = [...parentElm.querySelectorAll('.subnav-toggle')].filter(e => elm !== e && e.getAttribute('aria-expanded') === 'true');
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
    if (window.innerWidth >= 992) {
        const padding = (window.innerWidth - mainNavContainer.offsetWidth) / 2;
        mainNavContainer.style = `margin-left: ${padding}px`;
    }
};

const mainNavOnScorollHadnler = () => {
    const scrollTreshold = window.innerHeight / 4;
    const scrollPosition = window.scrollY;
    const headerNav = document.querySelector('.header__nav');
    scrollPosition > scrollTreshold ? headerNav.classList.add('main-nav--fixed') : headerNav.classList.remove('main-nav--fixed');
};

if (mainNav) {
    mainNavMargin();

    window.addEventListener(
        'scroll',
        throttle(() => {
            mainNavOnScorollHadnler();
        }, 50)
    );
}

if (mainNav) {
    const submenuToggleArr = Array.prototype.slice.call(document.querySelectorAll('.main-nav__item > button.main-nav__link[aria-expanded]'));
    const subnavToggleArr = Array.prototype.slice.call(document.querySelectorAll('.subnav__item > button.subnav-toggle'));

    const langLink = mainNav.querySelector('.main-nav__link--lang');
    const mainNavRight = mainNav.querySelector('.main-nav__right');

    submenuToggleArr.forEach(item => {
        item.addEventListener('click', e => {
            let parentMenu = e.target.parentElement.parentElement;
            ariaToggle(item);
            resetAria(e.target, parentMenu);
        });
    });

    subnavToggleArr.forEach(item => {
        item.addEventListener('click', e => {
            let parentMenu = e.target.parentElement.parentElement;
            ariaToggle(item);
            resetAria(e.target, parentMenu);
        });
    });

    if (isDesktop) {
        const throttledResize = throttle(mainNavMargin, 50);
        window.addEventListener('resize', throttledResize);
    }

    if (window.innerWidth > 992 && window.innerWidth < 1399.5) {
        if (searchToggle) {
            const search = mainNav.querySelector('.main-nav__search');
            const li = document.createElement('li');
            li.classList.add('main-nav__item');
            mainNavList.appendChild(li);

            li.appendChild(search);
        }
    }

    if (window.innerWidth < 991.5) {
        if (langLink) {
            mainNavHeader.appendChild(langLink);
        }

        if (searchToggle) {
            const search = mainNav.querySelector('.main-nav__search');
            mainNavHeader.appendChild(search);
        }

        if (mainNavRight) {
            const li = document.createElement('li');
            li.classList.add('main-nav__item');
            mainNavList.appendChild(li);
            li.appendChild(mainNavRight);
        }
    }
}

if (window.innerWidth > 991.5) {
    headerHeight();
}
