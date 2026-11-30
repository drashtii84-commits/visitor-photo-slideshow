const photoElement = document.getElementById("visitorPhoto");
const nameElement = document.getElementById("visitorName");
const counterElement = document.getElementById("photoCounter");
const progressBar = document.getElementById("progressBar");
const photoCard = document.getElementById("photoCard");
const emptyMessage = document.getElementById("emptyMessage");

const pauseBtn = document.getElementById("pauseBtn");

let photos = [];
let currentIndex = 0;
let isPaused = false;

const SLIDE_TIME = 8000;

let slideTimer;
let progressTimer;
let progress = 0;


// Clock and Date
function updateClock() {
    const now = new Date();

    document.getElementById("clock").textContent =
        now.toLocaleTimeString();

    document.getElementById("date").textContent =
        now.toLocaleDateString(undefined, {
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        });
}

setInterval(updateClock, 1000);
updateClock();


// Load photos from PHP API
async function loadPhotos() {
    try {
        const response = await fetch("api/get_photos.php", {
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error("Unable to load photos");
        }

        const data = await response.json();

        if (!Array.isArray(data)) {
            return;
        }

        const oldPhoto = photos[currentIndex];

        photos = data;

        if (photos.length === 0) {
            photoCard.style.display = "none";
            emptyMessage.style.display = "block";
            document.querySelector(".slideshow-footer").style.display = "none";
            document.querySelector(".photo-section").style.display = "none";
            return;
        }

        emptyMessage.style.display = "none";
        document.querySelector(".slideshow-footer").style.display = "block";
        document.querySelector(".photo-section").style.display = "flex";
        photoCard.style.display = "block";

        const newIndex = photos.findIndex(photo =>
            photo.id == (oldPhoto ? oldPhoto.id : null)
        );

        if (newIndex >= 0) {
            currentIndex = newIndex;
        } else {
            currentIndex = Math.min(currentIndex, photos.length - 1);
            showPhoto();
        }

        counterElement.textContent =
            `${currentIndex + 1} / ${photos.length}`;

    } catch (error) {
        console.error(error);
    }
}


// Display photo
function showPhoto() {
    if (photos.length === 0) return;

    photoCard.classList.add("fade-out");

    setTimeout(() => {
        const photo = photos[currentIndex];

        photoElement.src = photo.photo_path;
        nameElement.textContent = photo.name || "Welcome!";

        counterElement.textContent =
            `${currentIndex + 1} / ${photos.length}`;

        photoCard.classList.remove("fade-out");

        resetProgress();

    }, 400);
}


// Next photo
function nextPhoto() {
    if (photos.length === 0) return;

    currentIndex = (currentIndex + 1) % photos.length;
    showPhoto();
}


// Previous photo
function previousPhoto() {
    if (photos.length === 0) return;

    currentIndex =
        (currentIndex - 1 + photos.length) % photos.length;

    showPhoto();
}


// Progress bar
function resetProgress() {
    clearInterval(progressTimer);

    progress = 0;
    progressBar.style.width = "0%";

    if (isPaused) return;

    progressTimer = setInterval(() => {
        progress += 100 / (SLIDE_TIME / 100);

        progressBar.style.width =
            Math.min(progress, 100) + "%";

        if (progress >= 100) {
            clearInterval(progressTimer);
        }

    }, 100);
}


// Automatic slideshow
function startSlideshow() {
    clearInterval(slideTimer);

    slideTimer = setInterval(() => {
        if (!isPaused && photos.length > 1) {
            nextPhoto();
        }
    }, SLIDE_TIME);
}


// Pause and Resume
pauseBtn.addEventListener("click", () => {
    isPaused = !isPaused;

    if (isPaused) {
        pauseBtn.textContent = "▶ Resume";
        clearInterval(slideTimer);
        clearInterval(progressTimer);
    } else {
        pauseBtn.textContent = "Ⅱ Pause";
        resetProgress();
        startSlideshow();
    }
});


// Navigation buttons
document.getElementById("nextBtn")
    .addEventListener("click", nextPhoto);

document.getElementById("prevBtn")
    .addEventListener("click", previousPhoto);


// Full screen
document.getElementById("fullscreenBtn")
    .addEventListener("click", () => {

        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            document.exitFullscreen();
        }
    });


// Keyboard controls
document.addEventListener("keydown", (event) => {
    if (event.key === "ArrowRight") nextPhoto();
    if (event.key === "ArrowLeft") previousPhoto();

    if (event.code === "Space") {
        event.preventDefault();
        pauseBtn.click();
    }
});


// Initialize
async function initializeSlideshow() {
    await loadPhotos();

    if (photos.length > 0) {
        showPhoto();
    }

    startSlideshow();

    // Check for newly uploaded photos every 5 seconds
    setInterval(loadPhotos, 5000);
}

initializeSlideshow();