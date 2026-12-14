document.addEventListener('DOMContentLoaded', function () {
    const dueDateInput = document.querySelector('#due_date');

    if (dueDateInput) {
        const today = new Date();
        const localToday = new Date(
            today.getTime() - today.getTimezoneOffset() * 60000
        ).toISOString().split('T')[0];

        dueDateInput.min = localToday;
    }
});
