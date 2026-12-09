variable "aws_region" {
  default = "us-east-1"
}

variable "aws_account_id" {
  default = "331220047086"
}

variable "ami_id" {
  default = "ami-0389f259f4c545f2e"
}

variable "instance_type" {
  default = "m7i-flex.large"
}

variable "key_pair_name" {
  default = "flm"
}

variable "db_instance_class" {
  default = "db.t3.micro"
}

variable "db_name" {
  default = "customers"
}

variable "db_username" {
  default = "admin"
}

variable "db_password" {
  default     = "admin123"
  sensitive   = true
}

variable "ecr_repo_name" {
  default = "blood-bank-app"
}

variable "eks_cluster_name" {
  default = "blood-bank-cluster"
}

variable "eks_node_instance_type" {
  default = "t3.medium"
}

variable "eks_node_count" {
  default = 2
}
