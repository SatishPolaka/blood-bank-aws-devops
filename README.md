# 🩸 Blood Bank Management System

A cloud-native Blood Bank application built with PHP & MySQL, containerized with Docker, orchestrated with Kubernetes, and deployed on AWS with a full CI/CD pipeline using Jenkins and ArgoCD.

---

## 🏗️ Architecture

```
Developer → GitHub → Jenkins (CI) → Docker Build → AWS ECR
                                                        ↓
                                              ArgoCD (CD) → EKS Cluster
                                                        ↓
                                              Blood Bank App (PHP + MySQL RDS)
                                                        ↓
                                              CloudWatch (Monitoring & Logs)
```

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Application | PHP, MySQL |
| Containerization | Docker |
| Orchestration | Kubernetes (AWS EKS) |
| CI Pipeline | Jenkins |
| CD Pipeline | ArgoCD (GitOps) |
| Infrastructure | Terraform (IaC) |
| Cloud | AWS (EC2, RDS, ECR, EKS, CloudWatch) |
| Version Control | GitHub |

---

## 📁 Project Structure

```
blood-bank-aws-devops/
├── app/                        → PHP application source code
│   ├── index.php               → Login page
│   ├── donate-blood.php        → Donor registration
│   ├── find-donor.php          → Search donors
│   ├── search.php              → Advanced search
│   ├── signup.php              → User registration
│   ├── deletedata.php          → Admin delete donor
│   ├── indexadmin.php          → Admin login
│   └── config.php              → DB configuration
├── terraform/                  → Infrastructure as Code
│   ├── main.tf                 → Provider config
│   ├── variables.tf            → Input variables
│   ├── vpc.tf                  → VPC, Subnets, IGW
│   ├── security_groups.tf      → EC2 & RDS security groups
│   ├── ec2.tf                  → Jenkins EC2 instance
│   ├── rds.tf                  → MySQL RDS instance
│   ├── ecr.tf                  → ECR repository
│   ├── eks.tf                  → EKS cluster & node group
│   ├── cloudwatch.tf           → CloudWatch log group
│   └── outputs.tf              → Output values
├── kubernetes/                 → K8s manifests (ArgoCD watches)
│   ├── deployment.yml          → App deployment
│   ├── app-service.yml         → App service
│   ├── db-service.yml          → DB service
│   ├── configmaps.yml          → Config maps
│   ├── secrets.yml             → K8s secrets
│   ├── ingress.yml             → Ingress rules
│   ├── hpa.yml                 → Horizontal Pod Autoscaler
│   ├── statefulset.yml         → DB statefulset
│   └── argocd-app.yml          → ArgoCD application config
├── jenkins/
│   └── Jenkinsfile             → CI pipeline only
├── database/
│   └── init.sql                → DB initialization script
├── Dockerfile                  → App container image
├── compose.yml                 → Local development
└── README.md
```

---

## 🚀 Quick Start

### Prerequisites
- AWS CLI configured
- Terraform >= 1.3.0
- kubectl
- Docker

### 1. Clone the Repository
```bash
git clone https://github.com/satishpolaka/blood-bank-aws-devops.git
cd blood-bank-aws-devops
```

### 2. Deploy Infrastructure with Terraform
```bash
cd terraform
terraform init
terraform plan
terraform apply
```

### 3. Configure kubectl for EKS
```bash
aws eks update-kubeconfig --region us-east-1 --name blood-bank-cluster
```

### 4. Install ArgoCD
```bash
kubectl create namespace argocd
kubectl apply -n argocd -f https://raw.githubusercontent.com/argoproj/argo-cd/stable/manifests/install.yaml
kubectl apply -f kubernetes/argocd-app.yml
```

### 5. Local Development with Docker Compose
```bash
docker-compose -f compose.yml up -d
```

---

## ⚙️ CI/CD Pipeline

### Jenkins CI Pipeline
```
Code Push → Checkout → Docker Build → Push to ECR → Update K8s Manifest → Git Push
```

### ArgoCD CD Pipeline (GitOps)
```
Git Push (manifest change) → ArgoCD detects → Sync → Deploy to EKS
```

---

## 🗄️ Database Setup

```sql
-- Connect to RDS
mysql -h mysldb.c2xaso06yoce.us-east-1.rds.amazonaws.com -P 3306 -u admin -p

-- Create Database
CREATE DATABASE customers;
USE customers;

-- Create donors table
CREATE TABLE donors(
  id int AUTO_INCREMENT primary key,
  fname varchar(255) NOT NULL,
  lname varchar(255) NOT NULL,
  mobileno BIGINT UNIQUE,
  city varchar(255) NOT NULL,
  bfrom date, bto date, dob date,
  bloodgroup varchar(255) NOT NULL
);

-- Create users table
CREATE TABLE users (
  username varchar(80) NOT NULL,
  name varchar(80) NOT NULL,
  password varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Create admin table
CREATE TABLE admin (
  username varchar(80) NOT NULL,
  name varchar(80) NOT NULL,
  password varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Sample Data
INSERT INTO donors (fname, lname, mobileno, city, bfrom, bto, dob, bloodgroup) VALUES
('Satish', 'Reddy', '7989919097', 'Mumbai', '2024-01-01', '2024-12-31', '1995-09-30', 'O_Positive'),
('Srikanth', 'Koraveni', '9000736060', 'Pune', '2024-01-01', '2024-12-28', '1998-05-22', 'O_Positive'),
('Kranthi', 'Khaitha', '9876789871', 'Bangalore', '2024-01-01', '2024-11-08', '1996-07-02', 'B_Positive'),
('Zaheer', 'Khan', '7788678987', 'Chennai', '2024-01-01', '2024-12-19', '1998-11-11', 'A_Positive');

-- Admin user
INSERT INTO admin (username, name, password) VALUES ('admin', 'admin', '12345');

-- App users
INSERT INTO users (username, name, password) VALUES ('satish', 'Satish Reddy', '12345');
```

---

## 📊 AWS Infrastructure

| Resource | Details |
|---|---|
| EC2 (Jenkins) | m7i-flex.large, Ubuntu |
| RDS MySQL | db.t3.micro, MySQL 8.0 |
| EKS Cluster | blood-bank-cluster |
| EKS Nodes | 2x t3.medium |
| ECR | blood-bank-app |
| Region | us-east-1 |

---

## 📈 Monitoring

- Apache access logs pushed to **CloudWatch** log group: `myapache-error-log`
- CloudWatch Agent installed on EC2 via `user_data`
- Log stream per instance ID

---

## 👨💻 Author

**Satish Reddy**
- GitHub: [@satishpolaka](https://github.com/satishpolaka)
- Repo: [blood-bank-aws-devops](https://github.com/satishpolaka/blood-bank-aws-devops)
