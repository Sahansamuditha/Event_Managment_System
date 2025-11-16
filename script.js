
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[\d\s\+\-\(\)]{10,15}$/;
    return re.test(phone);
}

function validateStudentId(studentId) {
    return studentId.trim().length >= 5;
}

function showError(inputId, message) {
    const input = document.getElementById(inputId);
    const errorDiv = input.nextElementSibling;
    
    if (input) {
        input.classList.add('error');
    }
    
    if (errorDiv && errorDiv.classList.contains('error-message')) {
        errorDiv.textContent = message;
        errorDiv.classList.add('show');
    }
}

function clearError(inputId) {
    const input = document.getElementById(inputId);
    const errorDiv = input.nextElementSibling;
    
    if (input) {
        input.classList.remove('error');
    }
    
    if (errorDiv && errorDiv.classList.contains('error-message')) {
        errorDiv.classList.remove('show');
    }
}

// Registration Form 
function validateRegistrationForm() {
    let isValid = true;
    

    const inputs = ['name', 'student_id', 'email', 'contact_number'];
    inputs.forEach(id => clearError(id));
    

    const name = document.getElementById('name').value.trim();
    if (name === '' || name.length < 2) {
        showError('name', 'Please enter a valid name (minimum 2 characters)');
        isValid = false;
    }
    
    
    const studentId = document.getElementById('student_id').value.trim();
    if (!validateStudentId(studentId)) {
        showError('student_id', 'Student ID must be at least 5 characters');
        isValid = false;
    }
    

    const email = document.getElementById('email').value.trim();
    if (!validateEmail(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }
    
    const contact = document.getElementById('contact_number').value.trim();
    if (!validatePhone(contact)) {
        showError('contact_number', 'Please enter a valid contact number (10-15 digits)');
        isValid = false;
    }
    
    return isValid;
}

// Login Form 
function validateLoginForm() {
    let isValid = true;
    
    clearError('login_email');
    clearError('login_password');
    
    const email = document.getElementById('login_email').value.trim();
    if (!validateEmail(email)) {
        showError('login_email', 'Please enter a valid email address');
        isValid = false;
    }
    
    const password = document.getElementById('login_password').value;
    if (password.length < 6) {
        showError('login_password', 'Password must be at least 6 characters');
        isValid = false;
    }
    
    return isValid;
}

// Signup Form 
function validateSignupForm() {
    let isValid = true;
    
    const inputs = ['signup_name', 'signup_email', 'signup_password', 'signup_confirm_password'];
    inputs.forEach(id => clearError(id));
    
    const name = document.getElementById('signup_name').value.trim();
    if (name === '' || name.length < 2) {
        showError('signup_name', 'Name must be at least 2 characters');
        isValid = false;
    }
    
    const email = document.getElementById('signup_email').value.trim();
    if (!validateEmail(email)) {
        showError('signup_email', 'Please enter a valid email address');
        isValid = false;
    }
    
    const password = document.getElementById('signup_password').value;
    if (password.length < 6) {
        showError('signup_password', 'Password must be at least 6 characters');
        isValid = false;
    }
    
    const confirmPassword = document.getElementById('signup_confirm_password').value;
    if (password !== confirmPassword) {
        showError('signup_confirm_password', 'Passwords do not match');
        isValid = false;
    }
    
    return isValid;
}

// Event Form 
function validateEventForm() {
    let isValid = true;
    
    const inputs = ['event_title', 'event_date', 'event_time', 'venue', 'organizer'];
    inputs.forEach(id => clearError(id));
    
    const title = document.getElementById('event_title').value.trim();
    if (title === '' || title.length < 3) {
        showError('event_title', 'Event title must be at least 3 characters');
        isValid = false;
    }
    
    const eventDate = document.getElementById('event_date').value;
    if (eventDate === '') {
        showError('event_date', 'Please select an event date');
        isValid = false;
    } else {
        const selectedDate = new Date(eventDate);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            showError('event_date', 'Event date cannot be in the past');
            isValid = false;
        }
    }
    
    const eventTime = document.getElementById('event_time').value;
    if (eventTime === '') {
        showError('event_time', 'Please select an event time');
        isValid = false;
    }
    
    const venue = document.getElementById('venue').value.trim();
    if (venue === '' || venue.length < 3) {
        showError('venue', 'Venue must be at least 3 characters');
        isValid = false;
    }
    
    const organizer = document.getElementById('organizer').value.trim();
    if (organizer === '' || organizer.length < 2) {
        showError('organizer', 'Organizer name must be at least 2 characters');
        isValid = false;
    }
    
    return isValid;
}

// Filter Events
function searchEvents() {
    const searchInput = document.getElementById('searchInput');
    const filter = searchInput.value.toLowerCase();
    const cards = document.querySelectorAll('.card');
    
    cards.forEach(card => {
        const title = card.querySelector('.card-title').textContent.toLowerCase();
        const description = card.querySelector('.card-body').textContent.toLowerCase();
        const venue = card.querySelector('.card-meta').textContent.toLowerCase();
        
        if (title.includes(filter) || description.includes(filter) || venue.includes(filter)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

//Status
function filterByStatus(status) {
    const cards = document.querySelectorAll('.card');
    
    cards.forEach(card => {
        const badge = card.querySelector('.badge');
        
        if (status === 'all') {
            card.style.display = '';
        } else {
            const cardStatus = badge.textContent.toLowerCase();
            if (cardStatus === status) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        }
    });
}


function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('show');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('show');
    }
}


window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('show');
    }
}


function confirmDelete(eventId) {
    if (confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
        window.location.href = `delete_event.php?id=${eventId}`;
    }
}


document.addEventListener('DOMContentLoaded', function() {
  
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '' && !validateEmail(this.value)) {
                showError(this.id, 'Please enter a valid email address');
            } else {
                clearError(this.id);
            }
        });
    });
    
  
    const phoneInputs = document.querySelectorAll('input[name="contact_number"]');
    phoneInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() !== '' && !validatePhone(this.value)) {
                showError(this.id, 'Please enter a valid contact number');
            } else {
                clearError(this.id);
            }
        });
    });
    

    const confirmPasswordInput = document.getElementById('signup_confirm_password');
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            const password = document.getElementById('signup_password').value;
            if (this.value !== '' && this.value !== password) {
                showError(this.id, 'Passwords do not match');
            } else {
                clearError(this.id);
            }
        });
    }
});


document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
});


function updateCountdowns() {
    const countdownElements = document.querySelectorAll('.event-countdown');
    
    countdownElements.forEach(element => {
        const eventDate = new Date(element.dataset.eventDate);
        const now = new Date();
        const diff = eventDate - now;
        
        if (diff > 0) {
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            
            if (days > 0) {
                element.textContent = `${days} day${days > 1 ? 's' : ''} remaining`;
            } else if (hours > 0) {
                element.textContent = `${hours} hour${hours > 1 ? 's' : ''} remaining`;
            } else {
                element.textContent = 'Event starting soon!';
            }
        } else {
            element.textContent = 'Event has passed';
        }
    });
}


setInterval(updateCountdowns, 60000);
updateCountdowns();