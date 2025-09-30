<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container-fluid">
    <div class="row flex-nowrap">
      <div class="col-auto col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-3">
        <h2 class="h4 mb-4">Dashboard</h2>
        <ul class="nav flex-column">
          <li class="nav-item mb-2">
            <a href="#" class="nav-link text-white">Items</a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link text-white">Logout</a>
          </li>
        </ul>
      </div>

      <div class="col p-4">
        <div class="card shadow-sm mb-4">
          <div class="card-body d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Items</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">+ Add Item</button>
          </div>
        </div>

        <div class="card shadow-sm">
          <div class="card-body">
            <table class="table table-hover align-middle" id="itemsTable">
              <thead class="table-light">
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>
                  <td>Sample Item</td>
                  <td>
                    <button class="btn btn-sm btn-warning me-1 edit-btn">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn">Delete</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addItemForm">
            <div class="mb-3">
              <label for="itemName" class="form-label">Item Name</label>
              <input type="text" class="form-control" id="itemName" required>
            </div>
            <button type="submit" class="btn btn-primary">Add</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editItemForm">
            <div class="mb-3">
              <label for="editItemName" class="form-label">Item Name</label>
              <input type="text" class="form-control" id="editItemName" required>
            </div>
            <button type="submit" class="btn btn-success">Save Changes</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let itemId = 2;
    let editRow = null;

    document.getElementById('addItemForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const itemName = document.getElementById('itemName').value.trim();
      if(itemName === '') return;

      const tableBody = document.querySelector('#itemsTable tbody');
      const newRow = document.createElement('tr');

      newRow.innerHTML = `
        <td>${itemId}</td>
        <td>${itemName}</td>
        <td>
          <button class="btn btn-sm btn-warning me-1 edit-btn">Edit</button>
          <button class="btn btn-sm btn-danger delete-btn">Delete</button>
        </td>
      `;

      tableBody.appendChild(newRow);
      itemId++;

      document.getElementById('addItemForm').reset();
      const modal = bootstrap.Modal.getInstance(document.getElementById('addItemModal'));
      modal.hide();
    });

    document.addEventListener('click', function(e) {
      if(e.target && e.target.classList.contains('edit-btn')) {
        editRow = e.target.closest('tr');
        const currentName = editRow.cells[1].textContent;
        document.getElementById('editItemName').value = currentName;

        const editModal = new bootstrap.Modal(document.getElementById('editItemModal'));
        editModal.show();
      }
    });

    document.getElementById('editItemForm').addEventListener('submit', function(e) {
      e.preventDefault();

      if(editRow) {
        const newName = document.getElementById('editItemName').value.trim();
        if(newName !== '') {
          editRow.cells[1].textContent = newName;
        }
      }

      const modal = bootstrap.Modal.getInstance(document.getElementById('editItemModal'));
      modal.hide();
    });

    document.addEventListener('click', function(e) {
      if(e.target && e.target.classList.contains('delete-btn')) {
        e.target.closest('tr').remove();
      }
    });
  </script>
</body>
</html>
