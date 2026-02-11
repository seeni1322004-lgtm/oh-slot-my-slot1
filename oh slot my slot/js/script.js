// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required]');
    
    for (let input of inputs) {
        if (!input.value.trim()) {
            alert('Please fill in all required fields');
            input.focus();
            return false;
        }
    }
    return true;
}

// Password Strength Checker
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    return strength;
}

// Real-time Password Strength Indicator
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('keyup', function() {
            const strength = checkPasswordStrength(this.value);
            let message = '';
            let color = '';
            
            switch(strength) {
                case 0:
                case 1:
                    message = 'Weak';
                    color = 'red';
                    break;
                case 2:
                case 3:
                    message = 'Medium';
                    color = 'orange';
                    break;
                case 4:
                case 5:
                    message = 'Strong';
                    color = 'green';
                    break;
            }
            
            const indicator = document.getElementById('password-strength');
            if (indicator) {
                indicator.textContent = message;
                indicator.style.color = color;
            }
        });
    }
});

// Booking Date Validation
function validateBookingDate() {
    const dateInput = document.getElementById('booking_date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }
}

// Time Validation
function validateTime() {
    const startTime = document.getElementById('start_time');
    const endTime = document.getElementById('end_time');
    
    if (startTime && endTime) {
        endTime.addEventListener('change', function() {
            if (startTime.value && this.value) {
                if (this.value <= startTime.value) {
                    alert('End time must be after start time');
                    this.value = '';
                }
            }
        });
    }
}

// Calculate Total Amount
function calculateAmount() {
    const hours = document.getElementById('total_hours');
    const price = document.getElementById('price_per_hour');
    const total = document.getElementById('total_amount');
    
    if (hours && price && total) {
        const totalHours = parseFloat(hours.value) || 0;
        const pricePerHour = parseFloat(price.value) || 0;
        total.value = totalHours * pricePerHour;
    }
}

// Search Filter
function filterParking() {
    const searchInput = document.getElementById('search_location');
    const typeSelect = document.getElementById('area_type');
    const cards = document.querySelectorAll('.parking-card');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            
            cards.forEach(card => {
                const title = card.querySelector('.card-title').textContent.toLowerCase();
                const location = card.querySelector('.location').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || location.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    if (typeSelect) {
        typeSelect.addEventListener('change', function() {
            const selectedType = this.value;
            
            cards.forEach(card => {
                if (selectedType === '' || card.dataset.type === selectedType) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
}

// Initialize all functions
document.addEventListener('DOMContentLoaded', function() {
    validateBookingDate();
    validateTime();
    filterParking();
    
    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});

// AJAX Search
function searchParkingAJAX() {
    const location = document.getElementById('location').value;
    const type = document.getElementById('area_type').value;
    
    fetch('search-ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'location=' + encodeURIComponent(location) + '&type=' + encodeURIComponent(type)
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('search-results').innerHTML = data;
    })
    .catch(error => console.error('Error:', error));
}

// Confirmation Dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Print Booking
function printBooking() {
    window.print();
}

// Time remaining calculator
function calculateTimeRemaining(bookingTime) {
    const now = new Date();
    const booking = new Date(bookingTime);
    const diff = booking - now;
    
    const hours = Math.floor(diff / 3600000);
    const minutes = Math.floor((diff % 3600000) / 60000);
    
    return { hours, minutes };
}