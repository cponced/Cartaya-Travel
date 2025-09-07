
function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tab-button");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}

document.addEventListener("DOMContentLoaded", function() {
    document.querySelector(".tab-button").click();
});

function scrollGallery(direction) {
    const container = document.getElementById('thumbnail-images');
    const scrollAmount = 200; // Ajusta la cantidad de desplazamiento
    container.scrollBy({
        top: 0,
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}

function changeImage(url) {
    document.getElementById('main-img').src = url;
}
