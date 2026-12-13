// Po kliknutí na poděkování ho skryje.
document.querySelector('.hotovo').addEventListener('click', (udalost) => {
    udalost.target.remove();
});
