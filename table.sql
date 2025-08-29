-- Table to store Customer details
CREATE TABLE Customer (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone_number VARCHAR(15),
    email VARCHAR(100),
    address VARCHAR(255),
    registration_date DATE
);

-- Table to store Service details offered by the beauty parlour
CREATE TABLE Service (
    service_id INT PRIMARY KEY AUTO_INCREMENT,
    service_name VARCHAR(100),
    description TEXT,
    price DECIMAL(10, 2),
    duration_minutes INT
);

-- Table to store Staff details
CREATE TABLE Staff (
    staff_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    position VARCHAR(100),
    phone_number VARCHAR(15),
    email VARCHAR(100),
    hire_date DATE,
    salary DECIMAL(10, 2)
);

-- Table to store Appointments between Customers and Staff
CREATE TABLE Appointment (
    appointment_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    staff_id INT,
    service_id INT,
    appointment_date DATETIME,
    status VARCHAR(50), -- e.g., 'Scheduled', 'Completed', 'Cancelled'
    FOREIGN KEY (user_id) REFERENCES Customer(user_id),
    FOREIGN KEY (staff_id) REFERENCES Staff(staff_id),
    FOREIGN KEY (service_id) REFERENCES Service(service_id)
);


-- Table to store Payment details for appointments
CREATE TABLE Payment (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    appointment_id INT,
    user_id int,
    payment_date DATE,
    amount DECIMAL(10, 2),
    payment_method VARCHAR(50), -- e.g., 'Credit Card', 'Cash'
    status VARCHAR(50), -- e.g., 'Paid', 'Pending'
    FOREIGN KEY (appointment_id) REFERENCES Appointment(appointment_id),
    FOREIGN KEY (user_id) REFERENCES Customer(user_id),
);

-- Table to store Customer Reviews
CREATE TABLE Review (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    service_id INT,
    rating INT, -- Rating scale from 1 to 5
    comments TEXT,
    review_date DATE DEFAULT CURRENT_DATE,
    FOREIGN KEY (user_id) REFERENCES Customer(user_id),
    FOREIGN KEY (service_id) REFERENCES Service(service_id)
);
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Store hashed passwords
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,foreign key(email) REFERENCES customer(user_id);
);


INSERT INTO Customer (first_name, last_name, phone_number, email, address, registration_date)
VALUES
    ('Alice', 'Wonderland', '123-456-7890', 'alice@example.com', '123 Wonderland Ave', '2023-01-01'),
    ('Bob', 'Builder', '987-654-3210', 'bob@example.com', '456 Builder St', '2023-02-05'),
    ('Charlie', 'Brown', '555-1212', 'charlie@example.com', '789 Brown Ln', '2023-03-10');

INSERT INTO Service (service_name, description, price, duration_minutes)
VALUES
    ('Haircut', 'Basic haircut with styling', 35.00, 30),
    ('Coloring', 'Hair coloring service', 75.00, 120),
    ('Manicure', 'Nail trimming, shaping, and polishing', 20.00, 45);

INSERT INTO Staff (first_name, last_name, position, phone_number, email, hire_date, salary)
VALUES
    ('Eve', 'Gardner', 'Stylist', '111-222-3333', 'eve@example.com', '2022-05-15', 45000.00),
    ('Frank', 'Sinatra', 'Manager', '444-555-6666', 'frank@example.com', '2021-08-01', 60000.00),
    ('Grace', 'Kelly', 'Receptionist', '777-888-9999', 'grace@example.com', '2023-04-20', 30000.00);

-- INSERT INTO Appointment (user_id, staff_id, service_id, appointment_date, status)
-- VALUES
--     (1, 1, 1, '2023-04-10 10:00:00', 'Completed'),
--     (2, 1, 2, '2023-05-15 14:00:00', 'Scheduled'),
--     (3, 2, 3, '2023-06-20 16:30:00', 'Cancelled');

-- INSERT INTO Payment (appointment_id, payment_date, amount, payment_method, status)
-- VALUES
--     (1, '2023-04-10', 35.00, 'Credit Card', 'Paid'),
--     (2, '2023-05-20', 75.00, 'Cash', 'Pending');

-- INSERT INTO Review (customer_id, service_id, rating, comments, review_date)
-- VALUES
--     (1, 1, 4, 'Great haircut, but a bit too short.', '2023-04-12'),
--     (2, 2, 5, 'Loved the color job! Highly recommend.', '2023-05-17');


/*
mysql> select * from Customer;
+-------------+------------+------------+--------------+---------------------+--------------------+-------------------+
| customer_id | first_name | last_name  | phone_number | email               | address            | registration_date |
+-------------+------------+------------+--------------+---------------------+--------------------+-------------------+
|           1 | Alice      | Wonderland | 123-456-7890 | alice@example.com   | 123 Wonderland Ave | 2023-01-01        |
|           2 | Bob        | Builder    | 987-654-3210 | bob@example.com     | 456 Builder St     | 2023-02-05        |
|           3 | Charlie    | Brown      | 555-1212     | charlie@example.com | 789 Brown Ln       | 2023-03-10        |
+-------------+------------+------------+--------------+---------------------+--------------------+-------------------+
3 rows in set (0.02 sec)

mysql> select * from Service;
+------------+--------------+---------------------------------------+-------+------------------+
| service_id | service_name | description                           | price | duration_minutes |
+------------+--------------+---------------------------------------+-------+------------------+
|          1 | Haircut      | Basic haircut with styling            | 35.00 |               30 |
|          2 | Coloring     | Hair coloring service                 | 75.00 |              120 |
|          3 | Manicure     | Nail trimming, shaping, and polishing | 20.00 |               45 |
+------------+--------------+---------------------------------------+-------+------------------+
3 rows in set (0.00 sec)

mysql> select * from Staff;
+----------+------------+-----------+--------------+--------------+-------------------+------------+----------+
| staff_id | first_name | last_name | position     | phone_number | email             | hire_date  | salary   |
+----------+------------+-----------+--------------+--------------+-------------------+------------+----------+
|        1 | Eve        | Gardner   | Stylist      | 111-222-3333 | eve@example.com   | 2022-05-15 | 45000.00 |
|        2 | Frank      | Sinatra   | Manager      | 444-555-6666 | frank@example.com | 2021-08-01 | 60000.00 |
|        3 | Grace      | Kelly     | Receptionist | 777-888-9999 | grace@example.com | 2023-04-20 | 30000.00 |
+----------+------------+-----------+--------------+--------------+-------------------+------------+----------+
3 rows in set (0.00 sec)

mysql> select * from Appointment;
+----------------+-------------+----------+------------+---------------------+-----------+
| appointment_id | customer_id | staff_id | service_id | appointment_date    | status    |
+----------------+-------------+----------+------------+---------------------+-----------+
|              1 |           1 |        1 |          1 | 2023-04-10 10:00:00 | Completed |
|              2 |           2 |        1 |          2 | 2023-05-15 14:00:00 | Scheduled |
|              3 |           3 |        2 |          3 | 2023-06-20 16:30:00 | Cancelled |
+----------------+-------------+----------+------------+---------------------+-----------+
3 rows in set (0.00 sec)

mysql> select * from Payment;
+------------+----------------+--------------+--------+----------------+---------+
| payment_id | appointment_id | payment_date | amount | payment_method | status  |
+------------+----------------+--------------+--------+----------------+---------+
|          1 |              1 | 2023-04-10   |  35.00 | Credit Card    | Paid    |
|          2 |              2 | 2023-05-20   |  75.00 | Cash           | Pending |
+------------+----------------+--------------+--------+----------------+---------+
2 rows in set (0.00 sec)

mysql> select * from Review;
+-----------+-------------+------------+--------+----------------------------------------+-------------+
| review_id | customer_id | service_id | rating | comments                               | review_date |
+-----------+-------------+------------+--------+----------------------------------------+-------------+
|         1 |           1 |          1 |      4 | Great haircut, but a bit too short.    | 2023-04-12  |
|         2 |           2 |          2 |      5 | Loved the color job! Highly recommend. | 2023-05-17  |
+-----------+-------------+------------+--------+----------------------------------------+-------------+
2 rows in set (0.00 sec)


*/