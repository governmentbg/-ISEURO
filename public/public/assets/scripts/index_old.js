const counter = document.querySelector('.counter');
const calculator = document.getElementById('calculator');

const homeSections = document.querySelectorAll('.home-section');

const mainNav = document.querySelector('.main-nav');
const mainNavContent = document.getElementById('mainNavContent');
const mainNavLink = document.querySelectorAll('.main-nav__link');
const mainNavLinkArr = Array.prototype.slice.call(mainNavLink);
const searchToggle = document.getElementById('searchToggle');
const searchForm = document.getElementById('searchForm');
const shareToggle = document.getElementById('shareToggle');
const shareToggleBtn = document.getElementById('shareToggleBtn');
const shareCopyBtn = document.querySelector('.share-toggle__btn--share');
const printBtn = document.querySelector('.u-btn-print');

if (homeSections.length) {
    let observer = new IntersectionObserver(
        (entries, observer) => {
            const contentDivs = document.querySelector('#pills-tabContent').querySelectorAll('.accord__content');
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    if (testtimeout) {
                        clearTimeout(testtimeout);
                    }
                    // testtimeout = setTimeout(() => {
                    if (entry.target.id === 'themes') {
                        const open = Array.prototype.find.call(contentDivs, e => e.classList.contains('show') || e.classList.contains('collapsing'));

                        if (open) {
                            history.replaceState(null, null, '#' + open.id);

                            // window.location.hash = open.id;
                        } else {
                            history.replaceState(null, null, '#' + entry.target.id);
                            changeMenuActive(entry.target.id);
                            // window.location.hash = entry.target.id;
                        }
                    } else {
                        history.replaceState(null, null, '#' + entry.target.id);
                        changeMenuActive(entry.target.id);
                        // window.location.hash = entry.target.id;
                    }
                    // }, 500);
                }
            });
        },
        { threshold: [0.5] }
    );
    homeSections.forEach(e => {
        observer.observe(e);
    });

    function changeMenuActive(target) {
        mainNavLinkArr.forEach(item => {
            let href = item.href;
            item.classList.remove('active');
            href = href.split('#')[1];
            if (href === target) {
                item.classList.add('active');
            }
        });
    }
}

const pillsUl = document.getElementById('pills-tab-article');
const homeTab = document.getElementById('pills-home-tab');
const profileTab = document.getElementById('pills-profile-tab');

if (pillsUl) {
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

if (document.getElementById('pills-tab')) {
    pillsTabing('pills-tab');
}

if (document.getElementById('news-events-tab')) {
    pillsTabing('news-events-tab');
}

function pillsTabing(id) {
    const tabUl = document.getElementById(id);
    const tabsBtns = tabUl.querySelectorAll('.tabs__btn');
    const tabsWidth = 100 / tabsBtns.length;

    tabUl.style.setProperty('--tabsWidth', tabsWidth + '%');

    if (tabsBtns.length > 1) {
        Array.prototype.slice.call(tabsBtns).forEach((btn, i) => {
            const btnIndex = i;
            btn.addEventListener('click', () => {
                tabUl.style.setProperty('--tabOffset', btnIndex * tabsWidth + '%');
            });
        });
    }
}

const timelineContainer = document.querySelector('.timeline__container');
const timeline = document.querySelector('.timeline');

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

const videoThumbs = document.getElementById('videoThumbs');

// if (videoThumbs) {
//     const thumbs = videoThumbs.getElementsByClassName("video-thumb");
//     const videos = [
//         {
//             description: "Big Buck Bunny tells the story of a giant rabbit with a heart bigger than himself. When one sunny day three rodents rudely harass him, something snaps... and the rabbit ain't no bunny anymore! In the typical cartoon tradition he prepares the nasty rodents a comical revenge.\n\nLicensed under the Creative Commons Attribution license\nhttp://www.bigbuckbunny.org",
//             sources: ["http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4"],
//             subtitle: "By Blender Foundation",
//             thumb: "images/BigBuckBunny.jpg",
//             title: "Big Buck Bunny"
//         },
//         {
//             description: "The first Blender Open Movie from 2006",
//             sources: ["http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4"],
//             subtitle: "By Blender Foundation",
//             thumb: "images/ElephantsDream.jpg",
//             title: "Elephant Dream"
//         },
//         {
//             description: "HBO GO now works with Chromecast -- the easiest way to enjoy online video on your TV. For when you want to settle into your Iron Throne to watch the latest episodes. For $35.\nLearn how to use Chromecast with HBO GO and more at google.com/chromecast.",
//             sources: ["http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4"],
//             subtitle: "By Google",
//             thumb: "images/ForBiggerBlazes.jpg",
//             title: "For Bigger Blazes"
//         },
//         {
//             description: "Introducing Chromecast. The easiest way to enjoy online video and music on your TV—for when Batman's escapes aren't quite big enough. For $35. Learn how to use Chromecast with Google Play Movies and more at google.com/chromecast.",
//             sources: ["http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4"],
//             subtitle: "By Google",
//             thumb: "images/ForBiggerEscapes.jpg",
//             title: "For Bigger Escape"
//         },
//         {
//             description: "Introducing Chromecast. The easiest way to enjoy online video and music on your TV. For $35.  Find out more at google.com/chromecast.",
//             sources: ["http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4"],
//             subtitle: "By Google",
//             thumb: "images/ForBiggerFun.jpg",
//             title: "For Bigger Fun"
//         },
//         {
//             description: "Introducing Chromecast. The easiest way to enjoy online video and music on your TV—for the times that call for bigger joyrides. For $35. Learn how to use Chromecast with YouTube and more at google.com/chromecast.",
//             sources: ["http://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4"],
//             subtitle: "By Google",
//             thumb: "images/ForBiggerJoyrides.jpg",
//             title: "For Bigger Joyrides"
//         }
//     ];
//     const player = videojs("pageVideo");
//     const container = document.getElementById("pageVideo").closest(".container");
//     const titleElement = container.querySelector(".video-carousel__title");
//     const decriptionElement = container.querySelector(".video-carousel__content");

//     Array.prototype.map.call(thumbs, (thumb, index) => {
//         thumb.dataset.src = videos[index].sources;
//         thumb.addEventListener("click", () => {
//             player.src({ src: thumb.dataset.src, type: "video/mp4" });
//             titleElement.textContent = thumb.querySelector(".news__title").textContent;
//             decriptionElement.textContent = thumb.querySelector(".news__description")?.textContent || "";
//         });
//     });
// }

if (shareToggleBtn) {
    shareToggleBtn.addEventListener('click', shareToggleHandler);
    function shareToggleHandler(e) {
        if (shareToggle.classList.contains('d-block')) {
            shareToggle.classList.remove('d-block');
            shareToggleBtn.setAttribute('aria-expanded', false);
        } else {
            shareToggle.classList.add('d-block');
            shareToggleBtn.setAttribute('aria-expanded', true);

            window.addEventListener('click', outsideToggleClickHandler);
        }

        function outsideToggleClickHandler(e) {
            if (e.target !== shareToggle && e.target !== shareToggleBtn) {
                shareToggle.classList.remove('d-block');
                shareToggleBtn.setAttribute('aria-expanded', false);
                window.removeEventListener('click', outsideToggleClickHandler);
            }
        }
    }
}

if (printBtn) {
    printBtn.addEventListener('click', () => {
        window.print();
    });
}

if (searchToggle) {
    searchToggle.addEventListener('click', searchToggleHandler);
    function searchToggleHandler() {
        searchForm.classList.toggle('search__form--open');
        ariaToggle(searchToggle);
    }
}

shareCopyBtn ? shareCopyBtn.addEventListener('click', () => navigator.clipboard.writeText(window.location.href)) : '';

const sections = document.querySelector('main').lastElementChild;
