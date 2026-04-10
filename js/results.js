// Auto-refresh results every 30 seconds for active elections
document.addEventListener('DOMContentLoaded', function() {
    // Check if this is an active election results page
    const urlParams = new URLSearchParams(window.location.search);
    const electionId = urlParams.get('id');
    
    if (electionId) {
        // Refresh every 30 seconds
        setInterval(function() {
            location.reload();
        }, 30000);
    }
});

// Add visual feedback for vote counts
window.addEventListener('load', function() {
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach((row, index) => {
        // Add animation delay based on row index
        row.style.animation = `fadeIn 0.5s ease-in ${index * 0.1}s forwards`;
        row.style.opacity = '0';
    });
});

// CSS animation for fade in effect
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
