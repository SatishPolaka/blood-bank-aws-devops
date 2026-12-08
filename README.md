# Blood Bank Management System on AWS

A PHP-based Blood Bank Management System deployed on AWS using an Ubuntu
EC2 instance and Amazon RDS for MySQL. This project was completed as a
hands-on AWS and DevOps learning exercise, following the application
deployment workflow and then exploring high availability, load
balancing, CI/CD, and monitoring.

> **Project scope:** The PHP application was deployed and connected
> successfully to Amazon RDS. Auto Scaling and Application Load Balancer
> resources were also created and tested, but the ALB target-health and
> connectivity issues were still being troubleshot. Jenkins CI/CD and
> CloudWatch log shipping are documented as planned extensions, not as
> completed implementations.

------------------------------------------------------------------------

## Table of Contents

-   [Architecture](#architecture)
-   [AWS Resources](#aws-resources)
-   [Technologies Used](#technologies-used)
-   [Implementation Steps](#implementation-steps)
-   [Database Setup](#database-setup)
-   [Application Configuration](#application-configuration)
-   [Git Commands](#git-commands)
-   [Jenkins CI/CD - Planned
    Extension](#jenkins-cicd---planned-extension)
-   [CloudWatch Logs - Planned
    Extension](#cloudwatch-logs---planned-extension)
-   [Troubleshooting Notes](#troubleshooting-notes)
-   [Security Notes](#security-notes)
-   [Cleanup](#cleanup)

------------------------------------------------------------------------

## Architecture

### Application deployment architecture

``` text
                         Internet
                            |
                      HTTP : 80
                            |
                    Ubuntu EC2 Instance
                    Apache + PHP
                            |
                       TCP : 3306
                            |
                   Amazon RDS for MySQL
                    customers database
```

### AWS network design used in the exercise

-   Region: **US East (N. Virginia) -- `us-east-1`**
-   VPC: `Bank-VPC`
-   VPC CIDR: `10.0.0.0/22`
-   Internet Gateway: `Bank-IGW`
-   NAT Gateway: `Bank-NAT-Gateway`
-   Public and private route tables
-   Two public subnets and three private subnets across three
    Availability Zones
-   RDS deployed in private subnets through a DB subnet group

The original application was first tested on a public EC2 instance. The
intended next stage was to run application instances in private subnets
behind an internet-facing Application Load Balancer.

------------------------------------------------------------------------

## AWS Resources

  -----------------------------------------------------------------------
  Resource                            Name used
  ----------------------------------- -----------------------------------
  VPC                                 `Bank-VPC`

  Internet Gateway                    `Bank-IGW`

  NAT Gateway                         `Bank-NAT-Gateway`

  Public route table                  `Bank-Public-RT`

  Private route table                 `Bank-Private-RT`

  Security group                      `Bank-SG`

  Original EC2 instance               `Bank-Application-Server`

  RDS database identifier             `mysldb`

  RDS database name                   `customers`

  DB subnet group                     `Bank-DB-Subnet-Group`

  AMI                                 `Bank-App-AMI`

  Launch template                     `Bank-App-Launch-Template`

  Auto Scaling Group                  `Bank-App-ASG`

  Application Load Balancer           `Bank-App-ASG-1` (name shown in the
                                      console during the exercise)
  -----------------------------------------------------------------------

Resource names may differ if they were changed or recreated.

### Subnet layout

  Subnet                    CIDR              Availability Zone   Role
  ------------------------- ----------------- ------------------- ---------
  `Bank-public-subnet-2`    `10.0.0.0/25`     `us-east-1a`        Public
  `Bank-public-subnet-1`    `10.0.0.128/25`   `us-east-1b`        Public
  `Bank-private-subnet-1`   `10.0.1.0/25`     `us-east-1a`        Private
  `Bank-private-subnet-2`   `10.0.1.128/25`   `us-east-1b`        Private
  `Bank-private-subnet-3`   `10.0.2.0/24`     `us-east-1c`        Private

------------------------------------------------------------------------

## Technologies Used

-   **AWS:** VPC, EC2, EBS, AMI, Auto Scaling, Application Load
    Balancer, RDS, NAT Gateway, Internet Gateway, CloudWatch
-   **Operating system:** Ubuntu Server
-   **Web server:** Apache2
-   **Backend:** PHP
-   **Database:** MySQL / Amazon RDS for MySQL
-   **Version control:** Git and GitHub
-   **CI/CD extension:** Jenkins (planned)
-   **Monitoring extension:** Amazon CloudWatch Agent (planned)

------------------------------------------------------------------------

## Implementation Steps

### 1. Create the VPC and networking

1.  Created `Bank-VPC` with CIDR `10.0.0.0/22`.
2.  Enabled DNS hostnames for the VPC.
3.  Created two public subnets and three private subnets across
    `us-east-1a`, `us-east-1b`, and `us-east-1c`.
4.  Enabled auto-assignment of public IPv4 addresses on the public
    subnets.
5.  Created and attached `Bank-IGW`.
6.  Created `Bank-NAT-Gateway` in a public subnet and allocated an
    Elastic IP.
7.  Created `Bank-Public-RT` with:
    -   VPC local route
    -   `0.0.0.0/0` route to the Internet Gateway
8.  Associated the public route table with both public subnets.
9.  Created `Bank-Private-RT` with:
    -   VPC local route
    -   `0.0.0.0/0` route to the NAT Gateway
10. Associated the private route table with all three private subnets.

### 2. Create the security group

Created `Bank-SG` in `Bank-VPC` for the class exercise.

The initial practice configuration allowed broad traffic. This was used
only to follow the training exercise and is **not a production security
configuration**. For a real deployment, restrict inbound rules to only
the required ports and trusted sources.

### 3. Create the RDS MySQL database

1.  Created a DB subnet group named `Bank-DB-Subnet-Group` using the
    three private subnets.
2.  Created an Amazon RDS for MySQL database with identifier `mysldb`.
3.  Used the `Bank-VPC` network.
4.  Configured the database as not publicly accessible.
5.  Configured the RDS security group to allow MySQL traffic on TCP port
    `3306` from the EC2 application security group.

The RDS endpoint used during the exercise was:

``` text
mysldb.c2xaso06yoce.us-east-1.rds.amazonaws.com
```

Use the endpoint displayed in your own RDS console if the database is
recreated. RDS endpoints can change.

### 4. Launch and configure the Ubuntu EC2 instance

Launched an Ubuntu EC2 instance named `Bank-Application-Server` in a
public subnet for the initial application deployment and testing.

Updated Ubuntu packages and installed Apache, PHP, and the PHP MySQL
extension:

``` bash
sudo apt-get update -y
sudo apt-get install apache2 -y

sudo apt-get install php libapache2-mod-php php-mysql php-curl php-gd php-json php-zip php-mbstring -y

sudo systemctl restart apache2
sudo systemctl enable apache2
```

Apache was tested by opening the EC2 public IP using HTTP:

``` text
http://YOUR-EC2-PUBLIC-IP
```

The Ubuntu Apache default page confirmed that Apache was reachable.

> A local MySQL server package was also installed during the class
> exercise. The application database used for this project was Amazon
> RDS, not the local MySQL service.

### 5. Connect EC2 to RDS

Connected to the RDS database from the EC2 terminal:

``` bash
mysql -h YOUR-RDS-ENDPOINT -P 3306 -u admin -p
```

If the MySQL client is not installed:

``` bash
sudo apt-get install mysql-client -y
```

The RDS security group must allow inbound TCP `3306` from the EC2
application's security group. Avoid opening MySQL to the entire
internet.

### 6. Create the database and tables

Inside the MySQL prompt:

``` sql
CREATE DATABASE customers;
USE customers;
```

Create the donor table:

``` sql
CREATE TABLE donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(255) NOT NULL,
    lname VARCHAR(255) NOT NULL,
    mobileno BIGINT UNIQUE,
    city VARCHAR(255) NOT NULL,
    bfrom DATE,
    bto DATE,
    dob DATE,
    bloodgroup VARCHAR(255) NOT NULL
);
```

Insert sample donor data:

``` sql
INSERT INTO donors
(fname, lname, mobileno, city, bfrom, bto, dob, bloodgroup)
VALUES
('Srikanth', 'Koraveni', 9000736060, 'Pune', '2022-09-28', '2022-12-28', '1998-05-22', 'O_Positive'),
('Satish', 'Reddy', 7989919097, 'Mumbai', '2022-09-17', '2022-11-18', '1998-09-30', 'O_Positive'),
('Kranthi', 'Khaitha', 9876789871, 'Bangalore', '2022-09-16', '2022-11-08', '1996-07-02', 'B_Positive'),
('Srinivas', 'Thota', 9812789411, 'Mumbai', '2022-09-18', '2022-10-31', '1992-07-22', 'O_Positive'),
('Pandya', 'Loka', 9877787887, 'Mumbai', '2022-09-18', '2022-10-09', '1992-07-22', 'B_Positive'),
('Prajodh', 'Shreya', 9812444411, 'Mumbai', '2022-08-23', '2022-10-31', '1992-07-22', 'B_Positive'),
('Srinivas', 'Thota', 9812723411, 'Mumbai', '2022-04-19', '2022-10-07', '1992-07-22', 'B_Positive'),
('Zaheer', 'Khan', 7788678987, 'Chennai', '2022-09-11', '2022-12-19', '1998-11-11', 'A_Positive');
```

Create the users table:

``` sql
CREATE TABLE users (
    username VARCHAR(80) NOT NULL,
    name VARCHAR(80) NOT NULL,
    password VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
```

Insert sample users:

``` sql
INSERT INTO users (username, name, password) VALUES
('yssyogesh', 'Yogesh Singh', '12345'),
('bsonarika', 'Sonarika Bhadoria', '12345'),
('vishal', 'Vishal Sahu', '12345'),
('satish', 'Satish Reddy', '12345'),
('vijay', 'Vijay mourya', '12345');
```

Create the admin table:

``` sql
CREATE TABLE admin (
    username VARCHAR(80) NOT NULL,
    name VARCHAR(80) NOT NULL,
    password VARCHAR(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
```

Insert the sample admin record:

``` sql
INSERT INTO admin (username, name, password)
VALUES ('admin', 'admin', '12345');
```

Verify the tables and records:

``` sql
SHOW TABLES;
DESCRIBE donors;
SELECT * FROM donors;
SELECT * FROM users;
SELECT * FROM admin;
```

The original training notes also included a separate single-user insert
for `satish`. Do not run that statement if the five-row users insert has
already created the same username, because the table as defined does not
enforce uniqueness but it will create a duplicate record.

### 7. Clone the application from GitHub

Installed Git:

``` bash
sudo apt-get install git -y
```

Cloned the project repository:

``` bash
git clone https://github.com/satishpolaka/blood-bank-aws-devops.git
cd blood-bank-aws-devops
```

The repository includes PHP application files and supporting assets,
including:

-   `config.php`
-   `index.php`
-   `indexadmin.php`
-   `donate-blood.php`
-   `find-donor.php`
-   `search.php`
-   `signup.php`
-   `deletedata.php`
-   CSS files and supporting directories

### 8. Configure PHP database connectivity

Updated the database connection settings in the relevant PHP files to
use the RDS endpoint, RDS username, password, and database name.

Example configuration:

``` php
<?php
session_start();

$host = "YOUR-RDS-ENDPOINT";
$user = "admin";
$password = "YOUR-RDS-PASSWORD";
$dbname = "customers";

$con = mysqli_connect($host, $user, $password, $dbname);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

The database settings also need to be consistent in any PHP page that
creates its own database connection, such as `signup.php`.

**Do not commit real database passwords to GitHub.** Use environment
variables or AWS Secrets Manager for a safer configuration.

### 9. Test PHP-to-RDS connectivity

Checked that the PHP MySQL extension was available:

``` bash
php -m | grep mysqli
```

Tested the connection from PHP CLI:

``` bash
php -r '$con = mysqli_connect("YOUR-RDS-ENDPOINT", "admin", "YOUR-RDS-PASSWORD", "customers"); if (!$con) { die("Connection failed: " . mysqli_connect_error()); } echo "RDS Database Connected Successfully";'
```

The connection test returned:

``` text
RDS Database Connected Successfully
```

### 10. Deploy the application to Apache

Copied the repository contents into Apache's document root:

``` bash
sudo cp -r /root/blood-bank-aws-devops/. /var/www/html/
```

Set ownership and restarted Apache:

``` bash
sudo chown -R www-data:www-data /var/www/html/
sudo systemctl restart apache2
```

Opened the application using:

``` text
http://YOUR-EC2-PUBLIC-IP/
```

The Blood Bank application was successfully displayed through the EC2
public IP.

### 11. Create an AMI

Created an Amazon Machine Image from the working application EC2
instance:

-   AMI name: `Bank-App-AMI`
-   Description: `Blood Bank Application Server Image`

Waited for the AMI status to become `Available`.

### 12. Create a Launch Template

Created `Bank-App-Launch-Template` using the application AMI and the EC2
instance configuration.

The launch template is intended to provide the same application
environment to instances launched by Auto Scaling.

### 13. Explore Auto Scaling and Application Load Balancing

Created an Auto Scaling Group and configured the intended capacity:

  Setting              Value
  ------------------ -------
  Minimum capacity         3
  Desired capacity         3
  Maximum capacity         9

Selected the three private subnets for the application instances.

An internet-facing Application Load Balancer was also created and
configured with public subnets and an HTTP listener on port `80`.

During testing, the ALB returned a `504 Gateway Time-out` and target
health checks reported unhealthy targets. Troubleshooting identified
security-group and subnet/AZ configuration issues. Therefore, the
ALB/Auto Scaling deployment should be treated as **work in progress**,
not as a fully verified successful deployment.

------------------------------------------------------------------------

## Database Setup

The database name is `customers`.

  -----------------------------------------------------------------------
  Table                               Purpose
  ----------------------------------- -----------------------------------
  `donors`                            Stores donor details, city, blood
                                      group, and donation dates

  `users`                             Stores application user login
                                      records

  `admin`                             Stores administrator login record
  -----------------------------------------------------------------------

Useful SQL commands:

``` sql
SHOW DATABASES;
USE customers;
SHOW TABLES;
SHOW COLUMNS FROM donors;
SELECT * FROM donors;
DELETE FROM customers;
```

> `DELETE FROM customers;` is not valid for deleting all rows from a
> database because `customers` is the database name, not a table. Use
> `DELETE FROM table_name;` only when you intentionally want to remove
> all rows from a particular table.

------------------------------------------------------------------------

## Git Commands

Clone the repository:

``` bash
git clone https://github.com/satishpolaka/blood-bank-aws-devops.git
```

Clone a particular branch:

``` bash
git clone --branch BRANCH_NAME https://github.com/satishpolaka/blood-bank-aws-devops.git
```

Check remotes:

``` bash
git remote -v
```

Initialize and push an existing local project:

``` bash
git init
git remote add origin https://github.com/satishpolaka/blood-bank-aws-devops.git
git add .
git commit -m "Initial project commit"
git push -u origin main
```

Change the remote URL:

``` bash
git remote set-url origin https://github.com/satishpolaka/blood-bank-aws-devops.git
```

Use the branch name that actually exists in the repository (`main` or
`master`).

------------------------------------------------------------------------

## Jenkins CI/CD - Planned Extension

The original training notes include Jenkins installation steps. Jenkins
CI/CD was not confirmed as completed in this project.

The planned workflow is:

``` text
Developer pushes code to GitHub
             |
             v
          Jenkins
             |
             v
     Build / Deploy stages
             |
             v
     Blood Bank application
```

The original notes mention installing Java, Jenkins, and Git on an
Ubuntu server. The package repository and installation commands should
be checked against the current Jenkins documentation before use, as the
older `apt-key` approach in the class notes is deprecated.

------------------------------------------------------------------------

## CloudWatch Logs - Planned Extension

The original training notes describe sending Apache access logs to
CloudWatch using the CloudWatch Agent.

Planned steps:

1.  Create or use an EC2 instance running Apache.
2.  Attach an IAM role with `CloudWatchAgentServerPolicy`.
3.  Install the CloudWatch Agent package.
4.  Configure the Apache log file path.
5.  Start the CloudWatch Agent.
6.  Verify the log group and log streams in CloudWatch.

Example agent configuration based on the class notes:

``` json
{
  "agent": {
    "run_as_user": "root"
  },
  "logs": {
    "logs_collected": {
      "files": {
        "collect_list": [
          {
            "file_path": "/var/log/apache2/access.log",
            "log_group_name": "myapache-error-log",
            "log_stream_name": "{instance_id}"
          }
        ]
      }
    }
  }
}
```

The class notes use the log group name `myapache-error-log` while
collecting `access.log`. For a real deployment, choose log group names
that accurately describe the log content and consider collecting both
access and error logs.

------------------------------------------------------------------------

## Troubleshooting Notes

### EC2 cannot connect to RDS

-   Verify that the RDS instance is available.
-   Verify that EC2 and RDS are in the intended VPC/network.
-   Check the RDS security group's inbound rule for MySQL/Aurora TCP
    `3306`.
-   Use the EC2 application's security group as the source.
-   Verify the endpoint, username, password, and database name.

### Apache default page appears

Check the Apache document root:

``` bash
ls -la /var/www/html/
```

Confirm the application files were copied into `/var/www/html/` and that
the intended homepage file is present.

### PHP page returns HTTP 500

Check Apache's error log:

``` bash
sudo tail -50 /var/log/apache2/error.log
```

Check the deployed PHP configuration, not only the copy in the Git
repository:

``` bash
grep -n '\$user\|\$host\|\$dbname' /var/www/html/config.php
```

### ALB returns HTTP 504 or targets are unhealthy

Check:

-   ALB is internet-facing and mapped to public subnets.
-   ALB security group permits inbound HTTP from intended clients.
-   EC2 security group permits HTTP port `80` from the ALB security
    group.
-   Apache is running on every target instance.
-   Target group protocol and port are correct.
-   Health-check path returns a successful response.
-   Target Availability Zones are enabled on the ALB.

Useful commands on an Ubuntu application instance:

``` bash
sudo systemctl status apache2
curl -I http://localhost/
sudo tail -50 /var/log/apache2/error.log
```

------------------------------------------------------------------------

## Security Notes

This repository is a learning project and contains class-lab
configuration examples. Before using it in production:

-   Do not use `root` as the RDS application user.
-   Do not store database passwords in source code or commit them to
    GitHub.
-   Do not use plaintext passwords. Store password hashes using PHP's
    password hashing functions.
-   Do not use sample passwords such as `12345`.
-   Restrict security groups to the minimum required ports and sources.
-   Keep RDS private and allow database access only from application
    resources.
-   Use HTTPS with a valid TLS certificate for public access.
-   Enable backups and monitoring appropriate to the application.
-   Review IAM permissions and use least privilege.

------------------------------------------------------------------------

## Cleanup

AWS resources can continue generating charges while they exist, even if
the application is not being used.

For a complete lab cleanup, review resources in `us-east-1` and remove
dependencies in a safe order:

1.  Delete the Auto Scaling Group and its managed instances.
2.  Delete the Application Load Balancer.
3.  Delete its target group after it is no longer in use.
4.  Delete the launch template when no longer needed.
5.  Terminate the original EC2 instance if it is no longer required.
6.  Delete the RDS database after deciding whether a final snapshot is
    needed.
7.  Delete the DB subnet group after RDS is deleted.
8.  Delete the NAT Gateway and wait for deletion to complete.
9.  Release the NAT Gateway Elastic IP after it is no longer associated.
10. Detach and delete the Internet Gateway.
11. Delete custom route tables and subnet associations.
12. Delete the five project subnets.
13. Remove security-group references and delete custom security groups.
14. Delete `Bank-VPC` after all dependent resources are removed.
15. Review EBS volumes, snapshots, AMIs, CloudWatch log groups, and IAM
    roles separately.

Do not delete AWS-created default route tables or default security
groups manually. Do not delete network interfaces while they are
attached to an active AWS service.

------------------------------------------------------------------------

## Project Outcome

The main application deployment milestone was achieved:

-   Created AWS networking components.
-   Launched and configured an Ubuntu EC2 instance.
-   Installed Apache and PHP.
-   Created an Amazon RDS MySQL database and tables.
-   Connected PHP to RDS successfully.
-   Cloned the application from GitHub.
-   Deployed the Blood Bank application to Apache.
-   Accessed the application through the EC2 public IP.
-   Created an AMI and launch template.
-   Explored Auto Scaling and Application Load Balancer configuration.

The ALB target-health troubleshooting, Jenkins CI/CD, and CloudWatch log
integration remain follow-up work.
