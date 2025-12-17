// Quiz functionality
document.addEventListener('DOMContentLoaded', function() {
    // Timer functionality
    const timerElement = document.getElementById('timer');
    if (timerElement) {
        const timeText = timerElement.textContent;
        const [minutes, seconds] = timeText.split(':').map(Number);
        let totalSeconds = minutes * 60 + seconds;
        
        const timerInterval = setInterval(() => {
            totalSeconds--;
            const mins = Math.floor(totalSeconds / 60);
            const secs = totalSeconds % 60;
            
            timerElement.textContent = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
            
            if (totalSeconds <= 0) {
                clearInterval(timerInterval);
                document.getElementById('quiz-form').submit();
            }
            
            // Change color when time is low
            if (totalSeconds < 60) {
                timerElement.classList.add('text-red-600', 'animate-pulse');
            }
        }, 1000);
    }
    
    // Highlight selected options
    document.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach(input => {
        input.addEventListener('change', function() {
            const label = this.closest('label');
            
            if (this.type === 'radio') {
                // Unselect other radio buttons in same group
                const name = this.name;
                document.querySelectorAll(`input[name="${name}"]`).forEach(otherInput => {
                    otherInput.closest('label').classList.remove('bg-blue-100', 'border-blue-400', 'text-blue-800');
                });
            }
            
            if (this.checked) {
                label.classList.add('bg-blue-100', 'border-blue-400', 'text-blue-800');
            } else {
                label.classList.remove('bg-blue-100', 'border-blue-400', 'text-blue-800');
            }
        });
    });
    
    // Form validation
    const form = document.getElementById('quiz-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            let allAnswered = true;
            const unansweredQuestions = [];
            
            document.querySelectorAll('.question-card').forEach((card, index) => {
                const questionId = card.dataset.questionId;
                const inputs = card.querySelectorAll('input[type="radio"], input[type="checkbox"], textarea');
                let answered = false;
                
                inputs.forEach(input => {
                    if (input.type === 'radio' || input.type === 'checkbox') {
                        if (input.checked) answered = true;
                    } else if (input.type === 'textarea' && input.value.trim() !== '') {
                        answered = true;
                    }
                });
                
                if (!answered) {
                    allAnswered = false;
                    unansweredQuestions.push(index + 1);
                    card.classList.add('border-red-500', 'animate-pulse');
                }
            });
            
            if (!allAnswered) {
                e.preventDefault();
                alert(`Proszę odpowiedzieć na pytania: ${unansweredQuestions.join(', ')}`);
                return false;
            }
            
            // Confirmation
            if (!confirm('Czy na pewno chcesz zakończyć test?')) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Progress tracking
    const questions = document.querySelectorAll('.question-card');
    const progressFill = document.getElementById('progress-fill');
    const currentQuestionSpan = document.getElementById('current-question');
    
    function updateProgress() {
        let currentQuestion = 1;
        
        questions.forEach((question, index) => {
            const rect = question.getBoundingClientRect();
            if (rect.top < window.innerHeight / 2) {
                currentQuestion = index + 1;
            }
        });
        
        const progress = (currentQuestion / questions.length) * 100;
        if (progressFill) progressFill.style.width = `${progress}%`;
        if (currentQuestionSpan) currentQuestionSpan.textContent = currentQuestion;
    }
    
    window.addEventListener('scroll', updateProgress);
    updateProgress();
});