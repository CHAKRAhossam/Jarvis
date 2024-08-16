    const showActionsLink = document.getElementById('show-actions');
    const actionsContainer = document.getElementById('actions-container');
    
    showActionsLink.addEventListener('click', function (event) {
        event.preventDefault(); // Prevent the default link behavior

        // Check if the actions container is visible
        if (actionsContainer.style.display === 'none') {
            fetch(showActionsLink.getAttribute('data-url'), {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.text())
            .then(data => {
                actionsContainer.innerHTML = data;
                actionsContainer.style.display = 'block';
            })
        } else {
            // Toggle the visibility of the container
            actionsContainer.style.display = 'none';
        }        
    });

    //Hide the actions container if clicking outside
    document.addEventListener('click', function (event) {
        if (!actionsContainer.contains(event.target) && !showActionsLink.contains(event.target)) {
            actionsContainer.style.display = 'none';
        }

    });

