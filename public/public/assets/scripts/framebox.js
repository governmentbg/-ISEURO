const framebox = (className = 'framebox', elementClassName = 'frameboxElement') => {
    const boxes = document.querySelectorAll('.' + className);
    if (!boxes.length) {
        return;
    }
    boxes.forEach(box => {
        let currentIndex = 0;
        let isOpen = false;
        const elements = box.querySelectorAll('.' + elementClassName);

        let modalImage = null;
        let modalVideo = null;
        let modalVideoSource = null;
        let ModalCaption = null;
        let ModalTitle = null;
        let ModalIn = null;
        const setModalImage = (dataset, index, shouldFade) => {
            const { src, caption, type, title, poster } = dataset;
            currentIndex = index;

            isOpen = true;
            const setAttributes = () => {
                if (type) {
                    modalVideo.src = src;
                    modalVideo.poster = poster;
                    modalVideoSource.src = src;
                    modalVideoSource.type = type;
                    modalVideo.dataset.index = index;
                    modalImage.parentElement.classList.add('d-none');
                    modalVideo.parentElement.classList.remove('d-none');
                } else {
                    modalImage.parentElement.classList.remove('d-none');
                    modalVideo.parentElement.classList.add('d-none');
                    modalImage.src = src;
                    modalImage.dataset.index = index;
                }
                ModalCaption.textContent = caption;
                ModalTitle.textContent = title;
            };
            if (shouldFade) {
                fade(ModalIn).then(() => {
                    setAttributes();
                    unfade(ModalIn);
                });
            } else {
                setAttributes();
            }
        };
        const next = i => {
            modalVideo.pause();
            const calcIndex = i + 1 > elements.length - 1 ? 0 : i + 1;
            const datset = elements[calcIndex].dataset;
            setModalImage(datset, calcIndex, true);
        };

        const prev = i => {
            modalVideo.pause();
            const calcIndex = i - 1 >= 0 ? i - 1 : elements.length - 1;
            const dataset = elements[calcIndex].dataset;
            setModalImage(dataset, calcIndex, true);
        };

        const body = document.querySelector('body');

        function unfade(element) {
            return new Promise(res => {
                var op = 0.1; // initial opacity
                element.style.display = 'flex';
                var timer = setInterval(function () {
                    if (op >= 1) {
                        clearInterval(timer);
                        res();
                    }

                    element.style.opacity = op;
                    element.style.filter = 'alpha(opacity=' + op * 100 + ')';
                    op += op * 0.1;
                }, 5);
            });
        }

        function fade(element) {
            return new Promise(res => {
                var op = 1; // initial opacity
                var timer = setInterval(function () {
                    if (op <= 0.1) {
                        clearInterval(timer);
                        element.style.display = 'none';
                        res();
                    }

                    element.style.opacity = op;
                    element.style.filter = 'alpha(opacity=' + op * 100 + ')';
                    op -= op * 0.1;
                }, 5);
            });
        }

        const createModal = () => {
            const instance = document.querySelector('.framebox-modal');
            if (instance) {
                isOpen = true;
                unfade(instance);
                return;
            }
            const modal = document.createElement('div');
            modal.classList.add('framebox-modal');
            const modalInner = document.createElement('div');
            modalInner.classList.add('framebox-content');

            const navBar = document.createElement('div');
            navBar.classList.add('framebox-navbar');
            modal.appendChild(navBar);

            const closeBtn = document.createElement('button');
            closeBtn.classList.add('framebox-btn');
            closeBtn.innerHTML = '&times;';

            const navBarNext = document.createElement('button');
            navBarNext.classList.add('framebox-btn');
            navBarNext.innerHTML = '&rarr;';
            const navBarPrev = document.createElement('button');
            navBarPrev.classList.add('framebox-btn');
            navBarPrev.innerHTML = '&larr;';

            navBar.appendChild(navBarPrev);
            navBar.appendChild(navBarNext);
            navBar.appendChild(closeBtn);

            const image = document.createElement('img');
            image.classList.add('framebox-image');

            const imgContainer = document.createElement('div');
            imgContainer.classList.add('framebox-image-container');
            imgContainer.appendChild(image);
            modalInner.appendChild(imgContainer);
            modalImage = image;

            const video = document.createElement('video');
            const source = document.createElement('source');
            modalVideoSource = source;
            video.appendChild(source);
            video.classList.add('framebox-image');
            video.controls = true;

            const videoContainer = document.createElement('div');
            videoContainer.appendChild(video);
            videoContainer.classList.add('framebox-image-container');
            modalInner.appendChild(videoContainer);
            modalVideo = video;

            const title = document.createElement('div');
            title.classList.add('framebox-title');
            ModalTitle = title;
            modalInner.appendChild(title);

            const caption = document.createElement('div');
            caption.classList.add('framebox-caption');
            ModalCaption = caption;
            modalInner.appendChild(caption);

            ModalIn = modalInner;
            modal.appendChild(modalInner);
            document.body.insertAdjacentElement('beforeend', modal);

            const controlsContainer = document.createElement('div');
            controlsContainer.classList.add('framebox-controls-container');
            modal.appendChild(controlsContainer);

            const prevBtn = document.createElement('button');
            prevBtn.style = 'left:20px; ';
            prevBtn.classList.add('framebox-controls');
            prevBtn.innerHTML = '<svg width="20px" height="20px" fill="white" viewBox="0 0 20 20"><path d="M18.271,9.212H3.615l4.184-4.184c0.306-0.306,0.306-0.801,0-1.107c-0.306-0.306-0.801-0.306-1.107,0L1.21,9.403C1.194,9.417,1.174,9.421,1.158,9.437c-0.181,0.181-0.242,0.425-0.209,0.66c0.005,0.038,0.012,0.071,0.022,0.109c0.028,0.098,0.075,0.188,0.142,0.271c0.021,0.026,0.021,0.061,0.045,0.085c0.015,0.016,0.034,0.02,0.05,0.033l5.484,5.483c0.306,0.307,0.801,0.307,1.107,0c0.306-0.305,0.306-0.801,0-1.105l-4.184-4.185h14.656c0.436,0,0.788-0.353,0.788-0.788S18.707,9.212,18.271,9.212z"></path></svg>';
            const nextBtn = document.createElement('button');
            nextBtn.style = 'right:20px; ';
            nextBtn.classList.add('framebox-controls');
            nextBtn.innerHTML = '<svg width="20px" fill="white" height="20px" viewBox="0 0 20 20"><path d="M1.729,9.212h14.656l-4.184-4.184c-0.307-0.306-0.307-0.801,0-1.107c0.305-0.306,0.801-0.306,1.106,0l5.481,5.482c0.018,0.014,0.037,0.019,0.053,0.034c0.181,0.181,0.242,0.425,0.209,0.66c-0.004,0.038-0.012,0.071-0.021,0.109c-0.028,0.098-0.075,0.188-0.143,0.271c-0.021,0.026-0.021,0.061-0.045,0.085c-0.015,0.016-0.034,0.02-0.051,0.033l-5.483,5.483c-0.306,0.307-0.802,0.307-1.106,0c-0.307-0.305-0.307-0.801,0-1.105l4.184-4.185H1.729c-0.436,0-0.788-0.353-0.788-0.788S1.293,9.212,1.729,9.212z"></path></svg>';
            controlsContainer.appendChild(prevBtn);
            controlsContainer.appendChild(nextBtn);
            if (window.innerWidth < 997) {
                nextBtn.style.display = 'none';
                prevBtn.style.display = 'none';
            }
            unfade(modal);
            modal.addEventListener('click', () => {
                isOpen = false;
                body.classList.remove('stop-scroll');
                fade(modal);
                modalVideo.pause();
            });
            prevBtn.addEventListener('click', ev => {
                ev.stopPropagation();
                prev(currentIndex);

                window.innerWidth < 997 && modalInner.scrollTo(0, 0);
            });
            navBarPrev.addEventListener('click', ev => {
                ev.stopPropagation();

                prev(currentIndex);
                window.innerWidth < 997 && modalInner.scrollTo(0, 0);
            });
            nextBtn.addEventListener('click', ev => {
                ev.stopPropagation();
                next(currentIndex);
                window.innerWidth < 997 && modalInner.scrollTo(0, 0);
            });
            navBarNext.addEventListener('click', ev => {
                ev.stopPropagation();
                next(currentIndex);
                window.innerWidth < 997 && modalInner.scrollTo(0, 0);
            });
            let xTouchPoint = null;
            let xRemoveTouch = null;

            image.addEventListener(
                'touchstart',
                function (e) {
                    xTouchPoint = e.touches[0].clientX;
                },
                false
            );
            image.addEventListener(
                'touchmove',
                function (e) {
                    xRemoveTouch = e.touches[0].clientX;
                    if (!xTouchPoint || !xRemoveTouch) {
                        return;
                    }
                    if (xTouchPoint - xTouchPoint < 0) {
                        next(currentIndex);
                    } else {
                        prev(currentIndex);
                    }
                    xTouchPoint = null;
                    xRemoveTouch = null;
                },
                false
            );
            document.addEventListener('keyup', ev => {
                if (!isOpen) {
                    return;
                }
                if (ev.key === 'ArrowLeft') {
                    prev(currentIndex);
                    window.innerWidth < 997 && modalInner.scrollTo(0, 0);
                }
                if (ev.key === 'ArrowRight') {
                    next(currentIndex);
                    window.innerWidth < 997 && modalInner.scrollTo(0, 0);
                }
            });
            image.addEventListener('click', ev => {
                ev.stopPropagation();
                next(currentIndex);
                window.innerWidth < 997 && modalInner.scrollTo(0, 0);
            });
        };

        const thumbClinkHandler = (ev, index) => {
            const t = ev.target.closest('.' + elementClassName);

            createModal();
            setModalImage(t.dataset, index);
            body.classList.add('stop-scroll');
        };

        Array.prototype.map.call(elements, (el, i) => el.addEventListener('click', ev => thumbClinkHandler(ev, i)));
    });

    const styles = `
    
        .stop-scroll {
            overflow: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .framebox-navbar {
            position: absolute;
            display: flex;
            justify-content: flex-end;
            top: 0px;
            left: 0;
            background: rgba(35, 35, 35, 0.75);
            height: 40px;
            width: 100%;
            z-index: 1;
        }

        .framebox-btn {
            background-color: rgba(12, 12, 12, 0.5);
            width: 40px;
            height: 40px;
            border: none;
            color: white;
        }

        .framebox-controls-container {
            position: fixed;
        }

        .framebox-controls {
            position: fixed;
            top: 50%;
            -ms-transform: translateY(-50%);
            transform: translateY(-50%), rotate(90deg);
            width: 50px;
            height: 50px;

            border: none;
            color: white;
            font-size: 1.3rem;
            line-height: 1;
            font-weight: bold;
            background-color: rgba(35, 35, 35, 0.65);
        }

        .framebox-modal {
            position: fixed;
            padding-top: 40px;
            display: block;
            inset: 0;
            box-sizing: border-box;
            width: 100%;
            height: 100vh;
            background-color: rgba(30, 30, 30, 0.9);
            opacity: 0;
            z-index: 9999;
        }

        .framebox-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 100%;
            height: 100vh;
            width: fit-content;
            margin: 0 auto;
            max-width: 100%;
           
            overflow: auto;
            z-index: 0;
        }

        .framebox-image-container {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 100%;
            height: 70vh;
        }

        .framebox-image {
            height: fit-content;
            max-height: 100%;
            width: fit-content;
            max-width: 100%;
            object-fit: contain;
        }
        .framebox-title{
            color:white;
            font-weight:bold;
            font-weight:700;
        }

        .framebox-caption {
            color: white;
            background-color: rgba(35, 35, 35, 0.8);
            padding: 20px;
            width: 100%;
            max-width: 200ch;
            font-size: 0.9rem;
        }

        @media screen and (max-width: 767.5px) {
            .framebox-image-container {
                height: unset
            }
        }
    
    `;
    const st = document.createElement('style');
    st.innerHTML = styles;
    const head = document.querySelector('head');
    head.appendChild(st);

    console.log('blah');
};
window.addEventListener('DOMContentLoaded', () => framebox('gallery-item__listing', 'gallery-item'));
