<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Food Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
    require_once 'php/inventory.php';
    require_once 'php/sharing.php';
    
    $user_id = $_SESSION['user_id'];
    $user_info = get_user_info($user_id, $conn);
    $inventory_result = get_user_inventory($user_id, $conn);
    $expired_count = get_expired_items_count($user_id, $conn);
    $expiring_soon = get_expiring_soon_items($user_id, $conn);
    $shared_items = get_user_shared_items($user_id, $conn);
    $user_requests = get_user_requests($user_id, $conn);
    $user_item_requests = get_user_item_requests($user_id, $conn);
    $available_shared = get_available_shared_items($conn, $user_id);
    ?>

    <header>
        <div class="navbar">
            <div>
                <h1>🥗 Food Management System</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="#inventory">My Inventory</a></li>
                    <li><a href="#sharing">Community Sharing</a></li>
                    <li><a href="#requests">Requests</a></li>
                </ul>
            </nav>
            <div class="user-info">
                <span>Welcome, <strong><?php echo htmlspecialchars($user_info['full_name']); ?></strong></span>
                <a href="php/auth.php?logout=1" class="logout-btn">Logout</a>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1>Dashboard</h1>
            <p>Manage your food inventory and community sharing</p>
            
            <div class="stats">
                <div class="stat-card">
                    <h3><?php echo $inventory_result->num_rows; ?></h3>
                    <p>Total Items</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $expired_count; ?></h3>
                    <p>Expired Items</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $shared_items->num_rows; ?></h3>
                    <p>Shared Items</p>
                </div>
                <div class="stat-card">
                    <h3><?php echo $user_requests->num_rows; ?></h3>
                    <p>Pending Requests</p>
                </div>
            </div>
        </div>

        <!-- Alerts Section -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <!-- Expiring Soon Alert -->
        <?php if ($expiring_soon->num_rows > 0): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Items Expiring Soon!</strong> You have <?php echo $expiring_soon->num_rows; ?> item(s) expiring within 7 days.
                <ul style="margin-top: 0.5rem; margin-bottom: 0;">
                    <?php while ($item = $expiring_soon->fetch_assoc()): ?>
                        <li><?php echo htmlspecialchars($item['item_name']); ?> - Expires on <?php echo $item['expiration_date']; ?></li>
                    <?php endwhile; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Main Content Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('inventoryTab')">📦 My Inventory</button>
            <button class="tab-btn" onclick="switchTab('sharingTab')">🤝 Community Sharing</button>
            <button class="tab-btn" onclick="switchTab('browsingTab')">🔍 Browse Shared Items</button>
            <button class="tab-btn" onclick="switchTab('requestsTab')">📬 My Requests</button>
        </div>

        <!-- Inventory Tab -->
        <div id="inventoryTab" class="tab-content active">
            <div class="card">
                <div class="card-header">
                    <h2>My Food Inventory</h2>
                    <p style="margin: 0; color: var(--light-text);">Manage your food items and track expiration dates</p>
                </div>
                <div class="card-body">
                    <button class="btn btn-primary" onclick="openModal('addItemModal')">➕ Add New Item</button>
                    <input type="text" id="inventorySearch" placeholder="Search inventory..." style="margin-left: 1rem; width: 250px;">
                </div>
            </div>

            <?php if ($inventory_result->num_rows > 0): ?>
                <div class="card">
                    <table id="inventoryTable">
                        <thead>
                            <tr>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Purchase Date</th>
                                <th>Expiration Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $inventory_result->data_seek(0);
                            while ($item = $inventory_result->fetch_assoc()):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                    <td><?php echo htmlspecialchars($item['category']); ?></td>
                                    <td><?php echo $item['quantity'] . ' ' . htmlspecialchars($item['unit']); ?></td>
                                    <td><?php echo $item['purchase_date']; ?></td>
                                    <td><?php echo $item['expiration_date']; ?></td>
                                    <td><?php 
                                        if ($item['expiration_date'] < date('Y-m-d')) {
                                            echo '<span class="badge badge-danger">Expired</span>';
                                        } else if ($item['expiration_date'] <= date('Y-m-d', strtotime('+7 days'))) {
                                            echo '<span class="badge badge-warning">Expiring Soon</span>';
                                        } else {
                                            echo '<span class="badge badge-success">Available</span>';
                                        }
                                    ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-secondary btn-sm" onclick="openUpdateModal(
                                                <?php echo $item['item_id']; ?>,
                                                '<?php echo addslashes($item['item_name']); ?>',
                                                '<?php echo $item['category']; ?>',
                                                <?php echo $item['quantity']; ?>,
                                                '<?php echo $item['unit']; ?>',
                                                '<?php echo $item['expiration_date']; ?>',
                                                '<?php echo addslashes($item['description'] ?? ''); ?>'
                                            )">✏️ Edit</button>
                                            <button class="btn btn-primary btn-sm" onclick="openShareModal(<?php echo $item['item_id']; ?>)">🤝 Share</button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirmDelete('<?php echo $item['item_name']; ?>');">
                                                <input type="hidden" name="action" value="delete_item">
                                                <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">🗑️ Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="empty-state">
                        <h3>No items in your inventory</h3>
                        <p>Start by adding your first food item</p>
                        <button class="btn btn-primary" onclick="openModal('addItemModal')">Add Item</button>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sharing Tab -->
        <div id="sharingTab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h2>Your Shared Items</h2>
                    <p style="margin: 0; color: var(--light-text);">Items you've listed for community sharing</p>
                </div>
            </div>

            <?php if ($shared_items->num_rows > 0): ?>
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Category</th>
                                <th>Available</th>
                                <th>Location</th>
                                <th>Contact</th>
                                <th>Created</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($share = $shared_items->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($share['item_name']); ?></td>
                                    <td><?php echo htmlspecialchars($share['category']); ?></td>
                                    <td><?php echo $share['available_quantity']; ?></td>
                                    <td><?php echo htmlspecialchars($share['location']); ?></td>
                                    <td><?php echo htmlspecialchars($share['contact_phone']); ?></td>
                                    <td><?php echo substr($share['created_at'], 0, 10); ?></td>
                                    <td>
                                        <?php echo $share['is_available'] ? 
                                            '<span class="badge badge-success">Available</span>' : 
                                            '<span class="badge badge-info">Unavailable</span>';
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="empty-state">
                        <h3>No shared items yet</h3>
                        <p>Share your surplus food with the community</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Browse Shared Items Tab -->
        <div id="browsingTab" class="tab-content">
            <div class="card">
                <div class="card-header">
                    <h2>Community Shared Items</h2>
                    <p style="margin: 0; color: var(--light-text);">Browse and request items shared by community members</p>
                </div>
                <div class="card-body">
                    <input type="text" id="browsingSearch" placeholder="Search shared items..." style="width: 100%; max-width: 400px;">
                </div>
            </div>

            <?php if ($available_shared->num_rows > 0): ?>
                <div class="grid grid-2">
                    <?php while ($share = $available_shared->fetch_assoc()): ?>
                        <div class="card">
                            <div class="card-header">
                                <h3><?php echo htmlspecialchars($share['title']); ?></h3>
                                <p style="margin: 0.5rem 0 0 0; color: var(--light-text);"><?php echo htmlspecialchars($share['item_name']); ?> - <?php echo htmlspecialchars($share['category']); ?></p>
                            </div>
                            <div class="card-body">
                                <p><strong>From:</strong> <?php echo htmlspecialchars($share['full_name']); ?> (<?php echo htmlspecialchars($share['city']); ?>)</p>
                                <p><strong>Available:</strong> <?php echo $share['available_quantity']; ?> units</p>
                                <p><strong>Location:</strong> <?php echo htmlspecialchars($share['location']); ?></p>
                                <p><strong>Expires:</strong> <?php echo $share['expiration_date']; ?></p>
                                <p><?php echo htmlspecialchars($share['description']); ?></p>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary" onclick="openRequestModal(<?php echo $share['sharing_id']; ?>, <?php echo $share['available_quantity']; ?>)">
                                    Request Item
                                </button>
                                <p style="margin: 0.5rem 0 0 0; color: var(--light-text); font-size: 0.9rem;">Contact: <?php echo htmlspecialchars($share['contact_phone']); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="empty-state">
                        <h3>No shared items available</h3>
                        <p>Check back later for community shared items</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Requests Tab -->
        <div id="requestsTab" class="tab-content">
            <div class="tabs" style="margin-bottom: 1rem;">
                <button class="tab-btn active" onclick="switchTab('myRequestsTab')">📤 My Requests</button>
                <button class="tab-btn" onclick="switchTab('receivedRequestsTab')">📥 Requests for My Items</button>
            </div>

            <!-- My Requests -->
            <div id="myRequestsTab" class="tab-content active">
                <div class="card">
                    <div class="card-header">
                        <h3>My Requests for Shared Items</h3>
                    </div>
                </div>

                <?php if ($user_item_requests->num_rows > 0): ?>
                    <div class="card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>From</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Requested</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($req = $user_item_requests->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($req['title']); ?></td>
                                        <td><?php echo htmlspecialchars($req['full_name']); ?></td>
                                        <td><?php echo $req['quantity_requested']; ?></td>
                                        <td>
                                            <?php
                                            $statusClass = [
                                                'pending' => 'badge-warning',
                                                'approved' => 'badge-success',
                                                'rejected' => 'badge-danger',
                                                'completed' => 'badge-info'
                                            ];
                                            $class = $statusClass[$req['status']] ?? 'badge-info';
                                            ?>
                                            <span class="badge <?php echo $class; ?>"><?php echo ucfirst($req['status']); ?></span>
                                        </td>
                                        <td><?php echo substr($req['requested_at'], 0, 10); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="empty-state">
                            <h3>No requests made yet</h3>
                            <p>Browse shared items and request what you need</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Received Requests -->
            <div id="receivedRequestsTab" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h3>Requests for Your Shared Items</h3>
                    </div>
                </div>

                <?php if ($user_requests->num_rows > 0): ?>
                    <div class="card">
                        <table>
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>From</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($req = $user_requests->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($req['title']); ?></td>
                                        <td><?php echo htmlspecialchars($req['full_name']); ?> <br><small><?php echo htmlspecialchars($req['email']); ?></small></td>
                                        <td><?php echo $req['quantity_requested']; ?></td>
                                        <td>
                                            <?php
                                            $statusClass = [
                                                'pending' => 'badge-warning',
                                                'approved' => 'badge-success',
                                                'rejected' => 'badge-danger',
                                                'completed' => 'badge-info'
                                            ];
                                            $class = $statusClass[$req['status']] ?? 'badge-info';
                                            ?>
                                            <span class="badge <?php echo $class; ?>"><?php echo ucfirst($req['status']); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($req['status'] === 'pending'): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="approve_request">
                                                    <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                                                    <button type="submit" class="btn btn-primary btn-sm">✓ Approve</button>
                                                </form>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="reject_request">
                                                    <input type="hidden" name="request_id" value="<?php echo $req['request_id']; ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">✗ Reject</button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: var(--light-text);">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="empty-state">
                            <h3>No requests received</h3>
                            <p>When others request your shared items, they'll appear here</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- MODALS -->

    <!-- Add Item Modal -->
    <div id="addItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add New Food Item</h2>
                <button class="close-btn" onclick="closeModal('addItemModal')">&times;</button>
            </div>
            <form method="POST" onsubmit="return validateAddItemForm()">
                <div class="form-group">
                    <label for="itemName">Item Name *</label>
                    <input type="text" id="itemName" name="item_name" required>
                </div>
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" required>
                        <option value="">-- Select Category --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="unit">Unit *</label>
                    <select id="unit" name="unit" required>
                        <option value="">-- Select Unit --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="purchaseDate">Purchase Date *</label>
                    <input type="date" id="purchaseDate" name="purchase_date" required>
                </div>
                <div class="form-group">
                    <label for="expirationDate">Expiration Date *</label>
                    <input type="date" id="expirationDate" name="expiration_date" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>
                <input type="hidden" name="action" value="add_item">
                <button type="submit" class="btn btn-primary btn-block">Add Item</button>
            </form>
        </div>
    </div>

    <!-- Update Item Modal -->
    <div id="updateItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Update Food Item</h2>
                <button class="close-btn" onclick="closeModal('updateItemModal')">&times;</button>
            </div>
            <form method="POST" onsubmit="return validateUpdateItemForm()">
                <input type="hidden" id="updateItemId" name="item_id">
                <div class="form-group">
                    <label for="updateItemName">Item Name *</label>
                    <input type="text" id="updateItemName" name="item_name" required>
                </div>
                <div class="form-group">
                    <label for="updateCategory">Category *</label>
                    <select id="updateCategory" name="category" required>
                        <option value="">-- Select Category --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="updateQuantity">Quantity *</label>
                    <input type="number" id="updateQuantity" name="quantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="updateUnit">Unit *</label>
                    <select id="updateUnit" name="unit" required>
                        <option value="">-- Select Unit --</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="updateExpirationDate">Expiration Date *</label>
                    <input type="date" id="updateExpirationDate" name="expiration_date" required>
                </div>
                <div class="form-group">
                    <label for="updateDescription">Description</label>
                    <textarea id="updateDescription" name="description"></textarea>
                </div>
                <input type="hidden" name="action" value="update_item">
                <button type="submit" class="btn btn-primary btn-block">Update Item</button>
            </form>
        </div>
    </div>

    <!-- Share Item Modal -->
    <div id="shareItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Share Item with Community</h2>
                <button class="close-btn" onclick="closeModal('shareItemModal')">&times;</button>
            </div>
            <form method="POST" onsubmit="return validateShareForm()">
                <input type="hidden" id="shareItemId" name="item_id">
                <div class="form-group">
                    <label for="shareTitle">Title *</label>
                    <input type="text" id="shareTitle" name="title" placeholder="e.g., Fresh Tomatoes" required>
                </div>
                <div class="form-group">
                    <label for="shareDescription">Description *</label>
                    <textarea id="shareDescription" name="description" placeholder="Describe the item, condition, etc." required></textarea>
                </div>
                <div class="form-group">
                    <label for="availableQuantity">Available Quantity *</label>
                    <input type="number" id="availableQuantity" name="available_quantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="shareLocation">Location *</label>
                    <input type="text" id="shareLocation" name="location" placeholder="e.g., Downtown Market, Apt 5B" required>
                </div>
                <div class="form-group">
                    <label for="shareContactPhone">Contact Phone *</label>
                    <input type="tel" id="shareContactPhone" name="contact_phone" required>
                </div>
                <input type="hidden" name="action" value="share_item">
                <button type="submit" class="btn btn-primary btn-block">Share Item</button>
            </form>
        </div>
    </div>

    <!-- Request Item Modal -->
    <div id="requestItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Request Shared Item</h2>
                <button class="close-btn" onclick="closeModal('requestItemModal')">&times;</button>
            </div>
            <form method="POST" onsubmit="return document.getElementById('requestQuantity').value > 0">
                <input type="hidden" id="requestSharingId" name="sharing_id">
                <div class="form-group">
                    <label for="requestQuantity">Quantity Requested *</label>
                    <input type="number" id="requestQuantity" name="quantity_requested" min="1" max="1" required>
                </div>
                <input type="hidden" name="action" value="request_item">
                <button type="submit" class="btn btn-primary btn-block">Submit Request</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Food Management System - University of Liberal Arts Bangladesh | CSE 3120 Web Programming</p>
    </footer>

    <script src="js/script.js"></script>
    <script>
        // Filter inventory table
        filterTable('inventorySearch', 'inventoryTable');
    </script>
</body>
</html>
