document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('userSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('.sp-user-row');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // Refresh button
    const refreshBtn = document.getElementById('refreshBtn');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            icon.style.animation = 'spin 1s linear';
            
            setTimeout(() => {
                icon.style.animation = '';
                location.reload();
            }, 1000);
        });
    }

    // Edit button functionality
    document.querySelectorAll('.sp-btn-edit').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            const row = this.closest('.sp-user-row');
            
            // Populate modal with user data
            document.getElementById('editUserId').value = userId;
            document.getElementById('editUserName').value = row.querySelector('.sp-user-name').textContent;
            document.getElementById('editUserEmail').value = row.querySelector('.sp-contact-email').textContent;
            document.getElementById('editUserPhone').value = row.querySelector('.sp-contact-phone').textContent;
            
            const statusBadge = row.querySelector('.sp-badge');
            document.getElementById('editUserStatus').value = statusBadge.classList.contains('sp-badge-active') ? 'active' : 'inactive';
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
            modal.show();
        });
    });

    // View button functionality
    document.querySelectorAll('.sp-btn-view').forEach(button => {
        button.addEventListener('click', function() {
            const userId = this.getAttribute('data-user-id');
            // Redirect to user detail page or show detail modal
            console.log('View user:', userId);
            // window.location.href = '/user/detail/' + userId;
        });
    });

    // Save changes button
    const saveUserBtn = document.getElementById('saveUserBtn');
    if (saveUserBtn) {
        saveUserBtn.addEventListener('click', function() {
            // Here you would typically send an AJAX request to update the user
            const userId = document.getElementById('editUserId').value;
            const userData = {
                name: document.getElementById('editUserName').value,
                email: document.getElementById('editUserEmail').value,
                phone: document.getElementById('editUserPhone').value,
                status: document.getElementById('editUserStatus').value,
                sleepQuality: document.getElementById('editSleepQuality').value
            };
            
            // Example AJAX request (uncomment and modify according to your needs)
            /*
            fetch('/api/users/' + userId, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(userData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
                    modal.hide();
                    
                    // Show success message
                    alert('User data updated successfully!');
                    
                    // Reload page or update table row
                    location.reload();
                } else {
                    alert('Failed to update user data');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating user data');
            });
            */
            
            console.log('Saving user data:', userId, userData);
            
            // Close modal after save
            const modal = bootstrap.Modal.getInstance(document.getElementById('editUserModal'));
            modal.hide();
            
            // Show success message (you can use a toast notification)
            alert('User data updated successfully!');
        });
    }

    // Sort functionality
    const sortBtn = document.getElementById('sortBtn');
    if (sortBtn) {
        sortBtn.addEventListener('click', function() {
            // You can implement sorting functionality here
            console.log('Sort button clicked');
            // Example: show dropdown menu for sorting options
        });
    }
});