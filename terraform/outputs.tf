output "jenkins_public_ip" {
  description = "Jenkins EC2 Public IP"
  value       = aws_instance.jenkins.public_ip
}

output "rds_endpoint" {
  description = "RDS MySQL Endpoint"
  value       = aws_db_instance.mysql.endpoint
}

output "ecr_repository_url" {
  description = "ECR Repository URL"
  value       = aws_ecr_repository.blood_bank.repository_url
}

output "eks_cluster_endpoint" {
  description = "EKS Cluster Endpoint"
  value       = aws_eks_cluster.blood_bank.endpoint
}

output "eks_cluster_name" {
  description = "EKS Cluster Name"
  value       = aws_eks_cluster.blood_bank.name
}

output "vpc_id" {
  description = "VPC ID"
  value       = aws_vpc.main.id
}
