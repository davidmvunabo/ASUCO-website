document.addEventListener('DOMContentLoaded', function() {
    const galleryContainer = document.getElementById('gallery-container');
    const categoryFilter = document.getElementById('category-filter');
    const searchInput = document.getElementById('search-input');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const closeBtn = document.getElementById('close-btn');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');
    const photoInfo = document.getElementById('photo-info');
    
    let photos = [];
    let currentPhotoIndex = 0;
    
    // Charger les photos depuis le serveur
    function loadPhotos() {
        fetch('./get_photos.php')
            .then(response => response.json())
            .then(data => {
                photos = data;
                displayPhotos(photos);
            })
            .catch(error => console.error('Erreur:', error));
    }
    
    // Afficher les photos dans la galerie
    function displayPhotos(photosToDisplay) {
        galleryContainer.innerHTML = '';
        
        photosToDisplay.forEach((photo, index) => {
            const photoCard = document.createElement('div');
            photoCard.className = 'photo-card';
            photoCard.innerHTML = `
                <img src="./PageHost/images/${photo.image_path}" alt="${photo.title}" class="photo-img" data-index="${index}">
                <div class="photo-info">
                    <div class="photo-title">${photo.title}</div>
                    <span class="photo-category">${photo.category}</span>
                </div>
            `;
            galleryContainer.appendChild(photoCard);
        });
        
        // Ajouter les écouteurs d'événements pour les images
        document.querySelectorAll('.photo-img').forEach(img => {
            img.addEventListener('click', function() {
                openLightbox(parseInt(this.getAttribute('data-index')));
            });
        });
    }
    
    // Filtrer les photos
    function filterPhotos() {
        const selectedCategory = categoryFilter.value;
        const searchTerm = searchInput.value.toLowerCase();
        
        let filteredPhotos = photos;
        
        // Filtrer par catégorie
        if (selectedCategory !== 'all') {
            filteredPhotos = filteredPhotos.filter(photo => photo.category === selectedCategory);
        }
        
        // Filtrer par recherche
        if (searchTerm) {
            filteredPhotos = filteredPhotos.filter(photo => 
                photo.title.toLowerCase().includes(searchTerm) || 
                photo.description.toLowerCase().includes(searchTerm)
            );
        }
        
        displayPhotos(filteredPhotos);
    }
    
    // Lightbox functions
    function openLightbox(index) {
        currentPhotoIndex = index;
        updateLightbox();
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
    
    function updateLightbox() {
        const photo = photos[currentPhotoIndex];
        lightboxImg.src = `./PageHost/images/${photo.image_path}`;
        photoInfo.innerHTML = `
            <h3>${photo.title}</h3>
            // <p>${photo.description}</p>
            <div class="photo-category">${photo.category}</div>
        `;
    }
    
    function navigate(direction) {
        currentPhotoIndex += direction;
        
        // Vérifier les limites
        if (currentPhotoIndex < 0) {
            currentPhotoIndex = photos.length - 1;
        } else if (currentPhotoIndex >= photos.length) {
            currentPhotoIndex = 0;
        }
        
        updateLightbox();
    }
    
    // Écouteurs d'événements
    categoryFilter.addEventListener('change', filterPhotos);
    searchInput.addEventListener('input', filterPhotos);
    closeBtn.addEventListener('click', closeLightbox);
    prevBtn.addEventListener('click', () => navigate(-1));
    nextBtn.addEventListener('click', () => navigate(1));
    
    // Fermer la lightbox en cliquant à l'extérieur de l'image
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });
    
    // Navigation au clavier
    document.addEventListener('keydown', function(e) {
        if (lightbox.classList.contains('active')) {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                navigate(-1);
            } else if (e.key === 'ArrowRight') {
                navigate(1);
            }
        }
    });
    
    // Charger les photos au démarrage
    loadPhotos();
});