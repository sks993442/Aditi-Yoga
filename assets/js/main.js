// Aditi Yoga - Main JavaScript

// Initialize on DOM load
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Add active class to current nav item
    highlightActiveNav();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize smooth scroll
    initializeSmoothScroll();
    
    // Add to cart functionality
    initializeAddToCart();
    
    // Search functionality
    initializeSearch();
    
    // Theme functionality
    initializeTheme();
}

// Highlight active navigation item
function highlightActiveNav() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });
}

// Initialize Bootstrap tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Smooth scroll for anchor links
function initializeSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '#!') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
}

// Add to Cart functionality
function initializeAddToCart() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const courseId = this.getAttribute('data-course-id');
            addToCart(courseId);
        });
    });
}

function addToCart(courseId) {
    const button = document.querySelector(`[data-course-id="${courseId}"]`);
    const originalText = button.innerHTML;
    
    button.disabled = true;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
    
    fetch('/aditi-yoga/api/add-to-cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ course_id: courseId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            button.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.classList.remove('btn-primary');
            button.classList.add('btn-success');
            
            // Update cart count
            updateCartCount();
            
            // Show success message
            showNotification('Course added to cart!', 'success');
            
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('btn-success');
                button.classList.add('btn-primary');
                button.disabled = false;
            }, 2000);
        } else {
            button.innerHTML = originalText;
            button.disabled = false;
            showNotification(data.message || 'Failed to add to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        button.innerHTML = originalText;
        button.disabled = false;
        showNotification('An error occurred', 'error');
    });
}

// Update cart count
function updateCartCount() {
    fetch('/aditi-yoga/api/cart-count.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cartCountElements = document.querySelectorAll('#cart-count, #mobile-cart-count');
                cartCountElements.forEach(element => {
                    element.textContent = data.count;
                    if (data.count > 0) {
                        element.style.display = 'inline-block';
                    } else {
                        element.style.display = 'none';
                    }
                });
            }
        })
        .catch(error => console.error('Error:', error));
}

// Search functionality
function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                if (searchResults) searchResults.innerHTML = '';
                return;
            }
            
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });
    }
}

function performSearch(query) {
    fetch(`/aditi-yoga/api/search.php?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            displaySearchResults(data);
        })
        .catch(error => console.error('Error:', error));
}

function displaySearchResults(data) {
    const searchResults = document.getElementById('searchResults');
    if (!searchResults) return;
    
    if (data.results && data.results.length > 0) {
        let html = '<div class="list-group">';
        data.results.forEach(result => {
            html += `
                <a href="${result.url}" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">${result.title}</h6>
                        <small>${result.type}</small>
                    </div>
                    ${result.description ? `<p class="mb-1 small text-muted">${result.description}</p>` : ''}
                </a>
            `;
        });
        html += '</div>';
        searchResults.innerHTML = html;
    } else {
        searchResults.innerHTML = '<p class="text-muted p-3">No results found</p>';
    }
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    notification.style.zIndex = '9999';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            isValid = false;
            input.classList.add('is-invalid');
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Format price
function formatPrice(amount, currency = 'INR') {
    const symbols = {
        'INR': '₹',
        'USD': '$',
        'EUR': '€'
    };
    const symbol = symbols[currency] || currency;
    return symbol + parseFloat(amount).toFixed(2);
}

// Time ago formatter
function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    const intervals = {
        year: 31536000,
        month: 2592000,
        week: 604800,
        day: 86400,
        hour: 3600,
        minute: 60
    };
    
    for (const [unit, secondsInUnit] of Object.entries(intervals)) {
        const interval = Math.floor(seconds / secondsInUnit);
        if (interval >= 1) {
            return interval === 1 ? `1 ${unit} ago` : `${interval} ${unit}s ago`;
        }
    }
    
    return 'just now';
}

// Image lazy loading
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('Copied to clipboard!', 'success');
    }).catch(err => {
        console.error('Failed to copy:', err);
        showNotification('Failed to copy', 'error');
    });
}

// Share functionality
function shareContent(title, text, url) {
    if (navigator.share) {
        navigator.share({
            title: title,
            text: text,
            url: url
        }).catch(err => console.error('Error sharing:', err));
    } else {
        copyToClipboard(url);
    }
}

// Filter courses
function filterCourses(filterType, filterValue) {
    const courses = document.querySelectorAll('.course-card');
    
    courses.forEach(course => {
        const courseData = course.dataset[filterType];
        
        if (filterValue === 'all' || courseData === filterValue) {
            course.style.display = 'block';
            course.classList.add('fade-in');
        } else {
            course.style.display = 'none';
        }
    });
}

// Sort courses
function sortCourses(sortBy) {
    const container = document.querySelector('.courses-container');
    if (!container) return;
    
    const courses = Array.from(container.querySelectorAll('.course-card'));
    
    courses.sort((a, b) => {
        switch(sortBy) {
            case 'price-low':
                return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            case 'price-high':
                return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            case 'rating':
                return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
            case 'popular':
                return parseInt(b.dataset.enrollments) - parseInt(a.dataset.enrollments);
            default:
                return 0;
        }
    });
    
    courses.forEach(course => container.appendChild(course));
}

// Video player controls
function initializeVideoPlayer(videoId) {
    const video = document.getElementById(videoId);
    if (!video) return;
    
    const playBtn = document.getElementById('playBtn');
    const progressBar = document.getElementById('progressBar');
    
    if (playBtn) {
        playBtn.addEventListener('click', () => {
            if (video.paused) {
                video.play();
                playBtn.innerHTML = '<i class="fas fa-pause"></i>';
            } else {
                video.pause();
                playBtn.innerHTML = '<i class="fas fa-play"></i>';
            }
        });
    }
    
    if (progressBar) {
        video.addEventListener('timeupdate', () => {
            const progress = (video.currentTime / video.duration) * 100;
            progressBar.style.width = progress + '%';
        });
    }
}

// Mark lesson as complete
function markLessonComplete(lessonId) {
    fetch('/aditi-yoga/api/mark-lesson-complete.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ lesson_id: lessonId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Lesson marked as complete!', 'success');
            updateProgress(data.progress);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Update course progress
function updateProgress(progress) {
    const progressBar = document.getElementById('courseProgress');
    if (progressBar) {
        progressBar.style.width = progress + '%';
        progressBar.textContent = Math.round(progress) + '%';
    }
}

// Apply coupon code
function applyCoupon(code) {
    const button = document.getElementById('applyCouponBtn');
    if (button) {
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Applying...';
    }
    
    fetch('/aditi-yoga/api/apply-coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ coupon_code: code })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Coupon applied successfully!', 'success');
            updateCartTotals(data.totals);
        } else {
            showNotification(data.message || 'Invalid coupon code', 'error');
        }
        
        if (button) {
            button.disabled = false;
            button.innerHTML = 'Apply';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (button) {
            button.disabled = false;
            button.innerHTML = 'Apply';
        }
    });
}

// Update cart totals
function updateCartTotals(totals) {
    if (totals.subtotal) {
        document.getElementById('subtotal').textContent = formatPrice(totals.subtotal);
    }
    if (totals.discount) {
        document.getElementById('discount').textContent = formatPrice(totals.discount);
    }
    if (totals.tax) {
        document.getElementById('tax').textContent = formatPrice(totals.tax);
    }
    if (totals.total) {
        document.getElementById('total').textContent = formatPrice(totals.total);
    }
}

// Initialize exam timer
function initializeExamTimer(duration) {
    let timeLeft = duration * 60; // Convert to seconds
    const timerDisplay = document.getElementById('examTimer');
    
    const timer = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        
        if (timerDisplay) {
            timerDisplay.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        }
        
        if (timeLeft <= 0) {
            clearInterval(timer);
            submitExam();
        }
        
        timeLeft--;
    }, 1000);
}

// Submit exam
function submitExam() {
    const form = document.getElementById('examForm');
    if (form) {
        form.submit();
    }
}

// Rating system
function setRating(rating) {
    const stars = document.querySelectorAll('.rating-star');
    const ratingInput = document.getElementById('ratingInput');
    
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('text-warning');
            star.classList.remove('text-muted');
        } else {
            star.classList.add('text-muted');
            star.classList.remove('text-warning');
        }
    });
    
    if (ratingInput) {
        ratingInput.value = rating;
    }
}

// Theme functionality
function initializeTheme() {
    // Get saved theme or default to dark
    const savedTheme = localStorage.getItem('theme') || 'dark';
    setTheme(savedTheme);
    
    // Add event listeners to theme toggle buttons
    const themeToggles = document.querySelectorAll('.theme-toggle');
    themeToggles.forEach(toggle => {
        toggle.addEventListener('click', toggleTheme);
    });
}

function toggleTheme() {
    const isDark = document.documentElement.classList.contains('dark-theme');
    const newTheme = isDark ? 'light' : 'dark';
    setTheme(newTheme);
}

function setTheme(theme) {
    if (theme === 'dark') {
        document.documentElement.classList.add('dark-theme');
    } else {
        document.documentElement.classList.remove('dark-theme');
    }
    localStorage.setItem('theme', theme);
    
    // Update toggle button icons
    const themeToggles = document.querySelectorAll('.theme-toggle i');
    themeToggles.forEach(icon => {
        icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    });
}

// Export functions for global use
window.addToCart = addToCart;
window.updateCartCount = updateCartCount;
window.showNotification = showNotification;
window.filterCourses = filterCourses;
window.sortCourses = sortCourses;
window.markLessonComplete = markLessonComplete;
window.applyCoupon = applyCoupon;
window.setRating = setRating;
window.shareContent = shareContent;
window.copyToClipboard = copyToClipboard;
