// Switch between voter and admin login
function switchLoginType(type) {
    // Update hidden input
    document.getElementById('login_type').value = type;
    
    // Update toggle buttons
    const buttons = document.querySelectorAll('.toggle-btn');
    buttons.forEach(btn => {
        if (btn.dataset.type === type) {
            btn.classList.add('active');
        } else {
            btn.classList.remove('active');
        }
    });
    
    // Update label text and icon
    const usernameLabel = document.getElementById('username-label');
    const usernameInput = document.getElementById('username');
    const labelIcon = usernameLabel.previousElementSibling;
    
    if (type === 'admin') {
        usernameLabel.textContent = 'Username';
        usernameInput.placeholder = 'Enter admin username';
        labelIcon.className = 'fas fa-user-shield';
    } else {
        usernameLabel.textContent = 'Email Address';
        usernameInput.placeholder = 'Enter your email';
        labelIcon.className = 'fas fa-envelope';
    }
    
    // Clear form
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
}

// Smooth scroll to login section
document.addEventListener('DOMContentLoaded', function() {
    const loginLink = document.querySelector('a[href="#login-section"]');
    if (loginLink) {
        loginLink.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('login-section').scrollIntoView({
                behavior: 'smooth'
            });
        });
    }
});
