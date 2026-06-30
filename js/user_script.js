// ── Hamburger → role popup ──────────────────────────
const menuBtn   = document.getElementById('menu-btn');
const rolePopup = document.getElementById('rolePopup');

menuBtn.addEventListener('click', function(e){
    e.stopPropagation();
    const isOpen = rolePopup.classList.contains('open');
    if(isOpen){
        rolePopup.classList.remove('open');
        menuBtn.classList.remove('open');
    } else {
        rolePopup.classList.add('open');
        menuBtn.classList.add('open');
    }
});

document.addEventListener('click', function(e){
    if(!e.target.closest('#menuWrapper')){
        rolePopup.classList.remove('open');
        menuBtn.classList.remove('open');
    }
});

// ── Search icon → overlay ───────────────────────────
const searchBtn     = document.getElementById('search-btn');
const searchOverlay = document.getElementById('searchOverlay');
const closeSearch   = document.getElementById('closeSearch');

searchBtn.addEventListener('click', function(){
    searchOverlay.classList.add('active');
    searchOverlay.querySelector('input').focus();
});

closeSearch.addEventListener('click', function(){
    searchOverlay.classList.remove('active');
});

searchOverlay.addEventListener('click', function(e){
    if(e.target === searchOverlay) searchOverlay.classList.remove('active');
});

const slider = document.querySelector('.slider');
const total = document.querySelectorAll('.slider_slider').length; 
let current = 0;

setInterval(() => {
    current = (current + 1) % total;
    slider.scrollTo({
        left: current * slider.offsetWidth,
        behavior: 'smooth'
    });
}, 4000);