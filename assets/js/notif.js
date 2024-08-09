    document.getElementById('show-actions').addEventListener('click', function (event) {
        event.preventDefault(); // Prevent the default link behavior

        fetch('/actions', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.text())
        .then(data => {
            document.getElementById('actions-container').innerHTML = data;
            document.getElementById('actions-container').style.display = 'block';
        })
        .catch(error => console.error('Error fetching actions list:', error));
    });

