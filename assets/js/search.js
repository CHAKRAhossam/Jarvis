
var addRowBtn = document.getElementById('add-row-btn');
var tableBody = document.getElementById('table-body');

addRowBtn.addEventListener('click', function() {
    var rowCount = tableBody.getElementsByTagName('tr').length;

     if (rowCount >= 3) {
     alert('You can only add up to 3 search rows.');
                return;
            }

    var newRow = document.createElement('tr');
    newRow.innerHTML = `
                <td>
                    <a class="icon-trash text-danger" style="font-size: 40px;" onclick="deleteRow(this)">&#128465;</a>
                </td>
                <td>
                    <select class="form-control" name="column[]">
                        <option value="firstName">First Name</option>
                        <option value="lastName">Last Name</option>
                        <option value="email">Email</option>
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

function deleteRow(button) {
    var row = button.parentNode.parentNode;
    row.parentNode.removeChild(row);
    }

    