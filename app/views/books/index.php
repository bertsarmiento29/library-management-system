<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary: #4a90d9; --secondary: #6c757d; --success: #28a745; --danger: #dc3545; --warning: #ffc107; }
        body { background-color: #f5f7fa; }
        .sidebar { width: 250px; height: 100vh; position: fixed; left: 0; top: 0; background: linear-gradient(180deg, #1a1a2e 0%, #16213e 100%); color: white; padding-top: 20px; overflow-y: auto; z-index: 1000; }
        .sidebar-brand { padding: 20px; font-size: 1.3rem; font-weight: bold; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand i { color: var(--primary); }
        .sidebar-menu a { display: block; padding: 12px 20px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.1); color: white; border-left: 3px solid var(--primary); }
        .sidebar-menu a i { width: 25px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .top-bar { background: white; padding: 15px 25px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); }
        .card-header { background: white; border-bottom: 1px solid #eee; padding: 15px 20px; border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .table thead th { border-bottom: 2px solid #e9ecef; color: #6c757d; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px; }
        .table-hover tbody tr:hover { background-color: #f8f9fa; transform: translateY(-1px); transition: all 0.2s; }
        .btn { border-radius: 8px; font-weight: 500; padding: 8px 16px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #357abd; border-color: #357abd; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e0e0e0; padding: 10px 15px; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(74, 144, 217, 0.1); }
        .badge { padding: 6px 12px; border-radius: 20px; font-weight: 500; }
        .search-box { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .action-btn { width: 35px; height: 35px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }
        .book-cover { width: 50px; height: 70px; object-fit: cover; border-radius: 6px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #adb5bd; }
        .pagination { margin-top: 20px; }
        .pagination .page-link { border-radius: 8px; margin: 0 3px; color: var(--primary); }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-book-open me-2"></i><span>Library</span></div>
        <div class="sidebar-menu mt-4">
            <a href="<?php echo APP_URL; ?>/dashboard" class="<?php echo (basename($_SERVER['REQUEST_URI']) === 'dashboard') ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a>
            <a href="<?php echo APP_URL; ?>/books" class="active"><i class="fas fa-book"></i><span>Books</span></a>
            <a href="<?php echo APP_URL; ?>/members"><i class="fas fa-users"></i><span>Members</span></a>
            <a href="<?php echo APP_URL; ?>/borrowings"><i class="fas fa-exchange-alt"></i><span>Borrowings</span></a>
            <a href="<?php echo APP_URL; ?>/reports"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
            <a href="<?php echo APP_URL; ?>/auth/profile"><i class="fas fa-user"></i><span>Profile</span></a>
            <a href="<?php echo APP_URL; ?>/auth/logout" class="mt-5"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-0 fw-bold">Book Management</h4>
                <p class="text-muted mb-0 small">Manage your library inventory</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>Welcome, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <span class="badge bg-<?php echo (getUserRole() === 'admin') ? 'danger' : 'warning'; ?>"><?php echo ucfirst(getUserRole()); ?></span>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="search-box">
            <form method="GET" class="row g-3" id="searchForm">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" id="searchInput" placeholder="Search by title, author, or ISBN..." value="<?php echo $search ?? ''; ?>">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                    <div id="searchResults" class="list-group position-absolute" style="z-index: 1000; display: none;"></div>
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select" id="categoryFilter">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo (($categoryId ?? '') == $cat['id']) ? 'selected' : ''; ?>><?php echo $cat['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo APP_URL; ?>/books" class="btn btn-outline-secondary w-100">Clear</a>
                </div>
                <div class="col-md-1">
                    <a href="<?php echo APP_URL; ?>/books/create" class="btn btn-success w-100"><i class="fas fa-plus"></i></a>
                </div>
            </form>
        </div>

        <!-- Books Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-book me-2"></i>Books List</span>
                <span class="badge bg-primary"><?php echo $total; ?> Books</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Book Details</th>
                                <th>ISBN</th>
                                <th>Category</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Available</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($books)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">No books found</p>
                                </td>
                            </tr>
                            <?php else: $i = 1; foreach ($books as $book): ?>
                            <tr>
                                <td class="text-muted"><?php echo $i++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="book-cover me-3">
                                            <i class="fas fa-book"></i>
                                        </div>
                                        <div>
                                            <strong><?php echo truncate($book['title'], 30); ?></strong>
                                            <br><small class="text-muted"><?php echo $book['author']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><code class="bg-light px-2 py-1 rounded"><?php echo $book['isbn']; ?></code></td>
                                <td><span class="badge bg-light text-dark"><?php echo $book['category_name'] ?? '-'; ?></span></td>
                                <td class="text-center"><?php echo $book['quantity']; ?></td>
                                <td class="text-center">
                                    <span class="badge bg-<?php echo ($book['available'] > 0) ? 'success' : 'warning'; ?>-subtle text-<?php echo ($book['available'] > 0) ? 'success' : 'warning'; ?>">
                                        <?php echo $book['available']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-<?php echo ($book['available'] > 0) ? 'success' : 'warning'; ?>">
                                        <?php echo ($book['available'] > 0) ? 'Available' : 'Unavailable'; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo APP_URL; ?>/books/show/<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-info action-btn" title="View"><i class="fas fa-eye"></i></a>
                                    <a href="<?php echo APP_URL; ?>/books/edit/<?php echo $book['id']; ?>" class="btn btn-sm btn-outline-primary action-btn" title="Edit"><i class="fas fa-edit"></i></a>
                                    <button type="button" class="btn btn-sm btn-outline-danger action-btn" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-book-id="<?php echo $book['id']; ?>" data-book-title="<?php echo htmlspecialchars($book['title']); ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-exclamation-triangle text-danger me-2"></i>Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this book?</p>
                        <p class="fw-bold" id="deleteBookTitle"></p>
                        <p class="text-muted small">This action cannot be undone. If the book is currently borrowed, it cannot be deleted.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <?php 
        $baseUrl = APP_URL . '/books';
        if (!empty($search)) $baseUrl .= '?search=' . urlencode($search);
        if (!empty($categoryId)) $baseUrl .= (strpos($baseUrl, '?') !== false ? '&' : '?') . 'category=' . $categoryId;
        echo paginate($total, $page, ITEMS_PER_PAGE, $baseUrl);
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Delete Modal Handler
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const bookId = button.getAttribute('data-book-id');
        const bookTitle = button.getAttribute('data-book-title');
        
        document.getElementById('deleteBookTitle').textContent = bookTitle;
        document.getElementById('confirmDeleteBtn').href = '<?php echo APP_URL; ?>/books/delete/' + bookId;
    });
    
    // Live Search
    const searchInput = document.getElementById('searchInput');
    const searchResults = document.getElementById('searchResults');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }
        
        searchTimeout = setTimeout(function() {
            fetch('<?php echo APP_URL; ?>/books/search?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (data.books && data.books.length > 0) {
                        let html = '';
                        data.books.forEach(book => {
                            html += '<a href="<?php echo APP_URL; ?>/books/show/' + book.id + '" class="list-group-item list-group-item-action">';
                            html += '<div class="d-flex w-100 justify-content-between">';
                            html += '<h6 class="mb-1">' + book.title + '</h6>';
                            html += '</div>';
                            html += '<small class="text-muted">' + book.author + '</small>';
                            html += '</a>';
                        });
                        searchResults.innerHTML = html;
                        searchResults.style.display = 'block';
                    } else {
                        searchResults.style.display = 'none';
                    }
                });
        }, 300);
    });
    
    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });
    </script>
</body>
</html>