/**
 * Main JavaScript file for Event Management System
 * Handles common functionality and flash messages
 */

// Auto-dismiss flash messages after 5 seconds
document.addEventListener('DOMContentLoaded', function () {
    const flashMessage = document.getElementById('flashMessage');
    if (flashMessage) {
        setTimeout(() => {
            flashMessage.style.opacity = '0';
            setTimeout(() => {
                flashMessage.remove();
            }, 300);
        }, 5000);
    }
    // Search Autocomplete
    const searchInput = document.getElementById('heroSearchInput');
    const resultsContainer = document.getElementById('autocompleteResults');

    if (searchInput && resultsContainer) {
        let debounceTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();

            if (query.length < 2) {
                resultsContainer.style.display = 'none';
                resultsContainer.innerHTML = '';
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`api/search_suggestions.php?query=${encodeURIComponent(query)}`)
                    .then(response => response.json())
                    .then(data => {
                        resultsContainer.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(event => {
                                const div = document.createElement('div');
                                div.className = 'autocomplete-item';
                                div.innerHTML = `
                                    <div class="autocomplete-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                    </div>
                                    <div class="autocomplete-title">${event.title}</div>
                                    <div class="autocomplete-meta">
                                        <span class="autocomplete-category">${event.category}</span>
                                    </div>
                                `;
                                div.addEventListener('click', () => {
                                    window.location.href = `view.php?id=${event.id}`;
                                });
                                resultsContainer.appendChild(div);
                            });
                            resultsContainer.style.display = 'block';
                        } else {
                            const div = document.createElement('div');
                            div.className = 'autocomplete-item no-results';
                            div.textContent = 'No events found';
                            resultsContainer.appendChild(div);
                            resultsContainer.style.display = 'block';
                        }
                    })
                    .catch(console.error);
            }, 300);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !resultsContainer.contains(e.target)) {
                resultsContainer.style.display = 'none';
            }
        });
    }
});

// Helper function to show flash messages dynamically
function showFlashMessage(message, type = 'success') {
    // Remove existing flash message if any
    const existing = document.getElementById('flashMessage');
    if (existing) {
        existing.remove();
    }

    const flashDiv = document.createElement('div');
    flashDiv.id = 'flashMessage';
    flashDiv.className = `alert alert-${type}`;
    flashDiv.textContent = message;

    document.body.appendChild(flashDiv);

    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        flashDiv.style.opacity = '0';
        setTimeout(() => {
            flashDiv.remove();
        }, 300);
    }, 5000);
}

// Get CSRF token from meta tag (primary) or input (fallback)
function getCsrfToken(context = document) {
    // 1. Try global meta tag (most reliable)
    const metaToken = document.querySelector('meta[name="csrf-token"]');
    if (metaToken) {
        return metaToken.getAttribute('content');
    }

    // 2. Try to find token within the specific context/container first
    let tokenInput = context.querySelector('input[name="csrf_token"]');

    // 3. If not found in context, search the whole document
    if (!tokenInput && context !== document) {
        tokenInput = document.querySelector('input[name="csrf_token"]');
    }

    return tokenInput ? tokenInput.value : '';
}

// Event registration handler
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('register-btn')) {
        e.preventDefault();
        const eventId = e.target.dataset.eventId;
        registerForEvent(eventId, e.target);
    }

    if (e.target.classList.contains('unregister-btn')) {
        e.preventDefault();
        const eventId = e.target.dataset.eventId;
        if (confirm('Are you sure you want to unregister from this event?')) {
            unregisterFromEvent(eventId, e.target);
        }
    }
});

// Register for event via Ajax
function registerForEvent(eventId, button) {
    const originalText = button.textContent;
    button.textContent = 'Registering...';
    button.disabled = true;

    // Find the container to scope the CSRF search
    const container = button.closest('.event-action-card') || button.closest('form') || document;

    const formData = new FormData();
    formData.append('event_id', eventId);
    formData.append('csrf_token', getCsrfToken(container));

    fetch('api/register_event.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showFlashMessage(data.message, 'success');
                // Reload page to update UI
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showFlashMessage(data.message, 'error');
                button.textContent = originalText;
                button.disabled = false;
            }
        })
        .catch(error => {
            showFlashMessage('An error occurred. Please try again.', 'error');
            button.textContent = originalText;
            button.disabled = false;
        });
}

// Unregister from event via Ajax
function unregisterFromEvent(eventId, button) {
    const originalText = button.textContent;
    button.textContent = 'Unregistering...';
    button.disabled = true;

    // Find the container to scope the CSRF search
    const container = button.closest('.event-action-card') || button.closest('form') || document;

    const formData = new FormData();
    formData.append('event_id', eventId);
    formData.append('csrf_token', getCsrfToken(container));

    fetch('api/unregister_event.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showFlashMessage(data.message, 'success');
                // Reload page to update UI
                setTimeout(() => {
                    location.reload();
                }, 1000);
            } else {
                showFlashMessage(data.message, 'error');
                button.textContent = originalText;
                button.disabled = false;
            }
        })
        .catch(error => {
            showFlashMessage('An error occurred. Please try again.', 'error');
            button.textContent = originalText;
            button.disabled = false;
        });
}
