<?php
include 'db.php';

// Fetch data from database
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM customer")->fetchColumn();
$totalServices = $pdo->query("SELECT COUNT(*) FROM service")->fetchColumn();
$totalStaff = $pdo->query("SELECT COUNT(*) FROM staff")->fetchColumn();
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointment")->fetchColumn();
$totalPayments = $pdo->query("SELECT COUNT(*) FROM payment")->fetchColumn();
$totalReviews = $pdo->query("SELECT COUNT(*) FROM review")->fetchColumn();

// Fetch data for each section
$customers = $pdo->query("SELECT * FROM customer")->fetchAll(PDO::FETCH_ASSOC);
$services = $pdo->query("SELECT * FROM service")->fetchAll(PDO::FETCH_ASSOC);
$staff = $pdo->query("SELECT * FROM staff")->fetchAll(PDO::FETCH_ASSOC);
$appointments = $pdo->query("SELECT * FROM appointment")->fetchAll(PDO::FETCH_ASSOC);
$payments = $pdo->query("SELECT * FROM payment")->fetchAll(PDO::FETCH_ASSOC);
$reviews = $pdo->query("SELECT * FROM review")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Module - Beauty Parlor</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="icon" href="fav.jpg" type="image/x-icon">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #FF6F61; /* Soft Coral */
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .container {
            margin-top: 20px;
        }
        .card {
            margin-bottom: 20px;
        }
        footer {
            background-color: #FF6F61; /* Soft Coral */
            color: white;
            text-align: center;
            padding: 15px 0;
            position: relative;
            bottom: 0;
            width: 100%;
        }
        .dashboard-card {
            background-color: #ffffff;
            border-radius: 5px;
            padding: 20px;
            margin: 10px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="#">Beauty Parlor Admin</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="#customers">Customers</a></li>
                <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#staff">Staff</a></li>
                <li class="nav-item"><a class="nav-link" href="#appointments">Appointments</a></li>
                <li class="nav-item"><a class="nav-link" href="#payments">Payments</a></li>
                <li class="nav-item"><a class="nav-link" href="#reviews">Reviews</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-card">
            <h5>Current Status</h5>
            <div class="row">
                <div class="col-md-4"><h6>Total Customers</h6><p id="totalCustomers"><?= $totalCustomers ?></p></div>
                <div class="col-md-4"><h6>Total Services</h6><p id="totalServices"><?= $totalServices ?></p></div>
                <div class="col-md-4"><h6>Total Staff</h6><p id="totalStaff"><?= $totalStaff ?></p></div>
            </div>
            <div class="row">
                <div class="col-md-4"><h6>Total Appointments</h6><p id="totalAppointments"><?= $totalAppointments ?></p></div>
                <div class="col-md-4"><h6>Total Payments</h6><p id="totalPayments"><?= $totalPayments ?></p></div>
                <div class="col-md-4"><h6>Total Reviews</h6><p id="totalReviews"><?= $totalReviews ?></p></div>
            </div>
        </div>

        <!-- Customers Section -->
        <div id="customers" class="card">
            <div class="card-header"><h5>Customers</h5></div>
            <div class="card-body">
               <!-- <button class="btn btn-primary" onclick="openModal('addCustomer')">Add Customer</button>-->
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                           
                            <th>Registration Date</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable">
                        <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= htmlspecialchars($customer['user_id']) ?></td>
                            <td><?= htmlspecialchars($customer['first_name']) ?></td>
                            <td><?= htmlspecialchars($customer['last_name']) ?></td>
                            <td><?= htmlspecialchars($customer['phone_number']) ?></td>
                            <td><?= htmlspecialchars($customer['email']) ?></td>
                           
                            <td><?= htmlspecialchars($customer['registration_date']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Services Section -->
        <div id="services" class="card">
            <div class="card-header"><h5>Services</h5></div>
            <div class="card-body">
               <!-- <button class="btn btn-primary" onclick="openModal('addService')">Add Service</button>-->
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Duration (min)</th>
                        </tr>
                    </thead>
                    <tbody id="serviceTable">
                        <?php foreach ($services as $service): ?>
                        <tr>
                            <td><?= htmlspecialchars($service['service_id']) ?></td>
                            <td><?= htmlspecialchars($service['service_name']) ?></td>
                            <td><?= htmlspecialchars($service['description']) ?></td>
                            <td><?= htmlspecialchars($service['price']) ?></td>
                            <td><?= htmlspecialchars($service['duration_minutes']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Staff Section -->
        <div id="staff" class="card">
            <div class="card-header"><h5>Staff</h5></div>
            <div class="card-body">
              <button class="btn btn-primary" onclick="openModal('addStaff')">Add Staff</button>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Position</th>
                            <th>Phone Number</th>
                            <th>Email</th>
                            <th>Hire Date</th>
                        </tr>
                    </thead>
                    <tbody id="staffTable">
                        <?php foreach ($staff as $staffMember): ?>
                        <tr>
                            <td><?= htmlspecialchars($staffMember['staff_id']) ?></td>
                            <td><?= htmlspecialchars($staffMember['first_name']) ?></td>
                            <td><?= htmlspecialchars($staffMember['last_name']) ?></td>
                            <td><?= htmlspecialchars($staffMember['position']) ?></td>
                            <td><?= htmlspecialchars($staffMember['phone_number']) ?></td>
                            <td><?= htmlspecialchars($staffMember['email']) ?></td>
                            <td><?= htmlspecialchars($staffMember['hire_date']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>


        <!-- Appointments Section -->
        <div id="appointments" class="card">
            <div class="card-header"><h5>Appointments</h5></div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer ID</th>
                            <th>Staff ID</th>
                            <th>Service ID</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="appointmentTable">
                        <?php foreach ($appointments as $appointment): ?>
                        <tr>
                            <td><?= htmlspecialchars($appointment['appointment_id']) ?></td>
                            <td><?= htmlspecialchars($appointment['user_id']) ?></td>
                            <td><?= htmlspecialchars($appointment['staff_id']) ?></td>
                            <td><?= htmlspecialchars($appointment['service_id']) ?></td>
                            <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                            <td><?= htmlspecialchars($appointment['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Payments Section -->
        <div id="payments" class="card">
            <div class="card-header"><h5>Payments</h5></div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Appointment ID</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="paymentTable">
                        <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= htmlspecialchars($payment['payment_id']) ?></td>
                            <td><?= htmlspecialchars($payment['appointment_id']) ?></td>
                            <td><?= htmlspecialchars($payment['payment_date']) ?></td>
                            <td><?= htmlspecialchars($payment['amount']) ?></td>
                            <td><?= htmlspecialchars($payment['payment_method']) ?></td>
                            <td><?= htmlspecialchars($payment['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reviews Section -->
        <div id="reviews" class="card">
            <div class="card-header"><h5>Reviews</h5></div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer ID</th>
                            <th>Service ID</th>
                            <th>Rating</th>
                            <th>Comments</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody id="reviewTable">
                        <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?= htmlspecialchars($review['review_id']) ?></td>
                            <td><?= htmlspecialchars($review['user_id']) ?></td>
                            <td><?= htmlspecialchars($review['service_id']) ?></td>
                            <td><?= htmlspecialchars($review['rating']) ?></td>
                            <td><?= htmlspecialchars($review['comments']) ?></td>
                            <td><?= htmlspecialchars($review['review_date']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modals for Adding Data -->
    <div id="modalContainer"></div>

    <script>
        function openModal(type) {
            let modalContent = '';
            switch(type) {
                case 'addCustomer':
                    modalContent = `
                    <div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Customer</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="customerForm" action="add_customer.php" method="post">
                                        <div class="form-group">
                                            <label for="firstName">First Name</label>
                                            <input type="text" class="form-control" name="firstName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="lastName">Last Name</label>
                                            <input type="text" class="form-control" name="lastName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="phoneNumber">Phone Number</label>
                                            <input type="text" class="form-control" name="phoneNumber" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input type="email" class="form-control" name="email" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <input type="text" class="form-control" name="address" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="registrationDate">Registration Date</label>
                                            <input type="date" class="form-control" name="registrationDate" required>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" form="customerForm">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                    break;
                case 'addService':
                    modalContent = `
                    <div class="modal fade" id="serviceModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Service</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="serviceForm" action="add_service.php" method="post">
                                        <div class="form-group">
                                            <label for="serviceName">Service Name</label>
                                            <input type="text" class="form-control" name="serviceName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="serviceDescription">Description</label>
                                            <textarea class="form-control" name="serviceDescription" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="servicePrice">Price</label>
                                            <input type="number" class="form-control" name="servicePrice" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="serviceDuration">Duration (min)</label>
                                            <input type="number" class="form-control" name="serviceDuration" required>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" form="serviceForm">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                    break;
                case 'addStaff':
                    modalContent = `
                    <div class="modal fade" id="staffModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Staff</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="staffForm" action="add_staff.php" method="post">
                                        <div class="form-group">
                                            <label for="staffFirstName">First Name</label>
                                            <input type="text" class="form-control" name="staffFirstName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="staffLastName">Last Name</label>
                                            <input type="text" class="form-control" name="staffLastName" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="staffPosition">Position</label>
                                            <input type="text" class="form-control" name="staffPosition" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="staffPhoneNumber">Phone Number</label>
                                            <input type="text" class="form-control" name="staffPhoneNumber" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="staffEmail">Email</label>
                                            <input type="email" class="form-control" name="staffEmail" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="hireDate">Hire Date</label>
                                            <input type="date" class="form-control" name="hireDate" required>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" form="staffForm">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>`;
                    break;
            }
            document.getElementById('modalContainer').innerHTML = modalContent;
            $(`#${type === 'addCustomer' ? 'customerModal' : type === 'addService' ? 'serviceModal' : 'staffModal'}`).modal('show');
        }

        // Initial Dashboard Update
        document.addEventListener('DOMContentLoaded', function() {
            // Update counts with actual values from PHP if needed
            // You can use Ajax to dynamically fetch these if you prefer
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <footer>
        <p>&copy; 2024 Beauty Parlor. All Rights Reserved.</p>
    </footer>
</body>
</html>
