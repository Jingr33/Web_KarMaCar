window.onscroll = function() {
    var navbar = document.getElementById("nav");
    if (window.pageYOffset > 200) {
        navbar.classList.add("scrolled");
    } else {
        navbar.classList.remove("scrolled");
    }
};