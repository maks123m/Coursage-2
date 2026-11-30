document.addEventListener('DOMContentLoaded', () => {
    const row = document.querySelector('.cards-row');
    const leftBtn = document.querySelector('.arrow-btn.left');
    const rightBtn = document.querySelector('.arrow-btn.right');
    if (!row || !leftBtn || !rightBtn) return;

    const list = () => Array.from(row.children);
    const gap = parseFloat(getComputedStyle(row).gap) || 0;
    const step = () => (row.firstElementChild ? row.firstElementChild.offsetWidth + gap : 300);

    const applyStates = (centerIdx) => {
        const cards = list();
        const n = cards.length;
        cards.forEach(c => c.classList.remove('active', 'neighbor'));
        cards[centerIdx].classList.add('active');
        cards[(centerIdx - 2 + n) % n].classList.add('neighbor');
        cards[(centerIdx + 2) % n].classList.add('neighbor');
    };

    const currentIndex = () => {
        const rowCenter = row.getBoundingClientRect().left + row.clientWidth / 2;
        let best = 0, bestDist = Infinity;
        list().forEach((card, i) => {
            const r = card.getBoundingClientRect();
            const dist = Math.abs(r.left + r.width / 2 - rowCenter);
            if (dist < bestDist) { bestDist = dist; best = i; }
        });
        return best;
    };

    const noTransition = (fn) => {
        row.style.transition = 'none';
        fn();
        void row.offsetWidth; 
        row.style.transition = 'transform 0.4s ease';
    };

    let busy = false;

    const slide = (dir) => {
        if (busy) return;
        busy = true;

        const n = list().length;
        const cur = currentIndex();
        const next = (cur + dir + n) % n;
        const dist = step();

        applyStates(next);

        let done = false;
        const finish = () => {
            if (done) return;
            done = true;
            busy = false;
        };

        if (dir === 1) {
            noTransition(() => {
                row.appendChild(row.firstElementChild);
                row.style.transform = `translateX(${dist}px)`;
            });
            requestAnimationFrame(() => {
                row.style.transform = 'translateX(0)';
            });
            row.addEventListener('transitionend', (e) => {
                if (e.target === row) finish();
            }, { once: true });
            setTimeout(finish, 500);
        } else {
            noTransition(() => {
                row.insertBefore(row.lastElementChild, row.firstElementChild);
                row.style.transform = `translateX(${-dist}px)`;
            });
            requestAnimationFrame(() => {
                row.style.transform = 'translateX(0)'; 
            });
            row.addEventListener('transitionend', (e) => {
                if (e.target === row) finish();
            }, { once: true });
            setTimeout(finish, 500);
        }
    };
    rightBtn.addEventListener('click', () => slide(1));
    leftBtn.addEventListener('click', () => slide(-1));
    row.style.transition = 'transform 0.4s ease';
    applyStates(currentIndex());
});
