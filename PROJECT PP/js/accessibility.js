function toggleAccessToolbar() {
    var toolbar = document.getElementById('accessToolbar');
    if (toolbar.style.display === 'none') {
        toolbar.style.display = 'block';
    } else {
        toolbar.style.display = 'none';
    }
}

function toggleHighContrast() {
    document.body.classList.toggle('high-contrast');
    localStorage.setItem('highContrast', document.body.classList.contains('high-contrast'));
}

function increaseFontSize() {
    document.body.classList.toggle('large-font');
    localStorage.setItem('largeFont', document.body.classList.contains('large-font'));
}

function decreaseFontSize() {
    document.body.classList.remove('large-font');
    localStorage.removeItem('largeFont');
}

function toggleDyslexicFont() {
    document.body.classList.toggle('dyslexic-font');
    localStorage.setItem('dyslexicFont', document.body.classList.contains('dyslexic-font'));
}

// Check saved preferences on load
document.addEventListener('DOMContentLoaded', function () {
    if (localStorage.getItem('highContrast') === 'true') {
        document.body.classList.add('high-contrast');
    }
    if (localStorage.getItem('largeFont') === 'true') {
        document.body.classList.add('large-font');
    }
    if (localStorage.getItem('dyslexicFont') === 'true') {
        document.body.classList.add('dyslexic-font');
    }
});
