<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoboVet Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <h3><i class="fas fa-paw"></i> MoboVet</h3>
                <a href="#dashboard" class="nav-link active" data-section="dashboard">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="#messages" class="nav-link" data-section="messages">
                    <i class="fas fa-inbox"></i> Messages 
                    <span class="notification-badge">3</span>
                </a>
                <a href="#pets" class="nav-link" data-section="pets">
                    <i class="fas fa-dog"></i> Pets
                </a>
                <a href="#products" class="nav-link" data-section="products">
                    <i class="fas fa-shopping-cart"></i> Products
                </a>
                <a href="#appointments" class="nav-link" data-section="appointments">
                    <i class="fas fa-calendar-alt"></i> Appointments
                </a>
                <a href="#veterinarians" class="nav-link" data-section="veterinarians">
                    <i class="fas fa-user-md"></i> Veterinarians
                </a>
                <a href="#analytics" class="nav-link" data-section="analytics">
                    <i class="fas fa-chart-line"></i> Analytics
                </a>
                <a href="#settings" class="nav-link" data-section="settings">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <div class="sidebar-footer">
                    <a href="../index.php" class="nav-link">
                        <i class="fas fa-arrow-left"></i> Back to Website
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 offset-md-2">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg mb-4">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" id="sidebarToggle">
                            <i class="fas fa-bars"></i>
                        </button>
                        <span class="navbar-brand" id="currentSection">Dashboard</span>
                        <div class="search-box ms-auto me-3">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" placeholder="Search..." id="searchInput">
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-link dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle fa-lg"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Dashboard Section -->
                <div id="dashboard" class="content-section active">
                    <!-- Dashboard Cards -->
                    <div class="row g-4">
                        <div class="col-md-3">
                            <div class="card text-center stat-card">
                                <div class="card-body">
                                    <i class="fas fa-inbox"></i>
                                    <h4 id="msgCount">12</h4>
                                    <p>New Messages</p>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-primary" style="width: 75%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-center stat-card">
                                <div class="card-body">
                                    <i class="fas fa-dog"></i>
                                    <h4>28</h4>
                                    <p>Registered Pets</p>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-success" style="width: 65%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-center stat-card">
                                <div class="card-body">
                                    <i class="fas fa-calendar-check"></i>
                                    <h4>15</h4>
                                    <p>Appointments Today</p>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-warning" style="width: 45%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card text-center stat-card">
                                <div class="card-body">
                                    <i class="fas fa-shopping-cart"></i>
                                    <h4>42</h4>
                                    <p>Products Sold</p>
                                    <div class="progress" style="height: 5px;">
                                        <div class="progress-bar bg-info" style="width: 85%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Monthly Statistics</h5>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-outline-secondary">Week</button>
                                        <button class="btn btn-sm btn-primary">Month</button>
                                        <button class="btn btn-sm btn-outline-secondary">Year</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="statisticsChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Pet Categories</h5>
                                </div>
                                <div class="card-body">
                                    <div class="chart-container">
                                        <canvas id="petCategoriesChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Messages Table -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Recent Messages</h5>
                                    <button class="btn btn-primary btn-sm">View All</button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Subject</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="messagesTable">
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="https://ui-avatars.com/api/?name=Ali+Khan" class="rounded-circle me-2" width="30">
                                                            Ali Khan
                                                        </div>
                                                    </td>
                                                    <td>ali@example.com</td>
                                                    <td>Need appointment for my cat</td>
                                                    <td><span class="badge bg-warning status-badge">Pending</span></td>
                                                    <td>2025-10-01</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-link text-primary"><i class="fas fa-reply"></i></button>
                                                        <button class="btn btn-sm btn-link text-danger"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="https://ui-avatars.com/api/?name=Sara+Malik" class="rounded-circle me-2" width="30">
                                                            Sara Malik
                                                        </div>
                                                    </td>
                                                    <td>sara@example.com</td>
                                                    <td>Looking for pet food</td>
                                                    <td><span class="badge bg-success status-badge">Responded</span></td>
                                                    <td>2025-09-30</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-link text-primary"><i class="fas fa-reply"></i></button>
                                                        <button class="btn btn-sm btn-link text-danger"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="https://ui-avatars.com/api/?name=John+Doe" class="rounded-circle me-2" width="30">
                                                            John Doe
                                                        </div>
                                                    </td>
                                                    <td>john@example.com</td>
                                                    <td>Vaccination schedule query</td>
                                                    <td><span class="badge bg-info status-badge">New</span></td>
                                                    <td>2025-09-30</td>
                                                    <td>
                                                        <button class="btn btn-sm btn-link text-primary"><i class="fas fa-reply"></i></button>
                                                        <button class="btn btn-sm btn-link text-danger"><i class="fas fa-trash"></i></button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages Section -->
                <div id="messages" class="content-section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">All Messages</h5>
                                    <div class="d-flex gap-2">
                                        <select class="form-select form-select-sm" style="width: auto;">
                                            <option>All Status</option>
                                            <option>New</option>
                                            <option>Pending</option>
                                            <option>Responded</option>
                                        </select>
                                        <button class="btn btn-primary btn-sm">Mark All Read</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <input type="checkbox" class="form-check-input">
                                                    </th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Subject</th>
                                                    <th>Message</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Messages will be loaded here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pets Section -->
                <div id="pets" class="content-section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Pet Management</h5>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPetModal">
                                        <i class="fas fa-plus"></i> Add New Pet
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Pet Name</th>
                                                    <th>Owner</th>
                                                    <th>Species</th>
                                                    <th>Breed</th>
                                                    <th>Age</th>
                                                    <th>Last Visit</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Pets will be loaded here -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Section -->
                <div id="products" class="content-section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Product Management</h5>
                                    <button class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Add Product
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <!-- Product cards will be loaded here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appointments Section -->
                <div id="appointments" class="content-section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Appointment Management</h5>
                                    <div class="d-flex gap-2">
                                        <input type="date" class="form-control form-control-sm" style="width: auto;">
                                        <button class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> New Appointment
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="appointmentCalendar">
                                        <!-- Calendar or list view will be here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other sections (veterinarians, analytics, settings) can be added similarly -->
                <div id="veterinarians" class="content-section">
                    <h2>Veterinarians Management</h2>
                    <p>Manage veterinarian profiles and schedules.</p>
                </div>

                <div id="analytics" class="content-section">
                    <h2>Analytics & Reports</h2>
                    <p>View detailed analytics and generate reports.</p>
                </div>

                <div id="settings" class="content-section">
                    <h2>System Settings</h2>
                    <p>Configure system settings and preferences.</p>
                </div>

            </div> <!-- main col end -->
        </div> <!-- row end -->
    </div> <!-- container end -->

    <!-- Required Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/admin-script.js"></script>
</body>
</html>