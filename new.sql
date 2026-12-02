CREATE TABLE Customer (
    cust_id INT PRIMARY KEY,
    cust_name VARCHAR(255),
    ph_no VARCHAR(15),
    cust_type VARCHAR(50)
);
CREATE TABLE Items (
    item_id INT PRIMARY KEY,
    item_description VARCHAR(255),
    item_quantity INT,
    item_cost DECIMAL(10, 2)
);
CREATE TABLE Orders (
    order_id INT PRIMARY KEY,
    customer_id INT,
    table_no INT,
    item_id INT,
    FOREIGN KEY (customer_id) REFERENCES Customer(cust_id),
    FOREIGN KEY (item_id) REFERENCES Items(item_id)
);
SHOW TABLES;