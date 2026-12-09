CREATE DATABASE IF NOT EXISTS customers;
USE customers;

CREATE TABLE IF NOT EXISTS donors (
  id int AUTO_INCREMENT primary key,
  fname varchar(255) NOT NULL,
  lname varchar(255) NOT NULL,
  mobileno BIGINT UNIQUE,
  city varchar(255) NOT NULL,
  bfrom date,
  bto date,
  dob date,
  bloodgroup varchar(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  username varchar(80) NOT NULL,
  name varchar(80) NOT NULL,
  password varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

CREATE TABLE IF NOT EXISTS admin (
  username varchar(80) NOT NULL,
  name varchar(80) NOT NULL,
  password varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Sample donors
INSERT INTO donors (fname, lname, mobileno, city, bfrom, bto, dob, bloodgroup) VALUES
('Satish', 'Reddy', '7989919097', 'Mumbai', '2024-01-01', '2024-12-31', '1995-09-30', 'O_Positive'),
('Srikanth', 'Koraveni', '9000736060', 'Pune', '2024-01-01', '2024-12-28', '1998-05-22', 'O_Positive'),
('Kranthi', 'Khaitha', '9876789871', 'Bangalore', '2024-01-01', '2024-11-08', '1996-07-02', 'B_Positive'),
('Zaheer', 'Khan', '7788678987', 'Chennai', '2024-01-01', '2024-12-19', '1998-11-11', 'A_Positive');

-- Admin user
INSERT INTO admin (username, name, password) VALUES ('admin', 'admin', '12345');

-- App user
INSERT INTO users (username, name, password) VALUES ('satish', 'Satish Reddy', '12345');
