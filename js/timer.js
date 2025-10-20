const timerDisplay = document.getElementById('timer-display');
        const sectionNameEl = document.getElementById('section-name');
        const timeSpentEl = document.getElementById('time-spent');
        let timerInterval;
        let seconds = 0;

        function formatTime(totalSeconds) {
            const minutes = Math.floor(totalSeconds / 60).toString().padStart(2, '0');
            const secs = (totalSeconds % 60).toString().padStart(2, '0');
            return `${minutes}:${secs}`;
        }

        function startTimer(sectionName) {
            if (timerInterval) clearInterval(timerInterval);
            seconds = 0;
            sectionNameEl.textContent = sectionName;
            timeSpentEl.textContent = formatTime(seconds);
            timerDisplay.classList.remove('hidden');

            timerInterval = setInterval(() => {
                seconds++;
                timeSpentEl.textContent = formatTime(seconds);
            }, 1000);
        }
