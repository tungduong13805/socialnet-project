CREATE DATABASE socialnet;

USE socialnet;

CREATE TABLE account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    fullname VARCHAR(100),
    password VARCHAR(100),
    description TEXT
);