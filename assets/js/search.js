(function() {
    // Get the URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    // Example usage in your existing code
    var addRowBtn = document.getElementById('add-row-btn');
    var tableBody = document.getElementById('table-body');
    var tableHeader = document.getElementById('table-header');
    var columns = JSON.parse(tableBody.getAttribute('data-columns'));

    // Function to add a new row
    function addRow(column = '', condition = 'is', value = '') {
        var newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td>
                <a class="icon-trash text-danger" style="font-size: 40px;" onclick="deleteRow(this)">&#128465;</a>
            </td>
            <td>
                <select class="form-control" name="column[]">
                    ${Object.entries(columns).map(([key, val]) => `<option value="${key}" ${key === column ? 'selected' : ''}>${val}</option>`).join('')}
                </select>
            </td>
            <td>
                <select class="form-control" name="condition[]">
                    <option value="is" ${condition === 'is' ? 'selected' : ''}>is</option>
                    <option value="is_not" ${condition === 'is_not' ? 'selected' : ''}>is not</option>
                    <option value="contains" ${condition === 'contains' ? 'selected' : ''}>contains</option>
                </select>
            </td>
            <td><input type="text" name="value[]" class="form-control" value="${value}"></td>
        `;
        tableBody.appendChild(newRow);
    }

    addRowBtn.addEventListener('click', function() {
        if (tableHeader.style.display === 'none') {
            tableHeader.style.display = '';
        }
        addRow();
    });

    tableBody.addEventListener('click', function(event) {
        if (event.target.classList.contains('icon-trash')) {
            var row = event.target.closest('tr');
            row.parentNode.removeChild(row);
        }
    });

    function deleteRow(button) {
        var row = button.parentNode.parentNode;
        row.parentNode.removeChild(row);
    }

    // Populate the table with URL parameters
    const columnsParam = urlParams.getAll('column[]');
    const conditionsParam = urlParams.getAll('condition[]');
    const valuesParam = urlParams.getAll('value[]');

    if (columnsParam.length > 0 && conditionsParam.length > 0 && valuesParam.length > 0) {
        for (let i = 0; i < columnsParam.length; i++) {
            addRow(columnsParam[i], conditionsParam[i], valuesParam[i]);
        }
        tableHeader.style.display = ''; // Show the header if there are initial rows
    }
})();