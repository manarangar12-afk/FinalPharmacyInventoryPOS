// assets/js/notifications.js

$(document).ready(function() {
    
    // Function to fetch and display notifications
    function fetchAndDisplayNotifications() {
        $.ajax({
            url: 'actions/fetch_notification.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    updateNotificationUI(response.count, response.notifications);
                } else {
                    console.error("Failed to fetch notifications:", response.message);
                    $('#notificationList').html('<li class="p-3 text-danger"><small>Error loading alerts.</small></li>');
                }
            },
            error: function(xhr) {
                console.error("AJAX Error fetching notifications:", xhr.status, xhr.responseText);
                $('#notificationList').html('<li class="p-3 text-danger"><small>Network error loading alerts.</small></li>');
            }
        });
    }

    // Function to update the HTML elements
    function updateNotificationUI(count, notifications) {
        const $badge = $('#notificationCount');
        const $list = $('#notificationList');
        
        // 1. Update the count badge
        $('#alertCountHeader').text(count);

        if (count > 0) {
            $badge.text(count).removeClass('d-none');
        } else {
            $badge.addClass('d-none');
        }

        // 2. Clear and populate the list
        $list.empty();
        
        if (count === 0) {
            $list.append('<li class="p-3 text-muted text-center"><small>No critical inventory alerts.</small></li>');
            return;
        }

        notifications.forEach(notif => {
            let className = '';
            if (notif.status === 'Expired' || notif.status === 'Expiring Today') {
                className = 'text-danger fw-bold';
            } else if (notif.status === 'Expiring Soon') {
                className = 'text-warning';
            }
            
            const listItem = `
                <li>
                    <a class="dropdown-item ${className}" href="#">
                        <small>${notif.message}</small>
                    </a>
                </li>
            `;
            $list.append(listItem);
        });
    }

    // Initial fetch when the page loads
    fetchAndDisplayNotifications();

    // Set interval to refresh notifications (e.g., every 30 seconds)
    setInterval(fetchAndDisplayNotifications, 30000); 

    // Optional: Refresh immediately when the user clicks the bell icon
    $('#notificationBell').on('click', function() {
        // Prevent double loading if the interval just ran, but ensure data is fresh
        setTimeout(fetchAndDisplayNotifications, 100); 
    });
    
});