    var addRowBtn = document.getElementById('add-row-btn');
    var tableBody = document.getElementById('table-body');
    var tableHeader = document.getElementById('table-header');
    var isAddingRow = false;
    var formPrototype = tableBody.getAttribute('data-prototype');

    // Fct that shows thead  if there are any rows
    function checkTableHeader() {
        if (tableBody.children.length > 0) {
            tableHeader.classList.remove('hidden');
        } else {
            tableHeader.classList.add('hidden');
        }
    }

    function addRow(column = '', condition = 'is', value = '') {
        if (isAddingRow) {
            return;
        }

        isAddingRow = true; 
        var index = tableBody.children.length;
        var newRow = document.createElement('tr');

        var prototypeHtml = formPrototype
            .replace(/__name__label__/g, 'Criteria ' + index)
            .replace(/__name__/g, index);

        // Create a temporary div to hold the prototype HTML and extract the form fields
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = prototypeHtml;

        // Extract form fields and append them directly to <td> elements
        var deleteField = tempDiv.querySelector('button').parentElement.innerHTML;
        var columnField = tempDiv.querySelector('select[name$="[column]"]').parentElement.innerHTML;
        var conditionField = tempDiv.querySelector('select[name$="[condition]"]').parentElement.innerHTML;
        var valueField = tempDiv.querySelector('input').parentElement.innerHTML;

        newRow.innerHTML = `
            <td>${deleteField}</td>
            <td>${columnField}</td>
            <td>${conditionField}</td>
            <td>${valueField}</td>
        `;

        tableBody.appendChild(newRow);

       
        newRow.querySelector('[name$="[column]"]').value = column;
        newRow.querySelector('[name$="[condition]"]').value = condition;
        newRow.querySelector('[name$="[value]"]').value = value;

        newRow.querySelector('.icon-trash').addEventListener('click', function () {
            deleteRow(this);
        });
        
        checkTableHeader();
        isAddingRow = false; 
    }

    addRowBtn.addEventListener('click', function () {
        addRow();
    });

    tableBody.addEventListener('click', function (event) {
        if (event.target.classList.contains('icon-trash')) {
            deleteRow(event.target);
        }
    });

    function deleteRow(button) {
        const row = button.closest('tr');
        row.remove();

        // Check and hide the table header if no rows are left
        checkTableHeader();
    }

    // Populate the table with URL parameters
    var urlParams = new URLSearchParams(window.location.search);
    var columnsParam = urlParams.getAll('column[]');
    var conditionsParam = urlParams.getAll('condition[]');
    const valuesParam = urlParams.getAll('value[]');

    if (columnsParam.length > 0 && conditionsParam.length > 0 && valuesParam.length > 0) {
        for (let i = 0; i < columnsParam.length; i++) {
            addRow(columnsParam[i], conditionsParam[i], valuesParam[i]);
        }
        checkTableHeader(); 
    }

    // Initial check to show the table header if any rows are present
    checkTableHeader();

