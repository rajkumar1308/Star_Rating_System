
CREATE DATABASE rating_system;
USE rating_system;


CREATE TABLE businesses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ratings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    rating DECIMAL(2,1) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (business_id)
    REFERENCES businesses(id)
    ON DELETE CASCADE
);


INSERT INTO businesses(name,address,phone,email)
VALUES
(
    'ABC Restaurant',
    'Pune Maharashtra',
    '9876543210',
    'abc@gmail.com'
),
(
    'XYZ Cafe',
    'Mumbai Maharashtra',
    '9988776655',
    'xyz@gmail.com'
);

INSERT INTO ratings(business_id,name,email,phone,rating)
VALUES
(
    1,
    'Raj',
    'raj@gmail.com',
    '9999999999',
    4.5
),
(
    1,
    'Amit',
    'amit@gmail.com',
    '8888888888',
    5
),
(
    2,
    'Rohit',
    'rohit@gmail.com',
    '7777777777',
    3.5
);