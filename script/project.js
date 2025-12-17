document.querySelectorAll('.btn-rating-select').forEach(button => {
    button.addEventListener('click', () => {
        const value = button.getAttribute('data-value');

        // Убираем активный класс у всех
        document.querySelectorAll('.btn-rating-select').forEach(btn => {
            btn.classList.remove('active');
        });

        // Добавляем активный класс к выбранной
        button.classList.add('active');

        // Сохраняем выбранное значение в hidden input
        document.getElementById('selected-rating').value = value;

        // Активируем кнопку отправки
        document.getElementById('submit-rating-btn').removeAttribute('disabled');
    });
});