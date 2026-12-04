document.addEventListener('DOMContentLoaded', () => {
    const players = document.querySelectorAll('.custom-audio-player');
    if (!players.length) return;

    const heights = [
        30, 55, 85, 100, 75, 95, 65, 80, 90, 60,
        45, 75, 95, 85, 50, 70, 90, 100, 65, 55,
        80, 95, 70, 45, 60, 85, 75, 50, 40, 65,
        55, 35, 50, 45, 30, 40, 35, 25, 30, 20
    ];

    const audioInstances = [];

    players.forEach((player) => {
        const src = player.dataset.src;
        if (!src) return;

        const audio = new Audio(src);
        audioInstances.push(audio);

        const playBtn = player.querySelector('.audio-play-btn');
        const waveform = player.querySelector('.audio-waveform');

        const bars = heights.map((h) => {
            const bar = document.createElement('span');
            bar.className = 'wave-bar';
            bar.style.height = h + '%';
            waveform.appendChild(bar);
            return bar;
        });

        playBtn.addEventListener('click', () => {
            if (audio.paused) {
                // Останавливаем другие плееры, если они играют
                audioInstances.forEach((otherAudio) => {
                    if (otherAudio !== audio && !otherAudio.paused) {
                        otherAudio.pause();
                    }
                });
                document.querySelectorAll('.audio-play-btn').forEach((btn) => {
                    btn.classList.remove('is-playing');
                });

                audio.play();
                playBtn.classList.add('is-playing');
            } else {
                audio.pause();
                playBtn.classList.remove('is-playing');
            }
        });

        audio.addEventListener('timeupdate', () => {
            if (!audio.duration) return;
            const progress = audio.currentTime / audio.duration;
            const activeCount = Math.floor(progress * bars.length);

            bars.forEach((bar, index) => {
                bar.classList.toggle('active', index <= activeCount);
            });
        });

        waveform.addEventListener('click', (e) => {
            if (!audio.duration) return;
            const rect = waveform.getBoundingClientRect();
            const clickRatio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
            audio.currentTime = clickRatio * audio.duration;
        });

        audio.addEventListener('ended', () => {
            playBtn.classList.remove('is-playing');
            bars.forEach((bar) => bar.classList.remove('active'));
        });
    });
});
