  var addRowBtn = document.getElementById('add-row-btn');
    var tableBody = document.getElementById('table-body');

    // Get columns data from the data attribute

    function toCamelCase(str) {
        return str
            .toLowerCase()
            .replace(/(?:^\w|[A-Z]|\b\w|\s+)/g, function(match, index) {
                if (+match === 0) return ""; // or if (/\s+/.test(match)) for white spaces
                return index === 0 ? match.toLowerCase() : match.toUpperCase();
            });
    }
    

    addRowBtn.addEventListener('click', function() {
        var columns = JSON.parse(tableBody.getAttribute('data-columns'));


        var newRow = document.createElement('tr');

        newRow.innerHTML = `
            <td>
                <a class="icon-trash text-danger" style="font-size: 40px;" onclick="deleteRow(this)">&#128465;</a>
            </td>
            <td>
                <select class="form-control" name="column[]">
                    ${columns.map(column => `<option value="${toCamelCase(column)}">${column}</option>`).join('')}
                </select>
            </td>
            <td>
                <select class="form-control" name="condition[]">
                    <option value="is">is</option>
                    <option value="is_not">is not</option>
                    <option value="contains">contains</option>
                </select>
            </td>
            <td><input type="text" name="value[]" class="form-control"></td>
        `;

        tableBody.appendChild(newRow);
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
