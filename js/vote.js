// Handle candidate selection and vote confirmation
function selectCandidate(candidateId, candidateName) {
    // Confirm vote selection
    if (confirm(`Are you sure you want to vote for ${candidateName}?\n\nThis action cannot be undone.`)) {
        // Set the candidate ID in the hidden input
        document.getElementById('candidate_id').value = candidateId;
        
        // Submit the form
        document.getElementById('voteForm').submit();
    }
}

// Prevent accidental page refresh
window.addEventListener('beforeunload', function (e) {
    const candidateId = document.getElementById('candidate_id').value;
    
    // Only show warning if a candidate hasn't been selected yet
    if (!candidateId) {
        e.preventDefault();
        e.returnValue = '';
    }
});
