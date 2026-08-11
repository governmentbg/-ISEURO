const pillsUl = document.querySelector('.article-media__nav');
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
