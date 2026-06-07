// ── Hamburger → role popup ──────────────────────────//
    const menuBtn   = document.getElementById('menu-btn');
    const rolePopup = document.getElementById('rolePopup');

    menuBtn.addEventListener('click', function(e){
        e.stopPropagation();                        // prevent document click from firing
        const isOpen = rolePopup.classList.contains('open');
        if(isOpen){
            rolePopup.classList.remove('open');
            menuBtn.classList.remove('open');
        } else {
            rolePopup.classList.add('open');
            menuBtn.classList.add('open');
        }
    });

    // close popup when clicking anywhere outside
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
   //------------homepage slider----------------//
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
//----------------feature section-----------//
// ── Skill bars animation ──────────────────────────
const skillBars = document.querySelectorAll('.skill-per');

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const bar = entry.target;
            const width = bar.style.width;
            bar.style.setProperty('--target-width', width);
            bar.classList.add('animate');
            observer.unobserve(bar);
        }
    });
}, { threshold: 0.3 });

skillBars.forEach(bar => observer.observe(bar));
// ── appointment reveal animation ───────────────────────────────
const appointmentBoxes = document.querySelectorAll('.appointment-box');

const appointmentObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry,index) => {
        if(entry.isIntersecting){
            setTimeout(() => {
                entry.target.classList.add('visible');
            }, index * 200);
        }
    });
}, { threshold: 0.2 });

appointmentBoxes.forEach(box => appointmentObserver.observe(box));
// ── care section animation ───────────────────────────────
const stats = document.querySelectorAll('.care-stats .stat');
const countUp = (el) => {
    const target = parseInt(el.innerText);
    const suffix = el.querySelector('span') ? '+' : '';
    let count = 0;
    const increment = Math.ceil(target / 60);

    const timer = setInterval(() => {
        count += increment;
        if(count >= target){
            count = target;
            clearInterval(timer);
        }
        el.innerHTML = count + '<span>'+ suffix +'</span>';
    }, 20);
};

const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            countUp(entry.target);
            statsObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

stats.forEach(stat => statsObserver.observe(stat));